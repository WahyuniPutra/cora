<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\ConsentQuestion;
use App\Models\DataWithdrawal;
use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\ProjectConsent;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ConsentController extends Controller
{
    protected function authorizeStakeholderSession(InterviewSession $session): void
    {
        $userId = Auth::id();
        if (! $userId || ! $session->stakeholder || (int) $session->stakeholder->user_id !== (int) $userId) {
            abort(403);
        }
    }

    /**
     * GET /interview/{session}/consent
     * Pre-Interview Explicit AI-Consent Gateway (ME1, ME2, ME4, AU1, AU2, RE3).
     * Hanya menampilkan versi published_snapshot yang telah ditinjau peneliti (ME4).
     */
    public function show(InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);
        $session->load(['project.consent.approver', 'stakeholder.user', 'consentQuestions']);

        if ($session->session_state === InterviewSession::SESSION_DECLINED) {
            return view('stakeholder.consent_declined', [
                'session' => $session,
                'consent' => $session->project?->consent,
            ]);
        }

        if (! $session->requiresConsentGateway() && in_array($session->session_state, [
            InterviewSession::SESSION_ONGOING,
            InterviewSession::SESSION_PAUSED,
        ], true)) {
            return redirect()->route('interview.show', $session);
        }

        $consent = $session->project?->consent;
        $published = $consent ? $consent->publishedViewData() : null;

        return view('stakeholder.consent_gateway', [
            'session' => $session,
            'project' => $session->project,
            'consent' => $consent,
            'published' => $published,
            'questions' => $session->consentQuestions()->latest()->get(),
        ]);
    }

    /**
     * POST /interview/{session}/consent/accept
     * [I Agree and Begin] -> Simpan timestamp, versi, pilihan opsional (kutipan & reuse),
     * snapshot ME4, preferensi RE3 -> buka room wawancara.
     */
    public function accept(Request $request, InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);
        $session->load(['project.consent']);

        $validated = $request->validate([
            'mandatory_consent' => ['accepted'],
            'allow_quotes' => ['nullable', 'boolean'],
            'allow_reuse' => ['nullable', 'boolean'],
            'preferred_language' => ['nullable', 'in:id,en'],
            'preferred_font_size' => ['nullable', 'in:normal,large,xlarge'],
        ], [
            'mandatory_consent.accepted' => __('Anda harus mencentang persetujuan wajib pemrosesan percakapan teks untuk memulai wawancara.'),
        ]);

        $consent = $session->project?->consent;
        $published = $consent ? $consent->publishedViewData() : null;

        if ($consent && ! $published) {
            return back()->withErrors([
                'consent' => __('Instrumen AI-Consent proyek ini belum ditandatangani peneliti (ME4). Wawancara sementara ditahan.'),
            ]);
        }

        $preferredLang = $validated['preferred_language'] ?? app()->getLocale();
        if (in_array($preferredLang, ['id', 'en'], true)) {
            session(['locale' => $preferredLang]);
            Cookie::queue('locale', $preferredLang, 525600);
            App::setLocale($preferredLang);
        }

        $durationMinutes = $published['estimated_duration_minutes']
            ?? $consent?->estimated_duration_minutes;
        $durationMinutes = is_numeric($durationMinutes) && (int) $durationMinutes > 0
            ? (int) $durationMinutes
            : null;

        $startedNow = now();

        $session->update([
            'consent_version' => $published['version'] ?? ($consent?->version ?? '1.0'),
            'consent_given_at' => $startedNow,
            'consent_declined_at' => null,
            'allow_quotes' => $request->boolean('allow_quotes'),
            'allow_reuse' => $request->boolean('allow_reuse'),
            'preferred_language' => $preferredLang,
            'preferred_font_size' => $validated['preferred_font_size'] ?? 'normal',
            'session_state' => InterviewSession::SESSION_ONGOING,
            'transcript_state' => InterviewSession::TRANSCRIPT_DRAFT,
            'data_usage_state' => InterviewSession::DATA_HELD,
            'status' => 'ongoing',
            'started_at' => $startedNow,
            'duration_limit_minutes' => $durationMinutes,
            'paused_seconds' => 0,
            'consent_snapshot' => $published,
        ]);

        return redirect()
            ->route('interview.show', $session)
            ->with('success', __('Persetujuan Anda telah dicatat. Anda dapat melewati pertanyaan, menjeda, atau mengakhiri sesi kapan saja.'));
    }

    /**
     * POST /interview/{session}/consent/question
     * [I Have a Question] -> Catat pertanyaan ke consent_questions (agar tampil di Elicitor Report)
     * sementara sesi tetap ditahan.
     */
    public function askQuestion(Request $request, InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);

        $validated = $request->validate([
            'question_text' => ['required', 'string', 'max:3000'],
            'stage' => ['nullable', 'in:pre_interview,during_interview,post_interview'],
        ]);

        ConsentQuestion::create([
            'interview_session_id' => $session->id,
            'project_id' => $session->project_id,
            'user_id' => Auth::id(),
            'stage' => $validated['stage'] ?? ConsentQuestion::STAGE_PRE_INTERVIEW,
            'question_text' => trim($validated['question_text']),
            'status' => ConsentQuestion::STATUS_OPEN,
        ]);

        return back()->with('success', __('Pertanyaan Anda telah dicatat untuk peneliti dan akan ditampilkan pada laporan persetujuan. Sesi tetap ditahan sampai Anda siap melanjutkan.'));
    }

    /**
     * POST /interview/{session}/consent/decline
     * [I Decline] -> Catat penolakan administratif tanpa paksaan & hentikan alur (tidak ada chat / panggilan AI).
     */
    public function decline(InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);

        $session->update([
            'consent_declined_at' => now(),
            'session_state' => InterviewSession::SESSION_DECLINED,
            'transcript_state' => InterviewSession::TRANSCRIPT_DRAFT,
            'data_usage_state' => InterviewSession::DATA_HELD,
            'status' => 'completed',
            'ended_at' => now(),
        ]);

        return redirect()->route('interview.consent.show', $session);
    }

    /**
     * GET /interview/{session}/consent/document/{type}
     * Tautan unduh dokumen resmi Explanatory Statement / Consent Form bagi stakeholder.
     */
    public function downloadDocument(InterviewSession $session, string $type)
    {
        $this->authorizeStakeholderSession($session);

        if (! in_array($type, ['explanatory_statement', 'consent_form'], true)) {
            abort(404);
        }

        $consent = $session->project?->consent;
        if (! $consent) {
            abort(404);
        }

        $path = $consent->{"{$type}_path"};
        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        $downloadName = $consent->{"{$type}_original_name"} ?: basename($path);
        $headers = [];
        if (strtolower(pathinfo($downloadName, PATHINFO_EXTENSION)) === 'md') {
            $headers['Content-Type'] = 'text/markdown; charset=UTF-8';
        }

        return Storage::disk('local')->download($path, $downloadName, $headers);
    }

    /**
     * GET /interview/{session}/review
     * Post-Interview Granular Transcript Review (Koreksi per baris, Redaksi per baris,
     * Konfirmasi Salinan TERPISAH dari Izin Analisis Riset, & Pilihan Follow-up Terpisah).
     */
    public function review(InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);

        return $this->renderReviewPage($session);
    }

    /**
     * GET /interview/review/{token}
     * Akses Review Nanti melalui tautan aman terbatas waktu.
     */
    public function reviewByToken(string $token)
    {
        $session = InterviewSession::where('review_token', $token)->firstOrFail();

        if ($session->review_deadline_at && now()->gt($session->review_deadline_at)) {
            abort(410, __('Tautan review transkrip sudah melewati batas waktu yang ditetapkan.'));
        }

        return $this->renderReviewPage($session);
    }

    protected function renderReviewPage(InterviewSession $session)
    {
        $session->load([
            'messages' => fn ($q) => $q->orderBy('created_at', 'asc'),
            'consentQuestions' => fn ($q) => $q->latest(),
            'project.consent.approver',
            'stakeholder.user',
        ]);

        $consent = $session->project?->consent;
        $published = $session->consent_snapshot ?: ($consent ? $consent->publishedViewData() : null);

        return view('stakeholder.transcript_review', [
            'session' => $session,
            'project' => $session->project,
            'consent' => $consent,
            'published' => $published,
            'messages' => $session->messages,
            'consentSummary' => $session->buildConsentSummaryData(),
        ]);
    }

    /**
     * POST /interview/{session}/review/messages/{message}/correct
     */
    public function correctMessage(Request $request, InterviewSession $session, Message $message)
    {
        $this->authorizeStakeholderSession($session);

        if ((int) $message->session_id !== (int) $session->id) {
            abort(404);
        }

        $validated = $request->validate([
            'corrected_content' => ['required', 'string', 'max:5000'],
        ]);

        $message->update([
            'corrected_content' => trim($validated['corrected_content']),
            'is_redacted' => false,
            'corrected_at' => now(),
            'redacted_at' => null,
        ]);

        $session->increment('transcript_version');

        return back()->with('success', __('Koreksi teks pada baris pesan telah disimpan.'));
    }

    /**
     * POST /interview/{session}/review/messages/{message}/redact
     */
    public function redactMessage(InterviewSession $session, Message $message)
    {
        $this->authorizeStakeholderSession($session);

        if ((int) $message->session_id !== (int) $session->id) {
            abort(404);
        }

        $message->update([
            'is_redacted' => true,
            'redacted_at' => now(),
        ]);

        $session->increment('transcript_version');

        return back()->with('success', __('Bagian pesan tersebut ditandai dikecualikan/dihapus (redacted) dan tidak akan disalin ke receipt, laporan elicitor, maupun analisis riset.'));
    }

    /**
     * POST /interview/{session}/review/confirm
     * PERBAIKAN EMAIL (§4.3): Konfirmasi salinan transkrip DIPISAH secara ketat dari Izin Analisis Riset!
     * Peserta DAPAT mengonfirmasi salinannya sekaligus MENOLAK / tidak mencentang analisis riset.
     */
    public function confirmReview(Request $request, InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);
        $session->load(['project.consent']);

        $validated = $request->validate([
            'confirm_transcript_copy' => ['accepted'],
            'authorize_research_analysis' => ['nullable', 'boolean'],
            'allow_quotes' => ['nullable', 'boolean'],
            'allow_reuse' => ['nullable', 'boolean'],
            'allow_followup' => ['required', 'in:0,1'],
            'post_question' => ['nullable', 'string', 'max:3000'],
        ], [
            'confirm_transcript_copy.accepted' => __('Centang konfirmasi salinan transkrip terlebih dahulu sebelum menyimpan keputusan Anda.'),
            'allow_followup.required' => __('Silakan pilih apakah Anda bersedia mengikuti wawancara lanjutan (follow-up).'),
        ]);

        $allowAnalysis = $request->boolean('authorize_research_analysis');
        $consent = $session->project?->consent;

        $withdrawalDeadline = $session->withdrawal_deadline_at;
        if (! $withdrawalDeadline && $consent && $consent->withdrawal_deadline_days) {
            $withdrawalDeadline = now()->addDays((int) $consent->withdrawal_deadline_days);
        }

        if (! empty(trim((string) ($validated['post_question'] ?? '')))) {
            ConsentQuestion::create([
                'interview_session_id' => $session->id,
                'project_id' => $session->project_id,
                'user_id' => Auth::id(),
                'stage' => ConsentQuestion::STAGE_POST_INTERVIEW,
                'question_text' => trim($validated['post_question']),
                'status' => ConsentQuestion::STATUS_OPEN,
            ]);
        }

        $session->update([
            'status' => 'completed',
            'session_state' => InterviewSession::SESSION_COMPLETED,
            'transcript_state' => InterviewSession::TRANSCRIPT_CONFIRMED,
            'transcript_confirmed_at' => now(),
            // PEMISAHAN MUTLAK: hanya 'allowed' jika peserta EKSPLISIT mencentang authorize_research_analysis!
            // Jika tidak dicentang, status menjadi 'declined' (tetap dikecualikan dari analisis & ekspor!).
            'data_usage_state' => $allowAnalysis ? InterviewSession::DATA_ALLOWED : InterviewSession::DATA_DECLINED,
            'analysis_authorized_at' => $allowAnalysis ? now() : null,
            'analysis_declined_at' => $allowAnalysis ? null : now(),
            'allow_quotes' => $allowAnalysis ? $request->boolean('allow_quotes') : false,
            'allow_reuse' => $allowAnalysis ? $request->boolean('allow_reuse') : false,
            'allow_followup' => $validated['allow_followup'] === '1',
            'withdrawal_deadline_at' => $withdrawalDeadline,
            'ended_at' => $session->ended_at ?? now(),
        ]);

        $msg = $allowAnalysis
            ? __('Salinan transkrip Anda dikonfirmasi dan izin analisis riset telah disimpan. Berikut kartu tanda terima hak (Participant Receipt) Anda.')
            : __('Salinan transkrip Anda telah dikonfirmasi, dan sesuai pilihan Anda wawancara ini DIKECUALIKAN dari analisis riset serta ekspor proyek.');

        return redirect()
            ->route('interview.receipt', $session)
            ->with('success', $msg);
    }

    /**
     * POST /interview/{session}/review/later
     * [Review Later] -> Buat tautan aman terbatas waktu; data tetap dikarantina (held).
     */
    public function reviewLater(InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);
        $session->load(['project.consent']);

        $reviewDays = (int) ($session->project?->consent?->transcript_review_days ?: 7);
        $token = $session->review_token ?: Str::random(48);
        $deadline = now()->addDays($reviewDays);

        $session->update([
            'transcript_state' => InterviewSession::TRANSCRIPT_REVIEW_PENDING,
            'data_usage_state' => InterviewSession::DATA_HELD,
            'review_token' => $token,
            'review_deadline_at' => $deadline,
        ]);

        return back()->with('success', __(
            'Tautan aman Review Nanti telah dibuat dan berlaku hingga :deadline WIB. Data Anda tetap ditahan (held) dan tidak masuk analisis sampai Anda mengonfirmasi.',
            ['deadline' => $deadline->timezone('Asia/Jakarta')->format('d M Y, H:i')]
        ));
    }

    /**
     * POST /interview/{session}/review/withdraw
     * [Decline Data Use / Request Deletion] -> Langsung buat tiket penarikan data & blokir riset seketika.
     */
    public function requestWithdrawal(Request $request, InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);

        $note = trim((string) $request->input('requester_note', 'Diajukan langsung oleh peserta dari halaman Review/Receipt.'));

        DataWithdrawal::create([
            'project_id' => $session->project_id,
            'interview_session_id' => $session->id,
            'session_code' => $session->session_code,
            'channel' => DataWithdrawal::CHANNEL_WEB_FORM,
            'requester_note' => $note,
            'verification_status' => DataWithdrawal::VERIFICATION_VERIFIED,
            'status' => DataWithdrawal::STATUS_BLOCKED,
            'received_at' => now(),
            'blocked_at' => now(),
            'execution_outcome' => __('Diajukan oleh peserta melalui form web; sesi langsung diblokir dari riset (withdrawn) menunggu eksekusi penghapusan oleh admin sesuai SLA.'),
        ]);

        $session->update([
            'status' => 'completed',
            'session_state' => InterviewSession::SESSION_COMPLETED,
            'data_usage_state' => InterviewSession::DATA_WITHDRAWN,
            'allow_quotes' => false,
            'allow_reuse' => false,
            'ended_at' => $session->ended_at ?? now(),
        ]);

        return redirect()
            ->route('interview.receipt', $session)
            ->with('success', __('Permohonan penarikan dan penghapusan data untuk kode sesi :code telah dicatat. Data Anda langsung diblokir dari seluruh analisis riset.', [
                'code' => $session->session_code,
            ]));
    }

    /**
     * GET /interview/{session}/receipt
     * Stakeholder Copy / Participant Receipt (terisolasi per stakeholder, tanpa konten terhapus).
     */
    public function receipt(InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);

        return view('stakeholder.participant_receipt', $this->buildReceiptData($session));
    }

    /**
     * GET /interview/{session}/receipt/pdf
     */
    public function downloadReceiptPdf(InterviewSession $session)
    {
        $this->authorizeStakeholderSession($session);

        $data = $this->buildReceiptData($session);
        $pdf = Pdf::loadView('stakeholder.participant_receipt_pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download("participant-receipt-{$session->session_code}.pdf");
    }

    protected function buildReceiptData(InterviewSession $session): array
    {
        $session->load([
            'messages' => fn ($q) => $q->orderBy('created_at', 'asc'),
            'consentQuestions' => fn ($q) => $q->latest(),
            'project.consent.approver',
            'stakeholder.user',
        ]);

        $consent = $session->project?->consent;
        $published = $session->consent_snapshot ?: ($consent ? $consent->publishedViewData() : null);

        // HANYA pesan milik sesi ini yang TIDAK direksi (konten terhapus tidak pernah disalin!)
        $cleanTranscript = $session->isWithdrawnOrDeleted()
            ? collect()
            : $session->messages
                ->filter(fn (Message $m) => ! $m->is_redacted)
                ->values()
                ->map(fn (Message $m) => [
                    'sender' => $m->sender === 'agent' ? 'CORA (AI)' : ($session->stakeholder->user->name ?? 'Interviewee'),
                    'time' => optional($m->created_at)->timezone('Asia/Jakarta')->format('d M Y H:i') . ' WIB',
                    'content' => (string) $m->effectiveContent(),
                    'was_corrected' => $m->corrected_content !== null,
                ]);

        $whoCheckedIt = $published['who_checked_it'] ?? ($consent ? $consent->whoCheckedItDetails() : null);
        if (is_array($whoCheckedIt)) {
            $whoCheckedIt['statement'] = ProjectConsent::formatWhoCheckedItStatement($whoCheckedIt);
        }

        return [
            'session' => $session,
            'project' => $session->project,
            'consent' => $consent,
            'published' => $published,
            'consentSummary' => $session->buildConsentSummaryData(),
            'cleanTranscript' => $cleanTranscript,
            'whoCheckedIt' => $whoCheckedIt,
        ];
    }
}
