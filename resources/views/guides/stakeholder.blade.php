@extends('layouts.public')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
    $tocItems = $isEn ? [
        ['id' => 'konsep', 'num' => '01', 'label' => 'Concept & Role'],
        ['id' => 'registrasi', 'num' => '02', 'label' => 'Account Registration'],
        ['id' => 'login', 'num' => '03', 'label' => 'Account Login'],
        ['id' => 'dashboard', 'num' => '04', 'label' => 'Stakeholder Dashboard'],
        ['id' => 'tiket', 'num' => '05', 'label' => 'Ticket Code Activation'],
        ['id' => 'konteks', 'num' => '06', 'label' => '5 Context Dimensions'],
        ['id' => 'ai-consent-gateway', 'num' => '07', 'label' => 'AI-Consent & Transparency'],
        ['id' => 'wawancara', 'num' => '08', 'label' => 'Chat Session & Controls'],
        ['id' => 'review-transkrip', 'num' => '09', 'label' => 'Transcript Review & Choices'],
        ['id' => 'receipt-withdrawal', 'num' => '10', 'label' => 'Receipt & Data Withdrawal'],
        ['id' => 'riwayat', 'num' => '11', 'label' => 'Interview History'],
        ['id' => 'support', 'num' => '12', 'label' => 'Live Support'],
    ] : [
        ['id' => 'konsep', 'num' => '01', 'label' => 'Konsep & Peran'],
        ['id' => 'registrasi', 'num' => '02', 'label' => 'Registrasi Akun'],
        ['id' => 'login', 'num' => '03', 'label' => 'Masuk ke Akun'],
        ['id' => 'dashboard', 'num' => '04', 'label' => 'Dashboard Stakeholder'],
        ['id' => 'tiket', 'num' => '05', 'label' => 'Aktivasi Kode Tiket'],
        ['id' => 'konteks', 'num' => '06', 'label' => '5 Dimensi Konteks'],
        ['id' => 'ai-consent-gateway', 'num' => '07', 'label' => 'Layar AI-Consent'],
        ['id' => 'wawancara', 'num' => '08', 'label' => 'Sesi Chat & Kontrol'],
        ['id' => 'review-transkrip', 'num' => '09', 'label' => 'Review Transkrip & Izin'],
        ['id' => 'receipt-withdrawal', 'num' => '10', 'label' => 'Receipt & Tarik Data'],
        ['id' => 'riwayat', 'num' => '11', 'label' => 'Riwayat Wawancara'],
        ['id' => 'support', 'num' => '12', 'label' => 'Bantuan Langsung'],
    ];

    $journeySteps = $isEn ? [
        ['step' => '1', 'title' => 'Register & Ticket', 'sub' => 'Profile & 5 contexts'],
        ['step' => '2', 'title' => 'AI-Consent Gateway', 'sub' => 'Read & opt in freely'],
        ['step' => '3', 'title' => 'Text Chat & Controls', 'sub' => 'Skip, pause, or stop'],
        ['step' => '4', 'title' => 'Review & Redact', 'sub' => 'Edit lines & permissions'],
        ['step' => '5', 'title' => 'Receipt & Withdraw', 'sub' => 'PDF copy & data rights'],
    ] : [
        ['step' => '1', 'title' => 'Daftar & Tiket', 'sub' => 'Profil & 5 konteks'],
        ['step' => '2', 'title' => 'AI-Consent Gateway', 'sub' => 'Baca & setujui bebas'],
        ['step' => '3', 'title' => 'Chat Teks & Kontrol', 'sub' => 'Skip, jeda, atau stop'],
        ['step' => '4', 'title' => 'Review & Redaksi', 'sub' => 'Edit baris & izin data'],
        ['step' => '5', 'title' => 'Receipt & Tarik Data', 'sub' => 'PDF & hak penarikan'],
    ];
@endphp

<style>
    html { scroll-behavior: smooth; }
    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }
    }
    .guide-toc-link.is-active {
        background-color: #eff6ff;
        color: #1d4ed8;
        font-weight: 600;
    }
</style>

