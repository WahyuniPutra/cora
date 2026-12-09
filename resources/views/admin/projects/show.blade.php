@extends('layouts.public')

@section('content')
    @php
        $projectConsent = $project->consent;
        $consentReady = $project->isConsentReadyForRelease();
        $rmarAuditEnabled = \App\Models\Setting::isRmarAuditEnabled();
        $rmarEvaluations = $project->rmarEvaluations;
        $rmarBlocking = $project->rmarBlockingCheckpoints();
        $rmarReady = $project->isRmarReadyForRelease(false);
        $ticketReleaseReady = $consentReady && $rmarReady;
        $consentPct = $projectConsent ? $projectConsent->completionPercentage() : 0;
        $totalTickets = $project->tickets->count();
        $totalTicketStakeholders = $project->tickets->sum(fn ($t) => $t->stakeholders->count());
        $oldSelectedUsers = collect(old('users', []))->map(fn ($id) => (int) $id)->all();
    @endphp

    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-6xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- Breadcrumb & Top Actions --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-500">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                    <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('admin.projects.index') }}" class="hover:text-blue-600 transition-colors">Proyek</a>
                    <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-semibold text-slate-800 truncate max-w-[200px] sm:max-w-xs">{{ $project->name }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.projects.summaries.summary', $project->id) }}"
                        class="btn btn-sm h-9 min-h-0 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 gap-1.5 normal-case">
                        <svg aria-hidden="true" class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Lihat Resume</span>
                    </a>
                    <a href="{{ route('admin.projects.index') }}"
                        class="btn btn-ghost btn-sm h-9 min-h-0 gap-1.5 text-slate-600 normal-case">
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Daftar Proyek</span>
                    </a>
                </div>
            </div>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-xs">
                    <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('info'))
                <div role="status" class="flex items-start gap-3 p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-900 shadow-xs">
                    <svg aria-hidden="true" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm font-medium">{{ session('info') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs">
                    <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L3.9 14.0A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                    <div class="text-sm">
                        <p class="font-semibold">{{ $errors->first() }}</p>
                    </div>
                </div>
            @endif

            {{-- Project Overview Hero Card --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5">
                    <div class="space-y-2 max-w-3xl">
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $project->name }}</h1>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                            <span class="inline-flex items-center gap-1.5">
                                <svg aria-hidden="true" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Dibuat oleh <strong class="text-slate-700 font-semibold">{{ $project->creator->name ?? '-' }}</strong>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg aria-hidden="true" class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $project->created_at->format('d M Y, H:i') }} WIB
                            </span>
                        </div>
                        @if ($project->description)
                            <p class="text-sm text-slate-600 whitespace-pre-line leading-relaxed pt-1 max-w-prose">
                                {{ $project->description }}
                            </p>
                        @endif
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <div class="px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200/70 text-center min-w-[92px]">
                            <div class="text-lg font-bold text-slate-900">{{ $totalTickets }}</div>
                            <div class="text-[11px] font-medium text-slate-500">Tiket</div>
                        </div>
                        <div class="px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200/70 text-center min-w-[92px]">
                            <div class="text-lg font-bold text-blue-600">{{ $totalTicketStakeholders }}</div>
                            <div class="text-[11px] font-medium text-slate-500">Peserta Aktif</div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Governance & AI-Consent Section (2-Column Grid) --}}
            <section aria-label="Tata Kelola AI-Consent" class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                {{-- Card 1: AI-Consent Configuration (Tahap 1 Active) --}}
                <div class="lg:col-span-8 bg-white rounded-2xl border {{ $consentReady ? 'border-emerald-200' : 'border-amber-200' }} shadow-xs p-5 flex flex-col justify-between gap-4">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-xl flex items-center justify-center shrink-0 {{ $consentReady ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                <svg aria-hidden="true" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-base font-bold text-slate-900">Tata Kelola AI-Consent</h2>
                                    @if ($consentReady)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Disetujui (v{{ $projectConsent->version }})
                                        </span>
                                    @elseif ($projectConsent)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Draft — {{ $consentPct }}% Lengkap
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Belum Dikonfigurasi
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                    @if ($consentReady)
                                        Disetujui oleh <strong class="text-slate-800">{{ $projectConsent->approver->name ?? 'Peneliti' }}</strong>
                                        pada {{ optional($projectConsent->approved_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB.
                                        Gatekeeper terbuka — tiket wawancara baru dapat diterbitkan.
                                    @else
                                        {!! __('Lengkapi dokumen <em>Explanatory Statement</em>, <em>Consent Form</em>, kontak PIC, kebijakan data teks murni, dan SLA, lalu setujui untuk membuka pembuatan tiket baru.') !!}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('admin.projects.consent.edit', $project->id) }}"
                            class="btn btn-sm min-h-[40px] px-4 {{ $consentReady ? 'btn-outline btn-primary' : 'btn-primary' }} gap-2 shrink-0 whitespace-nowrap">
                            <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>{{ $consentReady ? 'Lihat / Revisi Consent' : 'Atur AI-Consent' }}</span>
                        </a>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span class="text-slate-500 font-medium">Kelengkapan Persyaratan Consent</span>
                            <span class="font-bold {{ $consentPct === 100 ? 'text-emerald-600' : 'text-blue-600' }}">{{ $consentPct }}%</span>
                        </div>
                        <progress class="progress {{ $consentPct === 100 ? 'progress-success' : 'progress-primary' }} w-full h-2"
                            value="{{ $consentPct }}" max="100"></progress>
                    </div>
                </div>

                {{-- Card 2: Audit RMAR (bisa di-hide via Pengaturan Sistem) & Penarikan Data --}}
                @if ($rmarAuditEnabled)
                    <div class="lg:col-span-4 bg-white rounded-2xl border {{ $rmarReady && $rmarEvaluations->isNotEmpty() ? 'border-emerald-200' : 'border-slate-200/80' }} shadow-xs p-5 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <h3 class="text-sm font-bold text-slate-900">Audit RMAR &amp; Penarikan Data</h3>
                                @if ($rmarEvaluations->isEmpty())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap">
                                        Belum Diaudit
                                    </span>
                                @elseif ($rmarReady)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                        16/16 Lolos
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                                        {{ count($rmarBlocking) }} Memblokir
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                @if (! $rmarReady)
                                    Checkpoint RMAR berstatus 0/1: <strong class="text-amber-800">{{ implode(', ', array_slice($rmarBlocking, 0, 6)) }}{{ count($rmarBlocking) > 6 ? ', ...' : '' }}</strong>. Selesaikan perbaikan untuk membuka gatekeeper.
                                @else
                                    Checklist 16 checkpoint RMAR (RE1–RV4, termasuk ME4 &amp; AU4) dan manajemen penarikan data 3 kanal aktif.
                                @endif
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
                            <a href="{{ route('admin.projects.rmar.edit', $project->id) }}"
                                class="btn btn-xs btn-primary flex-1">
                                Audit RMAR
                            </a>
                            <a href="{{ route('admin.withdrawals.index') }}"
                                class="btn btn-xs btn-outline border-slate-300 text-slate-700 flex-1">
                                Penarikan Data
                            </a>
                        </div>
                    </div>
                @else
                    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <h3 class="text-sm font-bold text-slate-900">Penarikan Data Peserta</h3>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                    3 Kanal Aktif
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Kelola permohonan penarikan &amp; penghapusan data peserta (Web, Email, Telepon/WA) beserta jejak audit SLA.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
                            <a href="{{ route('admin.withdrawals.index') }}"
                                class="btn btn-xs btn-primary flex-1">
                                Kelola Penarikan Data
                            </a>
                            <a href="{{ route('admin.settings.index') }}"
                                class="btn btn-xs btn-outline border-slate-300 text-slate-600">
                                Pengaturan
                            </a>
                        </div>
                    </div>
                @endif
            </section>

            {{-- Form Generate Tiket Baru --}}
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-blue-50/50 to-white">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Buat Tiket Akses Stakeholder</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Terbitkan kode tiket dan kirim undangan jadwal wawancara ke stakeholder terpilih.</p>
                    </div>
                    <button type="button" onclick="document.getElementById('addUserModal').showModal()"
                        class="btn btn-sm h-9 min-h-0 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 gap-1.5 normal-case shrink-0">
                        <svg aria-hidden="true" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        <span>Tambah Stakeholder Baru</span>
                    </button>
                </div>

                <div class="p-6">
                    @if (! $ticketReleaseReady)
                        <div role="alert" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 mb-5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                            <div class="flex items-start gap-3">
                                <svg aria-hidden="true" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                                <div class="text-sm">
                                    <strong class="font-semibold">Gatekeeper Aktif:</strong>
                                    @if (! $consentReady)
                                        Pembuatan tiket baru terkunci sampai konfigurasi AI-Consent proyek ini lengkap dan disetujui peneliti.
                                    @else
                                        Pembuatan tiket baru terkunci karena Audit RMAR masih memiliki checkpoint berstatus rating 0/1 ({{ implode(', ', $rmarBlocking) }}).
                                    @endif
                                </div>
                            </div>
                            <a href="{{ ! $consentReady ? route('admin.projects.consent.edit', $project->id) : route('admin.projects.rmar.edit', $project->id) }}"
                                class="btn btn-sm bg-amber-600 hover:bg-amber-700 text-white border-none shrink-0 whitespace-nowrap">
                                {{ ! $consentReady ? 'Lengkapi AI-Consent' : 'Selesaikan Audit RMAR' }}
                            </a>
                        </div>
                    @endif

                    <form action="{{ route('admin.projects.tickets.store', $project->id) }}" method="POST"
                        class="space-y-5" id="createTicketForm">
                        @csrf

                        {{-- Baris 1: Label, Kuota Otomatis, Jadwal --}}
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                            <div class="md:col-span-5">
                                <label for="ticket_label" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Label / Peran Tiket <span class="text-rose-500">*</span>
                                </label>
                                <input id="ticket_label" type="text" name="label" value="{{ old('label') }}"
                                    class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('label') border-rose-400 @enderror"
                                    placeholder="Misal: Kepala Sekolah / Staf Akademik" required>
                                @error('label')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-3">
                                <label for="ticket_start_time" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Waktu Mulai <span class="text-rose-500">*</span>
                                </label>
                                <input id="ticket_start_time" type="datetime-local" name="start_time" value="{{ old('start_time') }}"
                                    class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('start_time') border-rose-400 @enderror" required>
                                @error('start_time')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-3">
                                <label for="ticket_end_time" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Waktu Selesai <span class="text-rose-500">*</span>
                                </label>
                                <input id="ticket_end_time" type="datetime-local" name="end_time" value="{{ old('end_time') }}"
                                    class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('end_time') border-rose-400 @enderror" required>
                                @error('end_time')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-1">
                                <label for="max_uses_display" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Kuota
                                </label>
                                <input type="number" id="max_uses_display"
                                    class="input input-bordered w-full h-11 text-sm text-center font-bold bg-slate-50 text-slate-600 border-slate-200 cursor-not-allowed"
                                    value="{{ count($oldSelectedUsers) }}" readonly>
                                <input type="hidden" name="max_uses" id="max_uses_hidden" value="{{ count($oldSelectedUsers) }}">
                            </div>
                        </div>

                        {{-- Baris 2: Tujuan Wawancara & Stakeholder Picker (Side by Side on Desktop) --}}
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                            <div class="lg:col-span-6 flex flex-col gap-4">
                                <div>
                                    <label for="ticket_goal" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Tujuan Wawancara (Goals) <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="ticket_goal" name="goal" rows="5"
                                        class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('goal') border-rose-400 @enderror"
                                        placeholder="Contoh:&#10;1. Menggali alur kerja layanan perizinan siswa.&#10;2. Mengidentifikasi kendala utama yang dialami.&#10;3. Mengetahui harapan solusi dari stakeholder." required>{{ old('goal') }}</textarea>
                                    <p class="text-xs text-slate-500 mt-1">
                                        Gunakan poin bernomor agar AI dapat mengevaluasi pencapaian tujuan wawancara secara spesifik.
                                    </p>
                                    @error('goal')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <label for="use_proto_persona" class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-200 bg-slate-50/80 cursor-pointer hover:border-blue-200 transition-colors">
                                    <input type="hidden" name="use_proto_persona" value="0">
                                    <input id="use_proto_persona" type="checkbox" name="use_proto_persona" value="1"
                                        class="checkbox checkbox-primary checkbox-sm mt-0.5"
                                        {{ old('use_proto_persona', '1') ? 'checked' : '' }}>
                                    <div class="flex-1">
                                        <div class="font-semibold text-sm text-slate-800">Gunakan Konteks Proto-Persona (Disarankan)</div>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                            Nonaktifkan hanya untuk mode baseline tanpa konteks awal. Proto-persona berfungsi sebagai konteks awal, bukan sumber persetujuan.
                                        </p>
                                    </div>
                                </label>
                            </div>

                            {{-- Pilih Stakeholder --}}
                            <div class="lg:col-span-6 flex flex-col">
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="stakeholderSearchInput" class="block text-sm font-semibold text-slate-700">
                                        Pilih Stakeholder <span class="text-rose-500">*</span>
                                    </label>
                                    <span id="selectedStakeholderCountBadge"
                                        class="text-xs font-semibold px-2 py-0.5 rounded-full bg-blue-50 text-blue-700">
                                        {{ count($oldSelectedUsers) }} dipilih
                                    </span>
                                </div>

                                <div class="border border-slate-200 rounded-xl overflow-hidden bg-white flex-1 flex flex-col">
                                    <div class="p-2.5 bg-slate-50 border-b border-slate-200/80 flex items-center gap-2">
                                        <svg aria-hidden="true" class="w-4 h-4 text-slate-400 shrink-0 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        <input id="stakeholderSearchInput" type="search"
                                            placeholder="Cari nama atau email stakeholder..."
                                            class="bg-transparent border-0 focus:outline-none text-xs w-full text-slate-700"
                                            oninput="filterTicketStakeholders(this.value)">
                                        <span class="text-[11px] text-slate-400 whitespace-nowrap pr-1">{{ $stakeholders->count() }} tersedia</span>
                                    </div>

                                    <div class="max-h-56 overflow-y-auto p-2 space-y-1">
                                        @forelse ($stakeholders as $user)
                                            <label class="flex items-start gap-3 p-2.5 rounded-lg hover:bg-blue-50/70 cursor-pointer transition-colors border border-transparent hover:border-blue-100 ticket-stakeholder-item group">
                                                <input type="checkbox" name="users[]" value="{{ $user->id }}"
                                                    class="checkbox checkbox-primary checkbox-sm mt-0.5 ticket-stakeholder-checkbox"
                                                    {{ in_array($user->id, $oldSelectedUsers, true) ? 'checked' : '' }}
                                                    onchange="updateMaxUses()">
                                                <div class="flex-1 min-w-0">
                                                    <div class="font-medium text-sm text-slate-800 group-hover:text-blue-700 truncate ticket-stakeholder-name">
                                                        {{ $user->name }}
                                                    </div>
                                                    <div class="text-xs text-slate-500 truncate ticket-stakeholder-email">
                                                        {{ $user->email }}
                                                    </div>
                                                    @if ($user->institution || $user->position)
                                                        <div class="text-[11px] text-slate-400 mt-0.5 truncate">
                                                            {{ $user->institution ?? '-' }}@if ($user->position) • {{ $user->position }}@endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </label>
                                        @empty
                                            <div class="p-6 text-center text-xs text-slate-400">
                                                Belum ada akun stakeholder. Klik "Tambah Stakeholder Baru" di kanan atas.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                                @error('users')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit" id="generateTicketBtn"
                                class="btn btn-primary min-h-[44px] px-6 w-full sm:w-auto gap-2"
                                @if (! $ticketReleaseReady) disabled @endif>
                                <svg aria-hidden="true" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                <span>{{ $ticketReleaseReady ? 'Generate Tiket Wawancara' : (! $consentReady ? 'Terkunci — Setujui AI-Consent Terlebih Dahulu' : 'Terkunci — Selesaikan Audit RMAR Terlebih Dahulu') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            {{-- Modal Tambah Stakeholder --}}
            <dialog id="addUserModal" class="modal">
                <div class="modal-box rounded-2xl border border-slate-200 max-w-md">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-lg text-slate-900">Tambah Stakeholder Baru</h3>
                        <button type="button" onclick="document.getElementById('addUserModal').close()"
                            aria-label="Tutup modal"
                            class="btn btn-sm btn-ghost btn-circle text-slate-400 hover:text-slate-700">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form method="POST" action="{{ route('admin.stakeholders.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="modal_stakeholder_name" class="block text-sm font-semibold text-slate-700 mb-1">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input id="modal_stakeholder_name" name="name" required placeholder="Contoh: Dr. Budi Santoso"
                                class="input input-bordered w-full text-sm">
                        </div>

                        <div>
                            <label for="modal_stakeholder_email" class="block text-sm font-semibold text-slate-700 mb-1">
                                Alamat Email <span class="text-rose-500">*</span>
                            </label>
                            <input id="modal_stakeholder_email" name="email" type="email" required placeholder="budi@instansi.ac.id"
                                class="input input-bordered w-full text-sm">
                        </div>

                        <div>
                            <label for="modal_stakeholder_password" class="block text-sm font-semibold text-slate-700 mb-1">
                                Kata Sandi Awal <span class="text-rose-500">*</span>
                            </label>
                            <input id="modal_stakeholder_password" name="password" type="password" required placeholder="Minimal 8 karakter"
                                class="input input-bordered w-full text-sm">
                        </div>

                        <div class="flex justify-end gap-2 pt-2">
                            <button type="button" onclick="document.getElementById('addUserModal').close()" class="btn btn-ghost btn-sm">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm px-5">
                                Simpan Stakeholder
                            </button>
                        </div>
                    </form>
                </div>
                <form method="dialog" class="modal-backdrop">
                    <button>Tutup</button>
                </form>
            </dialog>

            {{-- Daftar Tiket Terbit --}}
            <section class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Tiket Terbit</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Pantau penggunaan kuota, capaian tujuan wawancara, dan jadwal aktif setiap tiket.</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                        {{ $totalTickets }} Tiket
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-5 w-40">Kode Tiket</th>
                                <th class="py-3.5 px-4">Label &amp; Tujuan (Goals)</th>
                                <th class="py-3.5 px-4 w-52">Progress &amp; Peserta</th>
                                <th class="py-3.5 px-4 w-48">Jadwal Wawancara</th>
                                <th class="py-3.5 px-5 w-48 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($project->tickets as $ticket)
                                @php
                                    $usedCount = $ticket->stakeholders->count();
                                    $completedCount = $ticket->stakeholders->filter(function ($s) {
                                        return $s->sessions->where('aoc_completed', true)->isNotEmpty();
                                    })->count();
                                    $percentCompleted = $usedCount > 0 ? ($completedCount / $usedCount) * 100 : 0;

                                    $singleStakeholder = $ticket->stakeholders->count() == 1 ? $ticket->stakeholders->first() : null;
                                    $singleSession = $singleStakeholder ? $singleStakeholder->sessions->sortByDesc('created_at')->first() : null;
                                    $goalResults = $singleSession ? $singleSession->goal_results : null;

                                    $goalCompletion = null;
                                    if ($goalResults) {
                                        $totalGoals = count($goalResults);
                                        $achievedGoals = collect($goalResults)->filter(fn ($g) => isset($g['status']) && strtolower($g['status']) == 'tercapai')->count();
                                        $goalCompletion = $totalGoals > 0 ? ($achievedGoals / $totalGoals) * 100 : 0;
                                    }

                                    $now = now();
                                    $start = $ticket->start_time;
                                    $end = $ticket->end_time ?? $ticket->expires_at;
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors duration-150">
                                    {{-- Kode Tiket --}}
                                    <td class="py-4 px-5 align-top">
                                        <div class="inline-flex items-center gap-1.5 bg-slate-100 border border-slate-200 rounded-lg px-2.5 py-1">
                                            <span class="font-mono font-bold text-slate-800 text-xs">{{ $ticket->code }}</span>
                                            <button type="button"
                                                onclick="copyTicketCode('{{ $ticket->code }}', this)"
                                                aria-label="Salin kode tiket {{ $ticket->code }}"
                                                title="Salin kode tiket"
                                                class="text-slate-400 hover:text-blue-600 transition-colors cursor-pointer">
                                                <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="text-[11px] text-slate-400 mt-1.5">
                                            Dibuat {{ $ticket->created_at->format('d M Y') }}
                                        </div>
                                    </td>

                                    {{-- Label & Goals --}}
                                    <td class="py-4 px-4 align-top">
                                        <div class="font-semibold text-slate-900 text-sm mb-2">{{ $ticket->label ?? 'Tanpa Label' }}</div>

                                        @if ($ticket->goal)
                                            @if ($singleStakeholder && $goalResults)
                                                <div class="bg-slate-50 p-3 rounded-xl border border-slate-200/70 space-y-2">
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-[10px] uppercase tracking-wider font-semibold text-slate-500">Analisis AI</span>
                                                        @if ($goalCompletion !== null)
                                                            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $goalCompletion == 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                                                {{ number_format($goalCompletion, 0) }}% Tercapai
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="space-y-1.5">
                                                        @foreach ($goalResults as $point)
                                                            <div class="flex items-start gap-2 text-xs">
                                                                @if (isset($point['status']) && strtolower($point['status']) == 'tercapai')
                                                                    <span class="mt-0.5 w-4 h-4 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                                                        <svg aria-hidden="true" class="w-2.5 h-2.5" viewBox="0 0 24 24" fill="currentColor">
                                                                            <path fill-rule="evenodd" d="M19.916 4.626a.75.75 0 01.208 1.04l-9 13.5a.75.75 0 01-1.154.114l-6-6a.75.75 0 011.06-1.06l5.353 5.353 8.493-12.739a.75.75 0 011.04-.208z" clip-rule="evenodd" />
                                                                        </svg>
                                                                    </span>
                                                                    <span class="text-slate-700 font-medium leading-relaxed">{{ $point['point'] ?? '-' }}</span>
                                                                @else
                                                                    <span class="mt-0.5 w-4 h-4 rounded-full bg-rose-100 text-rose-500 flex items-center justify-center shrink-0">
                                                                        <svg aria-hidden="true" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                                        </svg>
                                                                    </span>
                                                                    <span class="text-slate-500 leading-relaxed">{{ $point['point'] ?? '-' }}</span>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <div class="space-y-1.5">
                                                    @foreach (preg_split('/\r\n|\r|\n/', $ticket->goal) as $goalLine)
                                                        @if (trim($goalLine))
                                                            <div class="flex items-start gap-2 text-xs text-slate-600 leading-relaxed">
                                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-300 mt-1.5 shrink-0"></span>
                                                                <span>{{ trim($goalLine) }}</span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-xs text-slate-400 italic">Tidak ada tujuan spesifik.</span>
                                        @endif
                                    </td>

                                    {{-- Progress & Stakeholders --}}
                                    <td class="py-4 px-4 align-top">
                                        <div class="space-y-3">
                                            <div>
                                                <div class="flex justify-between text-xs mb-1">
                                                    <span class="text-slate-500">Kuota Terpakai</span>
                                                    <span class="font-semibold text-slate-800">{{ $usedCount }} / {{ $ticket->max_uses }}</span>
                                                </div>
                                                <progress class="progress progress-primary w-full h-1.5" value="{{ $usedCount }}" max="{{ max(1, $ticket->max_uses) }}"></progress>
                                            </div>

                                            <div>
                                                @if ($completedCount > 0)
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 w-full justify-center">
                                                        <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                        {{ number_format($percentCompleted, 0) }}% Selesai ({{ $completedCount }})
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center justify-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-500 w-full">
                                                        Menunggu Peserta
                                                    </span>
                                                @endif
                                            </div>

                                            @if ($ticket->stakeholders->isNotEmpty())
                                                <div class="border-t border-slate-100 pt-2 space-y-1.5">
                                                    <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Peserta</div>
                                                    @foreach ($ticket->stakeholders as $stk)
                                                        @php
                                                            $hasCompleted = $stk->sessions->where('aoc_completed', true)->isNotEmpty();
                                                            $lastSession = $stk->sessions->sortByDesc('created_at')->first();
                                                        @endphp
                                                        <div class="flex items-center justify-between gap-2 text-xs">
                                                            <span class="text-slate-700 truncate max-w-[115px]" title="{{ $stk->user->name ?? $stk->name }}">
                                                                {{ $stk->user->name ?? $stk->name ?? 'User' }}
                                                            </span>
                                                            @if ($hasCompleted)
                                                                <span class="text-emerald-600 font-semibold text-[11px] shrink-0">Selesai</span>
                                                            @elseif ($lastSession)
                                                                <span class="text-amber-600 font-medium text-[11px] shrink-0">Berjalan</span>
                                                            @else
                                                                <span class="text-slate-400 text-[11px] shrink-0">-</span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Jadwal --}}
                                    <td class="py-4 px-4 align-top">
                                        <div class="space-y-1.5 text-xs text-slate-600">
                                            <div class="flex items-center gap-1.5" title="Waktu Mulai">
                                                <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span class="font-mono text-[11px]">{{ $start ? $start->format('d M Y H:i') : '-' }}</span>
                                            </div>
                                            <div class="flex items-center gap-1.5" title="Waktu Selesai">
                                                <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span class="font-mono text-[11px]">{{ $end ? $end->format('d M Y H:i') : '-' }}</span>
                                            </div>

                                            <div class="pt-1">
                                                @if ($start && $now->lt($start))
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                                        Belum Mulai
                                                    </span>
                                                @elseif ($end && $now->gt($end))
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                        Kedaluwarsa
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                        Aktif
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="py-4 px-5 align-top">
                                        <div class="flex flex-col gap-1.5">
                                            <a href="{{ route('admin.projects.tickets.proto_persona.download_pdf', [$project->id, $ticket->id]) }}"
                                                class="btn btn-xs h-8 min-h-0 bg-blue-600 hover:bg-blue-700 text-white border-none w-full justify-start gap-2 font-medium normal-case">
                                                <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16v-8m0 8l-3-3m3 3l3-3M4 20h16" />
                                                </svg>
                                                <span>Proto Persona</span>
                                            </a>

                                            <form action="{{ route('admin.tickets.resend', $ticket->id) }}" method="POST" class="w-full">
                                                @csrf
                                                <button type="submit"
                                                    class="btn btn-xs h-8 min-h-0 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 w-full justify-start gap-2 font-medium normal-case">
                                                    <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                    <span>Kirim Ulang Email</span>
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST"
                                                onsubmit="return confirm(@js(__('Hapus tiket :code secara permanen?', ['code' => $ticket->code])));" class="w-full">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-xs h-8 min-h-0 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 w-full justify-start gap-2 font-medium normal-case">
                                                    <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                                                    </svg>
                                                    <span>Hapus Tiket</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 px-6 text-center">
                                        <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                                            <svg aria-hidden="true" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-700">Belum ada tiket wawancara</p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            {{ $consentReady ? 'Gunakan formulir di atas untuk menerbitkan tiket pertama.' : 'Setujui konfigurasi AI-Consent terlebih dahulu untuk mulai menerbitkan tiket.' }}
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </main>

    <script>
        function updateMaxUses() {
            const checkboxes = document.querySelectorAll('.ticket-stakeholder-checkbox:checked');
            const count = checkboxes.length;
            const display = document.getElementById('max_uses_display');
            const hidden = document.getElementById('max_uses_hidden');
            const badge = document.getElementById('selectedStakeholderCountBadge');
            const selectedSuffix = @json(__('dipilih'));
            if (display) display.value = count;
            if (hidden) hidden.value = count;
            if (badge) badge.textContent = count + ' ' + selectedSuffix;
        }

        function filterTicketStakeholders(keyword) {
            keyword = (keyword || '').toLowerCase().trim();
            document.querySelectorAll('.ticket-stakeholder-item').forEach(item => {
                const name = (item.querySelector('.ticket-stakeholder-name')?.innerText || '').toLowerCase();
                const email = (item.querySelector('.ticket-stakeholder-email')?.innerText || '').toLowerCase();
                item.style.display = (name + ' ' + email).includes(keyword) ? 'flex' : 'none';
            });
        }

        function copyTicketCode(code, button) {
            if (!navigator.clipboard) return;
            navigator.clipboard.writeText(code).then(() => {
                const original = button.innerHTML;
                button.innerHTML = '<svg aria-hidden="true" class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>';
                setTimeout(() => {
                    button.innerHTML = original;
                }, 1500);
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateMaxUses();
            const form = document.getElementById('createTicketForm');
            const submitBtn = document.getElementById('generateTicketBtn');
            if (form && submitBtn) {
                form.addEventListener('submit', () => {
                    submitBtn.disabled = true;
                    submitBtn.setAttribute('aria-busy', 'true');
                });
            }
        });
    </script>
@endsection
