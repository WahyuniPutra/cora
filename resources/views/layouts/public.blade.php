<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ config('app.name', 'CORA') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('faviconbaru.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('faviconbaru.png') }}" />

    {{-- Tailwind CDN + DaisyUI plugin (CDN mode) --}}
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.23/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        // Hapus preferensi tema lama yang mungkin tersimpan
        try {
            localStorage.removeItem('theme');
            document.documentElement.setAttribute('data-theme', 'light');
        } catch (e) {}

        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#2563eb',
                            light: '#3b82f6',
                            dark: '#1e40af',
                        },
                    },
                }
            },
        }

        @if(auth()->check() && auth()->user()->role === 'admin')
        function adminNotification() {
            return {
                unreadCount: 0,
                showToast: false,
                loaded: false,
                interval: null,

                init() {
                    console.log('Admin Notification Initialized');
                    this.checkUnread();
                    // Polling every 5 seconds
                    this.interval = setInterval(() => {
                        this.checkUnread();
                    }, 5000);
                },

                async checkUnread() {
                    try {
                        const res = await fetch('{{ route("admin.support.checkUnread", [], false) }}', {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });
                        if (!res.ok) throw new Error('Network response was not ok');
                        const contentType = (res.headers.get('content-type') || '').toLowerCase();
                        if (!contentType.includes('application/json') && !contentType.includes('+json')) {
                            throw new Error('Server mengembalikan response non-JSON.');
                        }
                        const data = await res.json();
                        const newCount = parseInt(data.unread_count) || 0;
                        
                        console.log('Unread Count:', newCount);

                        // Show toast only if count increases and it's not the initial load
                        if (this.loaded && newCount > this.unreadCount) {
                            this.showToast = true;
                            setTimeout(() => this.showToast = false, 5000);
                        }
                        
                        this.unreadCount = newCount;
                        this.loaded = true;
                    } catch (e) {
                        console.error('Failed to check unread messages:', e);
                    }
                }
            }
        }
        @endif
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .site-container {
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }
    </style>
</head>

