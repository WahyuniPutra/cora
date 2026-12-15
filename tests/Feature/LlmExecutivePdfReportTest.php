<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\LlmMonitoringController;
use App\Models\LlmUsageLog;
use App\Models\Setting;
use App\Models\User;
use App\Services\GeminiClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LlmExecutivePdfReportTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin Executive Test',
        ]);
    }

    private function seedUsageLogs(): void
    {
        config()->set('openai.api_key', 'sk-proj-SECRETRAWKEY1234567890ABCDEF');
        config()->set('openai.chat_model', 'gpt-4o-mini');
        config()->set('openai.embedding_model', 'text-embedding-3-small');

        Setting::set('llm_budget_usd', '100.00');
        Setting::set('llm_credit_expiry', '2027-01-04');
        Setting::set('llm_budget_alert_pct', '80');

        LlmUsageLog::create([
            'provider' => 'openai',
            'model' => 'gpt-4o-mini',
            'request_type' => LlmUsageLog::TYPE_CHAT,
            'status' => LlmUsageLog::STATUS_SUCCESS,
            'http_status' => 200,
            'prompt_tokens' => 1200,
            'completion_tokens' => 300,
            'total_tokens' => 1500,
            'estimated_cost_usd' => 0.00036,
            'latency_ms' => 1150,
            'created_at' => now()->subHours(3),
        ]);

        LlmUsageLog::create([
            'provider' => 'openai',
            'model' => 'text-embedding-3-small',
            'request_type' => LlmUsageLog::TYPE_EMBEDDING,
            'status' => LlmUsageLog::STATUS_SUCCESS,
            'http_status' => 200,
            'prompt_tokens' => 500,
            'completion_tokens' => 0,
            'total_tokens' => 500,
            'estimated_cost_usd' => 0.00001,
            'latency_ms' => 420,
            'created_at' => now()->subHours(2),
        ]);

        LlmUsageLog::create([
            'provider' => 'openai',
            'model' => 'gpt-4o-mini',
            'request_type' => LlmUsageLog::TYPE_CHAT,
            'status' => LlmUsageLog::STATUS_ERROR,
            'http_status' => 429,
            'prompt_tokens' => 0,
            'completion_tokens' => 0,
            'total_tokens' => 0,
            'estimated_cost_usd' => 0.0,
            'latency_ms' => 890,
            'error_message' => 'Rate limit exceeded for test verification.',
            'created_at' => now()->subHour(),
        ]);
    }

    public function test_admin_can_download_executive_pdf_in_indonesian_and_english_matching_locale(): void
    {
        $admin = $this->makeAdmin();
        $this->seedUsageLogs();

        // 1. Halaman Monitoring menampilkan tombol ekspor sesuai bahasa (ID & EN)
        $this->actingAs($admin)
            ->withSession(['locale' => 'id'])
            ->get(route('admin.monitoring.llm_usage'))
            ->assertOk()
            ->assertSee('Ekspor Laporan Eksekutif (PDF)');

        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.monitoring.llm_usage'))
            ->assertOk()
            ->assertSee('Export Executive Report (PDF)');

        // Mock LLM agar pengujian cepat, terisolasi, dan memverifikasi pencatatan log pembuatan laporan
        $mockLlm = \Mockery::mock(GeminiClient::class);
        $mockLlm->shouldReceive('activeProvider')->andReturn('openai');
        $mockLlm->shouldReceive('activeModel')->andReturn('gpt-4o-mini');
        $mockLlm->shouldReceive('chat')
            ->twice()
            ->andReturnUsing(function (array $messages) {
                LlmUsageLog::safeRecord([
                    'provider' => 'openai',
                    'model' => 'gpt-4o-mini',
                    'request_type' => LlmUsageLog::TYPE_CHAT,
                    'status' => LlmUsageLog::STATUS_SUCCESS,
                    'http_status' => 200,
                    'prompt_tokens' => 900,
                    'completion_tokens' => 350,
                    'total_tokens' => 1250,
                    'latency_ms' => 1100,
                ]);

                $isEnPrompt = str_contains($messages[0]['content'] ?? '', 'Principal AI Infrastructure');

                return json_encode($isEnPrompt ? [
                    'executive_summary' => 'AI-synthesized English executive summary grounded in verified CORA telemetry.',
                    'executive_takeaway' => 'Chat and Embedding workloads operate smoothly within budget.',
                    'budget_analysis' => 'Unit economics remain highly efficient with ample remaining credit.',
                    'performance_analysis' => 'Latency percentiles remain well within operational targets.',
                    'trend_analysis' => 'Activity spikes align with scheduled evaluation sessions.',
                    'conclusion_paragraphs' => [
                        'In conclusion, CORA LLM API operations remain reliable and cost-effective.',
                        'All keys stay masked and no private transcripts are stored in usage logs.',
                    ],
                ] : [
                    'executive_summary' => 'Ringkasan eksekutif hasil sintesis AI berbasis telemetri CORA terverifikasi.',
                    'executive_takeaway' => 'Beban kerja Chat dan Embedding berjalan efisien dalam batas anggaran.',
                    'budget_analysis' => 'Ekonomi unit sangat hemat dengan sisa kuota kredit yang luas.',
                    'performance_analysis' => 'Distribusi persentil latensi berada pada batas operasional yang sehat.',
                    'trend_analysis' => 'Lonjakan aktivitas selaras dengan sesi evaluasi terjadwal.',
                    'conclusion_paragraphs' => [
                        'Secara keseluruhan, operasional API LLM CORA berjalan andal dan efisien.',
                        'Seluruh API key tetap tersamar tanpa menyimpan percakapan pribadi pada log.',
                    ],
                ]);
            });
        $this->app->instance(GeminiClient::class, $mockLlm);

        // 2. Ekspor PDF Bahasa Indonesia -> panggilan LLM pembuatan laporan langsung ikut tercatat (+1 log)
        $countBeforeId = LlmUsageLog::count();
        $idResponse = $this->actingAs($admin)
            ->withSession(['locale' => 'id'])
            ->get(route('admin.monitoring.llm_usage.export_pdf'));

        $idResponse->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString(
            'laporan-eksekutif-pemakaian-api-llm-',
            (string) $idResponse->headers->get('content-disposition')
        );
        $this->assertStringStartsWith('%PDF-', (string) $idResponse->getContent());
        $this->assertEquals($countBeforeId + 1, LlmUsageLog::count());

        // 3. Ekspor PDF Bahasa Inggris -> panggilan LLM pembuatan laporan langsung ikut tercatat (+1 log)
        $countBeforeEn = LlmUsageLog::count();
        $enResponse = $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.monitoring.llm_usage.export_pdf'));

        $enResponse->assertOk()
            ->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString(
            'executive-llm-api-usage-report-',
            (string) $enResponse->headers->get('content-disposition')
        );
        $this->assertStringStartsWith('%PDF-', (string) $enResponse->getContent());
        $this->assertEquals($countBeforeEn + 1, LlmUsageLog::count());

        // 4. Verifikasi isi narasi deskriptif mendalam, deep analytics (P50/P95, sampel In/Out, simulasi biaya)
        //    serta masking API key (tidak pernah bocor)
        $controller = app(LlmMonitoringController::class);
        $metrics = $controller->collectUsageMetrics(app(GeminiClient::class));
        $deep = $controller->collectDeepAnalytics($metrics);

        $this->assertEquals(4, $deep['type_stats']['chat']['requests']);
        $this->assertEquals(1, $deep['type_stats']['embedding']['requests']);
        $this->assertNotEmpty($deep['sample_requests']);
        $this->assertNotNull($deep['worked_cost']);
        $this->assertEquals(1500, $deep['worked_cost']['total_tokens']);
        $this->assertGreaterThan(0, $deep['overall_latency']['p50']);
        $this->assertGreaterThanOrEqual($deep['overall_latency']['p50'], $deep['overall_latency']['p95']);

        $narrativeId = $controller->buildExecutiveNarrative($metrics, false, $deep);
        $this->assertStringContainsString('Platform CORA beroperasi aktif', $narrativeId['executive_summary']);
        $this->assertStringContainsString('4,500 token', $narrativeId['executive_summary']);
        $this->assertStringContainsString('Sorotan Operasional', $narrativeId['executive_takeaway']);
        $this->assertStringContainsString('llm_usage_logs', $narrativeId['sample_explanation']);
        $this->assertStringNotContainsString('SECRETRAWKEY1234567890', $narrativeId['executive_summary']);
        $this->assertNotEmpty($narrativeId['conclusion_paragraphs']);
        $this->assertStringContainsString('Secara keseluruhan', $narrativeId['conclusion_paragraphs'][0]);

        $narrativeEn = $controller->buildExecutiveNarrative($metrics, true, $deep);
        $this->assertStringContainsString('CORA is actively operating', $narrativeEn['executive_summary']);
        $this->assertStringContainsString('4,500 tokens', $narrativeEn['executive_summary']);
        $this->assertStringContainsString('Operational Highlights', $narrativeEn['executive_takeaway']);
        $this->assertStringContainsString('llm_usage_logs', $narrativeEn['sample_explanation']);
        $this->assertStringNotContainsString('SECRETRAWKEY1234567890', $narrativeEn['executive_summary']);
        $this->assertNotEmpty($narrativeEn['conclusion_paragraphs']);
        $this->assertStringContainsString('In conclusion', $narrativeEn['conclusion_paragraphs'][0]);
    }

    public function test_executive_pdf_renders_cleanly_with_zero_logs_and_blocks_non_admin(): void
    {
        $admin = $this->makeAdmin();
        $stakeholder = User::factory()->create(['role' => 'stakeholder']);

        // 1. Stakeholder tidak boleh mengakses ekspor PDF
        $this->actingAs($stakeholder)
            ->get(route('admin.monitoring.llm_usage.export_pdf'))
            ->assertStatus(403);

        // 2. Database log kosong (0 request) dan LLM gagal/offline tetap fallback aman tanpa error (ID & EN)
        $failingLlm = \Mockery::mock(GeminiClient::class);
        $failingLlm->shouldReceive('activeProvider')->andReturn('openai');
        $failingLlm->shouldReceive('activeModel')->andReturn('gpt-4o-mini');
        $failingLlm->shouldReceive('chat')->andThrow(new \RuntimeException('Simulated offline API'));
        $this->app->instance(GeminiClient::class, $failingLlm);

        $this->actingAs($admin)
            ->withSession(['locale' => 'id'])
            ->get(route('admin.monitoring.llm_usage.export_pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.monitoring.llm_usage.export_pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_llm_usage_sync_command_exports_and_merges_idempotently_without_duplicates(): void
    {
        $this->seedUsageLogs();
        $this->assertEquals(3, LlmUsageLog::count());

        // 1. Export JSON dari kondisi awal (3 baris)
        \Illuminate\Support\Facades\Artisan::call('llm:usage-sync', ['--export' => true]);
        $exportedJson = \Illuminate\Support\Facades\Artisan::output();
        $decoded = json_decode($exportedJson, true);

        $this->assertIsArray($decoded);
        $this->assertEquals(3, $decoded['count']);

        // 2. Import ulang payload yang sama -> 0 baris baru (100% idempoten, tidak duplikat)
        $tmpPath = storage_path('app/test_llm_sync_payload.json');
        file_put_contents($tmpPath, $exportedJson);

        try {
            \Illuminate\Support\Facades\Artisan::call('llm:usage-sync', ['--import' => $tmpPath]);
            $res1 = json_decode(\Illuminate\Support\Facades\Artisan::output(), true);
            $this->assertEquals(0, $res1['inserted']);
            $this->assertEquals(3, $res1['skipped_duplicates']);
            $this->assertEquals(3, LlmUsageLog::count());

            // 3. Tambahkan 1 baris baru di payload masuk -> hanya +1 yang masuk, 3 lainnya di-skip
            $decoded['logs'][] = [
                'provider' => 'openai',
                'model' => 'gpt-4o-mini',
                'request_type' => LlmUsageLog::TYPE_CHAT,
                'status' => LlmUsageLog::STATUS_SUCCESS,
                'http_status' => 200,
                'prompt_tokens' => 800,
                'completion_tokens' => 200,
                'total_tokens' => 1000,
                'estimated_cost_usd' => 0.00024,
                'latency_ms' => 910,
                'error_message' => null,
                'created_at' => now()->subMinutes(15)->format('Y-m-d H:i:s'),
                'updated_at' => now()->subMinutes(15)->format('Y-m-d H:i:s'),
            ];
            file_put_contents($tmpPath, json_encode($decoded));

            \Illuminate\Support\Facades\Artisan::call('llm:usage-sync', ['--import' => $tmpPath]);
            $res2 = json_decode(\Illuminate\Support\Facades\Artisan::output(), true);
            $this->assertEquals(1, $res2['inserted']);
            $this->assertEquals(3, $res2['skipped_duplicates']);
            $this->assertEquals(4, $res2['total_rows']);
            $this->assertEquals(4, LlmUsageLog::count());
        } finally {
            @unlink($tmpPath);
        }
    }
}
