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
                <div>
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
                </div>

                {{-- Right Column: Content --}}
                <div class="lg:col-span-2 space-y-6">
                    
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

                </div>
            </div>

        </div>
    </main>
@endsection
