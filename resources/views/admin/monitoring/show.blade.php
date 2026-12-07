@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-slate-50 py-8">
        <div class="site-container max-w-5xl mx-auto px-4 space-y-6">

            <div class="flex items-center gap-4 flex-wrap">
                <a href="{{ route('admin.monitoring.index') }}" class="btn btn-sm btn-ghost">← Kembali</a>
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Laporan Elicitor &amp; Transkrip Wawancara</h3>
                    <div class="text-sm text-slate-500">
                        {{ $session->stakeholder->user->name }} @ {{ $session->project->name }}
                        • <span class="font-mono font-semibold text-slate-700">{{ $session->session_code }}</span>
                    </div>
                </div>
                <div class="ml-auto flex items-center gap-2 flex-wrap">
                    <a href="{{ route('admin.monitoring.export_session_transcript', $session->id) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-xs transition-colors">
                        Download Laporan Elicitor (PDF)
                    </a>
                    <a href="{{ route('admin.projects.analysis_export', $session->project_id) }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold shadow-xs transition-colors">
                        Analysis Export (JSON)
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div role="status" class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- ELICITOR REPORT: CONSENT SECTION (Permitted Uses, Exclusions, Questions Raised, Follow-up) --}}
            <section class="bg-white rounded-2xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50/70 to-white border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h4 class="text-base font-bold text-slate-900">Bagian Persetujuan (Elicitor Report — Consent Section)</h4>
                        <p class="text-xs text-slate-500">Menampilkan penggunaan yang diizinkan, pengecualian (tanpa menyalin teks yang dihapus), pertanyaan peserta, dan kesediaan wawancara lanjutan.</p>
                    </div>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-semibold">
                            Sesi: {{ str_replace('_', ' ', $consentSummary['session_state']) }}
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-semibold">
                            Transkrip: {{ str_replace('_', ' ', $consentSummary['transcript_state']) }} (v{{ $consentSummary['transcript_version'] }})
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg border font-semibold {{ $consentSummary['analysis_allowed'] ? 'bg-emerald-600 border-emerald-600 text-white' : 'bg-amber-50 border-amber-300 text-amber-900' }}">
                            Izin Data: {{ str_replace('_', ' ', $consentSummary['data_usage_state']) }}
                        </span>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Permitted Uses --}}
                    <div class="p-4 rounded-xl bg-emerald-50/60 border border-emerald-200 space-y-2">
                        <h5 class="text-xs font-bold uppercase tracking-wider text-emerald-800">Penggunaan yang Diizinkan (Permitted Uses)</h5>
                        @if (! empty($consentSummary['permitted_uses']))
                            <ul class="list-disc list-inside text-xs text-emerald-900 space-y-1">
                                @foreach ($consentSummary['permitted_uses'] as $use)
                                    <li>{{ $use }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-xs text-slate-600 italic">Tidak ada penggunaan riset yang diizinkan saat ini.</p>
                        @endif
                    </div>

                    {{-- Exclusions --}}
                    <div class="p-4 rounded-xl bg-amber-50/60 border border-amber-200 space-y-2">
                        <h5 class="text-xs font-bold uppercase tracking-wider text-amber-900">Pengecualian (Exclusions)</h5>
                        @if (! empty($consentSummary['exclusions']))
                            <ul class="list-disc list-inside text-xs text-amber-900 space-y-1">
                                @foreach ($consentSummary['exclusions'] as $ex)
                                    <li>{{ $ex }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-xs text-slate-600 italic">Tidak ada pengecualian tercatat.</p>
                        @endif
                    </div>

                    {{-- Follow-up Permission & Metadata --}}
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2 text-xs text-slate-700">
                        <h5 class="text-xs font-bold uppercase tracking-wider text-slate-700">Wawancara Lanjutan (Follow-up) &amp; Metadata</h5>
                        <div><strong>Kesediaan Follow-up:</strong> {{ $consentSummary['followup_label'] }}</div>
                        <div><strong>Versi Consent:</strong> v{{ $consentSummary['consent_version'] }} ({{ $consentSummary['consent_given_at'] ?: 'Belum diberikan' }})</div>
                        <div><strong>Statistik Review:</strong> {{ $consentSummary['corrected_count'] }} koreksi • {{ $consentSummary['redacted_count'] }} bagian direksi (dihapus) • {{ $consentSummary['skipped_count'] }} pertanyaan dilewati</div>
                        @if ($consentSummary['withdrawal_deadline_wib'])
                            <div><strong>Batas Penarikan Data:</strong> {{ $consentSummary['withdrawal_deadline_wib'] }}</div>
                        @endif
                    </div>

                    {{-- Questions Raised --}}
                    <div class="p-4 rounded-xl bg-blue-50/50 border border-blue-200 space-y-2">
                        <h5 class="text-xs font-bold uppercase tracking-wider text-blue-900">Pertanyaan yang Diajukan Peserta (Questions Raised)</h5>
                        @forelse ($consentSummary['questions_raised'] as $q)
                            <div class="p-3 rounded-lg bg-white border border-blue-100 text-xs space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="badge badge-xs badge-info badge-outline">{{ $q['stage'] }}</span>
                                    <span class="text-[10px] text-slate-400">{{ $q['created_at'] }}</span>
                                </div>
                                <p class="text-slate-800 font-medium">{{ $q['question'] }}</p>
                                @if ($q['admin_response'])
                                    <div class="p-2 rounded bg-emerald-50 text-emerald-900 text-[11px]">
                                        <strong>Jawaban Peneliti:</strong> {{ $q['admin_response'] }}
                                    </div>
                                @else
                                    <form action="{{ route('admin.monitoring.answer_question', [$session->id, $q['id']]) }}" method="POST" class="flex gap-1.5 pt-1">
                                        @csrf
                                        <input type="text" name="admin_response" required placeholder="Tulis jawaban peneliti..."
                                            class="input input-bordered input-xs flex-1">
                                        <button type="submit" class="btn btn-xs btn-primary">Jawab</button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-500 italic">Tidak ada pertanyaan consent yang diajukan peserta.</p>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- Transkrip Wawancara (Menghormati Isolasi Data & Redaksi) --}}
            <div class="bg-white rounded-2xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h4 class="text-base font-bold text-slate-900">Transkrip Wawancara (Tanpa Konten yang Direksi/Dihapus)</h4>
                    @if (! $consentSummary['analysis_allowed'])
                        <span class="badge badge-warning badge-sm">Dikecualikan dari Analisis &amp; Resume Proyek</span>
                    @endif
                </div>

                @if ($session->isWithdrawnOrDeleted())
                    <div class="p-8 text-center text-sm text-rose-700 bg-rose-50/40">
                        Data percakapan sesi ini berstatus <strong>{{ $session->data_usage_state }}</strong> dan telah dikecualikan/dihapus dari tampilan serta dataset riset.
                    </div>
                @elseif ($session->data_usage_state === \App\Models\InterviewSession::DATA_DECLINED)
                    <div class="p-8 text-center text-sm text-amber-800 bg-amber-50/40">
                        Peserta mengonfirmasi salinan pribadinya tetapi <strong>menolak izin analisis riset</strong>. Transkrip dikecualikan dari analisis, ekspor, dan ringkasan proyek.
                    </div>
                @else
                    <div class="p-6 space-y-6 bg-slate-50/50 max-h-[600px] overflow-y-auto">
                        @forelse($visibleMessages as $message)
                            <div class="flex {{ $message->sender === 'agent' ? 'justify-start' : 'justify-end' }}">
                                <div class="max-w-[80%] {{ $message->sender === 'agent' ? 'bg-white border border-slate-200 text-slate-800' : 'bg-blue-600 text-white' }} rounded-2xl px-4 py-3 shadow-sm">
                                    <div class="text-xs opacity-75 mb-1 flex items-center gap-2 {{ $message->sender === 'agent' ? 'justify-start' : 'justify-end' }}">
                                        <span>{{ $message->sender === 'agent' ? 'AI Assistant' : 'Stakeholder' }} • {{ $message->created_at->format('H:i') }}</span>
                                        @if ($message->corrected_content !== null)
                                            <span class="badge badge-xs badge-info">Dikoreksi Peserta</span>
                                        @endif
                                        @if ($message->is_skipped)
                                            <span class="badge badge-xs badge-ghost">Dilewati</span>
                                        @endif
                                    </div>
                                    <div class="prose prose-sm max-w-none {{ $message->sender === 'agent' ? '' : 'text-white' }}">
                                        {!! \Illuminate\Support\Str::markdown((string) $message->effectiveContent()) !!}
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-slate-400 py-10">Belum ada pesan yang tersedia untuk ditampilkan.</div>
                        @endforelse
                    </div>
                @endif
            </div>

        </div>
    </main>
@endsection
