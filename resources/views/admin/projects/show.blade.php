@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-4xl mx-auto">

            {{-- Header --}}
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900">Detail Project</h1>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost btn-sm gap-2">
                        {{-- Heroicon: ArrowLeft --}}
                        <svg aria-hidden="true" class="w-4 h-4 -ml-0.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Kembali ke daftar
                    </a>
                </div>
            </div>

            {{-- Flash --}}
            @if (session('success'))
                <div class="alert alert-success mb-4">
                    <div class="flex gap-3 items-start">
                        {{-- Heroicon: CheckCircle --}}
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2l4-4m1 8a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="prose-sm">{{ session('success') }}</div>
                    </div>
                </div>
            @endif

            {{-- Error --}}
            @if ($errors->any())
                <div class="alert alert-error mb-4">
                    <div class="flex items-start gap-3">
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.29 3.86L3.9 14.0A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                        <div class="prose-sm">
                            {{ $errors->first() }}
                        </div>
                    </div>
                </div>
            @endif

            {{-- Project card --}}
            <div class="card bg-white border border-blue-100 shadow-sm mb-6">
                <div class="card-body p-6">
                    <h2 class="text-xl font-semibold text-slate-900 mb-1">{{ $project->title }}</h2>
                    <p class="text-sm text-slate-500 mb-3">
                        Dibuat oleh: <span class="font-medium text-slate-800">{{ $project->creator->name ?? '-' }}</span>
                        pada <span class="font-medium text-slate-800">{{ $project->created_at->format('d M Y H:i') }}</span>
                    </p>
                    <p class="text-slate-700 whitespace-pre-line">{{ $project->description }}</p>
                </div>
            </div>

            {{-- Tiket: judul --}}
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-lg font-semibold text-slate-900">Tiket Akses Stakeholder</h3>
            </div>
            {{-- Form generate tiket baru --}}
            <div class="card bg-white border border-blue-100 shadow-sm mb-4">
                <div class="card-body p-4">

                    <form action="{{ route('admin.projects.tickets.store', $project->id) }}" method="POST"
                        class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        @csrf

                        <div class="md:col-span-5">
                            <label class="label">
                                <span class="label-text text-sm text-slate-700">Label Tiket <span class="text-red-500">*</span></span>
                            </label>
                            <input type="text" name="label" class="input input-bordered input-primary w-full"
                                placeholder="Misal: Kepala Sekolah" required>
                        </div>

                        {{-- Max Uses (Otomatis ikut jumlah user) --}}
                        <div class="md:col-span-3">
                            <label class="label">
                                <span class="label-text text-sm text-slate-700">Maksimal Penggunaan</span>
                            </label>
                            <input type="number" id="max_uses_display" class="input input-bordered input-primary w-full bg-slate-100 text-slate-500 cursor-not-allowed" value="0" readonly>
                            <input type="hidden" name="max_uses" id="max_uses_hidden" value="0">
                        </div>

                        <div class="md:col-span-6 grid grid-cols-2 gap-4">
                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">Waktu Mulai <span class="text-red-500">*</span></span>
                                </label>
                                <input type="datetime-local" name="start_time"
                                    class="input input-bordered input-primary w-full text-sm" required>
                            </div>
                            <div>
                                <label class="label">
                                    <span class="label-text text-sm font-medium text-slate-700">Waktu Selesai <span class="text-red-500">*</span></span>
                                </label>
                                <input type="datetime-local" name="end_time"
                                    class="input input-bordered input-primary w-full text-sm" required>
                            </div>
                        </div>

                        <div class="md:col-span-12">
                            <label class="label">
                                <span class="label-text text-sm font-medium text-slate-700">
                                    Tujuan Wawancara <span class="text-red-500">*</span>
                                </span>
                            </label>
                            <textarea name="goal" rows="4" class="textarea textarea-bordered textarea-primary w-full text-sm leading-relaxed"
                                placeholder="Contoh:
