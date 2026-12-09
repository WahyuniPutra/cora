@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-slate-50 py-8 lg:py-12">
    <div class="site-container max-w-6xl mx-auto space-y-8">

        {{-- Header & Breadcrumbs --}}
        <div class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-8 -mr-8 w-48 h-48 bg-primary/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 relative z-10">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-primary/10 text-primary border border-primary/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        {{ app()->getLocale() === 'en' ? 'CORA Official Guide Book' : 'Buku Panduan Resmi CORA' }}
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        {{ app()->getLocale() === 'en' ? 'User Guide for Elicitors / Admins' : 'Panduan Penggunaan untuk Elicitor / Admin' }}
                    </h1>
                    <p class="text-slate-600 text-sm sm:text-base max-w-2xl">
                        {{ app()->getLocale() === 'en'
                            ? 'Comprehensive guide for system analysts and administrators in managing projects, configuring AI-Consent & ME4 human review, completing the RMAR walkthrough, issuing tickets, monitoring interviews & LLM usage, handling data withdrawals, and synthesizing SRS.'
                            : 'Panduan komprehensif bagi analis sistem dan administrator dalam mengelola proyek, mengonfigurasi AI-Consent & review ME4, menyelesaikan audit RMAR, menerbitkan tiket, memantau wawancara & penggunaan LLM, mengelola penarikan data, hingga menyintesis SRS.' }}
                    </p>
                </div>

                {{-- Quick Nav Switcher --}}
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('guide.stakeholder') }}" class="btn btn-sm btn-ghost border border-slate-200 normal-case gap-1.5 hover:bg-slate-100 text-slate-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ __('Stakeholder') }}
                    </a>
                    <a href="{{ route('guide.elicitor') }}" class="btn btn-sm btn-primary normal-case gap-1.5 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        {{ __('Elicitor / Admin') }}
                    </a>
                    <a href="{{ route('guide.faq') }}" class="btn btn-sm btn-ghost border border-slate-200 normal-case gap-1.5 hover:bg-slate-100 text-slate-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ app()->getLocale() === 'en' ? 'FAQ & Solutions' : 'FAQ & Solusi' }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            {{-- Table of Contents Sticky Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm sticky top-24 space-y-3">
                    <h3 class="font-bold text-xs uppercase tracking-wider text-slate-400">
                        {{ app()->getLocale() === 'en' ? 'Elicitor Table of Contents' : 'Daftar Isi Elicitor' }}
                    </h3>
                    <nav class="space-y-1 text-sm font-medium">
                        <a href="#peran-elicitor" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Analyst / Elicitor Role' : 'Peran Analis / Elicitor' }}
                        </a>
                        <a href="#login-admin" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Admin Login Access' : 'Akses Masuk Admin' }}
                        </a>
                        <a href="#dashboard-admin" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Analytics Dashboard' : 'Dashboard Analitik' }}
                        </a>
                        <a href="#manajemen-proyek" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Manage Elicitation Projects' : 'Kelola Proyek Elisitasi' }}
                        </a>
                        <a href="#ai-consent-me4" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'AI-Consent & ME4 Review' : 'AI-Consent & Review ME4' }}
                        </a>
                        <a href="#rmar-gatekeeper" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'RMAR Audit & Gatekeeper' : 'Audit RMAR & Gatekeeper' }}
                        </a>
                        <a href="#tiket-wawancara" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Ticket Configuration & SMART' : 'Konfigurasi Tiket & SMART' }}
                        </a>
                        <a href="#proto-persona" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Download Proto-Persona PDF' : 'Unduh PDF Proto-Persona' }}
                        </a>
                        <a href="#monitoring-live" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Monitoring & Elicitor Report' : 'Monitoring & Laporan Elicitor' }}
                        </a>
                        <a href="#penarikan-data" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Data Withdrawal & Export' : 'Penarikan Data & Ekspor' }}
                        </a>
                        <a href="#llm-monitoring" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'LLM API Usage Monitoring' : 'Monitoring API Key LLM' }}
                        </a>
                        <a href="#false-valid" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'False Valid Detection' : 'Deteksi False Valid' }}
                        </a>
                        <a href="#rag-knowledge" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'RAG Knowledge & Personas' : 'RAG Knowledge & Personas' }}
                        </a>
                        <a href="#resume-srs" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'SRS Resume Aggregation' : 'Agregasi Resume SRS' }}
                        </a>
                        <a href="#support-admin" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Helpdesk Support Chat' : 'Helpdesk Support Chat' }}
                        </a>
                    </nav>

                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('admin.login.form') }}" class="btn btn-sm btn-primary w-full normal-case">
                            {{ app()->getLocale() === 'en' ? 'Open Admin Panel' : 'Buka Admin Panel' }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- Main Sections --}}
            <div class="lg:col-span-3 space-y-8">

                @if(app()->getLocale() === 'en')
                    {{-- ENGLISH VERSION --}}

                    {{-- Analyst / Elicitor Role --}}
                    <section id="peran-elicitor" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                1
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Concept & Role of the Elicitor (System Analyst / Requirements Engineer)
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            <strong>Elicitors</strong> in the CORA system act as elicitation strategy designers and analytics quality supervisors. Elicitor responsibilities include:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3 text-sm">
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>1. Goal Planning:</strong> Formulate focused interview objectives tailored to software project requirements.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>2. Ticket Distribution:</strong> Issue unique time-bound access tickets for each stakeholder.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>3. AI Quality Supervision:</strong> Monitor live chats, audit anti-patterns (False Valid), and evaluate RAG Personas.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>4. SRS Synthesis:</strong> Aggregate all interview findings into a unified Software Requirements Specification (SRS) document.
                            </div>
                        </div>
                    </section>

                    {{-- Login & Dashboard --}}
                    <section id="login-admin" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                2
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Admin Login Access & Analytics Dashboard
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Admin login access is available via <strong>Admin Login</strong> on the homepage or via the <code>/admin/login</code> route.
                        </p>
                        <div id="dashboard-admin" class="border border-slate-200 bg-slate-50 rounded-2xl p-5 space-y-3">
                            <h4 class="font-bold text-slate-900 text-sm uppercase tracking-wider text-primary">Main Dashboard Metric Cards:</h4>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center text-xs">
                                <div class="bg-white p-3 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-base">Total Projects</div>
                                    <div class="text-slate-500 mt-0.5">Active projects</div>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-base">Stakeholders</div>
                                    <div class="text-slate-500 mt-0.5">Registered interviewees</div>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-base">Ongoing Sessions</div>
                                    <div class="text-slate-500 mt-0.5">Active interviews</div>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-base">Completed (AoC)</div>
                                    <div class="text-slate-500 mt-0.5">Confirmed summaries</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Manage Projects --}}
                    <section id="manajemen-proyek" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                3
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Requirements Elicitation Project Management
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Through the <strong>Admin Panel > Projects</strong> menu, you can create new elicitation project spaces by defining the Project Name, Scope Description, and Target Partner. Each project acts as an isolated workspace for its AI-Consent configuration, RMAR audit, tickets, transcripts, RAG knowledge bases, and SRS resumes.
                        </p>
                    </section>

                    {{-- AI-Consent & ME4 Human Review --}}
                    <section id="ai-consent-me4" class="bg-white border border-indigo-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-lg">
                                4
                            </div>
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Ethical Governance • ME1–ME4</span>
                                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                    AI-Consent Configuration &amp; ME4 Human Review Before Release
                                </h2>
                            </div>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Before issuing any interview ticket, Elicitors must configure the project's <strong>AI-Consent</strong> (<code>Projects &gt; Project Detail &gt; Manage AI-Consent</code>). Every approved field is automatically synchronized to the Stakeholder Consent Gateway, CORA's live LLM system prompt, and the Question Validator guardrails.
                        </p>
                        <div class="space-y-3 text-xs sm:text-sm">
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-1">
                                <strong class="text-slate-900">1. Upload Official Source Documents (.pdf, .doc, .docx, or .md):</strong>
                                <p class="text-slate-600">Upload the official <em>Explanatory Statement</em> and <em>Consent Form</em> (max 10 MB). You may optionally click <strong>Extract Draft from Documents (AI)</strong> to auto-fill draft fields from the uploaded files — results always remain in <strong>Draft</strong> status and warn you if the source document mentions audio/video/Zoom recording (since CORA is strictly <strong>text-only</strong>). Individual files can be deleted or the entire draft reset anytime.</p>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-1">
                                <strong class="text-slate-900">2. Complete All 6 Consent Sections (100% Required):</strong>
                                <p class="text-slate-600">Define Study Title &amp; Purpose, <strong>Permitted Topics</strong> &amp; <strong>Excluded/Prohibited Topics</strong> (e.g., National ID, home address, passwords — actively enforced by CORA's LLM &amp; validator), Participant Criteria, Risks/Benefits/Compensation, PIC &amp; Alternative Contacts, AI Provider &amp; Data Governance, Optional Permissions (Quotes &amp; Reuse — unchecked by default), Review/Withdrawal/Deletion SLA deadlines, and ME4 reviewer metadata.</p>
                            </div>
                            <div class="p-4 bg-indigo-50/70 rounded-2xl border border-indigo-200 space-y-1">
                                <strong class="text-indigo-950">3. Preview &amp; Passage-by-Passage Human Sign-off (ME4):</strong>
                                <p class="text-indigo-900/90">Open <strong>Preview &amp; Review ME4</strong> to inspect the exact stakeholder-facing wording passage by passage (<em>Approved</em>, <em>Edited</em>, or <em>Rejected</em>). Critical policy conflicts (such as claiming audio/video recording or unresolved rejected passages) automatically block release. Clicking <strong>Approve &amp; Publish (Sign-off ME4)</strong> freezes an immutable <code>published_snapshot</code> and displays the <strong>"Show who checked it"</strong> disclosure to participants. Any later edit reverts the working copy to <em>Draft</em> while keeping unreviewed edits hidden.</p>
                            </div>
                        </div>
                    </section>

                    {{-- RMAR Walkthrough & Dual Gatekeeper --}}
                    <section id="rmar-gatekeeper" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                5
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                RMAR Walkthrough Internal Audit &amp; Dual Ticket Gatekeeper
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Open <strong>RMAR Walkthrough</strong> from the project detail page to complete the 16-checkpoint ethical readiness audit across 4 dimensions:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>Reach (RE1–RE4):</strong> Participant access, responsive UI, language &amp; font size preferences (RE3), and non-digital/disconnect fallbacks.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>Meaning (ME1–ME4):</strong> Text-only clarity, separated permissions (default OFF), conflict checks, and ME4 human sign-off.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>Authority (AU1–AU4):</strong> Clear actor roles, pressure-free Ask/Decline buttons, supporter check (or documented N/A), and always-available Skip/Pause/Stop controls.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>Revision (RV1–RV4):</strong> Immediate backend state updates on Skip/Pause/Stop, explicit readiness confirmation on Resume (no auto-resume), and transcript review before analysis.
                            </div>
                        </div>
                        <div class="alert alert-info shadow-none bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span><strong>Dual Gatekeeper Rule:</strong> Interview ticket generation is automatically unlocked only when <strong>AI-Consent is Approved (100%, 0 conflicts)</strong> AND <strong>all 16 RMAR checkpoints are rated 2, 3, or N/A with a documented reason</strong> (zero 0/1 blockers).</span>
                        </div>
                    </section>

                    {{-- Ticket Configuration & SMART Goals --}}
                    <section id="tiket-wawancara" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                6
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Interview Ticket Issuance & SMART Goals Formulation
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            When issuing a new ticket, Elicitors configure crucial parameters that steer the AI interview focus:
                        </p>
                        <div class="space-y-3 text-xs sm:text-sm">
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                <strong>Role Label:</strong> Stakeholder's exact role in the project (e.g., <em>Department Head, Data Entry Clerk, Class Teacher</em>).
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                <strong>Interview Goals:</strong> Key topics that the AI must explore. Apply <em>SMART Goals</em> principles (Specific, Measurable, Action-oriented, Role-bounded).
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                <strong>Time Window:</strong> Start and end datetime boundary for ticket validity.
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                <strong>Proto-Persona Toggle:</strong> Activates demographic persona modeling so the AI engages empathetically.
                            </div>
                        </div>

                        <div class="alert alert-info shadow-none bg-blue-50 border border-blue-200 text-blue-900 text-xs sm:text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span><strong>Ticket Distribution:</strong> Click <em>Copy Link</em> to share the direct activation URL, or click <em>Send Email</em> to automatically send the ticket code to the stakeholder's inbox.</span>
                        </div>
                    </section>

                    {{-- Proto-Persona & Live Monitoring --}}
                    <section id="proto-persona" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                7
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Proto-Persona PDF, Live Monitoring &amp; Elicitor Consent Report
                            </h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">Proto-Persona PDF Document</strong>
                                <p class="text-xs text-slate-600">
                                    Click <em>Download Proto Persona</em> on the ticket table to export the official empathy profile encompassing demographics, pain points, goals, and technical competency.
                                </p>
                            </div>
                            <div id="monitoring-live" class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">3-Dimension Monitoring &amp; Elicitor Report</strong>
                                <p class="text-xs text-slate-600">
                                    Monitor each session across 3 independent consent states (<strong>Session</strong>, <strong>Transcript</strong>, and <strong>Data Permission</strong>). The <strong>Elicitor Report</strong> (Web &amp; PDF) includes a dedicated <strong>Consent Section</strong> showing permitted uses, exclusions (<em>without ever copying redacted text</em>), follow-up permission, and participant questions where you can reply directly.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Data Withdrawal & Filtered Export --}}
                    <section id="penarikan-data" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                8
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Data Withdrawal Management &amp; Filtered Analysis Export
                            </h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">Multi-Channel Data Withdrawal</strong>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Via <em>Admin Panel &gt; Data Withdrawal</em> (<code>/admin/withdrawals</code>), record participant withdrawal requests received via <strong>Web Form, Email, or Phone</strong> using only the unique Session Code (<code>CORA-XXXXXXXX</code>). Recording immediately blocks the session from analysis (<code>withdrawn</code>), and clicking <strong>Execute Deletion</strong> permanently deletes messages, corrections, and summaries while retaining only a minimum audit trail (without copying chat content).
                                </p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">Strict Analysis Filter &amp; JSON Export</strong>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Both <strong>Project SRS Resume</strong> and <strong>Analysis Export</strong> strictly include only sessions where <code>transcript_state = confirmed</code> <strong>AND</strong> <code>data_usage_state = allowed</code>. Corrected lines are used, redacted lines are stripped, and declined/withdrawn sessions appear only in the consent audit section without interview text.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- LLM API Monitoring --}}
                    <section id="llm-monitoring" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                9
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                LLM API Key &amp; Usage Monitoring
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Open <strong>Admin Panel &gt; LLM API Monitoring</strong> (<code>/admin/monitoring/llm-usage</code>) to monitor active provider/model status (e.g., OpenAI <code>gpt-4o-mini</code> &amp; <code>text-embedding-3-small</code>), daily request volume, token consumption, latency, success/error rate, estimated USD spend against your credit allowance, and configurable budget alert thresholds.
                        </p>
                    </section>

                    {{-- False Valid --}}
                    <section id="false-valid" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                10
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Question Quality Monitoring & False Valid Detection
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            The <strong>False Valid</strong> module (Admin Panel > False Valid) audits whether the CORA AI ever generated question drafts that violate quality benchmarks based on the <em>34 Interview Antipatterns</em> taxonomy (Bano et al., 2023).
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center text-xs">
                            <div class="bg-slate-50 border p-2.5 rounded-xl font-semibold">Total Detections</div>
                            <div class="bg-slate-50 border p-2.5 rounded-xl font-semibold text-primary">Success Rate (%)</div>
                            <div class="bg-slate-50 border p-2.5 rounded-xl font-semibold text-emerald-600">Repaired (Fixed)</div>
                            <div class="bg-slate-50 border p-2.5 rounded-xl font-semibold text-rose-600">Failed (Fallback)</div>
                        </div>
                        <p class="text-xs text-slate-500">
                            * The audit log records timestamps, raw AI drafts, antipattern violation codes (e.g., <code>MULTI_QUESTION</code>, <code>TOO_LONG</code>, <code>LEADING_QUESTION</code>), and auto-repaired questions.
                        </p>
                    </section>

                    {{-- RAG Knowledge & Personas --}}
                    <section id="rag-knowledge" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                11
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                RAG Knowledge Base & RAG Personas Evaluation (PPS Score)
                            </h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">🧠 RAG Knowledge Base</strong>
                                <p class="text-xs text-slate-600">
                                    Stores operational domain facts learned by the system across sessions to enrich AI understanding in subsequent interviews.
                                </p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">⭐ 7-Dimension Likert PPS Evaluation</strong>
                                <p class="text-xs text-slate-600">
                                    Highlights top-tier personas (5-Star Rating / PPS Score >= 7) evaluated across 7 dimensions (Credibility, Completeness, Clarity, Relevance, Empathy, Uniqueness, Consistency).
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Resume SRS & Support Chat --}}
                    <section id="resume-srs" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                12
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Project SRS Resume Aggregation & Helpdesk Support Chat
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            When stakeholders finish their interviews, confirm their transcript copy, and explicitly allow research analysis, Elicitors can open <strong>Analysis &amp; Reports</strong> and click <strong>Generate SRS Resume Now</strong>.
                        </p>
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs space-y-2">
                            <span class="font-bold text-slate-900 uppercase tracking-wider">Integrated SRS Document Structure:</span>
                            <ul class="list-disc pl-5 space-y-1 text-slate-700">
                                <li>Executive Project Summary</li>
                                <li>Stakeholder Matrix</li>
                                <li>Functional Requirements</li>
                                <li>Non-Functional Requirements (Speed, Security, Usability)</li>
                                <li>Cross-Role Consensus Analysis & Expectation Harmonization</li>
                                <li>Architecture Recommendations & MVP Release Roadmap + PDF Export</li>
                            </ul>
                        </div>

                        <div id="support-admin" class="p-4 bg-blue-50/50 border border-blue-200 rounded-2xl flex items-start gap-4">
                            <div class="text-3xl">🎧</div>
                            <div class="space-y-1 text-xs sm:text-sm">
                                <strong class="text-blue-900">Administrator Support Chat Service (Helpdesk Management)</strong>
                                <p class="text-slate-600">
                                    Via <em>Admin Panel > Support Chat</em>, administrators can monitor incoming stakeholder issue tickets in real-time with toast notifications and unread badges, reply with solutions, and close support tickets once resolved.
                                </p>
                            </div>
                        </div>
                    </section>

                @else
                    {{-- INDONESIAN VERSION --}}

                    {{-- Peran Elicitor --}}
                    <section id="peran-elicitor" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                1
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Konsep & Peran Elicitor (Analis Sistem / Perekayasa Kebutuhan)
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            <strong>Elicitor</strong> pada sistem CORA bertindak sebagai perancang strategi elisitasi dan pengawas kualitas analitik. Tugas Elicitor meliputi:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3 text-sm">
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>1. Perancangan Target (Goals):</strong> Merumuskan sasaran wawancara terfokus sesuai kebutuhan proyek perangkat lunak.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>2. Distribusi Tiket:</strong> Menerbitkan tiket akses unik berbatas waktu untuk setiap stakeholder.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>3. Pengawasan Mutu AI:</strong> Memantau live chat, mengaudit anti-pola (False Valid), dan mengevaluasi RAG Personas.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>4. Sintesis SRS:</strong> Menggabungkan seluruh hasil wawancara menjadi dokumen spesifikasi kebutuhan sistem terpadu (SRS).
                            </div>
                        </div>
                    </section>

                    {{-- Login & Dashboard --}}
                    <section id="login-admin" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                2
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Akses Masuk & Dashboard Analitik Admin
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Akses login admin dilakukan melalui menu <strong>Login Admin</strong> di beranda atau via rute <code>/admin/login</code>.
                        </p>
                        <div id="dashboard-admin" class="border border-slate-200 bg-slate-50 rounded-2xl p-5 space-y-3">
                            <h4 class="font-bold text-slate-900 text-sm uppercase tracking-wider text-primary">Kartu Metrik Dashboard Utama:</h4>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center text-xs">
                                <div class="bg-white p-3 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-base">Total Proyek</div>
                                    <div class="text-slate-500 mt-0.5">Jumlah proyek aktif</div>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-base">Stakeholder</div>
                                    <div class="text-slate-500 mt-0.5">Narasumber terdaftar</div>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-base">Sesi Berjalan</div>
                                    <div class="text-slate-500 mt-0.5">Wawancara aktif</div>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-slate-200">
                                    <div class="font-bold text-slate-900 text-base">Selesai (AoC)</div>
                                    <div class="text-slate-500 mt-0.5">Ringkasan disepakati</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Manajemen Proyek --}}
                    <section id="manajemen-proyek" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                3
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Manajemen Proyek Elisitasi Kebutuhan
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Melalui menu <strong>Admin Panel > Proyek</strong>, Anda dapat membuat ruang proyek elisitasi baru dengan mengisi Nama Proyek, Deskripsi Ruang Lingkup, dan Mitra Sasaran. Setiap proyek menjadi wadah terisolasi untuk konfigurasi AI-Consent, audit RMAR, seluruh tiket, transkrip, basis pengetahuan RAG, dan resume SRS.
                        </p>
                    </section>

                    {{-- AI-Consent & ME4 Human Review --}}
                    <section id="ai-consent-me4" class="bg-white border border-indigo-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-lg">
                                4
                            </div>
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Tata Kelola Etik • ME1–ME4</span>
                                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                    Konfigurasi AI-Consent &amp; Peninjauan Manusia ME4 Sebelum Rilis
                                </h2>
                            </div>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Sebelum menerbitkan tiket wawancara, Elicitor wajib melengkapi <strong>Konfigurasi AI-Consent</strong> (<code>Proyek &gt; Detail Proyek &gt; Kelola AI-Consent</code>). Seluruh isian yang disetujui akan otomatis tersinkron ke layar Consent Stakeholder, <em>system prompt</em> LLM CORA saat wawancara, serta <em>guardrail</em> Question Validator.
                        </p>
                        <div class="space-y-3 text-xs sm:text-sm">
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-1">
                                <strong class="text-slate-900">1. Unggah Dokumen Sumber Resmi (.pdf, .doc, .docx, atau .md):</strong>
                                <p class="text-slate-600">Unggah <em>Explanatory Statement</em> dan <em>Consent Form</em> resmi (maks. 10 MB). Anda juga dapat mengklik <strong>Ekstrak Draf dari Dokumen (AI)</strong> agar AI membantu mengisi kolom draf otomatis — hasil tetap berstatus <strong>Draft</strong> dan akan menampilkan peringatan adaptasi bila dokumen sumber menyebut rekaman audio/video/Zoom (karena CORA murni <strong>berbasis teks</strong>). Dokumen dapat dihapus per file atau direset seluruhnya kapan saja.</p>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200 space-y-1">
                                <strong class="text-slate-900">2. Lengkapi Seluruh 6 Seksi Konfigurasi (Wajib 100%):</strong>
                                <p class="text-slate-600">Isi Judul &amp; Tujuan Studi, <strong>Topik yang Diizinkan</strong> &amp; <strong>Topik yang Dilarang/Dikecualikan</strong> (misal NIK, alamat rumah, kata sandi — dipatuhi otomatis oleh LLM &amp; validator CORA), Kriteria Peserta, Risiko/Manfaat/Kompensasi, Kontak PIC &amp; Alternatif, Penyedia AI &amp; Tata Kelola Data, Opsi Kutipan/Penggunaan Ulang (default nonaktif), Tenggat Review/Penarikan/SLA Hapus, serta metadata pemeriksa ME4.</p>
                            </div>
                            <div class="p-4 bg-indigo-50/70 rounded-2xl border border-indigo-200 space-y-1">
                                <strong class="text-indigo-950">3. Preview &amp; Persetujuan Per Bagian (Sign-off ME4):</strong>
                                <p class="text-indigo-900/90">Buka <strong>Preview &amp; Review ME4</strong> untuk meninjau teks persis yang akan dilihat peserta bagian demi bagian (<em>Disetujui</em>, <em>Diedit</em>, atau <em>Ditolak</em>). Konflik kebijakan kritis (seperti klaim rekaman audio/video atau bagian yang masih berstatus Ditolak) otomatis memblokir publikasi. Klik <strong>Setujui &amp; Publikasikan (Sign-off ME4)</strong> untuk membekukan <code>published_snapshot</code> dan menampilkan blok transparansi <strong>"Show who checked it"</strong>. Revisi berikutnya otomatis kembali ke <em>Draft</em> dan tetap tersembunyi dari peserta sampai ditandatangani ulang.</p>
                            </div>
                        </div>
                    </section>

                    {{-- Audit RMAR & Dual Gatekeeper --}}
                    <section id="rmar-gatekeeper" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                5
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Audit Internal RMAR Walkthrough &amp; Dual Gatekeeper Tiket
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Buka menu <strong>RMAR Walkthrough</strong> dari halaman detail proyek untuk mengisi evaluasi kesiapan etik 16 <em>checkpoint</em> lintas 4 dimensi:
                        </p>
                        <div class="grid sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>Reach (RE1–RE4):</strong> Keterjangkauan peserta, antarmuka responsif, preferensi bahasa &amp; ukuran teks (RE3), serta kontak alternatif non-digital.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>Meaning (ME1–ME4):</strong> Kejelasan sifat murni teks, pemisahan izin opsional/analisis (default OFF), detektor konflik, dan <em>sign-off</em> ME4.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>Authority (AU1–AU4):</strong> Kejelasan peran aktor, tombol Tanya/Tolak tanpa tekanan, cek pendamping (atau alasan N/A terdokumentasi), serta kontrol Skip/Pause/Stop selalu aktif.
                            </div>
                            <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl">
                                <strong>Revision (RV1–RV4):</strong> Pembaruan status seketika saat Skip/Pause/Stop, konfirmasi kesiapan eksplisit saat Resume (tanpa auto-resume), serta review transkrip sebelum analisis.
                            </div>
                        </div>
                        <div class="alert alert-info shadow-none bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span><strong>Aturan Dual Gatekeeper:</strong> Pembuatan tiket wawancara hanya terbuka apabila <strong>AI-Consent sudah Disetujui (100%, 0 konflik)</strong> DAN <strong>seluruh 16 checkpoint RMAR bernilai 2, 3, atau N/A beralasan jelas</strong> (nol pemblokir nilai 0/1).</span>
                        </div>
                    </section>

                    {{-- Tiket & SMART Goals --}}
                    <section id="tiket-wawancara" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                6
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Penerbitan Tiket Wawancara & Perumusan SMART Goals
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Saat menerbitkan tiket baru, Elicitor menentukan parameter krusial yang mengarahkan fokus wawancara AI:
                        </p>
                        <div class="space-y-3 text-xs sm:text-sm">
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                <strong>Peran Spesifik (Role Label):</strong> Peran stakeholder dalam proyek (misal: <em>Kepala Dinas, Operator Entri, Guru Wali Kelas</em>).
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                <strong>Sasaran Wawancara (Goals):</strong> Rumusan topik yang wajib digali oleh AI. Terapkan prinsip <em>SMART Goals</em> (Specific, Measurable, Action-oriented, Role-bounded).
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                <strong>Time Window:</strong> Pengaturan tanggal/jam mulai (start time) dan batas berakhir (end time) berlakunya tiket.
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                                <strong>Toggle Proto-Persona:</strong> Mengaktifkan pemodelan profil demografi narasumber agar AI berdialog secara empatik.
                            </div>
                        </div>

                        <div class="alert alert-info shadow-none bg-blue-50 border border-blue-200 text-blue-900 text-xs sm:text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span><strong>Distribusi Tiket:</strong> Klik tombol <em>Salin Tautan</em> untuk membagikan tautan aktivasi langsung, atau klik tombol <em>Kirim Email</em> untuk mengirim kode tiket otomatis ke kotak masuk stakeholder.</span>
                        </div>
                    </section>

                    {{-- Proto-Persona & Live Monitoring --}}
                    <section id="proto-persona" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                7
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Unduh Proto-Persona, Monitoring 3 Dimensi &amp; Laporan Elicitor
                            </h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">Dokumen PDF Proto-Persona</strong>
                                <p class="text-xs text-slate-600">
                                    Klik tombol <em>Download Proto Persona</em> pada tabel tiket untuk mengunduh profil empati narasumber resmi yang mencakup demografi, pain points, goals, dan tingkat penguasaan teknologi.
                                </p>
                            </div>
                            <div id="monitoring-live" class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">Monitoring 3 Dimensi &amp; Laporan Elicitor</strong>
                                <p class="text-xs text-slate-600">
                                    Pantau setiap sesi berdasarkan 3 status independen (<strong>Sesi</strong>, <strong>Transkrip</strong>, dan <strong>Izin Data</strong>). Halaman <strong>Laporan Elicitor</strong> (Web &amp; PDF) menampilkan <strong>Bagian Persetujuan (Consent Section)</strong> berisi penggunaan yang diizinkan, pengecualian (<em>tanpa menyalin teks yang dihapus peserta</em>), izin <em>follow-up</em>, serta pertanyaan peserta yang bisa dibalas langsung.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Penarikan Data & Ekspor Terfilter --}}
                    <section id="penarikan-data" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                8
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Manajemen Penarikan Data &amp; Ekspor Analisis Terfilter
                            </h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">Penarikan Data Multi-Kanal</strong>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Melalui <em>Admin Panel &gt; Penarikan Data</em> (<code>/admin/withdrawals</code>), catat permohonan penarikan dari <strong>Form Web, Email, atau Telepon</strong> cukup dengan Kode Sesi unik (<code>CORA-XXXXXXXX</code>). Pencatatan langsung memblokir data dari riset (<code>withdrawn</code>), dan tombol <strong>Eksekusi Hapus</strong> menghapus permanen pesan, koreksi, dan ringkasan sambil menyimpan jejak audit minimum tanpa menyalin isi chat.
                                </p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">Filter Analisis Ketat &amp; Ekspor JSON</strong>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Baik <strong>Resume SRS Proyek</strong> maupun <strong>Analysis Export</strong> hanya menyertakan sesi berstatus <code>transcript_state = confirmed</code> <strong>DAN</strong> <code>data_usage_state = allowed</code>. Teks yang dipakai adalah versi terkoreksi, baris yang di-<em>redact</em> dibuang, dan sesi yang menolak/menarik data hanya tercatat di bagian audit pengecualian tanpa teks wawancara.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Monitoring API Key LLM --}}
                    <section id="llm-monitoring" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                9
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Monitoring API Key &amp; Usage LLM
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Buka menu <strong>Admin Panel &gt; Monitoring API LLM</strong> (<code>/admin/monitoring/llm-usage</code>) untuk memantau status provider &amp; model aktif (misal OpenAI <code>gpt-4o-mini</code> &amp; <code>text-embedding-3-small</code>), tren request harian, total token, latensi, tingkat keberhasilan/error, estimasi biaya USD terhadap batas kuota kredit, serta ambang peringatan anggaran.
                        </p>
                    </section>

                    {{-- False Valid --}}
                    <section id="false-valid" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                10
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Monitoring Kualitas Pertanyaan & Deteksi False Valid
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Modul <strong>False Valid</strong> (menu Admin Panel > False Valid) mengawasi apakah AI CORA pernah merumuskan draf pertanyaan yang melanggar standar kualitas berdasarkan taksonomi <em>34 Anti-Pola Wawancara</em> (Bano et al., 2023).
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center text-xs">
                            <div class="bg-slate-50 border p-2.5 rounded-xl font-semibold">Total Deteksi</div>
                            <div class="bg-slate-50 border p-2.5 rounded-xl font-semibold text-primary">Success Rate (%)</div>
                            <div class="bg-slate-50 border p-2.5 rounded-xl font-semibold text-emerald-600">Repaired (Fixed)</div>
                            <div class="bg-slate-50 border p-2.5 rounded-xl font-semibold text-rose-600">Failed (Fallback)</div>
                        </div>
                        <p class="text-xs text-slate-500">
                            * Tabel audit mencatat waktu kejadian, draf pertanyaan awal, kode pelanggaran (misal: <code>MULTI_QUESTION</code>, <code>TOO_LONG</code>, <code>LEADING_QUESTION</code>), dan kalimat hasil perbaikan otomatis.
                        </p>
                    </section>

                    {{-- RAG Knowledge & Personas --}}
                    <section id="rag-knowledge" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                11
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                RAG Knowledge Base & Evaluasi RAG Personas (Skor PPS)
                            </h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">🧠 Basis Pengetahuan RAG</strong>
                                <p class="text-xs text-slate-600">
                                    Menyimpan fakta domain operasional yang dipelajari dan diserap oleh sistem selama sesi berlangsung untuk memperkaya pemahaman AI pada sesi-sesi berikutnya.
                                </p>
                            </div>
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">⭐ Evaluasi PPS Likert 7 Dimensi</strong>
                                <p class="text-xs text-slate-600">
                                    Menampilkan persona berkualitas tinggi (Rating 5 Bintang / Skor PPS >= 7) dengan evaluasi ilmiah Likert 7 dimensi (Kredibilitas, Kelengkapan, Keterbacaan, Relevansi, Empati, Keunikan, Konsistensi).
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Resume SRS & Support Chat --}}
                    <section id="resume-srs" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                12
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Agregasi Resume SRS Proyek & Layanan Support Chat
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Ketika stakeholder telah menyelesaikan wawancara, mengonfirmasi salinan transkrip, serta mengizinkan penggunaan data untuk analisis riset, Elicitor dapat membuka menu <strong>Analisis &amp; Laporan</strong> lalu mengklik tombol <strong>Gabungkan Resume Sekarang</strong>.
                        </p>
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs space-y-2">
                            <span class="font-bold text-slate-900 uppercase tracking-wider">Struktur Naskah Dokumen SRS Terpadu:</span>
                            <ul class="list-disc pl-5 space-y-1 text-slate-700">
                                <li>Ringkasan Eksekutif Proyek (Executive Summary)</li>
                                <li>Matriks Pemetaan Stakeholder (Stakeholder Matrix)</li>
                                <li>Kebutuhan Fungsional Sistem (Functional Requirements)</li>
                                <li>Kebutuhan Non-Fungsional (Non-Functional Requirements: kecepatan, keamanan, usability)</li>
                                <li>Analisis Konsensus & Penyelesaian Perbedaan Ekspektasi Antar-Peran</li>
                                <li>Rekomendasi Arsitektur & Prioritas Rilis (MVP Roadmap) + Ekspor PDF</li>
                            </ul>
                        </div>

                        <div id="support-admin" class="p-4 bg-blue-50/50 border border-blue-200 rounded-2xl flex items-start gap-4">
                            <div class="text-3xl">🎧</div>
                            <div class="space-y-1 text-xs sm:text-sm">
                                <strong class="text-blue-900">Layanan Support Chat Administrator (Helpdesk Management)</strong>
                                <p class="text-slate-600">
                                    Melalui menu <em>Admin Panel > Support Chat</em>, admin dapat memantau pesan masuk kendala dari narasumber secara real-time disertai notifikasi toast dan badge unread, membalas chat solusi, serta menutup tiket bantuan jika kendala sudah terselesaikan.
                                </p>
                            </div>
                        </div>
                    </section>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection
