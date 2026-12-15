<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'id' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $isEn ? 'Executive LLM API Key Usage Report' : 'Laporan Eksekutif Pemakaian API Key LLM' }}</title>
    <style>
        @page {
            margin: 16mm 14mm 18mm 14mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 9.2px;
            line-height: 1.5;
            margin: 0;
        }
        .header-banner {
            background-color: #0f294d;
            color: #ffffff;
            padding: 15px 17px;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo {
            max-width: 110px;
            max-height: 42px;
            background: #ffffff;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .eyebrow {
            font-size: 7.8px;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: #93c5fd;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .doc-title {
            font-size: 14.5px;
            font-weight: bold;
            margin: 0 0 3px 0;
            color: #ffffff;
        }
        .doc-subtitle {
            font-size: 8.6px;
            color: #e2e8f0;
            margin: 0;
        }
        .meta-strip {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            border: 1px solid #cbd5e1;
        }
        .meta-strip td {
            padding: 5.5px 7px;
            border: 1px solid #cbd5e1;
            font-size: 8.3px;
            vertical-align: top;
        }
        .meta-lbl {
            background-color: #f8fafc;
            color: #475569;
            font-weight: bold;
            width: 18%;
        }
        .meta-val {
            color: #0f172a;
            width: 32%;
        }
        .section {
            margin-bottom: 13px;
        }
        .section-title {
            font-size: 10.4px;
            font-weight: bold;
            color: #0f294d;
            background-color: #eff6ff;
            border-left: 4px solid #1d4ed8;
            padding: 5.5px 9px;
            margin-bottom: 7px;
        }
        .sub-title {
            font-size: 9px;
            font-weight: bold;
            color: #1e3a8a;
            margin: 8px 0 4px 0;
        }
        .narrative-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 9px 11px;
            text-align: justify;
            color: #1e293b;
        }
        .narrative-box p {
            margin: 0 0 6px 0;
        }
        .narrative-box p:last-child {
            margin-bottom: 0;
        }
        .highlight-box {
            background-color: #eff6ff;
            border: 1px solid #93c5fd;
            border-left: 4px solid #1d4ed8;
            border-radius: 4px;
            padding: 8px 11px;
            text-align: justify;
            color: #1e3a8a;
            margin-top: 7px;
            font-size: 8.7px;
        }
        .assurance-box {
            background-color: #ecfdf5;
            border: 1px solid #86efac;
            border-left: 4px solid #16a34a;
            border-radius: 4px;
            padding: 8px 11px;
            color: #166534;
            font-size: 8.7px;
        }
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 5px 0;
            margin: 0 -5px 11px -5px;
        }
        .kpi-card {
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            border-radius: 5px;
            padding: 8px 9px;
            vertical-align: top;
            width: 25%;
        }
        .kpi-card-accent {
            border: 1px solid #a7f3d0;
            background-color: #ecfdf5;
        }
        .kpi-label {
            font-size: 7.5px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .kpi-value {
            font-size: 12.8px;
            font-weight: bold;
            color: #0f294d;
            margin-bottom: 2px;
        }
        .kpi-value-green {
            color: #065f46;
        }
        .kpi-value-blue {
            color: #1d4ed8;
        }
        .kpi-sub {
            font-size: 7.7px;
            color: #475569;
        }
        .badge {
            display: inline-block;
            padding: 2px 6.5px;
            border-radius: 10px;
            font-size: 7.6px;
            font-weight: bold;
        }
        .badge-green {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .badge-amber {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }
        .badge-red {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .badge-blue {
            background-color: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }
        .badge-slate {
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .progress-track {
            width: 100%;
            height: 8px;
            background-color: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 5px;
            margin-bottom: 4px;
        }
        .progress-fill {
            height: 8px;
            background-color: #1d4ed8;
        }
        .progress-fill-alert {
            background-color: #dc2626;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        .data-table th {
            background-color: #0f294d;
            color: #ffffff;
            font-size: 7.9px;
            font-weight: bold;
            padding: 5.5px 6px;
            border: 1px solid #0f294d;
            text-align: left;
        }
        .data-table td {
            font-size: 8px;
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .data-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .mono {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 7.5px;
        }
        .code-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 4px -6px 6px -6px;
        }
        .code-col {
            width: 50%;
            vertical-align: top;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            background-color: #f8fafc;
            padding: 7px 8px;
        }
        .code-header {
            font-size: 8px;
            font-weight: bold;
            color: #0f294d;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 4px;
            margin-bottom: 5px;
        }
        .code-block {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 7.1px;
            line-height: 1.42;
            color: #1e293b;
            white-space: pre-wrap;
            word-wrap: break-word;
            margin: 0;
        }
        .formula-box {
            background-color: #fffbeb;
            border: 1px solid #fcd34d;
            border-left: 4px solid #d97706;
            border-radius: 4px;
            padding: 8px 10px;
            font-size: 8.2px;
            color: #78350f;
            margin-top: 6px;
        }
        .mini-bar-track {
            width: 82px;
            height: 7px;
            background-color: #e2e8f0;
            display: inline-block;
            vertical-align: middle;
        }
        .mini-bar-fill {
            height: 7px;
            background-color: #2563eb;
        }
        .rec-list {
            margin: 3px 0 0 0;
            padding-left: 15px;
        }
        .rec-list li {
            margin-bottom: 4.5px;
            text-align: justify;
        }
        .avoid-break {
            page-break-inside: avoid;
        }
        .page-break {
            page-break-before: always;
        }
        .footer-note {
            margin-top: 12px;
            padding-top: 7px;
            border-top: 1px solid #cbd5e1;
            font-size: 7.6px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    @php
        $budgetBadgeClass = match ($narrative['budget_status_code']) {
            'alert' => 'badge-red',
            'monitor' => 'badge-amber',
            default => 'badge-green',
        };
        $reliabilityBadgeClass = match ($narrative['reliability_code']) {
            'excellent' => 'badge-green',
            'good' => 'badge-blue',
            'idle' => 'badge-slate',
            default => 'badge-red',
        };
        $latencyBadgeClass = match ($narrative['latency_code']) {
            'fast' => 'badge-green',
            'moderate' => 'badge-blue',
            'idle' => 'badge-slate',
            default => 'badge-amber',
        };
        $periodLabel = ($firstLogAt && $lastLogAt)
            ? $firstLogAt->format('d M Y H:i') . ' — ' . $lastLogAt->format('d M Y H:i') . ' WIB'
            : ($isEn ? 'No API logs recorded yet' : 'Belum ada log API tercatat');

        $chatStats = $deep['type_stats']['chat'];
        $embStats = $deep['type_stats']['embedding'];
        $overallLat = $deep['overall_latency'];
        $platCtx = $deep['platform_context'];
        $worked = $deep['worked_cost'];

        $sampleCategoryLabels = $isEn
            ? [
                'chat_peak' => 'Peak Chat (Synthesis / Long Context)',
                'chat_typical' => 'Typical Chat (Median Turn)',
                'chat_fastest' => 'Fastest Chat Response',
                'embedding_peak' => 'Peak Embedding (RAG Indexing)',
                'embedding_typical' => 'Typical Embedding (Semantic Query)',
                'latest_call' => 'Most Recent API Transaction',
                'recent_call' => 'Recent API Transaction',
            ]
            : [
                'chat_peak' => 'Chat Puncak (Sintesis / Konteks Panjang)',
                'chat_typical' => 'Chat Tipikal (Putaran Median)',
                'chat_fastest' => 'Chat Respons Tercepat',
                'embedding_peak' => 'Embedding Puncak (Indeksasi RAG)',
                'embedding_typical' => 'Embedding Tipikal (Query Semantik)',
                'latest_call' => 'Transaksi API Terbaru',
                'recent_call' => 'Transaksi API Terkini',
            ];
    @endphp

    {{-- Header Banner --}}
    <div class="header-banner">
        <table class="header-table">
            <tr>
                <td style="width: 78%;">
                    <div class="eyebrow">
                        {{ $isEn ? 'CORA Platform • AI Infrastructure, Telemetry & Cost Governance' : 'Platform CORA • Tata Kelola Infrastruktur AI, Telemetri & Biaya' }}
                    </div>
                    <div class="doc-title">
                        {{ $isEn ? 'Executive Report: LLM API Key Usage, Performance & Cost Audit' : 'Laporan Eksekutif: Pemakaian API Key, Performa & Audit Biaya LLM' }}
                    </div>
                    <div class="doc-subtitle">
                        {{ $isEn
                            ? 'Comprehensive descriptive analysis covering unit economics, Chat vs. Embedding latency percentiles, 14-day demand trends, and real Request In/Out audit samples.'
                            : 'Analisis deskriptif komprehensif mencakup ekonomi unit, persentil latensi Chat vs Embedding, tren aktivitas 14 hari, serta contoh sampel transaksi Request In/Out aktual.' }}
                    </div>
                </td>
                <td style="width: 22%; text-align: right;">
                    @if (!empty($logoDataUri))
                        <img src="{{ $logoDataUri }}" alt="CORA" class="logo">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    {{-- Document Metadata --}}
    <table class="meta-strip">
        <tr>
            <td class="meta-lbl">{{ $isEn ? 'Generated At' : 'Dicetak Pada' }}</td>
            <td class="meta-val">{{ $exportedAt->format('d M Y, H:i') }} WIB</td>
            <td class="meta-lbl">{{ $isEn ? 'Active Provider' : 'Provider Aktif' }}</td>
            <td class="meta-val"><strong>{{ strtoupper($activeProvider) }}</strong> ({{ $activeKeyConfigured ? ($isEn ? 'Configured' : 'Terkonfigurasi') : ($isEn ? 'Missing Key' : 'Key Kosong') }})</td>
        </tr>
        <tr>
            <td class="meta-lbl">{{ $isEn ? 'Prepared By' : 'Disiapkan Oleh' }}</td>
            <td class="meta-val">{{ $generatedBy }}</td>
            <td class="meta-lbl">{{ $isEn ? 'Active Models' : 'Model Aktif' }}</td>
            <td class="meta-val mono">{{ $activeModel }} / {{ $activeEmbeddingModel }}</td>
        </tr>
        <tr>
            <td class="meta-lbl">{{ $isEn ? 'Observation Period' : 'Periode Data' }}</td>
            <td class="meta-val">{{ $periodLabel }}</td>
            <td class="meta-lbl">{{ $isEn ? 'Masked API Key' : 'API Key (Tersamar)' }}</td>
            <td class="meta-val mono">{{ $activeKeyMasked }}</td>
        </tr>
        <tr>
            <td class="meta-lbl">{{ $isEn ? 'CORA Workload Scope' : 'Cakupan Beban CORA' }}</td>
            <td class="meta-val">{{ number_format($platCtx['projects']) }} {{ $isEn ? 'Projects' : 'Proyek' }} • {{ number_format($platCtx['sessions']) }} {{ $isEn ? 'Sessions' : 'Sesi' }} • {{ number_format($platCtx['messages']) }} {{ $isEn ? 'Messages' : 'Pesan' }}</td>
            <td class="meta-lbl">{{ $isEn ? 'Narrative Engine' : 'Mesin Analisis' }}</td>
            <td class="meta-val">
                @if (($narrativeSource ?? 'deterministic') === 'llm')
                    <strong>{{ $isEn ? 'AI LLM Synthesis' : 'Sintesis AI LLM' }}</strong> ({{ $activeModel }})
                    @if (!empty($reportGenLog))
                        <br><span class="mono">{{ $isEn ? 'Logged as #' . $reportGenLog->id . ' (' . number_format($reportGenLog->prompt_tokens) . ' In / ' . number_format($reportGenLog->completion_tokens) . ' Out, $' . number_format((float) $reportGenLog->estimated_cost_usd, 6) . ') — included in totals' : 'Tercatat Log #' . $reportGenLog->id . ' (' . number_format($reportGenLog->prompt_tokens) . ' In / ' . number_format($reportGenLog->completion_tokens) . ' Out, $' . number_format((float) $reportGenLog->estimated_cost_usd, 6) . ') — ikut terhitung' }}</span>
                    @endif
                @else
                    {{ $isEn ? 'Deterministic Analytics Engine (Fallback)' : 'Mesin Analitik Deterministik (Fallback)' }}
                @endif
            </td>
        </tr>
    </table>

    {{-- 4 Executive KPI Cards --}}
    <table class="kpi-table">
        <tr>
            <td class="kpi-card">
                <div class="kpi-label">{{ $isEn ? 'Total API Requests' : 'Total Request API' }}</div>
                <div class="kpi-value">{{ number_format($totalRequests) }}</div>
                <div class="kpi-sub">
                    {{ number_format($successRequests) }} {{ $isEn ? 'ok' : 'sukses' }} • {{ number_format($errorRequests) }} {{ $isEn ? 'err' : 'gagal' }} ({{ $successRate }}%)
                </div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">{{ $isEn ? 'Total Tokens Used' : 'Total Token Terpakai' }}</div>
                <div class="kpi-value kpi-value-blue">{{ number_format($totalTokens) }}</div>
                <div class="kpi-sub">
                    In: {{ number_format($promptTokens) }} ({{ $narrative['prompt_share_pct'] }}%) • Out: {{ number_format($completionTokens) }}
                </div>
            </td>
            <td class="kpi-card">
                <div class="kpi-label">{{ $isEn ? 'Estimated Spend' : 'Estimasi Terpakai' }}</div>
                <div class="kpi-value">US${{ number_format($totalCostUsd, 4) }}</div>
                <div class="kpi-sub">
                    {{ number_format($budgetUsedPct, 2) }}% {{ $isEn ? 'of' : 'dari' }} US${{ number_format($budgetUsd, 2) }}
                </div>
            </td>
            <td class="kpi-card kpi-card-accent">
                <div class="kpi-label" style="color:#065f46;">{{ $isEn ? 'Remaining Credit' : 'Estimasi Sisa Kuota' }}</div>
                <div class="kpi-value kpi-value-green">US${{ number_format($remainingUsd, 4) }}</div>
                <div class="kpi-sub" style="color:#065f46;">
                    P50: {{ number_format($overallLat['p50']) }} ms • P95: {{ number_format($overallLat['p95']) }} ms
                </div>
            </td>
        </tr>
    </table>

    {{-- Section 1: Executive Summary --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '1. Executive Summary & Operational Posture' : '1. Ringkasan Eksekutif & Postur Operasional' }}
        </div>
        <div class="narrative-box">
            <p>{{ $narrative['executive_summary'] }}</p>
            <div style="margin-top: 6px;">
                <span class="badge {{ $budgetBadgeClass }}">{{ $isEn ? 'Budget:' : 'Anggaran:' }} {{ $narrative['budget_status_label'] }}</span>
                &nbsp;
                <span class="badge {{ $reliabilityBadgeClass }}">{{ $isEn ? 'Reliability:' : 'Keandalan:' }} {{ $narrative['reliability_label'] }}</span>
                &nbsp;
                <span class="badge {{ $latencyBadgeClass }}">{{ $isEn ? 'Latency:' : 'Latensi:' }} {{ $narrative['latency_label'] }}</span>
            </div>
        </div>
        <div class="highlight-box">
            {{ $narrative['executive_takeaway'] }}
        </div>
    </div>

    {{-- Section 2: Budget, Unit Economics & Remaining Capacity --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '2. Credit Allowance, Unit Economics & Remaining Evaluation Capacity' : '2. Analisis Kuota Kredit, Ekonomi Unit & Kapasitas Evaluasi Tersisa' }}
        </div>
        <div class="narrative-box" style="margin-bottom: 6px;">
            <p>{{ $narrative['budget_analysis'] }}</p>
            <div class="progress-track">
                <div class="progress-fill {{ $budgetUsedPct >= $alertPct ? 'progress-fill-alert' : '' }}"
                    style="width: {{ max(1, min(100, (int) round($budgetUsedPct))) }}%;"></div>
            </div>
            <div style="font-size: 7.9px; color: #475569;">
                {{ $isEn ? 'Utilization:' : 'Utilisasi:' }} <strong>{{ number_format($budgetUsedPct, 2) }}%</strong>
                | {{ $isEn ? 'Alert Threshold:' : 'Ambang Peringatan:' }} <strong>{{ $alertPct }}%</strong>
                | {{ $isEn ? 'This Month:' : 'Bulan Ini:' }} <strong>US${{ number_format($monthCostUsd, 4) }}</strong> ({{ number_format($monthRequests) }} req)
                @if ($expiryDate)
                    | {{ $isEn ? 'Credit Expiry:' : 'Kedaluwarsa Kredit:' }} <strong>{{ $expiryDate->format('d M Y') }}</strong>
                @endif
            </div>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 34%;">{{ $isEn ? 'Financial & Unit-Economics Metric' : 'Indikator Finansial & Ekonomi Unit' }}</th>
                    <th style="width: 22%;" class="text-right">{{ $isEn ? 'Observed Value' : 'Nilai Terukur' }}</th>
                    <th style="width: 44%;">{{ $isEn ? 'Executive Interpretation' : 'Interpretasi Eksekutif' }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $isEn ? 'Allocated Credit Ceiling' : 'Total Plafon Kuota Kredit' }}</td>
                    <td class="text-right mono">US${{ number_format($budgetUsd, 2) }}</td>
                    <td>{{ $isEn ? 'Configured budget limit in CORA Allowance Tracker' : 'Batas anggaran yang ditetapkan pada Allowance Tracker CORA' }}</td>
                </tr>
                <tr>
                    <td>{{ $isEn ? 'Cumulative Spend / Remaining Balance' : 'Biaya Kumulatif / Sisa Saldo' }}</td>
                    <td class="text-right mono">US${{ number_format($totalCostUsd, 4) }} / US${{ number_format($remainingUsd, 2) }}</td>
                    <td>{{ number_format($budgetUsedPct, 2) }}% {{ $isEn ? 'consumed across synced dev & production logs' : 'terpakai dari gabungan log pengembangan & produksi' }}</td>
                </tr>
                <tr>
                    <td>{{ $isEn ? 'Average Cost per 1,000 API Requests' : 'Rata-Rata Biaya per 1.000 Request' }}</td>
                    <td class="text-right mono">US${{ number_format($narrative['cost_per_1k_req'], 4) }}</td>
                    <td>{{ $isEn ? 'Average' : 'Rata-rata' }} {{ number_format($narrative['avg_tokens_per_req']) }} {{ $isEn ? 'tokens per request (Chat + Embedding combined)' : 'token per request (gabungan Chat + Embedding)' }}</td>
                </tr>
                <tr>
                    <td>{{ $isEn ? 'Est. Cost per Full Interview (~36 calls)' : 'Est. Biaya per 1 Sesi Wawancara Penuh' }}</td>
                    <td class="text-right mono">US${{ number_format($platCtx['est_cost_per_interview'], 4) }}</td>
                    <td>{{ $isEn ? 'Modeled on 18 adaptive chat turns + 18 RAG embedding lookups' : 'Estimasi 18 putaran chat adaptif + 18 lookup RAG embedding' }}</td>
                </tr>
                <tr>
                    <td>{{ $isEn ? 'Projected Remaining Capacity' : 'Proyeksi Kapasitas Sisa Kuota' }}</td>
                    <td class="text-right mono">~{{ number_format($platCtx['projected_remaining_interviews']) }} {{ $isEn ? 'sessions' : 'sesi' }}</td>
                    <td>{{ $isEn ? 'Equivalent to approx.' : 'Setara sekitar' }} {{ number_format($platCtx['projected_remaining_requests']) }} {{ $isEn ? 'additional API calls at current rate' : 'request API tambahan pada tarif saat ini' }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Section 3: Performance, Latency Percentiles & Chat vs Embedding Workload Mix --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '3. Performance, Latency Distribution (Min / P50 / P95 / Max) & Workload Mix' : '3. Performa, Distribusi Latensi (Min / P50 / P95 / Max) & Komposisi Beban Kerja' }}
        </div>
        <div class="narrative-box" style="margin-bottom: 6px;">
            <p>{{ $narrative['performance_analysis'] }}</p>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ $isEn ? 'Workload Type' : 'Jenis Beban Kerja' }}</th>
                    <th class="text-right">{{ $isEn ? 'Requests (%)' : 'Request (%)' }}</th>
                    <th class="text-right">{{ $isEn ? 'Avg In / Out Tok' : 'Rata2 In / Out' }}</th>
                    <th class="text-right">{{ $isEn ? 'Max Tok' : 'Maks Tok' }}</th>
                    <th class="text-right">Min / P50 / P95 / Max (ms)</th>
                    <th class="text-right">{{ $isEn ? 'Cost (% Share)' : 'Biaya (Porsi %)' }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>CHAT COMPLETION</strong><br><span class="mono">{{ $isEn ? 'Interview Q&A, Guardrails, Summaries' : 'Wawancara, Guardrail, Ringkasan' }}</span></td>
                    <td class="text-right">{{ number_format($chatStats['requests']) }} ({{ $chatStats['req_share_pct'] }}%)</td>
                    <td class="text-right mono">{{ number_format($chatStats['avg_prompt_tokens']) }} / {{ number_format($chatStats['avg_completion_tokens']) }}</td>
                    <td class="text-right mono">{{ number_format($chatStats['max_total_tokens']) }}</td>
                    <td class="text-right mono">{{ number_format($chatStats['min_latency_ms']) }} / {{ number_format($chatStats['p50_latency_ms']) }} / {{ number_format($chatStats['p95_latency_ms']) }} / {{ number_format($chatStats['max_latency_ms']) }}</td>
                    <td class="text-right mono">US${{ number_format($chatStats['cost_usd'], 4) }} ({{ $chatStats['cost_share_pct'] }}%)</td>
                </tr>
                <tr>
                    <td><strong>EMBEDDING (RAG)</strong><br><span class="mono">{{ $isEn ? 'Semantic Retrieval & Persona Memory' : 'Retrieval Semantik & Memori Persona' }}</span></td>
                    <td class="text-right">{{ number_format($embStats['requests']) }} ({{ $embStats['req_share_pct'] }}%)</td>
                    <td class="text-right mono">{{ number_format($embStats['avg_prompt_tokens']) }} / 0</td>
                    <td class="text-right mono">{{ number_format($embStats['max_total_tokens']) }}</td>
                    <td class="text-right mono">{{ number_format($embStats['min_latency_ms']) }} / {{ number_format($embStats['p50_latency_ms']) }} / {{ number_format($embStats['p95_latency_ms']) }} / {{ number_format($embStats['max_latency_ms']) }}</td>
                    <td class="text-right mono">US${{ number_format($embStats['cost_usd'], 4) }} ({{ $embStats['cost_share_pct'] }}%)</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Section 4: Model Breakdown & Reference Pricing --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '4. Model Usage Breakdown & Reference Token Pricing Schedule' : '4. Rincian Pemakaian per Model & Daftar Tarif Referensi Token' }}
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ $isEn ? 'Provider & Model' : 'Provider & Model' }}</th>
                    <th class="text-center">{{ $isEn ? 'Type' : 'Jenis' }}</th>
                    <th class="text-right">{{ $isEn ? 'Requests' : 'Request' }}</th>
                    <th class="text-right">{{ $isEn ? 'Input / Output Tokens' : 'Token Input / Output' }}</th>
                    <th class="text-right">{{ $isEn ? 'Ref Rate / 1M (In/Out)' : 'Tarif / 1 Juta (In/Out)' }}</th>
                    <th class="text-right">{{ $isEn ? 'Est. Cost (USD)' : 'Est. Biaya (USD)' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($deep['pricing_table'] as $idx => $pRow)
                    @php $mRow = $modelBreakdown[$idx] ?? null; @endphp
                    <tr>
                        <td>
                            <strong>{{ $pRow['provider'] }}</strong><br>
                            <span class="mono">{{ $pRow['model'] }}</span>
                        </td>
                        <td class="text-center">{{ $pRow['request_type'] }}</td>
                        <td class="text-right">{{ $mRow ? number_format((int) $mRow->requests_count) : '-' }}</td>
                        <td class="text-right mono">{{ number_format($pRow['prompt_tokens']) }} / {{ number_format($pRow['completion_tokens']) }}</td>
                        <td class="text-right mono">${{ number_format($pRow['input_rate_per_1m'], 2) }} / ${{ number_format($pRow['output_rate_per_1m'], 2) }}</td>
                        <td class="text-right mono"><strong>US${{ number_format($pRow['total_cost_usd'], 4) }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="color: #64748b;">
                            {{ $isEn ? 'No model usage data recorded yet.' : 'Belum ada data pemakaian model yang tercatat.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Page Break for Detailed Samples & Trends --}}
    <div class="page-break"></div>

    {{-- Section 5: Real Request In/Out Samples & Sanitized API Payload Anatomy --}}
    <div class="section">
        <div class="section-title">
            {{ $isEn ? '5. Representative Request In/Out Samples, Payload Anatomy & Cost Formula Walkthrough' : '5. Contoh Sampel Request In/Out Aktual, Anatomi Payload API & Simulasi Perhitungan Biaya' }}
        </div>
        <div class="narrative-box" style="margin-bottom: 7px;">
            <p>{{ $narrative['sample_explanation'] }}</p>
        </div>

        <div class="sub-title">
            {{ $isEn ? '5A. Actual Representative Request In/Out Records (From llm_usage_logs)' : '5A. Sampel Transaksi Request In/Out Aktual (Dari Tabel llm_usage_logs)' }}
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 24%;">{{ $isEn ? 'Sample Profile' : 'Kategori Sampel' }}</th>
                    <th style="width: 16%;">{{ $isEn ? 'Time (WIB) / ID' : 'Waktu (WIB) / ID' }}</th>
                    <th style="width: 19%;">{{ $isEn ? 'Model & Type' : 'Model & Jenis' }}</th>
                    <th style="width: 7%;" class="text-center">HTTP</th>
                    <th style="width: 15%;" class="text-right">{{ $isEn ? 'In / Out / Total' : 'In / Out / Total' }}</th>
                    <th style="width: 9%;" class="text-right">{{ $isEn ? 'Latency' : 'Latensi' }}</th>
                    <th style="width: 10%;" class="text-right">{{ $isEn ? 'Est. Cost' : 'Est. Biaya' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($deep['sample_requests'] as $s)
                    <tr>
                        <td><strong>{{ $sampleCategoryLabels[$s['category_key']] ?? $s['category_key'] }}</strong></td>
                        <td class="mono">{{ $s['timestamp'] }}<br>#{{ $s['id'] }}</td>
                        <td class="mono">{{ $s['model'] }}<br>{{ $s['request_type'] }}</td>
                        <td class="text-center mono">{{ $s['http_status'] }}</td>
                        <td class="text-right mono">{{ number_format($s['prompt_tokens']) }} / {{ number_format($s['completion_tokens']) }} / <strong>{{ number_format($s['total_tokens']) }}</strong></td>
                        <td class="text-right mono">{{ number_format($s['latency_ms']) }} ms</td>
                        <td class="text-right mono">${{ number_format($s['estimated_cost_usd'], 6) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="color: #64748b;">
                            {{ $isEn ? 'No sample transactions recorded yet.' : 'Belum ada sampel transaksi yang tercatat.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($worked)
            <div class="formula-box avoid-break">
                <strong>{{ $isEn ? 'Worked Cost Calculation Example (Actual Peak Chat Log #' . $worked['id'] . ' — ' . $worked['timestamp'] . '):' : 'Simulasi Perhitungan Biaya Nyata (Log Chat Puncak #' . $worked['id'] . ' — ' . $worked['timestamp'] . '):' }}</strong><br>
                @if ($isEn)
                    Model <span class="mono">{{ $worked['model'] }}</span> (Rates: US${{ number_format($worked['input_rate'], 2) }}/1M Input, US${{ number_format($worked['output_rate'], 2) }}/1M Output) processed <strong>{{ number_format($worked['prompt_tokens']) }} Input tokens</strong> and <strong>{{ number_format($worked['completion_tokens']) }} Output tokens</strong> ({{ number_format($worked['total_tokens']) }} total, latency {{ number_format($worked['latency_ms']) }} ms):<br>
                    • Input Cost = ({{ number_format($worked['prompt_tokens']) }} / 1,000,000) × US${{ number_format($worked['input_rate'], 2) }} = <strong>US${{ number_format($worked['input_cost'], 6) }}</strong><br>
                    • Output Cost = ({{ number_format($worked['completion_tokens']) }} / 1,000,000) × US${{ number_format($worked['output_rate'], 2) }} = <strong>US${{ number_format($worked['output_cost'], 6) }}</strong><br>
                    • Total Estimated Cost = US${{ number_format($worked['input_cost'], 6) }} + US${{ number_format($worked['output_cost'], 6) }} = <strong>US${{ number_format($worked['total_cost'], 6) }}</strong>
                @else
                    Model <span class="mono">{{ $worked['model'] }}</span> (Tarif: US${{ number_format($worked['input_rate'], 2) }}/1 Juta Input, US${{ number_format($worked['output_rate'], 2) }}/1 Juta Output) memproses <strong>{{ number_format($worked['prompt_tokens']) }} token Input</strong> dan <strong>{{ number_format($worked['completion_tokens']) }} token Output</strong> (total {{ number_format($worked['total_tokens']) }} token, latensi {{ number_format($worked['latency_ms']) }} ms):<br>
                    • Biaya Input = ({{ number_format($worked['prompt_tokens']) }} / 1.000.000) × US${{ number_format($worked['input_rate'], 2) }} = <strong>US${{ number_format($worked['input_cost'], 6) }}</strong><br>
                    • Biaya Output = ({{ number_format($worked['completion_tokens']) }} / 1.000.000) × US${{ number_format($worked['output_rate'], 2) }} = <strong>US${{ number_format($worked['output_cost'], 6) }}</strong><br>
                    • Total Estimasi Biaya = US${{ number_format($worked['input_cost'], 6) }} + US${{ number_format($worked['output_cost'], 6) }} = <strong>US${{ number_format($worked['total_cost'], 6) }}</strong>
                @endif
            </div>
        @endif

        <div class="sub-title" style="margin-top: 9px;">
            {{ $isEn ? '5B. Sanitized Example of CORA API Request (IN) & Response (OUT) Structure' : '5B. Contoh Anatomi Request Input (IN) & Response Output (OUT) API CORA (Tersanitasi)' }}
        </div>
        <table class="code-grid avoid-break">
            <tr>
                <td class="code-col">
                    <div class="code-header">
                        {{ $isEn ? 'REQUEST IN — Chat Completion (POST /v1/chat/completions)' : 'REQUEST IN — Chat Completion (POST /v1/chat/completions)' }}
                    </div>
                    <pre class="code-block">Header: Authorization: Bearer {{ $activeKeyMasked }}
{
  "model": "{{ $activeModel }}",
  "temperature": 0.4,
  "messages": [
    {
      "role": "system",
      "content": "[CORA Elicitor + AI-Consent Guardrails + Time Pacing + Anonymized Persona Context]"
    },
    {
      "role": "user",
      "content": "{{ $isEn ? 'Bookings are still tracked via WhatsApp and paper notebooks, causing frequent double bookings.' : 'Pemesanan masih dicatat lewat WhatsApp dan buku catatan sehingga sering terjadi jadwal ganda.' }}"
    }
  ]
}</pre>
                </td>
                <td class="code-col">
                    <div class="code-header">
                        {{ $isEn ? 'RESPONSE OUT — HTTP 200 OK (Token Accounting Logged)' : 'RESPONSE OUT — HTTP 200 OK (Token Tercatat Otomatis)' }}
                    </div>
                    <pre class="code-block">{
  "model": "{{ $activeModel }}",
  "choices": [
    {
      "message": {
        "role": "assistant",
        "content": "{{ $isEn ? 'To prevent double bookings, what status indicators and confirmation steps would help your team most?' : 'Untuk mencegah jadwal ganda, status janji temu dan alur konfirmasi seperti apa yang paling membantu tim Anda?' }}"
      }
    }
  ],
  "usage": {
    "prompt_tokens": {{ $chatStats['avg_prompt_tokens'] > 0 ? $chatStats['avg_prompt_tokens'] : 1450 }},
    "completion_tokens": {{ $chatStats['avg_completion_tokens'] > 0 ? $chatStats['avg_completion_tokens'] : 135 }},
    "total_tokens": {{ $chatStats['avg_total_tokens'] > 0 ? $chatStats['avg_total_tokens'] : 1585 }}
  }
}</pre>
                </td>
            </tr>
        </table>
        <table class="code-grid avoid-break">
            <tr>
                <td class="code-col">
                    <div class="code-header">
                        {{ $isEn ? 'REQUEST IN — RAG Embedding (POST /v1/embeddings)' : 'REQUEST IN — RAG Embedding (POST /v1/embeddings)' }}
                    </div>
                    <pre class="code-block">{
  "model": "{{ $activeEmbeddingModel }}",
  "input": "{{ $isEn ? 'Clinic appointment scheduling workflow and queue notification needs' : 'Alur penjadwalan janji temu klinik dan kebutuhan notifikasi antrian' }}"
}</pre>
                </td>
                <td class="code-col">
                    <div class="code-header">
                        {{ $isEn ? 'RESPONSE OUT — HTTP 200 OK (1536-dim Vector + Usage)' : 'RESPONSE OUT — HTTP 200 OK (Vektor 1536-dim + Usage)' }}
                    </div>
                    <pre class="code-block">{
  "model": "{{ $activeEmbeddingModel }}",
  "data": [{ "embedding": [0.0142, -0.0281, "... (1536 dims)"] }],
  "usage": {
    "prompt_tokens": {{ $embStats['avg_prompt_tokens'] > 0 ? $embStats['avg_prompt_tokens'] : 105 }},
    "total_tokens": {{ $embStats['avg_total_tokens'] > 0 ? $embStats['avg_total_tokens'] : 105 }}
  }
}</pre>
                </td>
            </tr>
        </table>
    </div>

    {{-- Section 6: 14-Day Daily Activity Trend --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '6. Daily Activity Trend (Last 14 Days)' : '6. Tren Aktivitas Harian (14 Hari Terakhir)' }}
        </div>
        <div class="narrative-box" style="margin-bottom: 6px;">
            <p>{{ $narrative['trend_analysis'] }}</p>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ $isEn ? 'Date' : 'Tanggal' }}</th>
                    <th class="text-right">{{ $isEn ? 'Requests' : 'Jumlah Request' }}</th>
                    <th>{{ $isEn ? 'Relative Volume' : 'Volume Relatif' }}</th>
                    <th class="text-right">{{ $isEn ? 'Total Tokens' : 'Total Token' }}</th>
                    <th class="text-right">{{ $isEn ? 'Est. Cost (USD)' : 'Est. Biaya (USD)' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dailyChart as $day)
                    @php
                        $pct = $day['requests'] > 0 ? max(4, (int) round(($day['requests'] / max(1, $maxDailyRequests)) * 100)) : 0;
                    @endphp
                    <tr>
                        <td>{{ $day['label'] }} ({{ $day['date'] }})</td>
                        <td class="text-right"><strong>{{ number_format((int) $day['requests']) }}</strong></td>
                        <td>
                            <div class="mini-bar-track">
                                @if ($pct > 0)
                                    <div class="mini-bar-fill" style="width: {{ $pct }}%;"></div>
                                @endif
                            </div>
                        </td>
                        <td class="text-right mono">{{ number_format((int) $day['tokens']) }}</td>
                        <td class="text-right mono">US${{ number_format((float) $day['cost_usd'], 4) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Section 7: Reliability & Error Diagnostics --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '7. API Reliability & Error Diagnostics' : '7. Keandalan Layanan API & Diagnostik Error' }}
        </div>
        @if ($recentErrors->isNotEmpty())
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 18%;">{{ $isEn ? 'Timestamp (WIB)' : 'Waktu (WIB)' }}</th>
                        <th style="width: 24%;">{{ $isEn ? 'Provider & Model' : 'Provider & Model' }}</th>
                        <th style="width: 10%;" class="text-center">HTTP</th>
                        <th style="width: 48%;">{{ $isEn ? 'Error Summary' : 'Ringkasan Pesan Error' }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentErrors as $err)
                        <tr>
                            <td>{{ $err->created_at ? $err->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') : '-' }}</td>
                            <td class="mono">{{ strtoupper((string) $err->provider) }} / {{ $err->model }}</td>
                            <td class="text-center">{{ $err->http_status ?? '-' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit((string) ($err->error_message ?: '-'), 180) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="assurance-box">
                <strong>{{ $isEn ? 'Zero-Error Assurance:' : 'Jaminan Bebas Error:' }}</strong>
                {{ $isEn
                    ? 'No failed LLM API requests (HTTP 4xx/5xx or timeout errors) were logged across the entire monitored period (' . number_format($totalRequests) . ' requests, ' . $successRate . '% success rate).'
                    : 'Tidak terdapat permintaan API LLM yang gagal (HTTP 4xx/5xx maupun timeout) sepanjang seluruh periode pemantauan (' . number_format($totalRequests) . ' permintaan, tingkat keberhasilan ' . $successRate . '%).' }}
            </div>
        @endif
    </div>

    {{-- Section 8: Conclusion --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '8. Conclusion' : '8. Kesimpulan' }}
        </div>
        <div class="narrative-box">
            @foreach ($narrative['conclusion_paragraphs'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </div>

    <div class="footer-note">
        {{ $isEn
            ? 'CORA — Conversational Oracle for Requirements Analysis • Comprehensive Executive LLM Usage Report • Generated ' . $exportedAt->format('d M Y H:i') . ' WIB • All API keys are masked; no confidential interview text is persisted in usage logs.'
            : 'CORA — Conversational Oracle for Requirements Analysis • Laporan Eksekutif Mendalam Pemakaian API Key LLM • Dicetak ' . $exportedAt->format('d M Y H:i') . ' WIB • Seluruh API key disamarkan dan tidak memuat isi percakapan pribadi.' }}
    </div>
</body>
</html>
