@extends('layouts.public')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-white via-blue-100 to-white py-10">
    <div class="max-w-5xl mx-auto px-4">
        <!-- Header -->
        <div class="mb-8 md:mb-10 text-center space-y-3">
            <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-4 py-1 text-xs font-medium uppercase tracking-[0.18em] text-blue-700 shadow-sm">
                <!-- Heroicon: Ticket -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-6 4h6m-6-8h6m-6 4h6" />
                </svg>
                {{ __('Tiket Wawancara Stakeholder') }}
            </span>
            <h1 class="font-bold text-2xl md:text-3xl lg:text-4xl text-black leading-tight tracking-tight">
                {{ __('Masuk dengan Tiket & Lihat Riwayat Wawancara') }}
            </h1>
            <p class="text-sm text-blue-700 max-w-2xl mx-auto">
                {{ __('Mulai sesi wawancara baru menggunakan kode tiket, atau lanjutkan dari sesi yang sudah pernah Anda ikuti.') }}
            </p>
        </div>
        <!-- Dua card berdampingan -->
        <div class="grid gap-6 md:grid-cols-2 items-stretch">
            <!-- Card Form Tiket -->
            <div class="h-full">
                <div class="card bg-white border border-blue-200 shadow-md rounded-3xl h-full">
                    <div class="card-body p-6 flex flex-col">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div>
                                <h2 class="card-title text-base font-semibold text-black mb-1">
                                    {{ __('Masukkan Tiket Wawancara') }}
                                </h2>
                                <p class="text-xs text-blue-500">
                                    {{ __('Mohon lengkapi 5 poin di bawah ini agar kami dapat memahami konteks Anda.') }}
                                </p>
                            </div>
                            <span class="badge badge-sm px-2 badge-primary badge-outline text-xs">
                                {{ __('Tiket Baru') }}
                            </span>
                        </div>
                        @if(session('success'))
                            <div class="alert alert-success text-sm mb-3">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if(session('info'))
                            <div class="alert alert-info text-sm mb-3">
                                {{ session('info') }}
                            </div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-error text-xs mb-3">
                                <ul class="list-disc list-inside">
                                    @foreach($errors->all() as $e)
                                        <li>{{ $e }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('ticket.handle') }}" class="space-y-4 flex-1 flex flex-col">
                            @csrf
                            <div class="space-y-1.5">
                                <label class="label py-0">
                                    <span class="label-text text-black text-sm">{{ __('Kode Tiket') }}</span>
                                </label>
                                <input type="text" name="code" class="input input-bordered w-full text-sm border-blue-200 bg-blue-50 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" value="{{ old('code') }}" required placeholder="{{ __('Contoh:  M6QMYASXKZ') }}">
                                @error('code')
                                    <div class="text-xs text-red-500 mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="space-y-4">
                                <!-- 1. Peran, Rutinitas, & Cerita Konteks -->
                                <div class="space-y-1.5">
                                    <label class="label py-0">
                                        <span class="label-text text-black text-sm font-semibold">{{ __('1. Peran & Rutinitas Harian + Cerita Konteks') }} <span class="text-red-500">*</span></span>
                                    </label>
                                    <textarea name="bg_role" rows="3" class="textarea textarea-bordered w-full text-sm border-blue-200 bg-blue-50 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" required placeholder="{{ __('Contoh: Saya guru SD. Setiap hari mengajar 3 kelas dan merekap nilai siswa. Saya sering membawa buku nilai ke rumah karena harus menyelesaikan rekap setelah jam sekolah.') }}">{{ old('bg_role') }}</textarea>
                                    @error('bg_role')
                                        <div class="text-xs text-red-500 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- 2. Masalah / Pain Points -->
                                <div class="space-y-1.5">
                                    <label class="label py-0">
                                        <span class="label-text text-black text-sm font-semibold">{{ __('2. Kendala / Masalah Saat Ini') }} <span class="text-red-500">*</span></span>
                                    </label>
                                    <textarea name="bg_pain" rows="2" class="textarea textarea-bordered w-full text-sm border-blue-200 bg-blue-50 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" required placeholder="{{ __('Contoh: Sering salah hitung rata-rata nilai, buku nilai sering tertinggal, dan rekap nilai akhir semester butuh waktu 3 hari lembur.') }}">{{ old('bg_pain') }}</textarea>
                                    @error('bg_pain')
                                        <div class="text-xs text-red-500 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- 3. Harapan / Goals -->
                                <div class="space-y-1.5">
                                    <label class="label py-0">
                                        <span class="label-text text-black text-sm font-semibold">{{ __('3. Harapan untuk Sistem Baru') }} <span class="text-red-500">*</span></span>
                                    </label>
                                    <textarea name="bg_goal" rows="2" class="textarea textarea-bordered w-full text-sm border-blue-200 bg-blue-50 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" required placeholder="{{ __('Contoh: Ingin sistem yang bisa otomatis menghitung rata-rata, bisa diakses dari HP, dan mencetak rapor otomatis.') }}">{{ old('bg_goal') }}</textarea>
                                    @error('bg_goal')
                                        <div class="text-xs text-red-500 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- 4. Tech Literacy (Cognitive Empathy) -->
                                <div class="space-y-1.5">
                                    <label class="label py-0">
                                        <span class="label-text text-black text-sm font-semibold">{{ __('4. Penguasaan Teknologi (Cognitive Empathy)') }} <span class="text-red-500">*</span></span>
                                    </label>
                                    <select name="bg_tech" class="select select-bordered w-full text-sm border-blue-200 bg-blue-50 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" required>
                                        <option value="" disabled selected>{{ __('Pilih tingkat penguasaan teknologi Anda...') }}</option>
                                        <option value="Low (Pemula/Gaptek) - Butuh bimbingan intensif, takut salah pencet" {{ old('bg_tech') == 'Low (Pemula/Gaptek) - Butuh bimbingan intensif, takut salah pencet' ? 'selected' : '' }}>{{ __('Low (Pemula/Gaptek) - Butuh bimbingan intensif, takut salah pencet') }}</option>
                                        <option value="Moderate (Menengah) - Bisa Office/WA, bingung jika ada error" {{ old('bg_tech') == 'Moderate (Menengah) - Bisa Office/WA, bingung jika ada error' ? 'selected' : '' }}>{{ __('Moderate (Menengah) - Bisa Office/WA, bingung jika ada error') }}</option>
                                        <option value="High (Mahir) - Terbiasa dengan sistem digital/aplikasi baru" {{ old('bg_tech') == 'High (Mahir) - Terbiasa dengan sistem digital/aplikasi baru' ? 'selected' : '' }}>{{ __('High (Mahir) - Terbiasa dengan sistem digital/aplikasi baru') }}</option>
                                    </select>
                                    @error('bg_tech')
                                        <div class="text-xs text-red-500 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- 5. Motivation -->
                                <div class="space-y-1.5">
                                    <label class="label py-0">
                                        <span class="label-text text-black text-sm font-semibold">{{ __('5. Motivasi Utama') }} <span class="text-red-500">*</span></span>
                                    </label>
                                    <textarea name="bg_motivation" rows="2" class="textarea textarea-bordered w-full text-sm border-blue-200 bg-blue-50 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200" required placeholder="{{ __('Apa yang memotivasi Anda untuk menginginkan sistem baru ini?') }}">{{ old('bg_motivation') }}</textarea>
                                    @error('bg_motivation')
                                        <div class="text-xs text-red-500 mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-primary w-full gap-2 rounded-2xl normal-case text-sm font-semibold">
                                    <span>{{ __('Mulai Wawancara') }}</span>
                                    <!-- Heroicon: RocketLaunch -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 0a9 9 0 019 9v1a9 9 0 01-9 9v-1m0 0a9 9 0 01-9-9v-1a9 9 0 019-9z" />
                                    </svg>
                                </button>
                            </div>
                            <p class="text-xs text-blue-500 leading-relaxed mt-1">
                                {{ __('Informasi latar belakang digunakan untuk menyesuaikan pertanyaan agen wawancara agar lebih relevan.') }}
                            </p>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Card Riwayat Wawancara -->
            <div class="h-full">
                <div class="card bg-white border border-blue-200 shadow-md rounded-3xl h-full flex flex-col">
                    <div class="card-body p-6 flex flex-col h-full">
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div>
                                <h2 class="card-title text-base font-semibold text-black mb-1">
                                    {{ __('Riwayat Wawancara Anda') }}
                                </h2>
                                <p class="text-xs text-blue-500">{{ __('Sesi terbaru ditampilkan di urutan paling atas.') }}</p>
                            </div>
                            <span class="badge badge-sm badge-info badge-outline text-xs">{{ __('Riwayat') }}</span>
                        </div>
                        <div class="flex-1 overflow-y-auto max-h-[400px]">
                            @if(isset($sessions) && $sessions->count())
                                <div class="space-y-2.5 mt-2">
                                    @foreach($sessions as $s)
                                        <a href="{{ route('interview.show', $s->id) }}" class="block rounded-2xl border border-blue-100 bg-blue-50 px-4 py-3 hover:bg-blue-100 hover:border-blue-200 transition-colors duration-200">
                                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2.5">
                                                <div class="space-y-1">
                                                    <span class="block text-sm font-semibold text-black">
                                                        {{ $s->project->name ?? 'Tanpa Project' }}
                                                    </span>
                                                    <div class="text-xs text-blue-700 space-y-1 sm:space-y-0">
                                                        <div class="flex flex-wrap items-center gap-1.5">
                                                            <span class="text-xs">{{ __('Status:') }}</span>
                                                            @if($s->status === 'completed')
                                                                <span class="badge badge-ghost badge-success badge-sm border-0 text-xs">{{ __('Selesai') }}</span>
                                                            @else
                                                                <span class="badge badge-ghost badge-info badge-sm border-0 text-xs">{{ __('Berjalan') }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="flex flex-wrap items-center gap-1.5">
                                                            <span class="text-xs">{{ __('Mulai:') }}</span>
                                                            <span class="text-black text-xs">
                                                                {{ $s->started_at?->format('d M Y H:i') ?? '-' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="text-xs text-blue-500 sm:text-right">
                                                    {{ $s->created_at->format('d M Y H:i') }}
                                                </div>
                                            </div>
                                            @php
                                                $summary = $s->stakeholder->summary->summary ?? null;
                                            @endphp
                                            @if($summary)
                                                <div class="mt-2 rounded-xl bg-blue-50 px-3 py-2 border border-blue-100">
                                                    <span class="block text-xs font-semibold text-black mb-1">{{ __('Ringkasan singkat:') }}</span>
                                                    <p class="text-xs text-blue-700 leading-relaxed mb-0">{{ \Illuminate\Support\Str::limit($summary, 300) }}</p>
                                                </div>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-blue-500 mt-2">
                                    {{ __('Belum ada riwayat wawancara.') }}
                                    <span class="text-black">{{ __('Mulailah dengan memasukkan tiket di sisi kiri untuk membuat sesi pertama Anda.') }}</span>
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
