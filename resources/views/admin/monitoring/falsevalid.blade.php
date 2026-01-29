@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-6xl mx-auto">

            <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-semibold text-slate-900">Monitoring False Valid</h3>
                    <p class="text-slate-500 text-sm">Pantau validasi pertanyaan yang gagal dan upaya perbaikan otomatis.</p>
                </div>
                <div>
                    <a href="{{ route('admin.monitoring.index') }}" class="btn btn-sm btn-ghost">Kembali ke Monitoring</a>
                </div>
            </div>

            {{-- Stats Cards --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-4 rounded-lg border border-slate-100 shadow-sm">
                    <div class="text-slate-500 text-xs font-medium uppercase tracking-wider">Total Deteksi</div>
                    <div class="text-2xl font-bold text-slate-800">{{ $total }}</div>
                </div>
                <div class="bg-white p-4 rounded-lg border border-slate-100 shadow-sm">
                    <div class="text-slate-500 text-xs font-medium uppercase tracking-wider">Success Rate</div>
                    <div class="text-2xl font-bold {{ $successRate > 80 ? 'text-green-600' : ($successRate > 50 ? 'text-yellow-600' : 'text-red-600') }}">
                        {{ $successRate }}%
                    </div>
                </div>
                <div class="bg-white p-4 rounded-lg border border-slate-100 shadow-sm">
                    <div class="text-slate-500 text-xs font-medium uppercase tracking-wider">Repaired</div>
                    <div class="text-2xl font-bold text-green-600">{{ $repaired }}</div>
                </div>
                <div class="bg-white p-4 rounded-lg border border-slate-100 shadow-sm">
                    <div class="text-slate-500 text-xs font-medium uppercase tracking-wider">Failed</div>
                    <div class="text-2xl font-bold text-red-600">{{ $failed }}</div>
                </div>
            </div>

            <div class="overflow-x-auto bg-white border border-blue-100 rounded-lg shadow-sm">
                <table class="table w-full">
                    <thead class="bg-blue-50">
                        <tr>
                            <th>Waktu</th>
                            <th>Original Question</th>
                            <th>Violations</th>
                            <th>Repair Attempt</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($falseValids as $fv)
                            <tr>
                                <td class="text-xs whitespace-nowrap align-top">
                                    <div class="font-semibold">{{ $fv->created_at->format('d M H:i') }}</div>
                                    <div class="text-slate-400">{{ $fv->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="align-top max-w-xs">
                                    <div class="text-sm text-slate-700 italic">"{{ $fv->original_question }}"</div>
                                </td>
                                <td class="align-top">
                                    @if(is_array($fv->violations))
                                        <ul class="list-disc list-inside text-xs text-red-600">
                                            @foreach($fv->violations as $violation)
                                                <li>{{ $violation }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-xs text-red-600">{{ $fv->violations }}</span>
                                    @endif
                                </td>
                                <td class="align-top max-w-xs">
                                    @if($fv->repair_question)
                                        <div class="text-sm text-slate-700 font-medium">"{{ $fv->repair_question }}"</div>
                                    @else
                                        <span class="text-xs text-slate-400">- No repair -</span>
                                    @endif
                                </td>
                                <td class="align-top">
                                    @if ($fv->repair_passed)
                                        <span class="badge badge-success badge-sm">Fixed</span>
                                    @else
                                        <span class="badge badge-error badge-sm">Failed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-slate-400">Belum ada data false valid.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $falseValids->links() }}
            </div>
        </div>
    </main>
@endsection