<main class="min-h-screen bg-gradient-to-b from-slate-50 via-blue-50/20 to-slate-50 py-8 lg:py-10">
    <div class="site-container max-w-7xl mx-auto px-4 sm:px-6 space-y-8">

        {{-- HERO HEADER --}}
        <header class="bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
            <div class="h-1.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500"></div>
            <div class="p-6 sm:p-8 space-y-6">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5">
                    <div class="space-y-2.5 max-w-3xl">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
                            <svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                            {{ $isEn ? 'CORA Official Guide Book' : 'Buku Panduan Resmi CORA' }}
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                            {{ $isEn ? 'Stakeholder User Guide' : 'Panduan Penggunaan untuk Stakeholder' }}
                        </h1>
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            {{ $isEn
                                ? 'Step-by-step guide for interviewees covering explicit AI-Consent, strictly text-only chat interviews, in-session controls (Skip/Pause/Stop), transcript editing & redaction, and data withdrawal rights.'
                                : 'Panduan langkah demi langkah bagi narasumber mencakup persetujuan eksplisit AI-Consent, wawancara teks murni, kontrol sesi (Skip/Pause/Stop), edit & redaksi transkrip, serta hak penarikan data.' }}
                        </p>
                    </div>

                    {{-- Segmented Guide Switcher --}}
                    <nav aria-label="Guide Switcher" class="inline-flex flex-wrap items-center gap-1.5 p-1.5 rounded-xl bg-slate-100 border border-slate-200/80 self-start shrink-0">
                        <a href="{{ route('guide.stakeholder') }}" aria-current="page"
                            class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold bg-blue-600 text-white shadow-xs">
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>{{ __('Stakeholder') }}</span>
                        </a>
                        <a href="{{ route('guide.elicitor') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold text-slate-700 hover:bg-white hover:text-slate-900 transition-colors">
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>{{ __('Elicitor / Admin') }}</span>
                        </a>
                        <a href="{{ route('guide.faq') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold text-slate-700 hover:bg-white hover:text-slate-900 transition-colors">
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                            </svg>
                            <span>{{ $isEn ? 'FAQ & Solutions' : 'FAQ & Solusi' }}</span>
                        </a>
                    </nav>
                </div>

                {{-- 5-Step Stakeholder Journey Strip --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5 pt-4 border-t border-slate-100">
                    @foreach ($journeySteps as $js)
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <div class="flex items-center gap-2">
                                <span class="w-5 h-5 rounded-md bg-blue-600 text-white text-[11px] font-bold flex items-center justify-center shrink-0">{{ $js['step'] }}</span>
                                <span class="text-xs font-bold text-slate-900 truncate">{{ $js['title'] }}</span>
                            </div>
                            <div class="text-[11px] text-slate-500 mt-1 pl-7">{{ $js['sub'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </header>

        {{-- WORKSPACE GRID --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- STICKY TOC SIDEBAR --}}
            <aside class="lg:col-span-3 lg:sticky lg:top-24">
                <div class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-xs space-y-3">
                    <h2 class="px-2.5 pt-1 font-bold text-[11px] uppercase tracking-wider text-slate-400">
                        {{ $isEn ? 'Guide Table of Contents' : 'Daftar Isi Panduan' }}
                    </h2>
                    <nav id="guideTocNav" class="space-y-0.5 text-xs font-medium">
                        @foreach ($tocItems as $item)
                            <a href="#{{ $item['id'] }}" data-toc-target="{{ $item['id'] }}"
                                class="guide-toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-slate-600 hover:text-blue-700 hover:bg-blue-50/70 transition-colors">
                                <span class="font-mono text-[10px] text-slate-400 w-4 shrink-0">{{ $item['num'] }}</span>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('stakeholder.register') }}" class="btn btn-sm btn-primary w-full min-h-[44px] normal-case gap-1.5">
                            <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                            </svg>
                            <span>{{ $isEn ? 'Register Now' : 'Daftar Sekarang' }}</span>
                        </a>
                    </div>
                </div>
            </aside>

            {{-- MAIN CONTENT --}}
            <div class="lg:col-span-9 space-y-6">

                @if ($isEn)
                    {{-- ENGLISH VERSION --}}

                    {{-- 01 Concept --}}
                    <section id="konsep" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">01</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Concept &amp; Role of Stakeholders in CORA</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            In software development, <strong>Stakeholders</strong> (interviewees) are the people who best understand real workflows, daily requirements, and field obstacles. On CORA, you do not need to attend rigid face-to-face meetings — you engage in a conversational, text-only dialogue with an adaptive <strong>Digital AI Assistant</strong> while keeping full control over your answers and consent.
                        </p>
                        <div class="grid sm:grid-cols-3 gap-3.5 pt-1">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <span class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <div class="font-bold text-slate-900 text-sm">Flexible Timing</div>
                                <p class="text-xs text-slate-600 leading-relaxed">Participate 24/7 anytime during the active project ticket window, and pause whenever needed.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                    </svg>
                                </span>
                                <div class="font-bold text-slate-900 text-sm">Conversational Tone</div>
                                <p class="text-xs text-slate-600 leading-relaxed">Simply tell your daily workflow stories in plain words without worrying about technical jargon.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <span class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                    </svg>
                                </span>
                                <div class="font-bold text-slate-900 text-sm">Safe &amp; Confidential</div>
                                <p class="text-xs text-slate-600 leading-relaxed">Text-only interviews with explicit consent, line-by-line redaction, and authorized researcher access only.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 02 Registration --}}
                    <section id="registrasi" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">02</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">New Stakeholder Account Registration (Internal Layer)</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Before starting your first interview, create a stakeholder account. Your demographic profile forms the <em>Internal Layer</em> of your persona so the AI assistant can adapt its tone and formality to your context.
                        </p>
                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-5 space-y-3">
                            <h3 class="font-bold text-xs uppercase tracking-wider text-blue-700">Registration Steps</h3>
                            <ol class="list-decimal pl-5 space-y-2 text-sm text-slate-700 leading-relaxed">
                                <li>Open CORA and click <strong>Register</strong> or <strong>Log in as Stakeholder</strong> on the homepage.</li>
                                <li>Select <strong>Register here</strong> at the bottom of the login form.</li>
                                <li>Enter your basic account details: <strong>Full Name</strong>, <strong>Email Address</strong>, and <strong>Password</strong> (minimum 8 characters).</li>
                                <li>Complete your demographic profile:
                                    <ul class="list-disc pl-5 mt-1.5 space-y-1 text-slate-600">
                                        <li><strong>Institution / Partner:</strong> Your workplace/organization (e.g., <em>Academic Bureau, Faculty Office, Elementary School</em>).</li>
                                        <li><strong>Job Title / Role:</strong> Your professional position (e.g., <em>Admin Staff, Teacher, Department Head</em>).</li>
                                        <li><strong>Date of Birth &amp; Gender</strong>.</li>
                                        <li><strong>Latest Education:</strong> Formal education level.</li>
                                        <li><strong>Employment Status, Geographic Location, &amp; Family Environment</strong>.</li>
                                    </ul>
                                </li>
                                <li>Click <strong>Register Account</strong> to finish setup.</li>
                            </ol>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-sm text-blue-950 leading-relaxed">
                            <svg aria-hidden="true" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            <span><strong>Data Privacy Guarantee:</strong> All demographic details you provide are kept confidential and used solely to personalize the interview dialogue.</span>
                        </div>
                    </section>

                    {{-- 03 Login --}}
                    <section id="login" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">03</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Account Login (Stakeholder Login)</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Once registered, sign back in anytime to resume paused sessions, review transcripts, or download receipts:
                        </p>
                        <ol class="space-y-2.5 text-sm text-slate-700 leading-relaxed">
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                <span>Go to the CORA homepage and click <strong>Stakeholder Login</strong>.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                <span>Enter your registered <strong>Email Address</strong> and <strong>Password</strong>.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                <span>Optionally check <em>Remember Me</em> if you are on a trusted personal device.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                <span>Click <strong>Log In</strong> to open your Stakeholder Dashboard.</span>
                            </li>
                        </ol>
                    </section>

                    {{-- 04 Dashboard --}}
                    <section id="dashboard" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">04</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Exploring the Stakeholder Dashboard</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            The Stakeholder Dashboard is your personal hub after logging in. From here you can access:
                        </p>
                        <div class="grid sm:grid-cols-3 gap-3.5">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <div class="flex items-center gap-2 font-bold text-slate-900 text-sm">
                                    <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                    </svg>
                                    <span>Session Statistics</span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">Overview of your Total Interviews, Ongoing Sessions, and Completed Sessions.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <div class="flex items-center gap-2 font-bold text-slate-900 text-sm">
                                    <svg aria-hidden="true" class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" />
                                    </svg>
                                    <span>Join New Project</span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">Quick action button at the top to activate a new interview ticket code.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <div class="flex items-center gap-2 font-bold text-slate-900 text-sm">
                                    <svg aria-hidden="true" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                    </svg>
                                    <span>Project History</span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">Cards displaying project name, assigned role, session status, and Continue / Review / Receipt actions.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 05 & 06 Ticket & 5 Dimensions Context --}}
                    <section id="tiket" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-5">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">05</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Joining a Project &amp; Filling the 5 Context Dimensions</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            To join an interview, enter the unique <strong>Interview Ticket Code</strong> (e.g., <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">M6QMYASXKZ</code>) sent by the Elicitor via email or official invitation.
                        </p>

                        <div id="konteks" class="scroll-mt-24 bg-slate-50 border border-slate-200/80 rounded-xl p-5 space-y-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                    <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm sm:text-base">Initial 5 Context Dimensions (External Layer)</h3>
                                    <p class="text-xs text-slate-500">Helps CORA understand your work context before the dialogue begins.</p>
                                </div>
                            </div>

                            <div class="space-y-3 text-sm">
                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-1.5">
                                    <div class="font-bold text-slate-900">1. Role &amp; Daily Routine Story (Required)</div>
                                    <p class="text-xs text-slate-600 leading-relaxed">Describe your typical day-to-day workflow.</p>
                                    <div class="text-xs bg-slate-50 border border-slate-200/70 px-3 py-2 rounded-lg text-slate-700 italic">
                                        Example: "I am a 4th grade teacher. Every day I teach 32 students, record daily attendance, and grade assignments."
                                    </div>
                                </div>

                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-1.5">
                                    <div class="font-bold text-slate-900">2. Current Pain Points &amp; Challenges (Required)</div>
                                    <p class="text-xs text-slate-600 leading-relaxed">Describe bottlenecks that slow down your work or cause errors.</p>
                                    <div class="text-xs bg-slate-50 border border-slate-200/70 px-3 py-2 rounded-lg text-slate-700 italic">
                                        Example: "Frequent mistakes when calculating averages manually. Physical grade books get damaged or left behind."
                                    </div>
                                </div>

                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-1.5">
                                    <div class="font-bold text-slate-900">3. Expectations for the New System / Goals (Required)</div>
                                    <p class="text-xs text-slate-600 leading-relaxed">Features and outcomes you want from the new application.</p>
                                    <div class="text-xs bg-slate-50 border border-slate-200/70 px-3 py-2 rounded-lg text-slate-700 italic">
                                        Example: "I want a mobile-friendly web app that calculates class ranks automatically and prints report cards in 1 click."
                                    </div>
                                </div>

                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-2">
                                    <div class="font-bold text-slate-900">4. Tech Proficiency Level (Required selection)</div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs text-slate-700">
                                        <div class="p-2.5 border border-slate-200 rounded-lg bg-slate-50"><strong class="text-slate-900">Low:</strong> Beginner / prefers simple step-by-step guidance.</div>
                                        <div class="p-2.5 border border-slate-200 rounded-lg bg-slate-50"><strong class="text-slate-900">Moderate:</strong> Familiar with WhatsApp, Word, email.</div>
                                        <div class="p-2.5 border border-slate-200 rounded-lg bg-slate-50"><strong class="text-slate-900">High:</strong> Experienced with web &amp; cloud tools.</div>
                                    </div>
                                </div>

                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-1.5">
                                    <div class="font-bold text-slate-900">5. Main Motivation (Required)</div>
                                    <div class="text-xs bg-slate-50 border border-slate-200/70 px-3 py-2 rounded-lg text-slate-700 italic">
                                        Example: "So grading finishes faster, giving me more time to focus on mentoring students."
                                    </div>
                                </div>
                            </div>

                            <p class="text-xs text-slate-600 leading-relaxed pt-1">
                                After completing all 5 points, click <strong>Start Interview</strong> — CORA will open the <strong>AI-Consent Gateway</strong> first before any chat message is processed.
                            </p>
                        </div>
                    </section>

                    {{-- 07 AI-Consent Gateway --}}
                    <section id="ai-consent-gateway" class="scroll-mt-24 bg-white border-2 border-indigo-200 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white text-sm font-bold flex items-center justify-center shrink-0 mt-0.5">07</span>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Pre-Interview • Explicit Informed Consent</span>
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900">AI-Consent Gateway &amp; Source Transparency</h2>
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Before the chat room opens, CORA presents the human-reviewed <strong>AI-Consent Gateway</strong> so you can review your rights, privacy boundaries, and official study documents with zero pressure:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-slate-900 block">Strictly Text-Only &amp; Clear Boundaries</strong>
                                <p class="text-slate-600">CORA is a <strong>text-only</strong> AI interview — there is <strong>no audio, voice, photo, camera, or video recording</strong>. Review permitted vs. excluded topics (do not share National ID, home address, passwords, health, or financial details) and download the official <em>Explanatory Statement</em> &amp; <em>Consent Form</em>.</p>
                            </div>
                            <div class="p-4 bg-indigo-50/70 border border-indigo-200 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-indigo-950 block">"Show Who Checked It" (ME4) &amp; Preferences (RE3)</strong>
                                <p class="text-indigo-900/90">See the exact source documents, AI model, and named researcher who reviewed the consent wording (noting that live AI replies during chat are generated automatically). Switch your <strong>Language (ID/EN)</strong> and <strong>Display Font Size</strong> with live preview.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-slate-900 block">Separated Mandatory vs. Optional Checkboxes</strong>
                                <p class="text-slate-600">Every checkbox starts unchecked. Only basic text-interview consent is required to proceed; declining optional <em>Anonymous Quoting</em> or <em>Future Research Reuse</em> <strong>never</strong> blocks you from participating.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-slate-900 block">Three Pressure-Free Actions</strong>
                                <p class="text-slate-600">Choose <strong>I Agree and Begin Interview</strong>, click <strong>I Have a Question</strong> (holds the session while routing your question to the researcher), or click <strong>I Decline</strong> to exit cleanly with zero penalty.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 08 Interview Session & Controls --}}
                    <section id="wawancara" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-5">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">08</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Conducting Interviews, In-Session Controls &amp; Tips</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            The Interview Room works like a clean text messenger. AI messages appear on the left and your answers on the right. You stay in full control at every turn via the persistent <strong>Action Bar</strong> above the chat (or by typing natural commands):
                        </p>

                        <div id="kontrol-sesi" class="scroll-mt-24 grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1 leading-relaxed">
                                <strong class="text-slate-900 block">Skip Question (<code class="text-xs px-1 py-0.5 bg-white border border-slate-200 rounded">skip</code> / <code class="text-xs px-1 py-0.5 bg-white border border-slate-200 rounded">lewati</code>)</strong>
                                <p class="text-slate-600">Skip any question you prefer not to answer; CORA immediately moves to the next topic without pressure.</p>
                            </div>
                            <div class="p-4 bg-amber-50/70 border border-amber-200 rounded-xl space-y-1 leading-relaxed">
                                <strong class="text-amber-950 block">Pause Interview (<code class="text-xs px-1 py-0.5 bg-white border border-amber-200 rounded">pause</code> / <code class="text-xs px-1 py-0.5 bg-white border border-amber-200 rounded">jeda</code>)</strong>
                                <p class="text-amber-900/90">Freezes chat input immediately with <strong>no auto-resume timer</strong>. Resumes only after you explicitly confirm readiness.</p>
                            </div>
                            <div class="p-4 bg-rose-50/70 border border-rose-200 rounded-xl space-y-1 leading-relaxed">
                                <strong class="text-rose-950 block">End Interview / Stop (<code class="text-xs px-1 py-0.5 bg-white border border-rose-200 rounded">stop</code> / <code class="text-xs px-1 py-0.5 bg-white border border-rose-200 rounded">akhiri</code>)</strong>
                                <p class="text-rose-900/90">Ends the session immediately, holds your data (<code class="text-xs px-1 py-0.5 bg-white border border-rose-200 rounded">held</code>), and opens Transcript Review.</p>
                            </div>
                            <div class="p-4 bg-blue-50/70 border border-blue-200 rounded-xl space-y-1 leading-relaxed">
                                <strong class="text-blue-950 block">My Rights &amp; Contacts + Delete Last Answer</strong>
                                <p class="text-blue-900/90">Type <code class="text-xs px-1 py-0.5 bg-white border border-blue-200 rounded">delete my last answer</code> to redact your previous reply immediately, or open <strong>My Rights &amp; Contacts</strong> anytime to view your Session Code, contacts, topic boundaries, change text size/language, or message the researcher. For policy questions outside official documents, CORA directs you to the named researcher instead of guessing.</p>
                            </div>
                        </div>

                        <div class="border border-blue-200 bg-blue-50/40 rounded-xl p-5 space-y-3">
                            <div class="flex items-center gap-2 font-bold text-blue-950 text-xs uppercase tracking-wider">
                                <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                                </svg>
                                <span>Tips for Effective Answers</span>
                            </div>
                            <div class="grid sm:grid-cols-2 gap-3 text-sm text-slate-700 leading-relaxed">
                                <div class="bg-white p-3.5 rounded-xl border border-blue-100">
                                    <strong class="text-slate-900 block mb-0.5">Be Honest &amp; Open</strong>
                                    Freely describe real day-to-day challenges without hesitation.
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-blue-100">
                                    <strong class="text-slate-900 block mb-0.5">Explain Sequentially</strong>
                                    Walk through work procedures step-by-step from start to finish.
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-blue-100">
                                    <strong class="text-slate-900 block mb-0.5">Give Concrete Examples</strong>
                                    Specific real incidents (e.g., misplaced forms) make requirements crystal clear.
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-blue-100">
                                    <strong class="text-slate-900 block mb-0.5">Clarify When Needed</strong>
                                    If the AI misinterprets your point, simply correct it in your next reply.
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- 09 AoC & Transcript Review --}}
                    <section id="review-transkrip" class="scroll-mt-24 bg-white border-2 border-emerald-200 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div id="aoc" class="scroll-mt-24 flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-emerald-600 text-white text-sm font-bold flex items-center justify-center shrink-0 mt-0.5">09</span>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Post-Interview • Granular Review &amp; Separate Permissions</span>
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Summary (AoC), Transcript Editing &amp; Separate Data Choices</h2>
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Once all goals are covered, CORA shows a needs summary (<strong>AoC</strong>) with a green action banner <strong>Proceed to Review, Edit &amp; Redact Transcript</strong> (also reachable anytime via <strong>End Interview (Stop)</strong>). Your data stays on hold until you review it:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-slate-900 block">1. Edit Text or Redact Any Line</strong>
                                <p class="text-slate-600">On the Transcript Review page, click <strong>Correct Text</strong> on any reply to fix wording/typos, or click <strong>Exclude / Redact</strong> to remove sensitive lines. Redacted text is <strong>never</strong> copied into your Receipt, the Elicitor Report, or Analysis Exports.</p>
                            </div>
                            <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-emerald-950 block">2. Strictly Separate Decisions</strong>
                                <p class="text-emerald-900"><strong>Confirming your transcript copy</strong> is strictly separated from <strong>authorizing research analysis</strong>. You may confirm your personal copy while leaving research analysis declined, and independently choose preferences for <strong>follow-up interviews</strong>, anonymous quoting, or future reuse.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 10 Participant Receipt & Data Withdrawal --}}
                    <section id="receipt-withdrawal" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">10</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Participant Receipt (PDF) &amp; Data Withdrawal Rights</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            After saving your review decisions, CORA issues a <strong>Participant Receipt</strong> (viewable online and downloadable as a <strong>PDF</strong>) containing your unique <strong>Session Code</strong> (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">CORA-XXXXXXXX</code>), your corrected transcript (without redacted lines), saved permission choices, ME4 reviewer disclosure, and withdrawal deadline.
                        </p>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-sm text-amber-950 leading-relaxed">
                            <svg aria-hidden="true" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <span><strong>How to Withdraw Your Data:</strong> Within the project's withdrawal window (e.g., 14 days after transcript confirmation), request withdrawal via the built-in web button on your Receipt/Review page, or send your unique Session Code (<code class="px-1 py-0.5 rounded bg-white border border-amber-200 text-xs">CORA-XXXXXXXX</code>) via email or phone/WhatsApp to the named researcher. Your session is blocked from analysis immediately and deleted within the Deletion SLA.</span>
                        </div>
                    </section>

                    {{-- 11 & 12 History & Live Support --}}
                    <section id="riwayat" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">11</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Interview Session History &amp; Live Support Service</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Revisit all your past sessions, transcripts, and downloadable Participant Receipts anytime via <strong>My Interviews</strong> in the top navigation bar.
                        </p>
                        <div id="support" class="scroll-mt-24 p-4 bg-blue-50/60 border border-blue-200 rounded-xl flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                                </svg>
                            </span>
                            <div class="space-y-1 text-sm">
                                <strong class="text-blue-950 block">Live Support Chat</strong>
                                <p class="text-slate-700 leading-relaxed">If you run into technical issues (such as an invalid ticket code or connection drop), click the floating blue support button at the bottom-right corner to chat directly with helpdesk administrators.</p>
                            </div>
                        </div>
                    </section>

                @else
                    {{-- INDONESIAN VERSION --}}

                    {{-- 01 Konsep --}}
                    <section id="konsep" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">01</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Konsep &amp; Peran Stakeholder dalam Sistem CORA</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Dalam pengembangan perangkat lunak, <strong>Stakeholder</strong> (narasumber) adalah pihak yang paling memahami alur kerja, kebutuhan, dan kendala nyata di lapangan. Di CORA, Anda tidak perlu mengikuti wawancara tatap muka yang kaku — Anda berdialog santai secara murni teks bersama <strong>Asisten Digital AI</strong> yang adaptif, sambil tetap memegang kendali penuh atas jawaban dan izin data Anda.
                        </p>
                        <div class="grid sm:grid-cols-3 gap-3.5 pt-1">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <span class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <div class="font-bold text-slate-900 text-sm">Waktu Fleksibel</div>
                                <p class="text-xs text-slate-600 leading-relaxed">Dapat diikuti kapan saja 24/7 selama masa aktif tiket proyek, dan bisa dijeda kapan pun dibutuhkan.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <span class="w-9 h-9 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                    </svg>
                                </span>
                                <div class="font-bold text-slate-900 text-sm">Bahasa Santai</div>
                                <p class="text-xs text-slate-600 leading-relaxed">Cukup bercerita apa adanya mengenai rutinitas kerja Anda tanpa istilah teknis yang rumit.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <span class="w-9 h-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                    <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                    </svg>
                                </span>
                                <div class="font-bold text-slate-900 text-sm">Aman &amp; Terjaga</div>
                                <p class="text-xs text-slate-600 leading-relaxed">Wawancara murni teks dengan persetujuan eksplisit, hapus/redaksi per baris, dan akses peneliti berwenang.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 02 Registrasi Akun --}}
                    <section id="registrasi" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">02</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Registrasi Akun Stakeholder Baru (Internal Layer)</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Sebelum memulai wawancara pertama kali, buat akun stakeholder terlebih dahulu. Data profil demografi membentuk <em>Internal Layer</em> persona agar asisten AI dapat menyesuaikan gaya bahasa dan tingkat formalitas dialog.
                        </p>
                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-5 space-y-3">
                            <h3 class="font-bold text-xs uppercase tracking-wider text-blue-700">Langkah-langkah Registrasi</h3>
                            <ol class="list-decimal pl-5 space-y-2 text-sm text-slate-700 leading-relaxed">
                                <li>Buka halaman web resmi CORA lalu klik <strong>Daftar</strong> atau <strong>Masuk Sebagai Stakeholder</strong> di beranda.</li>
                                <li>Pilih menu <strong>Daftar di sini</strong> pada bagian bawah formulir login.</li>
                                <li>Isi informasi akun dasar: <strong>Nama Lengkap</strong>, <strong>Alamat Email</strong>, dan <strong>Password</strong> (minimal 8 karakter).</li>
                                <li>Lengkapi data profil demografi:
                                    <ul class="list-disc pl-5 mt-1.5 space-y-1 text-slate-600">
                                        <li><strong>Institusi / Mitra:</strong> Nama instansi tempat Anda bekerja (contoh: <em>Biro Akademik, Fakultas, Sekolah SD</em>).</li>
                                        <li><strong>Pekerjaan / Jabatan:</strong> Peran kerja Anda (contoh: <em>Staf Administrasi, Guru Kelas, Kepala Dinas</em>).</li>
                                        <li><strong>Tanggal Lahir &amp; Jenis Kelamin</strong>.</li>
                                        <li><strong>Pendidikan Terakhir:</strong> Tingkat pendidikan formal.</li>
                                        <li><strong>Status Pekerjaan, Lokasi Geografis, &amp; Lingkungan Keluarga</strong>.</li>
                                    </ul>
                                </li>
                                <li>Klik tombol biru <strong>Daftar Akun</strong> untuk menyelesaikan pendaftaran.</li>
                            </ol>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-sm text-blue-950 leading-relaxed">
                            <svg aria-hidden="true" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            <span><strong>Jaminan Privasi Data:</strong> Seluruh data demografis yang Anda masukkan dijaga kerahasiaannya dan hanya digunakan oleh AI untuk mempersonalisasi alur dialog wawancara.</span>
                        </div>
                    </section>

                    {{-- 03 Login --}}
                    <section id="login" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">03</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Masuk ke Akun (Login Stakeholder)</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Setelah berhasil mendaftar, Anda bisa masuk kembali kapan saja untuk melanjutkan sesi yang dijeda, meninjau transkrip, atau mengunduh bukti partisipasi:
                        </p>
                        <ol class="space-y-2.5 text-sm text-slate-700 leading-relaxed">
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                <span>Buka halaman utama CORA lalu klik tombol <strong>Login Stakeholder</strong>.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                <span>Masukkan <strong>Alamat Email</strong> dan <strong>Password</strong> yang telah didaftarkan.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                <span>Centang <em>Ingat Saya</em> jika Anda menggunakan perangkat pribadi.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                                <span>Klik <strong>Masuk ke Sistem</strong> untuk membuka Dashboard Stakeholder.</span>
                            </li>
                        </ol>
                    </section>

                    {{-- 04 Dashboard --}}
                    <section id="dashboard" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">04</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Mengenal &amp; Menjelajahi Dashboard Stakeholder</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Dashboard Stakeholder adalah pusat kendali pribadi Anda setelah masuk ke sistem. Pada halaman ini tersedia:
                        </p>
                        <div class="grid sm:grid-cols-3 gap-3.5">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <div class="flex items-center gap-2 font-bold text-slate-900 text-sm">
                                    <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                                    </svg>
                                    <span>Statistik Sesi</span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">Menampilkan jumlah Total Wawancara, Sesi Berlangsung, dan Sesi Selesai.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <div class="flex items-center gap-2 font-bold text-slate-900 text-sm">
                                    <svg aria-hidden="true" class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" />
                                    </svg>
                                    <span>Gabung Proyek Baru</span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">Tombol cepat di bagian atas untuk mengaktifkan kode tiket wawancara baru.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <div class="flex items-center gap-2 font-bold text-slate-900 text-sm">
                                    <svg aria-hidden="true" class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                    </svg>
                                    <span>Riwayat Proyek</span>
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">Kartu proyek lengkap dengan nama proyek, peran, status sesi, serta tombol Lanjutkan / Review / Receipt.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 05 & 06 Tiket & 5 Dimensi Konteks --}}
                    <section id="tiket" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-5">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">05</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Bergabung ke Proyek &amp; Mengisi 5 Dimensi Konteks</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Untuk mengikuti wawancara, masukkan <strong>Kode Tiket Wawancara</strong> unik (contoh: <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">M6QMYASXKZ</code>) yang diberikan oleh Elicitor melalui email atau undangan resmi.
                        </p>

                        <div id="konteks" class="scroll-mt-24 bg-slate-50 border border-slate-200/80 rounded-xl p-5 space-y-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                                    <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm sm:text-base">Formulir 5 Dimensi Konteks Awal (External Layer)</h3>
                                    <p class="text-xs text-slate-500">Membantu CORA memahami lingkungan kerja dan kendala Anda sebelum percakapan dimulai.</p>
                                </div>
                            </div>

                            <div class="space-y-3 text-sm">
                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-1.5">
                                    <div class="font-bold text-slate-900">1. Peran &amp; Cerita Rutinitas Harian (Wajib)</div>
                                    <p class="text-xs text-slate-600 leading-relaxed">Ceritakan alur kerja yang biasa Anda lakukan sehari-hari.</p>
                                    <div class="text-xs bg-slate-50 border border-slate-200/70 px-3 py-2 rounded-lg text-slate-700 italic">
                                        Contoh: "Saya guru wali kelas IV SD. Setiap hari saya mengajar, merekap absensi 32 murid, dan mengoreksi tugas harian."
                                    </div>
                                </div>

                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-1.5">
                                    <div class="font-bold text-slate-900">2. Kendala &amp; Masalah Saat Ini / Pain Points (Wajib)</div>
                                    <p class="text-xs text-slate-600 leading-relaxed">Tuliskan hal-hal yang memperlambat pekerjaan atau sering menimbulkan kesalahan.</p>
                                    <div class="text-xs bg-slate-50 border border-slate-200/70 px-3 py-2 rounded-lg text-slate-700 italic">
                                        Contoh: "Sering salah saat menghitung nilai rata-rata manual. Buku nilai fisik rawan rusak atau tertinggal."
                                    </div>
                                </div>

                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-1.5">
                                    <div class="font-bold text-slate-900">3. Harapan untuk Aplikasi Baru / Goals (Wajib)</div>
                                    <p class="text-xs text-slate-600 leading-relaxed">Fitur dan kemudahan yang Anda harapkan hadir di sistem baru.</p>
                                    <div class="text-xs bg-slate-50 border border-slate-200/70 px-3 py-2 rounded-lg text-slate-700 italic">
                                        Contoh: "Saya ingin aplikasi web yang bisa diakses di HP, otomatis menghitung peringkat kelas, dan cetak rapor 1 klik."
                                    </div>
                                </div>

                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-2">
                                    <div class="font-bold text-slate-900">4. Tingkat Penguasaan Teknologi (Wajib dipilih)</div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs text-slate-700">
                                        <div class="p-2.5 border border-slate-200 rounded-lg bg-slate-50"><strong class="text-slate-900">Rendah:</strong> Pemula / butuh panduan sederhana.</div>
                                        <div class="p-2.5 border border-slate-200 rounded-lg bg-slate-50"><strong class="text-slate-900">Menengah:</strong> Terbiasa WA, Word, email.</div>
                                        <div class="p-2.5 border border-slate-200 rounded-lg bg-slate-50"><strong class="text-slate-900">Tinggi:</strong> Mahir sistem informasi &amp; cloud.</div>
                                    </div>
                                </div>

                                <div class="p-3.5 bg-white rounded-xl border border-slate-200/90 space-y-1.5">
                                    <div class="font-bold text-slate-900">5. Motivasi Utama (Wajib)</div>
                                    <div class="text-xs bg-slate-50 border border-slate-200/70 px-3 py-2 rounded-lg text-slate-700 italic">
                                        Contoh: "Agar pekerjaan rekap selesai cepat sehingga saya punya lebih banyak waktu membimbing murid."
                                    </div>
                                </div>
                            </div>

                            <p class="text-xs text-slate-600 leading-relaxed pt-1">
                                Setelah mengisi 5 poin di atas, klik <strong>Mulai Wawancara</strong> — CORA akan menampilkan <strong>Layar AI-Consent Gateway</strong> terlebih dahulu sebelum percakapan dimulai.
                            </p>
                        </div>
                    </section>

                    {{-- 07 Layar AI-Consent Gateway --}}
                    <section id="ai-consent-gateway" class="scroll-mt-24 bg-white border-2 border-indigo-200 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white text-sm font-bold flex items-center justify-center shrink-0 mt-0.5">07</span>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Pra-Wawancara • Persetujuan Eksplisit</span>
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Layar AI-Consent Gateway &amp; Transparansi Sumber</h2>
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Sebelum ruang chat terbuka, CORA menampilkan layar <strong>AI-Consent Gateway</strong> yang telah diperiksa peneliti manusia agar Anda memahami hak, batasan, dan dokumen studi secara utuh tanpa tekanan:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-slate-900 block">Murni Teks &amp; Batasan Topik Jelas</strong>
                                <p class="text-slate-600">Wawancara CORA <strong>murni berbasis teks</strong> — <strong>tidak ada rekaman audio, suara, foto, kamera, maupun video</strong>. Baca topik diizinkan vs topik dilarang (jangan bagikan NIK, alamat rumah, kata sandi, data kesehatan/finansial) serta unduh <em>Explanatory Statement</em> &amp; <em>Consent Form</em> resmi.</p>
                            </div>
                            <div class="p-4 bg-indigo-50/70 border border-indigo-200 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-indigo-950 block">Blok "Siapa yang Memeriksa" (ME4) &amp; Preferensi (RE3)</strong>
                                <p class="text-indigo-900/90">Lihat dokumen sumber, model AI, dan peneliti bernama yang memeriksa teks persetujuan (dengan catatan balasan chat langsung dihasilkan otomatis oleh AI). Pilih <strong>Bahasa (ID/EN)</strong> dan <strong>Ukuran Teks Tampilan</strong> yang langsung berubah secara <em>real-time</em>.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-slate-900 block">Checkbox Wajib vs Opsional Terpisah</strong>
                                <p class="text-slate-600">Seluruh kotak pilihan tidak dicentang secara bawaan. Hanya persetujuan dasar wawancara teks yang wajib; menolak opsi <em>Kutipan Anonim</em> maupun <em>Penggunaan Ulang Riset</em> <strong>tidak menghalangi</strong> Anda mengikuti wawancara.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-slate-900 block">3 Tombol Aksi Tanpa Tekanan</strong>
                                <p class="text-slate-600">Pilih <strong>Saya Setuju dan Mulai Wawancara</strong>, klik <strong>Saya Ingin Bertanya</strong> (menahan sesi sambil mencatat pertanyaan ke peneliti), atau klik <strong>Saya Tidak Bersedia</strong> untuk mengakhiri tanpa sanksi apa pun.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 08 Sesi Wawancara & Kontrol Sesi --}}
                    <section id="wawancara" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-5">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">08</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Menjalankan Sesi Wawancara, Kontrol Sesi &amp; Tips Menjawab</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Halaman Ruang Wawancara dirancang seperti aplikasi pesan teks modern. Pesan AI berada di sisi kiri dan jawaban Anda di sisi kanan. Anda memegang kendali penuh di setiap giliran melalui <strong>Bilah Kontrol</strong> di atas chat (atau melalui perintah ketik):
                        </p>

                        <div id="kontrol-sesi" class="scroll-mt-24 grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1 leading-relaxed">
                                <strong class="text-slate-900 block">Lewati Pertanyaan (<code class="text-xs px-1 py-0.5 bg-white border border-slate-200 rounded">lewati</code> / <code class="text-xs px-1 py-0.5 bg-white border border-slate-200 rounded">skip</code>)</strong>
                                <p class="text-slate-600">Lewati pertanyaan apa pun yang tidak ingin dijawab; CORA langsung berpindah topik tanpa mendesak.</p>
                            </div>
                            <div class="p-4 bg-amber-50/70 border border-amber-200 rounded-xl space-y-1 leading-relaxed">
                                <strong class="text-amber-950 block">Jeda Sesi (<code class="text-xs px-1 py-0.5 bg-white border border-amber-200 rounded">jeda</code> / <code class="text-xs px-1 py-0.5 bg-white border border-amber-200 rounded">pause</code>)</strong>
                                <p class="text-amber-900/90">Membekukan form chat seketika <strong>tanpa timer auto-resume</strong>. Sesi hanya berlanjut setelah Anda mencentang konfirmasi kesiapan.</p>
                            </div>
                            <div class="p-4 bg-rose-50/70 border border-rose-200 rounded-xl space-y-1 leading-relaxed">
                                <strong class="text-rose-950 block">Akhiri Sesi / Stop (<code class="text-xs px-1 py-0.5 bg-white border border-rose-200 rounded">stop</code> / <code class="text-xs px-1 py-0.5 bg-white border border-rose-200 rounded">akhiri</code>)</strong>
                                <p class="text-rose-900/90">Menghentikan sesi seketika, menahan data (<code class="text-xs px-1 py-0.5 bg-white border border-rose-200 rounded">held</code>), dan langsung membuka halaman Review Transkrip.</p>
                            </div>
                            <div class="p-4 bg-blue-50/70 border border-blue-200 rounded-xl space-y-1 leading-relaxed">
                                <strong class="text-blue-950 block">Hak Saya &amp; Kontak + Hapus Jawaban Terakhir</strong>
                                <p class="text-blue-900/90">Ketik <code class="text-xs px-1 py-0.5 bg-white border border-blue-200 rounded">hapus jawaban saya</code> untuk langsung meredaksi jawaban terakhir Anda, atau buka <strong>Hak Saya &amp; Kontak</strong> kapan saja untuk melihat Kode Sesi, kontak peneliti, batasan topik, mengubah bahasa/ukuran teks, atau mengirim pertanyaan ke peneliti. Untuk detail etik di luar dokumen resmi, CORA jujur mengarahkan ke peneliti bernama tanpa mengarang jawaban.</p>
                            </div>
                        </div>

                        <div class="border border-blue-200 bg-blue-50/40 rounded-xl p-5 space-y-3">
                            <div class="flex items-center gap-2 font-bold text-blue-950 text-xs uppercase tracking-wider">
                                <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                                </svg>
                                <span>Tips Menjawab Pertanyaan Asisten AI dengan Baik</span>
                            </div>
                            <div class="grid sm:grid-cols-2 gap-3 text-sm text-slate-700 leading-relaxed">
                                <div class="bg-white p-3.5 rounded-xl border border-blue-100">
                                    <strong class="text-slate-900 block mb-0.5">Jawab Jujur &amp; Terbuka</strong>
                                    Ceritakan apa adanya kendala sehari-hari Anda tanpa ragu.
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-blue-100">
                                    <strong class="text-slate-900 block mb-0.5">Jelaskan Berurutan</strong>
                                    Ceritakan prosedur kerja secara kronologis dari awal sampai akhir.
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-blue-100">
                                    <strong class="text-slate-900 block mb-0.5">Berikan Contoh Nyata</strong>
                                    Contoh konkret (misal kasus berkas terselip) membuat kebutuhan sistem jauh lebih jelas.
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-blue-100">
                                    <strong class="text-slate-900 block mb-0.5">Koreksi Jika Kurang Tepat</strong>
                                    Luruskan saja pada balasan berikutnya jika simpulan AI meleset dari maksud Anda.
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- 09 AoC & Review Transkrip --}}
                    <section id="review-transkrip" class="scroll-mt-24 bg-white border-2 border-emerald-200 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div id="aoc" class="scroll-mt-24 flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-emerald-600 text-white text-sm font-bold flex items-center justify-center shrink-0 mt-0.5">09</span>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Pasca-Wawancara • Review Granular &amp; Pilihan Terpisah</span>
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Konfirmasi Ringkasan (AoC), Edit/Hapus Transkrip &amp; Pilihan Izin Data</h2>
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Setelah tujuan wawancara tercapai, CORA menampilkan ringkasan kebutuhan (<strong>AoC</strong>) disertai banner hijau <strong>Lanjut ke Review, Edit &amp; Hapus Transkrip</strong> (juga dapat dibuka kapan saja melalui tombol <strong>Akhiri Sesi (Stop)</strong>). Data Anda tetap ditahan sampai Anda meninjaunya:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-slate-900 block">1. Koreksi Teks atau Hapus/Redact per Baris</strong>
                                <p class="text-slate-600">Di halaman Review Transkrip, klik <strong>Koreksi Teks</strong> pada jawaban mana pun untuk memperbaiki typo/redaksi, atau klik <strong>Jangan Sertakan / Redact</strong> untuk menghapus baris sensitif. Teks yang dihapus <strong>tidak akan pernah</strong> disalin ke Receipt, Laporan Elicitor, maupun Ekspor Analisis.</p>
                            </div>
                            <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-xl space-y-1.5 leading-relaxed">
                                <strong class="text-emerald-950 block">2. Keputusan Dipisahkan Secara Mutlak</strong>
                                <p class="text-emerald-900"><strong>Mengonfirmasi salinan transkrip pribadi</strong> dipisahkan dari <strong>mengizinkan analisis riset</strong>. Anda boleh mengonfirmasi salinan pribadi namun tetap menolak izin analisis riset, serta memilih terpisah apakah bersedia dihubungi untuk <strong>wawancara lanjutan (follow-up)</strong>, kutipan anonim, atau penggunaan ulang riset.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 10 Participant Receipt & Penarikan Data --}}
                    <section id="receipt-withdrawal" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">10</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Bukti Partisipasi (Participant Receipt PDF) &amp; Hak Penarikan Data</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Setelah menyimpan keputusan review, CORA menerbitkan <strong>Participant Receipt</strong> (dapat dilihat di web &amp; diunduh sebagai <strong>PDF</strong>) berisi <strong>Kode Sesi unik</strong> (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">CORA-XXXXXXXX</code>), transkrip versi terkoreksi (tanpa baris yang dihapus), ringkasan pilihan izin Anda, pernyataan pemeriksa ME4, serta batas waktu penarikan data.
                        </p>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-sm text-amber-950 leading-relaxed">
                            <svg aria-hidden="true" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <span><strong>Cara Menarik Data (Withdrawal):</strong> Dalam tenggat penarikan proyek (mis. 14 hari sejak konfirmasi transkrip), ajukan penarikan melalui tombol form web di halaman Receipt/Review, atau kirim Kode Sesi unik (<code class="px-1 py-0.5 rounded bg-white border border-amber-200 text-xs">CORA-XXXXXXXX</code>) via email maupun telepon/WhatsApp kepada peneliti. Sesi langsung diblokir dari analisis riset dan dihapus permanen sesuai SLA penghapusan.</span>
                        </div>
                    </section>

                    {{-- 11 & 12 Riwayat & Support Chat --}}
                    <section id="riwayat" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">11</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Riwayat Sesi Wawancara &amp; Layanan Bantuan Langsung</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Anda dapat membaca ulang seluruh riwayat wawancara, transkrip, serta mengunduh ulang Participant Receipt kapan saja melalui menu <strong>Wawancara Saya</strong> di navbar atas.
                        </p>
                        <div id="support" class="scroll-mt-24 p-4 bg-blue-50/60 border border-blue-200 rounded-xl flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                                </svg>
                            </span>
                            <div class="space-y-1 text-sm">
                                <strong class="text-blue-950 block">Layanan Bantuan Langsung (Live Support Chat)</strong>
                                <p class="text-slate-700 leading-relaxed">Jika Anda mengalami kendala teknis (seperti kode tiket tidak valid atau gangguan koneksi), klik tombol bantuan bulat biru di pojok kanan bawah layar untuk mengirim pesan langsung kepada admin helpdesk.</p>
                            </div>
                        </div>
                    </section>
                @endif

            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const links = document.querySelectorAll('.guide-toc-link');
        const sections = Array.from(links).map(l => document.getElementById(l.dataset.tocTarget)).filter(Boolean);
        if (!('IntersectionObserver' in window) || sections.length === 0) return;

        const setActive = (id) => {
            links.forEach(l => l.classList.toggle('is-active', l.dataset.tocTarget === id));
        };

        const observer = new IntersectionObserver((entries) => {
            const visible = entries.filter(e => e.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
            if (visible.length > 0) setActive(visible[0].target.id);
        }, { rootMargin: '-15% 0px -70% 0px', threshold: 0.01 });

        sections.forEach(s => observer.observe(s));
        setActive(sections[0].id);
    });
</script>
@endsection
