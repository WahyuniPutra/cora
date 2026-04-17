@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">{{ __('Dashboard Saya') }}</h1>
                    <p class="text-slate-600 mt-1">{{ __('Selamat datang, :name!', ['name' => Auth::user()->name]) }}</p>
                </div>
                <div>
                    <a href="{{ route('ticket.form') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        {{ __('Gabung Proyek Baru') }}
                    </a>
                </div>
            </div>

            {{-- Statistics Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                {{-- Total Sessions --}}
                <div class="stats shadow bg-white border border-blue-100">
                    <div class="stat">
                        <div class="stat-figure text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div class="stat-title">{{ __('Total Wawancara') }}</div>
                        <div class="stat-value text-primary">{{ $totalInterviews }}</div>
                        <div class="stat-desc">{{ __('Semua sesi yang diikuti') }}</div>
                    </div>
                </div>

                {{-- Ongoing Sessions --}}
                <div class="stats shadow bg-white border border-blue-100">
                    <div class="stat">
                        <div class="stat-figure text-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="stat-title">{{ __('Berlangsung') }}</div>
                        <div class="stat-value text-warning">{{ $ongoingInterviews }}</div>
                        <div class="stat-desc">{{ __('Perlu tindakan Anda') }}</div>
                    </div>
                </div>

                {{-- Completed Sessions --}}
                <div class="stats shadow bg-white border border-blue-100">
                    <div class="stat">
                        <div class="stat-figure text-success">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="inline-block w-8 h-8 stroke-current"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="stat-title">{{ __('Selesai') }}</div>
                        <div class="stat-value text-success">{{ $completedInterviews }}</div>
                        <div class="stat-desc">{{ __('Wawancara tuntas') }}</div>
                    </div>
                </div>

            </div>

            {{-- Recent Activity --}}
            <div class="bg-white rounded-xl shadow-sm border border-blue-100 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-slate-800">{{ __('Riwayat Wawancara') }}</h2>
                    @if($recentSessions->count() > 0)
                        <a href="{{ route('interview.index') }}" class="text-sm text-primary hover:underline">{{ __('Lihat Semua') }}</a>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($recentSessions as $session)
                        <div class="card bg-base-100 shadow-sm border border-slate-200 hover:shadow-md transition-shadow">
                            <div class="card-body p-5">
                                <h3 class="card-title text-base">{{ $session->project->name }}</h3>
                                <div class="text-sm text-slate-500 mb-2">
                                    {{ __('Peran:') }} <span class="font-semibold text-slate-700">{{ $session->stakeholder->role_label }}</span>
                                </div>
                                <div class="flex items-center gap-2 mb-4">
                                    <span class="badge {{ $session->status == 'completed' ? 'badge-success' : 'badge-warning' }} badge-sm">
                                        {{ $session->status == 'completed' ? __('Selesai') : __('Berlangsung') }}
                                    </span>
                                    <span class="text-xs text-slate-400">{{ $session->updated_at->diffForHumans() }}</span>
                                </div>
                                <div class="card-actions justify-end">
                                    <a href="{{ route('interview.show', $session->id) }}" class="btn btn-sm btn-outline btn-primary">
                                        {{ $session->status == 'completed' ? __('Lihat Chat') : __('Lanjutkan') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 bg-slate-50 rounded-lg border border-dashed border-slate-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-3.582 8-8 8H8l-4 4V5a2 2 0 012-2h10a2 2 0 012 2v7z" />
                            </svg>
                            <h3 class="text-lg font-medium text-slate-900">{{ __('Belum ada aktivitas') }}</h3>
                            <p class="text-slate-500 mt-1">{{ __('Anda belum mengikuti wawancara apapun.') }}</p>
                            <a href="{{ route('ticket.form') }}" class="btn btn-primary btn-sm mt-4">{{ __('Gabung Proyek Sekarang') }}</a>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>
@endsection
