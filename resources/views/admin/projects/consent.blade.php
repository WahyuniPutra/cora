@extends('layouts.public')

@section('content')
    @php
        $sec1Complete = ! empty($consent->explanatory_statement_path)
            && ! empty($consent->consent_form_path)
            && trim((string) $consent->simplified_summary) !== '';

        $sec2Complete = trim((string) $consent->study_title) !== ''
            && trim((string) $consent->study_purpose) !== ''
            && trim((string) $consent->allowed_topics) !== ''
            && ! empty($consent->estimated_duration_minutes)
            && trim((string) $consent->participant_criteria) !== ''
            && trim((string) $consent->risks) !== ''
            && trim((string) $consent->benefits) !== '';

        $sec3Complete = trim((string) $consent->pic_name) !== ''
            && trim((string) $consent->pic_email) !== ''
            && trim((string) $consent->pic_phone) !== ''
            && trim((string) $consent->alt_contact_name) !== ''
            && trim((string) $consent->alt_contact_email) !== '';

        $sec4Complete = trim((string) $consent->data_processed) !== ''
            && trim((string) $consent->ai_provider) !== ''
            && trim((string) $consent->data_access_roles) !== ''
            && trim((string) $consent->storage_location) !== ''
            && trim((string) $consent->retention_period) !== ''
            && trim((string) $consent->analysis_usage_desc) !== '';

        $sec5Complete = ! empty($consent->transcript_review_days)
            && ! empty($consent->transcript_review_start_trigger)
            && ! empty($consent->withdrawal_deadline_days)
            && ! empty($consent->withdrawal_start_trigger)
            && ! empty($consent->deletion_sla_days)
            && ! empty($consent->abandoned_session_retention_days);

        $sec6Complete = trim((string) ($consent->reviewer_name ?: $consent->pic_name)) !== ''
            && trim((string) ($consent->draft_ai_model ?: $consent->ai_provider)) !== ''
            && $consent->preview_checked_at !== null;

        $sectionsMeta = [
            ['id' => 'sec-dokumen', 'num' => 1, 'label' => __('Dokumen Legal & Ringkasan'), 'done' => $sec1Complete],
            ['id' => 'sec-studi', 'num' => 2, 'label' => __('Informasi Studi'), 'done' => $sec2Complete],
            ['id' => 'sec-kontak', 'num' => 3, 'label' => __('Kontak PIC & Alternatif'), 'done' => $sec3Complete],
            ['id' => 'sec-data', 'num' => 4, 'label' => __('Tata Kelola Data & Opsi'), 'done' => $sec4Complete],
            ['id' => 'sec-sla', 'num' => 5, 'label' => __('Batas Waktu & SLA'), 'done' => $sec5Complete],
            ['id' => 'sec-me4', 'num' => 6, 'label' => __('Peninjauan ME4 & Preview'), 'done' => $sec6Complete],
        ];
    @endphp

    <style>
        html {
            scroll-behavior: smooth;
        }
        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }
    </style>

    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-6xl mx-auto px-4 sm:px-6">

            {{-- Breadcrumb & Back Action --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-500">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600 transition-colors">Dashboard</a>
                    <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('admin.projects.index') }}" class="hover:text-blue-600 transition-colors">Proyek</a>
                    <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <a href="{{ route('admin.projects.show', $project) }}" class="hover:text-blue-600 transition-colors truncate max-w-[140px] sm:max-w-[200px]">
                        {{ $project->name }}
                    </a>
                    <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                    <span class="font-semibold text-slate-800">AI-Consent</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
                    @if ($consent->exists)
                        <a href="{{ route('admin.projects.consent.preview', $project) }}"
                            class="btn btn-outline btn-primary btn-sm h-9 min-h-0 gap-1.5 normal-case">
                            <span>Preview &amp; Review ME4</span>
                        </a>
                    @endif
                    <a href="{{ route('admin.projects.show', $project) }}"
                        class="btn btn-ghost btn-sm h-9 min-h-0 gap-1.5 text-slate-600 normal-case">
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Kembali ke Detail Proyek</span>
                    </a>
                </div>
            </div>

            {{-- Page Title --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center bg-blue-600 text-white shadow-sm shrink-0">
                        <svg aria-hidden="true" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Konfigurasi AI-Consent</h1>
                            @if ($consent->isApproved())
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Disetujui Peneliti (v{{ $consent->version }})
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Draft (v{{ $consent->version }})
                                </span>
                            @endif
                        </div>
                        <p class="text-sm text-slate-600 mt-0.5">
                            Proyek: <span class="font-semibold text-slate-800">{{ $project->name }}</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 p-4 mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-xs">
                    <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('warning'))
                <div role="alert" class="flex items-start gap-3 p-4 mb-6 rounded-xl bg-amber-50 border border-amber-300 text-amber-950 shadow-xs">
                    <svg aria-hidden="true" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01M10.29 3.86L3.9 14.0A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                    <span class="text-xs sm:text-sm font-medium leading-relaxed">{{ session('warning') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="flex items-start gap-3 p-4 mb-6 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs">
                    <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01M10.29 3.86L3.9 14.0A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                    </svg>
                    <div class="text-sm space-y-1">
                        <div class="font-bold">Perhatian — Validasi / Gatekeeper:</div>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Banner Siap Disetujui (Muncul saat 100% lengkap namun masih Draft) --}}
            @if ($consent->exists && ! $consent->isApproved() && count($missingFields) === 0 && count($conflictWarnings) === 0)
                <div role="status" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 mb-6 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 shadow-xs">
                    <div class="flex items-start gap-3">
                        <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="text-sm">
                            <p class="font-bold">{{ __('Seluruh isian wajib sudah 100% lengkap!') }}</p>
                            <p class="text-xs text-emerald-800 mt-0.5">{{ __('Klik tombol "Setujui & Aktifkan" untuk mengesahkan konfigurasi ini dan membuka pembuatan tiket wawancara.') }}</p>
                        </div>
                    </div>
                    <form action="{{ route('admin.projects.consent.approve', $project) }}" method="POST"
                        onsubmit="return confirm(@js(__('Pastikan seluruh dokumen dan fakta studi sudah terverifikasi. Setujui AI-Consent versi :version sekarang?', ['version' => $consent->version])));">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm text-white min-h-[40px] px-4 gap-1.5 whitespace-nowrap shrink-0">
                            <svg aria-hidden="true" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ __('Setujui & Aktifkan') }}</span>
                        </button>
                    </form>
                </div>
            @endif

            {{-- 2-Column Workspace --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                {{-- LEFT STICKY SIDEBAR: Readiness, Gatekeeper, Section Jump Nav & Reviewer Notes --}}
                <aside class="lg:col-span-4 xl:col-span-3 space-y-4 lg:sticky lg:top-24">

                    {{-- Gatekeeper & Readiness Card --}}
                    <div class="bg-white rounded-2xl border {{ $consent->isApproved() ? 'border-emerald-200' : 'border-slate-200/80' }} shadow-xs p-5 space-y-4">
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-semibold text-slate-700">Kelengkapan Wajib</span>
                                <span class="font-bold {{ $completionPct === 100 ? 'text-emerald-600' : 'text-blue-600' }}">
                                    {{ $completionPct }}%
                                </span>
                            </div>
                            <progress class="progress {{ $completionPct === 100 ? 'progress-success' : 'progress-primary' }} w-full h-2"
                                value="{{ $completionPct }}" max="100"></progress>
                        </div>

                        @if ($consent->isApproved())
                            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-100 text-xs text-emerald-800 leading-relaxed">
                                Disetujui oleh <strong>{{ $consent->approver->name ?? 'Peneliti' }}</strong>
                                pada {{ optional($consent->approved_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB.
                                Pembuatan tiket wawancara sudah aktif.
                            </div>
                            <form action="{{ route('admin.projects.consent.draft', $project) }}" method="POST"
                                onsubmit="return confirm(@js(__('Kembalikan status AI-Consent ke Draft? Pembuatan tiket baru akan ditahan hingga disetujui ulang.')));">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-warning btn-sm w-full min-h-[40px]">
                                    Kembalikan ke Draft
                                </button>
                            </form>
                        @else
                            <div class="p-3 rounded-xl bg-amber-50 border border-amber-100 text-xs text-amber-800 leading-relaxed">
                                {!! __('Pembuatan tiket baru <strong>ditahan (Gatekeeper)</strong> sampai seluruh isian wajib terisi &amp; disetujui peneliti.') !!}
                            </div>
                            <form action="{{ route('admin.projects.consent.approve', $project) }}" method="POST"
                                onsubmit="return confirm(@js(__('Pastikan seluruh dokumen dan fakta studi sudah terverifikasi. Setujui AI-Consent versi :version sekarang?', ['version' => $consent->version])));">
                                @csrf
                                <button type="submit"
                                    class="btn btn-success btn-sm text-white w-full min-h-[42px] gap-1.5"
                                    @if (! $consent->exists || count($missingFields) > 0 || count($conflictWarnings) > 0) disabled @endif>
                                    <svg aria-hidden="true" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Setujui &amp; Aktifkan</span>
                                </button>
                            </form>
                        @endif

                        {{-- Missing Fields Compact Disclosure --}}
                        @if (count($missingFields) > 0)
                            <details class="pt-3 border-t border-slate-100 group">
                                <summary class="text-xs font-semibold text-slate-700 cursor-pointer flex items-center justify-between list-none">
                                    <span>Belum lengkap ({{ count($missingFields) }} isian)</span>
                                    <svg aria-hidden="true" class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </summary>
                                <ul class="mt-2 space-y-1 text-[11px] text-slate-500 max-h-40 overflow-y-auto pr-1">
                                    @foreach ($missingFields as $label)
                                        <li class="flex items-start gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 mt-1.5 shrink-0"></span>
                                            <span>{{ $label }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </details>
                        @endif

                        {{-- Conflict Warnings (Hard Blockers) --}}
                        @if (count($conflictWarnings) > 0)
                            <div role="alert" class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 space-y-1.5">
                                <div class="font-bold flex items-center gap-1.5">
                                    <svg aria-hidden="true" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L3.9 14.0A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                                    </svg>
                                    <span>{{ __('Konflik Terdeteksi') }}</span>
                                </div>
                                <ul class="list-disc list-inside space-y-1 text-[11px] leading-relaxed">
                                    @foreach ($conflictWarnings as $warning)
                                        <li>{{ $warning }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Advisory Notes (Soft Recommendations, Non-blocking) --}}
                        @if (! empty($advisoryWarnings))
                            <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900 space-y-1.5">
                                <div class="font-semibold flex items-center gap-1.5">
                                    <svg aria-hidden="true" class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ __('Saran Peninjauan (Opsional)') }}</span>
                                </div>
                                <ul class="list-disc list-inside space-y-1 text-[11px] leading-relaxed text-amber-800">
                                    @foreach ($advisoryWarnings as $note)
                                        <li>{{ $note }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    {{-- Section Jump Navigation --}}
                    <nav aria-label="Navigasi Bagian Formulir" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-3 hidden lg:block">
                        <p class="px-2.5 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Bagian Formulir
                        </p>
                        <ul class="space-y-1">
                            @foreach ($sectionsMeta as $sec)
                                <li>
                                    <a href="#{{ $sec['id'] }}"
                                        data-section-link="{{ $sec['id'] }}"
                                        class="consent-nav-link flex items-center gap-2.5 px-2.5 py-2 rounded-xl text-xs font-medium text-slate-600 hover:bg-blue-50/70 hover:text-blue-700 transition-colors duration-150">
                                        @if ($sec['done'])
                                            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                                <svg aria-hidden="true" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </span>
                                        @else
                                            <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold flex items-center justify-center shrink-0">
                                                {{ $sec['num'] }}
                                            </span>
                                        @endif
                                        <span class="truncate">{{ $sec['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>

                    {{-- Reviewer Principles Box (Devi Karolita) --}}
                    <div class="bg-blue-50/80 border border-blue-200/80 rounded-2xl p-4 space-y-2">
                        <div class="flex items-center gap-2 text-xs font-bold text-blue-900">
                            <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Catatan Etik CORA</span>
                        </div>
                        <ul class="text-[11px] text-slate-700 space-y-1.5 leading-relaxed">
                            <li>{!! __('<strong>Murni Teks:</strong> Tidak ada rekaman audio, video, atau foto. Gunakan istilah <em>pemrosesan percakapan &amp; penyimpanan transkrip</em>.') !!}</li>
                            <li>{!! __('<strong>Tanpa Hard-code:</strong> Peneliti menetapkan sendiri durasi review, penarikan, dan SLA beserta titik awal hitung.') !!}</li>
                            <li>{!! __('<strong>Revisi = Draft:</strong> Setiap perubahan isi/file mengembalikan status ke Draft untuk peninjauan ulang.') !!}</li>
                        </ul>
                    </div>
                </aside>

                {{-- RIGHT FORM CANVAS --}}
                <form action="{{ route('admin.projects.consent.update', $project) }}" method="POST"
                    enctype="multipart/form-data" class="lg:col-span-8 xl:col-span-9 space-y-6" id="consentConfigForm">
                    @csrf
                    @method('PUT')

                    {{-- SEKSI 1: DOKUMEN LEGAL & RINGKASAN --}}
                    <section id="sec-dokumen" class="scroll-mt-24 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-blue-50/60 to-white border-b border-slate-100 flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Dokumen Legal, Versi &amp; Penjelasan Mudah Dipahami</h2>
                                <p class="text-xs text-slate-500">Unggah Explanatory Statement &amp; Consent Form asli (PDF, DOC, DOCX, atau MD, maks. 10 MB).</p>
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                <div class="md:col-span-4">
                                    <label for="consent_version" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Nomor Versi <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="consent_version" type="text" name="version"
                                        value="{{ old('version', $consent->version ?? '1.0') }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('version') border-rose-400 @enderror"
                                        placeholder="Contoh: 1.0" required>
                                    @error('version')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-4">
                                    <label for="explanatory_statement" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Explanatory Statement <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="explanatory_statement" type="file" name="explanatory_statement" accept=".pdf,.doc,.docx,.md,text/markdown,text/plain"
                                        class="file-input file-input-bordered file-input-primary file-input-sm w-full h-11 text-xs @error('explanatory_statement') border-rose-400 @enderror">
                                    @if ($consent->explanatory_statement_path)
                                        <div class="flex items-center justify-between gap-2 mt-2 text-xs bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200">
                                            <span class="truncate text-slate-700 font-medium" title="{{ $consent->explanatory_statement_original_name }}">
                                                {{ $consent->explanatory_statement_original_name }}
                                            </span>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <a href="{{ route('admin.projects.consent.document', [$project, 'explanatory_statement']) }}"
                                                    class="text-blue-600 font-semibold hover:underline">Unduh</a>
                                                <button type="button"
                                                    onclick="if (confirm(@js(__('Hapus dokumen Explanatory Statement yang terunggah?')))) { document.getElementById('deleteExplanatoryDocForm').submit(); }"
                                                    class="text-rose-600 font-semibold hover:underline">Hapus</button>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-[11px] text-slate-400 mt-1.5">Belum ada file terunggah.</p>
                                    @endif
                                    @error('explanatory_statement')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-4">
                                    <label for="consent_form" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Consent Form <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="consent_form" type="file" name="consent_form" accept=".pdf,.doc,.docx,.md,text/markdown,text/plain"
                                        class="file-input file-input-bordered file-input-primary file-input-sm w-full h-11 text-xs @error('consent_form') border-rose-400 @enderror">
                                    @if ($consent->consent_form_path)
                                        <div class="flex items-center justify-between gap-2 mt-2 text-xs bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200">
                                            <span class="truncate text-slate-700 font-medium" title="{{ $consent->consent_form_original_name }}">
                                                {{ $consent->consent_form_original_name }}
                                            </span>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <a href="{{ route('admin.projects.consent.document', [$project, 'consent_form']) }}"
                                                    class="text-blue-600 font-semibold hover:underline">Unduh</a>
                                                <button type="button"
                                                    onclick="if (confirm(@js(__('Hapus dokumen Consent Form yang terunggah?')))) { document.getElementById('deleteConsentDocForm').submit(); }"
                                                    class="text-rose-600 font-semibold hover:underline">Hapus</button>
                                            </div>
                                        </div>
                                    @else
                                        <p class="text-[11px] text-slate-400 mt-1.5">Belum ada file terunggah.</p>
                                    @endif
                                    @error('consent_form')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- AI Draft Extraction Assist (ME4: Bantu isi draf dari PDF/DOCX/MD, tetap wajib review manusia) --}}
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-xl bg-indigo-50/70 border border-indigo-200">
                                <div class="text-xs text-indigo-950 leading-relaxed">
                                    <div class="font-bold text-indigo-900">Bantu Ekstrak Draf Form dari Dokumen Sumber (AI Assist — ME4)</div>
                                    <p class="text-indigo-800/90 mt-0.5">
                                        Pilih file Explanatory Statement &amp;/atau Consent Form berformat <strong>.pdf, .docx, atau .md</strong> lalu klik tombol di samping agar AI membantu mengisi kolom draf otomatis. Hasil tetap berstatus <strong>Draft</strong> dan wajib Anda periksa di Preview ME4 sebelum dirilis.
                                    </p>
                                </div>
                                <button type="submit"
                                    formaction="{{ route('admin.projects.consent.extract', $project) }}"
                                    formmethod="POST"
                                    formnovalidate
                                    onclick="return confirm(@js(__('Ekstrak draf form AI-Consent dari dokumen sumber yang dipilih/terunggah menggunakan AI? Hasil akan disimpan sebagai Draft untuk Anda periksa ulang.')))"
                                    class="btn btn-sm bg-indigo-600 hover:bg-indigo-700 text-white border-0 shrink-0 min-h-[38px] px-4 gap-1.5 normal-case">
                                    <svg aria-hidden="true" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                                    </svg>
                                    <span>Ekstrak Draf dari Dokumen (AI)</span>
                                </button>
                            </div>

                            <div>
                                <label for="simplified_summary" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    {{ __('Ringkasan Penjelasan untuk Peserta (Tampil di Layar Pembuka CORA)') }} <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="simplified_summary" name="simplified_summary" rows="4"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('simplified_summary') border-rose-400 @enderror"
                                    placeholder="{{ __('Contoh: CORA adalah agen AI yang akan mewawancarai Anda melalui teks untuk [tujuan studi]. Tidak ada rekaman audio, gambar, atau video. Pesan Anda diproses untuk menyusun transkrip wawancara. Anda boleh melewati pertanyaan, menjeda, atau menghentikan sesi kapan saja.') }}">{{ old('simplified_summary', $consent->simplified_summary) }}</textarea>
                                <p class="text-xs text-slate-500 mt-1.5">
                                    {{ __('Jelaskan secara ringkas: CORA adalah AI, interaksi murni teks tanpa rekaman media, elicitor tidak mengintervensi wawancara biasa, serta hak peserta.') }}
                                </p>
                                @error('simplified_summary')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    {{-- SEKSI 2: INFORMASI STUDI WAJIB --}}
                    <section id="sec-studi" class="scroll-mt-24 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-blue-50/60 to-white border-b border-slate-100 flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Informasi Studi &amp; Ruang Lingkup Wawancara</h2>
                                <p class="text-xs text-slate-500">Fakta studi terverifikasi yang menjadi satu-satunya acuan jawaban pertanyaan consent CORA.</p>
                            </div>
                        </div>

                        <div class="p-6 grid grid-cols-1 md:grid-cols-12 gap-4">
                            <div class="md:col-span-8">
                                <label for="study_title" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Judul Studi <span class="text-rose-500">*</span>
                                </label>
                                <input id="study_title" type="text" name="study_title"
                                    value="{{ old('study_title', $consent->study_title) }}"
                                    class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('study_title') border-rose-400 @enderror"
                                    placeholder="Judul lengkap studi / penelitian">
                                @error('study_title')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-4">
                                <label for="estimated_duration_minutes" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Perkiraan Durasi (Menit) <span class="text-rose-500">*</span>
                                </label>
                                <input id="estimated_duration_minutes" type="number" min="1" max="480" name="estimated_duration_minutes"
                                    value="{{ old('estimated_duration_minutes', $consent->estimated_duration_minutes) }}"
                                    class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('estimated_duration_minutes') border-rose-400 @enderror"
                                    placeholder="Contoh: 20">
                                @error('estimated_duration_minutes')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-12">
                                <label for="study_purpose" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Tujuan Studi <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="study_purpose" name="study_purpose" rows="3"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('study_purpose') border-rose-400 @enderror"
                                    placeholder="Jelaskan tujuan penggalian kebutuhan / penelitian secara jelas dan objektif...">{{ old('study_purpose', $consent->study_purpose) }}</textarea>
                                @error('study_purpose')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-6">
                                <label for="allowed_topics" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Topik yang Diizinkan <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="allowed_topics" name="allowed_topics" rows="3"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('allowed_topics') border-rose-400 @enderror"
                                    placeholder="Daftar topik yang boleh digali oleh CORA selama wawancara...">{{ old('allowed_topics', $consent->allowed_topics) }}</textarea>
                                @error('allowed_topics')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-6">
                                <label for="excluded_topics" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Topik yang Dilarang / Dikecualikan <span class="text-xs font-normal text-slate-400">(Opsional)</span>
                                </label>
                                <textarea id="excluded_topics" name="excluded_topics" rows="3"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500"
                                    placeholder="Misal: NIK, alamat pribadi, informasi medis rahasia, atau topik di luar ruang lingkup...">{{ old('excluded_topics', $consent->excluded_topics) }}</textarea>
                            </div>

                            <div class="md:col-span-12">
                                <label for="participant_criteria" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Kriteria Peserta <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="participant_criteria" name="participant_criteria" rows="2"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('participant_criteria') border-rose-400 @enderror"
                                    placeholder="Siapa peserta yang memenuhi syarat untuk mengikuti wawancara ini...">{{ old('participant_criteria', $consent->participant_criteria) }}</textarea>
                                @error('participant_criteria')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-6">
                                <label for="risks" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Risiko Realistis <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="risks" name="risks" rows="3"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('risks') border-rose-400 @enderror"
                                    placeholder="Jelaskan potensi ketidaknyamanan atau risiko secara jujur...">{{ old('risks', $consent->risks) }}</textarea>
                                @error('risks')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-6">
                                <label for="benefits" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Manfaat Realistis <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="benefits" name="benefits" rows="3"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('benefits') border-rose-400 @enderror"
                                    placeholder="Jelaskan manfaat realistis bagi peserta atau pengembangan sistem...">{{ old('benefits', $consent->benefits) }}</textarea>
                                @error('benefits')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-12">
                                <label for="compensation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Kompensasi &amp; Konsekuensi Penghentian <span class="text-xs font-normal text-slate-400">(Jika Ada)</span>
                                </label>
                                <textarea id="compensation" name="compensation" rows="2"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500"
                                    placeholder="Nyatakan secara jujur bila tidak ada kompensasi finansial. Jangan menjanjikan kompensasi yang belum disetujui.">{{ old('compensation', $consent->compensation) }}</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- SEKSI 3: KONTAK PENANGGUNG JAWAB (PIC & ALTERNATIF) --}}
                    <section id="sec-kontak" class="scroll-mt-24 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-blue-50/60 to-white border-b border-slate-100 flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">3</span>
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Identitas &amp; Kontak Penanggung Jawab</h2>
                                <p class="text-xs text-slate-500">Ditampilkan pada layar consent, tombol "Hubungi Peneliti", dan kartu ringkasan hak.</p>
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Penanggung Jawab Utama (PIC)</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label for="pic_name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                            Nama PIC <span class="text-rose-500">*</span>
                                        </label>
                                        <input id="pic_name" type="text" name="pic_name" value="{{ old('pic_name', $consent->pic_name) }}"
                                            class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('pic_name') border-rose-400 @enderror"
                                            placeholder="Nama lengkap peneliti">
                                        @error('pic_name')
                                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="pic_email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                            Email PIC <span class="text-rose-500">*</span>
                                        </label>
                                        <input id="pic_email" type="email" name="pic_email" value="{{ old('pic_email', $consent->pic_email) }}"
                                            class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('pic_email') border-rose-400 @enderror"
                                            placeholder="peneliti@instansi.ac.id">
                                        @error('pic_email')
                                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="pic_phone" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                            Telepon / WhatsApp <span class="text-rose-500">*</span>
                                        </label>
                                        <input id="pic_phone" type="text" name="pic_phone" value="{{ old('pic_phone', $consent->pic_phone) }}"
                                            class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('pic_phone') border-rose-400 @enderror"
                                            placeholder="+62 8xx-xxxx-xxxx">
                                        @error('pic_phone')
                                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Kontak Alternatif (Jika Elicitor Tidak Tersedia)</p>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label for="alt_contact_name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                            Nama Kontak Alternatif <span class="text-rose-500">*</span>
                                        </label>
                                        <input id="alt_contact_name" type="text" name="alt_contact_name"
                                            value="{{ old('alt_contact_name', $consent->alt_contact_name) }}"
                                            class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('alt_contact_name') border-rose-400 @enderror"
                                            placeholder="Pembimbing / Koordinator">
                                        @error('alt_contact_name')
                                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="alt_contact_email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                            Email Alternatif <span class="text-rose-500">*</span>
                                        </label>
                                        <input id="alt_contact_email" type="email" name="alt_contact_email"
                                            value="{{ old('alt_contact_email', $consent->alt_contact_email) }}"
                                            class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('alt_contact_email') border-rose-400 @enderror"
                                            placeholder="alternatif@instansi.ac.id">
                                        @error('alt_contact_email')
                                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="alt_contact_phone" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                            Telepon Alternatif
                                        </label>
                                        <input id="alt_contact_phone" type="text" name="alt_contact_phone"
                                            value="{{ old('alt_contact_phone', $consent->alt_contact_phone) }}"
                                            class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500"
                                            placeholder="+62 8xx-xxxx-xxxx">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- SEKSI 4: TATA KELOLA DATA & PILIHAN OPSIONAL TERPISAH --}}
                    <section id="sec-data" class="scroll-mt-24 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-blue-50/60 to-white border-b border-slate-100 flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">4</span>
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Tata Kelola Data &amp; Pemisahan Izin Opsional</h2>
                                <p class="text-xs text-slate-500">Pisahkan pemrosesan percakapan teks esensial dari pilihan opsional (kutipan &amp; penggunaan ulang).</p>
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label for="data_processed" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        {{ __('Data yang Diproses') }} <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="data_processed" name="data_processed" rows="2"
                                        class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('data_processed') border-rose-400 @enderror"
                                        placeholder="{{ __('Contoh: Pesan teks percakapan wawancara dan transkrip yang disusun selama sesi (tanpa rekaman audio, gambar, atau video).') }}">{{ old('data_processed', $consent->data_processed) }}</textarea>
                                    @error('data_processed')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="ai_provider" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        {{ __('Penyedia Model AI') }} <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="ai_provider" type="text" name="ai_provider" value="{{ old('ai_provider', $consent->ai_provider) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('ai_provider') border-rose-400 @enderror"
                                        placeholder="{{ __('Contoh: Google Gemini API (gemini-2.5-flash)') }}">
                                    @error('ai_provider')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="storage_location" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        {{ __('Lokasi / Layanan Penyimpanan') }} <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="storage_location" type="text" name="storage_location" value="{{ old('storage_location', $consent->storage_location) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('storage_location') border-rose-400 @enderror"
                                        placeholder="{{ __('Contoh: Server Hostinger (cora.upr.ac.id) & Database MySQL') }}">
                                    @error('storage_location')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="data_access_roles" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        {{ __('Pihak yang Boleh Mengakses Data') }} <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="data_access_roles" name="data_access_roles" rows="2"
                                        class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('data_access_roles') border-rose-400 @enderror"
                                        placeholder="{{ __('Contoh: Tim peneliti utama, elicitor berwenang, dan dosen pembimbing.') }}">{{ old('data_access_roles', $consent->data_access_roles) }}</textarea>
                                    @error('data_access_roles')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="retention_period" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        {{ __('Masa Simpan Data (Retensi)') }} <span class="text-rose-500">*</span>
                                    </label>
                                    <input id="retention_period" type="text" name="retention_period" value="{{ old('retention_period', $consent->retention_period) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('retention_period') border-rose-400 @enderror"
                                        placeholder="{{ __('Contoh: 2 tahun setelah publikasi akhir studi') }}">
                                    @error('retention_period')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label for="analysis_usage_desc" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        {{ __('Penggunaan Data untuk Analisis (Pemrosesan Wajib)') }} <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="analysis_usage_desc" name="analysis_usage_desc" rows="2"
                                        class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500 @error('analysis_usage_desc') border-rose-400 @enderror"
                                        placeholder="{{ __('Jelaskan bagaimana transkrip yang dikonfirmasi peserta akan dianalisis...') }}">{{ old('analysis_usage_desc', $consent->analysis_usage_desc) }}</textarea>
                                    @error('analysis_usage_desc')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="md:col-span-2">
                                    <label for="ai_provider_retention_note" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        {{ __('Catatan Retensi & Batas Penghapusan Penyedia Model AI') }}
                                    </label>
                                    <textarea id="ai_provider_retention_note" name="ai_provider_retention_note" rows="2"
                                        class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500"
                                        placeholder="{{ __('Jelaskan batas penghapusan log sementara pada penyedia API sesuai ketentuan layanan yang diverifikasi.') }}">{{ old('ai_provider_retention_note', $consent->ai_provider_retention_note) }}</textarea>
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100">
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">
                                    Pilihan Izin Opsional Terpisah (Menolak Tidak Memblokir Wawancara)
                                </p>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                                        <label for="quotes_option_enabled" class="flex items-center gap-3 cursor-pointer">
                                            <input type="hidden" name="quotes_option_enabled" value="0">
                                            <input id="quotes_option_enabled" type="checkbox" name="quotes_option_enabled" value="1"
                                                class="checkbox checkbox-primary checkbox-sm"
                                                {{ old('quotes_option_enabled', $consent->quotes_option_enabled) ? 'checked' : '' }}>
                                            <span class="text-sm font-semibold text-slate-800">Opsi Izin Kutipan Anonim</span>
                                        </label>
                                        <div>
                                            <label for="quotes_option_desc" class="sr-only">Deskripsi opsi kutipan</label>
                                            <textarea id="quotes_option_desc" name="quotes_option_desc" rows="2"
                                                class="textarea textarea-bordered w-full text-xs bg-white border-slate-200 focus:border-blue-500"
                                                placeholder="{{ __('Teks checkbox opsional kutipan langsung anonim pada publikasi...') }}">{{ old('quotes_option_desc', $consent->quotes_option_desc) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                                        <label for="reuse_option_enabled" class="flex items-center gap-3 cursor-pointer">
                                            <input type="hidden" name="reuse_option_enabled" value="0">
                                            <input id="reuse_option_enabled" type="checkbox" name="reuse_option_enabled" value="1"
                                                class="checkbox checkbox-primary checkbox-sm"
                                                {{ old('reuse_option_enabled', $consent->reuse_option_enabled) ? 'checked' : '' }}>
                                            <span class="text-sm font-semibold text-slate-800">{{ __('Opsi Penggunaan Ulang Riset') }}</span>
                                        </label>
                                        <div>
                                            <label for="reuse_option_desc" class="sr-only">Deskripsi opsi penggunaan ulang</label>
                                            <textarea id="reuse_option_desc" name="reuse_option_desc" rows="2"
                                                class="textarea textarea-bordered w-full text-xs bg-white border-slate-200 focus:border-blue-500"
                                                placeholder="{{ __('Teks checkbox opsional penggunaan ulang data teranonimisasi untuk studi lanjutan...') }}">{{ old('reuse_option_desc', $consent->reuse_option_desc) }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- SEKSI 5: TENGGAT WAKTU & SLA KONKRET --}}
                    <section id="sec-sla" class="scroll-mt-24 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-blue-50/60 to-white border-b border-slate-100 flex items-center gap-3">
                            <span class="w-7 h-7 rounded-lg bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0">5</span>
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Batas Waktu &amp; SLA (Service Level Agreement) Konkret</h2>
                                <p class="text-xs text-slate-500">Tetapkan jumlah hari dan titik awal perhitungannya sesuai protokol studi Anda (SLA = Service Level Agreement / tenggat layanan penghapusan).</p>
                            </div>
                        </div>

                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="transcript_review_days" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Batas Waktu Review Transkrip (Hari) <span class="text-rose-500">*</span>
                                </label>
                                <input id="transcript_review_days" type="number" min="1" max="365" name="transcript_review_days"
                                    value="{{ old('transcript_review_days', $consent->transcript_review_days) }}"
                                    class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('transcript_review_days') border-rose-400 @enderror"
                                    placeholder="Masukkan jumlah hari">
                                @error('transcript_review_days')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="transcript_review_start_trigger" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Titik Awal Hitung Review Transkrip <span class="text-rose-500">*</span>
                                </label>
                                <select id="transcript_review_start_trigger" name="transcript_review_start_trigger"
                                    class="select select-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('transcript_review_start_trigger') border-rose-400 @enderror">
                                    <option value="">-- Pilih titik awal perhitungan --</option>
                                    @foreach ($triggerOptions as $key => $label)
                                        <option value="{{ $key }}"
                                            {{ old('transcript_review_start_trigger', $consent->transcript_review_start_trigger) === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('transcript_review_start_trigger')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="withdrawal_deadline_days" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Batas Waktu Penarikan Data (Hari) <span class="text-rose-500">*</span>
                                </label>
                                <input id="withdrawal_deadline_days" type="number" min="1" max="3650" name="withdrawal_deadline_days"
                                    value="{{ old('withdrawal_deadline_days', $consent->withdrawal_deadline_days) }}"
                                    class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('withdrawal_deadline_days') border-rose-400 @enderror"
                                    placeholder="Masukkan jumlah hari">
                                @error('withdrawal_deadline_days')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="withdrawal_start_trigger" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Titik Awal Hitung Penarikan Data <span class="text-rose-500">*</span>
                                </label>
                                <select id="withdrawal_start_trigger" name="withdrawal_start_trigger"
                                    class="select select-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('withdrawal_start_trigger') border-rose-400 @enderror">
                                    <option value="">-- Pilih titik awal perhitungan --</option>
                                    @foreach ($triggerOptions as $key => $label)
                                        <option value="{{ $key }}"
                                            {{ old('withdrawal_start_trigger', $consent->withdrawal_start_trigger) === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('withdrawal_start_trigger')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="deletion_sla_days" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Tenggat Penyelesaian Penghapusan / SLA (Service Level Agreement) (Hari) <span class="text-rose-500">*</span>
                                </label>
                                <input id="deletion_sla_days" type="number" min="1" max="365" name="deletion_sla_days"
                                    value="{{ old('deletion_sla_days', $consent->deletion_sla_days) }}"
                                    class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('deletion_sla_days') border-rose-400 @enderror"
                                    placeholder="{{ __('Contoh: 3') }}">
                                @error('deletion_sla_days')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="abandoned_session_retention_days" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    {{ __('Masa Simpan Sesi Ditinggalkan (Hari)') }} <span class="text-rose-500">*</span>
                                </label>
                                <input id="abandoned_session_retention_days" type="number" min="1" max="365" name="abandoned_session_retention_days"
                                    value="{{ old('abandoned_session_retention_days', $consent->abandoned_session_retention_days) }}"
                                    class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 @error('abandoned_session_retention_days') border-rose-400 @enderror"
                                    placeholder="{{ __('Batas sebelum penghapusan otomatis') }}">
                                @error('abandoned_session_retention_days')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="anonymization_withdrawal_note" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    {{ __('Penjelasan Batas Penarikan Setelah Anonimisasi / Publikasi') }}
                                </label>
                                <textarea id="anonymization_withdrawal_note" name="anonymization_withdrawal_note" rows="2"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500"
                                    placeholder="{{ __('Contoh: Setelah batas waktu penarikan berakhir dan data dianonimkan secara tidak dapat ditautkan atau dipublikasikan, penarikan data individual tidak lagi dimungkinkan.') }}">{{ old('anonymization_withdrawal_note', $consent->anonymization_withdrawal_note) }}</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- SEKSI 6: PENINJAUAN MANUSIA SEBELUM RILIS (ME4 — BEFORE RELEASE) --}}
                    <section id="sec-me4" class="scroll-mt-24 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-indigo-50/70 to-white border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white text-xs font-bold flex items-center justify-center shrink-0">6</span>
                                <div>
                                    <h2 class="text-base font-bold text-slate-900">Peninjauan Manusia Sebelum Rilis &amp; Provenance (ME4)</h2>
                                    <p class="text-xs text-slate-500">Catat versi dokumen sumber, model AI penyusun draf, pemeriksa bernama, review bahasa, &amp; preview teks persis stakeholder.</p>
                                </div>
                            </div>
                            @if ($consent->exists)
                                <a href="{{ route('admin.projects.consent.preview', $project) }}"
                                    class="btn btn-sm btn-outline btn-primary shrink-0">
                                    Preview &amp; Review Per Bagian (ME4) →
                                </a>
                            @endif
                        </div>

                        <div class="p-6 space-y-5">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="explanatory_statement_version" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Versi Dokumen Explanatory Statement
                                    </label>
                                    <input id="explanatory_statement_version" type="text" name="explanatory_statement_version"
                                        value="{{ old('explanatory_statement_version', $consent->explanatory_statement_version) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500"
                                        placeholder="Contoh: v1.0 (Disetujui Etik 2026)">
                                </div>
                                <div>
                                    <label for="consent_form_version" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Versi Dokumen Consent Form
                                    </label>
                                    <input id="consent_form_version" type="text" name="consent_form_version"
                                        value="{{ old('consent_form_version', $consent->consent_form_version) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500"
                                        placeholder="Contoh: v1.0">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="draft_ai_tool" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Tool AI Penyusun Draf
                                    </label>
                                    <input id="draft_ai_tool" type="text" name="draft_ai_tool"
                                        value="{{ old('draft_ai_tool', $consent->draft_ai_tool) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500"
                                        placeholder="Contoh: CORA / Google Gemini">
                                </div>
                                <div>
                                    <label for="draft_ai_model" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Model AI &amp; Versi Penyusun Draf
                                    </label>
                                    <input id="draft_ai_model" type="text" name="draft_ai_model"
                                        value="{{ old('draft_ai_model', $consent->draft_ai_model) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500"
                                        placeholder="Contoh: gemini-2.5-flash">
                                </div>
                                <div>
                                    <label for="draft_version" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Versi Draf Teks Peserta
                                    </label>
                                    <input id="draft_version" type="text" name="draft_version"
                                        value="{{ old('draft_version', $consent->draft_version) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500"
                                        placeholder="Contoh: draft-1.0">
                                </div>
                            </div>

                            <div>
                                <label for="stakeholder_opening_notice" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Teks Pembuka Persis untuk Stakeholder (Exact Wording — Opsional, default dari Ringkasan Penjelasan)
                                </label>
                                <textarea id="stakeholder_opening_notice" name="stakeholder_opening_notice" rows="3"
                                    class="textarea textarea-bordered w-full text-sm leading-relaxed border-slate-200 focus:border-blue-500"
                                    placeholder="Jika diisi, teks persis inilah yang akan ditampilkan pada layar Consent Gateway setelah ditinjau &amp; disetujui (ME4)...">{{ old('stakeholder_opening_notice', $consent->stakeholder_opening_notice) }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="reviewer_name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Nama Peneliti Pemeriksa (Ditampilkan di "Show who checked it")
                                    </label>
                                    <input id="reviewer_name" type="text" name="reviewer_name"
                                        value="{{ old('reviewer_name', $consent->reviewer_name) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500"
                                        placeholder="Contoh: Dr. Alex Chen">
                                </div>
                                <div>
                                    <label for="reviewer_contact" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Kontak Aktif Pemeriksa
                                    </label>
                                    <input id="reviewer_contact" type="text" name="reviewer_contact"
                                        value="{{ old('reviewer_contact', $consent->reviewer_contact) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500"
                                        placeholder="Contoh: alex@instansi.ac.id / +62812xxxx">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                                <div>
                                    <label for="language_reviewer_name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Peninjau Bahasa / Terjemahan (Language Reviewer)
                                    </label>
                                    <input id="language_reviewer_name" type="text" name="language_reviewer_name"
                                        value="{{ old('language_reviewer_name', $consent->language_reviewer_name) }}"
                                        class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500"
                                        placeholder="Nama peninjau terjemahan ID/EN (jika ada)">
                                </div>
                                <div>
                                    <label for="intended_user_feedback_status" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Status Pemeriksaan oleh Calon Pengguna (Intended-User Feedback)
                                    </label>
                                    <select id="intended_user_feedback_status" name="intended_user_feedback_status"
                                        class="select select-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500">
                                        <option value="not_yet_tested" {{ old('intended_user_feedback_status', $consent->intended_user_feedback_status ?: 'not_yet_tested') === 'not_yet_tested' ? 'selected' : '' }}>
                                            Belum diuji calon pengguna (Not yet tested)
                                        </option>
                                        <option value="tested" {{ old('intended_user_feedback_status', $consent->intended_user_feedback_status) === 'tested' ? 'selected' : '' }}>
                                            Sudah diperiksa bersama calon pengguna (Tested)
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label for="language_review_notes" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Catatan Verifikasi Makna Terjemahan (Explain-back)
                                    </label>
                                    <textarea id="language_review_notes" name="language_review_notes" rows="2"
                                        class="textarea textarea-bordered w-full text-sm border-slate-200"
                                        placeholder="Catat hasil penjelasan balik makna terjemahan terhadap sumber asli...">{{ old('language_review_notes', $consent->language_review_notes) }}</textarea>
                                </div>
                                <div>
                                    <label for="intended_user_feedback" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                        Catatan Masukan Calon Pengguna (Dicatat Terpisah dari Sign-off)
                                    </label>
                                    <textarea id="intended_user_feedback" name="intended_user_feedback" rows="2"
                                        class="textarea textarea-bordered w-full text-sm border-slate-200"
                                        placeholder="Catat apa yang diperiksa calon pengguna dan bagaimana masukan ditangani...">{{ old('intended_user_feedback', $consent->intended_user_feedback) }}</textarea>
                                </div>
                            </div>

                            {{-- Pratinjau Singkat Blok "Show who checked it" --}}
                            <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-xs text-slate-700 space-y-1">
                                <div class="font-bold text-blue-900">Pratinjau Pernyataan Transparansi Stakeholder ("Show who checked it"):</div>
                                <p class="leading-relaxed">{{ $whoCheckedIt['statement'] }}</p>
                            </div>
                        </div>
                    </section>

                    {{-- Footer Action Bar --}}
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
                        <p class="text-xs text-slate-500 leading-relaxed">
                            {!! __('Perubahan yang disimpan akan berstatus <strong>Draft</strong>. Setelah lengkap 100% tanpa konflik, klik <strong>"Setujui &amp; Aktifkan"</strong> pada panel kiri.') !!}
                        </p>
                        <div class="flex flex-wrap items-center gap-2.5 shrink-0 w-full sm:w-auto justify-end">
                            <button type="button"
                                onclick="if (confirm(@js(__('Reset seluruh isian form AI-Consent dan hapus semua dokumen (Explanatory Statement & Consent Form) yang telah diunggah? Tindakan ini tidak dapat dibatalkan.')))) { document.getElementById('resetConsentForm').submit(); }"
                                class="btn btn-outline btn-error min-h-[44px] px-4 gap-1.5 w-full sm:w-auto normal-case">
                                <svg aria-hidden="true" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span>Reset Form &amp; File</span>
                            </button>
                            <button type="submit" id="saveConsentDraftBtn"
                                class="btn btn-primary min-h-[44px] px-6 gap-2 shrink-0 w-full sm:w-auto">
                                <svg aria-hidden="true" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                                </svg>
                                <span id="saveConsentDraftLabel">Simpan Konfigurasi (Draft)</span>
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Hidden Forms untuk Hapus Dokumen Individual & Reset Form (menghindari nested form) --}}
                <form id="deleteExplanatoryDocForm"
                    action="{{ route('admin.projects.consent.document.delete', [$project, 'explanatory_statement']) }}"
                    method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
                <form id="deleteConsentDocForm"
                    action="{{ route('admin.projects.consent.document.delete', [$project, 'consent_form']) }}"
                    method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
                <form id="resetConsentForm"
                    action="{{ route('admin.projects.consent.reset', $project) }}"
                    method="POST" class="hidden">
                    @csrf
                </form>

            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Loading state on form submit to prevent duplicate submissions
            const form = document.getElementById('consentConfigForm');
            const btn = document.getElementById('saveConsentDraftBtn');
            const label = document.getElementById('saveConsentDraftLabel');
            if (form && btn) {
                form.addEventListener('submit', () => {
                    btn.disabled = true;
                    btn.setAttribute('aria-busy', 'true');
                    if (label) label.textContent = @json(__('Menyimpan...'));
                });
            }

            // Active section highlight in left navigation sidebar
            const navLinks = document.querySelectorAll('.consent-nav-link');
            const sections = Array.from(navLinks)
                .map(link => document.getElementById(link.getAttribute('data-section-link')))
                .filter(Boolean);

            if ('IntersectionObserver' in window && sections.length > 0) {
                const setActive = (id) => {
                    navLinks.forEach(link => {
                        const isMatch = link.getAttribute('data-section-link') === id;
                        link.classList.toggle('bg-blue-50', isMatch);
                        link.classList.toggle('text-blue-700', isMatch);
                        link.classList.toggle('font-semibold', isMatch);
                    });
                };

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            setActive(entry.target.id);
                        }
                    });
                }, { rootMargin: '-20% 0px -65% 0px' });

                sections.forEach(sec => observer.observe(sec));
                setActive(sections[0].id);
            }
        });
    </script>
@endsection
