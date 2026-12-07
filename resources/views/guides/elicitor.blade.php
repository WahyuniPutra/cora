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
                            ? 'Comprehensive guide for system analysts and administrators in managing projects, issuing tickets, monitoring interviews, auditing AI quality, and synthesizing SRS.'
                            : 'Panduan komprehensif bagi analis sistem dan administrator dalam mengelola proyek, menerbitkan tiket, memantau wawancara, mengaudit kualitas AI, hingga menyintesis SRS.' }}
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
                        <a href="#tiket-wawancara" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Ticket Configuration & SMART' : 'Konfigurasi Tiket & SMART' }}
                        </a>
                        <a href="#proto-persona" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Download Proto-Persona PDF' : 'Unduh PDF Proto-Persona' }}
                        </a>
                        <a href="#monitoring-live" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Live Monitoring & Transcripts' : 'Live Monitoring & Transkrip' }}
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
                            Through the <strong>Admin Panel > Projects</strong> menu, you can create new elicitation project spaces by defining the Project Name, Scope Description, and Target Partner. Each project acts as an isolated workspace for its tickets, transcripts, RAG knowledge bases, and SRS resumes.
                        </p>
                    </section>

                    {{-- Ticket Configuration & SMART Goals --}}
                    <section id="tiket-wawancara" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                4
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
                                5
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Download Proto-Persona & Live Conversation Monitoring
                            </h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">📄 Proto-Persona PDF Document</strong>
                                <p class="text-xs text-slate-600">
                                    Click <em>Download Proto Persona</em> on the ticket table to export the official empathy profile encompassing demographics, pain points, goals, and technical competency.
                                </p>
                            </div>
                            <div id="monitoring-live" class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">👁️ Live Monitoring & Transcripts</strong>
                                <p class="text-xs text-slate-600">
                                    Monitor ongoing conversations in real-time. You can also export full interview transcripts to official PDF documents.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- False Valid --}}
                    <section id="false-valid" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                6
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
                                7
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
                                8
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Project SRS Resume Aggregation & Helpdesk Support Chat
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            When stakeholders finish their interviews, Elicitors can open <strong>Analysis & Reports</strong> and click <strong>Generate SRS Resume Now</strong>.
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
                            Melalui menu <strong>Admin Panel > Proyek</strong>, Anda dapat membuat ruang proyek elisitasi baru dengan mengisi Nama Proyek, Deskripsi Ruang Lingkup, dan Mitra Sasaran. Setiap proyek menjadi wadah terisolasi untuk seluruh tiket, transkrip, basis pengetahuan RAG, dan resume SRS.
                        </p>
                    </section>

                    {{-- Tiket & SMART Goals --}}
                    <section id="tiket-wawancara" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                4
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
                                5
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Unduh Proto-Persona & Live Monitoring Percakapan
                            </h2>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">📄 Dokumen PDF Proto-Persona</strong>
                                <p class="text-xs text-slate-600">
                                    Klik tombol <em>Download Proto Persona</em> pada tabel tiket untuk mengunduh profil empati narasumber resmi yang mencakup demografi, pain points, goals, dan tingkat penguasaan teknologi.
                                </p>
                            </div>
                            <div id="monitoring-live" class="p-4 bg-slate-50 border border-slate-200 rounded-2xl space-y-2">
                                <strong class="text-slate-900 font-bold">👁️ Live Monitoring & Transkrip</strong>
                                <p class="text-xs text-slate-600">
                                    Pantau percakapan yang sedang berlangsung secara real-time. Anda juga dapat mengekspor naskah percakapan lengkap ke dokumen PDF resmi transkrip wawancara.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- False Valid --}}
                    <section id="false-valid" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                6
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
                                7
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
                                8
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Agregasi Resume SRS Proyek & Layanan Support Chat
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Ketika stakeholder telah menyelesaikan wawancara, Elicitor dapat membuka menu <strong>Analisis & Laporan</strong> lalu mengklik tombol <strong>Gabungkan Resume Sekarang</strong>.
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
