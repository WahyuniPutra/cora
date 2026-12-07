@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-7xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- Page Header --}}
            <header class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center shadow-sm shrink-0">
                        <svg aria-hidden="true" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Tata Kelola Data &amp; Hak Peserta</p>
                        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Penarikan &amp; Penghapusan Data</h1>
                        <p class="text-sm text-slate-600 mt-1 max-w-3xl leading-relaxed">
                            Kelola permohonan penarikan data dari 3 kanal (Form Web, Email, Telepon), blokir riset seketika, dan eksekusi penghapusan multi-lokasi dengan jejak audit minimum.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 self-start lg:self-center shrink-0">
                    <a href="{{ route('admin.monitoring.index') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition-colors">
                        <svg aria-hidden="true" class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                        <span>Monitoring Wawancara</span>
                    </a>
                    <a href="{{ route('admin.projects.index') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-200/60 transition-colors">
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                        <span>Daftar Proyek</span>
                    </a>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="leading-relaxed">{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="flex items-start gap-3 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    <span class="leading-relaxed">{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- KPI Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Permohonan</div>
                        <div class="text-3xl font-bold text-slate-900 mt-1 tabular-nums">{{ $stats['total'] }}</div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                        <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </span>
                </div>

                <div class="bg-white rounded-2xl border border-amber-200/90 p-5 shadow-xs flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-amber-700">Menunggu Verifikasi / Eksekusi</div>
                        <div class="text-3xl font-bold text-amber-700 mt-1 tabular-nums">{{ $stats['pending_action'] }}</div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>

                <div class="bg-white rounded-2xl border border-emerald-200/90 p-5 shadow-xs flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Penghapusan Selesai</div>
                        <div class="text-3xl font-bold text-emerald-700 mt-1 tabular-nums">{{ $stats['completed'] }}</div>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
            </div>

            {{-- Form Catat Permohonan Penarikan (3 Kanal: Web Form, Email, Telepon) --}}
            <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50/70 to-white border-b border-slate-100 flex items-start gap-3">
                    <span class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center shrink-0 mt-0.5">
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Catat Permohonan Penarikan Data Baru</h2>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                            Verifikasi proporsional cukup menggunakan Kode Sesi unik (mis. <code class="px-1 py-0.5 rounded bg-slate-100 text-slate-800 font-mono">CORA-XXXXXXXX</code>) tanpa meminta data identitas berlebihan. Bila cocok, status sesi otomatis diblokir (<em>withdrawn</em>) seketika.
                        </p>
                    </div>
                </div>
                <form action="{{ route('admin.withdrawals.store') }}" method="POST" class="p-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    @csrf
                    <div class="md:col-span-3">
                        <label for="session_code" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Kode Sesi Unik <span class="text-rose-500">*</span>
                        </label>
                        <input id="session_code" type="text" name="session_code" value="{{ old('session_code') }}"
                            placeholder="CORA-XXXXXXXX"
                            class="input input-bordered w-full h-11 text-sm font-mono uppercase border-slate-200 focus:border-blue-500" required>
                    </div>
                    <div class="md:col-span-3">
                        <label for="channel" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Kanal Penerimaan <span class="text-rose-500">*</span>
                        </label>
                        <select id="channel" name="channel"
                            class="select select-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500 bg-white" required>
                            @foreach ($channels as $key => $label)
                                <option value="{{ $key }}" {{ old('channel') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-4">
                        <label for="requester_note" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                            Catatan Singkat (Tanpa Data Pribadi Berlebih)
                        </label>
                        <input id="requester_note" type="text" name="requester_note" value="{{ old('requester_note') }}"
                            placeholder="Contoh: Diterima via email resmi peneliti pada..."
                            class="input input-bordered w-full h-11 text-sm border-slate-200 focus:border-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit" class="btn btn-primary w-full h-11 min-h-[44px] gap-1.5 text-sm font-semibold normal-case">
                            <svg aria-hidden="true" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                            </svg>
                            <span>Catat &amp; Blokir</span>
                        </button>
                    </div>
                </form>
            </section>

            {{-- Filter & Daftar Permohonan --}}
            <section class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Permohonan &amp; Jejak Audit Minimum</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Menampilkan status pemblokiran dan riwayat eksekusi penghapusan tanpa menyimpan ulang teks percakapan.</p>
                    </div>
                    <form method="GET" class="flex flex-wrap items-center gap-2">
                        <select name="channel" aria-label="Filter Kanal" class="select select-bordered select-sm h-9 text-xs bg-white border-slate-200">
                            <option value="">Semua Kanal</option>
                            @foreach ($channels as $key => $label)
                                <option value="{{ $key }}" {{ $channelFilter === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <select name="status" aria-label="Filter Status" class="select select-bordered select-sm h-9 text-xs bg-white border-slate-200">
                            <option value="">Semua Status</option>
                            <option value="received" {{ $statusFilter === 'received' ? 'selected' : '' }}>Diterima</option>
                            <option value="blocked" {{ $statusFilter === 'blocked' ? 'selected' : '' }}>Diblokir (Withdrawn)</option>
                            <option value="completed" {{ $statusFilter === 'completed' ? 'selected' : '' }}>Terhapus (Selesai)</option>
                            <option value="rejected" {{ $statusFilter === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                        <button type="submit" class="btn btn-sm h-9 min-h-0 px-3.5 btn-outline border-slate-300 text-slate-700 hover:bg-slate-100 gap-1.5 normal-case">
                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                            </svg>
                            <span>Filter</span>
                        </button>
                        @if ($channelFilter || $statusFilter)
                            <a href="{{ route('admin.withdrawals.index') }}" class="btn btn-sm btn-ghost h-9 min-h-0 text-xs text-slate-500 normal-case">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th class="px-5 py-3.5">Kode Sesi &amp; Proyek</th>
                                <th class="px-4 py-3.5 whitespace-nowrap">Kanal</th>
                                <th class="px-4 py-3.5 whitespace-nowrap">Diterima / Selesai</th>
                                <th class="px-4 py-3.5 whitespace-nowrap">Status</th>
                                <th class="px-4 py-3.5">Audit Trail Minimum</th>
                                <th class="px-5 py-3.5 text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($withdrawals as $item)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-5 py-4 align-top max-w-[260px]">
                                        <div class="font-mono text-sm font-bold text-slate-900">{{ $item->session_code }}</div>
                                        <div class="text-xs font-medium text-slate-600 mt-0.5 leading-snug">
                                            {{ $item->project->name ?? 'Belum tertaut proyek' }}
                                        </div>
                                        @if ($item->requester_note)
                                            <div class="text-xs text-slate-400 mt-1 leading-relaxed">{{ $item->requester_note }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-top whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 whitespace-nowrap">
                                            {{ $channels[$item->channel] ?? $item->channel }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 align-top whitespace-nowrap text-xs text-slate-700 space-y-1">
                                        <div>
                                            <span class="text-slate-400 font-medium">Masuk:</span>
                                            <span class="font-medium tabular-nums">{{ optional($item->received_at)->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                                        </div>
                                        @if ($item->completed_at)
                                            <div class="text-emerald-700">
                                                <span class="font-medium">Selesai:</span>
                                                <span class="font-semibold tabular-nums">{{ $item->completed_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-top whitespace-nowrap">
                                        @if ($item->status === 'completed')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Selesai Dihapus
                                            </span>
                                        @elseif ($item->status === 'blocked')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Diblokir (Withdrawn)
                                            </span>
                                        @elseif ($item->status === 'rejected')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                Diterima
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 align-top text-xs text-slate-600 max-w-sm leading-relaxed">
                                        <div>{{ $item->execution_outcome ?: '-' }}</div>
                                        @if ($item->processor)
                                            <div class="text-[11px] text-slate-400 mt-1">Petugas: {{ $item->processor->name }}</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 align-top text-right whitespace-nowrap">
                                        @if (in_array($item->status, ['received', 'blocked'], true))
                                            <div class="inline-flex items-center justify-end gap-2">
                                                @if ($item->status === 'received')
                                                    <form action="{{ route('admin.withdrawals.block', $item) }}" method="POST">
                                                        @csrf
                                                        <button type="submit"
                                                            class="btn btn-xs h-8 min-h-0 px-3 gap-1.5 bg-amber-100 hover:bg-amber-200 border border-amber-300 text-amber-950 font-semibold normal-case">
                                                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                            </svg>
                                                            <span>Verifikasi &amp; Blokir</span>
                                                        </button>
                                                    </form>
                                                @endif
                                                <form action="{{ route('admin.withdrawals.execute', $item) }}" method="POST"
                                                    onsubmit="return confirm(@js(__('Eksekusi penghapusan permanen pesan chat, koreksi transkrip, dan ringkasan untuk kode sesi :code?', ['code' => $item->session_code])));">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-xs h-8 min-h-0 px-3 gap-1.5 bg-rose-600 hover:bg-rose-700 border-0 text-white font-semibold normal-case shadow-xs">
                                                        <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                        </svg>
                                                        <span>Eksekusi Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-xs font-medium text-slate-400">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="inline-flex flex-col items-center gap-2 text-slate-400">
                                            <svg aria-hidden="true" class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                            </svg>
                                            <p class="text-sm font-medium text-slate-500">Belum ada permohonan penarikan data.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($withdrawals->hasPages())
                    <div class="p-4 border-t border-slate-100">{{ $withdrawals->links() }}</div>
                @endif
            </section>
        </div>
    </main>
@endsection