<body class="bg-base-200 text-base-content antialiased min-h-screen flex flex-col"
    @if(auth()->check() && auth()->user()->role === 'admin')
        x-data="adminNotification()"
    @endif>

    {{-- Admin Toast Notification --}}
    @if(auth()->check() && auth()->user()->role === 'admin')
        <div class="fixed top-20 right-5 z-[9999] transition-all duration-500"
             x-show="showToast"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full opacity-0"
             x-transition:enter-end="translate-x-0 opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0 opacity-100"
             x-transition:leave-end="translate-x-full opacity-0"
             style="display: none;">
            <div role="alert" class="alert alert-info shadow-lg cursor-pointer" @click="window.location.href='{{ route('admin.support.index') }}'">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <h3 class="font-bold">{{ __('Pesan Baru!') }}</h3>
                    <div class="text-xs">{{ __('Ada pesan dukungan baru masuk.') }}</div>
                </div>
            </div>
        </div>
    @endif

    <!-- Header: modern DaisyUI navbar -->
    <header class="sticky top-0 z-50 bg-base-100/90 backdrop-blur border-b border-base-300">
        <div class="site-container">
            <div class="navbar bg-base-100 rounded-box shadow-none px-0">
                <div class="navbar-start">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <img src="{{ asset('assets/logoooo.png') }}" alt="Logo" class="h-10 w-auto object-contain">
                        <div>
                            <div class="text-sm font-bold text-base-content">
                                {{ config('app.name', 'Agen Wawancara Berbasis LLM') }}
                            </div>
                            <div class="text-[11px] text-base-content/70 -mt-0.5">Conversational Oracle for Requirements Analysis</div>
                        </div>
                    </a>
                </div>

                <div class="navbar-center hidden md:flex">
                    <ul class="menu menu-horizontal px-1 gap-2">
                        <li>
                            <a href="{{ route('home') }}" class="font-medium text-base-content">{{ __('Beranda') }}</a>
                        </li>

                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <li>
                                <a href="{{ route('admin.support.index') }}" class="font-medium text-base-content relative">
                                    Support Chat
                                    <span x-show="unreadCount > 0" class="badge badge-sm badge-error absolute -top-1 -right-3 animate-pulse shadow-md border-white border-2" x-text="unreadCount" style="display: none;"></span>
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('about') }}" class="font-medium text-base-content">{{ __('Tentang') }}</a>
                            </li>
                        @endif

                        <li>
                            <a href="{{ route('contact') }}" class="font-medium text-base-content">{{ __('Kontak') }}</a>
                        </li>

                        <li>
                            <details>
                                <summary class="font-semibold text-primary bg-primary/10 hover:bg-primary/20 border border-primary/20 rounded-lg px-3 py-1.5 flex items-center gap-1.5 transition-all cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    <span>{{ __('Panduan') }}</span>
                                </summary>
                                <ul class="p-2 bg-base-100 min-w-[220px] z-[100] border border-base-300 shadow-xl rounded-box">
                                    <li>
                                        <a href="{{ route('guide.stakeholder') }}" class="{{ request()->routeIs('guide.stakeholder') ? 'active' : '' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                            {{ __('Panduan Stakeholder') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('guide.elicitor') }}" class="{{ request()->routeIs('guide.elicitor') ? 'active' : '' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            {{ __('Panduan Elicitor') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('guide.faq') }}" class="{{ request()->routeIs('guide.faq') ? 'active' : '' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            {{ __('FAQ') }}
                                        </a>
                                    </li>
                                </ul>
                            </details>
                        </li>

                            {{-- MENU KHUSUS STAKEHOLDER --}}
                            @if(auth()->check() && auth()->user()->role === 'stakeholder')
                            <li>
                                <details>
                                    <summary class="font-medium text-base-content font-bold text-primary">{{ __('Menu Stakeholder') }}</summary>
                                    <ul class="p-2 bg-base-100 min-w-[220px] z-[100] border border-base-300 shadow-xl rounded-box">
                                        <li>
                                            <a href="{{ route('stakeholder.dashboard') }}" class="{{ request()->routeIs('stakeholder.dashboard') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                                                {{ __('Dashboard') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('interview.index') }}" class="{{ request()->routeIs('interview.index') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                                                {{ __('Wawancara Saya') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('ticket.form') }}" class="{{ request()->routeIs('ticket.form') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>
                                                {{ __('Gabung Proyek') }}
                                            </a>
                                        </li>
                                    </ul>
                                </details>
                            </li>
                            @endif

                            {{-- MENU KHUSUS ADMIN --}}
                        @if(auth()->check() && auth()->user()->role === 'admin')
                            <li>
                                <details>
                                    <summary class="font-medium text-base-content font-bold text-primary">{{ __('Admin Panel') }}</summary>
                                    <ul class="p-2 bg-base-100 min-w-[220px] z-[100] border border-base-300 shadow-xl rounded-box">
                                        <li>
                                            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                                                {{ __('Dashboard') }}
                                            </a>
                                        </li>
                                        
                                        <li class="menu-title px-4 py-2 text-xs uppercase text-base-content/50 font-semibold tracking-wider">
                                            Manajemen Utama
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                                                {{ __('Proyek') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.admins.index') }}" class="{{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                                {{ __('Manajemen Admin') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.stakeholders.index') }}" class="{{ request()->routeIs('admin.stakeholders.*') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                                {{ __('Stakeholder & Tiket') }}
                                            </a>
                                        </li>
                                        
                                        <li class="menu-title px-4 py-2 text-xs uppercase text-base-content/50 font-semibold tracking-wider mt-2">
                                            {{ __('Monitoring & Hasil') }}
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.monitoring.index') }}" class="{{ request()->routeIs('admin.monitoring.index') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                                {{ __('Monitoring Wawancara') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.monitoring.falsevalid') }}" class="{{ request()->routeIs('admin.monitoring.falsevalid') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                False Valid
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.monitoring.rag_knowledge') }}" class="{{ request()->routeIs('admin.monitoring.rag_knowledge') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                                RAG Knowledge
                                            </a>
                                        </li>
                                        <li>
                                            @php
                                                $ragPersonasUrl = \Illuminate\Support\Facades\Route::has('admin.monitoring.rag_personas')
                                                    ? route('admin.monitoring.rag_personas')
                                                    : url('/admin/monitoring/rag-personas');
                                                $ragPersonasActive = request()->routeIs('admin.monitoring.rag_personas') || request()->is('admin/monitoring/rag-personas*');
                                            @endphp
                                            <a href="{{ $ragPersonasUrl }}" class="{{ $ragPersonasActive ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                                RAG Personas
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.analysis.index') }}" class="{{ request()->routeIs('admin.analysis.*') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                {{ __('Analisis & Laporan') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.withdrawals.index') }}" class="{{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                {{ __('Penarikan Data') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.monitoring.llm_usage') }}" class="{{ request()->routeIs('admin.monitoring.llm_usage*') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                                                {{ __('Monitoring API LLM') }}
                                            </a>
                                        </li>
                                        
                                        <li class="menu-title px-4 py-2 text-xs uppercase text-base-content/50 font-semibold tracking-wider mt-2">
                                            {{ __('Pengaturan & Bantuan') }}
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                {{ __('Pengaturan Sistem') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.manual-books.index') }}" class="{{ request()->routeIs('admin.manual-books.*') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                                {{ __('Manual Book CORA') }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.support.index') }}" class="{{ request()->routeIs('admin.support.*') ? 'active' : '' }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                                                Support Chat
                                                <span x-show="unreadCount > 0" class="badge badge-xs badge-error ml-2" x-text="unreadCount" style="display: none;"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </details>
                            </li>
                        @endif
                    </ul>

                </div>

                {{-- Desktop auth area --}}
                <div class="hidden sm:flex items-center gap-2.5 shrink-0">
                    <div class="dropdown dropdown-end">
                        <label tabindex="0" class="btn btn-sm btn-ghost normal-case border border-base-300 gap-1.5 flex items-center">
                            @if(app()->getLocale() === 'id')
                                <svg class="w-4 h-3 rounded-[2px] shadow-xs border border-slate-200 inline-block shrink-0" viewBox="0 0 640 480"><g fill-rule="evenodd"><path fill="#e70011" d="M0 0h640v240H0z"/><path fill="#ffffff" d="M0 240h640v240H0z"/></g></svg>
                                <span>ID</span>
                            @else
                                <svg class="w-4 h-3 rounded-[2px] shadow-xs border border-slate-200 inline-block shrink-0" viewBox="0 0 640 480"><path fill="#012169" d="M0 0h640v480H0z"/><path fill="#FFF" d="m75 0 245 184v112L75 480H0V330l197-150L0 30V0h75zm490 0L320 184v112l245 184h75V330L443 180 640 30V0h-75z"/><path stroke="#FFF" stroke-width="80" d="M320 0v480M0 240h640"/><path stroke="#C8102E" stroke-width="48" d="M320 0v480M0 240h640"/><path fill="#C8102E" d="m0 0 240 180h-46L0 35V0zm640 0L400 180h46l194-145V0zm0 480L400 300h46l194 145v35zM0 480l240-180h-46L0 445v35z"/></svg>
                                <span>EN</span>
                            @endif
                        </label>
                        <ul tabindex="0" class="dropdown-content menu p-2 shadow-lg bg-base-100 rounded-box w-28 z-[100] border border-base-300">
                            <li>
                                <a href="{{ route('locale.switch', 'id') }}" class="flex items-center gap-2 {{ app()->getLocale() === 'id' ? 'active' : '' }}">
                                    <svg class="w-4 h-3 rounded-[2px] shadow-xs border border-slate-200 shrink-0" viewBox="0 0 640 480"><g fill-rule="evenodd"><path fill="#e70011" d="M0 0h640v240H0z"/><path fill="#ffffff" d="M0 240h640v240H0z"/></g></svg>
                                    <span>ID</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('locale.switch', 'en') }}" class="flex items-center gap-2 {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                                    <svg class="w-4 h-3 rounded-[2px] shadow-xs border border-slate-200 shrink-0" viewBox="0 0 640 480"><path fill="#012169" d="M0 0h640v480H0z"/><path fill="#FFF" d="m75 0 245 184v112L75 480H0V330l197-150L0 30V0h75zm490 0L320 184v112l245 184h75V330L443 180 640 30V0h-75z"/><path stroke="#FFF" stroke-width="80" d="M320 0v480M0 240h640"/><path stroke="#C8102E" stroke-width="48" d="M320 0v480M0 240h640"/><path fill="#C8102E" d="m0 0 240 180h-46L0 35V0zm640 0L400 180h46l194-145V0zm0 480L400 300h46l194 145v35zM0 480l240-180h-46L0 445v35z"/></svg>
                                    <span>EN</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                @auth
                        <span class="text-sm text-base-content/80 flex items-center gap-2">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="h-8 w-8 rounded-full object-cover border border-base-300" alt="Avatar">
                            @else
                                <div class="avatar placeholder">
                                    <div class="bg-primary text-neutral-content rounded-full w-8">
                                        <span class="text-xs">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                    </div>
                                </div>
                            @endif
                            <span class="hidden xl:inline-flex items-center gap-1 whitespace-nowrap">
                                <span>{{ __('Halo,') }}</span>
                                <span class="font-semibold text-primary truncate max-w-[120px]" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</span>
                            </span>
                        </span>

                        <a href="{{ route('profile.show') }}"
                            class="btn btn-sm btn-ghost normal-case border border-base-300 text-base-content whitespace-nowrap shrink-0">{{ __('Profil') }}</a>

                        <form method="POST"
                            action="{{ auth()->user()->role === 'admin' ? route('admin.logout') : route('stakeholder.logout') }}"
                            class="inline shrink-0"
                            onsubmit="return confirm('{{ __('Yakin ingin logout?') }}')">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-error normal-case text-white whitespace-nowrap shrink-0">{{ __('Logout') }}</button>

                        </form>
                @endauth
                
                @guest
                        <a href="{{ route('stakeholder.register') }}" class="btn btn-sm btn-primary normal-case">{{ __('Daftar') }}</a>
                @endguest
                </div>

                <!-- Mobile menu -->
                <div class="md:hidden">
                    <div class="dropdown dropdown-end">
                        <label tabindex="0" class="btn btn-ghost btn-circle text-base-content" aria-label="{{ __('Buka menu') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" /></svg>
                        </label>
                        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-base-100 rounded-box w-52">
                            <li><a href="{{ route('home') }}">{{ __('Beranda') }}</a></li>
                            <li><a href="{{ route('about') }}">{{ __('Tentang') }}</a></li>
                            <li><a href="{{ route('contact') }}">{{ __('Kontak') }}</a></li>
                            <li>
                                <details>
                                    <summary class="font-semibold text-primary">
                                        {{ __('Panduan') }}
                                    </summary>
                                    <ul>
                                        <li><a href="{{ route('guide.stakeholder') }}">{{ __('Panduan Stakeholder') }}</a></li>
                                        <li><a href="{{ route('guide.elicitor') }}">{{ __('Panduan Elicitor') }}</a></li>
                                        <li><a href="{{ route('guide.faq') }}">{{ __('FAQ') }}</a></li>
                                    </ul>
                                </details>
                            </li>

                            @guest
                                <li class="mt-2 border-t border-base-200 pt-2"></li>
                                <li><a href="{{ route('stakeholder.login.form') }}">{{ __('Masuk') }}</a></li>
                                <li><a href="{{ route('stakeholder.register') }}" class="font-bold text-primary">{{ __('Daftar') }}</a></li>
                            @endguest
                            
                            @if(auth()->check() && auth()->user()->role === 'stakeholder')
                                <li>
                                    <details>
                                        <summary>{{ __('Menu Stakeholder') }}</summary>
                                        <ul>
                                            <li><a href="{{ route('stakeholder.dashboard') }}">{{ __('Dashboard') }}</a></li>
                                            <li><a href="{{ route('interview.index') }}">{{ __('Wawancara Saya') }}</a></li>
                                            <li><a href="{{ route('ticket.form') }}">{{ __('Gabung Proyek') }}</a></li>
                                        </ul>
                                    </details>
                                </li>
                            @endif

                            @if(auth()->check() && auth()->user()->role === 'admin')
                                <li>
                                    <details>
                                        <summary>{{ __('Admin Panel') }}</summary>
                                        <ul>
                                            <li><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></li>
                                            <li><a href="{{ route('admin.projects.index') }}">{{ __('Proyek') }}</a></li>
                                            <li><a href="{{ route('admin.stakeholders.index') }}">{{ __('Stakeholder') }}</a></li>
                                            <li><a href="{{ route('admin.monitoring.index') }}">{{ __('Monitoring') }}</a></li>
                                            <li><a href="{{ route('admin.monitoring.falsevalid') }}">False Valid</a></li>
                                            <li><a href="{{ route('admin.monitoring.rag_knowledge') }}">RAG Knowledge</a></li>
                                            <li><a href="{{ route('admin.monitoring.rag_personas') }}">RAG Personas</a></li>
                                            <li><a href="{{ route('admin.analysis.index') }}">{{ __('Analisis') }}</a></li>
                                            <li><a href="{{ route('admin.settings.index') }}">{{ __('Pengaturan Sistem') }}</a></li>
                                            <li><a href="{{ route('admin.manual-books.index') }}">{{ __('Manual Book CORA') }}</a></li>
                                            <li>
                                                <a href="{{ route('admin.support.index') }}">
                                                    Support Chat
                                                    <span x-show="unreadCount > 0" class="badge badge-xs badge-error ml-2" x-text="unreadCount" style="display: none;"></span>
                                                </a>
                                            </li>
                                        </ul>
                                    </details>
                                </li>
                            @endif

                            @auth
                                <li class="mt-2 border-t border-base-200 pt-2"></li>
                                <li>
                                    <form method="POST" action="{{ auth()->user()->role === 'admin' ? route('admin.logout') : route('stakeholder.logout') }}" class="w-full p-0">
                                        @csrf
                                        <button type="submit" class="text-error font-semibold w-full text-left" onclick="return confirm('{{ __('Yakin ingin logout?') }}')">{{ __('Logout') }}</button>
                                    </form>
                                </li>
                            @endauth

                            <li class="mt-2 border-t border-base-200 pt-2"></li>
                            <li>
                                <a href="{{ route('locale.switch', 'id') }}" class="flex items-center gap-2 {{ app()->getLocale() === 'id' ? 'active' : '' }}">
                                    <svg class="w-4 h-3 rounded-[2px] shadow-xs border border-slate-200 shrink-0" viewBox="0 0 640 480"><g fill-rule="evenodd"><path fill="#e70011" d="M0 0h640v240H0z"/><path fill="#ffffff" d="M0 240h640v240H0z"/></g></svg>
                                    <span>Bahasa: ID</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('locale.switch', 'en') }}" class="flex items-center gap-2 {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                                    <svg class="w-4 h-3 rounded-[2px] shadow-xs border border-slate-200 shrink-0" viewBox="0 0 640 480"><path fill="#012169" d="M0 0h640v480H0z"/><path fill="#FFF" d="m75 0 245 184v112L75 480H0V330l197-150L0 30V0h75zm490 0L320 184v112l245 184h75V330L443 180 640 30V0h-75z"/><path stroke="#FFF" stroke-width="80" d="M320 0v480M0 240h640"/><path stroke="#C8102E" stroke-width="48" d="M320 0v480M0 240h640"/><path fill="#C8102E" d="m0 0 240 180h-46L0 35V0zm640 0L400 180h46l194-145V0zm0 480L400 300h46l194 145v35zM0 480l240-180h-46L0 445v35z"/></svg>
                                    <span>Language: EN</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('layouts.footer')

    {{-- CHAT WIDGET STAKEHOLDER --}}
    @if(auth()->check() && auth()->user()->role === 'stakeholder')
        <div x-data="supportChat()" x-init="init()" class="fixed bottom-6 right-6 z-[9999]">
            
            {{-- Chat Box --}}
            <div x-cloak x-show="isOpen" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-10 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-10 scale-95"
                 class="bg-white w-80 sm:w-96 rounded-2xl shadow-2xl border border-blue-100 flex flex-col mb-4 overflow-hidden"
                 style="height: 500px; max-height: 80vh;">
                
                {{-- Header --}}
                <div class="bg-primary p-4 flex items-center justify-between text-white">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                        <h3 class="font-bold">{{ __('Bantuan Admin') }}</h3>
                    </div>
                    <button @click="isOpen = false" class="btn btn-ghost btn-xs btn-circle text-white hover:bg-white/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                {{-- Messages Area --}}
                <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-slate-50" id="chat-messages">
                    <template x-if="messages.length === 0">
                        <div class="text-center text-slate-400 text-sm mt-10">
                            <p>{{ __('Ada yang bisa kami bantu?') }}</p>
                            <p class="text-xs mt-1">{{ __('Admin kami akan segera merespon.') }}</p>
                        </div>
                    </template>

                    <template x-for="msg in messages" :key="msg.id">
                        <div :class="msg.sender_id == {{ auth()->id() }} ? 'chat chat-end' : 'chat chat-start'">
                            <div class="chat-header text-xs opacity-50 mb-1" x-text="msg.sender ? msg.sender.name : 'System'"></div>
                            <div :class="msg.sender_id == {{ auth()->id() }} ? 'chat-bubble chat-bubble-primary text-white' : 'chat-bubble bg-white text-slate-800 shadow-sm border border-slate-200'" x-text="msg.content"></div>
                            <div class="chat-footer opacity-50 text-[10px] mt-1" x-text="formatTime(msg.created_at)"></div>
                        </div>
                    </template>
                    <div x-show="sending" class="chat chat-end opacity-50">
                        <div class="chat-bubble">{{ __('Mengirim...') }}</div>
                    </div>
                </div>

                {{-- Input Area --}}
                <div class="p-3 bg-white border-t border-slate-100">
                    <form @submit.prevent="sendMessage" class="flex items-center gap-2">
                        <input type="text" x-model="newMessage" placeholder="{{ __('Tulis pesan...') }}" class="input input-bordered input-sm w-full focus:outline-none focus:border-primary rounded-full" :disabled="sending">
                        <button type="submit" class="btn btn-primary btn-sm btn-circle" :disabled="!newMessage.trim() || sending">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform rotate-90" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Floating Button --}}
            <button @click="toggleChat" 
                class="btn btn-primary btn-lg btn-circle shadow-lg hover:scale-110 transition-transform duration-200 group relative">
                <span x-show="!isOpen">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </span>
                <span x-show="isOpen" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </span>
                
                {{-- Notification Dot --}}
                <span class="absolute top-0 right-0 w-4 h-4 bg-red-500 rounded-full border-2 border-white" x-show="unreadCount > 0"></span>
            </button>

        </div>

        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <script>
            function supportChat() {
                return {
                    isOpen: false,
                    messages: [],
                    newMessage: '',
                    sending: false,
                    unreadCount: 0,
                    interval: null,

                    init() {
                        this.fetchMessages();
                        // Polling setiap 5 detik
                        this.interval = setInterval(() => {
                            if (this.isOpen) {
                                this.fetchMessages();
                            }
                        }, 5000);
                    },

                    toggleChat() {
                        this.isOpen = !this.isOpen;
                        if (this.isOpen) {
                            this.fetchMessages();
                            this.$nextTick(() => this.scrollToBottom());
                        }
                    },

                    async fetchMessages() {
                        try {
                            const res = await fetch('{{ route("stakeholder.support.index", [], false) }}', {
                                headers: {
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            });
                            const contentType = (res.headers.get('content-type') || '').toLowerCase();
                            if (!res.ok) {
                                throw new Error('Network response was not ok');
                            }
                            if (!contentType.includes('application/json') && !contentType.includes('+json')) {
                                throw new Error('Server mengembalikan response non-JSON.');
                            }
                            const data = await res.json();
                            if (data.conversation && data.conversation.messages) {
                                this.messages = data.conversation.messages;
                            }
                        } catch (e) {
                            console.error('Failed to fetch messages');
                        }
                    },

                    async sendMessage() {
                        if (!this.newMessage.trim()) return;

                        this.sending = true;
                        const content = this.newMessage;
                        this.newMessage = ''; // Clear input immediately for better UX

                        try {
                            const res = await fetch('{{ route("stakeholder.support.store", [], false) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({ content: content })
                            });
                            
                            if (res.ok) {
                                await this.fetchMessages();
                                this.$nextTick(() => this.scrollToBottom());
                            }
                        } catch (e) {
                            console.error('Failed to send message');
                            this.newMessage = content; // Restore on fail
                        } finally {
                            this.sending = false;
                        }
                    },

                    scrollToBottom() {
                        const container = document.getElementById('chat-messages');
                        if (container) {
                            container.scrollTop = container.scrollHeight;
                        }
                    },
                    
                    formatTime(dateString) {
                        const date = new Date(dateString);
                        return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
                    }
                }
            }
        </script>
    @endif

</body>
</html>
