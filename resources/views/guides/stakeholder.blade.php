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
                        {{ app()->getLocale() === 'en' ? 'Stakeholder User Guide' : 'Panduan Penggunaan untuk Stakeholder' }}
                    </h1>
                    <p class="text-slate-600 text-sm sm:text-base max-w-2xl">
                        {{ app()->getLocale() === 'en' 
                            ? 'Step-by-step guide for interviewees in software requirements elicitation sessions with the CORA AI Assistant.' 
                            : 'Panduan langkah demi langkah bagi narasumber dalam mengikuti wawancara elisitasi kebutuhan perangkat lunak bersama Asisten AI CORA.' }}
                    </p>
                </div>

                {{-- Quick Nav Switcher --}}
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('guide.stakeholder') }}" class="btn btn-sm btn-primary normal-case gap-1.5 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ __('Stakeholder') }}
                    </a>
                    <a href="{{ route('guide.elicitor') }}" class="btn btn-sm btn-ghost border border-slate-200 normal-case gap-1.5 hover:bg-slate-100 text-slate-700">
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

        {{-- Content Grid: Sidebar navigation + Main text --}}
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            {{-- Table of Contents Sticky Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm sticky top-24 space-y-3">
                    <h3 class="font-bold text-xs uppercase tracking-wider text-slate-400">
                        {{ app()->getLocale() === 'en' ? 'Guide Table of Contents' : 'Daftar Isi Panduan' }}
                    </h3>
                    <nav class="space-y-1 text-sm font-medium">
                        <a href="#konsep" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Concept & Role' : 'Konsep & Peran' }}
                        </a>
                        <a href="#registrasi" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Account Registration' : 'Registrasi Akun' }}
                        </a>
                        <a href="#login" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Account Login' : 'Masuk ke Akun' }}
                        </a>
                        <a href="#dashboard" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Stakeholder Dashboard' : 'Dashboard Stakeholder' }}
                        </a>
                        <a href="#tiket" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Ticket Code Activation' : 'Aktivasi Kode Tiket' }}
                        </a>
                        <a href="#konteks" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Filling 5 Context Dimensions' : 'Mengisi 5 Dimensi Konteks' }}
                        </a>
                        <a href="#wawancara" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Chat Session & Answering Tips' : 'Sesi Chat & Tips Menjawab' }}
                        </a>
                        <a href="#aoc" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Summary Confirmation (AoC)' : 'Konfirmasi Ringkasan (AoC)' }}
                        </a>
                        <a href="#riwayat" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Interview History' : 'Riwayat Wawancara' }}
                        </a>
                        <a href="#support" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Live Support' : 'Bantuan Langsung' }}
                        </a>
                    </nav>

                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('stakeholder.register') }}" class="btn btn-sm btn-primary w-full normal-case">
                            {{ app()->getLocale() === 'en' ? 'Register Now' : 'Daftar Sekarang' }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- Main Tutorial Details --}}
            <div class="lg:col-span-3 space-y-8">

                @if(app()->getLocale() === 'en')
                    {{-- ENGLISH VERSION --}}

                    {{-- Concept --}}
                    <section id="konsep" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                1
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Concept & Role of Stakeholders in the CORA System
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            In software development, <strong>Stakeholders</strong> (interviewees) are those who best understand real workflows, daily requirements, and field obstacles. On the CORA platform, you do not need to attend rigid face-to-face meetings. Instead, you engage in a conversational, friendly dialogue with an adaptive <strong>Digital AI Assistant</strong> through an interactive chat interface.
                        </p>
                        <div class="grid sm:grid-cols-3 gap-4 pt-2">
                            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-center">
                                <div class="text-2xl mb-1">⏱️</div>
                                <div class="font-bold text-slate-800 text-sm">Flexible Timing</div>
                                <div class="text-xs text-slate-500 mt-1">Participate 24/7 anytime during the active project ticket window.</div>
                            </div>
                            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-center">
                                <div class="text-2xl mb-1">💬</div>
                                <div class="font-bold text-slate-800 text-sm">Conversational Tone</div>
                                <div class="text-xs text-slate-500 mt-1">Simply tell your stories without worrying about complicated technical jargon.</div>
                            </div>
                            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-center">
                                <div class="text-2xl mb-1">🔒</div>
                                <div class="font-bold text-slate-800 text-sm">Safe & Confidential</div>
                                <div class="text-xs text-slate-500 mt-1">All conversations are secure and accessible only to authorized project analysts.</div>
                            </div>
                        </div>
                    </section>

                    {{-- Registration --}}
                    <section id="registrasi" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                2
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                New Stakeholder Account Registration (Internal Layer)
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            Before starting your first interview, you will need to create a stakeholder account. The demographic data you provide helps build the <em>Internal Layer</em> of your persona so the AI assistant can adapt its language and level of formality to your context.
                        </p>
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 space-y-3">
                            <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-primary">Registration Steps:</h4>
                            <ol class="list-decimal pl-5 space-y-2 text-sm text-slate-700 leading-relaxed">
                                <li>Open the CORA web application and click <strong>Register</strong> or <strong>Log in as Stakeholder</strong> on the homepage.</li>
                                <li>Select <strong>Register here</strong> at the bottom of the login form.</li>
                                <li>Fill in your basic account details: <strong>Full Name</strong>, <strong>Email Address</strong>, and <strong>Password</strong> (minimum 8 characters).</li>
                                <li>Complete your demographic profile:
                                    <ul class="list-disc pl-5 mt-1 space-y-1 text-slate-600">
                                        <li><strong>Institution / Partner:</strong> Your workplace/organization (e.g., <em>Agriculture Department, Farmer Group, Elementary School</em>).</li>
                                        <li><strong>Job Title / Role:</strong> Your professional position (e.g., <em>Department Head, Teacher, Admin Staff</em>).</li>
                                        <li><strong>Date of Birth & Gender</strong>.</li>
                                        <li><strong>Latest Education:</strong> Formal education level.</li>
                                        <li><strong>Employment Status, Geographic Location, & Family Environment</strong>.</li>
                                    </ul>
                                </li>
                                <li>Click the blue <strong>Register Account</strong> button to complete the process.</li>
                            </ol>
                        </div>
                        <div class="alert alert-info shadow-none bg-blue-50 border border-blue-200 text-blue-900 text-xs sm:text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span><strong>Data Privacy Guarantee:</strong> All demographic data you enter is kept confidential and used solely by the AI to personalize the interview question flow.</span>
                        </div>
                    </section>

                    {{-- Login --}}
                    <section id="login" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                3
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Account Login (Stakeholder Login)
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            Once registered, you can log into your account anytime following these steps:
                        </p>
                        <ul class="space-y-2 text-sm text-slate-700">
                            <li class="flex items-start gap-2">
                                <span class="badge badge-primary badge-sm mt-0.5">1</span>
                                <span>Go to the CORA homepage and click <strong>Stakeholder Login</strong>.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="badge badge-primary badge-sm mt-0.5">2</span>
                                <span>Enter your <strong>Email Address</strong> and <strong>Password</strong>.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="badge badge-primary badge-sm mt-0.5">3</span>
                                <span>Check <em>Remember Me</em> if you are using a personal device.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="badge badge-primary badge-sm mt-0.5">4</span>
                                <span>Click <strong>Log In</strong> to open your Dashboard.</span>
                            </li>
                        </ul>
                    </section>

                    {{-- Dashboard --}}
                    <section id="dashboard" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                4
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Exploring the Stakeholder Dashboard
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            The Stakeholder Dashboard is your control center once logged in. On this page you will find:
                        </p>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50">
                                <div class="font-bold text-slate-800 text-sm mb-1">📊 Session Statistics</div>
                                <p class="text-xs text-slate-600">Displays Total Interviews, Ongoing Sessions, and Completed Sessions.</p>
                            </div>
                            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50">
                                <div class="font-bold text-slate-800 text-sm mb-1">🎫 Join New Project</div>
                                <p class="text-xs text-slate-600">Quick button at the top to enter a new interview project ticket code.</p>
                            </div>
                            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50">
                                <div class="font-bold text-slate-800 text-sm mb-1">🗂️ Project History</div>
                                <p class="text-xs text-slate-600">Project cards with project name, assigned role, status badge, and Continue / View Chat button.</p>
                            </div>
                        </div>
                    </section>

                    {{-- Ticket & 5 Dimensions Context --}}
                    <section id="tiket" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                5
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Joining a Project & Filling the 5 Context Dimensions
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            To join an interview, you need an <strong>Interview Ticket Code</strong> (e.g., <code>M6QMYASXKZ</code>) provided by the system analyst (Elicitor) via email or direct invitation.
                        </p>
                        
                        <div id="konteks" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 space-y-4">
                            <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                                <span>📝</span> Initial 5 Context Dimensions (External Layer):
                            </h3>
                            <p class="text-xs text-slate-500">
                                This information helps the AI understand your workplace environment and challenges before the dialogue starts:
                            </p>

                            <div class="space-y-3 text-sm">
                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">1. Role & Daily Routine Story (Required):</span>
                                    <p class="text-xs text-slate-600 mt-1">Describe your typical day-to-day workflow.</p>
                                    <div class="text-xs bg-slate-100 p-2 rounded-lg text-slate-700 mt-1 font-mono italic">
                                        Example: "I am a 4th grade teacher. Every day I teach 32 students, record daily attendance, and grade assignments."
                                    </div>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">2. Current Pain Points & Challenges (Required):</span>
                                    <p class="text-xs text-slate-600 mt-1">Describe factors that slow down your work or cause errors.</p>
                                    <div class="text-xs bg-slate-100 p-2 rounded-lg text-slate-700 mt-1 font-mono italic">
                                        Example: "Frequent mistakes when calculating averages manually. Physical grade books get damaged or left behind."
                                    </div>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">3. Expectations for the New System / Goals (Required):</span>
                                    <p class="text-xs text-slate-600 mt-1">Features and capabilities you wish to have in the new application.</p>
                                    <div class="text-xs bg-slate-100 p-2 rounded-lg text-slate-700 mt-1 font-mono italic">
                                        Example: "I want a web-based app accessible on mobile that automatically ranks classes and prints report cards in 1 click."
                                    </div>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">4. Tech Proficiency Level (Required selection):</span>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 mt-1 text-xs">
                                        <div class="p-2 border rounded-lg bg-slate-50"><strong>Low:</strong> Beginner / needs straightforward step-by-step guidance.</div>
                                        <div class="p-2 border rounded-lg bg-slate-50"><strong>Moderate:</strong> Familiar with WhatsApp, Word, email.</div>
                                        <div class="p-2 border rounded-lg bg-slate-50"><strong>High:</strong> Advanced digital systems & cloud tools user.</div>
                                    </div>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">5. Main Motivation (Required):</span>
                                    <div class="text-xs bg-slate-100 p-2 rounded-lg text-slate-700 mt-1 font-mono italic">
                                        Example: "So grading is finished quickly, giving me more time to focus on student mentoring."
                                    </div>
                                </div>
                            </div>

                            <p class="text-xs text-slate-600">
                                After completing the 5 points above, click <strong>Start Interview</strong> to enter the Chat Room.
                            </p>
                        </div>
                    </section>

                    {{-- Interview Session & Tips --}}
                    <section id="wawancara" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                6
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Conducting Interview Sessions in Chat Room & Answering Tips
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            The Interview Room is styled like a modern instant messaging app. AI assistant messages appear on the left, and your responses on the right.
                        </p>

                        <div class="border border-blue-200 bg-blue-50/50 rounded-2xl p-5 space-y-3">
                            <h4 class="font-bold text-blue-900 text-sm uppercase tracking-wider flex items-center gap-1.5">
                                <span>💡</span> Tips for Answering AI Assistant Questions Effectively:
                            </h4>
                            <div class="grid sm:grid-cols-2 gap-3 text-xs sm:text-sm text-slate-700">
                                <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                    <strong>Be Honest & Open:</strong> Freely describe real day-to-day challenges without hesitation.
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                    <strong>Explain Sequentially:</strong> When asked about procedures, describe them chronologically from start to finish.
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                    <strong>Give Concrete Examples:</strong> Specific real-world examples make requirements clearer (e.g., lost file incidents).
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                    <strong>Clarify When Needed:</strong> If the AI summarizes something inaccurately, simply correct it in your next reply.
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- AoC --}}
                    <section id="aoc" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                7
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Requirements Summary Confirmation (Agreement of Communication / AoC)
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            After all topics are explored, the interview reaches the final phase: <strong>Agreement of Communication (AoC)</strong>. The AI will summarize your requirement points and request your validation.
                        </p>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl space-y-1">
                                <strong class="text-emerald-900 font-bold">1. Approving the Summary:</strong>
                                <p class="text-xs text-emerald-800">If the summary is complete and correct, type "Agreed" or "Looks good", then click <strong>Send Confirmation</strong>.</p>
                            </div>
                            <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl space-y-1">
                                <strong class="text-amber-900 font-bold">2. Providing Corrections / Additions:</strong>
                                <p class="text-xs text-amber-800">If anything is missing or inaccurate, type your feedback. The AI will update its summary draft automatically.</p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500">
                            * Once approved, the session status updates to <strong>Completed</strong> and the summary is permanently saved.
                        </p>
                    </section>

                    {{-- History & Support Chat --}}
                    <section id="riwayat" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                8
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Interview Session History & Live Support Service
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            You can review your complete interview history and requirements summary anytime via the <strong>My Interviews</strong> menu in the navigation bar.
                        </p>
                        <div id="support" class="p-4 bg-slate-50 border border-slate-200 rounded-2xl flex items-start gap-4">
                            <div class="text-3xl">💬</div>
                            <div class="space-y-1 text-xs sm:text-sm">
                                <strong class="text-slate-900">Live Support Chat</strong>
                                <p class="text-slate-600">
                                    If you experience technical issues (such as invalid ticket codes or connection errors), click the blue round help button at the bottom-right of the screen to chat directly with our helpdesk administrators.
                                </p>
                            </div>
                        </div>
                    </section>

                @else
                    {{-- INDONESIAN VERSION --}}

                    {{-- Konsep --}}
                    <section id="konsep" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                1
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Konsep & Peran Stakeholder dalam Sistem CORA
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            Dalam pengembangan perangkat lunak, <strong>Stakeholder</strong> (narasumber) adalah pihak yang paling memahami alur kerja, kebutuhan, dan kendala nyata di lapangan. Pada platform CORA, Anda tidak perlu mengikuti wawancara tatap muka yang kaku. Anda akan berdialog langsung secara santai dengan <strong>Asisten Digital AI</strong> yang adaptif melalui antarmuka chat.
                        </p>
                        <div class="grid sm:grid-cols-3 gap-4 pt-2">
                            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-center">
                                <div class="text-2xl mb-1">⏱️</div>
                                <div class="font-bold text-slate-800 text-sm">Waktu Fleksibel</div>
                                <div class="text-xs text-slate-500 mt-1">Dapat diisi kapan saja 24/7 selama masa aktif tiket proyek.</div>
                            </div>
                            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-center">
                                <div class="text-2xl mb-1">💬</div>
                                <div class="font-bold text-slate-800 text-sm">Bahasa Santai</div>
                                <div class="text-xs text-slate-500 mt-1">Cukup bercerita apa adanya tanpa istilah teknis database yang rumit.</div>
                            </div>
                            <div class="bg-slate-50 border border-slate-100 rounded-2xl p-4 text-center">
                                <div class="text-2xl mb-1">🔒</div>
                                <div class="font-bold text-slate-800 text-sm">Aman & Terjaga</div>
                                <div class="text-xs text-slate-500 mt-1">Seluruh percakapan terlindungi dan hanya dapat dilihat oleh tim analis resmi.</div>
                            </div>
                        </div>
                    </section>

                    {{-- Registrasi Akun --}}
                    <section id="registrasi" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                2
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Registrasi Akun Stakeholder Baru (Internal Layer)
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            Sebelum memulai sesi wawancara pertama kali, Anda perlu membuat akun stakeholder. Data demografi yang Anda masukkan digunakan oleh sistem untuk membangun <em>Internal Layer</em> persona, sehingga asisten AI dapat menyesuaikan gaya bahasa dan tingkat formalitas dialog.
                        </p>
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 space-y-3">
                            <h4 class="font-bold text-slate-800 text-sm uppercase tracking-wider text-primary">Langkah-langkah Registrasi:</h4>
                            <ol class="list-decimal pl-5 space-y-2 text-sm text-slate-700 leading-relaxed">
                                <li>Buka halaman web resmi CORA lalu klik tombol <strong>Daftar</strong> atau tombol <strong>Masuk Sebagai Stakeholder</strong> di beranda.</li>
                                <li>Pilih menu <strong>Daftar di sini</strong> pada bagian bawah formulir login.</li>
                                <li>Isi informasi akun dasar: <strong>Nama Lengkap</strong>, <strong>Alamat Email</strong>, dan <strong>Password</strong> (minimal 8 karakter).</li>
                                <li>Lengkapi data profil demografi:
                                    <ul class="list-disc pl-5 mt-1 space-y-1 text-slate-600">
                                        <li><strong>Institusi / Mitra:</strong> Nama instansi tempat Anda bekerja (contoh: <em>Dinas Pertanian, Kelompok Tani, Sekolah SD</em>).</li>
                                        <li><strong>Pekerjaan / Jabatan:</strong> Peran kerja Anda (contoh: <em>Kepala Dinas, Guru Kelas, Staff Admin</em>).</li>
                                        <li><strong>Tanggal Lahir & Jenis Kelamin</strong>.</li>
                                        <li><strong>Pendidikan Terakhir:</strong> Tingkat pendidikan formal.</li>
                                        <li><strong>Status Pekerjaan, Lokasi Geografis, & Lingkungan Keluarga</strong>.</li>
                                    </ul>
                                </li>
                                <li>Klik tombol biru <strong>Daftar Akun</strong> untuk menyelesaikan proses.</li>
                            </ol>
                        </div>
                        <div class="alert alert-info shadow-none bg-blue-50 border border-blue-200 text-blue-900 text-xs sm:text-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span><strong>Jaminan Privasi Data:</strong> Seluruh data demografis yang Anda masukkan dijamin aman dan hanya digunakan oleh AI untuk mempersonalisasi alur pertanyaan wawancara.</span>
                        </div>
                    </section>

                    {{-- Login --}}
                    <section id="login" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                3
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Masuk ke Akun (Login Stakeholder)
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            Setelah berhasil mendaftar, Anda bisa masuk ke akun kapan saja dengan langkah berikut:
                        </p>
                        <ul class="space-y-2 text-sm text-slate-700">
                            <li class="flex items-start gap-2">
                                <span class="badge badge-primary badge-sm mt-0.5">1</span>
                                <span>Buka halaman utama Web CORA lalu klik tombol <strong>Login Stakeholder</strong>.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="badge badge-primary badge-sm mt-0.5">2</span>
                                <span>Masukkan <strong>Alamat Email</strong> dan <strong>Password</strong> Anda.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="badge badge-primary badge-sm mt-0.5">3</span>
                                <span>Centang <em>Ingat Saya</em> jika Anda menggunakan perangkat pribadi.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="badge badge-primary badge-sm mt-0.5">4</span>
                                <span>Klik tombol <strong>Masuk ke Sistem</strong> untuk membuka Dashboard Anda.</span>
                            </li>
                        </ul>
                    </section>

                    {{-- Dashboard --}}
                    <section id="dashboard" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                4
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Mengenal & Menjelajahi Dashboard Stakeholder
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            Dashboard Stakeholder adalah pusat kendali Anda setelah berhasil masuk ke sistem. Pada halaman ini terdapat:
                        </p>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50">
                                <div class="font-bold text-slate-800 text-sm mb-1">📊 Statistik Sesi</div>
                                <p class="text-xs text-slate-600">Menampilkan jumlah Total Wawancara, Sesi Berlangsung (ongoing), dan Sesi Selesai (completed).</p>
                            </div>
                            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50">
                                <div class="font-bold text-slate-800 text-sm mb-1">🎫 Gabung Proyek Baru</div>
                                <p class="text-xs text-slate-600">Tombol cepat di bagian atas untuk memasukkan kode tiket proyek wawancara baru.</p>
                            </div>
                            <div class="border border-slate-200 rounded-2xl p-4 bg-slate-50">
                                <div class="font-bold text-slate-800 text-sm mb-1">🗂️ Riwayat Proyek</div>
                                <p class="text-xs text-slate-600">Daftar kartu proyek lengkap dengan nama proyek, peran, lencana status, serta tombol Lanjutkan / Lihat Chat.</p>
                            </div>
                        </div>
                    </section>

                    {{-- Tiket & 5 Dimensi Konteks --}}
                    <section id="tiket" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                5
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Bergabung ke Proyek & Mengisi 5 Dimensi Konteks
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            Untuk mengikuti wawancara, Anda memerlukan <strong>Kode Tiket Wawancara</strong> (contoh: <code>M6QMYASXKZ</code>) yang diberikan oleh analis sistem (Elicitor) melalui email atau pesan resmi.
                        </p>
                        
                        <div id="konteks" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 space-y-4">
                            <h3 class="font-bold text-slate-900 text-base flex items-center gap-2">
                                <span>📝</span> Formulir 5 Dimensi Konteks Awal (External Layer):
                            </h3>
                            <p class="text-xs text-slate-500">
                                Informasi ini membantu AI memahami lingkungan kerja dan kendala Anda sebelum percakapan dimulai:
                            </p>

                            <div class="space-y-3 text-sm">
                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">1. Peran & Cerita Rutinitas Harian (Wajib):</span>
                                    <p class="text-xs text-slate-600 mt-1">Ceritakan alur kerja yang biasa Anda lakukan sehari-hari.</p>
                                    <div class="text-xs bg-slate-100 p-2 rounded-lg text-slate-700 mt-1 font-mono italic">
                                        Contoh: "Saya guru wali kelas IV SD. Setiap hari saya mengajar, merekap absensi 32 murid, dan mengoreksi tugas harian."
                                    </div>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">2. Kendala & Masalah Saat Ini / Pain Points (Wajib):</span>
                                    <p class="text-xs text-slate-600 mt-1">Tuliskan hal-hal yang membuat pekerjaan Anda lambat atau rawan salah.</p>
                                    <div class="text-xs bg-slate-100 p-2 rounded-lg text-slate-700 mt-1 font-mono italic">
                                        Contoh: "Sering salah saat menghitung nilai rata-rata manual. Buku nilai fisik rawan rusak atau tertinggal."
                                    </div>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">3. Harapan untuk Aplikasi Baru / Goals (Wajib):</span>
                                    <p class="text-xs text-slate-600 mt-1">Fitur yang Anda inginkan ada di sistem baru.</p>
                                    <div class="text-xs bg-slate-100 p-2 rounded-lg text-slate-700 mt-1 font-mono italic">
                                        Contoh: "Saya ingin aplikasi berbasis web yang bisa diakses di HP, otomatis menghitung peringkat kelas, dan cetak rapor 1 klik."
                                    </div>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">4. Tingkat Penguasaan Teknologi (Wajib dipilih):</span>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 mt-1 text-xs">
                                        <div class="p-2 border rounded-lg bg-slate-50"><strong>Rendah:</strong> Pemula / butuh bimbingan sederhana.</div>
                                        <div class="p-2 border rounded-lg bg-slate-50"><strong>Menengah:</strong> Terbiasa WA, Word, email.</div>
                                        <div class="p-2 border rounded-lg bg-slate-50"><strong>Tinggi:</strong> Mahir sistem informasi internet.</div>
                                    </div>
                                </div>

                                <div class="p-3 bg-white rounded-xl border border-slate-200">
                                    <span class="font-bold text-slate-900">5. Motivasi Utama (Wajib):</span>
                                    <div class="text-xs bg-slate-100 p-2 rounded-lg text-slate-700 mt-1 font-mono italic">
                                        Contoh: "Agar pekerjaan rekap selesai cepat sehingga saya punya waktu lebih banyak fokus membimbing murid."
                                    </div>
                                </div>
                            </div>

                            <p class="text-xs text-slate-600">
                                Setelah mengisi 5 poin di atas, klik tombol <strong>Mulai Wawancara</strong> untuk masuk ke Chat Room.
                            </p>
                        </div>
                    </section>

                    {{-- Sesi Wawancara & Tips --}}
                    <section id="wawancara" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                6
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Menjalankan Sesi Wawancara di Chat Room & Tips Menjawab
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            Halaman Ruang Wawancara dirancang seperti aplikasi pesan instan modern (chat). Pesan AI berada di sisi kiri dan jawaban Anda di sisi kanan.
                        </p>

                        <div class="border border-blue-200 bg-blue-50/50 rounded-2xl p-5 space-y-3">
                            <h4 class="font-bold text-blue-900 text-sm uppercase tracking-wider flex items-center gap-1.5">
                                <span>💡</span> Tips Menjawab Pertanyaan Asisten AI dengan Baik:
                            </h4>
                            <div class="grid sm:grid-cols-2 gap-3 text-xs sm:text-sm text-slate-700">
                                <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                    <strong>Jawab Jujur & Terbuka:</strong> Ceritakan apa adanya kendala sehari-hari Anda tanpa ragu.
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                    <strong>Jelaskan Berurutan:</strong> Jika AI bertanya prosedur, ceritakan urutannya dari awal sampai akhir.
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                    <strong>Berikan Contoh Nyata:</strong> Contoh konkret mempermudah pemahaman kebutuhan sistem (misal: kasus berkas hilang).
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-blue-100 shadow-2xs">
                                    <strong>Koreksi Jika Kurang Tepat:</strong> Luruskan saja pada pesan berikutnya jika simpulan AI meleset dari maksud Anda.
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- AoC --}}
                    <section id="aoc" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                7
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Konfirmasi Ringkasan Kebutuhan (Agreement of Communication / AoC)
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            Setelah seluruh topik selesai digali, wawancara masuk ke tahap akhir yaitu <strong>Agreement of Communication (AoC)</strong>. AI akan merangkum poin kebutuhan Anda dan meminta konfirmasi.
                        </p>
                        <div class="grid sm:grid-cols-2 gap-4 text-sm">
                            <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl space-y-1">
                                <strong class="text-emerald-900 font-bold">1. Menyetujui Ringkasan:</strong>
                                <p class="text-xs text-emerald-800">Jika rangkuman sudah lengkap dan benar, ketik "Sudah sesuai" atau "Setuju", lalu klik tombol <strong>Kirim Konfirmasi</strong>.</p>
                            </div>
                            <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl space-y-1">
                                <strong class="text-amber-900 font-bold">2. Memberikan Koreksi / Tambahan:</strong>
                                <p class="text-xs text-amber-800">Jika masih ada yang kurang, ketik koreksi Anda. AI akan memperbarui draf ringkasannya secara otomatis.</p>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500">
                            * Setelah Anda menyetujui, sesi berstatus <strong>Completed</strong> dan ringkasan tersimpan permanen.
                        </p>
                    </section>

                    {{-- Riwayat & Support Chat --}}
                    <section id="riwayat" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                8
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Riwayat Sesi Wawancara & Layanan Bantuan Langsung
                            </h2>
                        </div>
                        <p class="text-slate-600 leading-relaxed text-sm">
                            Anda dapat membaca ulang seluruh riwayat wawancara dan ringkasan kebutuhan kapan saja melalui menu <strong>Wawancara Saya</strong> di navbar atas.
                        </p>
                        <div id="support" class="p-4 bg-slate-50 border border-slate-200 rounded-2xl flex items-start gap-4">
                            <div class="text-3xl">💬</div>
                            <div class="space-y-1 text-xs sm:text-sm">
                                <strong class="text-slate-900">Layanan Bantuan Langsung (Live Support Chat)</strong>
                                <p class="text-slate-600">
                                    Jika Anda mengalami kendala teknis (seperti kode tiket tidak valid atau masalah sambungan), klik tombol bulat bantuan warna biru di pojok kanan bawah layar untuk mengirim pesan langsung kepada admin helpdesk.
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
