<!DOCTYPE html>
<html lang="{{ $isEn ? 'en' : 'id' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ $isEn ? 'Executive LLM API Key Usage Report' : 'Laporan Eksekutif Pemakaian API Key LLM' }}</title>
    <style>
        @page {
            margin: 18mm 16mm 18mm 16mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 9.8px;
            line-height: 1.55;
            margin: 0;
        }
        .header-banner {
            background-color: #0f294d;
            color: #ffffff;
            padding: 16px 18px;
            border-radius: 6px;
            margin-bottom: 14px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo {
            max-width: 115px;
            max-height: 44px;
            background: #ffffff;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .eyebrow {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: #93c5fd;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .doc-title {
            font-size: 15.5px;
            font-weight: bold;
            margin: 0 0 3px 0;
            color: #ffffff;
        }
        .doc-subtitle {
            font-size: 9px;
            color: #e2e8f0;
            margin: 0;
        }
        .meta-strip {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            border: 1px solid #cbd5e1;
        }
        .meta-strip td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            font-size: 8.8px;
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
            margin-bottom: 14px;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #0f294d;
            background-color: #eff6ff;
            border-left: 4px solid #1d4ed8;
            padding: 6px 10px;
            margin-bottom: 8px;
        }
        .narrative-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 10px 12px;
            text-align: justify;
            color: #1e293b;
        }
        .narrative-box p {
            margin: 0 0 7px 0;
        }
        .narrative-box p:last-child {
            margin-bottom: 0;
        }
        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px 0;
            margin: 0 -6px 12px -6px;
        }
        .kpi-card {
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            border-radius: 5px;
            padding: 9px 10px;
            vertical-align: top;
            width: 25%;
        }
        .kpi-card-accent {
            border: 1px solid #a7f3d0;
            background-color: #ecfdf5;
        }
        .kpi-label {
            font-size: 8px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            margin-bottom: 3px;
        }
        .kpi-value {
            font-size: 13.5px;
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
            font-size: 8px;
            color: #475569;
        }
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 10px;
            font-size: 8px;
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
            height: 9px;
            background-color: #e2e8f0;
            border-radius: 5px;
            overflow: hidden;
            margin-top: 5px;
            margin-bottom: 4px;
        }
        .progress-fill {
            height: 9px;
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
            font-size: 8.4px;
            font-weight: bold;
            padding: 6px 7px;
            border: 1px solid #0f294d;
            text-align: left;
        }
        .data-table td {
            font-size: 8.5px;
            padding: 5.5px 7px;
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
            font-size: 8px;
        }
        .mini-bar-track {
            width: 90px;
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
            margin: 4px 0 0 0;
            padding-left: 16px;
        }
        .rec-list li {
            margin-bottom: 5px;
            text-align: justify;
        }
        .avoid-break {
            page-break-inside: avoid;
        }
        .footer-note {
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-size: 8px;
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
    @endphp

    {{-- Header Banner --}}
    <div class="header-banner">
        <table class="header-table">
            <tr>
                <td style="width: 78%;">
                    <div class="eyebrow">
                        {{ $isEn ? 'CORA Platform • AI Infrastructure & Cost Governance' : 'Platform CORA • Tata Kelola Infrastruktur AI & Biaya' }}
                    </div>
                    <div class="doc-title">
                        {{ $isEn ? 'Executive Report: LLM API Key Usage & Cost Analysis' : 'Laporan Eksekutif: Pemakaian API Key & Analisis Biaya LLM' }}
                    </div>
                    <div class="doc-subtitle">
                        {{ $isEn
                            ? 'Descriptive executive summary of API reliability, token consumption, credit allowance, and operational governance.'
                            : 'Ringkasan eksekutif deskriptif atas keandalan API, konsumsi token, status kuota kredit, dan tata kelola operasional.' }}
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
                    In: {{ number_format($promptTokens) }} • Out: {{ number_format($completionTokens) }}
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
                    {{ $isEn ? 'Avg Latency:' : 'Rata-rata Latensi:' }} {{ number_format($avgLatencyMs) }} ms
                </div>
            </td>
        </tr>
    </table>

    {{-- Section 1: Executive Summary --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '1. Executive Summary' : '1. Ringkasan Eksekutif' }}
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
    </div>

    {{-- Section 2: Budget & Allowance Analysis --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '2. Credit Allowance, Cost Efficiency & Runway Analysis' : '2. Analisis Kuota Kredit, Efisiensi Biaya & Proyeksi Ketahanan' }}
        </div>
        <div class="narrative-box" style="margin-bottom: 7px;">
            <p>{{ $narrative['budget_analysis'] }}</p>
            <div class="progress-track">
                <div class="progress-fill {{ $budgetUsedPct >= $alertPct ? 'progress-fill-alert' : '' }}"
                    style="width: {{ max(1, min(100, (int) round($budgetUsedPct))) }}%;"></div>
            </div>
            <div style="font-size: 8.2px; color: #475569;">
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
                    <th>{{ $isEn ? 'Cost & Efficiency Indicator' : 'Indikator Biaya & Efisiensi' }}</th>
                    <th class="text-right">{{ $isEn ? 'Observed Value' : 'Nilai Terukur' }}</th>
                    <th>{{ $isEn ? 'Interpretation' : 'Keterangan' }}</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $isEn ? 'Total Allocated Credit Limit' : 'Total Batas Kuota Kredit' }}</td>
                    <td class="text-right mono">US${{ number_format($budgetUsd, 2) }}</td>
                    <td>{{ $isEn ? 'Configured budget ceiling in CORA Allowance Tracker' : 'Batas anggaran yang dikonfigurasi pada Allowance Tracker CORA' }}</td>
                </tr>
                <tr>
                    <td>{{ $isEn ? 'Cumulative Estimated Spend' : 'Estimasi Biaya Kumulatif' }}</td>
                    <td class="text-right mono">US${{ number_format($totalCostUsd, 4) }}</td>
                    <td>{{ number_format($budgetUsedPct, 2) }}% {{ $isEn ? 'of allocated allowance' : 'dari total kuota kredit' }}</td>
                </tr>
                <tr>
                    <td>{{ $isEn ? 'Estimated Remaining Balance' : 'Estimasi Sisa Saldo Kredit' }}</td>
                    <td class="text-right mono">US${{ number_format($remainingUsd, 4) }}</td>
                    <td>{{ $isEn ? 'Available for ongoing and upcoming evaluations' : 'Tersedia untuk sesi evaluasi berjalan maupun mendatang' }}</td>
                </tr>
                <tr>
                    <td>{{ $isEn ? 'Average Cost per 1,000 Requests' : 'Rata-Rata Biaya per 1.000 Request' }}</td>
                    <td class="text-right mono">US${{ number_format($narrative['cost_per_1k_req'], 4) }}</td>
                    <td>{{ $isEn ? 'Average' : 'Rata-rata' }} {{ number_format($narrative['avg_tokens_per_req']) }} {{ $isEn ? 'tokens/request' : 'token/request' }}</td>
                </tr>
                <tr>
                    <td>{{ $isEn ? 'Token Composition (Input vs Output)' : 'Komposisi Token (Input vs Output)' }}</td>
                    <td class="text-right mono">{{ $narrative['prompt_share_pct'] }}% / {{ $narrative['completion_share_pct'] }}%</td>
                    <td>{{ number_format($promptTokens) }} In / {{ number_format($completionTokens) }} Out</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Section 3: Performance, Reliability & Model Breakdown --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '3. Performance, Reliability & Usage Breakdown by Model' : '3. Analisis Performa, Keandalan & Rincian Pemakaian per Model' }}
        </div>
        <div class="narrative-box" style="margin-bottom: 7px;">
            <p>{{ $narrative['performance_analysis'] }}</p>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>{{ $isEn ? 'Provider & Model' : 'Provider & Model' }}</th>
                    <th class="text-center">{{ $isEn ? 'Type' : 'Jenis' }}</th>
                    <th class="text-right">{{ $isEn ? 'Requests' : 'Request' }}</th>
                    <th class="text-right">{{ $isEn ? 'Success / Err' : 'Sukses / Gagal' }}</th>
                    <th class="text-right">{{ $isEn ? 'Total Tokens' : 'Total Token' }}</th>
                    <th class="text-right">{{ $isEn ? 'Est. Cost (USD)' : 'Est. Biaya (USD)' }}</th>
                    <th class="text-right">{{ $isEn ? 'Avg Latency' : 'Rata-Rata Latensi' }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($modelBreakdown as $row)
                    <tr>
                        <td>
                            <strong style="text-transform: uppercase;">{{ $row->provider }}</strong><br>
                            <span class="mono">{{ $row->model }}</span>
                        </td>
                        <td class="text-center">{{ strtoupper((string) $row->request_type) }}</td>
                        <td class="text-right">{{ number_format((int) $row->requests_count) }}</td>
                        <td class="text-right">{{ number_format((int) $row->success_count) }} / {{ number_format((int) $row->error_count) }}</td>
                        <td class="text-right mono">{{ number_format((int) $row->total_tokens) }}</td>
                        <td class="text-right mono">US${{ number_format((float) $row->cost_usd, 4) }}</td>
                        <td class="text-right">{{ number_format((int) round((float) $row->avg_latency_ms)) }} ms</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center" style="color: #64748b;">
                            {{ $isEn ? 'No model usage data recorded yet.' : 'Belum ada data pemakaian model yang tercatat.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Section 4: 14-Day Usage Trend --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn ? '4. Daily Activity Trend (Last 14 Days)' : '4. Tren Aktivitas Harian (14 Hari Terakhir)' }}
        </div>
        <div class="narrative-box" style="margin-bottom: 7px;">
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

    {{-- Optional Section: Recent API Errors (only if any errors occurred) --}}
    @if ($recentErrors->isNotEmpty())
        <div class="section avoid-break">
            <div class="section-title">
                {{ $isEn ? '5. Recent Failed API Calls (Latest 5 Errors)' : '5. Ringkasan Permintaan API Gagal (5 Error Terbaru)' }}
            </div>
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
        </div>
    @endif

    {{-- Operational Recommendations & Security Posture --}}
    <div class="section avoid-break">
        <div class="section-title">
            {{ $isEn
                ? ($recentErrors->isNotEmpty() ? '6.' : '5.') . ' Operational Recommendations & Security Notes'
                : ($recentErrors->isNotEmpty() ? '6.' : '5.') . ' Rekomendasi Operasional & Catatan Keamanan' }}
        </div>
        <div class="narrative-box">
            <ul class="rec-list">
                @foreach ($narrative['recommendations'] as $rec)
                    <li>{{ $rec }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="footer-note">
        {{ $isEn
            ? 'CORA — Conversational Oracle for Requirements Analysis • Automated Executive LLM Usage Report • Generated ' . $exportedAt->format('d M Y H:i') . ' WIB • All API keys are masked; no private interview content is included.'
            : 'CORA — Conversational Oracle for Requirements Analysis • Laporan Eksekutif Pemakaian LLM Otomatis • Dicetak ' . $exportedAt->format('d M Y H:i') . ' WIB • Seluruh API key disamarkan dan tidak memuat isi percakapan pribadi.' }}
    </div>
</body>
</html>
