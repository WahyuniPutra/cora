@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-slate-50 via-blue-50/25 to-slate-50 py-8 px-4 sm:px-6">
        <div class="site-container max-w-4xl mx-auto space-y-6">

            {{-- Top bar --}}
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl flex items-center justify-center bg-blue-600 text-white shadow-sm shrink-0">
                        <svg aria-hidden="true" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ __('Pengaturan Sistem') }}</h1>
                        <p class="text-sm text-slate-600">{{ __('Kelola modul aktif wawancara, audit RMAR, dan tautan publik CORA.') }}</p>
                    </div>
                </div>

                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-4 h-10 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-xs font-semibold text-slate-700 transition-colors">
                    <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>{{ __('Kembali ke Dashboard') }}</span>
                </a>
            </div>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-900">
                    <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-900">
                    <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <div class="space-y-1">
                        <div class="font-bold">{{ __('Terjadi kesalahan validasi:') }}</div>
                        <ul class="list-disc list-inside text-xs sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                @csrf

                {{-- Card 1: Modul Audit RMAR (Show / Hide Toggle) --}}
                <section class="bg-white rounded-2xl border {{ $rmarAuditEnabled ? 'border-emerald-200' : 'border-slate-200' }} shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl {{ $rmarAuditEnabled ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }} border flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-slate-900">{{ __('Form Audit RMAR (16 Checkpoint)') }}</h2>
                                <p class="text-xs text-slate-500">{{ __('Atur apakah form Audit RMAR dimunculkan & difungsikan untuk wawancara, atau disembunyikan.') }}</p>
                            </div>
                        </div>

                        <span id="rmarStatusBadge"
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border whitespace-nowrap self-start sm:self-center {{ $rmarAuditEnabled ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $rmarAuditEnabled ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                            <span id="rmarStatusText">{{ $rmarAuditEnabled ? __('Aktif — Ditampilkan') : __('Disembunyikan — Nonaktif') }}</span>
                        </span>
                    </div>

                    <div class="p-6 space-y-4">
                        <label for="rmar_audit_enabled" class="flex items-start justify-between gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-slate-100/60 transition-colors">
                            <div class="space-y-1">
                                <div class="text-sm font-bold text-slate-900">
                                    {{ __('Munculkan & Fungsikan Form Audit RMAR') }}
                                </div>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    {{ __('Aktifkan untuk menampilkan tombol & form Audit RMAR pada detail proyek sekaligus memfungsikannya sebagai gatekeeper pembuatan tiket wawancara. Nonaktifkan (hide) jika ingin menyembunyikan form Audit RMAR sehingga pembuatan tiket hanya memerlukan persetujuan AI-Consent.') }}
                                </p>
                            </div>
                            <input type="hidden" name="rmar_audit_enabled" value="0">
                            <input id="rmar_audit_enabled" name="rmar_audit_enabled" type="checkbox" value="1"
                                class="toggle toggle-primary shrink-0 mt-0.5"
                                {{ old('rmar_audit_enabled', $rmarAuditEnabled ? '1' : '0') == '1' ? 'checked' : '' }}>
                        </label>

                        <div class="grid sm:grid-cols-2 gap-3 text-xs">
                            <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-200/80 text-emerald-950 leading-relaxed">
                                <strong class="block mb-0.5">{{ __('Saat Dimunculkan (Aktif):') }}</strong>
                                {{ __('Tombol Audit RMAR tampil di detail proyek, form 16 checkpoint dapat diisi, dan checkpoint bernilai 0/1 otomatis menahan pembuatan tiket wawancara.') }}
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed">
                                <strong class="block mb-0.5 text-slate-900">{{ __('Saat Disembunyikan (Hide):') }}</strong>
                                {{ __('Form & tombol Audit RMAR disembunyikan, tidak memblokir pembuatan tiket wawancara, dan riwayat evaluasi lama tetap aman tersimpan di database bila nanti diaktifkan lagi.') }}
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Card 2: Manual Book CORA --}}
                <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 border border-blue-200 flex items-center justify-center shrink-0">
                                <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-base sm:text-lg font-bold text-slate-900">{{ __('Buku Panduan (Manual Book CORA)') }}</h2>
                                <p class="text-xs text-slate-500">{{ __('Tautan publik dokumen buku panduan pengguna CORA di Google Drive.') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        <div>
                            <label for="manual_book_url" class="block text-sm font-semibold text-slate-800 mb-1.5">
                                {{ __('Link Google Drive (URL)') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span aria-hidden="true" class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                    </svg>
                                </span>
                                <input type="url" id="manual_book_url" name="manual_book_url"
                                    value="{{ old('manual_book_url', $manualBookSetting->value ?? '') }}"
                                    placeholder="https://drive.google.com/file/d/.../view"
                                    class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl bg-slate-50 border {{ $errors->has('manual_book_url') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-300 focus:border-blue-600 focus:ring-blue-100' }} text-slate-900 focus:bg-white focus:ring-2 focus:outline-none transition-colors"
                                    required />
                            </div>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                                {{ __('Pastikan hak akses Google Drive diatur menjadi "Siapa saja yang memiliki link dapat melihat" (Anyone with the link can view).') }}
                            </p>
                        </div>

                        @if (!empty($manualBookSetting->value) && $manualBookSetting->value !== '#')
                            <div class="flex flex-wrap items-center justify-between gap-2 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                                <div class="text-slate-600 min-w-0">
                                    <span class="font-semibold text-slate-800">{{ __('Link saat ini:') }}</span>
                                    <span class="truncate max-w-xs md:max-w-md inline-block align-bottom font-mono text-blue-600">{{ $manualBookSetting->value }}</span>
                                </div>
                                <a href="{{ $manualBookSetting->value }}" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1 font-semibold text-blue-600 hover:text-blue-800 hover:underline shrink-0">
                                    <span>{{ __('Uji Coba Link') }}</span>
                                    <svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                    </svg>
                                </a>
                            </div>
                        @endif
                    </div>
                </section>

                {{-- Save Button --}}
                <div class="flex items-center justify-end">
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 min-h-[46px] rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold shadow-sm hover:shadow transition-all cursor-pointer">
                        <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>{{ __('Simpan Pengaturan') }}</span>
                    </button>
                </div>
            </form>

        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('rmar_audit_enabled');
            const badge = document.getElementById('rmarStatusBadge');
            const label = document.getElementById('rmarStatusText');
            if (!toggle || !badge || !label) return;

            toggle.addEventListener('change', () => {
                const on = toggle.checked;
                badge.classList.toggle('bg-emerald-50', on);
                badge.classList.toggle('text-emerald-700', on);
                badge.classList.toggle('border-emerald-200', on);
                badge.classList.toggle('bg-slate-100', !on);
                badge.classList.toggle('text-slate-600', !on);
                badge.classList.toggle('border-slate-200', !on);
                const dot = badge.querySelector('span:first-child');
                if (dot) {
                    dot.classList.toggle('bg-emerald-500', on);
                    dot.classList.toggle('bg-slate-400', !on);
                }
                label.textContent = on
                    ? @json(__('Aktif — Ditampilkan'))
                    : @json(__('Disembunyikan — Nonaktif'));
            });
        });
    </script>
@endsection
