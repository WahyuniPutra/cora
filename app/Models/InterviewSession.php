<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class InterviewSession extends Model
{
    use HasFactory;

    // 1. Session State (Lifecycle)
    public const SESSION_PENDING_CONSENT = 'pending_consent';
    public const SESSION_ONGOING = 'ongoing';
    public const SESSION_PAUSED = 'paused';
    public const SESSION_COMPLETED = 'completed';
    public const SESSION_ABANDONED = 'abandoned';
    public const SESSION_DECLINED = 'declined';

    // 2. Transcript State (Review Pipeline)
    public const TRANSCRIPT_DRAFT = 'draft';
    public const TRANSCRIPT_REVIEW_PENDING = 'review_pending';
    public const TRANSCRIPT_CONFIRMED = 'confirmed';

    // 3. Data Usage State (Governance)
    public const DATA_HELD = 'held';
    public const DATA_ALLOWED = 'allowed';
    public const DATA_DECLINED = 'declined'; // Transcript confirmed, but research analysis declined
    public const DATA_WITHDRAWN = 'withdrawn';
    public const DATA_DELETING = 'deleting';
    public const DATA_DELETED = 'deleted';

    protected $fillable = [
        'session_code',
        'stakeholder_id',
        'project_id',
        'status',
        'consent_version',
        'consent_given_at',
        'consent_declined_at',
        'allow_quotes',
        'allow_reuse',
        'allow_followup',
        'session_state',
        'transcript_state',
        'data_usage_state',
        'transcript_version',
        'transcript_confirmed_at',
        'analysis_authorized_at',
        'analysis_declined_at',
        'preferred_language',
        'preferred_font_size',
        'paused_at',
        'duration_limit_minutes',
        'paused_seconds',
        'review_deadline_at',
        'withdrawal_deadline_at',
        'review_token',
        'consent_snapshot',
        'started_at',
        'ended_at',
        'awaiting_confirmation',
        'summary_generated_at',
        'aoc_step',        // 0 = A, 1 = O, 2 = C
        'aoc_completed',   // true kalau semua fase A-O-C sudah dilewati
        'goal_results',    // Analisis pencapaian goals per poin (JSON)
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'summary_generated_at' => 'datetime',
        'consent_given_at' => 'datetime',
        'consent_declined_at' => 'datetime',
        'transcript_confirmed_at' => 'datetime',
        'analysis_authorized_at' => 'datetime',
        'analysis_declined_at' => 'datetime',
        'paused_at' => 'datetime',
        'review_deadline_at' => 'datetime',
        'withdrawal_deadline_at' => 'datetime',
        'allow_quotes' => 'boolean',
        'allow_reuse' => 'boolean',
        'allow_followup' => 'boolean',
        'awaiting_confirmation' => 'boolean',
        'aoc_step' => 'integer',
        'aoc_completed' => 'boolean',
        'transcript_version' => 'integer',
        'duration_limit_minutes' => 'integer',
        'paused_seconds' => 'integer',
        'goal_results' => 'array',
        'consent_snapshot' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (InterviewSession $session) {
            if (empty($session->session_code)) {
                $session->session_code = 'CORA-' . strtoupper(Str::random(8));
            }
        });
    }

    /**
     * Hanya data yang transkripnya sudah dikonfirmasi DAN izin analisis risetnya eksplisit 'allowed'
     * yang boleh masuk analisis, ringkasan proyek, atau ekspor analisis.
     */
    public function isAnalysisAllowed(): bool
    {
        return $this->transcript_state === self::TRANSCRIPT_CONFIRMED
            && $this->data_usage_state === self::DATA_ALLOWED;
    }

    public function isWithdrawnOrDeleted(): bool
    {
        return in_array($this->data_usage_state, [
            self::DATA_WITHDRAWN,
            self::DATA_DELETING,
            self::DATA_DELETED,
        ], true);
    }

    public function requiresConsentGateway(): bool
    {
        return $this->session_state === self::SESSION_PENDING_CONSENT
            && $this->consent_given_at === null;
    }

    /**
     * Ambil durasi batas wawancara (menit) dari snapshot AI-Consent / konfigurasi AI-Consent proyek.
     * Mengembalikan null jika proyek belum menetapkan perkiraan durasi.
     */
    public function resolvedDurationMinutes(): ?int
    {
        $minutes = $this->duration_limit_minutes
            ?? ($this->consent_snapshot['estimated_duration_minutes'] ?? null)
            ?? $this->project?->consent?->estimated_duration_minutes;

        $minutes = is_numeric($minutes) ? (int) $minutes : 0;

        return $minutes > 0 ? $minutes : null;
    }

    /**
     * Hitung sisa waktu wawancara dalam detik.
     * - Countdown mulai dari waktu persetujuan AI-Consent (consent_given_at) atau started_at.
     * - Saat sesi dijeda (paused), timer otomatis membeku di paused_at dan tidak mengurangi sisa waktu.
     */
    public function remainingDurationSeconds(): ?int
    {
        $limitMinutes = $this->resolvedDurationMinutes();
        if ($limitMinutes === null) {
            return null;
        }

        $totalSeconds = $limitMinutes * 60;
        $baseStart = $this->consent_given_at ?? $this->started_at;

        if (! $baseStart) {
            return $totalSeconds;
        }

        $referenceTime = ($this->session_state === self::SESSION_PAUSED && $this->paused_at)
            ? $this->paused_at
            : ($this->ended_at ?? now());

        $pausedSeconds = max(0, (int) ($this->paused_seconds ?? 0));
        $elapsedActive = max(0, $referenceTime->getTimestamp() - $baseStart->getTimestamp() - $pausedSeconds);

        return max(0, $totalSeconds - $elapsedActive);
    }

    /**
     * Cek apakah durasi wawancara sudah habis (0 detik tersisa).
     * Tidak pernah expired selama sesi sedang dijeda (paused) atau sebelum persetujuan diberikan.
     */
    public function isDurationExpired(int $graceSeconds = 0): bool
    {
        if ($this->requiresConsentGateway() || $this->session_state === self::SESSION_PAUSED) {
            return false;
        }

        $remaining = $this->remainingDurationSeconds();

        return $remaining !== null && $remaining <= max(0, $graceSeconds);
    }

    /**
     * Sumber kebenaran tunggal untuk Consent Section pada Participant Receipt,
     * Saved Choices, dan Elicitor Report (tanpa menyalin teks yang dihapus/redacted).
     */
    public function buildConsentSummaryData(): array
    {
        $messages = $this->relationLoaded('messages') ? $this->messages : $this->messages()->orderBy('created_at')->get();
        $questions = $this->relationLoaded('consentQuestions') ? $this->consentQuestions : $this->consentQuestions()->latest()->get();

        $redactedCount = $messages->where('is_redacted', true)->count();
        $correctedCount = $messages->filter(fn (Message $m) => ! $m->is_redacted && $m->corrected_content !== null)->count();
        $skippedCount = $messages->where('is_skipped', true)->count();

        $permittedUses = [];
        $exclusions = [];

        if ($this->isAnalysisAllowed()) {
            $permittedUses[] = __('Analisis riset atas transkrip terkonfirmasi');
        } elseif ($this->data_usage_state === self::DATA_DECLINED) {
            $exclusions[] = __('Seluruh wawancara dikecualikan dari analisis riset (peserta mengonfirmasi salinan transkrip tetapi menolak izin analisis).');
        } elseif ($this->isWithdrawnOrDeleted()) {
            $exclusions[] = __('Data ditarik / sedang atau telah dihapus dari dataset riset (:state).', ['state' => $this->data_usage_state]);
        } else {
            $exclusions[] = __('Analisis riset belum diizinkan (status data: :state, status transkrip: :tstate).', [
                'state' => $this->data_usage_state ?? 'held',
                'tstate' => $this->transcript_state ?? 'draft',
            ]);
        }

        if ($this->allow_quotes) {
            $permittedUses[] = __('Kutipan langsung anonim (dengan persetujuan opsional)');
        } else {
            $exclusions[] = __('Kutipan langsung tidak diizinkan.');
        }

        if ($this->allow_reuse) {
            $permittedUses[] = __('Penggunaan ulang data teranonimisasi untuk riset lanjutan');
        } else {
            $exclusions[] = __('Penggunaan ulang data untuk riset masa depan tidak diizinkan.');
        }

        if ($redactedCount > 0) {
            $exclusions[] = __(':count bagian/baris pesan direksi (dihapus dari transkrip & tidak disalin ke laporan/analisis).', ['count' => $redactedCount]);
        }

        $followupLabel = match ($this->allow_followup) {
            true => __('Ya — bersedia dihubungi untuk wawancara lanjutan (follow-up)'),
            false => __('Tidak — menolak wawancara lanjutan (follow-up)'),
            default => __('Belum dipilih'),
        };

        return [
            'session_code' => $this->session_code,
            'consent_version' => $this->consent_version ?: ($this->consent_snapshot['version'] ?? '-'),
            'consent_given_at' => $this->consent_given_at
                ? $this->consent_given_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                : '',
            'transcript_version' => $this->transcript_version ?? 1,
            'session_state' => $this->session_state,
            'transcript_state' => $this->transcript_state,
            'data_usage_state' => $this->data_usage_state,
            'analysis_allowed' => $this->isAnalysisAllowed(),
            'allow_quotes' => (bool) $this->allow_quotes,
            'allow_reuse' => (bool) $this->allow_reuse,
            'allow_followup' => $this->allow_followup,
            'followup_label' => $followupLabel,
            'corrected_count' => $correctedCount,
            'redacted_count' => $redactedCount,
            'skipped_count' => $skippedCount,
            'permitted_uses' => $permittedUses,
            'exclusions' => $exclusions,
            'questions_raised' => $questions->map(fn (ConsentQuestion $q) => [
                'id' => $q->id,
                'stage' => $q->stage,
                'question' => $q->question_text,
                'status' => $q->status,
                'admin_response' => $q->admin_response,
                'created_at' => $q->created_at ? ($q->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB') : '-',
            ])->values()->all(),
            'review_deadline_wib' => $this->review_deadline_at
                ? $this->review_deadline_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                : null,
            'withdrawal_deadline_wib' => $this->withdrawal_deadline_at
                ? $this->withdrawal_deadline_at->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
                : null,
            'who_checked_it' => $this->consent_snapshot['who_checked_it'] ?? null,
        ];
    }

    public function stakeholder()
    {
        return $this->belongsTo(Stakeholder::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'session_id');
    }

    public function consentQuestions(): HasMany
    {
        return $this->hasMany(ConsentQuestion::class, 'interview_session_id');
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(DataWithdrawal::class, 'interview_session_id');
    }
}
