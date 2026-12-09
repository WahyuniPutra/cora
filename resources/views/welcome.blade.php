@extends('layouts.public')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';

    $features = $isEn ? [
        [
            'title' => 'Adaptive Text-Only Interviews',
            'desc'  => 'LLM-powered dialogue dynamically adapts to each stakeholder\'s role, context, and responses — strictly text-only with zero audio, camera, or video recording.',
            'tone'  => 'blue',
            'icon'  => 'chat',
        ],
        [
            'title' => 'AI-Consent & ME4 Human Review',
            'desc'  => 'Upload Explanatory Statements & Consent Forms (PDF/DOCX/MD), draft with AI assistance, and require named researcher sign-off before participant release.',
            'tone'  => 'indigo',
            'icon'  => 'shield',
        ],
        [
            'title' => '16-Checkpoint RMAR Gatekeeper',
            'desc'  => 'Structured ethical readiness audit across Reach, Meaning, Authority, and Revision automatically gates ticket distribution until zero blockers remain.',
            'tone'  => 'sky',
            'icon'  => 'clipboard',
        ],
        [
            'title' => 'Full Participant Control & Redaction',
            'desc'  => 'Stakeholders can skip questions, pause with no auto-resume timer, edit or redact transcript lines, download a PDF Receipt, and withdraw data anytime within the SLA.',
            'tone'  => 'emerald',
            'icon'  => 'sliders',
        ],
        [
            'title' => 'Real-Time Antipattern Guard',
            'desc'  => 'Automatic Question Validator detects leading, multi-question, ambiguous, or out-of-scope drafts (False Valid) and repairs them before delivery.',
            'tone'  => 'amber',
            'icon'  => 'check',
        ],
        [
            'title' => 'Consented RAG & SRS Synthesis',
            'desc'  => 'Only transcripts explicitly confirmed and approved for research analysis enter project triangulation, Elicitor PDF Reports, and structured SRS generation.',
            'tone'  => 'slate',
            'icon'  => 'doc',
        ],
    ] : [
        [
            'title' => 'Wawancara AI Adaptif (Murni Teks)',
            'desc'  => 'Dialog berbasis LLM menyesuaikan pertanyaan dengan peran dan konteks tiap narasumber — 100% teks murni tanpa rekaman suara, kamera, foto, maupun video.',
            'tone'  => 'blue',
            'icon'  => 'chat',
        ],
        [
            'title' => 'AI-Consent & Review Manusia (ME4)',
            'desc'  => 'Unggah Explanatory Statement & Consent Form (PDF/DOCX/MD), bantu ekstrak draf dengan AI, lalu wajib ditinjau & di-sign-off peneliti sebelum rilis.',
            'tone'  => 'indigo',
            'icon'  => 'shield',
        ],
        [
            'title' => 'Audit RMAR 16 Checkpoint',
            'desc'  => 'Audit kesiapan etik pada dimensi Reach, Meaning, Authority, dan Revision menjadi gatekeeper otomatis sebelum tiket wawancara dapat diterbitkan.',
            'tone'  => 'sky',
            'icon'  => 'clipboard',
        ],
        [
            'title' => 'Kendali Penuh & Redaksi Peserta',
            'desc'  => 'Peserta bebas melewati pertanyaan, menjeda tanpa auto-resume, mengedit/menghapus baris transkrip, mengunduh Receipt PDF, serta menarik data sesuai SLA.',
            'tone'  => 'emerald',
            'icon'  => 'sliders',
        ],
        [
            'title' => 'Validator Anti-Pola (False Valid)',
            'desc'  => 'Sistem otomatis mencegat draf pertanyaan yang menggiring, ganda, ambigu, atau melanggar batasan topik dan memperbaikinya sebelum tampil di chat.',
            'tone'  => 'amber',
            'icon'  => 'check',
        ],
        [
            'title' => 'RAG Terverifikasi & Sintesis SRS',
            'desc'  => 'Hanya sesi dengan transkrip terkonfirmasi dan izin analisis riset yang masuk ke triangulasi, Laporan Elicitor PDF, dan dokumen spesifikasi SRS.',
            'tone'  => 'slate',
            'icon'  => 'doc',
        ],
    ];

    $workflowSteps = $isEn ? [
        ['num' => '01', 'title' => 'Configure & Gatekeep', 'desc' => 'Elicitor defines project scope, signs off AI-Consent (ME4), and clears all 16 RMAR checkpoints.'],
        ['num' => '02', 'title' => 'Ticket & Informed Consent', 'desc' => 'Stakeholder enters a unique ticket code, fills 5 context dimensions, and grants explicit AI-Consent.'],
        ['num' => '03', 'title' => 'Text Chat & Transcript Review', 'desc' => 'Adaptive text-only interview with Skip/Pause/Stop controls followed by line-by-line editing & redaction.'],
        ['num' => '04', 'title' => 'Receipt, Rights & SRS', 'desc' => 'Participant receives a PDF Receipt with withdrawal code; consented data feeds Elicitor Reports & SRS.'],
    ] : [
        ['num' => '01', 'title' => 'Konfigurasi & Gatekeeper', 'desc' => 'Elicitor menyusun proyek, sign-off AI-Consent (ME4), dan menuntaskan audit 16 checkpoint RMAR.'],
        ['num' => '02', 'title' => 'Tiket & Persetujuan Eksplisit', 'desc' => 'Stakeholder memasukkan kode tiket unik, mengisi 5 dimensi konteks, lalu menyetujui layar AI-Consent.'],
        ['num' => '03', 'title' => 'Wawancara Teks & Review', 'desc' => 'Sesi chat adaptif dengan kontrol Lewati/Jeda/Stop, dilanjutkan edit & hapus baris transkrip.'],
        ['num' => '04', 'title' => 'Receipt, Hak Data & SRS', 'desc' => 'Peserta menerima Receipt PDF berkode sesi; data berizin analisis dirangkum ke Laporan & SRS.'],
    ];

    $toneClasses = [
        'blue'    => 'bg-blue-50 text-blue-700 border-blue-200/80',
        'indigo'  => 'bg-indigo-50 text-indigo-700 border-indigo-200/80',
        'sky'     => 'bg-sky-50 text-sky-700 border-sky-200/80',
        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
        'amber'   => 'bg-amber-50 text-amber-700 border-amber-200/80',
        'slate'   => 'bg-slate-100 text-slate-700 border-slate-200',
    ];
