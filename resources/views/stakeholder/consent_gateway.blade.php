@extends('layouts.public')

@section('content')
    @php
        $whoCheckedIt = $published['who_checked_it'] ?? ($consent ? $consent->whoCheckedItDetails() : null);
        if (is_array($whoCheckedIt)) {
            $whoCheckedIt['statement'] = \App\Models\ProjectConsent::formatWhoCheckedItStatement($whoCheckedIt);
        }
        $openingNotice = trim((string) (
            $published['stakeholder_opening_notice']
            ?? ($published['simplified_summary'] ?? ($consent?->simplified_summary ?? __('CORA adalah agen AI berbasis teks murni untuk wawancara elisitasi kebutuhan. Tidak ada rekaman audio, gambar, atau video.')))
        ));
        $studyTitle = $published['study_title'] ?? ($project->name ?? '-');
        $studyPurpose = $published['study_purpose'] ?? ($project->description ?? '-');
        $allowedTopics = $published['allowed_topics'] ?? null;
        $excludedTopics = $published['excluded_topics'] ?? null;
        $participantCriteria = $published['participant_criteria'] ?? null;
        $duration = $published['estimated_duration_minutes'] ?? null;
        $dataProcessed = $published['data_processed'] ?? __('Pesan teks percakapan wawancara dan penyusunan transkrip (tanpa rekaman audio, video, atau foto).');
        $aiProvider = $published['ai_provider'] ?? 'OpenAI API';
        $aiRetentionNote = $published['ai_provider_retention_note'] ?? null;
        $dataAccessRoles = $published['data_access_roles'] ?? null;
        $storageLocation = $published['storage_location'] ?? '-';
        $retentionPeriod = $published['retention_period'] ?? '-';
        $analysisUsage = $published['analysis_usage_desc'] ?? null;
        $risks = $published['risks'] ?? '-';
        $benefits = $published['benefits'] ?? '-';
        $compensation = $published['compensation'] ?? null;
        $reviewDays = $published['transcript_review_days'] ?? null;
        $withdrawalDays = $published['withdrawal_deadline_days'] ?? null;
        $deletionSla = $published['deletion_sla_days'] ?? null;
        $abandonedDays = $published['abandoned_session_retention_days'] ?? null;
        $anonNote = $published['anonymization_withdrawal_note'] ?? null;
        $picName = $published['pic_name'] ?? ($consent?->pic_name ?? '-');
        $picEmail = $published['pic_email'] ?? ($consent?->pic_email ?? '-');
        $picPhone = $published['pic_phone'] ?? ($consent?->pic_phone ?? '-');
        $altName = $published['alt_contact_name'] ?? ($consent?->alt_contact_name ?? '-');
        $altEmail = $published['alt_contact_email'] ?? ($consent?->alt_contact_email ?? '-');
        $altPhone = $published['alt_contact_phone'] ?? ($consent?->alt_contact_phone ?? null);
        $quotesEnabled = $published['quotes_option_enabled'] ?? ($consent ? (bool) $consent->quotes_option_enabled : true);
        $reuseEnabled = $published['reuse_option_enabled'] ?? ($consent ? (bool) $consent->reuse_option_enabled : true);
        $quotesDesc = ($published['quotes_option_desc'] ?? '') ?: __('Saya mengizinkan kutipan langsung anonim dari jawaban saya digunakan dalam laporan/publikasi penelitian.');
        $reuseDesc = ($published['reuse_option_desc'] ?? '') ?: __('Saya mengizinkan data teranonimisasi digunakan ulang untuk penelitian lanjutan di masa depan.');
    @endphp

    <style>
        .consent-balanced {
            text-wrap: balance;
        }
        #consentGatewayRoot[data-font-size="large"] .consent-prose {
            font-size: 1rem;
            line-height: 1.7;
        }
        #consentGatewayRoot[data-font-size="xlarge"] .consent-prose {
            font-size: 1.125rem;
            line-height: 1.75;
        }
    </style>

    <main id="consentGatewayRoot" data-font-size="normal" class="min-h-screen bg-gradient-to-b from-slate-50 via-blue-50/30 to-slate-50 py-8 sm:py-10">
        <div class="site-container max-w-5xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- HERO HEADER & AT-A-GLANCE TRUST STRIP --}}
            <header class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="h-1.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500"></div>
                <div class="p-6 sm:p-8 space-y-6">
                    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                        <div class="space-y-2.5 max-w-2xl">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
                                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                    </svg>
                                    Pra-Wawancara • AI-Consent Eksplisit
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                    </svg>
                                    Murni Teks • Tanpa Audio/Video
                                </span>
                            </div>

                            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight consent-balanced">
                                Informasi Studi &amp; Persetujuan Wawancara CORA
                            </h1>
                            <p class="text-sm text-slate-600 leading-relaxed">
                                Studi: <strong class="text-slate-900">{{ $studyTitle }}</strong>
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row lg:flex-col items-start lg:items-end gap-2 shrink-0">
                            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                <span class="text-xs font-medium text-slate-500">Kode Sesi</span>
                                <span class="font-mono text-sm font-bold text-blue-700 tracking-wider">{{ $session->session_code }}</span>
                            </div>
                            @if ($consent && ($consent->explanatory_statement_path || $consent->consent_form_path))
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($consent->explanatory_statement_path)
                                        <a href="{{ route('interview.consent.document', [$session, 'explanatory_statement']) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                                            <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                            </svg>
                                            Unduh Explanatory Statement
                                        </a>
                                    @endif
                                    @if ($consent->consent_form_path)
                                        <a href="{{ route('interview.consent.document', [$session, 'consent_form']) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                                            <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                            </svg>
                                            Unduh Consent Form
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- At-a-Glance Summary Metrics --}}
                    @if (! ($consent && ! $published))
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 pt-2 border-t border-slate-100">
                            <div class="p-3.5 rounded-xl bg-slate-50/90 border border-slate-200/70">
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Format Sesi</div>
                                <div class="text-sm font-bold text-slate-900 mt-1">Teks Murni</div>
                                <div class="text-xs text-slate-500 mt-0.5">Tanpa audio/video/foto</div>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50/90 border border-slate-200/70">
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Perkiraan Durasi</div>
                                <div class="text-sm font-bold text-slate-900 mt-1">{{ $duration ? "± {$duration} menit" : '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">Bisa dijeda kapan saja</div>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50/90 border border-slate-200/70">
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Review Transkrip</div>
                                <div class="text-sm font-bold text-slate-900 mt-1">{{ $reviewDays ? "{$reviewDays} hari" : 'Tersedia' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">Koreksi &amp; hapus baris</div>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50/90 border border-slate-200/70">
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Penarikan Data</div>
                                <div class="text-sm font-bold text-slate-900 mt-1">{{ $withdrawalDays ? "{$withdrawalDays} hari" : 'Tersedia' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $deletionSla ? "SLA hapus {$deletionSla} hari" : 'Tanpa sanksi apa pun' }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </header>

            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="leading-relaxed">{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    <ul class="list-disc list-inside space-y-1 text-sm">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($consent && ! $published)
                <div role="alert" class="flex items-start gap-3 p-5 rounded-2xl bg-amber-50 border border-amber-300 text-amber-950 text-sm leading-relaxed">
                    <svg aria-hidden="true" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <div>
                        <strong class="block font-bold mb-1">Penjelasan Persetujuan Belum Ditandatangani Peneliti (ME4)</strong>
                        Versi teks persetujuan untuk studi ini masih menunggu peninjauan dan persetujuan peneliti sebelum dapat ditampilkan. Silakan hubungi peneliti penanggung jawab.
                    </div>
                </div>
            @else
                {{-- SECTION 1: RINGKASAN PEMBUKA & PERAN AKTOR (AU1 & ME1) --}}
                <section aria-labelledby="sec-about-heading" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">1</span>
                        <div>
                            <h2 id="sec-about-heading" class="text-lg font-bold text-slate-900">Tentang Wawancara Berbasis AI Murni Teks Ini</h2>
                            <p class="text-xs text-slate-500">Pahami peran sistem AI, peneliti, serta kendali penuh yang Anda pegang sebelum memulai.</p>
                        </div>
                    </div>

                    {{-- Opening Notice Callout (trimmed cleanly to eliminate leading whitespace) --}}
                    <div class="p-4 sm:p-5 rounded-xl bg-blue-50/70 border border-blue-200/80 border-l-4 border-l-blue-600">
                        <div class="consent-prose text-sm text-slate-800 whitespace-pre-line leading-relaxed">{{ $openingNotice }}</div>
                    </div>

                    {{-- 3 Role Cards with Heroicons --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <article class="p-4 sm:p-5 rounded-xl bg-slate-50/80 border border-slate-200/80 space-y-2.5">
                            <div class="flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <h3 class="text-sm font-bold text-slate-900">Peran CORA (AI)</h3>
                            </div>
                            <p class="consent-prose text-sm text-slate-600 leading-relaxed">
                                Agen AI berbasis <strong class="text-slate-800">teks murni</strong> yang mengajukan pertanyaan elisitasi. <strong class="text-slate-800">Tidak ada rekaman audio, gambar, kamera, maupun video.</strong>
                            </p>
                        </article>

                        <article class="p-4 sm:p-5 rounded-xl bg-slate-50/80 border border-slate-200/80 space-y-2.5">
                            <div class="flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <h3 class="text-sm font-bold text-slate-900">Peran Elicitor / Peneliti</h3>
                            </div>
                            <p class="consent-prose text-sm text-slate-600 leading-relaxed">
                                Merancang studi, meninjau teks persetujuan sebelum rilis, dan bertanggung jawab penuh atas pengelolaan data serta hak peserta.
                            </p>
                        </article>

                        <article class="p-4 sm:p-5 rounded-xl bg-emerald-50/50 border border-emerald-200/80 space-y-2.5">
                            <div class="flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <h3 class="text-sm font-bold text-slate-900">Peran &amp; Hak Anda (Stakeholder)</h3>
                            </div>
                            <p class="consent-prose text-sm text-slate-700 leading-relaxed">
                                Anda memegang kendali penuh: boleh <strong class="text-slate-900">melewati pertanyaan</strong>, <strong class="text-slate-900">menjeda</strong>, <strong class="text-slate-900">berhenti kapan saja</strong>, mengoreksi/menghapus baris transkrip, serta menolak atau menarik izin data tanpa sanksi.
                            </p>
                        </article>
                    </div>

                    {{-- Batasan Topik (Boleh vs Jangan Bagikan) --}}
                    @if ($allowedTopics || $excludedTopics)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                            @if ($allowedTopics)
                                <div class="p-4 sm:p-5 rounded-xl bg-emerald-50/60 border border-emerald-200/90 space-y-2">
                                    <div class="flex items-center gap-2 text-emerald-900">
                                        <svg aria-hidden="true" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="text-xs font-bold uppercase tracking-wider">Topik yang Diizinkan (Ruang Lingkup CORA)</h3>
                                    </div>
                                    <p class="consent-prose text-sm text-emerald-950 leading-relaxed">{{ $allowedTopics }}</p>
                                </div>
                            @endif
                            @if ($excludedTopics)
                                <div class="p-4 sm:p-5 rounded-xl bg-amber-50/75 border border-amber-200/90 space-y-2">
                                    <div class="flex items-center gap-2 text-amber-900">
                                        <svg aria-hidden="true" class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                        </svg>
                                        <h3 class="text-xs font-bold uppercase tracking-wider">Topik yang Dilarang / Jangan Bagikan</h3>
                                    </div>
                                    <p class="consent-prose text-sm text-amber-950 leading-relaxed">{{ $excludedTopics }}</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </section>

                {{-- SECTION 2: DETAIL STUDI & TATA KELOLA DATA (BALANCED 2-COLUMN EQUAL-HEIGHT BENTO) --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                    {{-- Left Card: Informasi Studi (5 poin) --}}
                    <section aria-labelledby="sec-study-heading" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 flex flex-col space-y-4 h-full">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                            <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                            </span>
                            <h2 id="sec-study-heading" class="text-base font-bold text-slate-900">Detail Studi, Risiko &amp; Manfaat</h2>
                        </div>

                        <dl class="divide-y divide-slate-100 space-y-3.5 flex-1">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tujuan Studi</dt>
                                <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">{{ $studyPurpose }}</dd>
                            </div>
                            @if ($participantCriteria)
                                <div class="pt-3.5">
                                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kriteria Peserta</dt>
                                    <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">{{ $participantCriteria }}</dd>
                                </div>
                            @endif
                            <div class="pt-3.5">
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Risiko Realistis</dt>
                                <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">{{ $risks }}</dd>
                            </div>
                            <div class="pt-3.5">
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Manfaat Realistis</dt>
                                <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">{{ $benefits }}</dd>
                            </div>
                            @if ($compensation)
                                <div class="pt-3.5">
                                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kompensasi &amp; Konsekuensi</dt>
                                    <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">{{ $compensation }}</dd>
                                </div>
                            @endif
                        </dl>
                    </section>

                    {{-- Right Card: Tata Kelola Data & AI (5 poin) --}}
                    <section aria-labelledby="sec-data-heading" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 flex flex-col space-y-4 h-full">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </span>
                            <h2 id="sec-data-heading" class="text-base font-bold text-slate-900">Tata Kelola Data &amp; Pemrosesan AI</h2>
                        </div>

                        <dl class="divide-y divide-slate-100 space-y-3.5 flex-1">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Data yang Diproses</dt>
                                <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">{{ $dataProcessed }}</dd>
                            </div>
                            <div class="pt-3.5">
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penyedia Model AI</dt>
                                <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">
                                    <span class="font-semibold">{{ $aiProvider }}</span>
                                    @if ($aiRetentionNote)
                                        <span class="block text-xs text-slate-600 mt-1 leading-relaxed">{{ $aiRetentionNote }}</span>
                                    @endif
                                </dd>
                            </div>
                            <div class="pt-3.5">
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penyimpanan &amp; Masa Simpan</dt>
                                <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">{{ $storageLocation }} ({{ $retentionPeriod }})</dd>
                            </div>
                            @if ($dataAccessRoles)
                                <div class="pt-3.5">
                                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pihak yang Boleh Mengakses Data</dt>
                                    <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">{{ $dataAccessRoles }}</dd>
                                </div>
                            @endif
                            @if ($analysisUsage)
                                <div class="pt-3.5">
                                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Penggunaan untuk Analisis</dt>
                                    <dd class="consent-prose text-sm text-slate-800 mt-1 leading-relaxed">{{ $analysisUsage }}</dd>
                                </div>
                            @endif
                        </dl>
                    </section>
                </div>

                {{-- SECTION 2B: KONTAK PENELITI & TENGGAT SLA (SYMMETRIC 2-COLUMN STRIP) --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                    {{-- Left: Kontak Peneliti & Etik --}}
                    <section aria-labelledby="sec-contacts-heading" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 flex flex-col space-y-4 h-full">
                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                            <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                            </span>
                            <h2 id="sec-contacts-heading" class="text-base font-bold text-slate-900">Kontak Peneliti &amp; Jalur Etik</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 flex-1">
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kontak Peneliti (PIC)</div>
                                <div class="text-sm font-bold text-slate-900">{{ $picName }}</div>
                                <div class="text-xs text-slate-600 break-all">{{ $picEmail }}</div>
                                @if ($picPhone && $picPhone !== '-')
                                    <div class="text-xs text-slate-600">{{ $picPhone }}</div>
                                @endif
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1.5">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kontak Alternatif</div>
                                <div class="text-sm font-bold text-slate-900">{{ $altName }}</div>
                                <div class="text-xs text-slate-600 break-all">{{ $altEmail }}</div>
                                @if ($altPhone)
                                    <div class="text-xs text-slate-600">{{ $altPhone }}</div>
                                @endif
                            </div>
                        </div>
                    </section>

                    {{-- Right: Tenggat Review Transkrip, Penarikan Data & SLA --}}
                    @if ($reviewDays || $withdrawalDays || $deletionSla || $abandonedDays || $anonNote)
                        <section aria-labelledby="sec-deadlines-heading" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 flex flex-col space-y-4 h-full">
                            <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                                    <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <h2 id="sec-deadlines-heading" class="text-base font-bold text-slate-900">Tenggat Review Transkrip, Penarikan Data &amp; SLA</h2>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5 text-xs">
                                @if ($reviewDays)
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <div class="text-[11px] font-semibold text-slate-500">Review Transkrip</div>
                                        <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $reviewDays }} hari</div>
                                    </div>
                                @endif
                                @if ($withdrawalDays)
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <div class="text-[11px] font-semibold text-slate-500">Penarikan Data</div>
                                        <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $withdrawalDays }} hari</div>
                                    </div>
                                @endif
                                @if ($deletionSla)
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <div class="text-[11px] font-semibold text-slate-500">Tenggat Penghapusan (SLA)</div>
                                        <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $deletionSla }} hari</div>
                                    </div>
                                @endif
                                @if ($abandonedDays)
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <div class="text-[11px] font-semibold text-slate-500">Sesi Ditinggalkan</div>
                                        <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $abandonedDays }} hari</div>
                                    </div>
                                @endif
                            </div>

                            @if ($anonNote)
                                <p class="text-xs text-slate-600 leading-relaxed pt-1">{{ $anonNote }}</p>
                            @endif
                        </section>
                    @endif
                </div>

                {{-- SECTION 3: ME4 TRANSPARENCY BLOCK ("SHOW WHO CHECKED IT") --}}
                @if ($whoCheckedIt)
                    <section aria-labelledby="sec-me4-heading" class="bg-indigo-50/60 border border-indigo-200/90 rounded-2xl p-6 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                                    <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                    </svg>
                                </span>
                                <h2 id="sec-me4-heading" class="text-base font-bold text-indigo-950">Transparansi Sumber &amp; Pemeriksa (Siapa yang Memeriksa Versi Ini)</h2>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-white text-indigo-800 border border-indigo-200">
                                Versi {{ $whoCheckedIt['consent_version'] ?? '1.0' }}
                            </span>
                        </div>

                        <p class="consent-prose text-sm text-slate-800 bg-white p-4 rounded-xl border border-indigo-100 leading-relaxed">
                            {{ $whoCheckedIt['statement'] }}
                        </p>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-white/80 border border-indigo-100">
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-indigo-700/80">Dokumen Sumber</div>
                                <div class="font-semibold text-indigo-950 mt-0.5 break-words">{{ $whoCheckedIt['sources_label'] }}</div>
                            </div>
                            <div class="p-3 rounded-xl bg-white/80 border border-indigo-100">
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-indigo-700/80">Model AI Draf</div>
                                <div class="font-semibold text-indigo-950 mt-0.5">{{ $whoCheckedIt['ai_tool'] }} ({{ $whoCheckedIt['ai_model'] }})</div>
                            </div>
                            <div class="p-3 rounded-xl bg-white/80 border border-indigo-100">
                                <div class="text-[11px] font-semibold uppercase tracking-wider text-indigo-700/80">Pemeriksa &amp; Kontak</div>
                                <div class="font-semibold text-indigo-950 mt-0.5 break-words">{{ $whoCheckedIt['reviewer_name'] }} ({{ $whoCheckedIt['reviewer_contact'] }})</div>
                            </div>
                        </div>
                    </section>
                @endif

                {{-- SECTION 4: FORM PERSETUJUAN EKSPLISIT (WAJIB vs OPSIONAL TERPISAH, UNCHECKED BY DEFAULT) --}}
                <section aria-labelledby="sec-consent-heading" class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">2</span>
                        <div>
                            <h2 id="sec-consent-heading" class="text-lg font-bold text-slate-900">Preferensi Komunikasi &amp; Pilihan Persetujuan Anda</h2>
                            <p class="text-xs text-slate-500">Seluruh kotak pilihan tidak dicentang secara bawaan. Izin analisis riset akan Anda putuskan terpisah setelah meninjau transkrip.</p>
                        </div>
                    </div>

                    <form id="acceptConsentForm" action="{{ route('interview.consent.accept', $session) }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Preferensi RE3 (dengan pratinjau ukuran teks langsung) --}}
                        <fieldset class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 sm:p-5 rounded-xl bg-slate-50 border border-slate-200/90">
                            <legend class="sr-only">Preferensi Komunikasi dan Tampilan (RE3)</legend>
                            <div>
                                <label for="preferred_language" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Bahasa Wawancara (RE3)
                                </label>
                                <select id="preferred_language" name="preferred_language" class="select select-bordered select-sm h-11 w-full bg-white text-sm">
                                    <option value="id" {{ app()->getLocale() === 'id' ? 'selected' : '' }}>Bahasa Indonesia</option>
                                    <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                                </select>
                            </div>
                            <div>
                                <label for="preferred_font_size" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                                    Ukuran Teks Tampilan (RE3)
                                </label>
                                <select id="preferred_font_size" name="preferred_font_size" class="select select-bordered select-sm h-11 w-full bg-white text-sm">
                                    <option value="normal" selected>Normal</option>
                                    <option value="large">Besar (Large)</option>
                                    <option value="xlarge">Sangat Besar (Extra Large)</option>
                                </select>
                            </div>
                        </fieldset>

                        {{-- Checkbox Wajib (Unchecked by default) --}}
                        <div class="p-5 rounded-2xl border-2 border-blue-200 bg-blue-50/40 hover:border-blue-300 transition-colors">
                            <label for="mandatory_consent" class="flex items-start gap-3.5 cursor-pointer">
                                <input id="mandatory_consent" type="checkbox" name="mandatory_consent" value="1"
                                    class="checkbox checkbox-primary mt-1 shrink-0" required>
                                <span class="consent-prose text-sm text-slate-800 leading-relaxed">
                                    <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-bold uppercase tracking-wider bg-blue-600 text-white mr-1.5 align-middle">Wajib untuk Memulai</span>
                                    Saya memahami bahwa CORA adalah agen AI murni teks tanpa rekaman audio/video/foto, dan saya bersedia mengikuti wawancara berbasis teks ini serta menyetujui pemrosesan percakapan yang diperlukan untuk menyusun transkrip wawancara.
                                    <em class="block text-xs text-slate-600 mt-1.5 not-italic font-medium">Catatan: Izin analisis riset akan Anda putuskan secara terpisah setelah Anda meninjau, mengoreksi, atau menghapus baris transkrip.</em>
                                </span>
                            </label>
                        </div>

                        {{-- Checkbox Opsional Terpisah (Unchecked by default — menolak TIDAK memblokir wawancara!) --}}
                        @if ($quotesEnabled || $reuseEnabled)
                            <div class="space-y-3">
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Pilihan Opsional Terpisah (Tidak Wajib — Menolak Tidak Menghalangi Wawancara)
                                    </p>
                                </div>

                                @if ($quotesEnabled)
                                    <label for="allow_quotes" class="flex items-start gap-3.5 p-4 rounded-xl border border-slate-200 bg-slate-50/60 hover:bg-slate-50 hover:border-slate-300 transition-colors cursor-pointer">
                                        <input type="hidden" name="allow_quotes" value="0">
                                        <input id="allow_quotes" type="checkbox" name="allow_quotes" value="1" class="checkbox checkbox-primary checkbox-sm mt-1 shrink-0">
                                        <span class="consent-prose text-sm text-slate-700 leading-relaxed">
                                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-200 text-slate-700 mr-1.5">Opsional</span>
                                            <strong class="text-slate-900">Izin Kutipan Langsung Anonim:</strong> {{ $quotesDesc }}
                                        </span>
                                    </label>
                                @endif

                                @if ($reuseEnabled)
                                    <label for="allow_reuse" class="flex items-start gap-3.5 p-4 rounded-xl border border-slate-200 bg-slate-50/60 hover:bg-slate-50 hover:border-slate-300 transition-colors cursor-pointer">
                                        <input type="hidden" name="allow_reuse" value="0">
                                        <input id="allow_reuse" type="checkbox" name="allow_reuse" value="1" class="checkbox checkbox-primary checkbox-sm mt-1 shrink-0">
                                        <span class="consent-prose text-sm text-slate-700 leading-relaxed">
                                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-200 text-slate-700 mr-1.5">Opsional</span>
                                            <strong class="text-slate-900">Izin Penggunaan Ulang Riset Masa Depan:</strong> {{ $reuseDesc }}
                                        </span>
                                    </label>
                                @endif
                            </div>
                        @endif

                        {{-- 3 Tombol Aksi Utama (1 Primary CTA + 2 Clear Secondary/Destructive Actions, min 44px touch targets) --}}
                        <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-5 border-t border-slate-100">
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                                <button type="button" onclick="document.getElementById('askQuestionModal').showModal()"
                                    class="btn btn-outline border-slate-300 text-slate-700 hover:bg-slate-100 hover:border-slate-400 min-h-[44px] px-4 gap-2 normal-case">
                                    <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                                    </svg>
                                    <span>Saya Ingin Bertanya</span>
                                </button>

                                <button type="button" onclick="document.getElementById('declineConsentForm').requestSubmit()"
                                    class="btn btn-outline btn-error min-h-[44px] px-4 gap-2 normal-case">
                                    <svg aria-hidden="true" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    <span>Saya Tidak Bersedia</span>
                                </button>
                            </div>

                            <button type="submit" id="acceptConsentBtn"
                                class="btn btn-primary min-h-[48px] px-6 gap-2 text-sm font-semibold shadow-sm normal-case">
                                <svg aria-hidden="true" class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span id="acceptConsentBtnLabel">Saya Setuju dan Mulai Wawancara</span>
                            </button>
                        </div>
                    </form>

                    {{-- Form Decline Terpisah --}}
                    <form id="declineConsentForm" action="{{ route('interview.consent.decline', $session) }}" method="POST"
                        onsubmit="return confirm(@js(__('Anda dapat menolak tanpa konsekuensi atau sanksi apa pun. Yakin ingin mengakhiri dan tidak mengikuti wawancara?')));"
                        class="hidden">
                        @csrf
                    </form>
                </section>

                {{-- Riwayat Pertanyaan Peserta (bila ada) --}}
                @if ($questions->isNotEmpty())
                    <section aria-labelledby="sec-questions-heading" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 id="sec-questions-heading" class="text-base font-bold text-slate-900">Pertanyaan yang Telah Anda Ajukan</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">{{ $questions->count() }}</span>
                        </div>
                        <div class="space-y-3">
                            @foreach ($questions as $q)
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 text-sm space-y-2">
                                    <div class="font-medium text-slate-900 leading-relaxed">{{ $q->question_text }}</div>
                                    @if ($q->admin_response)
                                        <div class="text-emerald-900 bg-emerald-50 border border-emerald-200 p-3 rounded-lg text-sm leading-relaxed">
                                            <strong>Jawaban Peneliti:</strong> {{ $q->admin_response }}
                                        </div>
                                    @else
                                        <div class="text-xs text-slate-500 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-amber-400 inline-block"></span>
                                            Menunggu tanggapan peneliti (sesi tetap ditahan sampai Anda siap).
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            @endif
        </div>
    </main>

    {{-- Modal [Saya Ingin Bertanya] --}}
    <dialog id="askQuestionModal" class="modal">
        <div class="modal-box max-w-lg rounded-2xl p-6 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <h3 class="font-bold text-lg text-slate-900">Ajukan Pertanyaan Sebelum Memberi Persetujuan</h3>
                <button type="button" aria-label="Tutup" onclick="document.getElementById('askQuestionModal').close()"
                    class="btn btn-ghost btn-xs btn-circle text-slate-500">✕</button>
            </div>
            <p class="text-sm text-slate-600 leading-relaxed">
                Sesi akan tetap ditahan (tidak dimulai) sampai pertanyaan Anda terjawab dan Anda merasa siap. Anda dapat menghubungi langsung <strong class="text-slate-900">{{ $picName }}</strong> ({{ $picEmail }} / {{ $picPhone }}) atau mencatat pertanyaan di bawah ini agar tercatat pada laporan persetujuan peneliti:
            </p>
            <form action="{{ route('interview.consent.question', $session) }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="stage" value="pre_interview">
                <div>
                    <label for="consent_question_text" class="block text-xs font-semibold text-slate-700 mb-1.5">Pertanyaan Anda</label>
                    <textarea id="consent_question_text" name="question_text" rows="3" required
                        class="textarea textarea-bordered w-full text-sm leading-relaxed"
                        placeholder="Tuliskan pertanyaan atau hal yang ingin Anda klarifikasi..."></textarea>
                </div>
                <div class="modal-action mt-2">
                    <button type="button" class="btn btn-ghost min-h-[42px] normal-case" onclick="document.getElementById('askQuestionModal').close()">Batal</button>
                    <button type="submit" class="btn btn-primary min-h-[42px] px-5 normal-case">Kirim Pertanyaan &amp; Tahan Sesi</button>
                </div>
            </form>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // RE3: Live font-size preview right on the Consent Gateway
            const root = document.getElementById('consentGatewayRoot');
            const fontSelect = document.getElementById('preferred_font_size');
            if (root && fontSelect) {
                fontSelect.addEventListener('change', () => {
                    root.setAttribute('data-font-size', fontSelect.value || 'normal');
                });
            }

            // UX Submit Feedback: prevent double submission & show loading state
            const acceptForm = document.getElementById('acceptConsentForm');
            const acceptBtn = document.getElementById('acceptConsentBtn');
            const acceptLabel = document.getElementById('acceptConsentBtnLabel');
            if (acceptForm && acceptBtn) {
                acceptForm.addEventListener('submit', () => {
                    acceptBtn.disabled = true;
                    acceptBtn.setAttribute('aria-busy', 'true');
                    if (acceptLabel) {
                        acceptLabel.textContent = @json(__('Memulai wawancara...'));
                    }
                });
            }
        });
    </script>
@endsection
