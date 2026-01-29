@extends('layouts.public')

@section('title', 'Chat with ' . $conversation->user->name)

@section('content')
<div class="site-container py-8">
    <div class="h-[calc(100vh-12rem)] flex flex-col bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    {{-- Header --}}
    <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
        <div class="flex items-center gap-3">
            <div class="avatar placeholder">
                <div class="bg-primary/10 text-primary rounded-full w-10 h-10 flex items-center justify-center">
                    <span class="font-bold">{{ substr($conversation->user->name, 0, 2) }}</span>
                </div>
            </div>
            <div>
                <h2 class="font-bold text-lg">{{ $conversation->user->name }}</h2>
                <div class="text-xs text-slate-500">{{ $conversation->user->email }}</div>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if($conversation->status === 'open')
                <form action="{{ route('admin.support.close', $conversation->id) }}" method="POST" onsubmit="return confirm('Tutup percakapan ini?')">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm text-error hover:bg-error/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Tutup Tiket
                    </button>
                </form>
            @else
                <span class="badge badge-ghost">Closed</span>
            @endif
        </div>
    </div>

    {{-- Chat Messages --}}
    <div class="flex-1 overflow-y-auto p-4 space-y-4 bg-slate-50" id="messages-container">
        @forelse($conversation->messages as $message)
            <div class="chat {{ $message->sender_id === auth()->id() ? 'chat-end' : 'chat-start' }}">
                <div class="chat-image avatar placeholder">
                    <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs">
                        {{ $message->sender ? substr($message->sender->name, 0, 2) : 'SY' }}
                    </div>
                </div>
                <div class="chat-header text-xs text-slate-400 mb-1">
                    {{ $message->sender ? $message->sender->name : 'System' }}
                    <time class="ml-1 opacity-50">{{ $message->created_at->format('H:i') }}</time>
                </div>
                <div class="chat-bubble {{ $message->sender_id === auth()->id() ? 'chat-bubble-primary text-white' : 'bg-white text-slate-800 border border-slate-200 shadow-sm' }}">
                    {{ $message->content }}
                </div>
            </div>
        @empty
            <div class="text-center text-slate-400 mt-10">
                Belum ada pesan.
            </div>
        @endforelse
    </div>

    {{-- Reply Form --}}
    @if($conversation->status === 'open')
        <div class="p-4 bg-white border-t border-slate-100">
            <form action="{{ route('admin.support.reply', $conversation->id) }}" method="POST" class="flex gap-2">
                @csrf
                <input type="text" name="content" class="input input-bordered flex-1" placeholder="Tulis balasan..." required autofocus autocomplete="off">
                <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                    </svg>
                    Kirim
                </button>
            </form>
        </div>
    @else
        <div class="p-4 bg-slate-100 text-center text-slate-500 text-sm">
            Percakapan ini telah ditutup.
        </div>
    @endif
</div>
</div>

<script>
    // Scroll to bottom on load
    const container = document.getElementById('messages-container');
    if (container) {
        container.scrollTop = container.scrollHeight;
    }
</script>
@endsection