@extends('layouts.public')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
    $inputBase = 'w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 border text-slate-900 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:outline-none transition-colors';
    $normalBorder = 'border-slate-300 focus:border-blue-600 focus:ring-blue-100';
    $errorBorder = 'border-rose-400 focus:border-rose-500 focus:ring-rose-100';
    $sessionCount = isset($sessions) ? $sessions->count() : 0;
@endphp

<main class="min-h-screen bg-gradient-to-b from-slate-50 via-blue-50/25 to-slate-50 py-8 lg:py-10 px-4 sm:px-6">
    <div class="site-container max-w-7xl mx-auto space-y-6">

        {{-- Page Header --}}
        <header class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
                    <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" />
                    </svg>
                    <span>{{ $isEn ? 'Stakeholder Interview Ticket' : 'Tiket Wawancara Stakeholder' }}</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    {{ $isEn ? 'Join a Project & View Interview History' : 'Masuk dengan Tiket & Lihat Riwayat Wawancara' }}
                </h1>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $isEn
                        ? 'Enter a new ticket code to start an ethical text-only interview, or resume and review any of your previous sessions.'
                        : 'Mulai sesi wawancara baru menggunakan kode tiket proyek, atau lanjutkan dan tinjau sesi yang pernah Anda ikuti.' }}
                </p>
            </div>

            <a href="{{ route('guide.stakeholder') }}"
                class="inline-flex items-center gap-1.5 px-3.5 h-10 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 shadow-2xs transition-colors self-start md:self-auto shrink-0">
                <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <span>{{ $isEn ? 'Stakeholder Guide' : 'Panduan Stakeholder' }}</span>
            </a>
        </header>

        {{-- Top Flash Alerts (Clean, Subtle, High-Contrast) --}}
        @if (session('success'))
            <div role="status" class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900">
                <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('info'))
            <div role="status" class="flex items-start gap-3 p-4 rounded-xl bg-blue-50 border border-blue-200 text-sm text-blue-950">
                <svg aria-hidden="true" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                </svg>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-900">
                <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <div class="space-y-1">
                    <div class="font-semibold">{{ $isEn ? 'Unable to proceed. Please check the following:' : 'Mohon periksa kembali isian Anda:' }}</div>
                    <ul class="list-disc pl-4 space-y-0.5 text-xs sm:text-sm">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- 12-Column Asymmetric Grid: Left Form (7 cols) + Right Sticky History (5 cols) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- LEFT: NEW TICKET & 5 CONTEXT DIMENSIONS --}}
            <section class="lg:col-span-7 bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
                <div class="h-1.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500"></div>

                <div class="p-6 sm:p-7 space-y-6">
                    {{-- Card Header --}}
                    <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-slate-100">
                        <div class="space-y-1">
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                                {{ $isEn ? 'Enter Interview Ticket' : 'Masukkan Tiket Wawancara' }}
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                {{ $isEn
                                    ? 'Enter your project ticket code and fill the 5 short context points so CORA understands your work environment.'
                                    : 'Masukkan kode tiket proyek dan lengkapi 5 poin konteks singkat agar CORA memahami lingkungan kerja Anda.' }}
                            </p>
                        </div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80 whitespace-nowrap shrink-0">
                            {{ $isEn ? 'New Ticket' : 'Tiket Baru' }}
                        </span>
                    </div>

                    <form id="ticketJoinForm" method="POST" action="{{ route('ticket.handle') }}" class="space-y-5">
                        @csrf

                        {{-- Ticket Code Box --}}
                        <div class="p-4 rounded-xl bg-blue-50/50 border border-blue-200/80 space-y-2">
                            <label for="ticket_code" class="block text-sm font-bold text-slate-900">
                                {{ $isEn ? 'Interview Ticket Code' : 'Kode Tiket Wawancara' }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-blue-600">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" />
                                    </svg>
                                </span>
                                <input id="ticket_code" type="text" name="code" value="{{ old('code') }}" required autocomplete="off"
                                    placeholder="{{ $isEn ? 'Example: M6QMYASXKZ' : 'Contoh: M6QMYASXKZ' }}"
                                    class="w-full pl-10 pr-4 py-2.5 text-sm font-mono uppercase tracking-wider rounded-xl bg-white border {{ $errors->has('code') ? $errorBorder : 'border-blue-300 focus:border-blue-600 focus:ring-blue-100' }} text-slate-900 placeholder:normal-case placeholder:font-sans placeholder:tracking-normal placeholder:text-slate-400 focus:ring-2 focus:outline-none transition-colors">
                            </div>
                            <p class="text-[11px] text-slate-600">
                                {{ $isEn ? 'Copy-paste the ticket code provided by your project administrator without extra spaces.' : 'Salin-tempel kode tiket dari undangan admin proyek tanpa spasi tambahan.' }}
                            </p>
                            @error('code')
                                <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- 5 Context Dimensions --}}
                        <div class="space-y-4">
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">
                                {{ $isEn ? '5 Initial Context Dimensions (External Layer)' : '5 Dimensi Konteks Awal (External Layer)' }}
                            </div>

                            {{-- 1. Role & Routine --}}
                            <div class="space-y-1.5">
                                <label for="bg_role" class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                                    <span class="w-5 h-5 rounded-md bg-blue-600 text-white text-[11px] font-bold flex items-center justify-center shrink-0">1</span>
                                    <span>{{ $isEn ? 'Role, Daily Routine & Context Story' : 'Peran & Rutinitas Harian + Cerita Konteks' }} <span class="text-rose-500">*</span></span>
                                </label>
                                <textarea id="bg_role" name="bg_role" rows="3" required
                                    placeholder="{{ $isEn ? 'Example: I am an academic admin staff member. Every day I verify student letter requests and track manual signatures...' : 'Contoh: Saya staf administrasi akademik. Setiap hari saya menerima berkas pengajuan surat mahasiswa, mengecek kelengkapan, dan meneruskannya ke pimpinan...' }}"
                                    class="{{ $inputBase }} leading-relaxed {{ $errors->has('bg_role') ? $errorBorder : $normalBorder }}">{{ old('bg_role') }}</textarea>
                                @error('bg_role')
                                    <p class="text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- 2. Pain Points --}}
                            <div class="space-y-1.5">
                                <label for="bg_pain" class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                                    <span class="w-5 h-5 rounded-md bg-blue-600 text-white text-[11px] font-bold flex items-center justify-center shrink-0">2</span>
                                    <span>{{ $isEn ? 'Current Pain Points / Challenges' : 'Kendala / Masalah Saat Ini' }} <span class="text-rose-500">*</span></span>
                                </label>
                                <textarea id="bg_pain" name="bg_pain" rows="2" required
                                    placeholder="{{ $isEn ? 'Example: Paper forms get misplaced, manual tracking causes errors, and processing takes 3–5 working days.' : 'Contoh: Berkas fisik sering terselip, pencatatan nomor surat manual rawan ganda, dan penerbitan memakan waktu 3–5 hari kerja.' }}"
                                    class="{{ $inputBase }} leading-relaxed {{ $errors->has('bg_pain') ? $errorBorder : $normalBorder }}">{{ old('bg_pain') }}</textarea>
                                @error('bg_pain')
                                    <p class="text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- 3. Expectations / Goals --}}
                            <div class="space-y-1.5">
                                <label for="bg_goal" class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                                    <span class="w-5 h-5 rounded-md bg-blue-600 text-white text-[11px] font-bold flex items-center justify-center shrink-0">3</span>
                                    <span>{{ $isEn ? 'Expectations for the New System' : 'Harapan untuk Sistem Baru' }} <span class="text-rose-500">*</span></span>
                                </label>
                                <textarea id="bg_goal" name="bg_goal" rows="2" required
                                    placeholder="{{ $isEn ? 'Example: A web system accessible via mobile with real-time status tracking and automatic numbering.' : 'Contoh: Sistem web yang mudah diakses dari HP dengan pelacakan status real-time dan penomoran surat otomatis.' }}"
                                    class="{{ $inputBase }} leading-relaxed {{ $errors->has('bg_goal') ? $errorBorder : $normalBorder }}">{{ old('bg_goal') }}</textarea>
                                @error('bg_goal')
                                    <p class="text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- 4. Tech Literacy --}}
                            <div class="space-y-1.5">
                                <label for="bg_tech" class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                                    <span class="w-5 h-5 rounded-md bg-blue-600 text-white text-[11px] font-bold flex items-center justify-center shrink-0">4</span>
                                    <span>{{ $isEn ? 'Tech Proficiency Level' : 'Penguasaan Teknologi' }} <span class="text-rose-500">*</span></span>
                                </label>
                                <select id="bg_tech" name="bg_tech" required
                                    class="{{ $inputBase }} {{ $errors->has('bg_tech') ? $errorBorder : $normalBorder }}">
                                    <option value="" disabled {{ old('bg_tech') ? '' : 'selected' }}>{{ $isEn ? 'Select your technology familiarity...' : 'Pilih tingkat penguasaan teknologi Anda...' }}</option>
                                    <option value="Low (Pemula/Gaptek) - Butuh bimbingan intensif, takut salah pencet" {{ old('bg_tech') == 'Low (Pemula/Gaptek) - Butuh bimbingan intensif, takut salah pencet' ? 'selected' : '' }}>
                                        {{ $isEn ? 'Low (Beginner) — Prefers step-by-step guidance' : 'Rendah (Pemula) — Butuh panduan langkah sederhana' }}
                                    </option>
                                    <option value="Moderate (Menengah) - Bisa Office/WA, bingung jika ada error" {{ old('bg_tech') == 'Moderate (Menengah) - Bisa Office/WA, bingung jika ada error' ? 'selected' : '' }}>
                                        {{ $isEn ? 'Moderate — Familiar with Office/WhatsApp, cautious on errors' : 'Menengah — Terbiasa Office/WA, butuh bantuan jika ada kendala' }}
                                    </option>
                                    <option value="High (Mahir) - Terbiasa dengan sistem digital/aplikasi baru" {{ old('bg_tech') == 'High (Mahir) - Terbiasa dengan sistem digital/aplikasi baru' ? 'selected' : '' }}>
                                        {{ $isEn ? 'High (Advanced) — Comfortable with web & digital apps' : 'Tinggi (Mahir) — Terbiasa dengan aplikasi digital & web' }}
                                    </option>
                                </select>
                                @error('bg_tech')
                                    <p class="text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- 5. Motivation --}}
                            <div class="space-y-1.5">
                                <label for="bg_motivation" class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                                    <span class="w-5 h-5 rounded-md bg-blue-600 text-white text-[11px] font-bold flex items-center justify-center shrink-0">5</span>
                                    <span>{{ $isEn ? 'Main Motivation' : 'Motivasi Utama' }} <span class="text-rose-500">*</span></span>
                                </label>
                                <textarea id="bg_motivation" name="bg_motivation" rows="2" required
                                    placeholder="{{ $isEn ? 'What motivates you most to see this new system succeed?' : 'Apa yang paling memotivasi Anda agar sistem baru ini segera terwujud?' }}"
                                    class="{{ $inputBase }} leading-relaxed {{ $errors->has('bg_motivation') ? $errorBorder : $normalBorder }}">{{ old('bg_motivation') }}</textarea>
                                @error('bg_motivation')
                                    <p class="text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Pre-Consent Info Strip + Submit --}}
                        <div class="pt-2 space-y-3">
                            <div class="flex items-start gap-2.5 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 leading-relaxed">
                                <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                <span>
                                    {{ $isEn
                                        ? 'Your context helps CORA personalize questions. Before the interview starts, you will first review and decide on the explicit AI-Consent Gateway.'
                                        : 'Konteks ini membantu CORA menyesuaikan pertanyaan. Sebelum chat dimulai, Anda akan melihat layar AI-Consent terlebih dahulu untuk menyetujui, bertanya, atau menolak.' }}
                                </span>
                            </div>

                            <button id="ticketJoinSubmit" type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-5 min-h-[48px] rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm hover:shadow transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-70">
                                <span>{{ $isEn ? 'Continue to AI-Consent & Start Interview' : 'Lanjut ke AI-Consent & Mulai Wawancara' }}</span>
                                <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            {{-- RIGHT: STICKY INTERVIEW HISTORY --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-24 bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 pb-4 border-b border-slate-100 flex items-start justify-between gap-3">
                    <div class="space-y-1">
                        <h2 class="text-lg font-bold text-slate-900">
                            {{ $isEn ? 'Your Interview History' : 'Riwayat Wawancara Anda' }}
                        </h2>
                        <p class="text-xs text-slate-500">
                            {{ $isEn ? 'Most recent sessions appear at the top.' : 'Sesi terbaru ditampilkan di urutan paling atas.' }}
                        </p>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 whitespace-nowrap shrink-0">
                        {{ $sessionCount }} {{ $isEn ? ($sessionCount === 1 ? 'Session' : 'Sessions') : 'Sesi' }}
                    </span>
                </div>

                <div class="p-4 sm:p-5 max-h-[680px] overflow-y-auto space-y-3">
                    @if (isset($sessions) && $sessions->count())
                        @foreach ($sessions as $s)
                            @php
                                $isCompleted = $s->status === 'completed' || $s->session_state === \App\Models\InterviewSession::SESSION_COMPLETED;
                                $isPaused = $s->session_state === \App\Models\InterviewSession::SESSION_PAUSED;
                                $isPendingConsent = $s->requiresConsentGateway();
                                $isDeclined = $s->session_state === \App\Models\InterviewSession::SESSION_DECLINED;
                                $isWithdrawn = $s->isWithdrawnOrDeleted();
                                $durationMin = $s->resolvedDurationMinutes();

                                if ($isWithdrawn) {
                                    $statusLabel = $isEn ? 'Withdrawn' : 'Ditarik';
                                    $statusClass = 'bg-rose-50 text-rose-700 border-rose-200';
                                } elseif ($isDeclined) {
                                    $statusLabel = $isEn ? 'Declined' : 'Ditolak';
                                    $statusClass = 'bg-slate-100 text-slate-600 border-slate-200';
                                } elseif ($isCompleted) {
                                    $statusLabel = $isEn ? 'Completed' : 'Selesai';
                                    $statusClass = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                } elseif ($isPaused) {
                                    $statusLabel = $isEn ? 'Paused' : 'Dijeda';
                                    $statusClass = 'bg-amber-50 text-amber-800 border-amber-200';
                                } elseif ($isPendingConsent) {
                                    $statusLabel = $isEn ? 'Awaiting Consent' : 'Menunggu Persetujuan';
                                    $statusClass = 'bg-indigo-50 text-indigo-700 border-indigo-200';
                                } else {
                                    $statusLabel = $isEn ? 'Ongoing' : 'Berjalan';
                                    $statusClass = 'bg-blue-50 text-blue-700 border-blue-200';
                                }

                                $summary = $s->stakeholder->summary->summary ?? null;
                            @endphp

                            <article class="rounded-xl border border-slate-200/90 bg-slate-50/60 hover:bg-white hover:border-blue-200 transition-all p-4 space-y-3">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                        {{ $s->project->name ?? ($isEn ? 'Untitled Project' : 'Tanpa Proyek') }}
                                    </h3>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border whitespace-nowrap shrink-0 {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500">
                                    @if ($s->session_code)
                                        <span class="font-mono font-semibold text-slate-700">{{ $s->session_code }}</span>
                                    @endif
                                    <span class="inline-flex items-center gap-1 whitespace-nowrap">
                                        <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                        </svg>
                                        <span>{{ ($s->started_at ?? $s->created_at)?->format('d M Y, H:i') }}</span>
                                    </span>
                                    @if ($durationMin)
                                        <span class="inline-flex items-center gap-1 whitespace-nowrap text-blue-700 font-medium">
                                            <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>{{ $durationMin }} {{ $isEn ? 'min' : 'mnt' }}</span>
                                        </span>
                                    @endif
                                </div>

                                @if ($summary && ! $isWithdrawn)
                                    <div class="rounded-lg bg-white px-3 py-2 border border-slate-200/80 text-xs text-slate-600 leading-relaxed">
                                        <span class="font-semibold text-slate-800 block mb-0.5">{{ $isEn ? 'Summary snippet:' : 'Ringkasan singkat:' }}</span>
                                        {{ \Illuminate\Support\Str::limit($summary, 180) }}
                                    </div>
                                @endif

                                {{-- Action Row --}}
                                <div class="pt-1 flex flex-wrap items-center gap-2">
                                    @if ($isPendingConsent)
                                        <a href="{{ route('interview.consent.show', $s->id) }}"
                                            class="inline-flex items-center gap-1.5 px-3 h-8 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-colors">
                                            <span>{{ $isEn ? 'Open AI-Consent' : 'Buka AI-Consent' }}</span>
                                        </a>
                                    @elseif ($isCompleted && ! $isDeclined)
                                        @if (! $isWithdrawn)
                                            <a href="{{ route('interview.review', $s->id) }}"
                                                class="inline-flex items-center gap-1.5 px-3 h-8 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors">
                                                <span>{{ $isEn ? 'Review & Edit' : 'Review & Edit' }}</span>
                                            </a>
                                        @endif
                                        <a href="{{ route('interview.receipt', $s->id) }}"
                                            class="inline-flex items-center gap-1.5 px-3 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-semibold transition-colors">
                                            <span>Receipt</span>
                                        </a>
                                        <a href="{{ route('interview.show', $s->id) }}"
                                            class="inline-flex items-center gap-1 px-2.5 h-8 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 text-xs font-medium transition-colors">
                                            <span>{{ $isEn ? 'View Chat' : 'Lihat Chat' }}</span>
                                        </a>
                                    @elseif ($isDeclined)
                                        <a href="{{ route('interview.consent.show', $s->id) }}"
                                            class="inline-flex items-center gap-1.5 px-3 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-semibold transition-colors">
                                            <span>{{ $isEn ? 'View Status' : 'Lihat Status' }}</span>
                                        </a>
                                    @else
                                        <a href="{{ route('interview.show', $s->id) }}"
                                            class="inline-flex items-center gap-1.5 px-3.5 h-8 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition-colors">
                                            <span>{{ $isPaused ? ($isEn ? 'Resume Session' : 'Lanjutkan dari Jeda') : ($isEn ? 'Continue Interview' : 'Lanjutkan Wawancara') }}</span>
                                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    @else
                        <div class="py-10 px-4 text-center space-y-2.5">
                            <span class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                                </svg>
                            </span>
                            <div class="text-sm font-semibold text-slate-800">
                                {{ $isEn ? 'No interview history yet' : 'Belum ada riwayat wawancara' }}
                            </div>
                            <p class="text-xs text-slate-500 max-w-xs mx-auto leading-relaxed">
                                {{ $isEn
                                    ? 'Enter a project ticket code on the left to start your first interview session.'
                                    : 'Masukkan kode tiket proyek di sisi kiri untuk memulai sesi wawancara pertama Anda.' }}
                            </p>
                        </div>
                    @endif
                </div>
            </aside>

        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('ticketJoinForm');
        const btn = document.getElementById('ticketJoinSubmit');
        if (form && btn) {
            form.addEventListener('submit', () => {
                btn.disabled = true;
            });
        }
    });
</script>
@endsection
