@extends('layouts.public')

@section('content')
    <main class="min-h-screen flex items-center justify-center bg-gradient-to-b from-white via-blue-50 to-white py-12">
        <div class="w-full max-w-md px-4">
            <div class="card bg-white border border-blue-100 shadow-lg rounded-2xl overflow-hidden">
                <div class="card-header bg-gradient-to-r from-blue-600 to-blue-500 text-white p-4">
                    <h2 class="text-lg font-semibold flex items-center gap-3">
                        <!-- Heroicon: UserAdd -->
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9a3 3 0 11-6 0 3 3 0 016 0zM6 21v-2a4 4 0 014-4h4" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12h6" />
                        </svg>
                        <span>Registrasi Stakeholder</span>
                    </h2>
                </div>

                <div class="card-body p-6">
                    <form action="{{ route('stakeholder.register') }}" method="POST" novalidate>
                        @csrf

                        {{-- Nama --}}
                        <label class="label">
                            <span class="label-text text-sm font-medium text-slate-700">Nama</span>
                        </label>
                        <div class="input-group mb-3">
                            <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                <!-- Heroicon: User -->
                                <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5.121 17.804A9 9 0 0112 15a9 9 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </span>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                aria-label="Nama" placeholder="Nama lengkap" />
                        </div>
                        @error('name')
                            <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                        @enderror

                        {{-- Email --}}
                        <label class="label">
                            <span class="label-text text-sm font-medium text-slate-700">Email</span>
                        </label>
                        <div class="input-group mb-3">
                            <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                <!-- Heroicon: Envelope -->
                                <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.5 5L18 8m0 8V8m0 8H3" />
                                </svg>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                aria-label="Email" placeholder="email@domain.com" />
                        </div>
                        @error('email')
                            <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                        @enderror

                        {{-- Instansi --}}
                        <label class="label">
                            <span class="label-text text-sm font-medium text-slate-700">Mitra</span>
                        </label>
                        <div class="input-group mb-3">
                            <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7l9-4 9 4-9 4-9-4zM3 13l9 4 9-4" />
                                </svg>
                            </span>
                            <input type="text" name="institution" value="{{ old('institution') }}"
                                class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                aria-label="Mitra" placeholder="Contoh: Dinas Pertanian, Kelompok Tani, atau Masyarakat Umum" />
                        </div>
                        @error('institution')
                            <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                        @enderror

                        {{-- Jabatan --}}
                        <label class="label">
                            <span class="label-text text-sm font-medium text-slate-700">Pekerjaan</span>
                        </label>
                        <div class="input-group mb-3">
                            <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m-6-8h6" />
                                </svg>
                            </span>
                            <input type="text" name="position" value="{{ old('position') }}"
                                class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                aria-label="Pekerjaan" placeholder="Contoh: Kepala Dinas, Petani, Warga, atau Staff Admin" />
                        </div>
                        @error('position')
                            <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                        @enderror

                        {{-- Tanggal Lahir --}}
                        <label class="label">
                            <span class="label-text text-sm font-medium text-slate-700">Tanggal Lahir</span>
                        </label>
                        <div class="input-group mb-3">
                            <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                <!-- Heroicon: Calendar -->
                                <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 19h14a2 2 0 002-2V9H3v8a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                                class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                aria-label="Tanggal Lahir" placeholder="YYYY-MM-DD" />
                        </div>
                        @error('date_of_birth')
                            <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                        @enderror

                        {{-- Pendidikan Terakhir --}}
                        <label class="label">
                            <span class="label-text text-sm font-medium text-slate-700">Pendidikan Terakhir</span>
                        </label>
                        <div class="input-group mb-3">
                            <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                <!-- Heroicon: AcademicCap -->
                                <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6"/>
                                </svg>
                            </span>
                            <input type="text" name="education" value="{{ old('education') }}"
                                class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                aria-label="Pendidikan" placeholder="Contoh: S1 Administrasi Negara" />
                        </div>
                        @error('education')
                            <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                        @enderror

                        {{-- Password --}}
                        <label class="label">
                            <span class="label-text text-sm font-medium text-slate-700">Password</span>
                        </label>
                        <div class="input-group mb-3">
                            <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                <!-- Heroicon: LockClosed -->
                                <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 11V7a4 4 0 00-8 0v4m4 4v2" />
                                </svg>
                            </span>
                            <input type="password" name="password" required
                                class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                aria-label="Password" placeholder="Minimal 8 karakter" />
                        </div>
                        @error('password')
                            <p class="text-sm text-red-600 mb-2">{{ $message }}</p>
                        @enderror

                        {{-- Konfirmasi Password --}}
                        <label class="label">
                            <span class="label-text text-sm font-medium text-slate-700">Konfirmasi Password</span>
                        </label>
                        <div class="input-group mb-4">
                            <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                <!-- Heroicon: Check -->
                                <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <input type="password" name="password_confirmation" required
                                class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                aria-label="Konfirmasi Password" placeholder="Konfirmasi password" />
                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                            class="btn btn-primary w-full py-2.5 rounded-lg text-white font-semibold focus:outline-none focus:ring-4 focus:ring-blue-200">
                            Daftar
                        </button>

                        <div class="text-center mt-4 text-sm text-slate-600">
                            Sudah punya akun?
                            <a href="{{ route('stakeholder.login.form') }}"
                                class="text-blue-600 font-medium hover:underline">Masuk di sini</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
