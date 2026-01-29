@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">Dashboard</h1>
                    <p class="text-slate-600 mt-1">Selamat datang kembali, Admin!</p>
                </div>
                <div>
                    <span class="text-sm text-slate-500">{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>

            {{-- Statistics Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                {{-- Projects Stat --}}
                <div class="stats shadow bg-white border border-blue-100">
                    <div class="stat">
                        <div class="stat-figure text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <div class="stat-title">Total Proyek</div>
                        <div class="stat-value text-primary">{{ $totalProjects }}</div>
                        <div class="stat-desc">{{ $newProjectsThisMonth }} bulan ini</div>
                    </div>
                </div>

                {{-- Stakeholders Stat --}}
                <div class="stats shadow bg-white border border-blue-100">
                    <div class="stat">
                        <div class="stat-figure text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <div class="stat-title">Stakeholders</div>
                        <div class="stat-value text-secondary">{{ $totalStakeholders }}</div>
                        <div class="stat-desc">{{ $newStakeholdersThisMonth }} baru bulan ini</div>
                    </div>
                </div>

                {{-- Interviews Stat --}}
                <div class="stats shadow bg-white border border-blue-100">
                    <div class="stat">
                        <div class="stat-figure text-accent">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        </div>
                        <div class="stat-title">Wawancara</div>
                        <div class="stat-value text-accent">{{ $totalInterviews }}</div>
                        <div class="stat-desc">{{ $ongoingInterviews }} sedang berlangsung</div>
                    </div>
                </div>

                {{-- Completed Stat --}}
                <div class="stats shadow bg-white border border-blue-100">
                    <div class="stat">
                        <div class="stat-figure text-success">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="stat-title">Selesai</div>
                        <div class="stat-value text-success">{{ $completedInterviews }}</div>
                        <div class="stat-desc">Wawancara tuntas</div>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Recent Projects --}}
                <div class="bg-white rounded-xl shadow-sm border border-blue-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-slate-800">Proyek Terbaru</h2>
                        <a href="{{ route('admin.projects.index') }}" class="text-sm text-primary hover:underline">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="table table-sm w-full">
                            <thead>
                                <tr>
                                    <th>Nama Proyek</th>
                                    <th>Tanggal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProjects as $project)
                                    <tr>
                                        <td class="font-medium">{{ $project->name }}</td>
                                        <td class="text-slate-500">{{ $project->created_at->format('d M Y') }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.projects.show', $project) }}" class="btn btn-ghost btn-xs">Detail</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-slate-500 py-4">Belum ada proyek</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Recent Interviews --}}
                <div class="bg-white rounded-xl shadow-sm border border-blue-100 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-bold text-slate-800">Aktivitas Wawancara Terbaru</h2>
                        <a href="{{ route('admin.monitoring.index') }}" class="text-sm text-primary hover:underline">Lihat Semua</a>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentInterviews as $session)
                            <div class="flex items-start gap-3 pb-3 border-b border-slate-100 last:border-0">
                                <div class="avatar placeholder">
                                    <div class="bg-neutral-focus text-neutral-content rounded-full w-10">
                                        <span class="text-xs">{{ substr($session->stakeholder->user->name ?? '?', 0, 2) }}</span>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-medium text-sm">{{ $session->stakeholder->user->name ?? 'Unknown' }}</h3>
                                    <p class="text-xs text-slate-500">di proyek <span class="font-semibold">{{ $session->project->name }}</span></p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="badge badge-xs {{ $session->status == 'completed' ? 'badge-success' : 'badge-warning' }}">
                                            {{ $session->status }}
                                        </span>
                                        <span class="text-[10px] text-slate-400">{{ $session->updated_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('admin.monitoring.show', $session) }}" class="btn btn-ghost btn-xs">Lihat</a>
                            </div>
                        @empty
                            <div class="text-center text-slate-500 py-4">Belum ada aktivitas wawancara</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection
