@extends('layouts.public')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
    $tocItems = $isEn ? [
        ['id' => 'peran-elicitor', 'num' => '01', 'label' => 'Analyst / Elicitor Role'],
        ['id' => 'login-admin', 'num' => '02', 'label' => 'Admin Login & Dashboard'],
        ['id' => 'manajemen-proyek', 'num' => '03', 'label' => 'Manage Elicitation Projects'],
        ['id' => 'ai-consent-me4', 'num' => '04', 'label' => 'AI-Consent & ME4 Review'],
        ['id' => 'rmar-gatekeeper', 'num' => '05', 'label' => 'RMAR Audit & Gatekeeper'],
        ['id' => 'tiket-wawancara', 'num' => '06', 'label' => 'Ticket & SMART Goals'],
        ['id' => 'proto-persona', 'num' => '07', 'label' => 'Monitoring & Elicitor Report'],
        ['id' => 'penarikan-data', 'num' => '08', 'label' => 'Data Withdrawal & Export'],
        ['id' => 'llm-monitoring', 'num' => '09', 'label' => 'LLM API Usage Monitoring'],
        ['id' => 'false-valid', 'num' => '10', 'label' => 'False Valid Detection'],
        ['id' => 'rag-knowledge', 'num' => '11', 'label' => 'RAG Knowledge & Personas'],
        ['id' => 'resume-srs', 'num' => '12', 'label' => 'SRS Resume & Helpdesk'],
    ] : [
        ['id' => 'peran-elicitor', 'num' => '01', 'label' => 'Peran Analis / Elicitor'],
        ['id' => 'login-admin', 'num' => '02', 'label' => 'Login & Dashboard Admin'],
        ['id' => 'manajemen-proyek', 'num' => '03', 'label' => 'Kelola Proyek Elisitasi'],
        ['id' => 'ai-consent-me4', 'num' => '04', 'label' => 'AI-Consent & Review ME4'],
        ['id' => 'rmar-gatekeeper', 'num' => '05', 'label' => 'Audit RMAR & Gatekeeper'],
        ['id' => 'tiket-wawancara', 'num' => '06', 'label' => 'Tiket & SMART Goals'],
        ['id' => 'proto-persona', 'num' => '07', 'label' => 'Monitoring & Laporan Elicitor'],
        ['id' => 'penarikan-data', 'num' => '08', 'label' => 'Penarikan Data & Ekspor'],
        ['id' => 'llm-monitoring', 'num' => '09', 'label' => 'Monitoring API Key LLM'],
        ['id' => 'false-valid', 'num' => '10', 'label' => 'Deteksi False Valid'],
        ['id' => 'rag-knowledge', 'num' => '11', 'label' => 'RAG Knowledge & Personas'],
        ['id' => 'resume-srs', 'num' => '12', 'label' => 'Resume SRS & Helpdesk'],
    ];

    $journeySteps = $isEn ? [
        ['step' => '1', 'title' => 'Create Project', 'sub' => 'Scope & partner'],
        ['step' => '2', 'title' => 'AI-Consent & ME4', 'sub' => 'Upload & sign off'],
        ['step' => '3', 'title' => 'RMAR Audit', 'sub' => '16 checkpoints'],
        ['step' => '4', 'title' => 'Issue Tickets', 'sub' => 'SMART goals'],
        ['step' => '5', 'title' => 'Monitor & Rights', 'sub' => 'Reports & withdraw'],
        ['step' => '6', 'title' => 'SRS & Export', 'sub' => 'Allowed data only'],
    ] : [
        ['step' => '1', 'title' => 'Buat Proyek', 'sub' => 'Ruang lingkup'],
        ['step' => '2', 'title' => 'AI-Consent & ME4', 'sub' => 'Unggah & sign-off'],
        ['step' => '3', 'title' => 'Audit RMAR', 'sub' => '16 checkpoint'],
        ['step' => '4', 'title' => 'Terbitkan Tiket', 'sub' => 'SMART goals'],
        ['step' => '5', 'title' => 'Pantau & Hak', 'sub' => 'Laporan & tarik data'],
        ['step' => '6', 'title' => 'SRS & Ekspor', 'sub' => 'Hanya data diizinkan'],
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
                            {{ $isEn ? 'User Guide for Elicitors / Admins' : 'Panduan Penggunaan untuk Elicitor / Admin' }}
                        </h1>
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            {{ $isEn
                                ? 'End-to-end operational manual for managing projects, configuring AI-Consent & ME4 human sign-off, completing the RMAR walkthrough, issuing tickets, monitoring interviews & LLM usage, processing data withdrawals, and synthesizing SRS.'
                                : 'Panduan operasional menyeluruh untuk mengelola proyek, mengonfigurasi AI-Consent & sign-off ME4, menyelesaikan audit RMAR, menerbitkan tiket, memantau wawancara & penggunaan LLM, mengelola penarikan data, hingga menyintesis SRS.' }}
                        </p>
                    </div>

                    {{-- Segmented Guide Switcher --}}
                    <nav aria-label="Guide Switcher" class="inline-flex flex-wrap items-center gap-1.5 p-1.5 rounded-xl bg-slate-100 border border-slate-200/80 self-start shrink-0">
                        <a href="{{ route('guide.stakeholder') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold text-slate-700 hover:bg-white hover:text-slate-900 transition-colors">
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>{{ __('Stakeholder') }}</span>
                        </a>
                        <a href="{{ route('guide.elicitor') }}" aria-current="page"
                            class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold bg-blue-600 text-white shadow-xs">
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

                {{-- 6-Step Admin Workflow Strip --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 pt-4 border-t border-slate-100">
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
                        {{ $isEn ? 'Elicitor Table of Contents' : 'Daftar Isi Elicitor' }}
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
                        <a href="{{ route('admin.login.form') }}" class="btn btn-sm btn-primary w-full min-h-[40px] normal-case gap-1.5">
                            <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                            <span>{{ $isEn ? 'Open Admin Panel' : 'Buka Admin Panel' }}</span>
                        </a>
                    </div>
                </div>
            </aside>

            {{-- MAIN CONTENT --}}
            <div class="lg:col-span-9 space-y-6">

                @if ($isEn)
                    {{-- 01 --}}
                    <section id="peran-elicitor" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">01</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Concept &amp; Role of the Elicitor (System Analyst / Requirements Engineer)</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            <strong>Elicitors</strong> act as elicitation strategy designers, ethical consent stewards, and quality supervisors in CORA:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-1">1. Goal &amp; Consent Governance</strong>
                                Formulate SMART goals, approve participant-facing consent text (ME4), and pass the 16-checkpoint RMAR audit before release.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-1">2. Ticket Distribution</strong>
                                Issue unique time-bound interview tickets tailored to each stakeholder role.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-1">3. AI Quality &amp; Rights Supervision</strong>
                                Monitor 3-dimension consent states, reply to participant questions, execute data withdrawals, and audit False Valid &amp; LLM API usage.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-1">4. Ethical SRS Synthesis</strong>
                                Synthesize Software Requirements Specification (SRS) documents strictly from confirmed and research-authorized interviews.
                            </div>
                        </div>
                    </section>

                    {{-- 02 --}}
                    <section id="login-admin" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">02</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Admin Login Access &amp; Analytics Dashboard</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Access the admin area via <strong>Admin Login</strong> on the homepage or at <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">/admin/login</code>.
                        </p>
                        <div id="dashboard-admin" class="scroll-mt-24 p-5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-blue-700">Main Dashboard Metric Cards</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-sm">Total Projects</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Active workspaces</div>
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-sm">Stakeholders</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Registered interviewees</div>
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-sm">Ongoing Sessions</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Active chats</div>
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-sm">Completed (AoC)</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Finished sessions</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- 03 --}}
                    <section id="manajemen-proyek" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">03</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Requirements Elicitation Project Management</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Open <strong>Admin Panel &gt; Projects</strong> to create a new elicitation project with Project Name, Scope Description, and Target Partner. Each project serves as an isolated workspace holding its AI-Consent setup, RMAR walkthrough audit, tickets, transcripts, RAG knowledge, and SRS resume.
                        </p>
                    </section>

                    {{-- 04 AI-CONSENT & ME4 --}}
                    <section id="ai-consent-me4" class="scroll-mt-24 bg-white border-2 border-indigo-200 rounded-2xl p-6 sm:p-7 shadow-xs space-y-5">
                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white text-sm font-bold flex items-center justify-center shrink-0 mt-0.5">04</span>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Ethical Governance • ME1–ME4</span>
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900">AI-Consent Configuration &amp; ME4 Human Review Before Release</h2>
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Before issuing any interview ticket, configure <strong>AI-Consent</strong> via <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">Projects &gt; Project Detail &gt; Manage AI-Consent</code>. Every approved field automatically syncs to the Stakeholder Consent Gateway, CORA's LLM system prompt, and the Question Validator.
                        </p>
                        <div class="space-y-3 text-sm">
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                                <h3 class="font-bold text-slate-900">1. Upload Official Source Documents (.pdf, .doc, .docx, or .md)</h3>
                                <p class="text-slate-600 leading-relaxed">Upload your <em>Explanatory Statement</em> and <em>Consent Form</em> (max 10 MB). Optionally click <strong>Extract Draft from Documents (AI)</strong> to auto-fill draft fields from the uploaded files — results always stay in <strong>Draft</strong> and warn you if the source document mentions audio/video/Zoom recording (since CORA is strictly <strong>text-only</strong>). Individual documents can be deleted or the entire form reset anytime.</p>
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                                <h3 class="font-bold text-slate-900">2. Complete All 6 Sections (100% Required)</h3>
                                <p class="text-slate-600 leading-relaxed">Fill Study Title &amp; Purpose, <strong>Permitted Topics</strong> &amp; <strong>Excluded/Prohibited Topics</strong> (e.g., National ID, home address, passwords — actively enforced by CORA's LLM &amp; validator), Participant Criteria, Risks/Benefits/Compensation, PIC &amp; Alternative Contacts, AI Provider &amp; Data Governance, Optional Permissions (Quotes &amp; Reuse — unchecked by default), Review/Withdrawal/Deletion SLA deadlines, and ME4 reviewer metadata.</p>
                            </div>
                            <div class="p-4 rounded-xl bg-indigo-50/70 border border-indigo-200 border-l-4 border-l-indigo-600 space-y-1">
                                <h3 class="font-bold text-indigo-950">3. Preview &amp; Passage-by-Passage Sign-off (ME4)</h3>
                                <p class="text-indigo-900/90 leading-relaxed">Open <strong>Preview &amp; Review ME4</strong> to review exact stakeholder-facing wording passage by passage (<em>Approved</em>, <em>Edited</em>, or <em>Rejected</em>). Policy conflicts (claiming audio/video recording or unresolved rejected passages) block publication. Clicking <strong>Approve &amp; Publish (Sign-off ME4)</strong> freezes an immutable <code>published_snapshot</code> and displays the <strong>"Show who checked it"</strong> disclosure. Later edits revert to <em>Draft</em> while keeping unreviewed changes hidden.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 05 RMAR --}}
                    <section id="rmar-gatekeeper" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">05</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">RMAR Walkthrough Internal Audit &amp; Dual Ticket Gatekeeper</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Open <strong>RMAR Walkthrough</strong> on the project detail page to complete the 16-checkpoint ethical readiness audit across 4 dimensions:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-0.5">Reach (RE1–RE4)</strong>
                                Participant access, responsive layout, language &amp; font size controls (RE3), and non-digital/disconnect fallbacks.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-0.5">Meaning (ME1–ME4)</strong>
                                Text-only clarity, separated optional/analysis permissions (default OFF), conflict detection, and ME4 human sign-off.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-0.5">Authority (AU1–AU4)</strong>
                                Clear actor roles, pressure-free Ask/Decline buttons, supporter check (or documented N/A), and persistent Skip/Pause/Stop controls.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-0.5">Revision (RV1–RV4)</strong>
                                Immediate backend state updates on Skip/Pause/Stop, explicit readiness confirmation on Resume (no auto-resume), and transcript review before analysis.
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-sm leading-relaxed">
                            <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div><strong>Dual Gatekeeper Rule:</strong> Ticket creation unlocks only when <strong>AI-Consent is Approved (100%, 0 conflicts)</strong> AND <strong>all 16 RMAR checkpoints are rated 2, 3, or N/A with a documented reason</strong> (zero 0/1 blockers).</div>
                        </div>
                    </section>

                    {{-- 06 TICKETS --}}
                    <section id="tiket-wawancara" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">06</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Interview Ticket Issuance &amp; SMART Goals Formulation</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Once the Dual Gatekeeper is green, configure ticket parameters that steer the AI interview focus:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3 text-sm">
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 leading-relaxed text-slate-700"><strong class="text-slate-900">Role Label:</strong> Stakeholder's specific role (e.g., <em>Academic Admin Staff, Operator</em>).</div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 leading-relaxed text-slate-700"><strong class="text-slate-900">Interview Goals:</strong> Focused topics written with <em>SMART Goals</em> principles.</div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 leading-relaxed text-slate-700"><strong class="text-slate-900">Time Window:</strong> Start and end datetime validity boundary.</div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 leading-relaxed text-slate-700"><strong class="text-slate-900">Proto-Persona Toggle:</strong> Enables empathy-guided persona modeling during chat.</div>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-blue-950 text-sm leading-relaxed">
                            <svg aria-hidden="true" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            <div><strong>Distribution:</strong> Use <em>Copy Link</em> for direct activation or <em>Send Email</em> to deliver the ticket code to the stakeholder's inbox.</div>
                        </div>
                    </section>

                    {{-- 07 PROTO-PERSONA & MONITORING --}}
                    <section id="proto-persona" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">07</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Proto-Persona PDF, 3-Dimension Monitoring &amp; Elicitor Report</h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <div class="flex items-center gap-2 font-bold text-slate-900">
                                    <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                    <span>Proto-Persona PDF Document</span>
                                </div>
                                <p class="text-slate-600 leading-relaxed">Click <em>Download Proto Persona</em> on the ticket table to export the empathy profile (demographics, pain points, goals, and tech literacy).</p>
                            </div>
                            <div id="monitoring-live" class="scroll-mt-24 p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <div class="flex items-center gap-2 font-bold text-slate-900">
                                    <svg aria-hidden="true" class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>3-Dimension Monitoring &amp; Elicitor Report</span>
                                </div>
                                <p class="text-slate-600 leading-relaxed">Track each session across <strong>Session</strong>, <strong>Transcript</strong>, and <strong>Data Permission</strong> pills. The <strong>Elicitor Report</strong> (Web &amp; PDF) includes a <strong>Consent Section</strong> showing permitted uses, exclusions (<em>without copying redacted lines</em>), follow-up permission, and participant questions with inline reply.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 08 WITHDRAWAL & EXPORT --}}
                    <section id="penarikan-data" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">08</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Data Withdrawal Management &amp; Filtered Analysis Export</h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <strong class="text-slate-900 block">Multi-Channel Data Withdrawal</strong>
                                <p class="text-slate-600 leading-relaxed">Via <em>Admin Panel &gt; Data Withdrawal</em> (<code class="text-xs">/admin/withdrawals</code>), log requests from <strong>Web Form, Email, or Phone</strong> using only the unique Session Code (<code>CORA-XXXXXXXX</code>). Logging immediately sets <code>withdrawn</code>, and <strong>Execute Deletion</strong> permanently deletes messages, corrections, and summaries while keeping only a minimum audit trail.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <strong class="text-slate-900 block">Strict Analysis Filter &amp; JSON Export</strong>
                                <p class="text-slate-600 leading-relaxed">Both <strong>Project SRS Resume</strong> and <strong>Analysis Export</strong> strictly include only sessions with <code>transcript_state = confirmed</code> <strong>AND</strong> <code>data_usage_state = allowed</code>. Corrected text is used, redacted lines are stripped, and declined/withdrawn sessions appear only in the consent exclusion audit.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 09 LLM MONITORING --}}
                    <section id="llm-monitoring" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">09</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">LLM API Key &amp; Usage Monitoring</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Open <strong>Admin Panel &gt; LLM API Monitoring</strong> (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">/admin/monitoring/llm-usage</code>) to track active provider/model status (e.g., OpenAI <code>gpt-4o-mini</code> &amp; <code>text-embedding-3-small</code>), daily requests, token totals, latency, success/error rate, estimated USD spend against your credit allowance, and budget alert thresholds.
                        </p>
                    </section>

                    {{-- 10 FALSE VALID --}}
                    <section id="false-valid" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">10</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Question Quality Monitoring &amp; False Valid Detection</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            The <strong>False Valid</strong> module audits AI question drafts against the <em>34 Interview Antipatterns</em> taxonomy (Bano et al., 2023) plus CORA's AI-Consent boundary rules (<code>CONSENT_EXCLUDED_TOPIC</code>, <code>CONSENT_TEXT_ONLY_VIOLATION</code>).
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center text-xs">
                            <div class="bg-slate-50 border border-slate-200 p-3 rounded-xl font-semibold text-slate-800">Total Detections</div>
                            <div class="bg-blue-50 border border-blue-200 p-3 rounded-xl font-semibold text-blue-700">Success Rate (%)</div>
                            <div class="bg-emerald-50 border border-emerald-200 p-3 rounded-xl font-semibold text-emerald-700">Repaired (Fixed)</div>
                            <div class="bg-rose-50 border border-rose-200 p-3 rounded-xl font-semibold text-rose-700">Failed (Fallback)</div>
                        </div>
                    </section>

                    {{-- 11 RAG --}}
                    <section id="rag-knowledge" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">11</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">RAG Knowledge Base &amp; RAG Personas Evaluation (PPS Score)</h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <strong class="text-slate-900 block">RAG Knowledge Base</strong>
                                <p class="text-slate-600 leading-relaxed">Stores validated domain context and good question examples to improve follow-up interviews while respecting cross-stakeholder consent privacy.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <strong class="text-slate-900 block">7-Dimension Likert PPS Evaluation</strong>
                                <p class="text-slate-600 leading-relaxed">Highlights top personas (PPS Score ≥ 7) evaluated across Credibility, Completeness, Clarity, Relevance, Empathy, Uniqueness, and Consistency.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 12 SRS & HELPDESK --}}
                    <section id="resume-srs" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">12</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Project SRS Resume Aggregation &amp; Helpdesk Support Chat</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Once at least one stakeholder has confirmed their transcript copy and authorized research analysis, open <strong>Analysis &amp; Reports</strong> and click <strong>Generate SRS Resume Now</strong>.
                        </p>
                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 text-sm space-y-2">
                            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Integrated SRS Document Structure</span>
                            <ul class="list-disc pl-5 space-y-1 text-slate-700 leading-relaxed">
                                <li>Executive Project Summary &amp; Stakeholder Matrix</li>
                                <li>Functional &amp; Non-Functional Requirements (Speed, Security, Usability)</li>
                                <li>Cross-Role Consensus Analysis &amp; Expectation Harmonization</li>
                                <li>Architecture Recommendations, MVP Release Roadmap &amp; PDF Export</li>
                            </ul>
                        </div>
                        <div id="support-admin" class="scroll-mt-24 p-4 bg-blue-50/60 border border-blue-200 rounded-xl flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                                </svg>
                            </span>
                            <div class="space-y-1 text-sm">
                                <strong class="text-blue-950 block">Administrator Support Chat (Helpdesk)</strong>
                                <p class="text-slate-700 leading-relaxed">Via <em>Admin Panel &gt; Support Chat</em>, monitor incoming stakeholder help messages in real-time with unread badges, reply with solutions, and close resolved tickets.</p>
                            </div>
                        </div>
                    </section>
                @else
                    {{-- INDONESIAN VERSION --}}
                    {{-- 01 --}}
                    <section id="peran-elicitor" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">01</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Konsep &amp; Peran Elicitor (Analis Sistem / Perekayasa Kebutuhan)</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            <strong>Elicitor</strong> bertindak sebagai perancang strategi elisitasi, penanggung jawab persetujuan etik, serta pengawas mutu analitik pada CORA:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-1">1. Tata Kelola Tujuan &amp; AI-Consent</strong>
                                Merumuskan SMART goals, meninjau &amp; menandatangani teks persetujuan peserta (ME4), serta menuntaskan audit 16 checkpoint RMAR sebelum rilis.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-1">2. Distribusi Tiket Wawancara</strong>
                                Menerbitkan tiket akses unik berbatas waktu yang disesuaikan dengan peran setiap stakeholder.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-1">3. Pengawasan Mutu AI &amp; Hak Peserta</strong>
                                Memantau status persetujuan 3 dimensi, membalas pertanyaan peserta, mengeksekusi penarikan data, serta mengaudit False Valid &amp; pemakaian API LLM.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-1">4. Sintesis SRS Terverifikasi Etik</strong>
                                Menyusun dokumen Spesifikasi Kebutuhan Perangkat Lunak (SRS) khusus dari wawancara yang telah dikonfirmasi dan diizinkan analisisnya.
                            </div>
                        </div>
                    </section>

                    {{-- 02 --}}
                    <section id="login-admin" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">02</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Akses Masuk &amp; Dashboard Analitik Admin</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Masuk ke panel admin melalui tombol <strong>Login Admin</strong> di beranda atau langsung ke rute <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">/admin/login</code>.
                        </p>
                        <div id="dashboard-admin" class="scroll-mt-24 p-5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-blue-700">Kartu Metrik Dashboard Utama</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-sm">Total Proyek</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Proyek elisitasi aktif</div>
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-sm">Stakeholder</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Narasumber terdaftar</div>
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-sm">Sesi Berjalan</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Wawancara aktif</div>
                                </div>
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-sm">Selesai (AoC)</div>
                                    <div class="text-xs text-slate-500 mt-0.5">Sesi tuntas</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- 03 --}}
                    <section id="manajemen-proyek" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">03</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Manajemen Proyek Elisitasi Kebutuhan</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Buka menu <strong>Admin Panel &gt; Proyek</strong> untuk membuat ruang proyek baru dengan Nama Proyek, Deskripsi Ruang Lingkup, dan Mitra Sasaran. Setiap proyek menjadi wadah terisolasi untuk konfigurasi AI-Consent, audit RMAR, tiket, transkrip, basis pengetahuan RAG, dan resume SRS.
                        </p>
                    </section>

                    {{-- 04 AI-CONSENT & ME4 --}}
                    <section id="ai-consent-me4" class="scroll-mt-24 bg-white border-2 border-indigo-200 rounded-2xl p-6 sm:p-7 shadow-xs space-y-5">
                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white text-sm font-bold flex items-center justify-center shrink-0 mt-0.5">04</span>
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Tata Kelola Etik • ME1–ME4</span>
                                <h2 class="text-lg sm:text-xl font-bold text-slate-900">Konfigurasi AI-Consent &amp; Peninjauan Manusia ME4 Sebelum Rilis</h2>
                            </div>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Sebelum menerbitkan tiket wawancara, lengkapi <strong>Konfigurasi AI-Consent</strong> melalui <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">Proyek &gt; Detail Proyek &gt; Kelola AI-Consent</code>. Seluruh isian yang disetujui otomatis tersinkron ke layar Consent Stakeholder, <em>system prompt</em> LLM CORA, dan Question Validator.
                        </p>
                        <div class="space-y-3 text-sm">
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                                <h3 class="font-bold text-slate-900">1. Unggah Dokumen Sumber Resmi (.pdf, .doc, .docx, atau .md)</h3>
                                <p class="text-slate-600 leading-relaxed">Unggah <em>Explanatory Statement</em> dan <em>Consent Form</em> resmi (maks. 10 MB). Anda dapat mengklik <strong>Ekstrak Draf dari Dokumen (AI)</strong> agar AI membantu mengisi kolom draf otomatis — hasil tetap berstatus <strong>Draft</strong> dan menampilkan peringatan adaptasi bila dokumen menyebut rekaman audio/video/Zoom (karena CORA murni <strong>berbasis teks</strong>). Dokumen dapat dihapus per file atau direset seluruhnya kapan saja.</p>
                            </div>
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-1">
                                <h3 class="font-bold text-slate-900">2. Lengkapi Seluruh 6 Seksi Konfigurasi (Wajib 100%)</h3>
                                <p class="text-slate-600 leading-relaxed">Isi Judul &amp; Tujuan Studi, <strong>Topik yang Diizinkan</strong> &amp; <strong>Topik yang Dilarang/Dikecualikan</strong> (misal NIK, alamat rumah, kata sandi — dipatuhi otomatis oleh LLM &amp; validator CORA), Kriteria Peserta, Risiko/Manfaat/Kompensasi, Kontak PIC &amp; Alternatif, Penyedia AI &amp; Tata Kelola Data, Opsi Kutipan/Penggunaan Ulang (default nonaktif), Tenggat Review/Penarikan/SLA Hapus, serta metadata pemeriksa ME4.</p>
                            </div>
                            <div class="p-4 rounded-xl bg-indigo-50/70 border border-indigo-200 border-l-4 border-l-indigo-600 space-y-1">
                                <h3 class="font-bold text-indigo-950">3. Preview &amp; Persetujuan Per Bagian (Sign-off ME4)</h3>
                                <p class="text-indigo-900/90 leading-relaxed">Buka <strong>Preview &amp; Review ME4</strong> untuk meninjau teks persis tampilan peserta bagian demi bagian (<em>Disetujui</em>, <em>Diedit</em>, atau <em>Ditolak</em>). Konflik kebijakan kritis (klaim rekaman audio/video atau bagian Ditolak) memblokir publikasi. Klik <strong>Setujui &amp; Publikasikan (Sign-off ME4)</strong> untuk membekukan <code>published_snapshot</code> dan menampilkan blok <strong>"Show who checked it"</strong>. Revisi lanjutan otomatis kembali ke <em>Draft</em> dan tersembunyi sampai ditandatangani ulang.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 05 RMAR --}}
                    <section id="rmar-gatekeeper" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">05</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Audit Internal RMAR Walkthrough &amp; Dual Gatekeeper Tiket</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Buka menu <strong>RMAR Walkthrough</strong> dari halaman detail proyek untuk mengisi evaluasi kesiapan etik 16 <em>checkpoint</em> pada 4 dimensi:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-0.5">Reach (RE1–RE4)</strong>
                                Keterjangkauan peserta, antarmuka responsif, kontrol bahasa &amp; ukuran teks (RE3), serta jalur kontak non-digital.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-0.5">Meaning (ME1–ME4)</strong>
                                Kejelasan sifat murni teks, pemisahan izin opsional/analisis (default OFF), detektor konflik, dan <em>sign-off</em> ME4.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-0.5">Authority (AU1–AU4)</strong>
                                Kejelasan peran aktor, tombol Tanya/Tolak tanpa tekanan, cek pendamping (atau alasan N/A terdokumentasi), serta kontrol Skip/Pause/Stop selalu aktif.
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl leading-relaxed text-slate-700">
                                <strong class="text-slate-900 block mb-0.5">Revision (RV1–RV4)</strong>
                                Pembaruan state seketika saat Skip/Pause/Stop, konfirmasi kesiapan eksplisit saat Resume (tanpa auto-resume), serta review transkrip sebelum analisis.
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-sm leading-relaxed">
                            <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div><strong>Aturan Dual Gatekeeper:</strong> Pembuatan tiket terbuka hanya apabila <strong>AI-Consent sudah Disetujui (100%, 0 konflik)</strong> DAN <strong>seluruh 16 checkpoint RMAR bernilai 2, 3, atau N/A beralasan jelas</strong> (nol pemblokir nilai 0/1).</div>
                        </div>
                    </section>

                    {{-- 06 TIKET --}}
                    <section id="tiket-wawancara" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">06</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Penerbitan Tiket Wawancara &amp; Perumusan SMART Goals</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Setelah Dual Gatekeeper hijau, atur parameter tiket untuk mengarahkan fokus wawancara AI:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3 text-sm">
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 leading-relaxed text-slate-700"><strong class="text-slate-900">Peran Spesifik (Role Label):</strong> Peran narasumber pada proyek (misal <em>Staf Administrasi Akademik, Operator</em>).</div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 leading-relaxed text-slate-700"><strong class="text-slate-900">Sasaran Wawancara (Goals):</strong> Rumusan topik utama berbasis prinsip <em>SMART Goals</em>.</div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 leading-relaxed text-slate-700"><strong class="text-slate-900">Time Window:</strong> Batas tanggal/jam mulai dan berakhirnya tiket.</div>
                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 leading-relaxed text-slate-700"><strong class="text-slate-900">Toggle Proto-Persona:</strong> Mengaktifkan pemodelan empati narasumber saat percakapan.</div>
                        </div>
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-blue-950 text-sm leading-relaxed">
                            <svg aria-hidden="true" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            <div><strong>Distribusi Tiket:</strong> Klik <em>Salin Tautan</em> untuk berbagi URL langsung, atau klik <em>Kirim Email</em> untuk mengirim kode tiket otomatis ke email stakeholder.</div>
                        </div>
                    </section>

                    {{-- 07 PROTO-PERSONA & MONITORING --}}
                    <section id="proto-persona" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">07</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Unduh Proto-Persona, Monitoring 3 Dimensi &amp; Laporan Elicitor</h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <div class="flex items-center gap-2 font-bold text-slate-900">
                                    <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                                    </svg>
                                    <span>Dokumen PDF Proto-Persona</span>
                                </div>
                                <p class="text-slate-600 leading-relaxed">Klik <em>Download Proto Persona</em> pada tabel tiket untuk mengunduh profil empati resmi (demografi, pain points, goals, dan literasi teknologi).</p>
                            </div>
                            <div id="monitoring-live" class="scroll-mt-24 p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <div class="flex items-center gap-2 font-bold text-slate-900">
                                    <svg aria-hidden="true" class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Monitoring 3 Dimensi &amp; Laporan Elicitor</span>
                                </div>
                                <p class="text-slate-600 leading-relaxed">Pantau setiap sesi berdasarkan 3 pill status (<strong>Sesi</strong>, <strong>Transkrip</strong>, <strong>Izin Data</strong>). <strong>Laporan Elicitor</strong> (Web &amp; PDF) memuat <strong>Bagian Persetujuan</strong>: penggunaan diizinkan, pengecualian (<em>tanpa menyalin baris yang dihapus</em>), izin <em>follow-up</em>, serta pertanyaan peserta yang bisa dibalas langsung.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 08 PENARIKAN DATA & EKSPOR --}}
                    <section id="penarikan-data" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">08</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Manajemen Penarikan Data &amp; Ekspor Analisis Terfilter</h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <strong class="text-slate-900 block">Penarikan Data Multi-Kanal</strong>
                                <p class="text-slate-600 leading-relaxed">Melalui <em>Admin Panel &gt; Penarikan Data</em> (<code class="text-xs">/admin/withdrawals</code>), catat permohonan dari <strong>Form Web, Email, atau Telepon</strong> cukup dengan Kode Sesi unik (<code>CORA-XXXXXXXX</code>). Pencatatan langsung mengubah status ke <code>withdrawn</code>, dan <strong>Eksekusi Hapus</strong> menghapus permanen pesan, koreksi, dan ringkasan sambil menyisakan jejak audit minimum.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-2">
                                <strong class="text-slate-900 block">Filter Analisis Ketat &amp; Ekspor JSON</strong>
                                <p class="text-slate-600 leading-relaxed">Baik <strong>Resume SRS Proyek</strong> maupun <strong>Analysis Export</strong> hanya menyertakan sesi <code>transcript_state = confirmed</code> <strong>DAN</strong> <code>data_usage_state = allowed</code>. Teks terkoreksi yang dipakai, baris di-<em>redact</em> dibuang, dan sesi ditolak/ditarik hanya tampil pada audit pengecualian.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 09 LLM MONITORING --}}
                    <section id="llm-monitoring" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">09</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Monitoring API Key &amp; Usage LLM</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Buka <strong>Admin Panel &gt; Monitoring API LLM</strong> (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">/admin/monitoring/llm-usage</code>) untuk memantau provider &amp; model aktif (misal OpenAI <code>gpt-4o-mini</code> &amp; <code>text-embedding-3-small</code>), tren request harian, total token, latensi, tingkat sukses/error, estimasi biaya USD terhadap batas kuota kredit, serta ambang peringatan anggaran.
                        </p>
                    </section>

                    {{-- 10 FALSE VALID --}}
                    <section id="false-valid" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">10</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Monitoring Kualitas Pertanyaan &amp; Deteksi False Valid</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Modul <strong>False Valid</strong> mengaudit draf pertanyaan AI berdasarkan taksonomi <em>34 Anti-Pola Wawancara</em> (Bano et al., 2023) serta aturan batas AI-Consent (<code>CONSENT_EXCLUDED_TOPIC</code>, <code>CONSENT_TEXT_ONLY_VIOLATION</code>).
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center text-xs">
                            <div class="bg-slate-50 border border-slate-200 p-3 rounded-xl font-semibold text-slate-800">Total Deteksi</div>
                            <div class="bg-blue-50 border border-blue-200 p-3 rounded-xl font-semibold text-blue-700">Success Rate (%)</div>
                            <div class="bg-emerald-50 border border-emerald-200 p-3 rounded-xl font-semibold text-emerald-700">Repaired (Fixed)</div>
                            <div class="bg-rose-50 border border-rose-200 p-3 rounded-xl font-semibold text-rose-700">Failed (Fallback)</div>
                        </div>
                    </section>

                    {{-- 11 RAG --}}
                    <section id="rag-knowledge" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">11</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">RAG Knowledge Base &amp; Evaluasi RAG Personas (Skor PPS)</h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <strong class="text-slate-900 block">Basis Pengetahuan RAG</strong>
                                <p class="text-slate-600 leading-relaxed">Menyimpan konteks domain dan contoh pertanyaan valid untuk memperkaya sesi berikutnya sambil tetap menjaga privasi persetujuan antar-stakeholder.</p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200/80 rounded-xl space-y-1.5">
                                <strong class="text-slate-900 block">Evaluasi PPS Likert 7 Dimensi</strong>
                                <p class="text-slate-600 leading-relaxed">Menampilkan persona berkualitas tinggi (Skor PPS ≥ 7) pada 7 dimensi: Kredibilitas, Kelengkapan, Keterbacaan, Relevansi, Empati, Keunikan, dan Konsistensi.</p>
                            </div>
                        </div>
                    </section>

                    {{-- 12 SRS & HELPDESK --}}
                    <section id="resume-srs" class="scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white text-sm font-bold flex items-center justify-center shrink-0">12</span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">Agregasi Resume SRS Proyek &amp; Layanan Support Chat</h2>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Setelah minimal 1 stakeholder mengonfirmasi salinan transkrip dan mengizinkan analisis riset, buka menu <strong>Analisis &amp; Laporan</strong> lalu klik <strong>Gabungkan Resume Sekarang</strong>.
                        </p>
                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 text-sm space-y-2">
                            <span class="text-xs font-bold text-slate-700 uppercase tracking-wider">Struktur Naskah Dokumen SRS Terpadu</span>
                            <ul class="list-disc pl-5 space-y-1 text-slate-700 leading-relaxed">
                                <li>Ringkasan Eksekutif Proyek &amp; Matriks Pemetaan Stakeholder</li>
                                <li>Kebutuhan Fungsional &amp; Non-Fungsional (Kecepatan, Keamanan, Usability)</li>
                                <li>Analisis Konsensus &amp; Penyelesaian Perbedaan Ekspektasi Antar-Peran</li>
                                <li>Rekomendasi Arsitektur, Prioritas Rilis (MVP Roadmap) &amp; Ekspor PDF</li>
                            </ul>
                        </div>
                        <div id="support-admin" class="scroll-mt-24 p-4 bg-blue-50/60 border border-blue-200 rounded-xl flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                                </svg>
                            </span>
                            <div class="space-y-1 text-sm">
                                <strong class="text-blue-950 block">Layanan Support Chat Administrator (Helpdesk)</strong>
                                <p class="text-slate-700 leading-relaxed">Melalui <em>Admin Panel &gt; Support Chat</em>, pantau pesan kendala narasumber secara real-time dengan badge belum terbaca, kirim solusi, dan tutup tiket bantuan jika selesai.</p>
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
