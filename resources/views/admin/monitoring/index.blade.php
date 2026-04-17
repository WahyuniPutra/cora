@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-6xl mx-auto">

            <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-semibold text-slate-900">Monitoring Wawancara</h3>
                    <p class="text-slate-500 text-sm">Pantau sesi wawancara yang sedang berlangsung atau selesai.</p>
                </div>
            </div>

            <div class="overflow-x-auto bg-white border border-blue-100 rounded-lg shadow-sm">
                <table class="table w-full">
                    <thead class="bg-blue-50">
                        <tr>
                            <th>Waktu</th>
                            <th>Stakeholder</th>
                            <th>Proyek</th>
                            <th>Status</th>
                            <th>Tahap</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sessions as $session)
                            <tr>
                                <td class="text-xs">
                                    <div class="font-semibold">{{ $session->updated_at->format('d M H:i') }}</div>
                                    <div class="text-slate-400">{{ $session->updated_at->diffForHumans() }}</div>
                                </td>
                                <td>
                                    <div class="font-medium">{{ $session->stakeholder->user->name ?? 'User Hapus' }}</div>
                                    <div class="text-xs text-slate-500">{{ $session->stakeholder->role_label ?? '-' }}</div>
                                </td>
                                <td>
                                    <div class="font-medium text-blue-600">{{ $session->project->name ?? 'Proyek Hapus' }}</div>
                                </td>
                                <td>
                                    @if ($session->status === 'ongoing')
                                        <span class="badge badge-warning badge-sm gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-warning-content animate-pulse"></span>
                                            Berlangsung
                                        </span>
                                    @else
                                        <span class="badge badge-success badge-sm">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-1">
                                        {{-- Indikator A-O-C --}}
                                        <span class="w-2 h-2 rounded-full {{ $session->aoc_step >= 0 ? 'bg-green-500' : 'bg-slate-300' }}" title="Ask"></span>
                                        <span class="w-6 h-0.5 bg-slate-200">
                                            <div class="h-full {{ $session->aoc_step >= 1 ? 'bg-green-500' : '' }}" style="width: 100%"></div>
                                        </span>
                                        <span class="w-2 h-2 rounded-full {{ $session->aoc_step >= 1 ? 'bg-green-500' : 'bg-slate-300' }}" title="Offer"></span>
                                        <span class="w-6 h-0.5 bg-slate-200">
                                            <div class="h-full {{ $session->aoc_step >= 2 ? 'bg-green-500' : '' }}" style="width: 100%"></div>
                                        </span>
                                        <span class="w-2 h-2 rounded-full {{ $session->aoc_step >= 2 ? 'bg-green-500' : 'bg-slate-300' }}" title="Confirm"></span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-1 uppercase tracking-wider font-bold">
                                        @if($session->aoc_step == 0) Tahap Gali @endif
                                        @if($session->aoc_step == 1) Tahap Tawar @endif
                                        @if($session->aoc_step == 2) Tahap Konfirm @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-2 flex-wrap">
                                        <a href="{{ route('admin.monitoring.export_session_questions', $session->id) }}" class="btn btn-xs btn-success text-white" title="Export Pertanyaan (Bisa saat Ongoing)">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                        </a>
                                        <a href="{{ route('admin.monitoring.export_session_transcript', $session->id) }}" class="btn btn-xs btn-primary text-white" title="Download PDF lengkap pertanyaan, jawaban, dan semua resume individual">
                                            Download PDF
                                        </a>
                                        <a href="{{ route('admin.monitoring.show', $session->id) }}" class="btn btn-xs btn-ghost border border-slate-200" title="Pantau Chat Realtime">
                                            Pantau Chat
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-slate-400">Belum ada sesi wawancara.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $sessions->links() }}
            </div>
        </div>
    </main>
@endsection
