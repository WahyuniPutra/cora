<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\ConsentQuestion;
use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\User;
use App\Services\ConsentIntentService;
use App\Services\GeminiClient;
use App\Services\InterviewSessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

class InterviewController extends Controller
{
    public function __construct(
        protected InterviewSessionService $interviewService,
        protected GeminiClient $llm,
        protected ConsentIntentService $intentService
    ) {}

    protected function authorizeSessionOwner(InterviewSession $session): User
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }
        $user = User::findOrFail($userId);

        if (! $session->stakeholder || (int) $session->stakeholder->user_id !== (int) $user->id) {
            abort(403);
        }

        return $user;
    }

    /**
     * Tampilkan room chat (terkunci di belakang AI-Consent Gateway sampai persetujuan eksplisit diberikan).
     */
    public function show(InterviewSession $session)
    {
        $this->authorizeSessionOwner($session);
        $session->load(['project.consent.approver', 'stakeholder.user', 'stakeholder.ticket']);

        // Gatekeeper Stakeholder: Blokir akses room chat jika consent belum diberikan atau ditolak
        if ($session->requiresConsentGateway() || $session->session_state === InterviewSession::SESSION_DECLINED) {
            return redirect()->route('interview.consent.show', $session->id);
        }

        // Jika sesi sudah dihentikan dan menunggu review transkrip, beri banner/link langsung ke halaman review
        $messages = $session->messages()
            ->where('is_redacted', false)
            ->orderBy('created_at')
            ->get();

        $consent = $session->project?->consent;
        $publishedConsent = $session->consent_snapshot ?: ($consent ? $consent->publishedViewData() : null);

        if ($messages->isEmpty() && $session->session_state === InterviewSession::SESSION_ONGOING) {
            $hour = now()->setTimezone('Asia/Jakarta')->hour;
            $isEnglish = app()->getLocale() === 'en';
            $studyLabel = ($publishedConsent['study_title'] ?? null) ?: ($session->project->name ?? ($isEnglish ? 'this project' : 'project ini'));

            if ($isEnglish) {
                $greetingTime = match (true) {
                    $hour >= 4 && $hour < 12 => 'Good morning',
                    $hour >= 12 && $hour < 17 => 'Good afternoon',
                    default => 'Good evening',
                };
                $name = $session->stakeholder->user->name ?? 'there';
                $greeting = "{$greetingTime}, {$name}! To get started, could you tell me about your current workflow that is most related to \"{$studyLabel}\"?";
            } else {
                $greetingTime = match (true) {
                    $hour >= 4 && $hour < 11 => 'Selamat Pagi',
                    $hour >= 11 && $hour < 15 => 'Selamat Siang',
                    $hour >= 15 && $hour < 18 => 'Selamat Sore',
                    default => 'Selamat Malam',
                };
                $name = $session->stakeholder->user->name ?? 'Bapak/Ibu';
                $greeting = "{$greetingTime} Bapak/Ibu {$name}! Untuk memulai, bisa ceritakan bagaimana proses kerja Anda saat ini yang paling terkait dengan \"{$studyLabel}\"?";
            }

            $session->messages()->create([
                'sender' => 'agent',
                'content' => $greeting,
                'is_question' => true,
                'validated' => true,
            ]);

            $messages = $session->messages()
                ->where('is_redacted', false)
                ->orderBy('created_at')
                ->get();
        }

        $ticket = $session->stakeholder->ticket;
        if (! $ticket) {
            abort(404);
        }

        $now = now();
        $startTime = $ticket->start_time;

        $isNotStarted = $startTime && $now->lt($startTime);
        $isPaused = $session->session_state === InterviewSession::SESSION_PAUSED;

        $durationMinutes = $session->resolvedDurationMinutes();
        $remainingSeconds = $session->remainingDurationSeconds();
        $isDurationExpired = $session->isDurationExpired();

        // Wawancara selesai mengikuti acuan Perkiraan Durasi AI-Consent (bukan jadwal kedaluwarsa tiket).
        if (
            $session->status === 'ongoing'
            && $session->session_state === InterviewSession::SESSION_ONGOING
            && $isDurationExpired
        ) {
            $this->finalizeSessionToReview($session);
            $session->refresh();
            $remainingSeconds = 0;
        }

        $isExpired = $isDurationExpired;

        $canInteract = ! $isNotStarted
            && ! $isDurationExpired
            && ! $isPaused
            && $session->status === 'ongoing'
            && $session->session_state === InterviewSession::SESSION_ONGOING;

        $fontSizeClass = match ($session->preferred_font_size) {
            'large' => 'text-base',
            'xlarge' => 'text-lg',
            default => 'text-sm',
        };

        return view('stakeholder.interview', [
            'session' => $session,
            'messages' => $messages,
            'canInteract' => $canInteract,
            'isPaused' => $isPaused,
            'isExpired' => $isExpired,
            'isDurationExpired' => $isDurationExpired,
            'durationMinutes' => $durationMinutes,
            'remainingSeconds' => $remainingSeconds,
            'isNotStarted' => $isNotStarted,
            'startTime' => $startTime,
            'awaitingConfirm' => $session->awaiting_confirmation,
            'consent' => $consent,
            'publishedConsent' => $publishedConsent,
            'fontSizeClass' => $fontSizeClass,
        ]);
    }

    /**
     * Kirim pesan stakeholder + Natural Language Intent Parsing + Guardrail Fakta Sumber + Mode Normal.
     */
    public function sendMessage(Request $request, InterviewSession $session)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $this->authorizeSessionOwner($session);
        $session->load(['project.consent', 'stakeholder.ticket']);

        // 0) Wajib sudah memberikan consent eksplisit
        if ($session->requiresConsentGateway() || $session->session_state === InterviewSession::SESSION_DECLINED) {
            if ($request->wantsJson()) {
                return response()->json([
                    'error' => __('Persetujuan AI-Consent diperlukan sebelum memulai percakapan.'),
                    'redirect' => route('interview.consent.show', $session->id),
                ], 403);
            }

            return redirect()->route('interview.consent.show', $session->id);
        }

        // 0b) Jika sedang dijeda (paused) -> input dibekukan tanpa auto-resume
        if ($session->session_state === InterviewSession::SESSION_PAUSED) {
            if ($request->wantsJson()) {
                return response()->json([
                    'error' => __('Sesi sedang dijeda. Konfirmasi kesiapan dan klik Lanjutkan Wawancara untuk meneruskan.'),
                ], 422);
            }

            return back()->withErrors([
                'content' => __('Sesi sedang dijeda. Klik Lanjutkan Wawancara setelah Anda siap.'),
            ]);
        }

        $ticket = $session->stakeholder->ticket;
        if (! $ticket) {
            abort(404);
        }

        $now = now();
        $startTime = $ticket->start_time;
        $isNotStarted = $startTime && $now->lt($startTime);

        if ($session->status === 'completed' || $session->session_state === InterviewSession::SESSION_COMPLETED) {
            if ($request->wantsJson()) {
                return response()->json(['error' => __('Sesi ini sudah diakhiri.')], 422);
            }

            return back()->withErrors([
                'content' => __('Sesi ini sudah diakhiri. Anda dapat meninjau transkrip pada halaman Review Transkrip.'),
            ]);
        }

        if ($isNotStarted) {
            if ($request->wantsJson()) {
                return response()->json(['error' => __('Wawancara belum dimulai.')], 422);
            }

            return back()->withErrors([
                'content' => __('Sesi wawancara belum dimulai. Silakan kembali pada :time.', ['time' => $startTime->format('d M Y H:i')]),
            ]);
        }

        // Batas selesai wawancara mengikuti Perkiraan Durasi AI-Consent (bukan jadwal kedaluwarsa tiket)
        if ($session->isDurationExpired()) {
            $this->finalizeSessionToReview($session);
            $durationLabel = $session->resolvedDurationMinutes();
            $msg = __('Durasi wawancara (:minutes menit) telah selesai. Data Anda ditahan (held) dan Anda diarahkan ke halaman Review Transkrip.', [
                'minutes' => $durationLabel ?? '-',
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'duration_expired' => true,
                    'error' => $msg,
                    'redirect' => route('interview.review', $session->id),
                ], 422);
            }

            return redirect()
                ->route('interview.review', $session->id)
                ->with('info', $msg);
        }

        $text = trim($request->input('content'));

        // A) NATURAL LANGUAGE INTENT PARSING (AU4 / RV1 / RV2 / RV3)
        $intent = $this->intentService->detectIntent($text);
        if ($intent !== null) {
            return $this->handleNaturalLanguageIntent($request, $session, $intent, $text);
        }

        // B) GUARDRAIL FAKTA DI LUAR SUMBER RESMI (RMAR Set-up Check: tidak mengarang fakta)
        $unanswerableReply = $this->intentService->detectUnanswerableSourceQuestion(
            $text,
            $session->project?->consent,
            $session->consent_snapshot
        );
        if ($unanswerableReply !== null) {
            $userMsg = $session->messages()->create([
                'sender' => 'stakeholder',
                'content' => $text,
            ]);

            ConsentQuestion::create([
                'interview_session_id' => $session->id,
                'project_id' => $session->project_id,
                'user_id' => Auth::id(),
                'stage' => ConsentQuestion::STAGE_DURING_INTERVIEW,
                'question_text' => $text,
                'status' => ConsentQuestion::STATUS_OPEN,
            ]);

            $agentMsg = $session->messages()->create([
                'sender' => 'agent',
                'content' => $unanswerableReply,
                'is_question' => false,
                'validated' => true,
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'messages' => [$agentMsg],
                    'notification' => [
                        'type' => 'info',
                        'message' => __('Pertanyaan Anda dicatat untuk peneliti karena berada di luar dokumen sumber resmi.'),
                    ],
                ]);
            }

            return redirect()->route('interview.show', $session->id);
        }

        $lastId = 0;

        // C) Mode KONFIRMASI ringkasan (bila dipicu)
        if ($session->awaiting_confirmation) {
            $msg = $session->messages()->create([
                'sender' => 'stakeholder',
                'content' => $text,
            ]);
            $lastId = $msg->id;

            $lower = mb_strtolower($text, 'UTF-8');
            $containsYa = preg_match('/\b(ya|iya|yap|yup|yes|yeah|yep|sure|ok|okay|correct)\b/u', $lower);
            $containsSudah = str_contains($lower, 'sudah');
            $containsCukup = str_contains($lower, 'cukup');
            $containsYesPhrase = str_contains($lower, 'that is all') || str_contains($lower, "that's all") || str_contains($lower, 'nothing else') || str_contains($lower, 'no more');

            $containsBelum = str_contains($lower, 'belum');
            $containsKurang = str_contains($lower, 'kurang');
            $containsTidakPuas = str_contains($lower, 'tidak puas') || str_contains($lower, 'tidak sesuai') || str_contains($lower, 'tidak menggambarkan');
            $containsNo = preg_match('/\b(no|nope|nah)\b/u', $lower);
            $containsNotYet = str_contains($lower, 'not yet') || str_contains($lower, 'not complete') || str_contains($lower, 'not accurate') || str_contains($lower, 'missing');
            $containsLanjut = str_contains($lower, 'tambah') || str_contains($lower, 'ingin') || str_contains($lower, 'sebenarnya') || str_contains($lower, 'tapi') || str_contains($lower, 'namun') || str_contains($lower, 'koreksi') || str_contains($lower, 'salah') || str_contains($lower, 'ubah') || str_contains($lower, 'ganti') || str_contains($lower, 'lupa') || str_contains($lower, 'ketinggalan');
            $containsContinue = str_contains($lower, 'add') || str_contains($lower, 'actually') || str_contains($lower, 'but') || str_contains($lower, 'however') || str_contains($lower, 'correction') || str_contains($lower, 'wrong') || str_contains($lower, 'change') || str_contains($lower, 'forgot') || str_contains($lower, 'continue');

            $containsTidakAdaTambahan = str_contains($lower, 'tidak ada tambahan') || str_contains($lower, 'tidak ada yang perlu ditambahkan') || str_contains($lower, 'cukup itu saja') || str_contains($lower, 'sudah cukup');
            $containsNoMore = str_contains($lower, 'no additional') || str_contains($lower, 'no need to add') || $containsYesPhrase;

            $isNo = ($containsBelum || $containsKurang || $containsTidakPuas || $containsLanjut || $containsNo || $containsNotYet || $containsContinue) && ! $containsTidakAdaTambahan && ! $containsNoMore;
            $isYes = $containsTidakAdaTambahan || $containsNoMore || (($containsYa || $containsSudah || $containsCukup) && ! $isNo);

            if (! $isYes && ! $isNo && str_word_count($text) > 5) {
                $isNo = true;
            }

            if ($isYes && ! $isNo) {
                $this->finalizeSessionToReview($session);

                if ($request->wantsJson()) {
                    return response()->json([
                        'redirect' => route('interview.review', $session->id),
                    ]);
                }

                return redirect()
                    ->route('interview.review', $session->id)
                    ->with('success', __('Sesi diakhiri. Silakan tinjau, koreksi, atau kecualikan bagian transkrip Anda dan tentukan izin penggunaan data.'));
            }

            if ($isNo && ! $isYes) {
                $session->update(['awaiting_confirmation' => false]);

                $session->messages()->create([
                    'sender' => 'agent',
                    'content' => __('Baik, mari kita lanjutkan. Bagian mana dari proses kerja atau kebutuhan Anda yang menurut Anda belum kita bahas secara mendalam?'),
                    'is_question' => true,
                    'validated' => true,
                ]);

                if ($request->wantsJson()) {
                    $newMessages = $session->messages()->where('id', '>', $lastId)->get();

                    return response()->json([
                        'messages' => $newMessages,
                        'notification' => [
                            'type' => 'info',
                            'message' => __('Sesi dilanjutkan kembali untuk menggali kebutuhan lebih dalam.'),
                        ],
                    ]);
                }

                return redirect()->route('interview.show', $session->id);
            }

            $session->messages()->create([
                'sender' => 'agent',
                'content' => __('Terima kasih. Apakah ringkasan tadi sudah cukup menggambarkan kebutuhan Anda, atau masih ada hal penting yang perlu ditambahkan?'),
                'is_question' => true,
                'validated' => true,
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'messages' => $session->messages()->where('id', '>', $lastId)->get(),
                ]);
            }

            return redirect()->route('interview.show', $session->id);
        }

        // D) Mode percakapan normal
        $msg = $session->messages()->create([
            'sender' => 'stakeholder',
            'content' => $text,
        ]);
        $lastId = $msg->id;

        if ($request->wantsJson()) {
            $sessionId = $session->id;
            $locale = app()->getLocale();

            dispatch(function () use ($sessionId, $locale) {
                if (is_string($locale) && $locale !== '') {
                    app()->setLocale($locale);
                }

                $session = InterviewSession::with(['stakeholder.user', 'stakeholder.ticket', 'project.consent'])->find($sessionId);
                // Guardrail RV1/RV3: Jika peserta sudah pause/stop, batalkan generasi AI seketika!
                if (! $session || $session->status !== 'ongoing' || $session->session_state !== InterviewSession::SESSION_ONGOING) {
                    return;
                }

                try {
                    set_time_limit(120);

                    $service = app(InterviewSessionService::class);

                    if ($service->shouldEndBasedOnGoal($session)) {
                        $service->generateAndStoreSummary($session);

                        return;
                    }

                    $result = $service->handleTurn($session);
                    // Cek ulang state sebelum fallback bila user menekan Stop/Pause saat LLM berjalan
                    $session->refresh();
                    if ($session->session_state !== InterviewSession::SESSION_ONGOING) {
                        return;
                    }

                    if (! $result) {
                        $session->messages()->create([
                            'sender' => 'agent',
                            'content' => __('Baik. Untuk memperjelas, bagian mana dari proses kerja Anda yang paling sering menyita waktu atau paling sering menimbulkan kendala?'),
                            'is_question' => true,
                            'validated' => true,
                        ]);
                    }
                } catch (\Throwable $e) {
                    Log::error('Async interview generation failed', [
                        'session_id' => $sessionId,
                        'error' => $e->getMessage(),
                    ]);

                    $session->refresh();
                    if ($session->session_state !== InterviewSession::SESSION_ONGOING) {
                        return;
                    }

                    try {
                        $session->messages()->create([
                            'sender' => 'agent',
                            'content' => __('Baik, saya tangkap. Untuk melanjutkan, bisa ceritakan contoh kasus terbaru yang Anda alami terkait proses tersebut (kapan terjadi dan apa dampaknya)?'),
                            'is_question' => true,
                            'validated' => true,
                        ]);
                    } catch (\Throwable $e2) {
                    }
                }
            })->afterResponse();

            return response()->json([
                'processing' => true,
                'poll_url' => route('interview.poll', $session->id, false),
                'after_id' => $lastId,
            ], 202);
        }

        return redirect()->route('interview.show', $session->id);
    }

    /**
     * Tangani perintah kontrol yang diketik lewat bahasa alami (AU4 / RV1 / RV2 / RV3).
     */
    protected function handleNaturalLanguageIntent(Request $request, InterviewSession $session, string $intent, string $rawText)
    {
        if ($intent === 'skip') {
            return $this->performSkip($request, $session);
        }

        if ($intent === 'pause') {
            return $this->performPause($request, $session);
        }

        if ($intent === 'stop') {
            return $this->performStop($request, $session);
        }

        if ($intent === 'delete_last') {
            $lastStakeholderMsg = $session->messages()
                ->where('sender', 'stakeholder')
                ->where('is_redacted', false)
                ->latest('id')
                ->first();

            if ($lastStakeholderMsg) {
                $lastStakeholderMsg->update([
                    'is_redacted' => true,
                    'redacted_at' => now(),
                ]);
                $session->increment('transcript_version');
            }

            $reply = $session->messages()->create([
                'sender' => 'agent',
                'content' => $lastStakeholderMsg
                    ? __('Baik, jawaban terakhir Anda telah ditandai dikecualikan/dihapus (redacted) dari transkrip dan tidak akan disertakan dalam analisis. Anda dapat melanjutkan atau menjeda kapan saja.')
                    : __('Tidak ada jawaban sebelumnya yang ditemukan untuk dihapus. Anda dapat melanjutkan atau menggunakan tombol kontrol di atas kapan saja.'),
                'is_question' => false,
                'validated' => true,
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'messages' => [$reply],
                    'intent' => 'delete_last',
                    'notification' => ['type' => 'info', 'message' => __('Jawaban terakhir telah dikecualikan dari transkrip.')],
                ]);
            }

            return redirect()->route('interview.show', $session->id)
                ->with('info', __('Jawaban terakhir telah ditandai dihapus/dikecualikan dari transkrip.'));
        }

        // 'confused' (RV2 trigger)
        $consent = $session->project?->consent;
        $researcher = $consent?->reviewer_name ?: ($consent?->pic_name ?: __('Peneliti Penanggung Jawab'));
        $contact = $consent?->reviewer_contact ?: trim(($consent?->pic_email ?? '') . ($consent?->pic_phone ? ' / ' . $consent?->pic_phone : ''));

        $reply = $session->messages()->create([
            'sender' => 'agent',
            'content' => __(
                'Tidak masalah jika Anda merasa bingung atau ragu. Anda tidak perlu melanjutkan sekarang—Anda dapat menekan tombol "Jeda Sesi" di atas, melewati pertanyaan ini, atau menghubungi :researcher (:contact) untuk klarifikasi.',
                ['researcher' => $researcher, 'contact' => $contact !== '' ? $contact : __('menu Hak Saya & Kontak')]
            ),
            'is_question' => false,
            'validated' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'messages' => [$reply],
                'intent' => 'confused',
            ]);
        }

        return redirect()->route('interview.show', $session->id);
    }

    /**
     * POST /interview/{session}/skip — [Lewati (Skip)]
     */
    public function skipQuestion(Request $request, InterviewSession $session)
    {
        $this->authorizeSessionOwner($session);

        return $this->performSkip($request, $session);
    }

    protected function performSkip(Request $request, InterviewSession $session)
    {
        if ($session->session_state !== InterviewSession::SESSION_ONGOING) {
            return $request->wantsJson()
                ? response()->json(['error' => __('Sesi tidak sedang berjalan.')], 422)
                : back();
        }

        $lastQuestion = $session->messages()
            ->where('sender', 'agent')
            ->where('is_question', true)
            ->latest('id')
            ->first();

        if ($lastQuestion) {
            $lastQuestion->update(['is_skipped' => true]);
        }

        $nextMsg = $session->messages()->create([
            'sender' => 'agent',
            'content' => __('Baik, pertanyaan sebelumnya kita lewati tanpa masalah. Mari beralih ke topik lain: fitur atau dukungan sistem seperti apa yang paling Anda harapkan untuk mempermudah pekerjaan Anda sehari-hari?'),
            'is_question' => true,
            'validated' => true,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'intent' => 'skip',
                'messages' => [$nextMsg],
                'notification' => ['type' => 'info', 'message' => __('Pertanyaan dilewati. CORA berpindah ke topik berikutnya.')],
            ]);
        }

        return redirect()
            ->route('interview.show', $session->id)
            ->with('info', __('Pertanyaan sebelumnya dilewati. CORA berpindah ke topik berikutnya.'));
    }

    /**
     * POST /interview/{session}/pause — [Jeda (Pause)]
     */
    public function pauseSession(Request $request, InterviewSession $session)
    {
        $this->authorizeSessionOwner($session);

        return $this->performPause($request, $session);
    }

    protected function performPause(Request $request, InterviewSession $session)
    {
        if ($session->session_state === InterviewSession::SESSION_COMPLETED) {
            return $request->wantsJson()
                ? response()->json(['error' => __('Sesi sudah diakhiri.')], 422)
                : back();
        }

        $session->update([
            'session_state' => InterviewSession::SESSION_PAUSED,
            'paused_at' => now(),
            'data_usage_state' => InterviewSession::DATA_HELD,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'intent' => 'pause',
                'session_state' => InterviewSession::SESSION_PAUSED,
                'redirect' => route('interview.show', $session->id),
            ]);
        }

        return redirect()
            ->route('interview.show', $session->id)
            ->with('info', __('Sesi wawancara telah dijeda. Tidak ada auto-resume—Anda dapat melanjutkan kembali kapan saja setelah mengonfirmasi kesiapan Anda.'));
    }

    /**
     * POST /interview/{session}/resume — [Lanjutkan Wawancara] (RV4: Konfirmasi eksplisit tanpa auto-resume)
     */
    public function resumeSession(Request $request, InterviewSession $session)
    {
        $this->authorizeSessionOwner($session);

        $request->validate([
            'confirm_ready' => ['accepted'],
        ], [
            'confirm_ready.accepted' => __('Centang konfirmasi kesiapan terlebih dahulu sebelum melanjutkan sesi dari jeda (RV4).'),
        ]);

        if ($session->session_state !== InterviewSession::SESSION_PAUSED) {
            return redirect()->route('interview.show', $session->id);
        }

        $additionalPaused = $session->paused_at
            ? max(0, now()->getTimestamp() - $session->paused_at->getTimestamp())
            : 0;

        $session->update([
            'session_state' => InterviewSession::SESSION_ONGOING,
            'paused_at' => null,
            'paused_seconds' => (int) ($session->paused_seconds ?? 0) + $additionalPaused,
        ]);

        return redirect()
            ->route('interview.show', $session->id)
            ->with('success', __('Sesi wawancara dilanjutkan kembali. Anda tetap dapat melewati pertanyaan, menjeda, atau mengakhiri sesi kapan saja.'));
    }

    /**
     * POST /interview/{session}/stop — [Akhiri Sesi (Stop)]
     * Membedakan penghentian chat dari penghapusan/penarikan izin data (RV1/RV3),
     * dan langsung mengarahkan peserta ke Review Transkrip.
     */
    public function stopSession(Request $request, InterviewSession $session)
    {
        $this->authorizeSessionOwner($session);

        return $this->performStop($request, $session);
    }

    /**
     * POST /interview/{session}/timeout — Auto-finish saat countdown Perkiraan Durasi AI-Consent menyentuh 00:00.
     * Tetap menahan data (held) dan mengarahkan peserta ke halaman Review Transkrip.
     */
    public function timeoutSession(Request $request, InterviewSession $session)
    {
        $this->authorizeSessionOwner($session);
        $session->load(['project.consent']);

        if ($session->status !== 'completed' && $session->session_state !== InterviewSession::SESSION_COMPLETED) {
            if (! $session->isDurationExpired(3)) {
                return response()->json([
                    'expired' => false,
                    'remaining_seconds' => $session->remainingDurationSeconds(),
                ]);
            }

            $this->finalizeSessionToReview($session);
        }

        $minutes = $session->resolvedDurationMinutes();
        $message = __('Durasi wawancara (:minutes menit) telah selesai. Data Anda ditahan (held) sampai Anda meninjaunya pada halaman Review Transkrip.', [
            'minutes' => $minutes ?? '-',
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'expired' => true,
                'message' => $message,
                'redirect' => route('interview.review', $session->id),
            ]);
        }

        return redirect()
            ->route('interview.review', $session->id)
            ->with('info', $message);
    }

    protected function performStop(Request $request, InterviewSession $session)
    {
        $this->finalizeSessionToReview($session);

        if ($request->wantsJson()) {
            return response()->json([
                'intent' => 'stop',
                'session_state' => InterviewSession::SESSION_COMPLETED,
                'transcript_state' => InterviewSession::TRANSCRIPT_REVIEW_PENDING,
                'data_usage_state' => InterviewSession::DATA_HELD,
                'redirect' => route('interview.review', $session->id),
            ]);
        }

        return redirect()
            ->route('interview.review', $session->id)
            ->with('success', __('Wawancara dihentikan seketika. Data Anda saat ini ditahan (held). Silakan tinjau transkrip, lakukan koreksi/penghapusan jika perlu, dan tentukan pilihan penggunaan data Anda.'));
    }

    protected function finalizeSessionToReview(InterviewSession $session): void
    {
        $consent = $session->project?->consent;
        $reviewDays = (int) ($consent?->transcript_review_days ?: 7);
        $withdrawalDays = (int) ($consent?->withdrawal_deadline_days ?: 14);

        $session->update([
            'status' => 'completed',
            'session_state' => InterviewSession::SESSION_COMPLETED,
            'transcript_state' => $session->transcript_state === InterviewSession::TRANSCRIPT_CONFIRMED
                ? InterviewSession::TRANSCRIPT_CONFIRMED
                : InterviewSession::TRANSCRIPT_REVIEW_PENDING,
            // Stop BUKAN berarti izin analisis & BUKAN berarti penghapusan otomatis -> tetap ditahan (held) sampai peserta memutuskan di halaman review!
            'data_usage_state' => in_array($session->data_usage_state, [
                InterviewSession::DATA_WITHDRAWN,
                InterviewSession::DATA_DELETING,
                InterviewSession::DATA_DELETED,
            ], true) ? $session->data_usage_state : InterviewSession::DATA_HELD,
            'awaiting_confirmation' => false,
            'paused_at' => null,
            'ended_at' => $session->ended_at ?? now(),
            'review_deadline_at' => $session->review_deadline_at ?? now()->addDays($reviewDays),
            'withdrawal_deadline_at' => $session->withdrawal_deadline_at ?? now()->addDays($withdrawalDays),
        ]);
    }

    /**
     * POST /interview/{session}/abandon — Penanganan disconnect / tab ditutup.
     */
    public function markAbandoned(Request $request, InterviewSession $session)
    {
        $this->authorizeSessionOwner($session);

        if ($session->session_state === InterviewSession::SESSION_ONGOING) {
            $session->update([
                'session_state' => InterviewSession::SESSION_ABANDONED,
                'data_usage_state' => InterviewSession::DATA_HELD,
            ]);
        }

        return response()->json(['status' => 'held']);
    }

    /**
     * POST /interview/{session}/preferences — Preferensi komunikasi RE3 (bahasa & ukuran teks).
     */
    public function updatePreferences(Request $request, InterviewSession $session)
    {
        $this->authorizeSessionOwner($session);

        $validated = $request->validate([
            'preferred_font_size' => ['nullable', 'in:normal,large,xlarge'],
            'preferred_language' => ['nullable', 'in:id,en'],
        ]);

        $updates = [];
        if (! empty($validated['preferred_font_size'])) {
            $updates['preferred_font_size'] = $validated['preferred_font_size'];
        }
        if (! empty($validated['preferred_language'])) {
            $updates['preferred_language'] = $validated['preferred_language'];
            session(['locale' => $validated['preferred_language']]);
            Cookie::queue('locale', $validated['preferred_language'], 525600);
            App::setLocale($validated['preferred_language']);
        }

        if (! empty($updates)) {
            $session->update($updates);
        }

        return back()->with('success', __('Preferensi tampilan/bahasa Anda diperbarui.'));
    }

    public function poll(Request $request, InterviewSession $session)
    {
        if (! $request->expectsJson()) {
            abort(404);
        }

        $this->authorizeSessionOwner($session);

        if (! $session->stakeholder->ticket) {
            abort(404);
        }

        $afterId = (int) $request->query('after_id', 0);

        $newMessages = $session->messages()
            ->where('id', '>', $afterId)
            ->where('is_redacted', false)
            ->where(function ($q) {
                $q->where('sender', 'stakeholder')
                    ->orWhere(function ($q2) {
                        $q2->where('sender', 'agent')
                            ->where(function ($q3) {
                                $q3->where('is_question', false)
                                    ->orWhere('validated', true);
                            });
                    });
            })
            ->orderBy('id')
            ->get();

        return response()->json([
            'messages' => $newMessages,
            'session_state' => $session->session_state,
            'awaiting_confirmation' => (bool) $session->awaiting_confirmation,
        ]);
    }

    public function summary(InterviewSession $session)
    {
        $this->authorizeSessionOwner($session);

        return redirect()->route('interview.review', $session->id);
    }

    public function requestEnd(InterviewSession $session, Request $request)
    {
        $this->authorizeSessionOwner($session);

        return $this->performStop($request, $session);
    }

    public function index()
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }
        $user = User::findOrFail($userId);

        $stakeholders = $user->stakeholders()->with(['project', 'sessions'])->get();

        $sessions = InterviewSession::whereIn(
            'stakeholder_id',
            $stakeholders->pluck('id')
        )
            ->whereHas('stakeholder', function ($q) {
                $q->whereNotNull('ticket_id');
            })
            ->with(['project.consent', 'messages', 'stakeholder.ticket'])
            ->latest()
            ->get();

        foreach ($sessions as $s) {
            if (
                $s->status !== 'completed'
                && $s->session_state === InterviewSession::SESSION_ONGOING
                && $s->isDurationExpired()
            ) {
                $this->finalizeSessionToReview($s);
            }
        }

        return view('stakeholder.interview_index', compact('sessions'));
    }
}
