<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\ProjectConsent;
use App\Models\RmarEvaluation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RmarToggleSettingTest extends TestCase
{
    use RefreshDatabase;

    private function createProjectWithApprovedConsentAndBlockingRmar(User $admin): Project
    {
        $project = Project::create([
            'name' => 'Proyek Uji Toggle RMAR',
            'description' => 'Memastikan RMAR bisa di-hide/show via Pengaturan Sistem',
            'user_id' => $admin->id,
        ]);

        ProjectConsent::create([
            'project_id' => $project->id,
            'version' => '1.0',
            'status' => ProjectConsent::STATUS_APPROVED,
            'approved_by' => $admin->id,
            'approved_at' => now(),
            'explanatory_statement_path' => 'consents/es.pdf',
            'consent_form_path' => 'consents/cf.pdf',
            'study_title' => 'Studi Uji Toggle RMAR',
            'study_purpose' => 'Menguji toggle RMAR',
            'allowed_topics' => 'Alur layanan surat, kendala, harapan fitur',
            'excluded_topics' => 'NIK, informasi kesehatan',
            'estimated_duration_minutes' => 20,
            'participant_criteria' => 'Staf aktif',
            'risks' => 'Minimal',
            'benefits' => 'Perbaikan sistem',
            'compensation' => 'Tidak ada',
            'pic_name' => 'Dr. Alex',
            'pic_email' => 'alex@upr.ac.id',
            'pic_phone' => '+628123456',
            'alt_contact_name' => 'Komite Etik',
            'alt_contact_email' => 'etik@upr.ac.id',
            'data_processed' => 'Teks chat saja tanpa audio/video',
            'ai_provider' => 'OpenAI API',
            'ai_provider_retention_note' => 'Sesuai kebijakan API',
            'data_access_roles' => 'Peneliti',
            'storage_location' => 'MySQL',
            'retention_period' => '2 tahun',
            'analysis_usage_desc' => 'Analisis SRS',
            'transcript_review_days' => 7,
            'transcript_review_start_trigger' => 'after_session_ended',
            'withdrawal_deadline_days' => 14,
            'withdrawal_start_trigger' => 'after_transcript_confirmed',
            'deletion_sla_days' => 3,
            'abandoned_session_retention_days' => 7,
            'anonymization_withdrawal_note' => 'Tidak dapat ditarik setelah anonimisasi',
            'simplified_summary' => 'Wawancara murni teks tanpa rekaman audio/video.',
            'stakeholder_opening_notice' => 'Wawancara murni teks.',
            'reviewer_name' => 'Dr. Alex',
            'reviewer_contact' => 'alex@upr.ac.id',
            'draft_ai_tool' => 'CORA',
            'draft_ai_model' => 'gpt-4o-mini',
            'draft_version' => '1.0',
            'published_snapshot' => [
                'version' => '1.0',
                'study_title' => 'Studi Uji Toggle RMAR',
                'estimated_duration_minutes' => 20,
            ],
        ]);

        // Inisialisasi RMAR dengan rating default 0 (blocking)
        RmarEvaluation::ensureDefaultsForProject($project);

        return $project;
    }

    public function test_rmar_toggle_hides_and_disables_rmar_gatekeeper_then_reenables_cleanly(): void
    {
        Mail::fake();
        $admin = User::factory()->create(['role' => 'admin']);
        $stakeholder = User::factory()->create(['role' => 'stakeholder']);
        $project = $this->createProjectWithApprovedConsentAndBlockingRmar($admin);

        $ticketPayload = [
            'label' => 'Staf Uji',
            'start_time' => now()->addMinutes(5)->format('Y-m-d\TH:i'),
            'end_time' => now()->addHours(2)->format('Y-m-d\TH:i'),
            'goal' => 'Menggali kendala layanan surat.',
            'users' => [$stakeholder->id],
        ];

        // 1. Default: RMAR AKTIF -> tombol Audit RMAR muncul, halaman RMAR bisa dibuka, dan tiket DIBLOKIR
        $this->assertTrue(Setting::isRmarAuditEnabled());
        $this->actingAs($admin)
            ->get(route('admin.projects.show', $project))
            ->assertOk()
            ->assertSee('Audit RMAR');

        $this->actingAs($admin)
            ->get(route('admin.projects.rmar.edit', $project))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.projects.tickets.store', $project), $ticketPayload)
            ->assertSessionHasErrors('rmar');

        // 2. Nonaktifkan / HIDE RMAR via Pengaturan Sistem
        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'manual_book_url' => 'https://drive.google.com/file/d/example/view',
                'rmar_audit_enabled' => '0',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertFalse(Setting::isRmarAuditEnabled());
        $this->assertTrue($project->fresh()->isRmarReadyForRelease(true));
        $this->assertEmpty($project->fresh()->rmarBlockingCheckpoints());

        // Detail proyek menyembunyikan tombol Audit RMAR
        $this->actingAs($admin)
            ->get(route('admin.projects.show', $project))
            ->assertOk()
            ->assertDontSee(route('admin.projects.rmar.edit', $project->id), false)
            ->assertSee('Penarikan Data Peserta');

        // Akses langsung URL form RMAR diarahkan kembali ke detail proyek
        $this->actingAs($admin)
            ->get(route('admin.projects.rmar.edit', $project))
            ->assertRedirect(route('admin.projects.show', $project));

        // Pembuatan tiket BERHASIL karena RMAR tidak difungsikan (hanya butuh AI-Consent)
        $this->actingAs($admin)
            ->post(route('admin.projects.tickets.store', $project), $ticketPayload)
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        // 3. Aktifkan kembali RMAR via Pengaturan Sistem -> kembali muncul & memblokir tiket
        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'manual_book_url' => 'https://drive.google.com/file/d/example/view',
                'rmar_audit_enabled' => '1',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertTrue(Setting::isRmarAuditEnabled());
        $this->assertFalse($project->fresh()->isRmarReadyForRelease(false));

        $this->actingAs($admin)
            ->post(route('admin.projects.tickets.store', $project), $ticketPayload)
            ->assertSessionHasErrors('rmar');
    }
}
