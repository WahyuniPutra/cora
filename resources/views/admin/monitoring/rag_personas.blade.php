@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-7xl mx-auto">

            <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-semibold text-slate-900">Monitoring RAG Personas</h3>
                    <p class="text-slate-500 text-sm">Daftar persona yang digunakan sebagai basis pengetahuan (Few-Shot).</p>
                </div>
                <div>
                    <a href="{{ route('admin.monitoring.index') }}" class="btn btn-sm btn-ghost">Kembali ke Monitoring</a>
                </div>
            </div>

            <div class="overflow-x-auto bg-white border border-blue-100 rounded-lg shadow-sm">
                <table class="table w-full">
                    <thead class="bg-blue-50">
                        <tr>
                            <th>Waktu</th>
                            <th>Domain / Role</th>
                            <th>Rating</th>
                            <th>PPS</th>
                            <th>Source</th>
                            <th>Preview Content (Narrative)</th>
                            <th>Tags</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($personas as $index => $item)
                            <tr class="hover">
                                <td class="text-xs whitespace-nowrap align-top">
                                    <div class="font-semibold">{{ $item->created_at->format('d M H:i') }}</div>
                                    <div class="text-slate-400">{{ $item->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="align-top">
                                    <div class="font-bold text-slate-800">{{ $item->domain }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->role }}</div>
                                </td>
                                <td class="align-top whitespace-nowrap">
                                    <div class="flex items-center text-yellow-500 text-sm">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $item->rating)
                                                ★
                                            @else
                                                <span class="text-slate-200">★</span>
                                            @endif
                                        @endfor
                                        <span class="ml-1 text-slate-500 text-xs">({{ $item->rating }})</span>
                                    </div>
                                </td>
                                <td class="align-top whitespace-nowrap">
                                    @php
                                        $ppsAverage = $item->ppsEvaluation?->overall_score;
                                    @endphp
                                    @if ($ppsAverage !== null)
                                        <div class="font-semibold text-slate-800">{{ number_format($ppsAverage, 2) }}/7</div>
                                        <div class="text-xs text-slate-400">Audit LLM otomatis</div>
                                    @else
                                        <div class="text-xs text-slate-400">Belum diaudit</div>
                                    @endif
                                </td>
                                <td class="align-top">
                                    @if ($item->source_type === 'seeder')
                                        <span class="badge badge-success badge-sm text-xs text-white">Seeder</span>
                                    @else
                                        <span class="badge badge-info badge-sm text-xs text-white">Learned</span>
                                    @endif
                                </td>
                                <td class="align-top max-w-md">
                                    @php
                                        $content = $item->content;
                                        // Ensure content is array (Eloquent cast should handle it, but double check)
                                        if (is_string($content)) {
                                            $content = json_decode($content, true);
                                        }
                                        $narrative = $content['json_schema']['result']['narative'] ?? '-';
                                    @endphp
                                    <div class="text-sm text-slate-600 line-clamp-3 italic">
                                        "{{ $narrative }}"
                                    </div>
                                </td>
                                <td class="align-top max-w-xs">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach (explode(',', $item->tags) as $tag)
                                            <span class="text-[10px] bg-slate-100 px-1 rounded border border-slate-200">
                                                {{ trim($tag) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="align-top">
                                    @if(Route::has('admin.monitoring.rag_personas.show'))
                                        <a href="{{ route('admin.monitoring.rag_personas.show', $item->id) }}" class="btn btn-sm btn-ghost text-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </a>
                                    @else
                                        <a href="/admin/monitoring/rag-personas/{{ $item->id }}" class="btn btn-sm btn-ghost text-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-8 text-slate-400">Belum ada persona yang terekam.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $personas->links() }}
            </div>
        </div>
    </main>
@endsection
