@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-900">{{ __('Wawancara Saya') }}</h1>
                    <p class="text-slate-600 mt-1">{{ __('Daftar semua sesi wawancara yang pernah Anda ikuti.') }}</p>
                </div>
                <div>
                    <a href="{{ route('ticket.form') }}" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        {{ __('Gabung Proyek Baru') }}
                    </a>
                </div>
            </div>

            {{-- Sessions List --}}
            <div class="space-y-4">
                @forelse($sessions as $session)
                    <div class="card bg-white border border-blue-100 shadow-sm hover:shadow-md transition-shadow">
                        <div class="card-body p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                            
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <h3 class="font-bold text-lg text-slate-800">{{ $session->project->name }}</h3>
                                    <span class="badge {{ $session->status == 'completed' ? 'badge-success' : 'badge-warning' }} badge-sm">
                                        {{ $session->status == 'completed' ? __('Selesai') : __('Berlangsung') }}
                                    </span>
                                </div>
                                <p class="text-sm text-slate-600 mb-2">
                                    {{ __('Peran:') }} <span class="font-medium">{{ $session->stakeholder->role_label }}</span>
                                </p>
                                <div class="flex items-center gap-4 text-xs text-slate-400">
                                    <span class="flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        {{ $session->created_at->format('d M Y') }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        {{ $session->updated_at->diffForHumans() }}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                                        {{ $session->messages->count() }} {{ __('pesan') }}
                                    </span>
                                    @if ($session->resolvedDurationMinutes())
                                        <span class="flex items-center gap-1 text-blue-600 font-medium">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            {{ __('Durasi') }}: {{ $session->resolvedDurationMinutes() }} {{ __('menit') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                @if($session->status == 'completed')
                                    @if(!$session->isWithdrawnOrDeleted())
                                        <a href="{{ route('interview.review', $session->id) }}" class="btn btn-primary btn-sm normal-case">
                                            {{ __('Review & Edit Transkrip') }}
                                        </a>
                                    @endif
                                    <a href="{{ route('interview.receipt', $session->id) }}" class="btn btn-outline btn-sm normal-case">
                                        {{ __('Receipt') }}
                                    </a>
                                    <a href="{{ route('interview.show', $session->id) }}" class="btn btn-ghost btn-sm normal-case">
                                        {{ __('Lihat Chat') }}
                                    </a>
                                @else
                                    <a href="{{ route('interview.show', $session->id) }}" class="btn btn-primary btn-sm normal-case">{{ __('Lanjutkan') }}</a>
                                @endif
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="text-center py-16 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-3.582 8-8 8H8l-4 4V5a2 2 0 012-2h10a2 2 0 012 2v7z" />
                        </svg>
                        <h3 class="text-xl font-bold text-slate-900">{{ __('Belum Ada Wawancara') }}</h3>
                        <p class="text-slate-500 mt-2 max-w-md mx-auto">{{ __('Anda belum memiliki riwayat wawancara. Silakan bergabung ke proyek menggunakan kode tiket untuk memulai.') }}</p>
                        <a href="{{ route('ticket.form') }}" class="btn btn-primary mt-6">{{ __('Masukkan Kode Tiket') }}</a>
                    </div>
                @endforelse
            </div>

        </div>
    </main>
@endsection
