@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-slate-50 py-8">
        <div class="site-container max-w-4xl mx-auto">

            <div class="flex items-center gap-4 mb-6 flex-wrap">
                <a href="{{ route('admin.monitoring.index') }}" class="btn btn-sm btn-ghost">← Kembali</a>
                <div>
                    <h3 class="text-xl font-bold">Transkrip Wawancara</h3>
                    <div class="text-sm text-slate-500">
                        {{ $session->stakeholder->user->name }} @ {{ $session->project->name }}
                    </div>
                </div>
                <div class="ml-auto">
                    <a href="{{ route('admin.monitoring.export_session_transcript', $session->id) }}" class="btn btn-sm btn-primary text-white mr-2">
                        Download PDF
                    </a>
                    @if($session->status === 'ongoing')
                        <span class="badge badge-warning">Live / Berlangsung</span>
                    @else
                        <span class="badge badge-success">Selesai</span>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 space-y-6 bg-slate-50/50 h-[600px] overflow-y-auto">
                    @forelse($session->messages as $message)
                        <div class="flex {{ $message->sender === 'agent' ? 'justify-start' : 'justify-end' }}">
                            <div class="max-w-[80%] {{ $message->sender === 'agent' ? 'bg-white border border-slate-200 text-slate-800' : 'bg-blue-600 text-white' }} rounded-2xl px-4 py-3 shadow-sm">
                                <div class="text-xs opacity-50 mb-1 {{ $message->sender === 'agent' ? 'text-left' : 'text-right' }}">
                                    {{ $message->sender === 'agent' ? 'AI Assistant' : 'Stakeholder' }} • {{ $message->created_at->format('H:i') }}
                                </div>
                                <div class="prose prose-sm max-w-none {{ $message->sender === 'agent' ? '' : 'text-white' }}">
                                    {!! \Illuminate\Support\Str::markdown($message->content) !!}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-slate-400 py-10">Belum ada pesan dalam sesi ini.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>
@endsection
