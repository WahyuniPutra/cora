@extends('layouts.public') {{-- atau layouts.app jika ada layout admin khusus --}}

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-6xl mx-auto">

            {{-- Top bar --}}
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
                <div class="inline">
                </div>

                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-2xl font-semibold text-slate-900">Daftar Project</h3>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm flex items-center gap-2">
                        {{-- Heroicon: Plus --}}
                        <svg aria-hidden="true" class="w-4 h-4 -mt-[1px]" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Project Baru</span>
                    </a>
                </div>
            </div>

            {{-- Flash --}}
            @if (session('success'))
                <div class="alert alert-success shadow-lg mb-4">
                    <div class="flex items-start gap-3">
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

            @if (session('error'))
                <div class="alert alert-error shadow-lg mb-4">
                    <div class="flex items-start gap-3">
                        {{-- Heroicon: XCircle --}}
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M21 12A9 9 0 1112 3a9 9 0 019 9z" />
                        </svg>
                        <div class="prose-sm">{{ session('error') }}</div>
                    </div>
                </div>
            @endif

            {{-- Table wrapper (responsive) --}}
            <div class="overflow-x-auto bg-white border border-blue-100 rounded-lg shadow-sm">
                <table class="table w-full">
                    <thead class="bg-gradient-to-r from-blue-50 to-white">
                        <tr>
                            <th class="text-left">Judul</th>
                            <th class="text-left hidden md:table-cell">Dibuat Oleh</th>
                            <th class="text-left">Dibuat Pada</th>
                            <th class="text-center">Aksi</th> {{-- centered header --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                            <tr>
                                <td class="align-top">
                                    <div class="font-medium text-slate-900">{{ $project->name }}</div>
                                    @if($project->description ?? false)
                                        <div class="text-xs text-slate-500 mt-1 hidden md:block">
                                            {{ \Illuminate\Support\Str::limit($project->description, 80) }}</div>
                                    @endif
                                </td>

                                <td class="align-top hidden md:table-cell">
                                    <div class="text-sm text-slate-700">{{ $project->creator->name ?? '-' }}</div>
                                </td>

                                <td class="align-top">
                                    <div class="text-sm text-slate-700">{{ $project->created_at->format('d M Y H:i') }}</div>
                                </td>

                                {{-- Aksi (rapi & responsif) --}}
                                <td class="align-top">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-center gap-3">
                                        {{-- Left group: info link + Lihat Resume --}}
                                        <div class="flex items-center gap-2">
                                            {{-- Detail & Tiket (improved appearance) --}}
                                            <a href="{{ route('admin.projects.show', $project->id) }}"
                                                class="inline-flex items-center gap-2 text-sm text-blue-600 hover:underline px-2 py-1">
                                                <svg aria-hidden="true" class="w-4 h-4 text-blue-500"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                                                </svg>
                                                <span class="whitespace-nowrap">Detail &amp; Tiket</span>
                                            </a>

                                            {{-- Lihat Resume (outline) --}}
                                            <a href="{{ route('admin.projects.summaries.summary', $project->id) }}"
                                                class="btn btn-outline btn-sm flex items-center gap-2">
                                                <svg aria-hidden="true" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 16h8M8 12h8M8 8h8M3 7v10a2 2 0 002 2h10" />
                                                </svg>
                                                <span class="hidden sm:inline">Lihat Resume</span>
                                                <span class="inline sm:hidden">Resume</span>
                                            </a>

                                            {{-- Hapus Project --}}
                                            <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin? Project beserta tiket, sesi, dan stakeholder terkait akan dihapus permanen. (RagKnowledge & User aman)');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-ghost text-red-600 hover:bg-red-50" title="Hapus Project">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-6 text-slate-500">Belum ada project.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination (opsional) --}}
            <div class="mt-4">
                @if(method_exists($projects, 'links'))
                    <div class="flex justify-end">
                        {{ $projects->links() }}
                    </div>
                @endif
            </div>

        </div>
    </main>
@endsection
