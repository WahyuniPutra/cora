@extends('layouts.public')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
    $inputBase = 'w-full px-3.5 py-2.5 text-sm rounded-xl bg-slate-50 border text-slate-900 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:outline-none transition-colors';
    $normalBorder = 'border-slate-300 focus:border-blue-600 focus:ring-blue-100';
    $errorBorder = 'border-rose-400 focus:border-rose-500 focus:ring-rose-100';
@endphp

<section class="min-h-screen bg-gradient-to-b from-slate-50 via-blue-50/30 to-slate-50 py-10 lg:py-12 px-4 sm:px-6">
    <div class="w-full max-w-4xl mx-auto space-y-6">

        <div class="bg-white border border-slate-200/90 rounded-3xl shadow-xl shadow-slate-200/60 overflow-hidden">
            {{-- Top Gradient Accent --}}
            <div class="h-1.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500"></div>

            {{-- Header --}}
            <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
                        <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                        </svg>
                        <span>{{ $isEn ? 'Stakeholder Registration' : 'Khusus Pendaftaran Stakeholder' }}</span>
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        {{ $isEn ? 'Create Your Stakeholder Account' : 'Daftar Akun Stakeholder Baru' }}
                    </h1>
                    <p class="text-sm text-slate-600 leading-relaxed max-w-2xl">
                        {{ $isEn
                            ? 'Complete your account and demographic profile once to join CORA text-only interview projects with your ticket code.'
                            : 'Lengkapi informasi akun dan profil demografi sekali saja untuk bergabung ke proyek wawancara teks CORA menggunakan kode tiket Anda.' }}
                    </p>
                </div>

                <div class="shrink-0 text-sm text-slate-600 sm:text-right">
                    <div>{{ $isEn ? 'Already registered?' : 'Sudah punya akun?' }}</div>
                    <a href="{{ route('stakeholder.login.form') }}" class="font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                        {{ $isEn ? 'Sign in here' : 'Masuk di sini' }}
                    </a>
                </div>
            </div>

            {{-- Form Body --}}
            <form id="stakeholderRegisterForm" action="{{ route('stakeholder.register') }}" method="POST" class="p-6 sm:p-8 space-y-8">
                @csrf

                @if ($errors->any())
                    <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-900">
                        <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <div class="space-y-1">
                            <div class="font-semibold">{{ $isEn ? 'Please review the highlighted fields below:' : 'Mohon periksa kembali kolom berikut:' }}</div>
                            <ul class="list-disc pl-4 space-y-0.5 text-xs sm:text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- SECTION 01: ACCOUNT & SECURITY --}}
                <fieldset class="space-y-4">
                    <legend class="w-full flex items-center gap-3 pb-3 border-b border-slate-100">
                        <span class="w-7 h-7 rounded-lg bg-blue-600 text-white text-xs font-bold font-mono flex items-center justify-center shrink-0">01</span>
                        <div>
                            <div class="text-base font-bold text-slate-900">{{ $isEn ? 'Account & Security Details' : 'Informasi Akun & Keamanan' }}</div>
                            <div class="text-xs text-slate-500">{{ $isEn ? 'Used to sign in, resume paused interviews, and download your Participant Receipt.' : 'Digunakan untuk login, melanjutkan sesi terjeda, dan mengunduh bukti partisipasi.' }}</div>
                        </div>
                    </legend>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Full Name' : 'Nama Lengkap' }} <span class="text-rose-500">*</span>
                            </label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                                placeholder="{{ $isEn ? 'e.g. Siti Rahmawati' : 'Contoh: Siti Rahmawati' }}"
                                class="{{ $inputBase }} {{ $errors->has('name') ? $errorBorder : $normalBorder }}">
                            @error('name')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Email Address' : 'Alamat Email' }} <span class="text-rose-500">*</span>
                            </label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                placeholder="{{ $isEn ? 'name@institution.ac.id' : 'nama@instansi.ac.id' }}"
                                class="{{ $inputBase }} {{ $errors->has('email') ? $errorBorder : $normalBorder }}">
                            @error('email')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Password' : 'Kata Sandi' }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password"
                                    placeholder="{{ $isEn ? 'Minimum 8 characters' : 'Minimal 8 karakter' }}"
                                    class="{{ $inputBase }} pr-11 {{ $errors->has('password') ? $errorBorder : $normalBorder }}">
                                <button type="button" data-pw-toggle="password"
                                    aria-label="{{ $isEn ? 'Show or hide password' : 'Tampilkan atau sembunyikan kata sandi' }}"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800 cursor-pointer">
                                    <svg data-eye-open aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg data-eye-closed aria-hidden="true" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1">{{ $isEn ? 'Use at least 8 characters.' : 'Gunakan minimal 8 karakter.' }}</p>
                            @error('password')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Confirm Password' : 'Konfirmasi Kata Sandi' }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password"
                                    placeholder="{{ $isEn ? 'Re-enter your password' : 'Ulangi kata sandi' }}"
                                    class="{{ $inputBase }} pr-11 {{ $normalBorder }}">
                                <button type="button" data-pw-toggle="password_confirmation"
                                    aria-label="{{ $isEn ? 'Show or hide confirm password' : 'Tampilkan atau sembunyikan konfirmasi kata sandi' }}"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800 cursor-pointer">
                                    <svg data-eye-open aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <svg data-eye-closed aria-hidden="true" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </fieldset>

                {{-- SECTION 02: DEMOGRAPHIC PROFILE (INTERNAL LAYER) --}}
                <fieldset class="space-y-4">
                    <legend class="w-full flex items-center gap-3 pb-3 border-b border-slate-100">
                        <span class="w-7 h-7 rounded-lg bg-indigo-600 text-white text-xs font-bold font-mono flex items-center justify-center shrink-0">02</span>
                        <div>
                            <div class="text-base font-bold text-slate-900">{{ $isEn ? 'Demographic Profile (Internal Layer)' : 'Profil Demografi (Internal Layer)' }}</div>
                            <div class="text-xs text-slate-500">{{ $isEn ? 'Helps CORA adapt its tone and formality to your context. Kept confidential for research personalization only.' : 'Membantu CORA menyesuaikan gaya bahasa dan formalitas wawancara. Dijaga kerahasiaannya khusus untuk personalisasi riset.' }}</div>
                        </div>
                    </legend>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label for="institution" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Institution / Organization' : 'Institusi / Mitra' }}
                                <span class="text-xs font-normal text-slate-400">({{ $isEn ? 'Optional' : 'Opsional' }})</span>
                            </label>
                            <input id="institution" type="text" name="institution" value="{{ old('institution') }}"
                                placeholder="{{ $isEn ? 'e.g. Faculty of Engineering, Public Agency' : 'Contoh: Fakultas Teknik, Dinas Pertanian, Sekolah' }}"
                                class="{{ $inputBase }} {{ $errors->has('institution') ? $errorBorder : $normalBorder }}">
                            @error('institution')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="position" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Job Title / Role' : 'Pekerjaan / Jabatan' }} <span class="text-rose-500">*</span>
                            </label>
                            <input id="position" type="text" name="position" value="{{ old('position') }}" required
                                placeholder="{{ $isEn ? 'e.g. Academic Staff, Teacher, Student' : 'Contoh: Staf Administrasi, Guru, Mahasiswa' }}"
                                class="{{ $inputBase }} {{ $errors->has('position') ? $errorBorder : $normalBorder }}">
                            @error('position')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="date_of_birth" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Date of Birth' : 'Tanggal Lahir' }} <span class="text-rose-500">*</span>
                            </label>
                            <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required
                                class="{{ $inputBase }} {{ $errors->has('date_of_birth') ? $errorBorder : $normalBorder }}">
                            @error('date_of_birth')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="gender" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Gender' : 'Jenis Kelamin' }} <span class="text-rose-500">*</span>
                            </label>
                            <select id="gender" name="gender" required
                                class="{{ $inputBase }} {{ $errors->has('gender') ? $errorBorder : $normalBorder }}">
                                <option value="" disabled {{ old('gender') ? '' : 'selected' }}>{{ $isEn ? 'Select gender' : 'Pilih jenis kelamin' }}</option>
                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>{{ $isEn ? 'Male' : 'Laki-laki (Male)' }}</option>
                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>{{ $isEn ? 'Female' : 'Perempuan (Female)' }}</option>
                            </select>
                            @error('gender')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="education" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Latest Education' : 'Pendidikan Terakhir' }} <span class="text-rose-500">*</span>
                            </label>
                            <input id="education" type="text" name="education" value="{{ old('education') }}" required
                                placeholder="{{ $isEn ? 'e.g. Bachelor of Informatics, High School' : 'Contoh: S1 Teknik Informatika, SMA/SMK' }}"
                                class="{{ $inputBase }} {{ $errors->has('education') ? $errorBorder : $normalBorder }}">
                            @error('education')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="work_status" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Employment Status' : 'Status Pekerjaan' }} <span class="text-rose-500">*</span>
                            </label>
                            <select id="work_status" name="work_status" required
                                class="{{ $inputBase }} {{ $errors->has('work_status') ? $errorBorder : $normalBorder }}">
                                <option value="" disabled {{ old('work_status') ? '' : 'selected' }}>{{ $isEn ? 'Select employment status' : 'Pilih status pekerjaan' }}</option>
                                <option value="Full-time" {{ old('work_status') == 'Full-time' ? 'selected' : '' }}>{{ $isEn ? 'Full-time' : 'Penuh Waktu (Full-time)' }}</option>
                                <option value="Part-time" {{ old('work_status') == 'Part-time' ? 'selected' : '' }}>{{ $isEn ? 'Part-time' : 'Paruh Waktu (Part-time)' }}</option>
                                <option value="Freelance" {{ old('work_status') == 'Freelance' ? 'selected' : '' }}>{{ $isEn ? 'Freelance' : 'Pekerja Lepas (Freelance)' }}</option>
                                <option value="Student" {{ old('work_status') == 'Student' ? 'selected' : '' }}>{{ $isEn ? 'Student' : 'Mahasiswa / Pelajar (Student)' }}</option>
                                <option value="Unemployed" {{ old('work_status') == 'Unemployed' ? 'selected' : '' }}>{{ $isEn ? 'Unemployed' : 'Belum Bekerja (Unemployed)' }}</option>
                                <option value="Retired" {{ old('work_status') == 'Retired' ? 'selected' : '' }}>{{ $isEn ? 'Retired' : 'Pensiunan (Retired)' }}</option>
                                <option value="Other" {{ old('work_status') == 'Other' ? 'selected' : '' }}>{{ $isEn ? 'Other' : 'Lainnya (Other)' }}</option>
                            </select>
                            @error('work_status')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="geographic_location" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Geographic Location' : 'Lokasi Geografis' }} <span class="text-rose-500">*</span>
                            </label>
                            <select id="geographic_location" name="geographic_location" required
                                class="{{ $inputBase }} {{ $errors->has('geographic_location') ? $errorBorder : $normalBorder }}">
                                <option value="" disabled {{ old('geographic_location') ? '' : 'selected' }}>{{ $isEn ? 'Select location' : 'Pilih lokasi' }}</option>
                                <option value="Urban (Perkotaan)" {{ old('geographic_location') == 'Urban (Perkotaan)' ? 'selected' : '' }}>{{ $isEn ? 'Urban' : 'Urban (Perkotaan)' }}</option>
                                <option value="Suburban (Pinggiran Kota)" {{ old('geographic_location') == 'Suburban (Pinggiran Kota)' ? 'selected' : '' }}>{{ $isEn ? 'Suburban' : 'Suburban (Pinggiran Kota)' }}</option>
                                <option value="Rural (Pedesaan/Remote)" {{ old('geographic_location') == 'Rural (Pedesaan/Remote)' ? 'selected' : '' }}>{{ $isEn ? 'Rural / Remote' : 'Rural (Pedesaan/Remote)' }}</option>
                            </select>
                            @error('geographic_location')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="family_environment" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isEn ? 'Family Environment' : 'Lingkungan Keluarga' }} <span class="text-rose-500">*</span>
                            </label>
                            <select id="family_environment" name="family_environment" required
                                class="{{ $inputBase }} {{ $errors->has('family_environment') ? $errorBorder : $normalBorder }}">
                                <option value="" disabled {{ old('family_environment') ? '' : 'selected' }}>{{ $isEn ? 'Select family environment' : 'Pilih lingkungan keluarga' }}</option>
                                <option value="Single" {{ old('family_environment') == 'Single' ? 'selected' : '' }}>{{ $isEn ? 'Single' : 'Lajang (Single)' }}</option>
                                <option value="Married" {{ old('family_environment') == 'Married' ? 'selected' : '' }}>{{ $isEn ? 'Married' : 'Menikah (Married)' }}</option>
                                <option value="Married with children" {{ old('family_environment') == 'Married with children' ? 'selected' : '' }}>{{ $isEn ? 'Married with children' : 'Menikah dengan anak' }}</option>
                                <option value="Living with parents" {{ old('family_environment') == 'Living with parents' ? 'selected' : '' }}>{{ $isEn ? 'Living with parents' : 'Tinggal bersama orang tua' }}</option>
                                <option value="Other" {{ old('family_environment') == 'Other' ? 'selected' : '' }}>{{ $isEn ? 'Other' : 'Lainnya (Other)' }}</option>
                            </select>
                            @error('family_environment')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </fieldset>

                {{-- PRIVACY NOTE + SUBMIT --}}
                <div class="space-y-4 pt-2">
                    <div class="flex items-start gap-3 p-4 rounded-xl bg-blue-50/70 border border-blue-200/80 text-xs sm:text-sm text-blue-950 leading-relaxed">
                        <svg aria-hidden="true" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        <span>
                            <strong>{{ $isEn ? 'Privacy & Explicit Consent:' : 'Privasi & Persetujuan Eksplisit:' }}</strong>
                            {{ $isEn
                                ? 'Registering creates your account only. Before any interview begins, CORA will show a full AI-Consent Gateway where you may freely agree, ask questions, or decline.'
                                : 'Pendaftaran ini hanya membuat akun Anda. Sebelum wawancara dimulai, CORA akan menampilkan layar AI-Consent lengkap di mana Anda bebas menyetujui, bertanya, atau menolak.' }}
                        </span>
                    </div>

                    <button id="stakeholderRegisterSubmit" type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 min-h-[48px] rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm hover:shadow transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-70">
                        <span>{{ $isEn ? 'Create Stakeholder Account' : 'Daftar Akun Stakeholder' }}</span>
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </button>

                    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center gap-1.5 font-medium text-slate-500 hover:text-slate-800 transition-colors">
                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                            </svg>
                            <span>{{ $isEn ? 'Back to Homepage' : 'Kembali ke Beranda' }}</span>
                        </a>
                        <div class="flex items-center gap-4">
                            <a href="{{ route('guide.stakeholder') }}" class="font-medium text-slate-600 hover:text-blue-700 transition-colors">
                                {{ $isEn ? 'Stakeholder Guide' : 'Panduan Stakeholder' }}
                            </a>
                            <a href="{{ route('stakeholder.login.form') }}" class="font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                                {{ $isEn ? 'Already have an account? Sign in' : 'Sudah punya akun? Masuk' }}
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-pw-toggle]').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.pwToggle);
                if (!input) return;
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', String(show));
                btn.querySelector('[data-eye-open]')?.classList.toggle('hidden', show);
                btn.querySelector('[data-eye-closed]')?.classList.toggle('hidden', !show);
            });
        });

        const form = document.getElementById('stakeholderRegisterForm');
        const submitBtn = document.getElementById('stakeholderRegisterSubmit');
        if (form && submitBtn) {
            form.addEventListener('submit', () => {
                submitBtn.disabled = true;
            });
        }
    });
</script>
@endsection
