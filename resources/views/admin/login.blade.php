@extends('layouts.public')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
@endphp

<section class="min-h-[calc(100vh-10rem)] bg-gradient-to-b from-slate-50 via-indigo-50/25 to-slate-50 py-10 lg:py-14 px-4 sm:px-6 flex items-center">
    <div class="w-full max-w-5xl mx-auto">
        <div class="bg-white border border-slate-200/90 rounded-3xl shadow-xl shadow-slate-200/60 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            {{-- Left Authority & Governance Context Panel (Desktop) --}}
            <div class="hidden lg:flex lg:col-span-5 bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950 text-white p-8 xl:p-10 flex-col justify-between relative overflow-hidden">
                <div aria-hidden="true" class="pointer-events-none absolute -top-20 -right-20 w-64 h-64 rounded-full bg-indigo-500/20 blur-2xl"></div>
                <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -left-16 w-64 h-64 rounded-full bg-blue-500/15 blur-2xl"></div>

                <div class="relative z-10 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-semibold text-indigo-100">
                        <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        <span>{{ $isEn ? 'Elicitor & Admin Console' : 'Konsol Elicitor & Admin' }}</span>
                    </div>

                    <div class="space-y-3">
                        <h2 class="text-2xl xl:text-[1.75rem] font-bold tracking-tight leading-snug">
                            {{ $isEn ? 'Govern Elicitation Studies & Ethical Consent.' : 'Kelola Studi Elisitasi & Tata Kelola Etik.' }}
                        </h2>
                        <p class="text-sm text-slate-300 leading-relaxed">
                            {{ $isEn
                                ? 'Authorized access for system analysts and researchers to configure AI-Consent, sign off ME4 reviews, issue tickets, and synthesize SRS reports.'
                                : 'Akses khusus analis sistem dan peneliti untuk mengatur AI-Consent, sign-off review ME4, menerbitkan tiket, serta menyintesis laporan SRS.' }}
                        </p>
                    </div>

                    <ul class="space-y-3.5 pt-2 text-sm text-slate-200">
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 mt-0.5">
                                <svg aria-hidden="true" class="w-3.5 h-3.5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <span class="leading-relaxed">{{ $isEn ? 'AI-Consent document extractor, ME4 human sign-off & 16-checkpoint RMAR.' : 'Ekstraktor draf AI-Consent, review manusia ME4 & audit 16 checkpoint RMAR.' }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 mt-0.5">
                                <svg aria-hidden="true" class="w-3.5 h-3.5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <span class="leading-relaxed">{{ $isEn ? 'Real-time interview monitoring, False Valid QA & LLM API usage dashboard.' : 'Monitoring wawancara real-time, QA False Valid & penggunaan API Key LLM.' }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 mt-0.5">
                                <svg aria-hidden="true" class="w-3.5 h-3.5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <span class="leading-relaxed">{{ $isEn ? 'Data withdrawal SLA processing, Elicitor Reports & consented SRS exports.' : 'Eksekusi SLA penarikan data, Laporan Elicitor PDF & ekspor SRS berizin.' }}</span>
                        </li>
                    </ul>
                </div>

                <div class="relative z-10 pt-6 border-t border-white/10 flex items-center justify-between text-xs text-slate-300">
                    <span>{{ $isEn ? 'Need operational guidance?' : 'Butuh panduan operasional?' }}</span>
                    <a href="{{ route('guide.elicitor') }}" class="inline-flex items-center gap-1 font-semibold text-white hover:underline">
                        <span>{{ $isEn ? 'Elicitor Guide' : 'Panduan Elicitor' }}</span>
                        <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Right Form Panel --}}
            <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center">
                <div class="w-full max-w-md mx-auto space-y-6">

                    {{-- Dedicated Admin Badge --}}
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                            <span>{{ $isEn ? 'Restricted Admin / Elicitor Access' : 'Khusus Akses Admin / Elicitor' }}</span>
                        </span>
                    </div>

                    {{-- Title --}}
                    <div class="space-y-1.5">
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                            {{ $isEn ? 'Elicitor / Admin Sign In' : 'Login Elicitor / Admin' }}
                        </h1>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $isEn
                                ? 'Sign in with your administrator credentials to manage CORA projects and interviews.'
                                : 'Masuk menggunakan kredensial administrator resmi untuk mengelola proyek dan sesi CORA.' }}
                        </p>
                    </div>

                    {{-- Flash Alerts --}}
                    @if (session('success'))
                        <div role="status" class="flex items-start gap-3 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900">
                            <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="flex items-start gap-3 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-900">
                            <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    {{-- Admin Login Form --}}
                    <form id="adminLoginForm" method="POST" action="{{ route('admin.login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Admin Email' : 'Email Administrator' }}
                            </label>
                            <div class="relative">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                    </svg>
                                </span>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                    autocomplete="email" required autofocus
                                    placeholder="{{ $isEn ? 'admin@cora.upr.ac.id' : 'admin@cora.upr.ac.id' }}"
                                    class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl bg-slate-50 border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-100' }} text-slate-900 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:outline-none transition-colors">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Password' : 'Kata Sandi' }}
                            </label>
                            <div class="relative">
                                <span aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                </span>
                                <input id="password" type="password" name="password"
                                    autocomplete="current-password" required
                                    placeholder="••••••••"
                                    class="w-full pl-10 pr-11 py-2.5 text-sm rounded-xl bg-slate-50 border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-300 focus:border-indigo-600 focus:ring-indigo-100' }} text-slate-900 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:outline-none transition-colors">
                                <button type="button" id="toggleAdminPassword"
                                    aria-label="{{ $isEn ? 'Show or hide password' : 'Tampilkan atau sembunyikan kata sandi' }}"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800 cursor-pointer focus:outline-none focus:text-indigo-600">
                                    <svg id="adminEyeOpen" aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg id="adminEyeClosed" aria-hidden="true" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <button id="adminLoginSubmit" type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 min-h-[46px] rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm hover:shadow transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-70">
                            <span>{{ $isEn ? 'Sign In to Admin Panel' : 'Masuk ke Admin Panel' }}</span>
                            <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </button>
                    </form>

                    {{-- Footer Links --}}
                    <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center gap-1.5 font-medium text-slate-500 hover:text-slate-800 transition-colors">
                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                            </svg>
                            <span>{{ $isEn ? 'Back to Homepage' : 'Kembali ke Beranda' }}</span>
                        </a>
                        <a href="{{ route('guide.elicitor') }}" class="font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">
                            {{ $isEn ? 'Open Elicitor Guide' : 'Buka Panduan Elicitor' }}
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('toggleAdminPassword');
        const input = document.getElementById('password');
        const eyeOpen = document.getElementById('adminEyeOpen');
        const eyeClosed = document.getElementById('adminEyeClosed');

        if (btn && input) {
            btn.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', String(show));
                eyeOpen.classList.toggle('hidden', show);
                eyeClosed.classList.toggle('hidden', !show);
            });
        }

        const form = document.getElementById('adminLoginForm');
        const submitBtn = document.getElementById('adminLoginSubmit');
        if (form && submitBtn) {
            form.addEventListener('submit', () => {
                submitBtn.disabled = true;
            });
        }
    });
</script>
@endsection
