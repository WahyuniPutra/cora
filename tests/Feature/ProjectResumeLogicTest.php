<?php

namespace Tests\Feature;

use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\Project;
use App\Models\ProjectSummary;
use App\Models\Stakeholder;
use App\Models\StakeholderSummary;
use App\Models\Ticket;
use App\Models\User;
use App\Services\GeminiClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class ProjectResumeLogicTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create(['role' => 'admin', 'name' => 'Admin Resume Test']);
    }

    private function createProjectWithTicket(User $admin): array
    {
        $project = Project::create([
            'name' => 'Sistem Mobile Klinik Sehat Bersama',
            'description' => 'Sistem janji temu dan konsultasi klinik.',
            'user_id' => $admin->id,
        ]);

        $ticket = Ticket::create([
            'project_id' => $project->id,
            'label' => 'Evaluasi',
            'max_uses' => 10,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHours(3),
            'expires_at' => now()->addHours(3),
            'goal' => '1. Gali kebutuhan booking dan antrian.',
        ]);

        return [$project, $ticket];
    }

    private function createSessionForRole(
        Project $project,
        Ticket $ticket,
        string $name,
        string $roleLabel,
        array $sessionOverrides = []
    ): InterviewSession {
        $user = User::factory()->create([
            'role' => 'stakeholder',
            'name' => $name,
            'position' => $roleLabel,
            'institution' => 'Klinik Sehat Bersama',
        ]);

        $stakeholder = Stakeholder::create([
            'user_id' => $user->id,
            'project_id' => $project->id,
            'ticket_id' => $ticket->id,
            'role_label' => $roleLabel,
        ]);

        return InterviewSession::create(array_merge([
            'stakeholder_id' => $stakeholder->id,
            'project_id' => $project->id,
            'status' => 'completed',
            'session_state' => InterviewSession::SESSION_COMPLETED,
            'transcript_state' => InterviewSession::TRANSCRIPT_CONFIRMED,
            'data_usage_state' => InterviewSession::DATA_ALLOWED,
            'consent_given_at' => now()->subMinutes(10),
            'transcript_confirmed_at' => now()->subMinute(),
            'started_at' => now()->subMinutes(10),
            'ended_at' => now()->subMinutes(2),
        ], $sessionOverrides));
    }

    public function test_resume_synthesizes_mixed_confirmed_summaries_and_direct_answers_while_excluding_redacted_empty_and_declined_sessions(): void
    {
        $admin = $this->createAdmin();
        [$project, $ticket] = $this->createProjectWithTicket($admin);

        // Session A: Selesai penuh dengan StakeholderSummary + jawaban langsung bersih (tanpa redaksi/koreksi)
        $sessionA = $this->createSessionForRole($project, $ticket, 'dr. Raka', 'Dokter', [
            'allow_quotes' => true,
            'summary_generated_at' => now()->subMinutes(3),
        ]);
        $msgA1 = Message::create([
            'session_id' => $sessionA->id,
            'sender' => 'agent',
            'content' => 'Apa kebutuhan utama Anda di jadwal praktik?',
            'is_question' => true,
        ]);
        $msgA1->forceFill(['created_at' => now()->subMinutes(8)])->save();

        $msgA2 = Message::create([
            'session_id' => $sessionA->id,
            'sender' => 'stakeholder',
            'content' => 'DETAIL_LANGSUNG_DOKTER_NOTIFIKASI_PERUBAHAN_JADWAL',
        ]);
        $msgA2->forceFill(['created_at' => now()->subMinutes(7)])->save();
        StakeholderSummary::create([
            'stakeholder_id' => $sessionA->stakeholder_id,
            'summary' => 'RINGKASAN_TERKONFIRMASI_DOKTER_JADWAL_TERPUSAT',
        ]);

        // Session B: Berhenti awal / waktu habis TANPA StakeholderSummary (hanya jawaban langsung Q&A)
        $sessionB = $this->createSessionForRole($project, $ticket, 'Siti Admin', 'Staf Administrasi', [
            'allow_quotes' => false,
            'summary_generated_at' => null,
        ]);
        Message::create([
            'session_id' => $sessionB->id,
            'sender' => 'agent',
            'content' => 'Ceritakan kendala pencatatan janji temu saat ini.',
            'is_question' => true,
        ]);
        Message::create([
            'session_id' => $sessionB->id,
            'sender' => 'stakeholder',
            'content' => 'JAWABAN_LANGSUNG_STAF_ANTI_DOUBLE_BOOKING',
        ]);
        Message::create([
            'session_id' => $sessionB->id,
            'sender' => 'agent',
            'content' => 'PERTANYAAN_DILEWATI_TIDAK_BOLEH_MASUK',
            'is_question' => true,
            'is_skipped' => true,
        ]);

        // Session C: Pernah punya StakeholderSummary lama + pesan ringkasan agen,
        // lalu peserta mengoreksi 1 jawaban & menghapus (redact) 1 jawaban sensitif
        $sessionC = $this->createSessionForRole($project, $ticket, 'Budi Pasien', 'Pasien', [
            'allow_quotes' => false,
            'summary_generated_at' => now()->subMinutes(4),
        ]);
        Message::create([
            'session_id' => $sessionC->id,
            'sender' => 'agent',
            'content' => 'Apa harapan Anda terhadap aplikasi pasien?',
            'is_question' => true,
        ]);
        Message::create([
            'session_id' => $sessionC->id,
            'sender' => 'stakeholder',
            'content' => 'Teks lama pasien sebelum koreksi.',
            'corrected_content' => 'JAWABAN_KOREKSI_PASIEN_REMINDER_DAN_ANTRIAN',
            'corrected_at' => now()->subMinute(),
        ]);
        Message::create([
            'session_id' => $sessionC->id,
            'sender' => 'stakeholder',
            'content' => 'RAHASIA_PASIEN_YANG_DIREKSI_TIDAK_BOLEH_BOCOR',
            'is_redacted' => true,
            'redacted_at' => now()->subMinute(),
        ]);
        Message::create([
            'session_id' => $sessionC->id,
            'sender' => 'agent',
            'content' => 'RINGKASAN_AGEN_LAMA_MENGANDUNG_RAHASIA_PASIEN',
            'is_question' => false,
        ]);
        StakeholderSummary::create([
            'stakeholder_id' => $sessionC->stakeholder_id,
            'summary' => 'STAKEHOLDER_SUMMARY_LAMA_MENGANDUNG_RAHASIA_PASIEN',
        ]);

        // Session D: Diizinkan secara consent, tetapi SELURUH jawaban stakeholder direksi (tersisa sapaan AI saja)
        $sessionD = $this->createSessionForRole($project, $ticket, 'Peserta Kosong', 'Pasien');
        Message::create([
            'session_id' => $sessionD->id,
            'sender' => 'agent',
            'content' => 'SAPAAN_AI_SESI_KOSONG_TIDAK_BOLEH_MASUK',
            'is_question' => true,
        ]);
        Message::create([
            'session_id' => $sessionD->id,
            'sender' => 'stakeholder',
            'content' => 'SATU_SATUNYA_JAWABAN_DIHAPUS',
            'is_redacted' => true,
        ]);

        // Session E: Transkrip dikonfirmasi, namun menolak izin analisis (DATA_DECLINED)
        $sessionE = $this->createSessionForRole($project, $ticket, 'Peserta Menolak Analisis', 'Dokter', [
            'data_usage_state' => InterviewSession::DATA_DECLINED,
        ]);
        Message::create([
            'session_id' => $sessionE->id,
            'sender' => 'stakeholder',
            'content' => 'JAWABAN_SESI_DECLINED_HARUS_DIKECUALIKAN',
        ]);

        // Mock LLM dan tangkap prompt gabungan untuk diverifikasi
        $capturedPrompt = '';
        $mockLlm = Mockery::mock(GeminiClient::class);
        $mockLlm->shouldReceive('chat')
            ->once()
            ->andReturnUsing(function (array $messages) use (&$capturedPrompt) {
                $capturedPrompt = $messages[1]['content'] ?? '';

                return "Gambaran Umum\nSistem mobile Klinik Sehat Bersama menyatukan jadwal dokter, pencatatan staf anti double booking, dan pengingat antrian pasien.";
            });
        $this->app->instance(GeminiClient::class, $mockLlm);

        $this->actingAs($admin)
            ->post(route('admin.projects.resume.generate', $project))
            ->assertRedirect()
            ->assertSessionHas('success');

        // 1. Verifikasi konten yang HARUS masuk ke LLM
        $this->assertStringContainsString('RINGKASAN_TERKONFIRMASI_DOKTER_JADWAL_TERPUSAT', $capturedPrompt);
        $this->assertStringContainsString('DETAIL_LANGSUNG_DOKTER_NOTIFIKASI_PERUBAHAN_JADWAL', $capturedPrompt);
        $this->assertStringContainsString('JAWABAN_LANGSUNG_STAF_ANTI_DOUBLE_BOOKING', $capturedPrompt);
        $this->assertStringContainsString('JAWABAN_KOREKSI_PASIEN_REMINDER_DAN_ANTRIAN', $capturedPrompt);

        // 2. Verifikasi konten yang WAJIB DIKECUALIKAN (redacted, stale summary, skipped, empty session, declined)
        $this->assertStringNotContainsString('RAHASIA_PASIEN_YANG_DIREKSI_TIDAK_BOLEH_BOCOR', $capturedPrompt);
        $this->assertStringNotContainsString('RINGKASAN_AGEN_LAMA_MENGANDUNG_RAHASIA_PASIEN', $capturedPrompt);
        $this->assertStringNotContainsString('STAKEHOLDER_SUMMARY_LAMA_MENGANDUNG_RAHASIA_PASIEN', $capturedPrompt);
        $this->assertStringNotContainsString('PERTANYAAN_DILEWATI_TIDAK_BOLEH_MASUK', $capturedPrompt);
        $this->assertStringNotContainsString('SAPAAN_AI_SESI_KOSONG_TIDAK_BOLEH_MASUK', $capturedPrompt);
        $this->assertStringNotContainsString('SATU_SATUNYA_JAWABAN_DIHAPUS', $capturedPrompt);
        $this->assertStringNotContainsString('JAWABAN_SESI_DECLINED_HARUS_DIKECUALIKAN', $capturedPrompt);

        // 3. Verifikasi metadata provenance pada ProjectSummary
        $summary = ProjectSummary::where('project_id', $project->id)->latest('version')->firstOrFail();
        $this->assertEquals(3, $summary->meta['included_count']);
        $this->assertEquals(1, $summary->meta['summary_and_answers_count']);
        $this->assertEquals(2, $summary->meta['direct_answers_count']);
        $this->assertEquals(1, $summary->meta['excluded_consent_count']);
        $this->assertEquals(1, $summary->meta['excluded_no_answers_count']);

        // 4. Verifikasi halaman Resume Show & Download PDF berjalan sukses
        $this->actingAs($admin)
            ->get(route('admin.projects.resume.show', $project))
            ->assertOk()
            ->assertSee('3 / 5 Sesi Siap Digabung')
            ->assertSee('Jawaban Langsung');

        $this->actingAs($admin)
            ->get(route('admin.projects.resume.download_pdf', $project))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_resume_uses_direct_answers_when_stakeholder_adds_more_answers_after_earlier_summary(): void
    {
        $admin = $this->createAdmin();
        [$project, $ticket] = $this->createProjectWithTicket($admin);

        $session = $this->createSessionForRole($project, $ticket, 'dr. Tambahan', 'Dokter', [
            'summary_generated_at' => now()->subMinutes(5),
        ]);
        $mEarly = Message::create([
            'session_id' => $session->id,
            'sender' => 'stakeholder',
            'content' => 'Jawaban awal tentang jadwal dokter.',
        ]);
        $mEarly->forceFill(['created_at' => now()->subMinutes(8)])->save();

        StakeholderSummary::create([
            'stakeholder_id' => $session->stakeholder_id,
            'summary' => 'RINGKASAN_LAMA_SEBELUM_TAMBAHAN',
        ]);

        $mLate = Message::create([
            'session_id' => $session->id,
            'sender' => 'stakeholder',
            'content' => 'JAWABAN_TAMBAHAN_SETELAH_RINGKASAN_FITUR_ANTRIAN_REALTIME',
        ]);
        $mLate->forceFill(['created_at' => now()->subMinutes(2)])->save();

        $capturedPrompt = '';
        $mockLlm = Mockery::mock(GeminiClient::class);
        $mockLlm->shouldReceive('chat')->once()->andReturnUsing(function (array $messages) use (&$capturedPrompt) {
            $capturedPrompt = $messages[1]['content'] ?? '';

            return "Gambaran Umum\nSistem mendukung antrian realtime sesuai tambahan dokter.";
        });
        $this->app->instance(GeminiClient::class, $mockLlm);

        $this->actingAs($admin)
            ->post(route('admin.projects.resume.generate', $project))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertStringContainsString('JAWABAN_TAMBAHAN_SETELAH_RINGKASAN_FITUR_ANTRIAN_REALTIME', $capturedPrompt);
        $this->assertStringNotContainsString('RINGKASAN_LAMA_SEBELUM_TAMBAHAN', $capturedPrompt);

        $summary = ProjectSummary::where('project_id', $project->id)->latest('version')->firstOrFail();
        $this->assertEquals(1, $summary->meta['direct_answers_count']);
        $this->assertEquals(0, $summary->meta['summary_and_answers_count']);
    }

    public function test_resume_blocks_generation_when_all_stakeholder_answers_were_redacted(): void
    {
        $admin = $this->createAdmin();
        [$project, $ticket] = $this->createProjectWithTicket($admin);

        $session = $this->createSessionForRole($project, $ticket, 'Peserta Hapus Semua', 'Pasien');
        Message::create([
            'session_id' => $session->id,
            'sender' => 'agent',
            'content' => 'Halo, silakan ceritakan kebutuhan Anda.',
            'is_question' => true,
        ]);
        Message::create([
            'session_id' => $session->id,
            'sender' => 'stakeholder',
            'content' => 'Jawaban yang kemudian dihapus seluruhnya.',
            'is_redacted' => true,
        ]);

        $mockLlm = Mockery::mock(GeminiClient::class);
        $mockLlm->shouldNotReceive('chat');
        $this->app->instance(GeminiClient::class, $mockLlm);

        $this->actingAs($admin)
            ->post(route('admin.projects.resume.generate', $project))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertEquals(0, ProjectSummary::where('project_id', $project->id)->count());
    }
}
