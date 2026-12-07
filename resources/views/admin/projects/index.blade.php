@extends('layouts.public')

@section('content')
    @php
        $totalProjectsCount = $projects->count();
        $approvedConsentCount = $projects->filter(fn ($p) => $p->consent && $p->consent->isReadyForRelease())->count();
        $draftOrUnsetCount = $totalProjectsCount - $approvedConsentCount;
    @endphp

    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-6xl mx-auto px-4 sm:px-6">

            {{-- Page Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-blue-600 mb-1">
                        Manajemen Penelitian &amp; Elisitasi
                    </p>
                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">Daftar Proyek</h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Kelola proyek wawancara, status persetujuan AI-Consent, tiket stakeholder, dan resume kebutuhan.
                    </p>
                </div>

                <div class="shrink-0">
                    <a href="{{ route('admin.projects.create') }}"
                        class="btn btn-primary min-h-[44px] px-5 gap-2 shadow-sm hover:shadow transition-all duration-150">
                        <svg aria-hidden="true" class="w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Proyek Baru</span>
                    </a>
                </div>
            </div>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div role="status" class="flex items-start gap-3 p-4 mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-xs">
                    <svg aria-hidden="true" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="flex items-start gap-3 p-4 mb-6 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 shadow-xs">
                    <svg aria-hidden="true" class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="text-sm font-medium">{{ session('error') }}</div>
                </div>
            @endif

            {{-- Summary KPI Strip --}}
            <section aria-label="Ringkasan Proyek" class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg aria-hidden="true" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Total Proyek</p>
                        <p class="text-2xl font-bold text-slate-900 leading-tight mt-0.5">{{ $totalProjectsCount }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg aria-hidden="true" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">AI-Consent Disetujui</p>
                        <p class="text-2xl font-bold text-emerald-700 leading-tight mt-0.5">{{ $approvedConsentCount }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex items-center gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg aria-hidden="true" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-slate-500">Draft / Belum Diatur</p>
                        <p class="text-2xl font-bold text-amber-700 leading-tight mt-0.5">{{ $draftOrUnsetCount }}</p>
                    </div>
                </div>
            </section>

            {{-- Table Container Card --}}
            <section class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">

                {{-- Filter & Search Bar --}}
                <div class="p-4 sm:px-6 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3 bg-white">
                    <div class="relative w-full md:max-w-sm">
                        <label for="projectSearchInput" class="sr-only">Cari proyek</label>
                        <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <svg aria-hidden="true" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input id="projectSearchInput" type="search"
                            placeholder="Cari judul proyek atau pembuat..."
                            oninput="filterProjectsTable()"
                            class="input input-bordered input-sm w-full pl-10 h-10 bg-slate-50/60 border-slate-200 focus:bg-white focus:border-blue-500 text-sm text-slate-800" />
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter status AI-Consent">
                        <button type="button" data-filter="all" onclick="setConsentFilter('all', this)"
                            class="project-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors duration-150 cursor-pointer bg-blue-600 text-white">
                            Semua ({{ $totalProjectsCount }})
                        </button>
                        <button type="button" data-filter="approved" onclick="setConsentFilter('approved', this)"
                            class="project-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors duration-150 cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200">
                            Disetujui
                        </button>
                        <button type="button" data-filter="draft" onclick="setConsentFilter('draft', this)"
                            class="project-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors duration-150 cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200">
                            Draft
                        </button>
                        <button type="button" data-filter="unset" onclick="setConsentFilter('unset', this)"
                            class="project-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors duration-150 cursor-pointer bg-slate-100 text-slate-600 hover:bg-slate-200">
                            Belum Diatur
                        </button>
                    </div>
                </div>

                {{-- Responsive Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="py-3.5 px-6">Proyek</th>
                                <th class="py-3.5 px-4 hidden lg:table-cell">Pembuat</th>
                                <th class="py-3.5 px-4">Status AI-Consent</th>
                                <th class="py-3.5 px-4 hidden md:table-cell">Dibuat Pada</th>
                                <th class="py-3.5 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100" id="projectsTableBody">
                            @forelse ($projects as $project)
                                @php
                                    $consentStatusKey = 'unset';
                                    if ($project->consent && $project->consent->isReadyForRelease()) {
                                        $consentStatusKey = 'approved';
                                    } elseif ($project->consent) {
                                        $consentStatusKey = 'draft';
                                    }
                                @endphp
                                <tr class="project-row hover:bg-blue-50/40 transition-colors duration-150"
                                    data-status="{{ $consentStatusKey }}"
                                    data-search="{{ strtolower(($project->name ?? '') . ' ' . ($project->description ?? '') . ' ' . ($project->creator->name ?? '')) }}">
                                    <td class="py-4 px-6 align-top max-w-md">
                                        <a href="{{ route('admin.projects.show', $project->id) }}"
                                            class="font-semibold text-slate-900 hover:text-blue-600 transition-colors duration-150 block">
                                            {{ $project->name }}
                                        </a>
                                        @if ($project->description)
                                            <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed">
                                                {{ \Illuminate\Support\Str::limit($project->description, 110) }}
                                            </p>
                                        @endif
                                        <div class="text-[11px] text-slate-400 mt-1.5 md:hidden">
                                            {{ $project->creator->name ?? '-' }} • {{ $project->created_at->format('d M Y') }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-4 align-top hidden lg:table-cell whitespace-nowrap">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-semibold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($project->creator->name ?? 'A', 0, 1)) }}
                                            </div>
                                            <span class="text-sm text-slate-700 font-medium">{{ $project->creator->name ?? '-' }}</span>
                                        </div>
                                    </td>

                                    <td class="py-4 px-4 align-top whitespace-nowrap">
                                        @if ($consentStatusKey === 'approved')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                                Disetujui (v{{ $project->consent->version }})
                                            </span>
                                        @elseif ($consentStatusKey === 'draft')
                                            <div class="flex flex-col gap-1 items-start">
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 whitespace-nowrap">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                                                    Draft ({{ $project->consent->completionPercentage() }}%)
                                                </span>
                                            </div>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 shrink-0"></span>
                                                Belum Diatur
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-4 align-top hidden md:table-cell whitespace-nowrap">
                                        <div class="text-sm text-slate-700">{{ $project->created_at->format('d M Y') }}</div>
                                        <div class="text-xs text-slate-400">{{ $project->created_at->format('H:i') }} WIB</div>
                                    </td>

                                    <td class="py-4 px-6 align-top">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <a href="{{ route('admin.projects.show', $project->id) }}"
                                                class="btn btn-sm h-9 min-h-0 px-3 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 font-medium gap-1.5 normal-case whitespace-nowrap">
                                                <svg aria-hidden="true" class="w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                                </svg>
                                                <span>Detail &amp; Tiket</span>
                                            </a>

                                            <a href="{{ route('admin.projects.consent.edit', $project->id) }}"
                                                class="btn btn-sm h-9 min-h-0 px-3 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-medium gap-1.5 normal-case whitespace-nowrap">
                                                <svg aria-hidden="true" class="w-4 h-4 text-blue-600 shrink-0" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                </svg>
                                                <span>AI-Consent</span>
                                            </a>

                                            <a href="{{ route('admin.projects.summaries.summary', $project->id) }}"
                                                class="btn btn-sm h-9 min-h-0 px-3 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-medium gap-1.5 normal-case whitespace-nowrap">
                                                <svg aria-hidden="true" class="w-4 h-4 text-slate-500 shrink-0" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                <span>Resume</span>
                                            </a>

                                            <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST"
                                                onsubmit="return confirm(@js(__('Apakah Anda yakin? Proyek beserta tiket, sesi, dan stakeholder terkait akan dihapus permanen. (RagKnowledge & User aman)')));">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    aria-label="Hapus proyek {{ $project->name }}"
                                                    title="Hapus Proyek"
                                                    class="btn btn-sm btn-ghost h-9 w-9 min-h-0 p-0 text-slate-400 hover:text-rose-600 hover:bg-rose-50">
                                                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-14 px-6 text-center">
                                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-3">
                                            <svg aria-hidden="true" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                            </svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-800">Belum ada proyek penelitian</p>
                                        <p class="text-xs text-slate-500 mt-1 mb-4">Buat proyek pertama Anda untuk mulai mengatur AI-Consent dan menerbitkan tiket wawancara.</p>
                                        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm gap-1.5">
                                            <svg aria-hidden="true" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Buat Proyek Baru
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{-- Filter Empty Feedback --}}
                    <div id="projectsFilterEmpty" class="hidden py-10 px-6 text-center text-sm text-slate-500">
                        Tidak ada proyek yang sesuai dengan filter atau kata kunci pencarian.
                    </div>
                </div>

                @if (method_exists($projects, 'links'))
                    <div class="px-6 py-4 border-t border-slate-100 flex justify-end">
                        {{ $projects->links() }}
                    </div>
                @endif
            </section>
        </div>
    </main>

    <script>
        let activeConsentFilter = 'all';

        function setConsentFilter(status, btn) {
            activeConsentFilter = status;
            document.querySelectorAll('.project-filter-btn').forEach(el => {
                el.classList.remove('bg-blue-600', 'text-white');
                el.classList.add('bg-slate-100', 'text-slate-600', 'hover:bg-slate-200');
            });
            btn.classList.remove('bg-slate-100', 'text-slate-600', 'hover:bg-slate-200');
            btn.classList.add('bg-blue-600', 'text-white');
            filterProjectsTable();
        }

        function filterProjectsTable() {
            const keyword = (document.getElementById('projectSearchInput')?.value || '').toLowerCase().trim();
            const rows = document.querySelectorAll('.project-row');
            let visibleCount = 0;

            rows.forEach(row => {
                const status = row.getAttribute('data-status');
                const searchText = row.getAttribute('data-search') || '';
                const matchesStatus = activeConsentFilter === 'all' || status === activeConsentFilter;
                const matchesKeyword = keyword === '' || searchText.includes(keyword);

                if (matchesStatus && matchesKeyword) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            const emptyEl = document.getElementById('projectsFilterEmpty');
            if (emptyEl && rows.length > 0) {
                emptyEl.classList.toggle('hidden', visibleCount > 0);
            }
        }
    </script>
@endsection
