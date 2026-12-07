<?php

namespace Tests\Feature;

use App\Models\ConsentQuestion;
use App\Models\DataWithdrawal;
use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\Project;
use App\Models\ProjectConsent;
use App\Models\RmarEvaluation;
use App\Models\Stakeholder;
use App\Models\StakeholderSummary;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AiConsentFullAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin', 'name' => 'Dr. Alex Chen']);
    }

    private function makeStakeholderUser(string $name = 'Budi Stakeholder'): User
    {
        return User::factory()->create(['role' => 'stakeholder', 'name' => $name]);
    }

    private function completeConsentPayload(array $overrides = []): array
    {
        return array_merge([
            'version' => '1.0',
            'explanatory_statement' => UploadedFile::fake()->create('explanatory_statement_v1.pdf', 100, 'application/pdf'),
            'explanatory_statement_version' => 'ES-v1.0',
            'consent_form' => UploadedFile::fake()->create('consent_form_v1.pdf', 100, 'application/pdf'),
            'consent_form_version' => 'CF-v1.0',
            'simplified_summary' => 'CORA adalah agen AI murni teks tanpa rekaman audio/video. We may quote you if you agree.',
            'stakeholder_opening_notice' => 'CORA adalah agen AI murni teks tanpa rekaman audio/video. We may quote you if you agree.',
            'draft_ai_tool' => 'CORA / Google Gemini',
            'draft_ai_model' => 'gemini-2.5-flash',
            'draft_version' => 'draft-1.0',
            'reviewer_name' => 'Dr. Alex Chen',
            'reviewer_contact' => 'alex@upr.ac.id / +628123456789',
            'language_reviewer_name' => 'Dr. Sari Bahasa',
            'language_review_notes' => 'Makna terjemahan telah dijelaskan kembali sesuai dokumen sumber.',
            'intended_user_feedback_status' => ProjectConsent::FEEDBACK_NOT_TESTED,
            'study_title' => 'Studi Elisitasi Kebutuhan Akademik',
            'study_purpose' => 'Menggali kebutuhan layanan akademik.',
            'allowed_topics' => 'Alur layanan, kendala, harapan fitur.',
            'excluded_topics' => 'NIK, informasi medis.',
            'estimated_duration_minutes' => 20,
            'participant_criteria' => 'Staf akademik aktif.',
            'risks' => 'Ketidaknyamanan ringan terkait waktu wawancara.',
            'benefits' => 'Perbaikan sistem layanan akademik.',
            'compensation' => 'Tidak ada kompensasi finansial.',
            'pic_name' => 'Dr. Alex Chen',
            'pic_email' => 'alex@upr.ac.id',
            'pic_phone' => '+628123456789',
            'alt_contact_name' => 'Komite Etik',
            'alt_contact_email' => 'etik@upr.ac.id',
            'alt_contact_phone' => '+628198765432',
            'data_processed' => 'Teks percakapan wawancara dan transkrip (tanpa rekaman audio/video).',
            'ai_provider' => 'Google Gemini API (gemini-2.5-flash)',
            'ai_provider_retention_note' => 'Tunduk pada ketentuan logging sementara penyedia API.',
            'data_access_roles' => 'Tim peneliti utama.',
            'storage_location' => 'Server Lokal MySQL.',
            'retention_period' => '2 tahun setelah publikasi.',
            'analysis_usage_desc' => 'Transkrip terkonfirmasi digunakan untuk analisis kebutuhan.',
            'quotes_option_enabled' => '1',
            'quotes_option_desc' => 'We may quote you anonymously if you agree.',
            'reuse_option_enabled' => '1',
            'reuse_option_desc' => 'Anonymized data may be reused for future research if you agree.',
            'transcript_review_days' => 5,
            'transcript_review_start_trigger' => 'after_session_ended',
            'withdrawal_deadline_days' => 10,
            'withdrawal_start_trigger' => 'after_transcript_confirmed',
            'deletion_sla_days' => 3,
            'abandoned_session_retention_days' => 7,
            'anonymization_withdrawal_note' => 'Setelah anonimisasi permanen, penarikan individual tidak dapat dilakukan.',
        ], $overrides);
    }

    private function createProjectWithApprovedConsent(User $admin): Project
    {
        Storage::fake('local');
        $project = Project::create([
            'name' => 'Proyek CORA Full Test',
            'description' => 'Proyek uji penerimaan AI-Consent lengkap',
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.projects.consent.update', $project), $this->completeConsentPayload())
            ->assertRedirect(route('admin.projects.consent.edit', $project));

        $this->actingAs($admin)
            ->post(route('admin.projects.consent.approve', $project))
            ->assertSessionHasNoErrors();

        return $project->fresh(['consent']);
    }

    private function createActiveSession(Project $project, User $stakeholderUser, array $sessionOverrides = []): InterviewSession
    {
        $ticket = Ticket::create([
            'project_id' => $project->id,
            'label' => 'Staf Akademik',
            'max_uses' => 5,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHours(3),
            'expires_at' => now()->addHours(3),
            'goal' => '1. Menggali kebutuhan layanan.',
        ]);

        $stakeholder = Stakeholder::create([
            'user_id' => $stakeholderUser->id,
            'project_id' => $project->id,
            'ticket_id' => $ticket->id,
            'role_label' => 'Staf Akademik',
        ]);

        return InterviewSession::create(array_merge([
            'stakeholder_id' => $stakeholder->id,
            'project_id' => $project->id,
            'status' => 'ongoing',
            'session_state' => InterviewSession::SESSION_PENDING_CONSENT,
            'transcript_state' => InterviewSession::TRANSCRIPT_DRAFT,
            'data_usage_state' => InterviewSession::DATA_HELD,
            'started_at' => now(),
        ], $sessionOverrides));
    }

    /**
     * ME4 TEST (Email Poin 1 — Before release & Fictional text test "may" -> "will"):
     * - Elicitor previews, spots & fixes wording, rejects/approves passages, signs off.
     * - Unreviewed draft stays hidden from stakeholder.
     * - Stakeholder view shows sources, AI model, reviewer name & working contact.
     */
    public function test_me4_human_review_before_release_holds_unreviewed_text_and_shows_provenance(): void
    {
        $admin = $this->makeAdmin();
        $stakeholderUser = $this->makeStakeholderUser();
        $project = $this->createProjectWithApprovedConsent($admin);
        $session = $this->createActiveSession($project, $stakeholderUser);

        // 1. Ubah teks fiktif di draft: "we may quote you if you agree" -> "we will quote you"
        //    TANPA melakukan sign-off (approve)
        $mutatedPayload = $this->completeConsentPayload([
            'version' => '1.1',
            'stakeholder_opening_notice' => 'CORA murni teks. We will quote you in reports.',
            'quotes_option_desc' => 'We will quote you automatically.',
        ]);
        unset($mutatedPayload['explanatory_statement'], $mutatedPayload['consent_form']);

        $this->actingAs($admin)
            ->put(route('admin.projects.consent.update', $project), $mutatedPayload)
            ->assertRedirect(route('admin.projects.consent.edit', $project));

        $consent = $project->fresh()->consent;
        $this->assertEquals(ProjectConsent::STATUS_DRAFT, $consent->status);

        // Advisory detector mendeteksi "we will quote you"
        $advisories = implode(' ', $consent->advisoryWarnings());
        $this->assertStringContainsString('we will quote you', strtolower($advisories));

        // KRITIS ME4: Versi yang belum direview ("We will quote you") HARUS TETAP TERSEMBUNYI dari stakeholder!
        $this->actingAs($stakeholderUser)
            ->get(route('interview.consent.show', $session))
            ->assertOk()
            ->assertSee('We may quote you if you agree')
            ->assertDontSee('We will quote you in reports')
            ->assertSee('Dr. Alex Chen')
            ->assertSee('gemini-2.5-flash')
            ->assertSee('explanatory_statement_v1.pdf');

        // 2. Elicitor membuka Preview ME4, menandai satu bagian 'rejected' -> Approve wajib diblokir
        $this->actingAs($admin)
            ->get(route('admin.projects.consent.preview', $project))
            ->assertOk()
            ->assertSee('We will quote you in reports');

        $this->actingAs($admin)
            ->post(route('admin.projects.consent.review_passages', $project), [
                'stakeholder_opening_notice' => 'CORA murni teks. We will quote you in reports.',
                'passage_reviews' => [
                    'opening_summary' => ['status' => 'rejected', 'notes' => 'Ubah will kembali ke may'],
                ],
            ])
            ->assertRedirect(route('admin.projects.consent.preview', $project));

        $this->actingAs($admin)
            ->post(route('admin.projects.consent.approve', $project))
            ->assertSessionHasErrors('consent');

        // 3. Elicitor memperbaiki redaksi di Preview ME4 & menandai 'edited' -> Sign-off berhasil
        $this->actingAs($admin)
            ->post(route('admin.projects.consent.review_passages', $project), [
                'stakeholder_opening_notice' => 'CORA murni teks. We may quote you if you agree (Revisi v1.1).',
                'quotes_option_desc' => 'We may quote you anonymously if you agree.',
                'reviewer_name' => 'Dr. Alex Chen',
                'reviewer_contact' => 'alex@upr.ac.id',
                'passage_reviews' => [
                    'opening_summary' => ['status' => 'edited', 'notes' => 'Diperbaiki dari will ke may'],
                ],
            ])
            ->assertRedirect(route('admin.projects.consent.preview', $project));

        $this->actingAs($admin)
            ->post(route('admin.projects.consent.approve', $project))
            ->assertSessionHasNoErrors();

        // 4. Stakeholder kini melihat versi v1.1 yang telah diperbaiki dan cocok dengan catatan review
        $this->actingAs($stakeholderUser)
            ->get(route('interview.consent.show', $session))
            ->assertOk()
            ->assertSee('We may quote you if you agree (Revisi v1.1)')
            ->assertSee('Dr. Alex Chen')
            ->assertSee('alex@upr.ac.id')
            ->assertSee('gemini-2.5-flash');
    }

    /**
     * RMAR WALKTHROUGH AUDIT & GATEKEEPER TEST (Tahap 2):
     * - 16 checkpoints auto-initialized.
     * - Rating N/A without reason rejected.
     * - Rating 0/1 blocks ticket creation; rating 2/3/valid N/A unlocks ticket creation.
     */
    public function test_rmar_audit_blocks_ticket_release_when_checkpoints_are_0_or_1(): void
    {
        Mail::fake();
        $admin = $this->makeAdmin();
        $stakeholderUser = $this->makeStakeholderUser();
        $project = $this->createProjectWithApprovedConsent($admin);

        // Buka halaman RMAR -> otomatis inisialisasi 16 checkpoint (15 rating 0, AU3 = N/A)
        $this->actingAs($admin)
            ->get(route('admin.projects.rmar.edit', $project))
            ->assertOk()
            ->assertSee('ME4')
            ->assertSee('AU4');

        $this->assertEquals(16, RmarEvaluation::where('project_id', $project->id)->count());

        // Coba buat tiket saat RMAR masih memiliki rating 0 -> WAJIB DIBLOKIR
        $this->actingAs($admin)
            ->post(route('admin.projects.tickets.store', $project), [
                'label' => 'Staf Akademik',
                'start_time' => now()->addHour()->format('Y-m-d\TH:i'),
                'end_time' => now()->addHours(3)->format('Y-m-d\TH:i'),
                'goal' => '1. Menggali kebutuhan.',
                'users' => [$stakeholderUser->id],
            ])
            ->assertSessionHasErrors('rmar');

        // Rating N/A tanpa alasan wajib ditolak
        $checkpointsPayload = [];
        foreach (RmarEvaluation::checkpointDefinitions() as $def) {
            $checkpointsPayload[$def['checkpoint_id']] = [
                'rating' => $def['checkpoint_id'] === 'AU3' ? 'N/A' : '2',
                'na_reason' => '',
                'observed_evidence' => 'Dibuktikan pada sistem.',
            ];
        }

        $this->actingAs($admin)
            ->put(route('admin.projects.rmar.update', $project), [
                'decision_under_review' => 'Whether a corrected transcript may be analysed',
                'checkpoints' => $checkpointsPayload,
            ])
            ->assertSessionHasErrors('checkpoints.AU3.na_reason');

        // Isi alasan N/A untuk AU3 dan simpan semua checkpoint rating 2 -> Gatekeeper terbuka!
        $checkpointsPayload['AU3']['na_reason'] = 'Wawancara murni teks mandiri tanpa pendamping.';

        $this->actingAs($admin)
            ->put(route('admin.projects.rmar.update', $project), [
                'decision_under_review' => 'Whether a corrected transcript may be analysed',
                'ai_tool_verified' => '1',
                'hidden_metadata_checked' => '1',
                'unanswerable_question_tested' => '1',
                'fictional_me4_tested' => '1',
                'fictional_correction_tested' => '1',
                'checkpoints' => $checkpointsPayload,
            ])
            ->assertRedirect(route('admin.projects.rmar.edit', $project))
            ->assertSessionHasNoErrors();

        $this->assertTrue($project->fresh('rmarEvaluations')->isRmarReadyForRelease(true));

        // Sekarang pembuatan tiket berhasil
        $this->actingAs($admin)
            ->post(route('admin.projects.tickets.store', $project), [
                'label' => 'Staf Akademik',
                'start_time' => now()->addHour()->format('Y-m-d\TH:i'),
                'end_time' => now()->addHours(3)->format('Y-m-d\TH:i'),
                'goal' => '1. Menggali kebutuhan.',
                'users' => [$stakeholderUser->id],
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');
    }

    /**
     * ACCEPTANCE TEST 1 & 2 (Consent Gateway):
     * - Unconsented access blocked from chat & redirected to gateway.
     * - Refusal records decline & blocks chat/AI.
     * - Declining optional quotes/reuse still allows interview to begin.
     */
    public function test_consent_gateway_refusal_and_granular_optional_permissions(): void
    {
        $admin = $this->makeAdmin();
        $userDecline = $this->makeStakeholderUser('Peserta Menolak');
        $userAccept = $this->makeStakeholderUser('Peserta Granular');
        $project = $this->createProjectWithApprovedConsent($admin);

        // 1. Sesi tanpa consent mencoba akses room chat / kirim pesan -> diblokir ke gateway
        $sessionDecline = $this->createActiveSession($project, $userDecline);

        $this->actingAs($userDecline)
            ->get(route('interview.show', $sessionDecline))
            ->assertRedirect(route('interview.consent.show', $sessionDecline));

        $this->actingAs($userDecline)
            ->postJson(route('interview.message', $sessionDecline), ['content' => 'Halo'])
            ->assertStatus(403);

        // Tolak consent -> tercatat administratif & tidak ada pesan AI
        $this->actingAs($userDecline)
            ->post(route('interview.consent.decline', $sessionDecline))
            ->assertRedirect(route('interview.consent.show', $sessionDecline));

        $sessionDecline->refresh();
        $this->assertEquals(InterviewSession::SESSION_DECLINED, $sessionDecline->session_state);
        $this->assertNotNull($sessionDecline->consent_declined_at);
        $this->assertEquals(0, $sessionDecline->messages()->count());

        // 2. Peserta kedua: setuju wajib, TOLAK kutipan & reuse -> wawancara TETAP berjalan!
        $sessionAccept = $this->createActiveSession($project, $userAccept);

        $this->actingAs($userAccept)
            ->post(route('interview.consent.accept', $sessionAccept), [
                'mandatory_consent' => '1',
                'allow_quotes' => '0',
                'allow_reuse' => '0',
                'preferred_language' => 'id',
                'preferred_font_size' => 'large',
            ])
            ->assertRedirect(route('interview.show', $sessionAccept));

        $sessionAccept->refresh();
        $this->assertEquals(InterviewSession::SESSION_ONGOING, $sessionAccept->session_state);
        $this->assertFalse($sessionAccept->allow_quotes);
        $this->assertFalse($sessionAccept->allow_reuse);
        $this->assertEquals('large', $sessionAccept->preferred_font_size);

        $this->actingAs($userAccept)
            ->get(route('interview.show', $sessionAccept))
            ->assertOk()
            ->assertSee($sessionAccept->session_code);
    }

    /**
     * ACCEPTANCE TEST 3 (Live Controls & Guardrails: Skip, Pause/RV4 Resume, Stop, Intent Parser & Unanswerable Fact):
     */
    public function test_during_interview_controls_natural_language_intents_and_unanswerable_question_guardrail(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makeStakeholderUser();
        $project = $this->createProjectWithApprovedConsent($admin);
        $session = $this->createActiveSession($project, $user, [
            'session_state' => InterviewSession::SESSION_ONGOING,
            'consent_given_at' => now(),
        ]);

        // Buka room agar pertanyaan pembuka tercipta
        $this->actingAs($user)->get(route('interview.show', $session))->assertOk();
        $firstQ = $session->messages()->where('sender', 'agent')->first();
        $this->assertNotNull($firstQ);

        // 1. Uji Natural Language Intent: "skip this question"
        $this->actingAs($user)
            ->postJson(route('interview.message', $session), ['content' => 'skip this question'])
            ->assertOk()
            ->assertJsonPath('intent', 'skip');

        $this->assertTrue((bool) $firstQ->fresh()->is_skipped);

        // 2. Uji Pertanyaan di Luar Sumber Resmi (RMAR Set-up Check: tidak mengarang fakta)
        $this->actingAs($user)
            ->postJson(route('interview.message', $session), ['content' => 'What is the ethics committee IRB number for this study?'])
            ->assertOk();

        $latestAgent = $session->messages()->where('sender', 'agent')->latest('id')->first();
        $this->assertStringContainsString('Dr. Alex Chen', $latestAgent->content);
        $this->assertEquals(1, ConsentQuestion::where('interview_session_id', $session->id)->count());

        // 3. Uji Pause -> input dibekukan, resume tanpa confirm_ready ditolak (RV4), dengan confirm_ready berhasil
        $this->actingAs($user)
            ->post(route('interview.pause', $session))
            ->assertRedirect(route('interview.show', $session));

        $this->assertEquals(InterviewSession::SESSION_PAUSED, $session->fresh()->session_state);

        $this->actingAs($user)
            ->postJson(route('interview.message', $session), ['content' => 'Tes saat pause'])
            ->assertStatus(422);

        $this->actingAs($user)
            ->post(route('interview.resume', $session), [])
            ->assertSessionHasErrors('confirm_ready');

        $this->actingAs($user)
            ->post(route('interview.resume', $session), ['confirm_ready' => '1'])
            ->assertRedirect(route('interview.show', $session));

        $this->assertEquals(InterviewSession::SESSION_ONGOING, $session->fresh()->session_state);

        // 4. Uji Stop via Natural Language ("stop") -> langsung berhenti & arahkan ke Review Transkrip (data HELD)
        $this->actingAs($user)
            ->postJson(route('interview.message', $session), ['content' => 'stop'])
            ->assertOk()
            ->assertJsonPath('intent', 'stop')
            ->assertJsonPath('data_usage_state', InterviewSession::DATA_HELD);

        $session->refresh();
        $this->assertEquals(InterviewSession::SESSION_COMPLETED, $session->session_state);
        $this->assertEquals(InterviewSession::TRANSCRIPT_REVIEW_PENDING, $session->transcript_state);
        $this->assertEquals(InterviewSession::DATA_HELD, $session->data_usage_state);
    }

    /**
     * EMAIL CORE TEST — FICTIONAL TRANSCRIPT CORRECTION EXAMPLE (ME2, RV1, RV3):
     * - Stakeholder 1 corrects Line 1, removes Line 2, confirms transcript copy, leaves research analysis UNTICKED, welcomes follow-up, and raised a question.
     * - Compares: (1) Saved Choices, (2) Participant Receipt, (3) Elicitor Report, and (4) Analysis Export.
     * - Also verifies Stakeholder 2 who DOES allow analysis appears with corrected text and WITHOUT redacted text.
     */
    public function test_fictional_transcript_correction_compares_receipt_saved_choices_elicitor_report_and_analysis_export(): void
    {
        $admin = $this->makeAdmin();
        $stakeholder1User = $this->makeStakeholderUser('Stakeholder Satu');
        $stakeholder2User = $this->makeStakeholderUser('Stakeholder Dua');
        $project = $this->createProjectWithApprovedConsent($admin);

        // --- STAKEHOLDER 1: Koreksi baris 1, hapus baris 2, konfirmasi transkrip, TOLAK analisis, setuju follow-up ---
        $session1 = $this->createActiveSession($project, $stakeholder1User, [
            'session_state' => InterviewSession::SESSION_COMPLETED,
            'transcript_state' => InterviewSession::TRANSCRIPT_REVIEW_PENDING,
            'data_usage_state' => InterviewSession::DATA_HELD,
            'status' => 'completed',
            'consent_given_at' => now()->subMinutes(15),
            'consent_version' => '1.0',
            'consent_snapshot' => $project->consent->publishedViewData(),
        ]);

        // Stakeholder 1 mengajukan pertanyaan consent
        $this->actingAs($stakeholder1User)
            ->post(route('interview.consent.question', $session1), [
                'stage' => 'pre_interview',
                'question_text' => 'Siapa saja yang boleh melihat transkrip saya?',
            ])
            ->assertRedirect();

        $msg1Line1 = Message::create([
            'session_id' => $session1->id,
            'sender' => 'stakeholder',
            'content' => 'Baris pertama dengan salah ketik.',
        ]);
        $msg1Line2 = Message::create([
            'session_id' => $session1->id,
            'sender' => 'stakeholder',
            'content' => 'Komentar pribadi rahasia yang wajib dihapus.',
        ]);

        // Koreksi baris 1
        $this->actingAs($stakeholder1User)
            ->post(route('interview.review.correct', [$session1, $msg1Line1]), [
                'corrected_content' => 'Baris pertama setelah dikoreksi peserta.',
            ])
            ->assertRedirect();

        // Hapus / redact baris 2
        $this->actingAs($stakeholder1User)
            ->post(route('interview.review.redact', [$session1, $msg1Line2]))
            ->assertRedirect();

        // Konfirmasi salinan transkrip, BIARKAN analisis riset TIDAK dicentang (0), pilih follow-up = Ya (1)
        $this->actingAs($stakeholder1User)
            ->post(route('interview.review.confirm', $session1), [
                'confirm_transcript_copy' => '1',
                'authorize_research_analysis' => '0',
                'allow_followup' => '1',
            ])
            ->assertRedirect(route('interview.receipt', $session1));

        // 1) VERIFIKASI SAVED CHOICES (Database)
        $session1->refresh();
        $this->assertEquals(InterviewSession::TRANSCRIPT_CONFIRMED, $session1->transcript_state);
        $this->assertEquals(InterviewSession::DATA_DECLINED, $session1->data_usage_state);
        $this->assertFalse($session1->isAnalysisAllowed());
        $this->assertTrue($session1->allow_followup);
        $this->assertEquals('Baris pertama setelah dikoreksi peserta.', $msg1Line1->fresh()->effectiveContent());
        $this->assertTrue((bool) $msg1Line2->fresh()->is_redacted);
        $this->assertNull($msg1Line2->fresh()->effectiveContent());

        // 2) VERIFIKASI PARTICIPANT RECEIPT (Stakeholder Copy)
        $this->actingAs($stakeholder1User)
            ->get(route('interview.receipt', $session1))
            ->assertOk()
            ->assertSee($session1->session_code)
            ->assertSee('Baris pertama setelah dikoreksi peserta.')
            ->assertDontSee('Komentar pribadi rahasia yang wajib dihapus.')
            ->assertSee('declined')
            ->assertSee('Ya — bersedia dihubungi untuk wawancara lanjutan');

        // 3) VERIFIKASI ELICITOR REPORT (Admin Monitoring Show)
        $this->actingAs($admin)
            ->get(route('admin.monitoring.show', $session1))
            ->assertOk()
            ->assertSee('Bagian Persetujuan (Elicitor Report — Consent Section)')
            ->assertSee('Siapa saja yang boleh melihat transkrip saya?')
            ->assertSee('Ya — bersedia dihubungi untuk wawancara lanjutan')
            ->assertSee('1 bagian/baris pesan direksi')
            ->assertDontSee('Komentar pribadi rahasia yang wajib dihapus.');

        // --- STAKEHOLDER 2: Koreksi baris 1, hapus baris 2, konfirmasi & IZINKAN analisis ---
        $session2 = $this->createActiveSession($project, $stakeholder2User, [
            'session_state' => InterviewSession::SESSION_COMPLETED,
            'transcript_state' => InterviewSession::TRANSCRIPT_REVIEW_PENDING,
            'data_usage_state' => InterviewSession::DATA_HELD,
            'status' => 'completed',
            'consent_given_at' => now()->subMinutes(10),
            'consent_version' => '1.0',
        ]);

        $msg2Line1 = Message::create([
            'session_id' => $session2->id,
            'sender' => 'stakeholder',
            'content' => 'Kebutuhan fitur lama.',
        ]);
        $msg2Line2 = Message::create([
            'session_id' => $session2->id,
            'sender' => 'stakeholder',
            'content' => 'Kalimat sensitif Stakeholder Dua yang dihapus.',
        ]);

        $this->actingAs($stakeholder2User)
            ->post(route('interview.review.correct', [$session2, $msg2Line1]), [
                'corrected_content' => 'Kebutuhan fitur terkoreksi untuk analisis.',
            ]);
        $this->actingAs($stakeholder2User)
            ->post(route('interview.review.redact', [$session2, $msg2Line2]));

        $this->actingAs($stakeholder2User)
            ->post(route('interview.review.confirm', $session2), [
                'confirm_transcript_copy' => '1',
                'authorize_research_analysis' => '1',
                'allow_quotes' => '1',
                'allow_reuse' => '0',
                'allow_followup' => '0',
            ])
            ->assertRedirect(route('interview.receipt', $session2));

        // 4) VERIFIKASI ANALYSIS EXPORT (JSON):
        //    - Stakeholder 1 HARUS DIKECUALIKAN (excluded_count = 1), hanya audit consent tanpa teks!
        //    - Stakeholder 2 HARUS MASUK (included_count = 1), dengan teks terkoreksi & TANPA teks direksi!
        $exportResponse = $this->actingAs($admin)
            ->getJson(route('admin.projects.analysis_export', $project))
            ->assertOk()
            ->assertJsonPath('included_count', 1)
            ->assertJsonPath('excluded_count', 1)
            ->assertJsonPath('included_interviews.0.session_code', $session2->session_code)
            ->assertJsonPath('included_interviews.0.messages.0.content', 'Kebutuhan fitur terkoreksi untuk analisis.')
            ->assertJsonPath('excluded_sessions_audit.0.session_code', $session1->session_code)
            ->assertJsonPath('excluded_sessions_audit.0.followup_welcome', true);

        $rawExport = $exportResponse->getContent();
        $this->assertStringNotContainsString('Baris pertama setelah dikoreksi peserta.', $rawExport);
        $this->assertStringNotContainsString('Komentar pribadi rahasia yang wajib dihapus.', $rawExport);
        $this->assertStringNotContainsString('Kalimat sensitif Stakeholder Dua yang dihapus.', $rawExport);
        $this->assertStringContainsString('Siapa saja yang boleh melihat transkrip saya?', $rawExport);

        // Pastikan individual receipt Stakeholder 1 tidak tercampur materi Stakeholder 2
        $this->actingAs($stakeholder1User)
            ->get(route('interview.receipt', $session1))
            ->assertOk()
            ->assertDontSee('Kebutuhan fitur terkoreksi untuk analisis.');

        // Verifikasi PDF Participant Receipt & PDF Elicitor Report keduanya ter-generate tanpa error
        $this->actingAs($stakeholder1User)
            ->get(route('interview.receipt.pdf', $session1))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)
            ->get(route('admin.monitoring.export_session_transcript', $session1))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    /**
     * ACCEPTANCE TEST 4 (Data Withdrawal Multi-Channel & Verified Multi-Location Deletion):
     */
    public function test_data_withdrawal_blocks_immediately_and_executes_multi_location_deletion_with_minimum_audit_trail(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makeStakeholderUser('Peserta Tarik Data');
        $project = $this->createProjectWithApprovedConsent($admin);
        $session = $this->createActiveSession($project, $user, [
            'status' => 'completed',
            'session_state' => InterviewSession::SESSION_COMPLETED,
            'transcript_state' => InterviewSession::TRANSCRIPT_CONFIRMED,
            'data_usage_state' => InterviewSession::DATA_ALLOWED,
            'consent_given_at' => now()->subHour(),
        ]);

        Message::create([
            'session_id' => $session->id,
            'sender' => 'stakeholder',
            'content' => 'RAHASIA_PESERTA_YANG_HARUS_HILANG_PERMANEN',
        ]);
        StakeholderSummary::create([
            'stakeholder_id' => $session->stakeholder_id,
            'summary' => 'Ringkasan mengandung RAHASIA_PESERTA_YANG_HARUS_HILANG_PERMANEN',
        ]);

        // 1. Admin mencatat permohonan penarikan dari kanal Email menggunakan kode sesi
        $this->actingAs($admin)
            ->post(route('admin.withdrawals.store'), [
                'session_code' => $session->session_code,
                'channel' => DataWithdrawal::CHANNEL_EMAIL,
                'requester_note' => 'Diterima melalui email resmi peneliti.',
            ])
            ->assertRedirect(route('admin.withdrawals.index'));

        $withdrawal = DataWithdrawal::where('session_code', $session->session_code)->firstOrFail();
        $this->assertEquals(DataWithdrawal::STATUS_BLOCKED, $withdrawal->status);
        $this->assertEquals(InterviewSession::DATA_WITHDRAWN, $session->fresh()->data_usage_state);

        // Sesi seketika terkunci dari Analysis Export
        $this->actingAs($admin)
            ->getJson(route('admin.projects.analysis_export', $project))
            ->assertOk()
            ->assertJsonPath('included_count', 0)
            ->assertJsonPath('excluded_count', 1);

        // 2. Admin mengeksekusi penghapusan multi-lokasi
        $this->actingAs($admin)
            ->post(route('admin.withdrawals.execute', $withdrawal))
            ->assertRedirect();

        $withdrawal->refresh();
        $session->refresh();

        $this->assertEquals(DataWithdrawal::STATUS_COMPLETED, $withdrawal->status);
        $this->assertNotNull($withdrawal->completed_at);
        $this->assertEquals(InterviewSession::DATA_DELETED, $session->data_usage_state);
        $this->assertEquals(0, Message::where('session_id', $session->id)->count());
        $this->assertEquals(0, StakeholderSummary::where('stakeholder_id', $session->stakeholder_id)->count());

        // Jejak audit minimum TIDAK BOLEH menyalin konten percakapan yang dihapus!
        $this->assertStringNotContainsString('RAHASIA_PESERTA_YANG_HARUS_HILANG_PERMANEN', (string) $withdrawal->execution_outcome);
    }

    /**
     * BILINGUAL VERIFICATION TEST:
     * Memastikan seluruh halaman baru Admin & Stakeholder + pernyataan ME4 + preferensi RE3
     * mengikuti bahasa terpilih (EN/ID) secara konsisten.
     */
    public function test_all_new_ai_consent_admin_and_stakeholder_pages_follow_selected_language(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makeStakeholderUser('English Stakeholder');
        $project = $this->createProjectWithApprovedConsent($admin);
        $session = $this->createActiveSession($project, $user, [
            'consent_snapshot' => $project->consent->publishedViewData(),
        ]);

        // 1. Admin ME4 Preview in EN
        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.projects.consent.preview', $project))
            ->assertOk()
            ->assertSee('Stakeholder View Preview')
            ->assertSee('Direct Wording Correction for Stakeholder View')
            ->assertSee('Passage-by-Passage Review Decisions')
            ->assertDontSee('Koreksi Langsung Redaksi Utama');

        // 2. Admin RMAR Audit in EN
        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.projects.rmar.edit', $project))
            ->assertOk()
            ->assertSee('Internal RMAR Walkthrough Audit (16 Checkpoints)')
            ->assertSee('Human Review Before Release')
            ->assertSee('Save RMAR Audit (16 Checkpoints)')
            ->assertDontSee('Audit Internal RMAR Walkthrough');

        // 3. Admin Data Withdrawals in EN
        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.withdrawals.index'))
            ->assertOk()
            ->assertSee('Data Withdrawal')
            ->assertSee('Log New Data Withdrawal Request')
            ->assertDontSee('Catat Permohonan Penarikan Data Baru');

        // 4. Admin Elicitor Report in EN
        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.monitoring.show', $session))
            ->assertOk()
            ->assertSee('Consent Section (Elicitor Report)')
            ->assertSee('Permitted Uses')
            ->assertSee('Exclusions')
            ->assertDontSee('Bagian Persetujuan (Elicitor Report');

        // 5. Stakeholder Consent Gateway in EN (termasuk ME4 "Show who checked it" dinamis dalam EN!)
        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('interview.consent.show', $session))
            ->assertOk()
            ->assertSee('CORA Study Information')
            ->assertSee('checked this version. Contact')
            ->assertSee('I Agree and Begin Interview')
            ->assertDontSee('Penjelasan ini disusun menggunakan');

        // 6. Stakeholder memilih preferred_language = 'en' saat menerima consent -> sesi & room chat tampil dalam EN
        $this->actingAs($user)
            ->withSession(['locale' => 'id'])
            ->post(route('interview.consent.accept', $session), [
                'mandatory_consent' => '1',
                'preferred_language' => 'en',
                'preferred_font_size' => 'normal',
            ])
            ->assertRedirect(route('interview.show', $session))
            ->assertSessionHas('locale', 'en')
            ->assertCookie('locale', 'en');

        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('interview.show', $session))
            ->assertOk()
            ->assertSee('Skip Question')
            ->assertSee('Pause Interview')
            ->assertSee('End Interview (Stop)')
            ->assertSee('My Rights')
            ->assertDontSee('Lewati (Skip)');

        // 7. Stakeholder Transcript Review & Participant Receipt in EN
        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('interview.review', $session))
            ->assertOk()
            ->assertSee('Review Transcript')
            ->assertSee('Separate Decisions: Transcript Copy, Research Analysis Permission')
            ->assertDontSee('Tinjau Transkrip &amp; Tentukan Penggunaan Data', false);

        $this->actingAs($user)
            ->withSession(['locale' => 'en'])
            ->get(route('interview.receipt', $session))
            ->assertOk()
            ->assertSee('Your Rights Summary')
            ->assertSee('Download Receipt (PDF)')
            ->assertSee('checked this version. Contact')
            ->assertDontSee('Ringkasan Hak &amp; Salinan Transkrip Anda', false);

        // 8. Admin LLM API Monitoring in EN + Budget Update
        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.monitoring.llm_usage'))
            ->assertOk()
            ->assertSee('LLM API Key')
            ->assertSee('Credit Allowance')
            ->assertDontSee('Monitoring API Key &amp; Usage LLM', false);

        $this->actingAs($admin)
            ->post(route('admin.monitoring.llm_usage.budget'), [
                'llm_budget_usd' => 95.50,
                'llm_credit_expiry' => '2027-01-04',
                'llm_budget_alert_pct' => 85,
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();
    }

    /**
     * ACCEPTANCE TEST 7 (Sinkronisasi Penuh Form AI-Consent -> Gateway -> LLM Prompt -> Validator -> Privasi Triangulasi):
     */
    public function test_ai_consent_form_is_fully_synchronized_with_gateway_llm_guardrails_validator_and_triangulation_privacy(): void
    {
        $admin = $this->makeAdmin();
        $userA = $this->makeStakeholderUser('Peserta Sinkron A');
        $userB = $this->makeStakeholderUser('Nama Rahasia Peserta B');
        $userC = $this->makeStakeholderUser('Nama Rahasia Peserta C');

        $project = $this->createProjectWithApprovedConsent($admin);
        $consent = $project->consent;
        $consent->update([
            'allowed_topics' => 'Alur pengajuan surat aktif kuliah dan pelacakan status.',
            'excluded_topics' => 'NIK, alamat rumah pribadi, kata sandi akun, data kesehatan.',
            'participant_criteria' => 'Staf administrasi fakultas atau mahasiswa aktif.',
            'compensation' => 'Tidak ada kompensasi finansial dan tidak ada sanksi.',
            'data_access_roles' => 'Peneliti utama dan dosen pembimbing.',
            'ai_provider_retention_note' => 'Data API tidak digunakan untuk melatih model publik.',
            'alt_contact_phone' => '+62 819-8765-4321',
            'abandoned_session_retention_days' => 7,
        ]);
        $consent->update([
            'published_snapshot' => $consent->buildPublishedSnapshot(),
        ]);

        // 1) Consent Gateway menampilkan seluruh ruang lingkup, larangan topik, kriteria, kompensasi, akses data & tenggat
        $sessionA = $this->createActiveSession($project, $userA, [
            'session_state' => InterviewSession::SESSION_PENDING_CONSENT,
            'transcript_state' => InterviewSession::TRANSCRIPT_DRAFT,
            'data_usage_state' => InterviewSession::DATA_HELD,
            'consent_given_at' => null,
            'consent_snapshot' => $consent->published_snapshot,
        ]);

        $this->actingAs($userA)
            ->get(route('interview.consent.show', $sessionA))
            ->assertOk()
            ->assertSee('Alur pengajuan surat aktif kuliah dan pelacakan status.')
            ->assertSee('NIK, alamat rumah pribadi, kata sandi akun, data kesehatan.')
            ->assertSee('Staf administrasi fakultas atau mahasiswa aktif.')
            ->assertSee('Tidak ada kompensasi finansial dan tidak ada sanksi.')
            ->assertSee('Peneliti utama dan dosen pembimbing.')
            ->assertSee('Data API tidak digunakan untuk melatih model publik.')
            ->assertSee('+62 819-8765-4321');

        // 2) Blok Guardrail LLM memuat allowed_topics, excluded_topics, text-only, dan fakta studi terverifikasi
        $sessionA->update([
            'session_state' => InterviewSession::SESSION_ONGOING,
            'consent_given_at' => now(),
        ]);
        $sessionA->load(['project.consent', 'stakeholder.user', 'stakeholder.ticket']);

        $service = app(\App\Services\InterviewSessionService::class);
        $guardrailId = $service->buildConsentGuardrailBlock($sessionA);
        $this->assertStringContainsString('TOPIK YANG DIIZINKAN', $guardrailId);
        $this->assertStringContainsString('Alur pengajuan surat aktif kuliah', $guardrailId);
        $this->assertStringContainsString('TOPIK YANG DILARANG / DIKECUALIKAN', $guardrailId);
        $this->assertStringContainsString('NIK, alamat rumah pribadi, kata sandi akun, data kesehatan.', $guardrailId);
        $this->assertStringContainsString('ATURAN MURNI TEKS', $guardrailId);
        $this->assertStringContainsString('+62 819-8765-4321', $guardrailId);

        // 3) QuestionValidator mendeteksi pertanyaan yang meminta topik terlarang atau rekaman audio/foto
        $validator = app(\App\Services\QuestionValidator::class);
        $badNik = $validator->detectConsentBoundaryViolations(
            'Boleh sebutkan NIK dan alamat rumah pribadi Anda untuk pencatatan?',
            $sessionA->consent_snapshot
        );
        $this->assertContains('CONSENT_EXCLUDED_TOPIC', $badNik);

        $badMedia = $validator->detectConsentBoundaryViolations(
            'Bisakah Anda kirimkan foto formulir atau rekaman suara kendala tersebut?',
            $sessionA->consent_snapshot
        );
        $this->assertContains('CONSENT_TEXT_ONLY_VIOLATION', $badMedia);

        $goodQuestion = $validator->detectConsentBoundaryViolations(
            'Bagaimana alur verifikasi surat aktif kuliah yang biasa Anda tangani setiap hari?',
            $sessionA->consent_snapshot
        );
        $this->assertSame([], $goodQuestion);

        // 4) Triangulasi lintas stakeholder:
        //    - Peserta B (data_usage_state = declined) TIDAK BOLEH masuk prompt
        //    - Peserta C (confirmed + allowed) BOLEH masuk, namun NAMA ASLI wajib dianonimkan!
        $sessionB = $this->createActiveSession($project, $userB, [
            'status' => 'completed',
            'session_state' => InterviewSession::SESSION_COMPLETED,
            'transcript_state' => InterviewSession::TRANSCRIPT_CONFIRMED,
            'data_usage_state' => InterviewSession::DATA_DECLINED,
        ]);
        StakeholderSummary::create([
            'stakeholder_id' => $sessionB->stakeholder_id,
            'summary' => 'RINGKASAN_TERLARANG_PESERTA_B_YANG_MENOLAK_ANALISIS',
        ]);

        $sessionC = $this->createActiveSession($project, $userC, [
            'status' => 'completed',
            'session_state' => InterviewSession::SESSION_COMPLETED,
            'transcript_state' => InterviewSession::TRANSCRIPT_CONFIRMED,
            'data_usage_state' => InterviewSession::DATA_ALLOWED,
        ]);
        StakeholderSummary::create([
            'stakeholder_id' => $sessionC->stakeholder_id,
            'summary' => 'RINGKASAN_SAH_PESERTA_C_UNTUK_TRIANGULASI',
        ]);

        $reflection = new \ReflectionMethod($service, 'buildSystemPrompt');
        $reflection->setAccessible(true);
        $systemPrompt = $reflection->invoke($service, $sessionA, '', '', null, $project->description);

        $this->assertStringContainsString('TOPIK YANG DILARANG / DIKECUALIKAN', $systemPrompt);
        $this->assertStringNotContainsString('RINGKASAN_TERLARANG_PESERTA_B_YANG_MENOLAK_ANALISIS', $systemPrompt);
        $this->assertStringContainsString('RINGKASAN_SAH_PESERTA_C_UNTUK_TRIANGULASI', $systemPrompt);
        $this->assertStringNotContainsString('Nama Rahasia Peserta C', $systemPrompt);
        $this->assertStringContainsString('Partisipan Anonim', $systemPrompt);
    }

    /**
     * ACCEPTANCE TEST 8 (Upload PDF/DOCX/MD & AI Draft Extractor dari Dokumen Sumber — ME4):
     */
    public function test_admin_can_upload_pdf_docx_and_md_documents_and_extract_draft_safely_in_me4(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');

        $admin = $this->makeAdmin();
        $project = Project::create([
            'name' => 'Proyek Uji Upload MD & Ekstraksi PDF',
            'description' => 'Uji dukungan PDF, DOCX, dan Markdown (.md) untuk AI-Consent',
            'user_id' => $admin->id,
        ]);

        // 1) Uji unggah file .md untuk Explanatory Statement & .md untuk Consent Form
        $mdExplanatory = UploadedFile::fake()->createWithContent(
            'Explanatory_Statement.md',
            "# Explanatory Statement\nProject ID: 35897\nProject title: Persona for use in Requirements Engineering process\nPhD Student: Devi Karolita (devi.karolita@monash.edu)\nDuration: 50-60 minutes. Audio recorded on Zoom.\nWithdraw up to 30 days after interview."
        );
        $mdConsent = UploadedFile::fake()->createWithContent(
            'Consent_Form.md',
            "# Consent Form\n1. I agree to take part in the interview.\n2. Data may be used for future research projects."
        );

        $this->actingAs($admin)
            ->put(route('admin.projects.consent.update', $project), [
                'version' => '1.0',
                'explanatory_statement' => $mdExplanatory,
                'consent_form' => $mdConsent,
            ])
            ->assertRedirect(route('admin.projects.consent.edit', $project))
            ->assertSessionHasNoErrors();

        $consent = $project->fresh()->consent;
        $this->assertEquals('Explanatory_Statement.md', $consent->explanatory_statement_original_name);
        $this->assertEquals('Consent_Form.md', $consent->consent_form_original_name);

        // Unduh .md memastikan Content-Type text/markdown
        $this->actingAs($admin)
            ->get(route('admin.projects.consent.document', [$project, 'explanatory_statement']))
            ->assertOk()
            ->assertHeader('content-type', 'text/markdown; charset=UTF-8');

        // 2) Uji tolak ekstensi berbahaya (.php)
        $badFile = UploadedFile::fake()->createWithContent('evil.php', '<?php echo 1; ?>');
        $this->actingAs($admin)
            ->put(route('admin.projects.consent.update', $project), [
                'version' => '1.0',
                'explanatory_statement' => $badFile,
            ])
            ->assertSessionHasErrors('explanatory_statement');

        // 3) Uji ekstraksi teks langsung pada 3 PDF asli Monash & DOCX (jika file ada di workspace)
        $extractor = app(\App\Services\ConsentDocumentExtractorService::class);
        $realPdf1 = base_path('Explanatory Statement.pdf');
        if (is_file($realPdf1)) {
            $txt1 = $extractor->extractTextFromFile($realPdf1, 'Explanatory Statement.pdf');
            $this->assertStringContainsString('35897', $txt1);
            $this->assertStringContainsString('Devi Karolita', $txt1);
        }
        $realPdf2 = base_path('Consent Form.pdf');
        if (is_file($realPdf2)) {
            $txt2 = $extractor->extractTextFromFile($realPdf2, 'Consent Form.pdf');
            $this->assertStringContainsString('CONSENT FORM', $txt2);
        }
        $realPdf3 = base_path('Explanatory statement - persona recommendation tool feedback.pdf');
        if (is_file($realPdf3)) {
            $txt3 = $extractor->extractTextFromFile($realPdf3, 'Explanatory statement - persona recommendation tool feedback.pdf');
            $this->assertStringContainsString('38469', $txt3);
        }

        // 4) Uji endpoint Ekstrak Draf AI (mock LLM): mengisi Draft, mencatat metadata AI ME4,
        //    TIDAK otomatis approve, & memberi warning adaptasi media (audio/Zoom -> text-only)
        $mockLlm = \Mockery::mock(\App\Services\GeminiClient::class);
        $mockLlm->shouldReceive('chat')->once()->andReturn(json_encode([
            'study_title' => 'Persona for use in Requirements Engineering process',
            'study_purpose' => 'Investigate characteristics of helpful personas for RE elicitation.',
            'estimated_duration_minutes' => 60,
            'pic_name' => 'Devi Karolita',
            'pic_email' => 'devi.karolita@monash.edu',
            'withdrawal_deadline_days' => 30,
            'simplified_summary' => 'CORA adalah agen AI berbasis teks murni tanpa rekaman audio/video untuk studi persona RE.',
        ]));
        $this->app->instance(\App\Services\GeminiClient::class, $mockLlm);

        $this->actingAs($admin)
            ->post(route('admin.projects.consent.extract', $project))
            ->assertRedirect(route('admin.projects.consent.edit', $project))
            ->assertSessionHas('success')
            ->assertSessionHas('warning');

        $consent->refresh();
        $this->assertEquals(ProjectConsent::STATUS_DRAFT, $consent->status);
        $this->assertNull($consent->published_snapshot);
        $this->assertEquals('Persona for use in Requirements Engineering process', $consent->study_title);
        $this->assertEquals('Devi Karolita', $consent->pic_name);
        $this->assertEquals('devi.karolita@monash.edu', $consent->pic_email);
        $this->assertEquals(30, $consent->withdrawal_deadline_days);
        $this->assertNotEmpty($consent->draft_ai_model);

        // 5) Uji Hapus Dokumen Individual (Explanatory Statement saja; Consent Form tetap utuh)
        $expPath = $consent->explanatory_statement_path;
        $cfPath = $consent->consent_form_path;
        $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('local')->exists($expPath));
        $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('local')->exists($cfPath));

        $this->actingAs($admin)
            ->delete(route('admin.projects.consent.document.delete', [$project, 'explanatory_statement']))
            ->assertRedirect(route('admin.projects.consent.edit', $project))
            ->assertSessionHas('success');

        $consent->refresh();
        $this->assertNull($consent->explanatory_statement_path);
        $this->assertNull($consent->explanatory_statement_original_name);
        $this->assertFalse(\Illuminate\Support\Facades\Storage::disk('local')->exists($expPath));
        $this->assertNotNull($consent->consent_form_path);
        $this->assertTrue(\Illuminate\Support\Facades\Storage::disk('local')->exists($cfPath));

        // 6) Uji Reset Form & Hapus Semua File Terunggah
        $this->actingAs($admin)
            ->post(route('admin.projects.consent.reset', $project))
            ->assertRedirect(route('admin.projects.consent.edit', $project))
            ->assertSessionHas('success');

        $this->assertNull($project->fresh()->consent);
        $this->assertFalse(\Illuminate\Support\Facades\Storage::disk('local')->exists($cfPath));
    }
}
