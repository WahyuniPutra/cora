@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-6xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600 mb-1">
                        Infrastruktur AI &amp; Kontrol Biaya
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        Monitoring API Key &amp; Usage LLM
                    </h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Pantau status API key aktif, jumlah request, pemakaian token, estimasi biaya (USD), latensi, dan batas kuota kredit.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('admin.monitoring.llm_usage.export_pdf', ['lang' => app()->getLocale()]) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition-colors">
                        <svg aria-hidden="true" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12l3 3m0 0l3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        <span>Ekspor Laporan Eksekutif (PDF)</span>
                    </a>
                    <a href="https://platform.openai.com/usage" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold shadow-xs transition-colors">
                        <span>OpenAI Analytics → Spend</span>
                        <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                    <form action="{{ route('admin.monitoring.llm_usage.test') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-xs transition-colors">
                            <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span>Uji Koneksi API Sekarang</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Flash & Error Messages --}}
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01M10.29 3.86L3.9 14.0A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Budget Alert Banner --}}
            @if ($budgetUsedPct >= $alertPct)
                <div role="alert" class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-sm">
                    <strong>Peringatan Batas Kuota:</strong> Estimasi pemakaian sudah mencapai <strong>{{ $budgetUsedPct }}%</strong> (US${{ number_format($totalCostUsd, 4) }} dari batas US${{ number_format($budgetUsd, 2) }}). Periksa halaman OpenAI Analytics → Spend dan jeda pemakaian bila mendekati batas.
                </div>
            @endif

            {{-- Top 2-Column Overview: Active Key Status & Budget Allowance --}}
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                {{-- Card 1: Active Provider & Masked Keys --}}
                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-slate-900">Konfigurasi Provider &amp; API Key Aktif</h2>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $activeKeyConfigured ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $activeKeyConfigured ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $activeKeyConfigured ? 'Terkonfigurasi' : 'Key Kosong' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-blue-50/70 border border-blue-100">
                            <div class="text-slate-500">Provider Aktif</div>
                            <div class="font-bold text-blue-900 text-sm uppercase mt-0.5">{{ $activeProvider }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <div class="text-slate-500">Model Chat Aktif</div>
                            <div class="font-mono font-bold text-slate-900 text-xs mt-1 truncate" title="{{ $activeModel }}">{{ $activeModel }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <div class="text-slate-500">Model Embedding</div>
                            <div class="font-mono font-semibold text-slate-800 text-[11px] mt-1 truncate" title="{{ $activeEmbeddingModel }}">{{ $activeEmbeddingModel }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <div class="text-slate-500">API Key (Tersamar)</div>
                            <div class="font-mono font-semibold text-slate-800 text-[11px] mt-1 truncate">{{ $activeKeyMasked }}</div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 space-y-1.5 text-xs text-slate-600">
                        <div class="flex items-center justify-between">
                            <span>OpenAI Key:</span>
                            <span class="font-mono text-[11px] {{ $openaiKeyConfigured ? 'text-emerald-700 font-semibold' : 'text-slate-400' }}">
                                {{ $openaiKeyConfigured ? $openaiKeyMasked : 'Belum diatur' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span>Gemini Key:</span>
                            <span class="font-mono text-[11px] {{ $geminiKeyConfigured ? 'text-slate-700' : 'text-slate-400' }}">
                                {{ $geminiKeyConfigured ? $geminiKeyMasked : 'Belum diatur' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Card 2: Budget Allowance & Credit Expiry --}}
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Batas Kuota Kredit &amp; Masa Berlaku (Allowance Tracker)</h2>
                                <p class="text-xs text-slate-500">Estimasi dihitung dari token tercatat pada CORA; bandingkan rutin dengan OpenAI Analytics → Spend.</p>
                            </div>
                            @if ($expiryDate)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ ($daysUntilExpiry ?? 0) <= 7 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                    Kedaluwarsa: {{ $expiryDate->format('d M Y') }}
                                    @if ($daysUntilExpiry !== null)
                                        ({{ $daysUntilExpiry >= 0 ? $daysUntilExpiry . ' hari lagi' : 'Sudah berakhir' }})
                                    @endif
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                <div class="text-slate-500">Estimasi Terpakai (Total)</div>
                                <div class="text-lg font-bold text-slate-900 mt-0.5">US${{ number_format($totalCostUsd, 4) }}</div>
                                <div class="text-[11px] text-slate-500">Bulan ini: US${{ number_format($monthCostUsd, 4) }}</div>
                            </div>
                            <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-200">
                                <div class="text-emerald-700">Estimasi Sisa Kuota</div>
                                <div class="text-lg font-bold text-emerald-800 mt-0.5">US${{ number_format($remainingUsd, 4) }}</div>
                                <div class="text-[11px] text-emerald-700">Dari total US${{ number_format($budgetUsd, 2) }}</div>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                <div class="text-slate-500">Persentase Terpakai</div>
                                <div class="text-lg font-bold {{ $budgetUsedPct >= $alertPct ? 'text-rose-600' : 'text-blue-700' }} mt-0.5">{{ number_format($budgetUsedPct, 2) }}%</div>
                                <div class="text-[11px] text-slate-500">Peringatan di {{ $alertPct }}%</div>
                            </div>
                        </div>

                        <div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all {{ $budgetUsedPct >= $alertPct ? 'bg-rose-500' : 'bg-blue-600' }}"
                                    style="width: {{ max(1, min(100, $budgetUsedPct)) }}%"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Inline Budget Settings Form --}}
                    <form action="{{ route('admin.monitoring.llm_usage.budget') }}" method="POST"
                        class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end text-xs">
                        @csrf
                        <div class="sm:col-span-4">
                            <label class="block font-semibold text-slate-600 mb-1">Total Limit (USD)</label>
                            <input type="number" step="0.01" min="1" name="llm_budget_usd" value="{{ $budgetUsd }}"
                                class="input input-bordered input-xs w-full h-8">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block font-semibold text-slate-600 mb-1">Tanggal Kedaluwarsa Kredit</label>
                            <input type="date" name="llm_credit_expiry" value="{{ $creditExpiry }}"
                                class="input input-bordered input-xs w-full h-8">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-slate-600 mb-1">Alert (%)</label>
                            <input type="number" min="10" max="100" name="llm_budget_alert_pct" value="{{ $alertPct }}"
                                class="input input-bordered input-xs w-full h-8">
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit"
                                class="w-full h-8 rounded-lg bg-slate-800 hover:bg-slate-900 text-white font-semibold transition-colors">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            {{-- 4 KPI Metric Cards --}}
            <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Total Request API</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($totalRequests) }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        <span class="text-emerald-700 font-semibold">{{ number_format($successRequests) }} sukses</span>
                        • <span class="text-rose-600 font-semibold">{{ number_format($errorRequests) }} gagal</span>
                        ({{ $successRate }}%)
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Total Token Terpakai</p>
                    <p class="text-2xl font-bold text-blue-700 mt-1">{{ number_format($totalTokens) }}</p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        In: {{ number_format($promptTokens) }} • Out: {{ number_format($completionTokens) }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Aktivitas Bulan Ini</p>
                    <p class="text-2xl font-bold text-emerald-700 mt-1">{{ number_format($monthRequests) }} req</p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        {{ number_format($monthTokens) }} token • US${{ number_format($monthCostUsd, 4) }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                    <p class="text-xs font-medium text-slate-500">Rata-Rata Latensi</p>
                    <p class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($avgLatencyMs) }} <span class="text-sm font-normal text-slate-500">ms</span></p>
                    <p class="text-[11px] text-slate-500 mt-1">Waktu respons rata-rata API LLM</p>
                </div>
            </section>

            {{-- Daily Usage Bar Chart (Last 14 Days) + Model Breakdown --}}
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                {{-- 14-Day Activity Chart --}}
                <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Tren Request Harian (14 Hari Terakhir)</h2>
                            <p class="text-xs text-slate-500">Arahkan kursor pada batang untuk detail token &amp; estimasi biaya.</p>
                        </div>
                    </div>

                    <div class="h-44 flex items-end gap-1.5 pt-4 border-b border-slate-100">
                        @foreach ($dailyChart as $bar)
                            @php
                                $heightPct = $bar['requests'] > 0 ? max(8, (int) round(($bar['requests'] / $maxDailyRequests) * 100)) : 3;
                            @endphp
                            <div class="flex-1 flex flex-col items-center justify-end h-full group"
                                title="{{ $bar['label'] }}: {{ $bar['requests'] }} req, {{ number_format($bar['tokens']) }} tokens, US${{ number_format($bar['cost_usd'], 4) }}">
                                @if ($bar['requests'] > 0)
                                    <span class="text-[10px] font-semibold text-blue-700 mb-1">{{ $bar['requests'] }}</span>
                                @endif
                                <div class="w-full rounded-t-md transition-all {{ $bar['requests'] > 0 ? 'bg-blue-600 group-hover:bg-blue-700' : 'bg-slate-100' }}"
                                    style="height: {{ $heightPct }}%"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex justify-between text-[10px] text-slate-400 mt-2">
                        <span>{{ $dailyChart[0]['label'] ?? '' }}</span>
                        <span>{{ $dailyChart[6]['label'] ?? '' }}</span>
                        <span>{{ $dailyChart[13]['label'] ?? '' }}</span>
                    </div>
                </div>

                {{-- Model Breakdown Table --}}
                <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-slate-900">Rincian Pemakaian per Model</h2>
                        <p class="text-xs text-slate-500">Ringkasan jumlah request, token, dan estimasi biaya tiap model.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200/80 text-[11px] font-semibold text-slate-500">
                                    <th class="py-2.5 px-4">Provider / Model</th>
                                    <th class="py-2.5 px-3 text-right">Req</th>
                                    <th class="py-2.5 px-3 text-right">Token</th>
                                    <th class="py-2.5 px-4 text-right">Est. USD</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($modelBreakdown as $row)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-2.5 px-4">
                                            <div class="font-mono font-semibold text-slate-800">{{ $row->model }}</div>
                                            <div class="text-[11px] text-slate-400 uppercase">{{ $row->provider }} • {{ $row->request_type }}</div>
                                        </td>
                                        <td class="py-2.5 px-3 text-right font-semibold text-slate-800">
                                            {{ number_format($row->requests_count) }}
                                            @if ($row->error_count > 0)
                                                <div class="text-[10px] text-rose-600">{{ $row->error_count }} err</div>
                                            @endif
                                        </td>
                                        <td class="py-2.5 px-3 text-right text-slate-700">
                                            {{ number_format($row->total_tokens) }}
                                        </td>
                                        <td class="py-2.5 px-4 text-right font-mono font-semibold text-emerald-700">
                                            ${{ number_format((float) $row->cost_usd, 4) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-slate-400">
                                            Belum ada catatan pemakaian LLM. Klik "Uji Koneksi API Sekarang" atau mulai wawancara.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            {{-- Detailed Recent API Request Logs --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="p-4 sm:px-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Riwayat Log Request API LLM</h2>
                        <p class="text-xs text-slate-500">Setiap panggilan chat dan embedding tercatat otomatis (tanpa menyimpan API key atau isi rahasia).</p>
                    </div>

                    <form method="GET" class="flex flex-wrap items-center gap-2 text-xs">
                        <select name="provider" class="select select-bordered select-xs h-8">
                            <option value="">Semua Provider</option>
                            <option value="openai" {{ $providerFilter === 'openai' ? 'selected' : '' }}>OpenAI</option>
                            <option value="gemini" {{ $providerFilter === 'gemini' ? 'selected' : '' }}>Gemini</option>
                        </select>
                        <select name="request_type" class="select select-bordered select-xs h-8">
                            <option value="">Semua Jenis</option>
                            <option value="chat" {{ $typeFilter === 'chat' ? 'selected' : '' }}>Chat</option>
                            <option value="embedding" {{ $typeFilter === 'embedding' ? 'selected' : '' }}>Embedding</option>
                        </select>
                        <select name="status" class="select select-bordered select-xs h-8">
                            <option value="">Semua Status</option>
                            <option value="success" {{ $statusFilter === 'success' ? 'selected' : '' }}>Sukses</option>
                            <option value="error" {{ $statusFilter === 'error' ? 'selected' : '' }}>Gagal / Error</option>
                        </select>
                        <button type="submit" class="px-3 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold">
                            Filter
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3 px-5">Waktu (WIB)</th>
                                <th class="py-3 px-4">Provider &amp; Model</th>
                                <th class="py-3 px-4">Jenis</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Token (In / Out / Total)</th>
                                <th class="py-3 px-4 text-right">Est. Biaya</th>
                                <th class="py-3 px-5 text-right">Latensi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($logs as $log)
                                <tr class="hover:bg-blue-50/20 align-top">
                                    <td class="py-3 px-5 whitespace-nowrap text-slate-700">
                                        {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i:s') }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-block uppercase font-bold text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 mr-1">{{ $log->provider }}</span>
                                        <span class="font-mono font-semibold text-slate-800">{{ $log->model }}</span>
                                        @if ($log->error_message)
                                            <div class="text-[11px] text-rose-600 mt-1 max-w-md break-words">{{ \Illuminate\Support\Str::limit($log->error_message, 140) }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium capitalize">
                                            {{ $log->request_type }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if ($log->status === 'success')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold">
                                                OK {{ $log->http_status ? '(' . $log->http_status . ')' : '' }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200 font-semibold">
                                                Error {{ $log->http_status ? '(' . $log->http_status . ')' : '' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap font-mono text-slate-700">
                                        {{ number_format($log->prompt_tokens) }} / {{ number_format($log->completion_tokens) }} / <strong>{{ number_format($log->total_tokens) }}</strong>
                                    </td>
                                    <td class="py-3 px-4 text-right whitespace-nowrap font-mono text-emerald-700 font-semibold">
                                        ${{ number_format($log->estimated_cost_usd, 6) }}
                                    </td>
                                    <td class="py-3 px-5 text-right whitespace-nowrap text-slate-600">
                                        {{ $log->latency_ms !== null ? number_format($log->latency_ms) . ' ms' : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-slate-400">
                                        Belum ada riwayat request API LLM.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
                        {{ $logs->links() }}
                    </div>
                @endif
            </section>
        </div>
    </main>
@endsection
