<?php

namespace Tests\Feature;

use App\Models\InterviewSession;
use App\Models\Project;
use App\Models\ProjectConsent;
use App\Models\Stakeholder;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InterviewDurationCountdownTest extends TestCase
{
    use RefreshDatabase;

    private function createOngoingSessionWithExpiredTicket(int $durationMinutes = 20, ?int $startedMinutesAgo = 2): array
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'stakeholder', 'name' => 'Siti Uji']);

        $project = Project::create([
            'name' => 'Proyek Uji Durasi',
            'description' => 'Uji countdown durasi wawancara AI-Consent',
            'user_id' => $admin->id,
        ]);

        $consent = ProjectConsent::create([
            'project_id' => $project->id,
            'version' => '1.0',
            'status' => ProjectConsent::STATUS_APPROVED,
            'study_title' => 'Studi Durasi 20 Menit',
            'estimated_duration_minutes' => $durationMinutes,
            'transcript_review_days' => 7,
            'withdrawal_deadline_days' => 14,
            'published_snapshot' => [
                'version' => '1.0',
                'study_title' => 'Studi Durasi 20 Menit',
                'estimated_duration_minutes' => $durationMinutes,
            ],
        ]);

        // Tiket sengaja sudah lewat end_time / expires_at 2 jam lalu!
        $ticket = Ticket::create([
            'project_id' => $project->id,
            'code' => 'EXPIRED01',
            'label' => 'Staf Akademik',
            'start_time' => now()->subHours(5),
            'end_time' => now()->subHours(2),
            'expires_at' => now()->subHours(2),
            'max_uses' => 10,
            'created_by' => $admin->id,
        ]);

        $stakeholder = Stakeholder::create([
            'user_id' => $user->id,
            'project_id' => $project->id,
            'ticket_id' => $ticket->id,
            'role_label' => 'Staf Akademik',
        ]);

        $startedAt = now()->subMinutes($startedMinutesAgo ?? 0);

        $session = InterviewSession::create([
            'stakeholder_id' => $stakeholder->id,
            'project_id' => $project->id,
            'status' => 'ongoing',
            'session_state' => InterviewSession::SESSION_ONGOING,
            'transcript_state' => InterviewSession::TRANSCRIPT_DRAFT,
            'data_usage_state' => InterviewSession::DATA_HELD,
            'consent_version' => '1.0',
            'consent_given_at' => $startedAt,
            'started_at' => $startedAt,
            'duration_limit_minutes' => $durationMinutes,
            'paused_seconds' => 0,
            'consent_snapshot' => $consent->published_snapshot,
        ]);

        return [$user, $session, $ticket];
    }

    public function test_ongoing_interview_ignores_expired_ticket_and_displays_duration_countdown(): void
    {
        [$user, $session] = $this->createOngoingSessionWithExpiredTicket(durationMinutes: 20, startedMinutesAgo: 2);

        $response = $this->actingAs($user)->get(route('interview.show', $session));

        $response->assertOk();
        $response->assertSee('interview-countdown-pill', false);
        $response->assertSee('interview-countdown-value', false);
        $response->assertViewHas('canInteract', true);
        $response->assertViewHas('durationMinutes', 20);
        $response->assertViewHas('isDurationExpired', false);

        // Sisa waktu sekitar 18 menit (~1080 detik)
        $remaining = $session->fresh()->remainingDurationSeconds();
        $this->assertGreaterThanOrEqual(1060, $remaining);
        $this->assertLessThanOrEqual(1090, $remaining);
    }

    public function test_pause_freezes_countdown_and_resume_accumulates_paused_seconds(): void
    {
        [$user, $session] = $this->createOngoingSessionWithExpiredTicket(durationMinutes: 20, startedMinutesAgo: 5);

        // Pause 30 menit lalu — jika tidak dibekukan, 20 menit sudah pasti habis!
        $session->update([
            'session_state' => InterviewSession::SESSION_PAUSED,
            'paused_at' => now()->subMinutes(30),
            'consent_given_at' => now()->subMinutes(35),
            'started_at' => now()->subMinutes(35),
        ]);

        $session->refresh();
        $this->assertFalse($session->isDurationExpired());
        // Sisa harus tetap ~15 menit (900 detik)
        $this->assertGreaterThanOrEqual(890, $session->remainingDurationSeconds());
        $this->assertLessThanOrEqual(910, $session->remainingDurationSeconds());

        // Resume sesi -> durasi jeda 30 menit masuk ke paused_seconds
        $this->actingAs($user)
            ->post(route('interview.resume', $session), ['confirm_ready' => '1'])
            ->assertRedirect(route('interview.show', $session));

        $session->refresh();
        $this->assertEquals(InterviewSession::SESSION_ONGOING, $session->session_state);
        $this->assertGreaterThanOrEqual(1790, $session->paused_seconds);
        $this->assertFalse($session->isDurationExpired());
        $this->assertGreaterThanOrEqual(885, $session->remainingDurationSeconds());
    }

    public function test_timeout_endpoint_rejects_early_request_and_finalizes_when_duration_elapsed(): void
    {
        [$user, $session] = $this->createOngoingSessionWithExpiredTicket(durationMinutes: 20, startedMinutesAgo: 5);

        // 1. Masih tersisa ~15 menit -> timeout harus ditolak (expired: false)
        $early = $this->actingAs($user)
            ->postJson(route('interview.timeout', $session));
        $early->assertOk()->assertJson(['expired' => false]);
        $this->assertEquals('ongoing', $session->fresh()->status);

        // 2. Majukan started/consent menjadi 21 menit lalu -> durasi 20 menit habis
        $session->update([
            'consent_given_at' => now()->subMinutes(21),
            'started_at' => now()->subMinutes(21),
        ]);

        $done = $this->actingAs($user)
            ->postJson(route('interview.timeout', $session));
        $done->assertOk()->assertJson([
            'expired' => true,
            'redirect' => route('interview.review', $session->id),
        ]);

        $session->refresh();
        $this->assertEquals('completed', $session->status);
        $this->assertEquals(InterviewSession::SESSION_COMPLETED, $session->session_state);
        $this->assertEquals(InterviewSession::TRANSCRIPT_REVIEW_PENDING, $session->transcript_state);
        $this->assertEquals(InterviewSession::DATA_HELD, $session->data_usage_state);
    }

    public function test_send_message_after_duration_elapsed_auto_finalizes_to_review(): void
    {
        [$user, $session] = $this->createOngoingSessionWithExpiredTicket(durationMinutes: 10, startedMinutesAgo: 12);

        $res = $this->actingAs($user)
            ->postJson(route('interview.message', $session), ['content' => 'Pesan terlambat setelah waktu habis']);

        $res->assertStatus(422)->assertJson([
            'duration_expired' => true,
            'redirect' => route('interview.review', $session->id),
        ]);

        $this->assertEquals('completed', $session->fresh()->status);
        $this->assertEquals(InterviewSession::DATA_HELD, $session->fresh()->data_usage_state);
    }

    public function test_llm_pacing_engine_adapts_phases_and_highlights_uncovered_goals_in_prompt(): void
    {
        [$user, $session] = $this->createOngoingSessionWithExpiredTicket(durationMinutes: 20, startedMinutesAgo: 2);
        $service = app(\App\Services\InterviewSessionService::class);

        // Simpan progres goal_results: 1 tercapai, 2 belum tergali
        $session->update([
            'goal_results' => [
                ['point' => 'Alur pengajuan surat saat ini', 'status' => 'tercapai', 'reason' => 'Sudah dijelaskan'],
                ['point' => 'Kendala tanda tangan pimpinan', 'status' => 'belum', 'reason' => 'Belum digali dampaknya'],
                ['point' => 'Harapan notifikasi status real-time', 'status' => 'belum', 'reason' => 'Belum ditanyakan'],
            ],
        ]);

        // Fase 1: 2 menit berjalan dari 20 menit (sisa 90%) -> exploration
        $p1 = $service->buildTimePacingProfile($session->fresh());
        $this->assertTrue($p1['enabled']);
        $this->assertEquals('exploration', $p1['phase']);
        $this->assertCount(1, $p1['covered_goals']);
        $this->assertCount(2, $p1['uncovered_goals']);

        // Fase 2: 10 menit berjalan dari 20 menit (sisa 50%) -> focused_coverage
        $session->update([
            'consent_given_at' => now()->subMinutes(10),
            'started_at' => now()->subMinutes(10),
        ]);
        $p2 = $service->buildTimePacingProfile($session->fresh());
        $this->assertEquals('focused_coverage', $p2['phase']);

        // Fase 3: 16 menit berjalan dari 20 menit (sisa 4 menit) -> prioritized_compression
        $session->update([
            'consent_given_at' => now()->subMinutes(16),
            'started_at' => now()->subMinutes(16),
        ]);
        $p3 = $service->buildTimePacingProfile($session->fresh());
        $this->assertEquals('prioritized_compression', $p3['phase']);

        app()->setLocale('id');
        $promptId = $service->buildTimePacingPromptBlock($session->fresh());
        $this->assertStringContainsString('PRIORITIZED COMPRESSION', $promptId);
        $this->assertStringContainsString('[DONE] Alur pengajuan surat saat ini', $promptId);
        $this->assertStringContainsString('[PENDING] Kendala tanda tangan pimpinan', $promptId);
        $this->assertStringContainsString('[PENDING] Harapan notifikasi status real-time', $promptId);

        app()->setLocale('en');
        $promptEn = $service->buildTimePacingPromptBlock($session->fresh());
        $this->assertStringContainsString('DYNAMIC TIME-BUDGET PACING', $promptEn);
        $this->assertStringContainsString('STILL UNCOVERED GOALS', $promptEn);

        // Fase 4: 18.5 menit berjalan dari 20 menit (sisa 90 detik <= 144 detik wrap_up) + 2 jawaban stakeholder -> wrap_up trigger
        $session->update([
            'consent_given_at' => now()->subSeconds(1110),
            'started_at' => now()->subSeconds(1110),
        ]);
        $session->messages()->create(['sender' => 'stakeholder', 'content' => 'Jawaban 1']);
        $session->messages()->create(['sender' => 'stakeholder', 'content' => 'Jawaban 2']);

        $p4 = $service->buildTimePacingProfile($session->fresh());
        $this->assertEquals('wrap_up', $p4['phase']);
        $this->assertTrue($p4['should_trigger_wrap_up_summary']);
        $this->assertTrue($service->shouldEndBasedOnGoal($session->fresh()));
    }

    public function test_after_duration_expires_stakeholder_can_still_edit_redact_confirm_receipt_and_withdraw(): void
    {
        [$user, $session] = $this->createOngoingSessionWithExpiredTicket(durationMinutes: 10, startedMinutesAgo: 15);

        $msg1 = $session->messages()->create([
            'sender' => 'stakeholder',
            'content' => 'Proses surat saat ini lambat karena manual.',
        ]);
        $msg2 = $session->messages()->create([
            'sender' => 'stakeholder',
            'content' => 'Kalimat sensitif yang ingin saya hapus.',
        ]);

        // 1. Durasi habis -> timeout mengakhiri chat ke review_pending & data held
        $this->actingAs($user)
            ->postJson(route('interview.timeout', $session))
            ->assertOk()
            ->assertJson(['expired' => true, 'redirect' => route('interview.review', $session->id)]);

        // 2. Halaman Review Transkrip tetap bisa dibuka penuh meski durasi & tiket sudah habis
        $reviewPage = $this->actingAs($user)->get(route('interview.review', $session));
        $reviewPage->assertOk();
        $reviewPage->assertSee('Koreksi Teks');
        $reviewPage->assertSee('Jangan Sertakan / Redact');

        // 3. Stakeholder tetap bisa EDIT (koreksi) jawaban setelah waktu habis
        $this->actingAs($user)
            ->post(route('interview.review.correct', [$session, $msg1]), [
                'corrected_content' => 'Proses surat saat ini memakan waktu 5 hari karena masih manual.',
            ])
            ->assertRedirect();
        $this->assertEquals('Proses surat saat ini memakan waktu 5 hari karena masih manual.', $msg1->fresh()->effectiveContent());

        // 4. Stakeholder tetap bisa HAPUS (redact) jawaban sensitif setelah waktu habis
        $this->actingAs($user)
            ->post(route('interview.review.redact', [$session, $msg2]))
            ->assertRedirect();
        $this->assertTrue((bool) $msg2->fresh()->is_redacted);

        // 5. Stakeholder tetap bisa KONFIRMASI transkrip + pilih izin data secara terpisah
        $this->actingAs($user)
            ->post(route('interview.review.confirm', $session), [
                'confirm_transcript_copy' => '1',
                'authorize_research_analysis' => '1',
                'allow_quotes' => '0',
                'allow_reuse' => '0',
                'allow_followup' => '1',
            ])
            ->assertRedirect(route('interview.receipt', $session));

        // 6. Receipt Web & PDF tetap bisa diakses (dan tidak berisi teks yang dihapus)
        $receiptPage = $this->actingAs($user)->get(route('interview.receipt', $session));
        $receiptPage->assertOk();
        $receiptPage->assertSee('memakan waktu 5 hari karena masih manual');
        $receiptPage->assertDontSee('Kalimat sensitif yang ingin saya hapus');

        $this->actingAs($user)
            ->get(route('interview.receipt.pdf', $session))
            ->assertOk();

        // 7. Stakeholder tetap bisa TARIK DATA (withdrawal) setelah waktu habis
        $this->actingAs($user)
            ->post(route('interview.review.withdraw', $session), [
                'requester_note' => 'Tarik data pasca waktu habis',
            ])
            ->assertRedirect(route('interview.receipt', $session));

        $this->assertEquals(InterviewSession::DATA_WITHDRAWN, $session->fresh()->data_usage_state);
    }
}
