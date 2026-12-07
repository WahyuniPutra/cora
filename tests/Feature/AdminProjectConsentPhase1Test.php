<?php

namespace Tests\Feature;

use App\Models\InterviewSession;
use App\Models\Project;
use App\Models\ProjectConsent;
use App\Models\Stakeholder;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProjectConsentPhase1Test extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    private function makeStakeholderUser(): User
    {
        return User::factory()->create([
            'role' => 'stakeholder',
        ]);
    }

    private function completeConsentPayload(): array
    {
        return [
            'version' => '1.0',
            'explanatory_statement' => UploadedFile::fake()->create('explanatory_statement.pdf', 120, 'application/pdf'),
            'consent_form' => UploadedFile::fake()->create('consent_form.pdf', 120, 'application/pdf'),
            'simplified_summary' => 'CORA adalah agen AI berbasis teks murni. Tidak ada rekaman audio, gambar, atau video. Percakapan diproses menjadi transkrip.',
            'study_title' => 'Studi Elisitasi Kebutuhan Sistem Akademik',
            'study_purpose' => 'Menggali kebutuhan fungsional dan non-fungsional layanan akademik.',
            'allowed_topics' => 'Alur layanan akademik, kendala operasional, harapan fitur.',
            'excluded_topics' => 'NIK, data pribadi sensitif, kata sandi.',
            'estimated_duration_minutes' => 20,
            'participant_criteria' => 'Staf akademik atau dosen aktif.',
            'risks' => 'Ketidaknyamanan ringan terkait alokasi waktu wawancara teks.',
            'benefits' => 'Membantu perancangan sistem akademik yang lebih sesuai kebutuhan.',
            'compensation' => 'Tidak ada kompensasi finansial.',
            'pic_name' => 'Peneliti Utama CORA',
            'pic_email' => 'pic@upr.ac.id',
            'pic_phone' => '+628123456789',
            'alt_contact_name' => 'Pembimbing Etik',
            'alt_contact_email' => 'etik@upr.ac.id',
            'alt_contact_phone' => '+628198765432',
            'data_processed' => 'Teks percakapan wawancara dan transkrip terverifikasi (tanpa rekaman audio/video).',
            'ai_provider' => 'Google Gemini API (gemini-2.5-flash)',
            'ai_provider_retention_note' => 'Tunduk pada ketentuan logging sementara penyedia API.',
            'data_access_roles' => 'Tim peneliti utama dan elicitor berwenang.',
            'storage_location' => 'Server Hostinger (cora.upr.ac.id) - Database MySQL.',
            'retention_period' => '2 tahun setelah publikasi akhir.',
            'analysis_usage_desc' => 'Transkrip terkonfirmasi digunakan untuk analisis kebutuhan perangkat lunak.',
            'quotes_option_enabled' => '1',
            'quotes_option_desc' => 'Saya mengizinkan kutipan langsung anonim pada publikasi ilmiah.',
            'reuse_option_enabled' => '1',
            'reuse_option_desc' => 'Saya mengizinkan data teranonimisasi digunakan ulang untuk riset lanjutan.',
            'transcript_review_days' => 5,
            'transcript_review_start_trigger' => 'after_session_ended',
            'withdrawal_deadline_days' => 10,
            'withdrawal_start_trigger' => 'after_transcript_confirmed',
            'deletion_sla_days' => 3,
            'abandoned_session_retention_days' => 7,
            'anonymization_withdrawal_note' => 'Setelah dianonimkan secara permanen, penarikan individual tidak dapat dilakukan.',
        ];
    }

    public function test_admin_can_view_and_save_draft_project_consent(): void
    {
        Storage::fake('local');
        $admin = $this->makeAdmin();
        $project = Project::create([
            'name' => 'Project Uji Consent',
            'description' => 'Deskripsi uji',
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.projects.consent.edit', $project))
            ->assertOk()
            ->assertSee('Konfigurasi AI-Consent');

        $response = $this->actingAs($admin)
            ->put(route('admin.projects.consent.update', $project), [
                'version' => '1.0',
                'study_title' => 'Studi Awal Draft',
            ]);

        $response->assertRedirect(route('admin.projects.consent.edit', $project));

        $consent = $project->fresh()->consent;
        $this->assertNotNull($consent);
        $this->assertEquals(ProjectConsent::STATUS_DRAFT, $consent->status);
        $this->assertFalse($consent->isComplete());
        $this->assertFalse($project->fresh()->isConsentReadyForRelease());
    }

    public function test_gatekeeper_blocks_ticket_creation_until_consent_is_approved(): void
    {
        Storage::fake('local');
        Mail::fake();

        $admin = $this->makeAdmin();
        $stakeholder = $this->makeStakeholderUser();
        $project = Project::create([
            'name' => 'Project Gatekeeper',
            'description' => 'Deskripsi',
            'user_id' => $admin->id,
        ]);

        // 1. Coba buat tiket tanpa consent -> harus diblokir
        $this->actingAs($admin)
            ->post(route('admin.projects.tickets.store', $project), [
                'label' => 'Kepala Bagian',
                'start_time' => now()->addHour()->format('Y-m-d\TH:i'),
                'end_time' => now()->addHours(3)->format('Y-m-d\TH:i'),
                'goal' => '1. Menggali kebutuhan layanan.',
                'users' => [$stakeholder->id],
            ])
            ->assertSessionHasErrors('consent');

        $this->assertEquals(0, Ticket::where('project_id', $project->id)->count());

        // 2. Simpan konfigurasi lengkap sebagai Draft & setujui
        $this->actingAs($admin)
            ->put(route('admin.projects.consent.update', $project), $this->completeConsentPayload())
            ->assertRedirect(route('admin.projects.consent.edit', $project));

        $this->actingAs($admin)
            ->post(route('admin.projects.consent.approve', $project))
            ->assertRedirect(route('admin.projects.consent.edit', $project))
            ->assertSessionHasNoErrors();

        $project->refresh();
        $this->assertTrue($project->isConsentReadyForRelease());

        // 3. Buat tiket sekarang -> harus berhasil
        $this->actingAs($admin)
            ->post(route('admin.projects.tickets.store', $project), [
                'label' => 'Kepala Bagian',
                'start_time' => now()->addHour()->format('Y-m-d\TH:i'),
                'end_time' => now()->addHours(3)->format('Y-m-d\TH:i'),
                'goal' => '1. Menggali kebutuhan layanan.',
                'users' => [$stakeholder->id],
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertEquals(1, Ticket::where('project_id', $project->id)->count());
    }

    public function test_conflict_detector_blocks_audio_video_recording_claim_and_reverts_on_edit(): void
    {
        Storage::fake('local');
        $admin = $this->makeAdmin();
        $project = Project::create([
            'name' => 'Project Konflik Media',
            'description' => 'Deskripsi',
            'user_id' => $admin->id,
        ]);

        // Simpan payload yang keliru mengklaim rekaman video (melanggar catatan Devi Karolita)
        $badPayload = $this->completeConsentPayload();
        $badPayload['data_processed'] = 'Sistem akan melakukan rekaman video dan suara selama wawancara berlangsung.';

        $this->actingAs($admin)
            ->put(route('admin.projects.consent.update', $project), $badPayload);

        // Upaya approve harus ditolak karena konflik media
        $this->actingAs($admin)
            ->post(route('admin.projects.consent.approve', $project))
            ->assertSessionHasErrors('consent');

        $this->assertEquals(ProjectConsent::STATUS_DRAFT, $project->fresh()->consent->status);

        // Perbaiki teks -> approve berhasil
        $this->actingAs($admin)
            ->put(route('admin.projects.consent.update', $project), $this->completeConsentPayload());

        $this->actingAs($admin)
            ->post(route('admin.projects.consent.approve', $project))
            ->assertSessionHasNoErrors();

        $this->assertEquals(ProjectConsent::STATUS_APPROVED, $project->fresh()->consent->status);

        // Edit ulang setelah disetujui -> status wajib otomatis kembali ke Draft
        $updatedPayload = $this->completeConsentPayload();
        $updatedPayload['version'] = '1.1';
        unset($updatedPayload['explanatory_statement'], $updatedPayload['consent_form']);

        $this->actingAs($admin)
            ->put(route('admin.projects.consent.update', $project), $updatedPayload);

        $consent = $project->fresh()->consent;
        $this->assertEquals(ProjectConsent::STATUS_DRAFT, $consent->status);
        $this->assertNull($consent->approved_at);
        $this->assertEquals('1.1', $consent->version);
    }

    public function test_interview_session_auto_generates_session_code_and_decoupled_states(): void
    {
        $admin = $this->makeAdmin();
        $stakeholderUser = $this->makeStakeholderUser();
        $project = Project::create([
            'name' => 'Project State Decoupling',
            'description' => 'Deskripsi',
            'user_id' => $admin->id,
        ]);

        $stakeholder = Stakeholder::create([
            'user_id' => $stakeholderUser->id,
            'project_id' => $project->id,
            'role_label' => 'Narasumber',
        ]);

        $session = InterviewSession::create([
            'stakeholder_id' => $stakeholder->id,
            'project_id' => $project->id,
            'status' => 'ongoing',
        ]);

        $session->refresh();
        $this->assertNotEmpty($session->session_code);
        $this->assertStringStartsWith('CORA-', $session->session_code);
        $this->assertEquals(InterviewSession::SESSION_PENDING_CONSENT, $session->session_state);
        $this->assertEquals(InterviewSession::TRANSCRIPT_DRAFT, $session->transcript_state);
        $this->assertEquals(InterviewSession::DATA_HELD, $session->data_usage_state);
        $this->assertFalse($session->isAnalysisAllowed());
    }

    public function test_english_locale_translates_admin_ui_and_interview_opening_greeting(): void
    {
        $admin = $this->makeAdmin();
        $stakeholderUser = $this->makeStakeholderUser();
        $project = Project::create([
            'name' => 'Academic Portal Redesign',
            'description' => 'Testing bilingual flow',
            'user_id' => $admin->id,
        ]);

        // 1. Admin pages render in English when locale is 'en'
        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.projects.index'))
            ->assertOk()
            ->assertSee('Project List')
            ->assertSee('AI-Consent Approved');

        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.projects.consent.edit', $project))
            ->assertOk()
            ->assertSee('AI-Consent Configuration')
            ->assertSee('Save Configuration (Draft)')
            ->assertSee('Legal Documents &amp; Summary', false)
            ->assertSee('PIC &amp; Alternate Contacts', false)
            ->assertSee('Example: Interview text conversation messages')
            ->assertSee('Example: 2 years after final study publication')
            ->assertSee('Explain how participant-confirmed transcripts will be analyzed...')
            ->assertDontSee('Profilee')
            ->assertDontSee('Dokumen Legal')
            ->assertDontSee('Contact PIC &amp; Alternatif', false)
            ->assertDontSee('Contoh: Message teks');

        // 2. Interview room generates English opening greeting when locale is 'en'
        $ticket = Ticket::create([
            'project_id' => $project->id,
            'label' => 'Academic Staff',
            'max_uses' => 1,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHours(2),
            'expires_at' => now()->addHours(2),
            'goal' => 'Explore scheduling workflow',
        ]);

        $stakeholder = Stakeholder::create([
            'user_id' => $stakeholderUser->id,
            'project_id' => $project->id,
            'ticket_id' => $ticket->id,
            'role_label' => 'Academic Staff',
        ]);

        $session = InterviewSession::create([
            'stakeholder_id' => $stakeholder->id,
            'project_id' => $project->id,
            'status' => 'ongoing',
            'session_state' => InterviewSession::SESSION_ONGOING,
            'consent_given_at' => now(),
        ]);

        $this->actingAs($stakeholderUser)
            ->withSession(['locale' => 'en'])
            ->get(route('interview.show', $session))
            ->assertOk()
            ->assertSee('To get started, could you tell me about your current workflow')
            ->assertDontSee('Selamat Pagi')
            ->assertDontSee('Selamat Siang')
            ->assertDontSee('Selamat Sore')
            ->assertDontSee('Selamat Malam');
    }
}
