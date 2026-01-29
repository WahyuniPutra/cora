@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-6xl mx-auto">

            {{-- Top Bar --}}
            <div class="flex flex-col md:flex-row justify-between gap-4 mb-6">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline btn-error btn-sm">Logout</button>
                </form>

                <h3 class="text-2xl font-semibold text-slate-900">Manajemen Stakeholder</h3>

                <a href="{{ route('admin.stakeholders.create') }}" class="btn btn-primary btn-sm">
                    + Stakeholder Baru
                </a>
            </div>

            {{-- Flash --}}
            @if(session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif

            {{-- Table --}}
            <div class="overflow-x-auto bg-white border rounded-lg">
                <table class="table w-full">
                    <thead class="bg-blue-50">
                        <tr>
                            <th>Nama</th>
                            <th class="hidden md:table-cell">Email</th>
                            <th>Terdaftar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stakeholders as $user)
                            <tr>
                                <td>
                                    <div class="font-medium">{{ $user->name }}</div>
                                    <div class="text-xs text-slate-500 md:hidden">{{ $user->email }}</div>
                                </td>
                                <td class="hidden md:table-cell">
                                    <div>{{ $user->email }}</div>
                                    @if($user->institution || $user->position)
                                        <div class="text-xs text-slate-500">
                                            {{ $user->institution ?? '-' }}@if($user->position) • {{ $user->position }}@endif
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.stakeholders.edit', $user->id) }}"
                                            class="btn btn-outline btn-sm">Edit</a>

                                        <form action="{{ route('admin.stakeholders.destroy', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus stakeholder ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline btn-error btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-slate-500 py-6">
                                    Belum ada stakeholder
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-4 flex justify-end">
                {{ $stakeholders->links() }}
            </div>

        </div>
    </main>
@endsection
