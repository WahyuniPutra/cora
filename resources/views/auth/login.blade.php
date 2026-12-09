@extends('layouts.public')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
@endphp

<section class="min-h-[calc(100vh-10rem)] bg-gradient-to-b from-slate-50 via-blue-50/30 to-slate-50 py-10 lg:py-14 px-4 sm:px-6 flex items-center">
    <div class="w-full max-w-md mx-auto">
        <div class="bg-white border border-slate-200/90 rounded-3xl shadow-xl shadow-slate-200/60 p-6 sm:p-8 space-y-6">

            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    <span>{{ $isEn ? 'Account Sign In' : 'Akses Akun CORA' }}</span>
                </span>
            </div>

            <div class="space-y-1.5">
                <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                    {{ $isEn ? 'Sign In to CORA' : 'Masuk ke CORA' }}
                </h1>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $isEn ? 'Enter your account email and password to continue.' : 'Masukkan alamat email dan kata sandi akun Anda untuk melanjutkan.' }}
                </p>
            </div>

            @if (session('status'))
                <div role="status" class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-900">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800 mb-1.5">
                        {{ $isEn ? 'Email Address' : 'Alamat Email' }}
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        autocomplete="username" required autofocus
                        placeholder="nama@instansi.ac.id"
                        class="w-full px-4 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:outline-none transition-colors">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800 mb-1.5">
                        {{ $isEn ? 'Password' : 'Kata Sandi' }}
                    </label>
                    <div class="relative">
                        <input id="password" type="password" name="password"
                            autocomplete="current-password" required
                            placeholder="••••••••"
                            class="w-full pl-4 pr-11 py-2.5 text-sm rounded-xl bg-slate-50 border border-slate-300 text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-100 focus:outline-none transition-colors">
                        <button type="button" id="toggleAuthPassword"
                            aria-label="{{ $isEn ? 'Show or hide password' : 'Tampilkan atau sembunyikan kata sandi' }}"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800 cursor-pointer">
                            <svg id="authEyeOpen" aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg id="authEyeClosed" aria-hidden="true" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label for="remember_me" class="inline-flex items-center gap-2 text-slate-700 cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        <span>{{ $isEn ? 'Remember me' : 'Ingat saya' }}</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                            {{ $isEn ? 'Forgot password?' : 'Lupa kata sandi?' }}
                        </a>
                    @endif
                </div>

                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-5 min-h-[46px] rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm transition-colors cursor-pointer">
                    <span>{{ $isEn ? 'Sign In' : 'Masuk' }}</span>
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-slate-800 transition-colors">
                    <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>{{ $isEn ? 'Back to Homepage' : 'Kembali ke Beranda' }}</span>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('toggleAuthPassword');
        const input = document.getElementById('password');
        const eyeOpen = document.getElementById('authEyeOpen');
        const eyeClosed = document.getElementById('authEyeClosed');
        if (btn && input) {
            btn.addEventListener('click', () => {
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', String(show));
                eyeOpen.classList.toggle('hidden', show);
                eyeClosed.classList.toggle('hidden', !show);
            });
        }
    });
</script>
@endsection
