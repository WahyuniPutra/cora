@extends('layouts.public')

@section('content')
    <main class="min-h-screen flex items-center justify-center bg-gradient-to-b from-white via-blue-50 to-white py-12">
        <div class="w-full max-w-3xl px-4">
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
                        <span>{{ __('Registrasi Stakeholder') }}</span>
                    </h2>
                </div>

                <div class="card-body p-6">
                    <form action="{{ route('stakeholder.register') }}" method="POST" novalidate>
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Nama') }}</span>
                                </label>
                                <div class="input-group">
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
                                        aria-label="{{ __('Nama') }}" placeholder="{{ __('Nama lengkap') }}" />
                                </div>
                                @error('name')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Email') }}</span>
                                </label>
                                <div class="input-group">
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
                                        aria-label="{{ __('Email') }}" placeholder="{{ __('email@domain.com') }}" />
                                </div>
                                @error('email')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Mitra') }}</span>
                                </label>
                                <div class="input-group">
                                    <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                        <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 7l9-4 9 4-9 4-9-4zM3 13l9 4 9-4" />
                                        </svg>
                                    </span>
                                    <input type="text" name="institution" value="{{ old('institution') }}"
                                        class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                        aria-label="{{ __('Mitra') }}" placeholder="{{ __('Contoh: Dinas Pertanian, Kelompok Tani, atau Masyarakat Umum') }}" />
                                </div>
                                @error('institution')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Pekerjaan') }}</span>
                                </label>
                                <div class="input-group">
                                    <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                        <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m-6-8h6" />
                                        </svg>
                                    </span>
                                    <input type="text" name="position" value="{{ old('position') }}" required
                                        class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                        aria-label="{{ __('Pekerjaan') }}" placeholder="{{ __('Contoh: Kepala Dinas, Petani, Warga, atau Staff Admin') }}" />
                                </div>
                                @error('position')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Tanggal Lahir') }}</span>
                                </label>
                                <div class="input-group">
                                    <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                        <!-- Heroicon: Calendar -->
                                        <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 19h14a2 2 0 002-2V9H3v8a2 2 0 002 2z"/>
                                        </svg>
                                    </span>
                                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required
                                        class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                        aria-label="{{ __('Tanggal Lahir') }}" placeholder="{{ __('YYYY-MM-DD') }}" />
                                </div>
                                @error('date_of_birth')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Jenis Kelamin') }}</span>
                                </label>
                                <div class="input-group">
                                    <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                        <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c2.21 0 4-1.79 4-4S14.21 3 12 3 8 4.79 8 7s1.79 4 4 4zm6 10v-1a4 4 0 00-4-4H10a4 4 0 00-4 4v1" />
                                        </svg>
                                    </span>
                                    <select name="gender" required
                                        class="select select-bordered select-primary w-full focus:ring-2 focus:ring-blue-300"
                                        aria-label="{{ __('Jenis Kelamin') }}">
                                        <option value="" disabled {{ old('gender') ? '' : 'selected' }}>{{ __('Pilih jenis kelamin') }}</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>{{ __('Male') }}</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>{{ __('Female') }}</option>
                                    </select>
                                </div>
                                @error('gender')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Pendidikan Terakhir') }}</span>
                                </label>
                                <div class="input-group">
                                    <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                        <!-- Heroicon: AcademicCap -->
                                        <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6"/>
                                        </svg>
                                    </span>
                                    <input type="text" name="education" value="{{ old('education') }}" required
                                        class="input input-bordered input-primary w-full focus:ring-2 focus:ring-blue-300"
                                        aria-label="{{ __('Pendidikan') }}" placeholder="{{ __('Contoh: S1 Administrasi Negara') }}" />
                                </div>
                                @error('education')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Status Pekerjaan') }}</span>
                                </label>
                                <div class="input-group">
                                    <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                        <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2m-8 0h8m-9 4h10l-1 10H6L5 10z" />
                                        </svg>
                                    </span>
                                    <select name="work_status" required
                                        class="select select-bordered select-primary w-full focus:ring-2 focus:ring-blue-300"
                                        aria-label="{{ __('Status Pekerjaan') }}">
                                        <option value="" disabled {{ old('work_status') ? '' : 'selected' }}>{{ __('Pilih status pekerjaan') }}</option>
                                        <option value="Full-time" {{ old('work_status') == 'Full-time' ? 'selected' : '' }}>{{ __('Full-time') }}</option>
                                        <option value="Part-time" {{ old('work_status') == 'Part-time' ? 'selected' : '' }}>{{ __('Part-time') }}</option>
                                        <option value="Freelance" {{ old('work_status') == 'Freelance' ? 'selected' : '' }}>{{ __('Freelance') }}</option>
                                        <option value="Unemployed" {{ old('work_status') == 'Unemployed' ? 'selected' : '' }}>{{ __('Unemployed') }}</option>
                                        <option value="Student" {{ old('work_status') == 'Student' ? 'selected' : '' }}>{{ __('Student') }}</option>
                                        <option value="Retired" {{ old('work_status') == 'Retired' ? 'selected' : '' }}>{{ __('Retired') }}</option>
                                        <option value="Other" {{ old('work_status') == 'Other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                                    </select>
                                </div>
                                @error('work_status')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Lokasi Geografis') }}</span>
                                </label>
                                <div class="input-group">
                                    <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                        <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s7-4.35 7-10a7 7 0 10-14 0c0 5.65 7 10 7 10z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11a2 2 0 100-4 2 2 0 000 4z" />
                                        </svg>
                                    </span>
                                    <select name="geographic_location" required
                                        class="select select-bordered select-primary w-full focus:ring-2 focus:ring-blue-300"
                                        aria-label="{{ __('Lokasi Geografis') }}">
                                        <option value="" disabled {{ old('geographic_location') ? '' : 'selected' }}>{{ __('Pilih lokasi') }}</option>
                                        <option value="Urban (Perkotaan)" {{ old('geographic_location') == 'Urban (Perkotaan)' ? 'selected' : '' }}>Urban (Perkotaan)</option>
                                        <option value="Suburban (Pinggiran Kota)" {{ old('geographic_location') == 'Suburban (Pinggiran Kota)' ? 'selected' : '' }}>Suburban (Pinggiran Kota)</option>
                                        <option value="Rural (Pedesaan/Remote)" {{ old('geographic_location') == 'Rural (Pedesaan/Remote)' ? 'selected' : '' }}>Rural (Pedesaan/Remote)</option>
                                    </select>
                                </div>
                                @error('geographic_location')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Lingkungan Keluarga') }}</span>
                                </label>
                                <div class="input-group">
                                    <span class="bg-blue-50 border border-r-0 border-blue-100 px-3 flex items-center">
                                        <svg aria-hidden="true" class="w-5 h-5 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 20v-7l9-7 9 7v7H3z" />
                                        </svg>
                                    </span>
                                    <select name="family_environment" required
                                        class="select select-bordered select-primary w-full focus:ring-2 focus:ring-blue-300"
                                        aria-label="{{ __('Lingkungan Keluarga') }}">
                                        <option value="" disabled {{ old('family_environment') ? '' : 'selected' }}>{{ __('Pilih lingkungan keluarga') }}</option>
                                        <option value="Single" {{ old('family_environment') == 'Single' ? 'selected' : '' }}>{{ __('Single') }}</option>
                                        <option value="Married" {{ old('family_environment') == 'Married' ? 'selected' : '' }}>{{ __('Married') }}</option>
                                        <option value="Married with children" {{ old('family_environment') == 'Married with children' ? 'selected' : '' }}>{{ __('Married with children') }}</option>
                                        <option value="Living with parents" {{ old('family_environment') == 'Living with parents' ? 'selected' : '' }}>{{ __('Living with parents') }}</option>
                                        <option value="Other" {{ old('family_environment') == 'Other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                                    </select>
                                </div>
                                @error('family_environment')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Password') }}</span>
                                </label>
                                <div class="input-group">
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
                                        aria-label="{{ __('Password') }}" placeholder="{{ __('Minimal 8 karakter') }}" />
                                </div>
                                @error('password')
                                    <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">{{ __('Konfirmasi Password') }}</span>
                                </label>
                                <div class="input-group">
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
                                        aria-label="{{ __('Konfirmasi Password') }}" placeholder="{{ __('Konfirmasi password') }}" />
                                </div>
                            </div>

                            <div class="md:col-span-2 mt-2">
                                <button type="submit"
                                    class="btn btn-primary w-full py-2.5 rounded-lg text-white font-semibold focus:outline-none focus:ring-4 focus:ring-blue-200">
                                    {{ __('Daftar') }}
                                </button>

                                <div class="text-center mt-4 text-sm text-slate-600">
                                    {{ __('Sudah punya akun?') }}
                                    <a href="{{ route('stakeholder.login.form') }}"
                                        class="text-blue-600 font-medium hover:underline">{{ __('Masuk di sini') }}</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
@endsection