1. Menggali alur kerja layanan perizinan siswa.
2. Mengidentifikasi kendala utama yang dialami.
3. Mengetahui harapan solusi dari stakeholder." required></textarea>
                            <p class="text-xs text-slate-500 mt-1">
                                *Gunakan poin-poin agar AI dapat mengevaluasi kelengkapan informasi secara spesifik.
                            </p>
                        </div>

                        <div class="md:col-span-12">
                            <label class="label">
                                <span class="label-text text-sm font-medium text-slate-700">
                                    Mode Wawancara
                                </span>
                            </label>

                            <label class="flex items-start gap-3 p-3 border rounded-lg bg-slate-50">
                                <input type="hidden" name="use_proto_persona" value="0">
                                <input type="checkbox" name="use_proto_persona" value="1"
                                    class="checkbox checkbox-primary mt-0.5" checked>
                                <div class="flex-1">
                                    <div class="font-medium text-sm text-slate-800">Gunakan Proto-Persona (Disarankan)</div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        Jika dimatikan, agen akan bertanya tanpa konteks proto-persona (mode baseline untuk evaluasi).
                                    </div>
                                </div>
                            </label>
                        </div>

                        {{-- Pilih Stakeholder --}}
                        <div class="md:col-span-12">
                            <label class="label">
                                <span class="label-text text-sm font-medium text-slate-700">
                                    Pilih Stakeholder <span class="text-red-500">*</span>
                                </span>
                            </label>

                            {{-- Search --}}
                            <input type="text" placeholder="Cari nama atau email stakeholder..." class="input input-bordered input-sm w-full mb-2"
                                onkeyup="filterTicketStakeholders(this.value)">

                            {{-- List --}}
                            <div class="border rounded-lg overflow-hidden bg-white shadow-sm">
                                <div class="bg-slate-50 px-3 py-2 border-b text-xs text-slate-500 flex justify-between items-center">
                                    <span class="font-medium">Daftar Stakeholder Project</span>
                                    <span>{{ $stakeholders->count() }} user tersedia</span>
                                </div>
                                
                                <div class="max-h-56 overflow-y-auto p-2 space-y-1">
                                    @foreach($stakeholders as $user)
                                        <label class="flex items-start gap-3 p-2 rounded-md hover:bg-blue-50 cursor-pointer transition-colors border border-transparent hover:border-blue-100 ticket-stakeholder-item group">
                                            <input type="checkbox" name="users[]" value="{{ $user->id }}"
                                                class="checkbox checkbox-primary checkbox-sm mt-0.5 ticket-stakeholder-checkbox"
                                                onchange="updateMaxUses()">

                                            <div class="flex-1">
                                                <div class="font-medium text-sm text-slate-800 group-hover:text-blue-700 ticket-stakeholder-name">
                                                    {{ $user->name }}
                                                </div>
                                                <div class="text-xs text-slate-500">
                                                    {{ $user->email }}
                                                </div>
                                                @if($user->institution || $user->position)
                                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                                        {{ $user->institution ?? '-' }}@if($user->position) • {{ $user->position }}@endif
                                                    </div>
                                                @endif
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="md:col-span-12">
                            <button type="submit" class="btn btn-primary w-full">
                                {{-- Heroicon: Plus --}}
                                <svg aria-hidden="true" class="w-4 h-4 mr-1 -mt-0.5" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Generate Tiket
                            </button>
                        </div>
                    </form>

                    {{-- Script untuk auto update max_uses --}}
                    <script>
                        function updateMaxUses() {
                            const checkboxes = document.querySelectorAll('.ticket-stakeholder-checkbox:checked');
                            const count = checkboxes.length;
                            document.getElementById('max_uses_display').value = count;
                            document.getElementById('max_uses_hidden').value = count;
                        }
                        
                        // Jalankan sekali saat load (jika ada old input)
                        document.addEventListener('DOMContentLoaded', updateMaxUses);
                    </script>

                    {{-- Divider --}}
                    <div class="divider my-4"></div>

                    {{-- Tambah stakeholder baru --}}
                    <div class="flex justify-end">
                        <button type="button" onclick="document.getElementById('addUserModal').showModal()"
                            class="btn btn-sm btn-outline">
                            + Tambah Stakeholder Baru
                        </button>
                    </div>
                </div>
            </div>

            <dialog id="addUserModal" class="modal">
                <form method="POST" action="{{ route('admin.stakeholders.store') }}" class="modal-box">
                    @csrf

                    <h3 class="font-semibold text-lg mb-3">Tambah Stakeholder</h3>

                    <input name="name" required placeholder="Nama" class="input input-bordered w-full mb-2">

                    <input name="email" type="email" required placeholder="Email" class="input input-bordered w-full mb-2">

                    <input name="password" type="password" required placeholder="Password"
                        class="input input-bordered w-full mb-4">

                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="this.closest('dialog').close()" class="btn btn-ghost">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Simpan
                        </button>
                    </div>
                </form>
            </dialog>



            {{-- Daftar tiket --}}
            <div class="overflow-x-auto bg-white border border-blue-100 rounded-lg shadow-sm">
                <table class="table w-full">
                    <thead class="bg-blue-50">
                        <tr>
                            <th class="w-32">Kode Tiket</th>
                            <th>Label & Tujuan (Goals)</th>
                            <th class="w-48">Progress & Pencapaian</th>
                            <th>Jadwal Wawancara</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($project->tickets as $ticket)
                            @php
                                $usedCount = $ticket->stakeholders->count();
                                // Hitung stakeholder yang minimal punya 1 sesi 'completed' (aoc_completed = true)
                                $completedCount = $ticket->stakeholders->filter(function($s) {
                                    return $s->sessions->where('aoc_completed', true)->isNotEmpty();
                                })->count();
                                
                                $percentUsed = $ticket->max_uses > 0 ? ($usedCount / $ticket->max_uses) * 100 : 0;
                                $percentCompleted = $usedCount > 0 ? ($completedCount / $usedCount) * 100 : 0;
                            @endphp
                            <tr>
                                <td class="align-top">
                                    <div class="font-mono font-bold text-slate-700 text-sm">{{ $ticket->code }}</div>
                                    <div class="text-xs text-slate-400 mt-1">{{ $ticket->created_at->format('d M Y') }}</div>
                                </td>
                                <td class="align-top">
                                    <div class="font-semibold text-slate-900 mb-2">{{ $ticket->label ?? 'Tanpa Label' }}</div>
                                    
                                    @php
                                        $singleStakeholder = $ticket->stakeholders->count() == 1 ? $ticket->stakeholders->first() : null;
                                        $singleSession = $singleStakeholder ? $singleStakeholder->sessions->sortByDesc('created_at')->first() : null;
                                        $goalResults = $singleSession ? $singleSession->goal_results : null;
                                        
                                        // Hitung persentase goal tercapai jika ada data granular
                                        $goalCompletion = null;
                                        if ($goalResults) {
                                            $totalGoals = count($goalResults);
                                            $achievedGoals = collect($goalResults)->filter(fn($g) => isset($g['status']) && strtolower($g['status']) == 'tercapai')->count();
                                            $goalCompletion = $totalGoals > 0 ? ($achievedGoals / $totalGoals) * 100 : 0;
                                        }
                                    @endphp

                                    @if($ticket->goal)
                                        <div class="space-y-3">
                                            @if($singleStakeholder && $goalResults)
                                                {{-- Tampilkan Hasil Analisis Real (Granular) jika hanya 1 stakeholder --}}
                                                <div class="bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <div class="text-[10px] uppercase tracking-wider font-semibold text-slate-500 flex items-center gap-1">
                                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                                            Analisis AI
                                                        </div>
                                                        @if($goalCompletion !== null)
                                                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $goalCompletion == 100 ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                                                                {{ number_format($goalCompletion, 0) }}% Tercapai
                                                            </span>
                                                        @endif
                                                    </div>
                                                    
                                                    <div class="space-y-2">
                                                        @foreach($goalResults as $point)
                                                            <div class="flex items-start gap-2.5 text-xs">
                                                                @if(isset($point['status']) && strtolower($point['status']) == 'tercapai')
                                                                    {{-- Icon Checklist Success --}}
                                                                    <div class="mt-0.5 w-4 h-4 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                                                                        <svg class="w-2.5 h-2.5 text-emerald-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                                            <path fill-rule="evenodd" d="M19.916 4.626a.75.75 0 01.208 1.04l-9 13.5a.75.75 0 01-1.154.114l-6-6a.75.75 0 011.06-1.06l5.353 5.353 8.493-12.739a.75.75 0 011.04-.208z" clip-rule="evenodd" />
                                                                        </svg>
                                                                    </div>
                                                                    <span class="text-slate-700 font-medium leading-relaxed">{{ $point['point'] ?? '-' }}</span>
                                                                @else
                                                                    {{-- Icon Cross/Empty --}}
                                                                    <div class="mt-0.5 w-4 h-4 rounded-full bg-rose-100 flex items-center justify-center shrink-0">
                                                                        <svg class="w-2.5 h-2.5 text-rose-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                                        </svg>
                                                                    </div>
                                                                    <span class="text-slate-500 leading-relaxed">{{ $point['point'] ?? '-' }}</span>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                {{-- Tampilkan List Goals Statis (Tanpa Centang Misleading) --}}
                                                @foreach(preg_split('/\r\n|\r|\n/', $ticket->goal) as $goalLine)
                                                    @if(trim($goalLine))
                                                        <div class="flex items-start gap-2 text-xs">
                                                            {{-- Icon Neutral Bullet --}}
                                                            <svg class="w-4 h-4 text-slate-300 shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                                <circle cx="12" cy="12" r="4" />
                                                            </svg>
                                                            <span class="text-slate-600">{{ trim($goalLine) }}</span>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </div>
                                    @else
                                        <div class="text-xs text-slate-400 italic">Tidak ada tujuan spesifik.</div>
                                    @endif
                                </td>
                                <td class="align-top">
                                    <div class="flex flex-col gap-3">
                                        {{-- Kuota Penggunaan --}}
                                        <div>
                                            <div class="flex justify-between text-xs mb-1">
                                                <span class="text-slate-500">Kuota</span>
                                                <span class="font-medium text-slate-700">{{ $usedCount }} / {{ $ticket->max_uses }}</span>
                                            </div>
                                            <progress class="progress progress-primary w-full h-1.5" value="{{ $usedCount }}" max="{{ $ticket->max_uses }}"></progress>
                                        </div>

                                        {{-- Status Pencapaian Goals --}}
                                        <div>
                                            <div class="flex justify-between text-xs mb-1">
                                                <span class="text-slate-500">Progress Sesi</span>
                                                @if($completedCount > 0)
                                                    <span class="font-bold text-emerald-600">{{ $completedCount }} Selesai</span>
                                                @else
                                                    <span class="text-slate-400">0 Selesai</span>
                                                @endif
                                            </div>
                                            
                                            @if($completedCount > 0)
                                                <div class="badge badge-success badge-sm gap-1 w-full text-white">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    {{ number_format($percentCompleted, 0) }}% Completed
                                                </div>
                                            @else
                                                <div class="badge badge-ghost badge-sm w-full text-slate-400 font-normal">
                                                    Menunggu
                                                </div>
                                            @endif
                                        </div>

                                        {{-- List Stakeholders --}}
                                        <div class="border-t border-slate-100 pt-2 mt-1">
                                            <div class="text-[10px] font-semibold text-slate-400 mb-1.5 uppercase tracking-wider">Stakeholders</div>
                                            <div class="space-y-1.5">
                                                @foreach($ticket->stakeholders as $stk)
                                                    @php 
                                                        $hasCompleted = $stk->sessions->where('aoc_completed', true)->isNotEmpty();
                                                        $lastSession = $stk->sessions->sortByDesc('created_at')->first();
                                                    @endphp
                                                    <div class="flex items-center justify-between text-xs">
                                                        <span class="text-slate-600 truncate max-w-[120px]" title="{{ $stk->user->name ?? $stk->name }}">{{ $stk->user->name ?? $stk->name ?? 'User' }}</span>
                                                        @if($hasCompleted)
                                                             <span class="text-emerald-600 font-medium text-[10px]">Selesai</span>
                                                        @elseif($lastSession)
                                                             <span class="text-amber-500 text-[10px]">In Progress</span>
                                                        @else
                                                             <span class="text-slate-400 text-[10px]">-</span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-slate-700 align-top text-sm">
                                    <div class="flex flex-col gap-1.5">
                                        {{-- Start Time --}}
                                        <div class="flex items-center gap-2 text-xs text-slate-600" title="Waktu Mulai">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <span class="font-mono">{{ $ticket->start_time ? $ticket->start_time->format('d M Y H:i') : '-' }}</span>
                                        </div>
                                        
                                        {{-- End Time --}}
                                        <div class="flex items-center gap-2 text-xs text-slate-600" title="Waktu Selesai">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span class="font-mono">{{ $ticket->end_time ? $ticket->end_time->format('d M Y H:i') : '-' }}</span>
                                        </div>

                                        @php
                                            $now = now();
                                            $start = $ticket->start_time;
                                            $end = $ticket->end_time ?? $ticket->expires_at;
                                        @endphp

                                        <div class="mt-0.5">
                                            @if($start && $now->lt($start))
                                                <div class="badge badge-info badge-xs text-white gap-1 pl-1.5 pr-2 py-2 h-auto">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                    Belum Mulai
                                                </div>
                                            @elseif($end && $now->gt($end))
                                                <div class="badge badge-error badge-xs text-white gap-1 pl-1.5 pr-2 py-2 h-auto">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                    Expired
                                                </div>
                                            @else
                                                <div class="badge badge-success badge-xs text-white gap-1 pl-1.5 pr-2 py-2 h-auto">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                    Aktif
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="align-top">
                                    <div class="flex flex-col gap-2">
                                        <a href="{{ route('admin.projects.tickets.proto_persona.download_pdf', [$project->id, $ticket->id]) }}"
                                            class="btn btn-sm btn-primary text-white w-full justify-start normal-case font-normal h-8 min-h-0">
                                            <svg aria-hidden="true" class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 16v-8m0 8l-3-3m3 3l3-3M4 20h16" />
                                            </svg>
                                            Download Proto Persona
                                        </a>

                                        <form action="{{ route('admin.tickets.destroy', $ticket->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus tiket ini?')" class="w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-error btn-outline w-full justify-start normal-case font-normal h-8 min-h-0">
                                                <svg aria-hidden="true" class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" /></svg>
                                                Hapus
                                            </button>
                                        </form>
                                        
                                        <form action="{{ route('admin.tickets.resend', $ticket->id) }}" method="POST" class="w-full">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-ghost w-full justify-start normal-case font-normal h-8 min-h-0 text-slate-600 border-slate-200">
                                                <svg aria-hidden="true" class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                                Resend Email
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-6 text-slate-500">Belum ada tiket.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Back --}}
            <div class="mt-4">
                <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost gap-2">
                    {{-- Heroicon: ArrowLeft --}}
                    <svg aria-hidden="true" class="w-4 h-4 -ml-0.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    ← Kembali ke daftar project
                </a>
            </div>

        </div>
    </main>

    <script>
        function filterTicketStakeholders(keyword) {
            keyword = keyword.toLowerCase();
            document.querySelectorAll('.ticket-stakeholder-item').forEach(item => {
                const name = item.querySelector('.ticket-stakeholder-name').innerText.toLowerCase();
                const email = item.querySelector('.text-xs').innerText.toLowerCase();
                item.style.display = (name + email).includes(keyword) ? 'flex' : 'none';
            });
        }


    </script>
@endsection