@endphp

<div class="bg-slate-50 text-slate-900">

    {{-- HERO SECTION --}}
    <section class="relative overflow-hidden border-b border-slate-200/80 bg-gradient-to-b from-white via-blue-50/30 to-slate-50">
        {{-- Subtle ambient backdrop --}}
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 right-0 h-96 w-96 rounded-full bg-blue-100/50 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute top-40 -left-24 h-80 w-80 rounded-full bg-indigo-100/40 blur-3xl"></div>

        <div class="site-container max-w-7xl mx-auto px-4 sm:px-6 py-12 lg:py-16 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                {{-- Left: Value Proposition & Primary Actions --}}
                <div class="lg:col-span-7 space-y-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-2 rounded-full border border-blue-200/90 bg-blue-50 px-3.5 py-1 text-xs font-semibold text-blue-700">
                            <svg aria-hidden="true" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            {{ $isEn ? 'Ethical AI Requirements Elicitation · Text-Only' : 'Platform Elisitasi Kebutuhan AI Etis · Murni Teks' }}
                        </span>
                    </div>

                    <div class="space-y-4">
                        <img src="{{ asset('assets/cora.png') }}" alt="CORA — Conversational Oracle for Requirements Analysis"
                            class="h-12 sm:h-14 w-auto object-contain" />
                        <h1 class="text-3xl sm:text-4xl lg:text-[2.65rem] font-bold text-slate-900 tracking-tight leading-[1.15]">
                            {{ $isEn
                                ? 'Structured, Adaptive & Ethical Software Requirements Interviews.'
                                : 'Wawancara Kebutuhan Perangkat Lunak yang Terstruktur, Adaptif & Etis.' }}
                        </h1>
                        <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                            {{ $isEn
                                ? 'CORA helps analysts, researchers, and stakeholders conduct intelligent text-only elicitation interviews backed by explicit AI-Consent, human-reviewed disclosures (ME4), granular transcript control, and automated SRS synthesis.'
                                : 'CORA membantu analis, peneliti, dan narasumber menjalankan wawancara elisitasi murni teks berbasis LLM dengan persetujuan eksplisit AI-Consent, tinjauan manusia (ME4), kontrol transkrip penuh, dan sintesis SRS otomatis.' }}
                        </p>
                    </div>

                    {{-- Primary CTA Group --}}
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="{{ route('stakeholder.login.form') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 min-h-[46px] rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm hover:shadow transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <span>{{ $isEn ? 'Enter as Stakeholder' : 'Masuk Sebagai Stakeholder' }}</span>
                            <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="{{ route('stakeholder.register') }}"
                            class="inline-flex items-center justify-center gap-2 px-5 min-h-[46px] rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 text-sm font-semibold shadow-2xs transition-colors cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <span>{{ $isEn ? 'Register Account' : 'Daftar Akun Baru' }}</span>
                        </a>
                        <a href="{{ route('admin.login.form') }}"
                            class="inline-flex items-center gap-1.5 px-3 min-h-[46px] text-sm font-semibold text-slate-700 hover:text-blue-700 transition-colors cursor-pointer">
                            <span>{{ $isEn ? 'Elicitor / Admin Login' : 'Login Elicitor / Admin' }}</span>
                            <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    </div>

                    {{-- Trust Highlights --}}
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 pt-2 text-xs font-medium text-slate-600">
                        <span class="inline-flex items-center gap-1.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            {{ $isEn ? '100% Text-Only (No Audio/Video)' : '100% Teks Murni (Tanpa Audio/Video)' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            {{ $isEn ? 'Explicit AI-Consent & ME4 Verified' : 'AI-Consent Eksplisit & Terverifikasi ME4' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            {{ $isEn ? 'Edit, Redact & Withdraw Anytime' : 'Edit, Redaksi & Tarik Data Kapan Saja' }}
                        </span>
                    </div>
                </div>

                {{-- Right: Clean Interactive-Style Session Preview Card --}}
                <div class="lg:col-span-5">
                    <div class="bg-white border border-slate-200/90 rounded-2xl shadow-lg shadow-slate-200/60 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-3.5 flex items-center justify-between text-white">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-300 shrink-0"></span>
                                <div class="truncate">
                                    <div class="text-xs font-bold truncate">{{ $isEn ? 'CORA Interview Workspace' : 'Ruang Wawancara CORA' }}</div>
                                    <div class="text-[11px] text-blue-100 truncate">{{ $isEn ? 'Text-Only · AI-Consent Active' : 'Murni Teks · AI-Consent Aktif' }}</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-white/15 border border-white/25 whitespace-nowrap">
                                {{ $isEn ? 'ME4 Verified' : 'Terverifikasi ME4' }}
                            </span>
                        </div>

                        {{-- Mini Control Bar --}}
                        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-2 text-[11px] font-semibold">
                            <div class="flex items-center gap-1.5">
                                <span class="px-2 py-1 rounded-md bg-white border border-slate-200 text-slate-600">{{ $isEn ? 'Skip' : 'Lewati' }}</span>
                                <span class="px-2 py-1 rounded-md bg-amber-50 border border-amber-200 text-amber-800">{{ $isEn ? 'Pause' : 'Jeda' }}</span>
                                <span class="px-2 py-1 rounded-md bg-rose-50 border border-rose-200 text-rose-700">{{ $isEn ? 'Stop' : 'Akhiri' }}</span>
                            </div>
                            <span class="px-2 py-1 rounded-md bg-indigo-50 border border-indigo-200 text-indigo-700">
                                {{ $isEn ? 'My Rights & Contacts' : 'Hak Saya & Kontak' }}
                            </span>
                        </div>

                        {{-- Sample Dialogue Preview --}}
                        <div class="p-5 space-y-3.5 bg-slate-50/40 text-xs sm:text-sm">
                            <div class="flex items-start gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-blue-600 text-white text-[11px] font-bold flex items-center justify-center shrink-0 mt-0.5">AI</span>
                                <div class="bg-white border border-slate-200/90 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-slate-700 leading-relaxed shadow-2xs">
                                    {{ $isEn
                                        ? 'Could you walk me through the main bottleneck you encounter when processing student letter requests today?'
                                        : 'Bisa ceritakan kendala utama yang paling sering Anda hadapi saat memproses pengajuan surat mahasiswa saat ini?' }}
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <div class="bg-blue-600 text-white rounded-2xl rounded-tr-sm px-3.5 py-2.5 max-w-[85%] leading-relaxed shadow-2xs">
                                    {{ $isEn
                                        ? 'Paper forms often pile up awaiting signatures, so students have to visit the desk repeatedly just to check status.'
                                        : 'Formulir kertas sering menumpuk menunggu tanda tangan, sehingga mahasiswa harus bolak-balik ke loket menanyakan status.' }}
                                </div>
                            </div>

                            <div class="p-3 rounded-xl bg-emerald-50/80 border border-emerald-200 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2 text-xs text-emerald-900 font-medium">
                                    <svg aria-hidden="true" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $isEn ? 'Post-chat: Review, Edit & Redact Transcript' : 'Pasca-chat: Review, Edit & Redaksi Transkrip' }}</span>
                                </div>
                                <span class="text-[11px] font-bold text-emerald-700 whitespace-nowrap">PDF Receipt</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- LIVE METRICS STRIP --}}
    <section aria-label="{{ $isEn ? 'Platform Statistics' : 'Statistik Platform' }}" class="site-container max-w-7xl mx-auto px-4 sm:px-6 -mt-6 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm flex items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $isEn ? 'Total Projects' : 'Total Proyek' }}</div>
                    <div class="text-3xl font-bold text-slate-900 tabular-nums">{{ number_format($totalProjects ?? 0) }}</div>
                    <div class="text-xs text-slate-500">{{ $isEn ? 'Elicitation projects managed' : 'Proyek elisitasi dikelola sistem' }}</div>
                </div>
                <span class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0">
                    <svg aria-hidden="true" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                    </svg>
                </span>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm flex items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $isEn ? 'Total Stakeholders' : 'Total Stakeholder' }}</div>
                    <div class="text-3xl font-bold text-slate-900 tabular-nums">{{ number_format($totalStakeholders ?? 0) }}</div>
                    <div class="text-xs text-slate-500">{{ $isEn ? 'Registered interview participants' : 'Partisipan wawancara terdaftar' }}</div>
                </div>
                <span class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center shrink-0">
                    <svg aria-hidden="true" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                </span>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-sm flex items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $isEn ? 'Partner Institutions' : 'Mitra & Institusi' }}</div>
                    <div class="text-3xl font-bold text-slate-900 tabular-nums">{{ number_format($totalInstitutions ?? 0) }}</div>
                    <div class="text-xs text-slate-500">{{ $isEn ? 'Organizations represented' : 'Instansi & mitra terdaftar' }}</div>
                </div>
                <span class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                    <svg aria-hidden="true" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                </span>
            </div>
        </div>
    </section>

    {{-- ROLE PORTAL ACCESS --}}
    <section class="site-container max-w-7xl mx-auto px-4 sm:px-6 py-14">
        <div class="max-w-2xl mb-8 space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                {{ $isEn ? 'Workspace Access' : 'Akses Ruang Kerja' }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                {{ $isEn ? 'Choose Your Role to Get Started' : 'Pilih Peran untuk Memulai' }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                {{ $isEn
                    ? 'Dedicated interfaces tailored for interview participants (Stakeholders) and study administrators (Elicitors).'
                    : 'Antarmuka khusus yang dirancang sesuai kebutuhan narasumber (Stakeholder) dan pengelola studi (Elicitor / Admin).' }}
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Stakeholder Portal Card --}}
            <div class="bg-white border border-slate-200/90 hover:border-blue-300 rounded-2xl p-6 sm:p-7 shadow-xs hover:shadow-md transition-all flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            {{ $isEn ? 'Stakeholder Mode' : 'Mode Stakeholder' }}
                        </span>
                        <a href="{{ route('guide.stakeholder') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-blue-600 hover:text-blue-800 transition-colors">
                            <span>{{ $isEn ? 'Read Guide' : 'Lihat Panduan' }}</span>
                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    </div>

                    <div class="space-y-2">
                        <h3 class="text-xl font-bold text-slate-900">
                            {{ $isEn ? 'Sign In as Stakeholder' : 'Masuk Sebagai Stakeholder' }}
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $isEn
                                ? 'Use your unique project ticket code to review study disclosures, complete the text-only AI interview at your own pace, and manage your transcript & data permissions.'
                                : 'Gunakan kode tiket proyek Anda untuk meninjau lembar persetujuan, mengikuti wawancara AI murni teks secara fleksibel, serta mengelola transkrip & izin data Anda.' }}
                        </p>
                    </div>

                    <ul class="space-y-2 text-sm text-slate-700 pt-1">
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>{{ $isEn ? 'Activate project ticket & fill 5 context dimensions' : 'Aktivasi kode tiket proyek & isi 5 dimensi konteks' }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>{{ $isEn ? 'Explicit AI-Consent gateway & Skip / Pause / Stop controls' : 'Layar AI-Consent eksplisit & kontrol Lewati / Jeda / Stop' }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>{{ $isEn ? 'Edit/redact transcript lines, download PDF Receipt & withdraw anytime' : 'Edit/hapus baris transkrip, unduh Receipt PDF & tarik data' }}</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <a href="{{ route('stakeholder.login.form') }}"
                        class="flex-1 inline-flex items-center justify-center gap-2 px-5 min-h-[44px] rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                        <span>{{ $isEn ? 'Stakeholder Login' : 'Login Stakeholder' }}</span>
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="{{ route('stakeholder.register') }}"
                        class="inline-flex items-center justify-center px-4 min-h-[44px] rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-sm font-semibold transition-colors cursor-pointer">
                        {{ $isEn ? 'Register' : 'Daftar Akun' }}
                    </a>
                </div>
            </div>

            {{-- Elicitor / Admin Portal Card --}}
            <div class="bg-white border border-slate-200/90 hover:border-indigo-300 rounded-2xl p-6 sm:p-7 shadow-xs hover:shadow-md transition-all flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            {{ $isEn ? 'Elicitor / Admin Mode' : 'Mode Elicitor / Admin' }}
                        </span>
                        <a href="{{ route('guide.elicitor') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition-colors">
                            <span>{{ $isEn ? 'Read Guide' : 'Lihat Panduan' }}</span>
                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    </div>

                    <div class="space-y-2">
                        <h3 class="text-xl font-bold text-slate-900">
                            {{ $isEn ? 'Sign In as Elicitor / Admin' : 'Masuk Sebagai Elicitor / Admin' }}
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $isEn
                                ? 'Manage elicitation projects, complete AI-Consent & RMAR ethical sign-offs, issue SMART-goal tickets, monitor LLM usage, process withdrawals, and generate SRS reports.'
                                : 'Kelola proyek elisitasi, selesaikan sign-off AI-Consent & audit RMAR, terbitkan tiket SMART goals, pantau penggunaan LLM, proses penarikan data, dan susun SRS.' }}
                        </p>
                    </div>

                    <ul class="space-y-2 text-sm text-slate-700 pt-1">
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>{{ $isEn ? 'AI-Consent document extractor, ME4 review & 16-checkpoint RMAR' : 'Ekstrak draf AI-Consent, Review ME4 & Audit RMAR 16 checkpoint' }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>{{ $isEn ? 'Real-time interview monitoring, False Valid QA & LLM usage logs' : 'Monitoring wawancara real-time, QA False Valid & penggunaan API LLM' }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg aria-hidden="true" class="w-4 h-4 text-indigo-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>{{ $isEn ? 'Data withdrawal SLA desk, Elicitor Reports & consented SRS export' : 'Manajemen penarikan data, Laporan Elicitor & ekspor SRS berizin' }}</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.login.form') }}"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 min-h-[44px] rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-xs transition-colors cursor-pointer">
                        <span>{{ $isEn ? 'Admin Panel Login' : 'Login Admin Panel' }}</span>
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- CORE CAPABILITIES BENTO GRID --}}
    <section class="border-y border-slate-200/80 bg-white py-14">
        <div class="site-container max-w-7xl mx-auto px-4 sm:px-6 space-y-8">
            <div class="max-w-2xl space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                    {{ $isEn ? 'Platform Capabilities' : 'Keunggulan Platform' }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    {{ $isEn ? 'Smarter Interviews with Built-In Ethical Governance' : 'Wawancara Lebih Cerdas dengan Tata Kelola Etik Terintegrasi' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $isEn
                        ? 'Every interview combines conversational AI adaptability with strict research ethics, transparent disclosure, and participant data sovereignty.'
                        : 'Setiap sesi menggabungkan kecerdasan percakapan AI dengan standar etik riset, transparansi sumber, dan kedaulatan penuh atas data peserta.' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($features as $f)
                    <article class="p-6 rounded-2xl bg-slate-50/70 border border-slate-200/90 hover:bg-white hover:border-blue-200 hover:shadow-sm transition-all space-y-3">
                        <span class="w-10 h-10 rounded-xl border flex items-center justify-center {{ $toneClasses[$f['tone']] }}">
                            @if ($f['icon'] === 'chat')
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                </svg>
                            @elseif ($f['icon'] === 'shield')
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                            @elseif ($f['icon'] === 'clipboard')
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                                </svg>
                            @elseif ($f['icon'] === 'sliders')
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                                </svg>
                            @elseif ($f['icon'] === 'check')
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            @else
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                </svg>
                            @endif
                        </span>
                        <h3 class="text-base font-bold text-slate-900">{{ $f['title'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $f['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS + GUIDE QUICK LINKS --}}
    <section class="site-container max-w-7xl mx-auto px-4 sm:px-6 py-14 space-y-10">
        <div class="max-w-2xl space-y-2">
            <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                {{ $isEn ? 'End-to-End Flow' : 'Alur Kerja Menyeluruh' }}
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                {{ $isEn ? 'How CORA Works from Setup to SRS' : 'Cara Kerja CORA dari Persiapan Hingga SRS' }}
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($workflowSteps as $ws)
                <div class="bg-white border border-slate-200/90 rounded-2xl p-5 shadow-xs space-y-2.5">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-blue-600 text-white text-xs font-bold font-mono">
                        {{ $ws['num'] }}
                    </span>
                    <h3 class="text-base font-bold text-slate-900">{{ $ws['title'] }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $ws['desc'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Help & Official Guide Banner --}}
        <div class="bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-1.5 max-w-2xl">
                <h3 class="text-lg font-bold text-slate-900">
                    {{ $isEn ? 'New to CORA or Need a Ticket Code?' : 'Baru Menggunakan CORA atau Belum Punya Kode Tiket?' }}
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $isEn
                        ? 'Explore our step-by-step official guides for Stakeholders and Elicitors, browse the searchable FAQ, or reach out to your project administrator.'
                        : 'Pelajari buku panduan langkah demi langkah untuk Stakeholder dan Elicitor, cari jawaban cepat di FAQ, atau hubungi admin proyek Anda untuk mendapatkan kode tiket.' }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('guide.stakeholder') }}"
                    class="inline-flex items-center justify-center px-4 min-h-[42px] rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                    {{ $isEn ? 'Stakeholder Guide' : 'Panduan Stakeholder' }}
                </a>
                <a href="{{ route('guide.elicitor') }}"
                    class="inline-flex items-center justify-center px-4 min-h-[42px] rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                    {{ $isEn ? 'Elicitor Guide' : 'Panduan Elicitor' }}
                </a>
                <a href="{{ route('guide.faq') }}"
                    class="inline-flex items-center justify-center px-4 min-h-[42px] rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs sm:text-sm font-semibold transition-colors cursor-pointer">
                    {{ $isEn ? 'FAQ & Solutions' : 'FAQ & Solusi' }}
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
