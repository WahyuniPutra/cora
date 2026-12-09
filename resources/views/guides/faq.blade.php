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
                        {{ app()->getLocale() === 'en' ? 'FAQ & Troubleshooting' : 'FAQ & Pemecahan Masalah (Troubleshooting)' }}
                    </h1>
                    <p class="text-slate-600 text-sm sm:text-base max-w-2xl">
                        {{ app()->getLocale() === 'en'
                            ? 'Answers to frequently asked questions about the CORA system, technical troubleshooting guidelines, and a glossary of technical terms.'
                            : 'Jawaban untuk pertanyaan yang sering diajukan seputar sistem CORA, panduan penanganan kendala teknis (troubleshooting), serta daftar istilah teknis (glosarium).' }}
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
                    <a href="{{ route('guide.elicitor') }}" class="btn btn-sm btn-ghost border border-slate-200 normal-case gap-1.5 hover:bg-slate-100 text-slate-700">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        {{ __('Elicitor / Admin') }}
                    </a>
                    <a href="{{ route('guide.faq') }}" class="btn btn-sm btn-primary normal-case gap-1.5 shadow-sm">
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
                        {{ app()->getLocale() === 'en' ? 'Help Navigation' : 'Navigasi Bantuan' }}
                    </h3>
                    <nav class="space-y-1 text-sm font-medium">
                        <a href="#faq-umum" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'General FAQ & Concepts' : 'FAQ Umum & Konsep' }}
                        </a>
                        <a href="#faq-aiconsent" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'AI-Consent & Data Rights FAQ' : 'FAQ AI-Consent & Hak Data' }}
                        </a>
                        <a href="#faq-stakeholder" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Stakeholder FAQ' : 'FAQ Stakeholder' }}
                        </a>
                        <a href="#faq-elicitor" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Elicitor / Analyst FAQ' : 'FAQ Elicitor / Analis' }}
                        </a>
                        <a href="#troubleshoot-stakeholder" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Stakeholder Troubleshooting' : 'Solusi Kendala Stakeholder' }}
                        </a>
                        <a href="#troubleshoot-elicitor" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Admin Troubleshooting' : 'Solusi Kendala Admin' }}
                        </a>
                        <a href="#glosarium" class="block px-3 py-2 rounded-lg text-slate-700 hover:text-primary hover:bg-primary/5 transition-colors">
                            {{ app()->getLocale() === 'en' ? 'Glossary of Technical Terms' : 'Glosarium Istilah Teknis' }}
                        </a>
                    </nav>

                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('contact') }}" class="btn btn-sm btn-outline border-slate-300 w-full normal-case">
                            {{ app()->getLocale() === 'en' ? 'Contact Us' : 'Hubungi Kami' }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- Main FAQ Content --}}
            <div class="lg:col-span-3 space-y-8">

                @if(app()->getLocale() === 'en')
                    {{-- ENGLISH VERSION --}}

                    {{-- General FAQ --}}
                    <section id="faq-umum" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                🌐
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                General FAQ & CORA System Concepts
                            </h2>
                        </div>

                        <div class="space-y-3">
                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion" checked="checked" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q1: Can CORA Web be accessed from smartphones or tablets?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> Yes, CORA Web is fully responsive (mobile-friendly), allowing smooth access from laptops, desktop PCs, tablets, and both Android and iOS smartphones without installing any additional applications.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q2: How long does it take to complete one interview session?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> On average, an interview session takes between 10 to 20 minutes (approximately 8 to 15 message exchanges), depending on the depth and detail of the workflow context you share with the AI Assistant.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q3: Are interviewees required to understand technical programming terms?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> Not at all. CORA AI is specifically trained to understand everyday language and elicit real-world operational workflows. Simply recount your routines, challenges, and expectations as you would when speaking with a colleague.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- AI-Consent & Data Rights FAQ (EN) --}}
                    <section id="faq-aiconsent" class="bg-white border border-indigo-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                AI-Consent, Privacy &amp; Data Rights FAQ
                            </h2>
                        </div>

                        <div class="space-y-3">
                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent" checked="checked" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Does CORA record my voice, camera, photos, or screen?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> No. CORA is strictly a <strong>text-only</strong> AI interview platform. Only your chat messages are processed to produce your interview transcript — there is never any audio, voice, photo, camera, or video recording.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Can I confirm my personal transcript copy but decline research analysis?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> Yes. On the <strong>Transcript Review</strong> page, <em>Confirming Your Transcript Copy</em> is strictly separated from <em>Authorizing Research Analysis</em>. You can edit/redact lines, confirm your personal copy, decline research analysis, and still choose separately whether you welcome a follow-up interview.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    How do I edit a typo or remove a sensitive sentence I typed?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> During the chat, you can type <code>delete my last answer</code> to redact your latest message immediately. After clicking <strong>End Interview (Stop)</strong> or <strong>Proceed to Review, Edit &amp; Redact Transcript</strong>, you can click <strong>Correct Text</strong> or <strong>Exclude / Redact</strong> on any of your replies. Redacted lines are never copied into your Participant Receipt, the Elicitor Report, or Analysis Exports.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    How do I withdraw my interview data after finishing?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> Keep your unique <strong>Session Code</strong> (e.g., <code>CORA-XXXXXXXX</code>) shown on your Participant Receipt PDF. Within the withdrawal period, submit a withdrawal request from the Receipt page or send your Session Code via email/WhatsApp to the named researcher. Your session is immediately blocked and deleted within the Deletion SLA.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    [Admin] Why is the "Generate Interview Ticket" button locked on a new project?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> CORA enforces a <strong>Dual Gatekeeper</strong> before releasing tickets: (1) <strong>AI-Consent</strong> must be 100% complete, conflict-free, and signed off in <strong>Preview &amp; Review ME4</strong>, and (2) all 16 checkpoints in the <strong>RMAR Walkthrough</strong> must be rated 2, 3, or N/A with a documented reason (zero 0/1 blockers).</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    [Admin] What file formats are supported for Explanatory Statement &amp; Consent Form?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> CORA accepts <strong>.pdf, .doc, .docx, and .md</strong> (up to 10 MB). You can also click <strong>Extract Draft from Documents (AI)</strong> to auto-populate draft form fields — results remain in Draft status and must be reviewed and signed off by a human researcher in ME4 Preview before release.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Stakeholder FAQ --}}
                    <section id="faq-stakeholder" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                👥
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Stakeholder FAQ (Sessions, Tickets, & Privacy)
                            </h2>
                        </div>

                        <div class="space-y-3">
                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-2" checked="checked" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q4: Can I pause the interview and continue on another day?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> Absolutely. Click <strong>Pause Interview</strong> (or type <code>pause</code>) to freeze the chat immediately with <strong>no auto-resume timer</strong>. All messages are saved in real-time; whenever you return, check the readiness confirmation box and click <strong>Resume Interview</strong> to continue.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-2" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q5: Can my interview data be viewed by the public on the internet?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> No. All conversations, transcripts, and requirements summaries are private and encrypted. Data is accessible only to you and the authorized System Analysts (Elicitors) managing the corresponding project.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-2" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q6: Can a stakeholder participate in multiple different interview projects?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> Yes. Simply enter the new project ticket code in the 'Join Project' menu, and all projects you participate in will appear neatly arranged on your account dashboard.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Elicitor FAQ --}}
                    <section id="faq-elicitor" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                📊
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                System Analyst / Elicitor FAQ (Projects, Evaluations, & SRS)
                            </h2>
                        </div>

                        <div class="space-y-3">
                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-3" checked="checked" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q7: Why can't the project summary document (SRS Resume) be generated yet?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> The project SRS resume and Analysis Export strictly require at least 1 stakeholder session that has both a <strong>Confirmed Transcript</strong> (<code>transcript_state = confirmed</code>) AND explicit <strong>Research Analysis Permission</strong> (<code>data_usage_state = allowed</code>). Sessions that declined analysis or withdrew data are automatically excluded.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-3" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q8: What should I do if a ticket has a high False Valid rate?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> Re-evaluate the formulation of Interview Goals on that ticket. Ensure goals are formulated specifically (SMART), do not bundle multiple topics into a single sentence (multi-question), and fit within the interviewee's role boundaries.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-3" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q9: How can I download the complete transcript files of all interviews?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Answer:</strong> Open 'Interview Monitoring' in the admin panel, select the desired session, click 'View Transcript', and then click the blue <strong>Download PDF</strong> button.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Troubleshooting Stakeholder --}}
                    <section id="troubleshoot-stakeholder" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg">
                                ⚠️
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Troubleshooting Guide for Stakeholders
                            </h2>
                        </div>

                        <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                            <table class="table table-zebra w-full text-xs sm:text-sm">
                                <thead class="bg-slate-100 text-slate-800">
                                    <tr>
                                        <th class="w-1/4">Issue Symptom</th>
                                        <th class="w-1/3">Possible Cause</th>
                                        <th>Practical Solution Steps</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="font-bold text-slate-900">Ticket Code 'Invalid' or 'Not Found'</td>
                                        <td>Typo in letters/numbers (e.g., letter O confused with digit 0).</td>
                                        <td>Double-check the ticket code in the admin invitation email. Copy and paste the code directly without extra spaces.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Notice 'Ticket Expired' or 'Not Started Yet'</td>
                                        <td>Current time is outside the scheduled active time window of the ticket.</td>
                                        <td>Contact the administrator via Live Support Chat at the bottom-right corner to request a ticket schedule extension.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Message 'System is busy, please resend your message'</td>
                                        <td>AI server traffic surge or brief internet interruption.</td>
                                        <td>Simply click <strong>Send Message (Retry)</strong> again. You do not need to refresh the page so your typed text is preserved.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Chat Does Not Auto-Scroll Down</td>
                                        <td>Browser blocked auto-scroll or outdated browser version.</td>
                                        <td>Use an updated version of Chrome or Firefox and ensure JavaScript is enabled.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Chat Input Locked / Paused Banner Shown</td>
                                        <td>You paused the session earlier (CORA never auto-resumes paused interviews).</td>
                                        <td>Check the readiness confirmation checkbox on the amber Pause banner and click <strong>Resume Interview</strong>, or click <strong>End &amp; Review Transcript</strong>.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Forgot Stakeholder Account Password</td>
                                        <td>Forgotten password registered during account creation.</td>
                                        <td>Contact your project admin through the live support button to request an account password reset.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    {{-- Troubleshooting Elicitor --}}
                    <section id="troubleshoot-elicitor" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg">
                                🛠️
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Troubleshooting Guide for Elicitors / Admins
                            </h2>
                        </div>

                        <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                            <table class="table table-zebra w-full text-xs sm:text-sm">
                                <thead class="bg-slate-100 text-slate-800">
                                    <tr>
                                        <th class="w-1/4">Admin Issue Symptom</th>
                                        <th class="w-1/3">Technical Cause</th>
                                        <th>Resolution Steps</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="font-bold text-slate-900">Ticket Notification Email Not Received</td>
                                        <td>SMTP server configuration inactive or email landed in Spam folder.</td>
                                        <td>Ask stakeholder to check their Spam folder, or click <em>Resend Email</em> on the project ticket table.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">High False Valid Rate</td>
                                        <td>Interview goals are overly lengthy, ambiguous, or use mixed languages.</td>
                                        <td>Refine ticket goals into concise, specific points (SMART goals) with clear role boundaries.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Failed to Generate SRS Resume</td>
                                        <td>No interviewees have completed their interview through the agreement stage (AoC).</td>
                                        <td>Ensure at least 1 stakeholder has completed their session with 'Completed' status.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Cannot Publish AI-Consent / Ticket Creation Locked</td>
                                        <td>Missing required consent fields, audio/video recording wording conflict, rejected ME4 passage, or RMAR checkpoints rated 0/1.</td>
                                        <td>Check the readiness sidebar in <em>Manage AI-Consent</em>, fix any media/rejected passage warnings in <em>Preview &amp; Review ME4</em>, sign off, and ensure all 16 RMAR checkpoints have zero 0/1 blockers.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Ticket 'Max Uses' Quota Exhausted</td>
                                        <td>Number of stakeholders attempting to join exceeded the issued ticket quota.</td>
                                        <td>Create a new ticket or add stakeholders to the project via the project management panel.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    {{-- Glossary --}}
                    <section id="glosarium" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                📖
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Glossary & Technical Terms in the CORA System
                            </h2>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Agreement of Communication (AoC):</strong> The final verification stage where the AI presents requirement points and requests interviewee confirmation.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Question Antipattern (Anti-Pola Pertanyaan):</strong> Flawed patterns in interview questions (leading questions, multi-question, ambiguity).
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>False Valid:</strong> AI question drafts flagged for violating quality standards, intercepted and automatically repaired before delivery.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Proto-Persona:</strong> User profile representation based on demographics & operational context guiding AI interview empathy.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Retrieval-Augmented Generation (RAG):</strong> Verified domain context search architecture that enriches AI responses across sessions.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Software Requirements Specification (SRS):</strong> Formal specification document containing system functional and non-functional requirements.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>AI-Consent Gateway:</strong> Pre-interview informed consent screen that locks chat access until explicit participant agreement is recorded, separating mandatory from optional choices.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>ME4 ("Review Before Release" &amp; "Show Who Checked It"):</strong> Human researcher sign-off workflow that freezes approved consent text into an immutable snapshot and discloses source docs, drafting AI model, and named reviewer.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>RMAR Walkthrough:</strong> 16-checkpoint ethical readiness audit across Reach (RE), Meaning (ME), Authority (AU), and Revision (RV) that gates ticket release.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Transcript Redaction &amp; Participant Receipt:</strong> Line-level removal of sensitive replies (never copied into exports/reports) paired with a downloadable PDF receipt and unique Session Code for data withdrawal.
                            </div>
                        </div>
                    </section>

                @else
                    {{-- INDONESIAN VERSION --}}

                    {{-- FAQ Umum --}}
                    <section id="faq-umum" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                🌐
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                FAQ Umum & Konsep Sistem CORA
                            </h2>
                        </div>

                        <div class="space-y-3">
                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion" checked="checked" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q1: Apakah Web CORA dapat diakses dari smartphone atau tablet?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Ya, Web CORA dibangun dengan antarmuka yang sepenuhnya responsif (mobile-friendly), sehingga dapat diakses dengan lancar dari perangkat laptop, komputer desktop, tablet, maupun smartphone Android dan iOS tanpa perlu memasang aplikasi tambahan.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q2: Berapa lama waktu yang dibutuhkan untuk menyelesaikan satu sesi wawancara?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Rata-rata sesi wawancara berlangsung antara 10 hingga 20 menit (sekitar 8 sampai 15 kali pertukaran pesan), tergantung pada kelengkapan dan kedalaman cerita alur kerja yang Anda berikan kepada Asisten AI.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q3: Apakah narasumber diwajibkan memahami istilah teknis pemrograman?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Sama sekali tidak. AI CORA dirancang untuk memahami bahasa sehari-hari dan menggali alur operasional kerja nyata. Anda cukup menceritakan rutinitas, kendala, dan harapan Anda apa adanya seperti berbicara dengan rekan kerja.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- FAQ AI-Consent & Hak Data (ID) --}}
                    <section id="faq-aiconsent" class="bg-white border border-indigo-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                FAQ AI-Consent, Privasi &amp; Hak Data Peserta
                            </h2>
                        </div>

                        <div class="space-y-3">
                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent-id" checked="checked" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Apakah CORA merekam suara, kamera, foto, atau layar saya?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Tidak. CORA adalah platform wawancara AI <strong>murni berbasis teks (text-only)</strong>. Hanya pesan teks percakapan yang diproses untuk menyusun transkrip — tidak pernah ada rekaman audio, suara, foto, kamera, maupun video.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent-id" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Bolehkah saya mengonfirmasi salinan transkrip pribadi namun menolak analisis riset?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Boleh. Di halaman <strong>Review Transkrip</strong>, <em>Konfirmasi Salinan Transkrip</em> dipisahkan secara mutlak dari <em>Izin Penggunaan untuk Analisis Riset</em>. Anda dapat mengedit/menghapus baris, mengonfirmasi salinan pribadi, menolak analisis riset, serta tetap memilih terpisah apakah bersedia dihubungi untuk wawancara lanjutan (<em>follow-up</em>).</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent-id" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Bagaimana cara mengedit salah ketik (typo) atau menghapus kalimat sensitif?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Saat masih di ruang chat, Anda bisa mengetik <code>hapus jawaban saya</code> untuk langsung meredaksi pesan terakhir. Setelah klik <strong>Akhiri Sesi (Stop)</strong> atau tombol hijau <strong>Lanjut ke Review, Edit &amp; Hapus Transkrip</strong>, klik <strong>Koreksi Teks</strong> atau <strong>Jangan Sertakan / Redact</strong> pada baris mana pun. Baris yang dihapus tidak akan pernah disalin ke Participant Receipt, Laporan Elicitor, maupun Ekspor Analisis.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent-id" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Bagaimana cara menarik kembali data wawancara saya setelah sesi selesai?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Simpan <strong>Kode Sesi unik</strong> (misal <code>CORA-XXXXXXXX</code>) pada Participant Receipt PDF Anda. Dalam tenggat waktu penarikan, ajukan penarikan melalui tombol form web pada halaman Receipt atau kirim Kode Sesi melalui email/WhatsApp kepada peneliti. Data Anda langsung diblokir dan dihapus permanen sesuai SLA penghapusan.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent-id" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    [Admin] Mengapa tombol "Generate Tiket Wawancara" masih terkunci di proyek baru?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> CORA menerapkan <strong>Dual Gatekeeper</strong> sebelum tiket dapat diterbitkan: (1) <strong>AI-Consent</strong> harus lengkap 100%, bebas konflik, dan di-<em>sign-off</em> pada <strong>Preview &amp; Review ME4</strong>, serta (2) seluruh 16 <em>checkpoint</em> pada <strong>RMAR Walkthrough</strong> bernilai 2, 3, atau N/A beralasan (nol pemblokir nilai 0/1).</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-consent-id" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    [Admin] Format file apa saja yang didukung untuk Explanatory Statement &amp; Consent Form?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> CORA mendukung format <strong>.pdf, .doc, .docx, dan .md</strong> (maks. 10 MB). Anda juga dapat mengklik <strong>Ekstrak Draf dari Dokumen (AI)</strong> agar AI membantu mengisi draf form secara otomatis — hasil tetap berstatus Draft dan wajib ditinjau serta di-<em>sign-off</em> peneliti manusia di Preview ME4 sebelum dirilis.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- FAQ Stakeholder --}}
                    <section id="faq-stakeholder" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                👥
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                FAQ Khusus Pengguna Stakeholder (Sesi, Tiket, & Privasi)
                            </h2>
                        </div>

                        <div class="space-y-3">
                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-2" checked="checked" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q4: Apakah saya bisa menjeda (pause) wawancara dan melanjutkannya di hari lain?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Sangat bisa. Klik tombol <strong>Jeda (Pause)</strong> (atau ketik <code>jeda</code>) untuk membekukan chat seketika <strong>tanpa timer auto-resume</strong>. Seluruh pesan tersimpan real-time; saat siap kembali, centang konfirmasi kesiapan pada banner jeda lalu klik <strong>Lanjutkan Wawancara</strong>.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-2" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q5: Apakah data wawancara saya dapat dilihat oleh publik di internet?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Tidak. Seluruh percakapan, transkrip, dan ringkasan kebutuhan bersifat privat dan terenkripsi. Data hanya dapat diakses oleh Anda sendiri serta tim Analis Sistem (Elicitor) yang mengelola proyek terkait.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-2" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q6: Bisakah satu stakeholder mengikuti lebih dari satu proyek wawancara yang berbeda?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Sangat bisa. Anda cukup memasukkan kode tiket proyek baru pada menu 'Gabung Proyek', dan seluruh riwayat proyek yang Anda ikuti akan tersusun rapi pada dashboard akun Anda.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- FAQ Elicitor --}}
                    <section id="faq-elicitor" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                📊
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                FAQ Khusus Analis Sistem / Elicitor (Proyek, Evaluasi, & SRS)
                            </h2>
                        </div>

                        <div class="space-y-3">
                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-3" checked="checked" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q7: Mengapa dokumen resume proyek (SRS Resume) belum bisa di-generate?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Dokumen resume SRS dan Analysis Export secara ketat memerlukan minimal 1 sesi wawancara stakeholder yang telah memiliki <strong>Transkrip Terkonfirmasi</strong> (<code>transcript_state = confirmed</code>) DAN <strong>Izin Analisis Riset</strong> (<code>data_usage_state = allowed</code>). Sesi yang menolak analisis atau menarik data otomatis dikecualikan.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-3" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q8: Apa yang harus dilakukan jika terjadi tingkat False Valid yang tinggi pada suatu tiket?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Evaluasi kembali rumusan Sasaran Wawancara (Goals) pada tiket tersebut. Pastikan goals dirumuskan secara spesifik (SMART), tidak menggabungkan banyak topik dalam satu kalimat (multi-question), dan sesuai dengan batasan peran narasumber.</p>
                                </div>
                            </div>

                            <div class="collapse collapse-plus bg-slate-50 border border-slate-200 rounded-2xl">
                                <input type="radio" name="faq-accordion-3" />
                                <div class="collapse-title font-bold text-slate-900 text-sm sm:text-base">
                                    Q9: Bagaimana cara mengunduh berkas transkrip lengkap seluruh wawancara?
                                </div>
                                <div class="collapse-content text-xs sm:text-sm text-slate-600 leading-relaxed">
                                    <p><strong>Jawaban:</strong> Buka menu 'Monitoring Wawancara' di panel admin, pilih sesi yang diinginkan, klik tombol 'Lihat Transkrip', lalu klik tombol biru <strong>Download PDF</strong>.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Troubleshooting Stakeholder --}}
                    <section id="troubleshoot-stakeholder" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg">
                                ⚠️
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Panduan Pemecahan Masalah (Troubleshooting) untuk Stakeholder
                            </h2>
                        </div>

                        <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                            <table class="table table-zebra w-full text-xs sm:text-sm">
                                <thead class="bg-slate-100 text-slate-800">
                                    <tr>
                                        <th class="w-1/4">Gejala Kendala Teknis</th>
                                        <th class="w-1/3">Kemungkinan Penyebab</th>
                                        <th>Langkah Solusi Praktis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="font-bold text-slate-900">Kode Tiket 'Tidak Valid' atau 'Tidak Ditemukan'</td>
                                        <td>Salah mengetik huruf/angka (misal: huruf O tertukar angka 0).</td>
                                        <td>Periksa kembali kode tiket pada pesan/email admin. Salin dan tempel (copy-paste) kode secara langsung tanpa spasi tambahan.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Keterangan 'Tiket Expired' atau 'Belum Mulai'</td>
                                        <td>Waktu saat ini berada di luar rentang jadwal waktu aktif tiket (time window).</td>
                                        <td>Hubungi administrator melalui Live Support Chat di pojok kanan bawah untuk meminta perpanjangan jadwal tiket.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Pesan 'Sistem Sedang Sibuk, Kirim Ulang Pesan'</td>
                                        <td>Lonjakan antrean server AI atau sambungan internet sempat terputus sesaat.</td>
                                        <td>Cukup klik tombol <strong>Kirim Pesan (Retry)</strong> kembali. Anda tidak perlu me-refresh halaman agar teks ketikan tidak hilang.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Chat Tidak Menggulir ke Bawah Otomatis</td>
                                        <td>Browser memblokir auto-scroll atau versi browser usang.</td>
                                        <td>Gunakan Chrome atau Firefox versi terbaru dan pastikan JavaScript aktif.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Kotak Chat Terkunci / Muncul Banner Dijeda</td>
                                        <td>Anda sebelumnya menekan tombol Jeda (CORA tidak pernah melanjutkan sesi secara otomatis).</td>
                                        <td>Centang kotak konfirmasi kesiapan pada banner kuning Jeda lalu klik <strong>Lanjutkan Wawancara</strong>, atau klik <strong>Akhiri &amp; Review Transkrip</strong>.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Lupa Password Akun Stakeholder</td>
                                        <td>Lupa kata sandi yang didaftarkan saat registrasi.</td>
                                        <td>Hubungi admin proyek Anda melalui tombol bantuan untuk meminta reset password akun.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    {{-- Troubleshooting Elicitor --}}
                    <section id="troubleshoot-elicitor" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg">
                                🛠️
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Panduan Pemecahan Masalah (Troubleshooting) untuk Elicitor / Admin
                            </h2>
                        </div>

                        <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                            <table class="table table-zebra w-full text-xs sm:text-sm">
                                <thead class="bg-slate-100 text-slate-800">
                                    <tr>
                                        <th class="w-1/4">Gejala Kendala Admin</th>
                                        <th class="w-1/3">Penyebab Teknis</th>
                                        <th>Langkah Penanganan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="font-bold text-slate-900">Email Notifikasi Tiket Belum Diterima</td>
                                        <td>Konfigurasi SMTP server belum aktif atau email masuk folder Spam.</td>
                                        <td>Minta stakeholder memeriksa folder Spam, atau klik tombol <em>Resend Email</em> pada tabel tiket detail proyek.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Tingkat False Valid Tinggi</td>
                                        <td>Target wawancara (goals) terlalu panjang, ambigu, atau bahasa campuran.</td>
                                        <td>Perbaiki rumusan goals tiket menjadi poin-poin singkat yang spesifik (SMART goals) dan berikan batasan peran yang jelas.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Gagal Generate Resume SRS</td>
                                        <td>Belum ada narasumber yang menyelesaikan wawancara hingga tahap persetujuan (AoC).</td>
                                        <td>Pastikan minimal ada 1 stakeholder yang telah menuntaskan sesi wawancara hingga berstatus 'Completed'.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">AI-Consent Gagal Disetujui / Pembuatan Tiket Terkunci</td>
                                        <td>Masih ada kolom wajib kosong, teks menyebut rekaman audio/video, ada bagian ME4 berstatus Ditolak, atau checkpoint RMAR bernilai 0/1.</td>
                                        <td>Periksa panel kesiapan di <em>Kelola AI-Consent</em>, perbaiki peringatan media/bagian Ditolak di <em>Preview &amp; Review ME4</em>, lakukan Sign-off, dan pastikan seluruh 16 checkpoint RMAR bebas nilai 0/1.</td>
                                    </tr>
                                    <tr>
                                        <td class="font-bold text-slate-900">Quota Tiket 'Max Uses' Habis</td>
                                        <td>Jumlah stakeholder yang mencoba bergabung melebihi kuota tiket yang diterbitkan.</td>
                                        <td>Buat tiket baru atau tambahkan stakeholder pada proyek tersebut melalui panel manajemen proyek.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    {{-- Glosarium --}}
                    <section id="glosarium" class="bg-white border border-slate-200 rounded-3xl p-6 sm:p-8 shadow-sm space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                📖
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">
                                Glosarium & Daftar Istilah Teknis Sistem CORA
                            </h2>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Agreement of Communication (AoC):</strong> Tahap verifikasi penutup di mana AI menyajikan rangkuman butir kebutuhan dan meminta konfirmasi narasumber.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Anti-Pola Pertanyaan (Antipattern):</strong> Pola kesalahan dalam perumusan pertanyaan wawancara (leading questions, multi-question, ambiguous).
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>False Valid:</strong> Draf pertanyaan AI yang terdeteksi melanggar standar kualitas, lalu dicegat dan diperbaiki otomatis sebelum terkirim.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Proto-Persona:</strong> Representasi profil pengguna berbasis demografi & konteks operasional yang memandu empati wawancara AI.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Retrieval-Augmented Generation (RAG):</strong> Arsitektur pencarian konteks pengetahuan terverifikasi untuk memperkaya respons AI.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Software Requirements Specification (SRS):</strong> Dokumen spesifikasi formal yang memuat kebutuhan fungsional dan non-fungsional sistem.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>AI-Consent Gateway:</strong> Layar persetujuan eksplisit pra-wawancara yang mengunci ruang chat sampai peserta memberi persetujuan, memisahkan pilihan wajib dari opsional.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>ME4 ("Review Before Release" &amp; "Show Who Checked It"):</strong> Alur peninjauan &amp; <em>sign-off</em> peneliti manusia yang membekukan teks persetujuan terverifikasi dan menampilkan dokumen sumber, model AI draf, serta peneliti pemeriksa.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>RMAR Walkthrough:</strong> Audit internal 16 <em>checkpoint</em> pada dimensi Reach (RE), Meaning (ME), Authority (AU), dan Revision (RV) yang menjadi gatekeeper rilis tiket.
                            </div>
                            <div class="p-3 bg-slate-50 border rounded-xl">
                                <strong>Redaksi Transkrip &amp; Participant Receipt:</strong> Penghapusan baris sensitif oleh peserta (tidak pernah disalin ke ekspor/laporan) disertai bukti partisipasi PDF dan Kode Sesi unik untuk penarikan data.
                            </div>
                        </div>
                    </section>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection
