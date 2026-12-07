<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectConsent extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_APPROVED = 'approved';

    public const REVIEW_PENDING = 'pending';
    public const REVIEW_APPROVED = 'approved';
    public const REVIEW_HELD = 'held';
    public const REVIEW_REJECTED = 'rejected';

    public const FEEDBACK_NOT_TESTED = 'not_yet_tested';
    public const FEEDBACK_TESTED = 'tested';

    public const TRIGGER_OPTIONS = [
        'after_session_ended' => 'Sejak sesi wawancara berakhir',
        'after_transcript_ready' => 'Sejak draft transkrip tersedia untuk direview',
        'after_transcript_confirmed' => 'Sejak transkrip dikonfirmasi peserta',
    ];

    protected $fillable = [
        'project_id',
        'version',
        'status',
        'approved_by',
        'approved_at',
        'explanatory_statement_path',
        'explanatory_statement_original_name',
        'explanatory_statement_uploaded_at',
        'explanatory_statement_version',
        'consent_form_path',
        'consent_form_original_name',
        'consent_form_uploaded_at',
        'consent_form_version',
        'simplified_summary',
        'draft_ai_tool',
        'draft_ai_model',
        'draft_version',
        'stakeholder_opening_notice',
        'passage_reviews',
        'language_reviewer_name',
        'language_review_notes',
        'intended_user_feedback_status',
        'intended_user_feedback',
        'reviewer_name',
        'reviewer_contact',
        'preview_checked_at',
        'review_decision',
        'review_decision_notes',
        'published_snapshot',
        'study_title',
        'study_purpose',
        'allowed_topics',
        'excluded_topics',
        'estimated_duration_minutes',
        'participant_criteria',
        'risks',
        'benefits',
        'compensation',
        'pic_name',
        'pic_email',
        'pic_phone',
        'alt_contact_name',
        'alt_contact_email',
        'alt_contact_phone',
        'data_processed',
        'ai_provider',
        'ai_provider_retention_note',
        'data_access_roles',
        'storage_location',
        'retention_period',
        'analysis_usage_desc',
        'quotes_option_enabled',
        'quotes_option_desc',
        'reuse_option_enabled',
        'reuse_option_desc',
        'transcript_review_days',
        'transcript_review_start_trigger',
        'withdrawal_deadline_days',
        'withdrawal_start_trigger',
        'deletion_sla_days',
        'abandoned_session_retention_days',
        'anonymization_withdrawal_note',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'explanatory_statement_uploaded_at' => 'datetime',
        'consent_form_uploaded_at' => 'datetime',
        'preview_checked_at' => 'datetime',
        'estimated_duration_minutes' => 'integer',
        'quotes_option_enabled' => 'boolean',
        'reuse_option_enabled' => 'boolean',
        'transcript_review_days' => 'integer',
        'withdrawal_deadline_days' => 'integer',
        'deletion_sla_days' => 'integer',
        'abandoned_session_retention_days' => 'integer',
        'passage_reviews' => 'array',
        'published_snapshot' => 'array',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public static function triggerOptions(): array
    {
        return [
            'after_session_ended' => __('Sejak sesi wawancara berakhir'),
            'after_transcript_ready' => __('Sejak draft transkrip tersedia untuk direview'),
            'after_transcript_confirmed' => __('Sejak transkrip dikonfirmasi peserta'),
        ];
    }

    /**
     * Daftar field wajib sesuai dokumen spesifikasi AI-Consent CORA & perluasan ME4.
     *
     * @return array<string, string>
     */
    public static function requiredFieldLabels(): array
    {
        return [
            'explanatory_statement_path' => __('Dokumen Explanatory Statement'),
            'consent_form_path' => __('Dokumen Consent Form'),
            'simplified_summary' => __('Ringkasan Penjelasan Mudah Dipahami'),
            'study_title' => __('Judul Studi'),
            'study_purpose' => __('Tujuan Studi'),
            'allowed_topics' => __('Topik yang Diizinkan'),
            'estimated_duration_minutes' => __('Perkiraan Durasi (menit)'),
            'participant_criteria' => __('Kriteria Peserta'),
            'risks' => __('Risiko Realistis'),
            'benefits' => __('Manfaat Realistis'),
            'pic_name' => __('Nama Penanggung Jawab (PIC)'),
            'pic_email' => __('Email Penanggung Jawab (PIC)'),
            'pic_phone' => __('Telepon Penanggung Jawab (PIC)'),
            'alt_contact_name' => __('Nama Kontak Alternatif'),
            'alt_contact_email' => __('Email Kontak Alternatif'),
            'data_processed' => __('Data yang Diproses'),
            'ai_provider' => __('Penyedia Model AI'),
            'data_access_roles' => __('Pihak yang Boleh Mengakses Data'),
            'storage_location' => __('Lokasi/Layanan Penyimpanan'),
            'retention_period' => __('Masa Simpan Data'),
            'analysis_usage_desc' => __('Penggunaan Data untuk Analisis'),
            'transcript_review_days' => __('Batas Waktu Review Transkrip (hari)'),
            'transcript_review_start_trigger' => __('Titik Awal Hitung Review Transkrip'),
            'withdrawal_deadline_days' => __('Batas Waktu Penarikan Data (hari)'),
            'withdrawal_start_trigger' => __('Titik Awal Hitung Penarikan Data'),
            'deletion_sla_days' => __('Tenggat Penyelesaian Penghapusan / SLA (Service Level Agreement) (hari)'),
            'abandoned_session_retention_days' => __('Masa Simpan Sesi Ditinggalkan (hari)'),
        ];
    }

    /**
     * Daftar bagian (passages) teks yang dilihat stakeholder untuk review per bagian ME4.
     *
     * @return array<int, array<string, string>>
     */
    public function stakeholderPreviewPassages(): array
    {
        $openingText = trim((string) ($this->stakeholder_opening_notice ?: $this->simplified_summary));
        $quotesText = trim((string) ($this->quotes_option_desc ?: __('Saya mengizinkan kutipan langsung anonim dari wawancara ini digunakan pada laporan/publikasi penelitian.')));
        $reuseText = trim((string) ($this->reuse_option_desc ?: __('Saya mengizinkan data teranonimisasi dari wawancara ini digunakan ulang untuk penelitian lanjutan.')));

        return [
            [
                'key' => 'opening_summary',
                'label' => __('Ringkasan Pembuka & Peran AI'),
                'text' => $openingText !== '' ? $openingText : '-',
            ],
            [
                'key' => 'study_scope',
                'label' => __('Tujuan Studi, Ruang Lingkup, Durasi, Risiko & Manfaat'),
                'text' => trim(implode("\n", array_filter([
                    $this->study_title ? __('Judul') . ': ' . $this->study_title : null,
                    $this->study_purpose ? __('Tujuan') . ': ' . $this->study_purpose : null,
                    $this->allowed_topics ? __('Topik yang Diizinkan') . ': ' . $this->allowed_topics : null,
                    $this->excluded_topics ? __('Topik yang Dilarang / Dikecualikan') . ': ' . $this->excluded_topics : null,
                    $this->participant_criteria ? __('Kriteria Peserta') . ': ' . $this->participant_criteria : null,
                    $this->estimated_duration_minutes ? __('Perkiraan durasi') . ': ' . $this->estimated_duration_minutes . ' ' . __('menit') : null,
                    $this->risks ? __('Risiko') . ': ' . $this->risks : null,
                    $this->benefits ? __('Manfaat') . ': ' . $this->benefits : null,
                    $this->compensation ? __('Kompensasi & Konsekuensi') . ': ' . $this->compensation : null,
                ]))),
            ],
            [
                'key' => 'data_governance',
                'label' => __('Pemrosesan Teks, Transkrip & Penyimpanan'),
                'text' => trim(implode("\n", array_filter([
                    $this->data_processed ? __('Data yang diproses') . ': ' . $this->data_processed : null,
                    $this->ai_provider ? __('Penyedia model AI') . ': ' . $this->ai_provider : null,
                    $this->ai_provider_retention_note ? __('Catatan Retensi Penyedia Model AI') . ': ' . $this->ai_provider_retention_note : null,
                    $this->storage_location ? __('Lokasi penyimpanan') . ': ' . $this->storage_location : null,
                    $this->data_access_roles ? __('Pihak yang Boleh Mengakses Data') . ': ' . $this->data_access_roles : null,
                    $this->retention_period ? __('Masa simpan') . ': ' . $this->retention_period : null,
                    $this->analysis_usage_desc ? __('Penggunaan analisis') . ': ' . $this->analysis_usage_desc : null,
                ]))),
            ],
            [
                'key' => 'optional_permissions',
                'label' => __('Pilihan Opsional (Kutipan & Penggunaan Ulang)'),
                'text' => trim(implode("\n", [
                    '[' . ($this->quotes_option_enabled ? __('Aktif') : __('Nonaktif')) . '] ' . __('Kutipan') . ': ' . $quotesText,
                    '[' . ($this->reuse_option_enabled ? __('Aktif') : __('Nonaktif')) . '] ' . __('Penggunaan Ulang') . ': ' . $reuseText,
                ])),
            ],
            [
                'key' => 'rights_and_deadlines',
                'label' => __('Hak Peserta, Review Transkrip & Batas Penarikan (SLA)'),
                'text' => trim(implode("\n", array_filter([
                    $this->transcript_review_days ? __('Batas review transkrip') . ': ' . $this->transcript_review_days . ' ' . __('hari') : null,
                    $this->withdrawal_deadline_days ? __('Batas penarikan data') . ': ' . $this->withdrawal_deadline_days . ' ' . __('hari') : null,
                    $this->deletion_sla_days ? __('Tenggat penghapusan / SLA (Service Level Agreement)') . ': ' . $this->deletion_sla_days . ' ' . __('hari') : null,
                    $this->abandoned_session_retention_days ? __('Masa Simpan Sesi Ditinggalkan') . ': ' . $this->abandoned_session_retention_days . ' ' . __('hari') : null,
                    $this->anonymization_withdrawal_note ?: null,
                ]))),
            ],
        ];
    }

    /**
     * ME4 ("Show who checked it"): Pernyataan transparansi sumber, model AI penyusun draf,
     * peneliti pemeriksa, kontak aktif, serta catatan bahwa pemeriksaan tidak mencakup balasan chat live berikutnya.
     */
    public function whoCheckedItDetails(): array
    {
        $formatDocVersion = static function (?string $ver): string {
            $v = trim((string) $ver);
            if ($v === '') {
                return '';
            }

            return preg_match('/(^v|-v)/i', $v) ? " ({$v})" : " (v{$v})";
        };

        $sourceDocs = array_values(array_filter([
            $this->explanatory_statement_original_name
                ? $this->explanatory_statement_original_name . $formatDocVersion($this->explanatory_statement_version)
                : null,
            $this->consent_form_original_name
                ? $this->consent_form_original_name . $formatDocVersion($this->consent_form_version)
                : null,
        ]));

        $aiModel = trim((string) ($this->draft_ai_model ?: $this->ai_provider ?: 'Google Gemini'));
        $aiTool = trim((string) ($this->draft_ai_tool ?: 'CORA'));
        $reviewer = trim((string) ($this->reviewer_name ?: $this->approver?->name ?: $this->pic_name ?: 'Peneliti Penanggung Jawab'));
        $contact = trim((string) ($this->reviewer_contact ?: trim(($this->pic_email ?? '') . ($this->pic_phone ? ' / ' . $this->pic_phone : ''))));
        $sourcesLabel = ! empty($sourceDocs) ? implode(' & ', $sourceDocs) : __('Explanatory Statement & Consent Form');
        $draftVer = $this->draft_version ?: ('v' . ($this->version ?: '1.0'));

        $statement = self::formatWhoCheckedItStatement([
            'ai_tool' => $aiTool,
            'ai_model' => $aiModel,
            'draft_version' => $draftVer,
            'sources_label' => $sourcesLabel,
            'reviewer_name' => $reviewer,
            'reviewer_contact' => $contact,
        ]);

        return [
            'sources' => $sourceDocs,
            'sources_label' => $sourcesLabel,
            'ai_tool' => $aiTool,
            'ai_model' => $aiModel,
            'draft_version' => $draftVer,
            'consent_version' => $this->version ?: '1.0',
            'reviewer_name' => $reviewer,
            'reviewer_contact' => $contact,
            'approved_at' => optional($this->approved_at)->toIso8601String(),
            'intended_user_feedback_status' => $this->intended_user_feedback_status ?: self::FEEDBACK_NOT_TESTED,
            'statement' => $statement,
        ];
    }

    /**
     * Merender pernyataan "Show who checked it" (ME4) secara dinamis sesuai locale aktif (ID/EN).
     */
    public static function formatWhoCheckedItStatement(array $details): string
    {
        $contact = trim((string) ($details['reviewer_contact'] ?? ''));

        return __(
            'Penjelasan ini disusun menggunakan :tool (:model, versi draf :draft) berdasarkan dokumen sumber :sources. Versi ini telah diperiksa oleh :reviewer. Hubungi :reviewer (:contact) jika Anda memiliki pertanyaan atau ingin mengubah pilihan persetujuan Anda. Catatan: Peninjauan ini berlaku untuk teks penjelasan dan formulir persetujuan ini, dan tidak berarti pemeriksa meninjau balasan chat live AI setelah wawancara dimulai.',
            [
                'tool' => $details['ai_tool'] ?? 'CORA',
                'model' => $details['ai_model'] ?? 'Google Gemini',
                'draft' => $details['draft_version'] ?? 'v1.0',
                'sources' => $details['sources_label'] ?? __('Explanatory Statement & Consent Form'),
                'reviewer' => $details['reviewer_name'] ?? __('Peneliti Penanggung Jawab'),
                'contact' => $contact !== '' ? $contact : '-',
            ]
        );
    }

    /**
     * Snapshot persis yang dibekukan saat sign-off (ME4: unreviewed version stays hidden).
     */
    public function buildPublishedSnapshot(): array
    {
        return [
            'version' => $this->version ?: '1.0',
            'approved_at' => now()->toIso8601String(),
            'approved_by' => $this->approved_by,
            'study_title' => $this->study_title,
            'study_purpose' => $this->study_purpose,
            'allowed_topics' => $this->allowed_topics,
            'excluded_topics' => $this->excluded_topics,
            'estimated_duration_minutes' => $this->estimated_duration_minutes,
            'participant_criteria' => $this->participant_criteria,
            'risks' => $this->risks,
            'benefits' => $this->benefits,
            'compensation' => $this->compensation,
            'simplified_summary' => $this->simplified_summary,
            'stakeholder_opening_notice' => $this->stakeholder_opening_notice ?: $this->simplified_summary,
            'data_processed' => $this->data_processed,
            'ai_provider' => $this->ai_provider,
            'ai_provider_retention_note' => $this->ai_provider_retention_note,
            'data_access_roles' => $this->data_access_roles,
            'storage_location' => $this->storage_location,
            'retention_period' => $this->retention_period,
            'analysis_usage_desc' => $this->analysis_usage_desc,
            'quotes_option_enabled' => (bool) $this->quotes_option_enabled,
            'quotes_option_desc' => $this->quotes_option_desc,
            'reuse_option_enabled' => (bool) $this->reuse_option_enabled,
            'reuse_option_desc' => $this->reuse_option_desc,
            'transcript_review_days' => $this->transcript_review_days,
            'transcript_review_start_trigger' => $this->transcript_review_start_trigger,
            'withdrawal_deadline_days' => $this->withdrawal_deadline_days,
            'withdrawal_start_trigger' => $this->withdrawal_start_trigger,
            'deletion_sla_days' => $this->deletion_sla_days,
            'abandoned_session_retention_days' => $this->abandoned_session_retention_days,
            'anonymization_withdrawal_note' => $this->anonymization_withdrawal_note,
            'pic_name' => $this->pic_name,
            'pic_email' => $this->pic_email,
            'pic_phone' => $this->pic_phone,
            'alt_contact_name' => $this->alt_contact_name,
            'alt_contact_email' => $this->alt_contact_email,
            'alt_contact_phone' => $this->alt_contact_phone,
            'who_checked_it' => $this->whoCheckedItDetails(),
            'passages' => $this->stakeholderPreviewPassages(),
            'passage_reviews' => $this->passage_reviews ?? [],
            'language_reviewer_name' => $this->language_reviewer_name,
            'intended_user_feedback_status' => $this->intended_user_feedback_status ?: self::FEEDBACK_NOT_TESTED,
            'intended_user_feedback' => $this->intended_user_feedback,
        ];
    }

    /**
     * Mengembalikan versi yang aman untuk ditampilkan ke stakeholder:
     * HANYA published_snapshot yang telah ditinjau & disetujui; perubahan draft yang belum direview TETAP TERSEMBUNYI.
     */
    public function publishedViewData(): ?array
    {
        if (is_array($this->published_snapshot) && ! empty($this->published_snapshot)) {
            return $this->published_snapshot;
        }

        if ($this->isApproved()) {
            return $this->buildPublishedSnapshot();
        }

        return null;
    }

    /**
     * Mengembalikan daftar label isian wajib yang masih kosong.
     *
     * @return array<int, string>
     */
    public function missingRequiredFields(): array
    {
        $missing = [];
        foreach (self::requiredFieldLabels() as $field => $label) {
            $value = $this->{$field};
            if ($value === null || (is_string($value) && trim($value) === '')) {
                $missing[] = $label;
            }
        }

        return $missing;
    }

    /**
     * Deteksi konflik kebijakan KRITIS yang memblokir persetujuan:
     * 1) Catatan Kritis Devi Karolita: CORA murni teks — tidak boleh menjanjikan rekaman audio/video/foto atau mode suara.
     * 2) ME4: Jika ada passage yang ditandai 'rejected' pada review per bagian, rilis diblokir hingga diperbaiki.
     *
     * @return array<int, string>
     */
    public function conflictWarnings(): array
    {
        $warnings = [];

        $textFields = [
            __('Ringkasan Penjelasan') => (string) $this->simplified_summary,
            __('Teks Pembuka Stakeholder (ME4)') => (string) $this->stakeholder_opening_notice,
            __('Data yang Diproses') => (string) $this->data_processed,
            __('Tujuan Studi') => (string) $this->study_purpose,
        ];

        $forbiddenMediaPattern = '/\b(merekam\s+(suara|audio|video|layar)|rekaman\s+(suara|audio|video)|mengambil\s+(foto|gambar|kamera)|mode\s+suara|voice\s+recording|video\s+recording|audio\s+recording|screen\s+recording)\b/iu';
        $negationPrefixPattern = '/\b(tidak\s+(ada|melakukan|menggunakan)|tanpa|no\s+|without\s+)\s*[^.]{0,30}(merekam\s+(suara|audio|video|layar)|rekaman\s+(suara|audio|video)|mengambil\s+(foto|gambar|kamera)|mode\s+suara|voice\s+recording|video\s+recording|audio\s+recording|screen\s+recording)\b/iu';

        foreach ($textFields as $label => $content) {
            if ($content === '') {
                continue;
            }
            if (preg_match($forbiddenMediaPattern, $content) && ! preg_match($negationPrefixPattern, $content)) {
                $warnings[] = __("Pada ':label' terdeteksi pernyataan terkait rekaman audio/video/foto. Sesuai catatan reviewer (Devi Karolita), CORA adalah agen murni teks tanpa rekaman audio/video/foto — gunakan istilah 'pemrosesan percakapan dan penyimpanan transkrip'.", ['label' => $label]);
            }
        }

        if (is_array($this->passage_reviews)) {
            foreach ($this->passage_reviews as $key => $review) {
                $status = is_array($review) ? ($review['status'] ?? null) : null;
                if ($status === 'rejected') {
                    $warnings[] = __("Bagian preview ':key' masih berstatus Ditolak (Rejected) pada review ME4. Perbaiki redaksinya dan ubah status review sebelum menyetujui.", ['key' => $key]);
                }
            }
        }

        return $warnings;
    }

    /**
     * Saran perbaikan ringan (tidak memblokir persetujuan, ditampilkan sebagai catatan peninjauan).
     *
     * @return array<int, string>
     */
    public function advisoryWarnings(): array
    {
        $notes = [];

        if ($this->pic_email && $this->alt_contact_email && strcasecmp(trim($this->pic_email), trim($this->alt_contact_email)) === 0) {
            $notes[] = __('Email kontak alternatif sama dengan email PIC utama. Sebaiknya cantumkan kontak alternatif berbeda jika elicitor tidak tersedia.');
        }

        if ($this->quotes_option_enabled && trim((string) $this->quotes_option_desc) === '') {
            $notes[] = __('Opsi izin kutipan diaktifkan tanpa deskripsi khusus (sistem akan menggunakan teks default).');
        }

        if ($this->reuse_option_enabled && trim((string) $this->reuse_option_desc) === '') {
            $notes[] = __('Opsi izin penggunaan ulang diaktifkan tanpa deskripsi khusus (sistem akan menggunakan teks default).');
        }

        if (trim((string) $this->reviewer_name) === '') {
            $notes[] = __('Nama peneliti pemeriksa ME4 belum diisi secara eksplisit (sistem akan menggunakan nama akun penyetuju / PIC).');
        }

        if (($this->intended_user_feedback_status ?: self::FEEDBACK_NOT_TESTED) === self::FEEDBACK_NOT_TESTED) {
            $notes[] = __('Status uji calon pengguna consent tercatat "Belum diuji (not yet tested)" (ME4).');
        }

        // Deteksi perubahan kata "may -> will" yang berisiko memaksa kutipan (ME3/ME4 fictional text check)
        $quoteDesc = (string) ($this->quotes_option_desc . ' ' . $this->stakeholder_opening_notice . ' ' . $this->simplified_summary);
        if (preg_match('/\b(we\s+will\s+quote\s+you|kami\s+akan\s+mengutip\s+anda)\b/iu', $quoteDesc)) {
            $notes[] = __('Peringatan ME3/ME4: Terdeteksi frasa pasti "we will quote you / kami akan mengutip Anda". Pastikan menggunakan frasa kondisional seperti "we may quote you if you agree / kami dapat mengutip Anda jika Anda menyetujuinya".');
        }

        return $notes;
    }

    public function completionPercentage(): int
    {
        $total = count(self::requiredFieldLabels());
        if ($total === 0) {
            return 100;
        }
        $missing = count($this->missingRequiredFields());

        return (int) round((($total - $missing) / $total) * 100);
    }

    public function isComplete(): bool
    {
        return count($this->missingRequiredFields()) === 0;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    /**
     * Gatekeeper rilis AI-Consent: memastikan konfigurasi lengkap, disetujui peneliti,
     * dan tidak ada konflik kebijakan kritis (termasuk ME4).
     */
    public function isReadyForRelease(): bool
    {
        return $this->isApproved()
            && $this->isComplete()
            && count($this->conflictWarnings()) === 0;
    }
}
