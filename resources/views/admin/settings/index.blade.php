@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-4xl mx-auto">

            {{-- Top bar --}}
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-blue-600 text-white font-semibold shadow">
                        <!-- Heroicon: Cog6Tooth -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900">Pengaturan Sistem</h3>
                        <p class="text-sm text-slate-500">Kelola konfigurasi sistem dan tautan publik CORA</p>
                    </div>
                </div>

                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="alert alert-success shadow-lg mb-6">
                    <div class="flex items-start gap-3">
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m1 8a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="font-medium">{{ session('success') }}</div>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error shadow-lg mb-6">
                    <div class="flex flex-col gap-1">
                        <div class="font-bold">Terjadi kesalahan validasi:</div>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Settings Card --}}
            <div class="bg-white rounded-2xl border border-blue-100 shadow-sm overflow-hidden mb-8">
                <div class="p-6 border-b border-slate-100 bg-gradient-to-r from-blue-50/70 to-white">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center">
                            <!-- Heroicon: BookOpen -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-slate-800">Buku Panduan (Manual Book CORA)</h4>
                            <p class="text-xs text-slate-500">Tautan ini akan langsung dibuka ketika pengguna mengklik tombol "Manual Book CORA" pada header website.</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.settings.update') }}" class="p-6 space-y-6">
                    @csrf

                    <div>
                        <label for="manual_book_url" class="block text-sm font-semibold text-slate-700 mb-2">
                            Link Google Drive (URL) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <!-- Link Icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                            </div>
                            <input 
                                type="url" 
                                id="manual_book_url" 
                                name="manual_book_url" 
                                value="{{ old('manual_book_url', $manualBookSetting->value ?? '') }}"
                                placeholder="https://drive.google.com/file/d/.../view"
                                class="input input-bordered w-full pl-10 border-blue-200 focus:border-blue-500 bg-blue-50/30 text-slate-800 @error('manual_book_url') border-red-500 @enderror"
                                required
                            />
                        </div>
                        <p class="text-xs text-slate-500 mt-2">
                            💡 Pastikan link Google Drive sudah diatur hak aksesnya menjadi <strong>"Siapa saja yang memiliki link dapat melihat" (Anyone with the link can view)</strong> agar dapat diakses oleh semua pengguna.
                        </p>
                    </div>

                    {{-- Quick Action / Test Preview --}}
                    @if (!empty($manualBookSetting->value) && $manualBookSetting->value !== '#')
                        <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                            <div class="text-xs text-slate-600">
                                <span class="font-semibold text-slate-700">Link saat ini:</span>
                                <span class="truncate max-w-xs md:max-w-md inline-block align-bottom font-mono text-blue-600">{{ $manualBookSetting->value }}</span>
                            </div>
                            <a href="{{ $manualBookSetting->value }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-xs text-blue-600 hover:text-blue-800 gap-1">
                                <span>Uji Coba Link</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>
                    @endif

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="submit" class="btn btn-primary px-6 font-semibold gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>
@endsection
