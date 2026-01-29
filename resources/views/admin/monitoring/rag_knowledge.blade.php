@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-6xl mx-auto">

            <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-semibold text-slate-900">Monitoring RAG Knowledge</h3>
                    <p class="text-slate-500 text-sm">Basis pengetahuan yang dipelajari sistem dari wawancara.</p>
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
                            <th>Proyek</th>
                            <th>Pertanyaan (Q)</th>
                            <th>Sumber</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($knowledge as $item)
                            <tr>
                                <td class="text-xs whitespace-nowrap align-top">
                                    <div class="font-semibold">{{ $item->created_at->format('d M H:i') }}</div>
                                    <div class="text-slate-400">{{ $item->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="align-top whitespace-nowrap">
                                    <div class="text-sm font-medium text-blue-600">{{ $item->project->name ?? '-' }}</div>
                                </td>
                                <td class="align-top max-w-xs">
                                    <div class="text-sm text-slate-700 font-medium">"{{ $item->question }}"</div>
                                </td>
                                <td class="align-top">
                                    <span class="badge badge-ghost badge-sm text-xs">{{ $item->source_type }}</span>
                                </td>
                                <td class="align-top">
                                    @if($item->is_valid)
                                        <span class="badge badge-success badge-sm text-white">Valid</span>
                                    @else
                                        <span class="badge badge-error badge-sm text-white">Invalid</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-slate-400">Belum ada knowledge yang terekam.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $knowledge->links() }}
            </div>
        </div>
    </main>
@endsection
