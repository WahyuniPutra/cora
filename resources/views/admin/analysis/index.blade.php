@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-6xl mx-auto">

            <div class="mb-6">
                <h3 class="text-2xl font-semibold text-slate-900">Analisis & Laporan</h3>
                <p class="text-slate-500 text-sm">Rekapitulasi wawancara dan hasil analisis kebutuhan per proyek.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($projects as $project)
                    <div class="card bg-white border border-blue-100 shadow-sm hover:shadow-md transition-all">
                        <div class="card-body">
                            <h2 class="card-title text-lg text-slate-800">{{ $project->name }}</h2>
                            <p class="text-xs text-slate-500 line-clamp-2">{{ $project->description ?? 'Tidak ada deskripsi' }}</p>
                            
                            <div class="mt-4 space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-500">Total Sesi</span>
                                    <span class="font-semibold">{{ $project->total_sessions }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-500">Selesai</span>
                                    <span class="font-semibold text-green-600">{{ $project->completed_sessions }}</span>
                                </div>
                                <progress class="progress progress-primary w-full" value="{{ $project->total_sessions > 0 ? ($project->completed_sessions / $project->total_sessions) * 100 : 0 }}" max="100"></progress>
                            </div>

                            <div class="card-actions justify-end mt-4">
                                <a href="{{ route('admin.projects.show', $project->id) }}" class="btn btn-sm btn-outline btn-primary">
                                    Detail Proyek
                                </a>
                                <a href="{{ route('admin.projects.resume.show', $project->id) }}" class="btn btn-sm btn-primary">
                                    Lihat Hasil SRS
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10 bg-slate-50 rounded-lg border border-dashed border-slate-300">
                        <p class="text-slate-400">Belum ada proyek yang dibuat.</p>
                        <a href="{{ route('admin.projects.create') }}" class="btn btn-sm btn-primary mt-2">Buat Proyek Baru</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $projects->links() }}
            </div>
        </div>
    </main>
@endsection
