@extends('layouts.public')

@section('content')
    @php
        $content = $persona->content;
        if (is_string($content)) {
            $content = json_decode($content, true);
        }
        $result = $content['json_schema']['result'] ?? [];
        $internal = $result['internal_layer'] ?? [];
        $external = $result['external_layer'] ?? [];

        if (empty($internal) && (isset($result['full_name']) || isset($result['demographics']))) {
            $internal = [
                'full_name' => $result['full_name'] ?? null,
                'demographics' => $result['demographics'] ?? [],
            ];
        }

        $scientific = $external['scientific_struct'] ?? ($result['scientific_struct'] ?? []);
        $goals = $external['goals'] ?? ($scientific['cognitive_empathy']['goals'] ?? []);
        $painPoints = $external['pain_points'] ?? ($scientific['affective_empathy']['pain_points'] ?? []);
        $fears = $scientific['affective_empathy']['fears'] ?? [];
        $motivations = $scientific['affective_empathy']['motivations'] ?? [];

        if (empty($motivations) && !empty($external['motivation'])) {
            $motivations = is_array($external['motivation']) ? $external['motivation'] : [$external['motivation']];
        }

        $ppsEvaluation = $persona->ppsEvaluation;
        $ppsRawResult = $ppsEvaluation->raw_result ?? [];
        $ppsAdaptationNote = $ppsRawResult['adaptation_note'] ?? null;
        $ppsPassedThreshold = $ppsRawResult['passed_threshold'] ?? null;
        $ppsPassingThreshold = $ppsRawResult['passing_threshold'] ?? 5.5;
        $ppsRepairAttempts = $ppsRawResult['repair_attempts'] ?? 0;
    @endphp

    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-5xl mx-auto">

            {{-- Breadcrumbs / Header --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <div class="text-sm breadcrumbs text-slate-500 mb-2">
                        <ul>
                            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            @php
                                $ragPersonasUrl = \Illuminate\Support\Facades\Route::has('admin.monitoring.rag_personas')
                                    ? route('admin.monitoring.rag_personas')
                                    : url('/admin/monitoring/rag-personas');
                            @endphp
                            <li><a href="{{ $ragPersonasUrl }}">Monitoring RAG Personas</a></li>
                            <li class="font-bold text-primary">Detail Persona</li>
                        </ul>
                    </div>
                    <h1 class="text-3xl font-bold text-slate-900">Detail Persona</h1>
                    <p class="text-slate-500 mt-1">Informasi lengkap mengenai persona yang tersimpan.</p>
                </div>
                <div class="flex items-center gap-2">
                    @if (\Illuminate\Support\Facades\Route::has('admin.monitoring.rag_personas.download_pdf'))
                        <a href="{{ route('admin.monitoring.rag_personas.download_pdf', $persona->id) }}" class="btn btn-primary btn-sm text-white normal-case">
                            Download PDF
                        </a>
                    @else
                        <a href="{{ url('/admin/monitoring/rag-personas/' . $persona->id . '/download-pdf') }}" class="btn btn-primary btn-sm text-white normal-case">
                            Download PDF
                        </a>
                    @endif
                    <a href="{{ $ragPersonasUrl }}" class="btn btn-outline btn-sm normal-case">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                        Kembali
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                {{-- Left Column: Metadata --}}
                <div class="lg:col-span-1 space-y-6">
                    {{-- Status Card --}}
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <h3 class="font-bold text-slate-800 border-b pb-3 mb-4">Metadata</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Waktu Dibuat</label>
                                <div class="text-slate-800">{{ $persona->created_at->format('d M Y, H:i') }}</div>
                                <div class="text-xs text-slate-400">{{ $persona->created_at->diffForHumans() }}</div>
                            </div>

                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Domain</label>
                                <div class="font-semibold text-primary">{{ $persona->domain }}</div>
                            </div>

                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Role</label>
                                <div class="text-slate-800">{{ $persona->role }}</div>
                            </div>

                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Sumber</label>
                                <div class="mt-1">
                                    @if ($persona->source_type === 'seeder')
                                        <span class="badge badge-success badge-sm text-white">Seeder</span>
                                    @else
                                        <span class="badge badge-info badge-sm text-white">Learned</span>
                                    @endif
                                </div>
                            </div>

                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Rating Kualitas</label>
                                <div class="flex items-center text-yellow-500 mt-1">
                                    @for ($i = 1; $i <= 10; $i++)
                                        @if ($i <= $persona->rating)
                                            ★
                                        @else
                                            <span class="text-slate-200">★</span>
                                        @endif
                                    @endfor
                                    <span class="ml-2 text-slate-600 font-bold">({{ $persona->rating }}/10)</span>
                                </div>
                            </div>

                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Skor PPS Otomatis</label>
                                <div class="text-slate-800 font-semibold">
                                    {{ $ppsSummary['overall_average'] !== null ? number_format($ppsSummary['overall_average'], 2) . '/7' : '-' }}
                                </div>
                                <div class="text-xs text-slate-400">Audit LLM berbasis PPS text-only adapted</div>
                            </div>

                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Tags</label>
                                <div class="flex flex-wrap gap-2 mt-2">
                                    @foreach (explode(',', $persona->tags) as $tag)
                                        <span class="badge badge-ghost badge-sm border border-slate-200">{{ trim($tag) }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Demographics Card --}}
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <h3 class="font-bold text-slate-800 border-b pb-3 mb-4">Demographics</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Full Name</label>
                                <div class="text-slate-800 font-medium">{{ $internal['full_name'] ?? '-' }}</div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Age</label>
                                <div class="text-slate-800">{{ $internal['demographics']['age'] ?? '-' }} Tahun</div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Education</label>
                                <div class="text-slate-800">{{ $internal['demographics']['education'] ?? '-' }}</div>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-500 uppercase">Occupation</label>
                                <div class="text-slate-800">{{ $internal['demographics']['occupation'] ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <h3 class="font-bold text-slate-800 border-b pb-3 mb-4">Ringkasan PPS</h3>

                        @if ($ppsSummary['count'] > 0)
                            <div class="space-y-3">
                                @foreach ($ppsSummary['construct_averages'] as $construct)
                                    <div>
                                        <div class="flex items-center justify-between text-sm mb-1">
                                            <span class="font-medium text-slate-700">{{ $construct['label'] }}</span>
                                            <span class="text-slate-500">{{ $construct['average'] !== null ? number_format($construct['average'], 2) . '/7' : '-' }}</span>
                                        </div>
                                        <progress class="progress progress-primary w-full" value="{{ $construct['average'] ?? 0 }}" max="7"></progress>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-slate-500">Belum ada hasil audit PPS otomatis untuk persona ini.</p>
                        @endif
                    </div>
                </div>

                {{-- Right Column: Content --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3 mb-4">
                            <div>
                                <h3 class="font-bold text-slate-800 text-lg">Audit PPS Otomatis</h3>
                                <p class="text-sm text-slate-500 mt-1">
                                    Persona ini dinilai otomatis oleh LLM menggunakan item Persona Perception Scale (PPS) dari Salminen et al. (2020), lalu skornya dipakai sebagai dasar evaluasi kualitas persona pada sistem.
                                </p>
                            </div>
                            <div class="text-xs text-slate-500 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                                1 = Sangat Tidak Setuju, 7 = Sangat Setuju
                            </div>
                        </div>

                        @if ($ppsEvaluation)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                                    <div class="text-xs font-semibold text-slate-500 uppercase">Mode Evaluasi</div>
                                    <div class="text-slate-800 font-semibold mt-1">{{ $ppsEvaluation->evaluation_mode === 'llm_auto' ? 'LLM Otomatis' : ($ppsEvaluation->evaluation_mode ?? '-') }}</div>
                                </div>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                                    <div class="text-xs font-semibold text-slate-500 uppercase">Model</div>
                                    <div class="text-slate-800 font-semibold mt-1">{{ $ppsEvaluation->llm_model ?? '-' }}</div>
                                </div>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 md:col-span-2">
                                    <div class="text-xs font-semibold text-slate-500 uppercase">Konteks Tugas</div>
                                    <div class="text-slate-700 mt-1">{{ $ppsEvaluation->task_context ?? '-' }}</div>
                                </div>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                                    <div class="text-xs font-semibold text-slate-500 uppercase">Status Kelayakan</div>
                                    <div class="mt-1">
                                        @if ($ppsPassedThreshold === true)
                                            <span class="badge badge-success">Layak</span>
                                        @elseif ($ppsPassedThreshold === false)
                                            <span class="badge badge-warning">Perlu Revisi</span>
                                        @else
                                            <span class="badge badge-ghost">Belum diketahui</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-400 mt-2">Ambang {{ number_format((float) $ppsPassingThreshold, 1) }}/7</div>
                                </div>
                                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">
                                    <div class="text-xs font-semibold text-slate-500 uppercase">Percobaan Self-Repair</div>
                                    <div class="text-slate-800 font-semibold mt-1">{{ $ppsRepairAttempts }}</div>
                                </div>
                            </div>

                            @if ($ppsAdaptationNote)
                                <div class="alert border border-amber-200 bg-amber-50 text-amber-900 mb-4">
                                    <span class="text-sm">{{ $ppsAdaptationNote }}</span>
                                </div>
                            @endif

                            <div class="bg-blue-50/60 border border-blue-100 rounded-xl p-4">
                                <div class="text-xs font-semibold text-slate-500 uppercase mb-2">Alasan Audit LLM</div>
                                <p class="text-sm text-slate-700 leading-relaxed">{{ $ppsEvaluation->notes ?? 'Tidak ada reasoning audit.' }}</p>
                            </div>
                        @else
                            <p class="text-sm text-slate-500">Belum ada audit PPS otomatis yang tersimpan untuk persona ini.</p>
                        @endif
                    </div>
                    
                    {{-- Narrative --}}
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 relative overflow-hidden">
                        <div class="absolute top-0 left-0 w-1 h-full bg-primary"></div>
                        <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Narrative
                        </h3>
                        <div class="prose prose-sm max-w-none text-slate-600 italic bg-slate-50 p-4 rounded-lg border border-slate-100">
                            "{{ $result['narative'] ?? 'Tidak ada narasi.' }}"
                        </div>
                    </div>

                    {{-- Quote --}}
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                            Direct Quote
                        </h3>
                        <blockquote class="text-lg font-serif text-slate-700 border-l-4 border-orange-400 pl-4 py-2 italic bg-orange-50/50 rounded-r-lg">
                            &ldquo;{{ $result['quote'] ?? '-' }}&rdquo;
                        </blockquote>
                    </div>

                    {{-- Scientific Structure (Key Points) --}}
                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Scientific Structure (Empathy Map)
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Cognitive Empathy --}}
                            <div>
                                <h4 class="font-semibold text-slate-700 mb-2 border-b border-slate-100 pb-1">Cognitive Empathy (Logika)</h4>
                                <div class="space-y-3">
                                    <div>
                                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Mental Model</span>
                                        <p class="text-sm text-slate-600 mt-1 bg-slate-50 p-2 rounded border border-slate-100">
                                            {{ $scientific['cognitive_empathy']['mental_model'] ?? '-' }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Goals</span>
                                        <ul class="list-disc list-inside text-sm text-slate-600 mt-1 pl-2">
                                            @forelse ($goals ?? [] as $goal)
                                                <li>{{ $goal }}</li>
                                            @empty
                                                <li class="italic text-slate-400">-</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            {{-- Affective Empathy --}}
                            <div>
                                <h4 class="font-semibold text-slate-700 mb-2 border-b border-slate-100 pb-1">Affective Empathy (Emosi)</h4>
                                <div class="space-y-3">
                                    <div>
                                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pain Points</span>
                                        <ul class="list-disc list-inside text-sm text-red-600 mt-1 pl-2">
                                            @forelse ($painPoints ?? [] as $point)
                                                <li>{{ $point }}</li>
                                            @empty
                                                <li class="italic text-slate-400">-</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Fears</span>
                                        <ul class="list-disc list-inside text-sm text-orange-600 mt-1 pl-2">
                                            @forelse ($fears ?? [] as $fear)
                                                <li>{{ $fear }}</li>
                                            @empty
                                                <li class="italic text-slate-400">-</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Motivations</span>
                                        <ul class="list-disc list-inside text-sm text-blue-600 mt-1 pl-2">
                                            @forelse ($motivations ?? [] as $motivation)
                                                <li>{{ $motivation }}</li>
                                            @empty
                                                <li class="italic text-slate-400">-</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Legacy Fallback (Hidden if Scientific exists) --}}
                        @if(empty($scientific))
                            <div class="mt-4 pt-4 border-t border-slate-100">
                                <h4 class="font-semibold text-slate-700 mb-2">Legacy Key Points</h4>
                                <ul class="space-y-2">
                                    @forelse ($result['bullets'] ?? [] as $bullet)
                                        <li class="flex items-start gap-3 p-2 rounded hover:bg-slate-50">
                                            <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-slate-400 flex-shrink-0"></span>
                                            <span class="text-slate-600 text-sm">{{ $bullet }}</span>
                                        </li>
                                    @empty
                                        <li class="text-slate-400 italic text-sm">Tidak ada data legacy.</li>
                                    @endforelse
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
                        <h3 class="font-bold text-slate-800 text-lg mb-4">Respons Item PPS Otomatis</h3>

                        @if ($ppsEvaluation)
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
                                @foreach ($ppsConstructs as $constructKey => $construct)
                                    <div class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-3">
                                        <div class="text-xs font-semibold text-slate-500 uppercase">{{ $construct['label'] }}</div>
                                        <div class="text-base font-bold text-primary mt-1">
                                            {{ isset($ppsEvaluation->construct_scores[$constructKey]['average']) ? number_format((float) $ppsEvaluation->construct_scores[$constructKey]['average'], 2) . '/7' : '-' }}
                                        </div>
                                        <div class="text-[11px] text-slate-400 mt-1">
                                            {{ $ppsEvaluation->construct_scores[$constructKey]['applicable_item_count'] ?? 0 }}/{{ $ppsEvaluation->construct_scores[$constructKey]['total_item_count'] ?? count($construct['items']) }} item
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="space-y-3">
                                @foreach ($ppsConstructs as $constructKey => $construct)
                                    <details class="group border border-slate-200 rounded-xl bg-slate-50/60" @if ($loop->first) open @endif>
                                        <summary class="list-none cursor-pointer px-4 py-3">
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <h4 class="font-semibold text-slate-800">{{ $construct['label'] }}</h4>
                                                    <p class="text-sm text-slate-500">{{ $construct['definition'] }}</p>
                                                </div>
                                                <div class="flex items-center gap-2 shrink-0">
                                                    <span class="badge badge-outline badge-primary">
                                                        {{ isset($ppsEvaluation->construct_scores[$constructKey]['average']) ? number_format((float) $ppsEvaluation->construct_scores[$constructKey]['average'], 2) . '/7' : '-' }}
                                                    </span>
                                                    <span class="text-slate-400 text-xs transition-transform group-open:rotate-180">▼</span>
                                                </div>
                                            </div>
                                        </summary>

                                        <div class="px-4 pb-4">
                                            <div class="grid grid-cols-1 xl:grid-cols-2 gap-2">
                                                @foreach ($construct['items'] as $itemKey => $itemLabel)
                                                    @php
                                                        $itemValue = $ppsEvaluation->responses[$itemKey] ?? null;
                                                        $isNotApplicable = $itemValue === null;
                                                    @endphp
                                                    <div class="flex items-start justify-between gap-3 bg-white rounded-lg px-3 py-2 border border-slate-200 min-h-[68px]">
                                                        <div class="text-sm text-slate-700 leading-relaxed">{{ $itemLabel }}</div>
                                                        @if ($isNotApplicable)
                                                            <div class="badge badge-warning badge-outline shrink-0">
                                                                N/A
                                                            </div>
                                                        @else
                                                            <div class="badge badge-primary badge-outline shrink-0">
                                                                {{ $itemValue }}/7
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </details>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-slate-500">Belum ada respons item PPS otomatis yang tersimpan.</p>
                        @endif
                    </div>

                </div>
            </div>

        </div>
    </main>
@endsection
