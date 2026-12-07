@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-6xl mx-auto">

            {{-- Top bar --}}
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-blue-600 text-white font-semibold shadow">
                        <!-- Heroicon: BookOpen -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900">Manajemen Manual Book</h3>
                        <p class="text-sm text-slate-500">Kelola link panduan Google Drive dan kontrol visibilitas tombol di header (ON / OFF)</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.manual-books.create') }}" class="btn btn-primary btn-sm gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Manual Book</span>
                    </a>
                </div>
            </div>

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="alert alert-success shadow-lg mb-6">
                    <div class="flex items-center gap-3">
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m1 8a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="font-medium">{{ session('success') }}</div>
                    </div>
                </div>
            @endif

            {{-- Table Card --}}
            <div class="bg-white border border-blue-100 rounded-2xl shadow-sm overflow-hidden mb-8">
                <div class="overflow-x-auto">
                    <table class="table w-full">
                        <thead class="bg-gradient-to-r from-blue-50/80 to-white border-b border-blue-100 text-slate-700">
                            <tr>
                                <th class="w-12 text-center">No</th>
                                <th>Judul Manual Book</th>
                                <th>Link Google Drive</th>
                                <th class="text-center">Status Tombol Header</th>
                                <th class="text-center">Aksi Cepat ON / OFF</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($manualBooks as $index => $item)
                                <tr class="hover:bg-blue-50/30 transition-colors">
                                    <td class="text-center font-semibold text-slate-500">
                                        {{ $manualBooks->firstItem() + $index }}
                                    </td>
                                    <td>
                                        <div class="font-bold text-slate-900">{{ $item->title }}</div>
                                        @if ($item->description)
                                            <div class="text-xs text-slate-400 mt-0.5 line-clamp-1">{{ $item->description }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-xs text-blue-600 truncate max-w-xs block" title="{{ $item->drive_url }}">
                                                {{ $item->drive_url }}
                                            </span>
                                            <a href="{{ $item->drive_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-ghost btn-xs text-blue-600 hover:text-blue-800" title="Buka Link di Tab Baru">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if ($item->is_active)
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                                ON (Tampil di Header)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                                OFF (Disembunyikan)
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form method="POST" action="{{ route('admin.manual-books.toggle', $item) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-xs {{ $item->is_active ? 'btn-error btn-outline' : 'btn-success text-white' }} font-medium gap-1" title="Klik untuk mengubah status">
                                                @if ($item->is_active)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                                                    </svg>
                                                    Matikan (OFF)
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Aktifkan (ON)
                                                @endif
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('admin.manual-books.edit', $item) }}" class="btn btn-ghost btn-xs text-blue-600 hover:bg-blue-50" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.manual-books.destroy', $item) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus manual book \'{{ $item->title }}\'?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-ghost btn-xs text-red-600 hover:bg-red-50" title="Hapus">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-12 text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3 opacity-40 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        <p class="font-medium text-slate-600">Belum ada data Manual Book.</p>
                                        <p class="text-xs text-slate-400 mt-1">Klik tombol "Tambah Manual Book" untuk menambahkan tautan panduan pertama.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($manualBooks->hasPages())
                    <div class="p-4 border-t border-slate-100 flex justify-center">
                        {{ $manualBooks->links() }}
                    </div>
                @endif
            </div>

            {{-- Tips Card --}}
            <div class="bg-blue-50 border border-blue-200 rounded-2xl p-5 text-sm text-blue-900 flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h5 class="font-bold mb-1">Panduan Pengaturan ON / OFF Tombol:</h5>
                    <p class="text-xs leading-relaxed text-blue-800">
                        • Ketika status diset ke <strong>ON (Aktif)</strong>, tombol <em>"Manual Book CORA"</em> akan otomatis muncul di bagian header website untuk seluruh pengunjung.<br>
                        • Ketika status diset ke <strong>OFF (Nonaktif)</strong>, tombol akan disembunyikan sepenuhnya dari header website.
                    </p>
                </div>
            </div>

        </div>
    </main>
@endsection
