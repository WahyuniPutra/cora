@extends('layouts.public')

@section('title', 'Support Chat')

@section('content')
<div class="site-container py-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Support Chat</h1>
            <p class="text-slate-500">Daftar pesan masuk dari stakeholder.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="py-4">Stakeholder</th>
                        <th>Status</th>
                        <th>Admin Handler</th>
                        <th>Pesan Terakhir</th>
                        <th>Waktu</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($conversations as $conversation)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="font-medium">
                                <div class="flex items-center gap-3">
                                    <div class="avatar placeholder">
                                        <div class="bg-neutral-focus text-neutral-content rounded-full w-8 h-8 flex items-center justify-center bg-primary/10 text-primary">
                                            <span class="text-xs">{{ substr($conversation->user->name, 0, 2) }}</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="font-bold">{{ $conversation->user->name }}</div>
                                        <div class="text-xs text-slate-500">{{ $conversation->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($conversation->status == 'open')
                                    <span class="badge badge-success badge-sm gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white"></span> Open
                                    </span>
                                @else
                                    <span class="badge badge-ghost badge-sm">Closed</span>
                                @endif
                            </td>
                            <td>
                                @if($conversation->admin_id)
                                    <span class="text-sm font-medium {{ $conversation->admin_id == auth()->id() ? 'text-primary' : '' }}">
                                        {{ $conversation->admin->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Belum ada (Shared Inbox)</span>
                                @endif
                            </td>
                            <td class="max-w-xs truncate text-slate-600">
                                {{ $conversation->latestMessage->content ?? '-' }}
                            </td>
                            <td class="text-slate-500 text-sm">
                                {{ $conversation->updated_at->diffForHumans() }}
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.support.show', $conversation->id) }}" class="btn btn-sm btn-primary">
                                    {{ $conversation->admin_id ? 'Lihat Chat' : 'Balas Chat' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-3.582 8-8 8H8l-4 4V5a2 2 0 012-2h10a2 2 0 012 2v7z" />
                                </svg>
                                <p>Belum ada percakapan support.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $conversations->links() }}
        </div>
    </div>
</div>
@endsection
