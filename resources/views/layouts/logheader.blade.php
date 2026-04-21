<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ config('app.name', 'Agen Wawancara Berbasis LLM') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('faviconbaru.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('faviconbaru.png') }}" />

    {{-- Tailwind CDN + DaisyUI plugin (CDN mode) --}}
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script>
        tailwind.config = {
            darkMode: false,
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#2563eb', // blue-600
                            light: '#3b82f6', // blue-500
                            dark: '#1e40af', // blue-800
                        },
                        background: {
                            DEFAULT: '#ffffff',
                        },
                    },
                }
            },
            plugins: [daisyui],
            daisyui: {
                themes: [
                    {
                        myblue: {
                            primary: '#2563eb',
                            secondary: '#3b82f6',
                            accent: '#0ea5e9',
                            neutral: '#f3f4f6',
                            'base-100': '#ffffff',
                            info: '#38bdf8',
                            success: '#22d3ee',
                            warning: '#fbbf24',
                            error: '#ef4444',
                        }
                    }
                ],
            },
        }
    </script>
    {{-- Jika kamu ingin font atau stylesheet tambahan, masukkan di sini --}}
    <style>
        .site-container {
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }
    </style>
</head>

<body class="bg-sky-50 text-slate-800 antialiased">

    <!-- Modern DaisyUI Navbar Header with Light/Dark Toggle and Adaptive Text Color -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b border-sky-100">
        <div class="site-container">
            <div class="navbar bg-white rounded-box shadow-none px-0">
                <div class="navbar-start">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-lg flex items-center justify-center bg-sky-600 text-white font-semibold shadow">
                            🤖
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-900">
                                {{ config('app.name', 'Agen Wawancara Berbasis LLM') }}
                            </div>
                            <div class="text-[11px] text-slate-500 -mt-0.5">Agen wawancara berbasis
                                LLM</div>
                        </div>
                    </a>
                </div>
                <div class="navbar-center hidden md:flex">
                    <ul class="menu menu-horizontal px-1 gap-2">
                        <li><a href="{{ route('home') }}" class="font-medium text-slate-700">Beranda</a></li>
                        <li>
                            <a href="{{ route('about') }}" class="font-medium text-slate-700">Tentang</a>
                        </li>
                        <li><a href="{{ route('contact') }}" class="font-medium text-slate-700">Kontak</a></li>
                    </ul>
                </div>

                @auth
                    <div class="hidden sm:flex items-center gap-3">
                        <span class="text-sm text-slate-600">👋 Halo, <span
                                class="font-semibold text-sky-700">{{ Auth::user()->name }}</span></span>
                        <a href="{{ route('profile.edit') }}"
                            class="btn btn-sm btn-ghost normal-case border border-sky-100 text-slate-700">Profil</a>
                        <form method="POST" action="{{ route('stakeholder.logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-error normal-case text-white">Logout</button>
                        </form>
                    </div>
                @else
                    <!-- <div class="hidden sm:flex items-center gap-2">
                            <a href="{{ route('login') }}" class="btn btn-sm btn-primary normal-case">Masuk</a>
                            <a href="{{ route('register') }}"
                                class="btn btn-sm btn-outline normal-case text-slate-700 border-sky-100">Daftar</a>
                        </div> -->
                @endauth
                <!-- Mobile menu -->
                <div class="md:hidden">
                    <div class="dropdown dropdown-end">
                        <label tabindex="0" class="btn btn-ghost btn-circle text-slate-700">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </label>
                        <ul tabindex="0"
                            class="menu menu-sm dropdown-content mt-2 p-2 shadow bg-white rounded-box w-56 border border-sky-100">
                            <li><a href="{{ route('home') }}" class="text-slate-700">Beranda</a>
                            </li>
                            <li><a class="text-slate-700">Tentang</a></li>
                            <li><a class="text-slate-700">Kontak</a></li>
                            @auth
                                <li><a href="{{ route('profile.edit') }}" class="text-slate-700">Profil</a></li>
                                <li>
                                    <form method="POST" action="{{ route('stakeholder.logout') }}" class="w-full">
                                        @csrf
                                        <button type="submit" class="w-full text-left text-red-600">Logout</button>
                                    </form>
                                </li>
                            @else
                                <li><a href="{{ route('login') }}" class="text-slate-700">Masuk</a>
                                </li>
                                <li><a href="{{ route('register') }}" class="text-slate-700">Daftar</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </header>
    <script>

    </script>

    {{-- CONTENT --}}
    <main>
        <div class="w-full h-full mx-auto min-h-full">
            @yield('contentlog')
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="bg-white border-t border-blue-200">
        <div class="site-container py-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-lg flex items-center justify-center bg-blue-600 text-white font-semibold shadow">
                    <!-- Heroicon: LockClosed -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 11V7a4 4 0 118 0v4m-8 0h8m-8 0v4m8-4v4m-8 0h8" />
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-semibold text-black">
                        {{ config('app.name', 'Agen Wawancara Berbasis LLM') }}
                    </div>
                    <div class="text-xs text-blue-500">Panel Login &amp; Register</div>
                </div>
            </div>
            <div class="text-sm text-black flex items-center gap-4">
                <span>© {{ date('Y') }}. Semua hak dilindungi.</span>
                <a class="hover:text-blue-600" href="#">Kebijakan Privasi</a>
                <a class="hover:text-blue-600" href="#">Syarat &amp; Ketentuan</a>
            </div>
        </div>
    </footer>

</body>

</html>
