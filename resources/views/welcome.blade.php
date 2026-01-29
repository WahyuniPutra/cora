@extends('layouts.public')

@section('content')
    <style>
        .text-rotate {
            display: inline-flex;
            overflow: hidden;
            height: 1.5em; 
            line-height: 1.5em;
            vertical-align: middle;
            position: relative;
            margin-left: 0.25rem; /* Tambahkan sedikit jarak */
        }

        .text-rotate>div {
            display: flex;
            flex-direction: column;
            animation: rotateText 6s infinite ease-in-out;
            text-align: left;
        }

        /* Item wrapper */
        .rotate-item {
            height: 1.5em;
            display: flex;
            align-items: center;
        }

        @keyframes rotateText {
            0%, 20% { transform: translateY(0); }
            33%, 53% { transform: translateY(-1.5em); }
            66%, 86% { transform: translateY(-3em); }
            100% { transform: translateY(0); }
        }
    </style>
    <div class="min-h-screen flex items-center bg-gradient-to-b from-base-100 via-base-200 to-base-100 py-10">
        <div class="site-container">
            <!-- Hero Section -->
            <div class="flex flex-col items-center mb-10">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-base-300 bg-base-200 px-4 py-1 text-xs font-medium uppercase tracking-[0.18em] text-base-content shadow-sm backdrop-blur">
                    <!-- Heroicon: Sparkles -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary animate-pulse" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4m0 0V3m0 4h4m-4 0H1m18 0v4m0 0V7m0 4h4m-4 0h-4m-4 8v4m0 0v-4m0 4h4m-4 0H7" />
                    </svg>
                    Agen Wawancara Digital · LLM Inside
                </span>
                <h1
                    class="font-bold text-3xl md:text-4xl lg:text-5xl text-base-content leading-tight tracking-tight mt-4 text-center">
                    👋 Selamat Datang di
                    <span class="bg-gradient-to-r from-primary via-accent to-secondary bg-clip-text text-transparent">
                        Agen Wawancara Digital
                    </span>
                </h1>
                <p class="text-base md:text-lg text-base-content/80 max-w-2xl mx-auto mt-4 text-center">
                    Sistem wawancara cerdas berbasis <span class="font-semibold">Laravel 10</span> + <span
                        class="font-semibold">LLM (Gemini)</span> 
                    <span> 
                        untuk menggali kebutuhan perangkat lunak yang Otomatis, Terstruktur, Dan terdokumentasi.
</span>
                    </span>
                </p>
            </div>

            <!-- Stats Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12 w-full max-w-4xl mx-auto">
                <!-- Stat 1: Project -->
                <div class="stats shadow bg-base-100 border border-base-300">
                    <div class="stat place-items-center">
                        <div class="stat-title text-base-content/70">Total Project</div>
                        <div class="stat-value text-primary">{{ $totalProjects ?? 0 }}</div>
                        <div class="stat-desc text-base-content/60">Proyek dikelola sistem</div>
                        <div class="stat-figure text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                    </div>
                </div>
                
                <!-- Stat 2: Stakeholder -->
                <div class="stats shadow bg-base-100 border border-base-300">
                    <div class="stat place-items-center">
                        <div class="stat-title text-base-content/70">Total Stakeholder</div>
                        <div class="stat-value text-secondary">{{ $totalStakeholders ?? 0 }}</div>
                        <div class="stat-desc text-base-content/60">Partisipan wawancara</div>
                        <div class="stat-figure text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Stat 3: Mitra -->
                <div class="stats shadow bg-base-100 border border-base-300">
                    <div class="stat place-items-center">
                        <div class="stat-title text-base-content/70">Mitra</div>
                        <div class="stat-value text-accent">{{ $totalInstitutions ?? 0 }}</div>
                        <div class="stat-desc text-base-content/60">Mitra terdaftar</div>
                        <div class="stat-figure text-accent">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Info / Fitur -->
                <div
                    class="rounded-2xl border border-base-300 bg-base-200 shadow-lg shadow-base-300/20 p-6 relative backdrop-blur">
                    <div class="pointer-events-none absolute rounded-full opacity-20"
                        style="width: 260px; height: 260px; background: radial-gradient(circle, rgba(37,99,235,0.18), transparent 65%); top: -80px; right: -60px;">
                    </div>
                    <h2 class="text-2xl lg:text-3xl font-semibold text-base-content mb-3 relative">Wawancara yang lebih pintar,
                        bukan lebih lama.</h2>
                    <p class="text-base-content/80 mb-4 relative">Platform ini dirancang untuk membantu analis, peneliti, dan
                        pengembang dalam melakukan wawancara kebutuhan tanpa harus menyusun pertanyaan dari nol.</p>
                    <ul class="space-y-4 mb-4">
                        <li class="flex gap-3 items-start">
                            <!-- Heroicon: AdjustmentsHorizontal -->
                            <span
                                class="mt-1 flex h-7 w-7 items-center justify-center rounded-full bg-base-300 text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h8M4 18h16" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-semibold mb-1 text-base-content">Pertanyaan adaptif</p>
                                <p class="mb-0 text-base-content/70 text-sm">Sistem menyesuaikan pertanyaan berdasarkan jawaban
                                    stakeholder secara dinamis.</p>
                            </div>
                        </li>
                        <li class="flex gap-3 items-start">
                            <!-- Heroicon: ChartBar -->
                            <span
                                class="mt-1 flex h-7 w-7 items-center justify-center rounded-full bg-base-300 text-accent">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-semibold mb-1 text-base-content">Jejak wawancara tersimpan rapi</p>
                                <p class="mb-0 text-base-content/70 text-sm">Semua sesi wawancara terdokumentasi secara sistematis
                                    untuk analisis lanjutan.</p>
                            </div>
                        </li>
                        <li class="flex gap-3 items-start">
                            <!-- Heroicon: Key -->
                            <span
                                class="mt-1 flex h-7 w-7 items-center justify-center rounded-full bg-base-300 text-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 17v-6m0 0V7m0 4h4m-4 0H8" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-semibold mb-1 text-base-content">Akses berbasis tiket</p>
                                <p class="mb-0 text-base-content/70 text-sm">Setiap stakeholder memiliki tiket unik untuk menjaga
                                    kerahasiaan dan konteks proyek.</p>
                            </div>
                        </li>
                    </ul>
                    <p class="text-xs text-info relative mb-0">Tip: Mulai dari login sebagai stakeholder untuk
                        merasakan alur wawancara dari sisi pengguna akhir.</p>
                </div>
                <!-- Card Login -->
                <div class="flex flex-col gap-6">
                    <!-- Stakeholder Card -->
                    <div
                        class="card bg-base-100 text-base-content shadow-xl rounded-2xl border border-base-300 hover:shadow-primary/20 transition-all duration-200 hover:-translate-y-1">
                        <div class="card-body text-center p-6 space-y-3">
                            <div
                                class="inline-flex items-center justify-center rounded-full bg-primary/20 px-3 py-1 text-xs text-primary mb-2">
                                <!-- Heroicon: User -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 inline" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5.121 17.804A9.001 9.001 0 0112 15c2.21 0 4.21.805 5.879 2.146M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Mode Stakeholder
                            </div>
                            <h5 class="card-title font-semibold text-lg md:text-xl mb-2">Masuk Sebagai Stakeholder</h5>
                            <p class="mb-4 text-base-content/80 text-sm md:text-base">Gunakan tiket yang diberikan untuk mengikuti
                                sesi wawancara proyek Anda dan jawab pertanyaan secara interaktif.</p>
                            <a href="{{ route('stakeholder.login.form') }}"
                                class="btn btn-primary w-full py-2.5 font-semibold rounded-lg text-sm md:text-base hover:bg-primary-focus border-0 transition-all duration-200 flex items-center justify-center gap-2">
                                <span>Login Stakeholder</span>
                                <!-- Heroicon: ArrowRight -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <!-- Admin Card -->
                    <div
                        class="card bg-base-100 text-base-content shadow-xl rounded-2xl border border-base-300 hover:shadow-primary/20 transition-all duration-200 hover:-translate-y-1">
                        <div class="card-body text-center p-6 space-y-3">
                            <div
                                class="inline-flex items-center justify-center rounded-full bg-secondary/20 px-3 py-1 text-xs text-secondary mb-2">
                                <!-- Heroicon: ShieldCheck -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 inline" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2l4-4m1.5-2.5A9.003 9.003 0 003 7.5V12a9.003 9.003 0 0012 8.5A9.003 9.003 0 0021 12V7.5a9.003 9.003 0 00-7.5-2.5z" />
                                </svg>
                                Mode Admin
                            </div>
                            <h5 class="card-title font-semibold text-lg md:text-xl mb-2">Masuk Sebagai Admin</h5>
                            <p class="mb-4 text-base-content/80 text-sm md:text-base">Kelola proyek, tiket akses, dan pantau
                                perjalanan wawancara seluruh stakeholder dalam satu panel kontrol.</p>
                            <a href="{{ route('admin.login.form') }}"
                                class="btn btn-outline btn-secondary w-full py-2.5 font-semibold rounded-lg text-sm md:text-base transition-all duration-200 flex items-center justify-center gap-2">
                                <span>Login Admin</span>
                                <!-- Heroicon: ArrowRight -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <!-- Info kecil di bawah card -->
                    <p class="text-center text-xs text-info mt-1">Belum punya tiket? Hubungi admin proyek Anda untuk
                        mendapatkan akses wawancara.</p>
                </div>
            </div>
        </div>
    </div>
        </div>
            </div>
        </div>
    </div>
@endsection