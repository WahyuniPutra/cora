@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-6xl mx-auto">

            {{-- Top bar --}}
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 mb-6">
                <div class="inline">
                </div>

                <div class="flex-1 text-center md:text-left">
                    <h3 class="text-2xl font-semibold text-slate-900">Manajemen Admin</h3>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.admins.create') }}" class="btn btn-primary btn-sm flex items-center gap-2">
                        <svg aria-hidden="true" class="w-4 h-4 -mt-[1px]" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Admin Baru</span>
                    </a>
                </div>
            </div>

            {{-- Flash --}}
            @if (session('success'))
                <div class="alert alert-success shadow-lg mb-4">
                    <div class="flex items-start gap-3">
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
                            <th class="text-left">Nama</th>
                            <th class="text-left">Email</th>
                            <th class="text-left">Terdaftar Pada</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admins as $admin)
                            <tr>
                                <td class="align-top">
                                    <div class="font-medium text-slate-900">{{ $admin->name }}</div>
                                </td>

                                <td class="align-top">
                                    <div class="text-sm text-slate-700">{{ $admin->email }}</div>
                                </td>

                                <td class="align-top">
                                    <div class="text-sm text-slate-700">{{ $admin->created_at->format('d M Y H:i') }}</div>
                                </td>

                                <td class="align-top">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-center gap-3">
                                        <a href="{{ route('admin.admins.edit', $admin->id) }}"
                                            class="btn btn-sm btn-ghost text-warning hover:bg-warning/10">
                                            Edit
                                        </a>

                                        @if($admin->id !== auth()->id())
                                        <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus admin ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-ghost text-error hover:bg-error/10">
                                                Hapus
                                            </button>
                                        </form>
                                        @else
                                            <span class="text-xs text-slate-400 italic px-3">Akun Sendiri</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-8 text-slate-500">
                                    Belum ada admin lain.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                {{ $admins->links() }}
            </div>
        </div>
    </main>
@endsection
