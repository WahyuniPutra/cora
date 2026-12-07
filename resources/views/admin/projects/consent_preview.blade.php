@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-5xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- Breadcrumb & Back --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-500">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('admin.projects.show', $project) }}" class="hover:text-blue-600">{{ $project->name }}</a>
                    <span>/</span>
                    <a href="{{ route('admin.projects.consent.edit', $project) }}" class="hover:text-blue-600">AI-Consent</a>
                    <span>/</span>
                    <span class="font-semibold text-slate-800">Preview &amp; Review ME4</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.projects.consent.edit', $project) }}"
                        class="btn btn-sm bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        ← Kembali ke Editor Consent
                    </a>
                    @if ($consent->isComplete() && count($conflictWarnings) === 0 && ! $consent->isApproved())
                        <form action="{{ route('admin.projects.consent.approve', $project) }}" method="POST"
                            onsubmit="return confirm(@js(__('Tanda tangani (sign off) dan publikasikan teks persis versi :version ini ke stakeholder?', ['version' => $consent->version])));">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success text-white">
                                ✓ Setujui &amp; Publikasikan (Sign-off ME4)
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Header --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-xl font-bold text-slate-900">Preview Tampilan Stakeholder &amp; Review Per Bagian (ME4)</h1>
                            @if ($consent->isApproved())
                                <span class="badge badge-success text-white">Dipublikasikan (v{{ $consent->version }})</span>
                            @else
                                <span class="badge badge-warning">Draft — Tersembunyi dari Stakeholder (v{{ $consent->version }})</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Periksa teks persis (<em>exact wording</em>) yang akan dilihat stakeholder sebelum rilis. Anda dapat mengoreksi redaksi, menyetujui atau menolak setiap bagian (<em>passage-by-passage</em>), lalu menandatangani rilis. Versi draft yang belum ditandatangani tetap tersembunyi dari stakeholder.
                        </p>
                    </div>
                    <div class="text-xs text-slate-500 bg-slate-50 px-4 py-2.5 rounded-xl border border-slate-200 shrink-0">
                        <div><strong>Versi Draft:</strong> {{ $consent->draft_version ?: ('v' . $consent->version) }}</div>
                        <div><strong>Versi Aktif Stakeholder:</strong> {{ $publishedSnapshot['version'] ?? 'Belum ada (ditahan)' }}</div>
                    </div>
                </div>
            </div>

            @if (session('success'))
                <div role="status" class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (count($conflictWarnings) > 0)
                <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1">
                    <div class="font-bold">Konflik / Pemblokir Sign-off:</div>
                    <ul class="list-disc list-inside">
                        @foreach ($conflictWarnings as $w)
                            <li>{{ $w }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (count($advisoryWarnings) > 0)
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-1">
                    <div class="font-bold">Catatan Peninjauan ME3/ME4:</div>
                    <ul class="list-disc list-inside">
                        @foreach ($advisoryWarnings as $a)
                            <li>{{ $a }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Blok Transparansi "Show who checked it" (ME4) --}}
            <section class="bg-blue-50/80 border border-blue-200 rounded-2xl p-5 space-y-2">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-sm font-bold text-blue-900">Blok Transparansi yang Akan Dilihat Stakeholder ("Show who checked it")</h2>
                    <span class="badge badge-info badge-outline text-xs">ME4 Provenance</span>
                </div>
                <p class="text-sm text-slate-800 leading-relaxed bg-white p-4 rounded-xl border border-blue-100">
                    {{ $whoCheckedIt['statement'] }}
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs text-slate-600 pt-1">
                    <div><strong>Sumber Resmi:</strong> {{ $whoCheckedIt['sources_label'] }}</div>
                    <div><strong>Tool &amp; Model AI:</strong> {{ $whoCheckedIt['ai_tool'] }} ({{ $whoCheckedIt['ai_model'] }})</div>
                    <div><strong>Pemeriksa &amp; Kontak:</strong> {{ $whoCheckedIt['reviewer_name'] }} ({{ $whoCheckedIt['reviewer_contact'] ?: '-' }})</div>
                </div>
            </section>

            {{-- Form Passage-by-Passage Review & Direct Wording Correction --}}
            <form action="{{ route('admin.projects.consent.review_passages', $project) }}" method="POST" class="space-y-5">
                @csrf

                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
                        <h2 class="text-base font-bold text-slate-900">1. Koreksi Langsung Redaksi Utama yang Dilihat Stakeholder</h2>
                        <p class="text-xs text-slate-500">Perbaiki ketidaksesuaian makna (mis. ubah "we will quote you" menjadi "we may quote you if you agree").</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label for="preview_opening_notice" class="block text-sm font-semibold text-slate-700 mb-1">
                                Teks Pembuka Persis untuk Stakeholder
                            </label>
                            <textarea id="preview_opening_notice" name="stakeholder_opening_notice" rows="4"
                                class="textarea textarea-bordered w-full text-sm">{{ old('stakeholder_opening_notice', $consent->stakeholder_opening_notice ?: $consent->simplified_summary) }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="preview_quotes_desc" class="block text-sm font-semibold text-slate-700 mb-1">
                                    Redaksi Opsi Kutipan Anonim
                                </label>
                                <textarea id="preview_quotes_desc" name="quotes_option_desc" rows="2"
                                    class="textarea textarea-bordered w-full text-sm">{{ old('quotes_option_desc', $consent->quotes_option_desc) }}</textarea>
                            </div>
                            <div>
                                <label for="preview_reuse_desc" class="block text-sm font-semibold text-slate-700 mb-1">
                                    Redaksi Opsi Penggunaan Ulang Riset
                                </label>
                                <textarea id="preview_reuse_desc" name="reuse_option_desc" rows="2"
                                    class="textarea textarea-bordered w-full text-sm">{{ old('reuse_option_desc', $consent->reuse_option_desc) }}</textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="preview_reviewer_name" class="block text-sm font-semibold text-slate-700 mb-1">
                                    Nama Peneliti Pemeriksa (ME4)
                                </label>
                                <input id="preview_reviewer_name" type="text" name="reviewer_name"
                                    value="{{ old('reviewer_name', $consent->reviewer_name ?: $consent->pic_name) }}"
                                    class="input input-bordered w-full text-sm">
                            </div>
                            <div>
                                <label for="preview_reviewer_contact" class="block text-sm font-semibold text-slate-700 mb-1">
                                    Kontak Aktif Pemeriksa
                                </label>
                                <input id="preview_reviewer_contact" type="text" name="reviewer_contact"
                                    value="{{ old('reviewer_contact', $consent->reviewer_contact ?: trim(($consent->pic_email ?? '') . ($consent->pic_phone ? ' / ' . $consent->pic_phone : ''))) }}"
                                    class="input input-bordered w-full text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Review Per Bagian (Passage-by-Passage) --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
                        <h2 class="text-base font-bold text-slate-900">2. Keputusan Peninjauan Per Bagian (Passage-by-Passage)</h2>
                        <p class="text-xs text-slate-500">Tandai setiap bagian sebagai Disetujui, Diedit, atau Ditolak (bagian berstatus Ditolak akan menahan rilis).</p>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @php $savedReviews = $consent->passage_reviews ?? []; @endphp
                        @foreach ($passages as $passage)
                            @php
                                $key = $passage['key'];
                                $currentStatus = old("passage_reviews.{$key}.status", $savedReviews[$key]['status'] ?? 'approved');
                                $currentNotes = old("passage_reviews.{$key}.notes", $savedReviews[$key]['notes'] ?? '');
                            @endphp
                            <div class="p-6 space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <h3 class="text-sm font-bold text-slate-900">{{ $passage['label'] }}</h3>
                                    <div class="flex items-center gap-2">
                                        <select name="passage_reviews[{{ $key }}][status]" class="select select-bordered select-sm text-xs">
                                            <option value="approved" {{ $currentStatus === 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                                            <option value="edited" {{ $currentStatus === 'edited' ? 'selected' : '' }}>Diedit / Dikoreksi (Edited)</option>
                                            <option value="rejected" {{ $currentStatus === 'rejected' ? 'selected' : '' }}>Ditolak / Tahan (Rejected)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 whitespace-pre-line leading-relaxed">
                                    {{ $passage['text'] }}
                                </div>
                                <div>
                                    <input type="text" name="passage_reviews[{{ $key }}][notes]"
                                        value="{{ $currentNotes }}"
                                        placeholder="Catatan koreksi/verifikasi untuk bagian ini (opsional)..."
                                        class="input input-bordered input-sm w-full text-xs">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="w-full sm:w-2/3">
                        <label for="review_decision_notes" class="block text-xs font-semibold text-slate-600 mb-1">Catatan Keputusan Review ME4</label>
                        <input id="review_decision_notes" type="text" name="review_decision_notes"
                            value="{{ old('review_decision_notes', $consent->review_decision_notes) }}"
                            placeholder="Ringkasan perubahan/verifikasi terhadap dokumen sumber..."
                            class="input input-bordered input-sm w-full text-xs">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm min-h-[42px] px-5 shrink-0">
                        Simpan Review &amp; Koreksi ME4 (Draft)
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection
