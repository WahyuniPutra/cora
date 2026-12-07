@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-6xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600 mb-1">
                        Tata Kelola &amp; Pemantauan Sesi
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        Monitoring Wawancara &amp; Laporan Elicitor
                    </h1>
                    <p class="text-slate-600 text-sm mt-1">
                        Pantau sesi wawancara, 3 dimensi status AI-Consent (Sesi, Transkrip, Izin Data), serta laporan persetujuan elicitor.
                    </p>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('admin.withdrawals.index') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-sm font-semibold shadow-xs transition-colors">
                        <svg aria-hidden="true" class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>Manajemen Penarikan Data</span>
                    </a>
                </div>
            </div>

            @if ($errors->any())
                <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01M10.29 3.86L3.9 14.0A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- KPI Strip --}}
            @if (!empty($monitoringStats))
                <section aria-label="Ringkasan Monitoring" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">Total Sesi</p>
                            <p class="text-2xl font-bold text-slate-900 leading-tight">{{ $monitoringStats['total'] }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">Analisis Diizinkan</p>
                            <p class="text-2xl font-bold text-emerald-700 leading-tight">{{ $monitoringStats['allowed'] }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">Ditahan (Held)</p>
                            <p class="text-2xl font-bold text-amber-700 leading-tight">{{ $monitoringStats['held'] }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-slate-500">Ditolak / Ditarik</p>
                            <p class="text-2xl font-bold text-rose-700 leading-tight">{{ $monitoringStats['restricted'] }}</p>
                        </div>
                    </div>
                </section>
            @endif

            {{-- Table Card --}}
            <section class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">

                {{-- Search & Filter Toolbar --}}
                <div class="p-4 sm:px-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <form method="GET" class="flex items-center gap-2 w-full md:max-w-sm">
                        @if (!empty($dataFilter))
                            <input type="hidden" name="data_state" value="{{ $dataFilter }}">
                        @endif
                        <div class="relative flex-1">
                            <div class="pointer-events-none absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                                <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="search" name="q" value="{{ $search ?? '' }}"
                                placeholder="Cari kode sesi, stakeholder, atau proyek..."
                                class="input input-bordered input-sm w-full pl-9 h-9 bg-slate-50/70 border-slate-200 focus:bg-white focus:border-blue-500 text-xs text-slate-800" />
                        </div>
                        <button type="submit"
                            class="px-3 h-9 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                            Cari
                        </button>
                    </form>

                    <div class="flex flex-wrap items-center gap-1.5">
                        @php $activeFilter = $dataFilter ?? ''; @endphp
                        <a href="{{ route('admin.monitoring.index', array_filter(['q' => $search ?? null])) }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $activeFilter === '' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Semua
                        </a>
                        <a href="{{ route('admin.monitoring.index', array_filter(['q' => $search ?? null, 'data_state' => 'allowed'])) }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $activeFilter === 'allowed' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Diizinkan
                        </a>
                        <a href="{{ route('admin.monitoring.index', array_filter(['q' => $search ?? null, 'data_state' => 'held'])) }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $activeFilter === 'held' ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Ditahan
                        </a>
                        <a href="{{ route('admin.monitoring.index', array_filter(['q' => $search ?? null, 'data_state' => 'restricted'])) }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $activeFilter === 'restricted' ? 'bg-rose-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Ditolak / Ditarik
                        </a>
                    </div>
                </div>

                {{-- Clean Responsive Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5">Waktu &amp; Kode Sesi</th>
                                <th class="py-3.5 px-4">Stakeholder</th>
                                <th class="py-3.5 px-4">Proyek</th>
                                <th class="py-3.5 px-4">Status AI-Consent (3 Dimensi)</th>
                                <th class="py-3.5 px-4">Tahap</th>
                                <th class="py-3.5 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($sessions as $session)
                                @php
                                    $sessionState = $session->session_state ?? $session->status ?? 'ongoing';
                                    $transcriptState = $session->transcript_state ?? 'draft';
                                    $dataState = $session->data_usage_state ?? 'held';

                                    $sessionPill = match ($sessionState) {
                                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'ongoing' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'paused', 'pending_consent' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                                    };

                                    $transcriptPill = match ($transcriptState) {
                                        'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'review_pending' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                                    };

                                    $dataPill = match ($dataState) {
                                        'allowed' => 'bg-emerald-600 text-white border-emerald-600',
                                        'declined' => 'bg-amber-100 text-amber-900 border-amber-300',
                                        'withdrawn', 'deleting', 'deleted' => 'bg-rose-600 text-white border-rose-600',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };

                                    $aocLabel = match ((int) $session->aoc_step) {
                                        0 => 'Tahap Gali',
                                        1 => 'Tahap Tawar',
                                        default => 'Tahap Konfirm',
                                    };
                                @endphp
                                <tr class="hover:bg-blue-50/30 transition-colors align-top">
                                    {{-- Waktu & Kode Sesi --}}
                                    <td class="py-4 px-5 whitespace-nowrap">
                                        <span class="inline-block font-mono text-xs font-bold text-slate-800 bg-slate-100 border border-slate-200 px-2 py-0.5 rounded-md">
                                            {{ $session->session_code ?? '-' }}
                                        </span>
                                        <div class="text-xs font-medium text-slate-700 mt-1.5">{{ $session->updated_at->format('d M Y, H:i') }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $session->updated_at->diffForHumans() }}</div>
                                    </td>

                                    {{-- Stakeholder --}}
                                    <td class="py-4 px-4 min-w-[160px]">
                                        <div class="font-semibold text-slate-900 text-sm">{{ $session->stakeholder->user->name ?? 'User Hapus' }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5 leading-snug">{{ $session->stakeholder->role_label ?? '-' }}</div>
                                    </td>

                                    {{-- Proyek --}}
                                    <td class="py-4 px-4 max-w-[230px]">
                                        <a href="{{ route('admin.projects.show', $session->project_id) }}"
                                            class="font-medium text-blue-600 hover:text-blue-800 hover:underline text-xs leading-relaxed block">
                                            {{ $session->project->name ?? 'Proyek Hapus' }}
                                        </a>
                                    </td>

                                    {{-- Status AI-Consent 3 Dimensi (Rapi & Terbaca) --}}
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="space-y-1.5 text-[11px]">
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-slate-400 w-16 shrink-0">Sesi</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md border font-semibold {{ $sessionPill }}">
                                                    {{ str_replace('_', ' ', $sessionState) }}
                                                </span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-slate-400 w-16 shrink-0">Transkrip</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md border font-semibold {{ $transcriptPill }}">
                                                    {{ str_replace('_', ' ', $transcriptState) }}
                                                </span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-slate-400 w-16 shrink-0">Izin Data</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md border font-semibold {{ $dataPill }}">
                                                    {{ str_replace('_', ' ', $dataState) }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Tahap A-O-C --}}
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div class="flex items-center gap-1 mt-1">
                                            <span class="w-2.5 h-2.5 rounded-full {{ $session->aoc_step >= 0 ? 'bg-emerald-500' : 'bg-slate-200' }}" title="Ask"></span>
                                            <span class="w-5 h-0.5 {{ $session->aoc_step >= 1 ? 'bg-emerald-500' : 'bg-slate-200' }}"></span>
                                            <span class="w-2.5 h-2.5 rounded-full {{ $session->aoc_step >= 1 ? 'bg-emerald-500' : 'bg-slate-200' }}" title="Offer"></span>
                                            <span class="w-5 h-0.5 {{ $session->aoc_step >= 2 ? 'bg-emerald-500' : 'bg-slate-200' }}"></span>
                                            <span class="w-2.5 h-2.5 rounded-full {{ $session->aoc_step >= 2 ? 'bg-emerald-500' : 'bg-slate-200' }}" title="Confirm"></span>
                                        </div>
                                        <div class="text-[10px] text-slate-500 mt-1.5 uppercase tracking-wider font-semibold">
                                            {{ $aocLabel }}
                                        </div>
                                    </td>

                                    {{-- Aksi (Selaras & Konsisten) --}}
                                    <td class="py-4 px-5 whitespace-nowrap text-right">
                                        <div class="flex flex-col items-end gap-1.5">
                                            <a href="{{ route('admin.monitoring.show', $session->id) }}"
                                                class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors w-full sm:w-auto">
                                                <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <span>Laporan &amp; Chat</span>
                                            </a>

                                            <div class="flex items-center justify-end gap-1.5">
                                                <a href="{{ route('admin.monitoring.export_session_transcript', $session->id) }}"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-[11px] font-semibold transition-colors"
                                                    title="Download Laporan Elicitor PDF (termasuk Consent Section)">
                                                    <svg aria-hidden="true" class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                    <span>PDF</span>
                                                </a>

                                                @if ($session->isAnalysisAllowed())
                                                    <a href="{{ route('admin.monitoring.export_session_questions', $session->id) }}"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-semibold transition-colors"
                                                        title="Export Pertanyaan CSV (Analisis Diizinkan)">
                                                        <span>CSV</span>
                                                    </a>
                                                @else
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-50 text-slate-400 border border-slate-200 text-[11px] font-medium cursor-not-allowed"
                                                        title="Ekspor analisis CSV terkunci sampai transkrip dikonfirmasi dan izin analisis diberikan">
                                                        <svg aria-hidden="true" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                        </svg>
                                                        <span>Terkunci</span>
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 px-6 text-center text-slate-400 text-sm">
                                        Belum ada sesi wawancara yang sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($sessions->hasPages())
                    <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
                        {{ $sessions->links() }}
                    </div>
                @endif
            </section>

        </div>
    </main>
@endsection
