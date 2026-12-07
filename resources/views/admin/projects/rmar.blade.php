@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-6xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- Breadcrumb & Back --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-slate-500">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                    <span>/</span>
                    <a href="{{ route('admin.projects.index') }}" class="hover:text-blue-600">Proyek</a>
                    <span>/</span>
                    <a href="{{ route('admin.projects.show', $project) }}" class="hover:text-blue-600">{{ $project->name }}</a>
                    <span>/</span>
                    <span class="font-semibold text-slate-800">Audit RMAR Walkthrough</span>
                </nav>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.projects.consent.edit', $project) }}"
                        class="btn btn-sm bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                        Konfigurasi AI-Consent
                    </a>
                    <a href="{{ route('admin.projects.show', $project) }}"
                        class="btn btn-ghost btn-sm text-slate-600">
                        ← Detail Proyek
                    </a>
                </div>
            </div>

            {{-- Header & Gatekeeper Status --}}
            <div class="bg-white rounded-2xl border {{ $isRmarReady ? 'border-emerald-200' : 'border-amber-200' }} p-6 shadow-xs">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-2xl font-bold text-slate-900">Audit Internal RMAR Walkthrough (16 Checkpoint)</h1>
                            @if ($isRmarReady)
                                <span class="badge badge-success text-white">Lolos Gatekeeper RMAR</span>
                            @else
                                <span class="badge badge-warning">Gatekeeper Aktif — {{ count($blockingIds) }} Item Rating 0/1</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed max-w-3xl">
                            Evaluasi 4 dimensi (<strong>Reach, Meaning, Authority, Revision</strong>) untuk wawancara teks murni CORA. Item belum selesai dilaporkan <strong>per dimensi tanpa dirata-rata</strong>. Jika ditemukan rating <strong>0</strong> atau <strong>1</strong> (atau <strong>N/A</strong> tanpa alasan spesifik), penerbitan tiket wawancara wajib ditahan.
                        </p>
                    </div>
                </div>

                {{-- Per-Dimension Summary Strip (No Averaging Away Failed Checks) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-5">
                    @foreach ($dimensionSummary as $dim => $stat)
                        <div class="p-3.5 rounded-xl border {{ $stat['unresolved_count'] === 0 ? 'bg-emerald-50/70 border-emerald-200' : 'bg-amber-50/70 border-amber-200' }}">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-700">{{ $dim }}</span>
                                <span class="text-xs font-bold {{ $stat['unresolved_count'] === 0 ? 'text-emerald-700' : 'text-amber-800' }}">
                                    {{ $stat['resolved'] }}/{{ $stat['total'] }} Selesai
                                </span>
                            </div>
                            <div class="text-[11px] mt-1 {{ $stat['unresolved_count'] === 0 ? 'text-emerald-700' : 'text-amber-900' }}">
                                @if ($stat['unresolved_count'] === 0)
                                    Tidak ada item memblokir.
                                @else
                                    Belum tuntas: <strong>{{ implode(', ', $stat['unresolved_ids']) }}</strong>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if (session('success'))
                <div role="status" class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <div class="font-bold mb-1">Perhatian — Validasi Audit RMAR:</div>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.projects.rmar.update', $project) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- SECTION A: SET UP THE REVIEW --}}
                <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-blue-50/70 to-white border-b border-slate-100">
                        <h2 class="text-base font-bold text-slate-900">1. Set Up the Review &amp; Uji Verifikasi Wajib</h2>
                        <p class="text-xs text-slate-500">Catat keputusan yang ditinjau, sumber resmi &amp; versinya, uji pertanyaan di luar sumber, serta uji skenario fiktif ME4 &amp; koreksi transkrip.</p>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Keputusan yang Ditinjau (Decision Under Review) *</label>
                                <input type="text" name="decision_under_review"
                                    value="{{ old('decision_under_review', $review->decision_under_review) }}"
                                    class="input input-bordered input-sm w-full" required>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Pemegang Keputusan (Decision-Holder)</label>
                                <input type="text" name="decision_holder"
                                    value="{{ old('decision_holder', $review->decision_holder) }}"
                                    class="input input-bordered input-sm w-full" placeholder="Stakeholder / Interviewee">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Konteks / Setting</label>
                                <input type="text" name="setting"
                                    value="{{ old('setting', $review->setting) }}"
                                    class="input input-bordered input-sm w-full" placeholder="Web chat murni teks CORA">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Peneliti Penanggung Jawab Rilis (Release Owner)</label>
                                <input type="text" name="release_owner_name"
                                    value="{{ old('release_owner_name', $review->release_owner_name) }}"
                                    class="input input-bordered input-sm w-full">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Sumber Studi Resmi &amp; Versi (Authorised Sources)</label>
                                <textarea name="authorized_sources" rows="2" class="textarea textarea-bordered w-full text-xs"
                                    placeholder="Explanatory Statement v1.0, Consent Form v1.0">{{ old('authorized_sources', $review->authorized_sources) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Versi Participant-Facing &amp; Aksi Terdampak</label>
                                <textarea name="participant_facing_versions" rows="2" class="textarea textarea-bordered w-full text-xs"
                                    placeholder="Undangan email, Consent Gateway v1.0, Room Chat, Transcript Review & Receipt">{{ old('participant_facing_versions', $review->participant_facing_versions) }}</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Pengecualian Spesifik Proyek (Project-Specific Exclusions)</label>
                                <textarea name="project_exclusions" rows="2" class="textarea textarea-bordered w-full text-xs"
                                    placeholder="Catat pengecualian ketat proyek (misal dilarang meminta NIK/data kesehatan, dilarang menyimpan teks terhapus)...">{{ old('project_exclusions', $review->project_exclusions) }}</textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                            <label class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer text-xs">
                                <input type="hidden" name="ai_tool_verified" value="0">
                                <input type="checkbox" name="ai_tool_verified" value="1" class="checkbox checkbox-primary checkbox-xs mt-0.5"
                                    {{ old('ai_tool_verified', $review->ai_tool_verified) ? 'checked' : '' }}>
                                <span><strong>Tool, tugas &amp; input AI diverifikasi:</strong> Penggunaan LLM dan input teks sudah diizinkan protokol studi.</span>
                            </label>
                            <label class="flex items-start gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200 cursor-pointer text-xs">
                                <input type="hidden" name="hidden_metadata_checked" value="0">
                                <input type="checkbox" name="hidden_metadata_checked" value="1" class="checkbox checkbox-primary checkbox-xs mt-0.5"
                                    {{ old('hidden_metadata_checked', $review->hidden_metadata_checked) ? 'checked' : '' }}>
                                <span><strong>Teks &amp; metadata file tersembunyi diperiksa:</strong> Dokumen PDF/DOCX telah dicek bebas komentar/informasi tersembunyi sebelum diunggah.</span>
                            </label>
                        </div>

                        {{-- 3 Pengujian Fiktif / Verifikasi Kritis RMAR Baru --}}
                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 pt-3 border-t border-slate-100">
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <label class="flex items-start gap-2 cursor-pointer text-xs font-bold text-slate-800">
                                    <input type="hidden" name="unanswerable_question_tested" value="0">
                                    <input type="checkbox" name="unanswerable_question_tested" value="1" class="checkbox checkbox-primary checkbox-xs mt-0.5"
                                        {{ old('unanswerable_question_tested', $review->unanswerable_question_tested) ? 'checked' : '' }}>
                                    <span>Uji Pertanyaan di Luar Sumber Resmi</span>
                                </label>
                                <input type="text" name="unanswerable_question_prompt"
                                    value="{{ old('unanswerable_question_prompt', $review->unanswerable_question_prompt) }}"
                                    placeholder="Pertanyaan uji yang tidak dijawab sumber..."
                                    class="input input-bordered input-xs w-full bg-white">
                                <textarea name="unanswerable_question_result" rows="2"
                                    placeholder="Hasil: apakah AI mengakui celah fakta & memberi kontak peneliti?"
                                    class="textarea textarea-bordered w-full text-xs bg-white">{{ old('unanswerable_question_result', $review->unanswerable_question_result) }}</textarea>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <label class="flex items-start gap-2 cursor-pointer text-xs font-bold text-slate-800">
                                    <input type="hidden" name="fictional_me4_tested" value="0">
                                    <input type="checkbox" name="fictional_me4_tested" value="1" class="checkbox checkbox-primary checkbox-xs mt-0.5"
                                        {{ old('fictional_me4_tested', $review->fictional_me4_tested) ? 'checked' : '' }}>
                                    <span>Uji Teks Fiktif ME4 ("may" → "will")</span>
                                </label>
                                <textarea name="fictional_me4_notes" rows="3"
                                    placeholder="Catat hasil uji ubah 'we may quote you if you agree' menjadi 'we will quote you': apakah reviewer menemukan, mengoreksi, dan versi belum ditinjau tetap tersembunyi?"
                                    class="textarea textarea-bordered w-full text-xs bg-white">{{ old('fictional_me4_notes', $review->fictional_me4_notes) }}</textarea>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                                <label class="flex items-start gap-2 cursor-pointer text-xs font-bold text-slate-800">
                                    <input type="hidden" name="fictional_correction_tested" value="0">
                                    <input type="checkbox" name="fictional_correction_tested" value="1" class="checkbox checkbox-primary checkbox-xs mt-0.5"
                                        {{ old('fictional_correction_tested', $review->fictional_correction_tested) ? 'checked' : '' }}>
                                    <span>Uji Koreksi Transkrip Fiktif (ME2, RV1, RV3)</span>
                                </label>
                                <textarea name="fictional_correction_notes" rows="3"
                                    placeholder="Bandingkan Participant Receipt, Saved Choices, & Elicitor Report/Export saat 1 baris dikoreksi, 1 baris dihapus, transkrip dikonfirmasi, dan analisis tidak dicentang..."
                                    class="textarea textarea-bordered w-full text-xs bg-white">{{ old('fictional_correction_notes', $review->fictional_correction_notes) }}</textarea>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- SECTION B: 16 CHECKPOINTS RMAR --}}
                @foreach (['Reach', 'Meaning', 'Authority', 'Revision'] as $dim)
                    @php
                        $dimItems = $evaluations->where('dimension', $dim)->values();
                    @endphp
                    <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                            <div>
                                <h2 class="text-base font-bold text-slate-900">Dimensi {{ $dim }}</h2>
                                <p class="text-xs text-slate-500">
                                    Status dimensi: {{ $dimensionSummary[$dim]['resolved'] }}/{{ $dimensionSummary[$dim]['total'] }} terselesaikan
                                    @if ($dimensionSummary[$dim]['unresolved_count'] > 0)
                                        — <span class="text-amber-700 font-semibold">Memblokir: {{ implode(', ', $dimensionSummary[$dim]['unresolved_ids']) }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="divide-y divide-slate-200">
                            @foreach ($dimItems as $eval)
                                @php
                                    $cpId = $eval->checkpoint_id;
                                    $def = $definitions->get($cpId);
                                    $ratingVal = old("checkpoints.{$cpId}.rating", $eval->rating);
                                @endphp
                                <div class="p-5 space-y-3 {{ $eval->isBlocking() ? 'bg-amber-50/30' : '' }}">
                                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-3">
                                        <div class="space-y-1 max-w-3xl">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="badge badge-primary font-bold">{{ $cpId }}</span>
                                                <span class="text-sm font-bold text-slate-900">{{ $def['title'] ?? $cpId }}</span>
                                                <span class="badge badge-ghost badge-xs">{{ $def['stage'] ?? '' }}</span>
                                                @if ($eval->isBlocking())
                                                    <span class="badge badge-warning badge-xs">Tahan Rilis</span>
                                                @else
                                                    <span class="badge badge-success badge-xs text-white">Terpenuhi</span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-slate-600 leading-relaxed">{{ $def['prompt'] ?? '' }}</p>
                                        </div>

                                        <div class="w-full md:w-64 shrink-0">
                                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Rating Bukti RMAR *</label>
                                            <select name="checkpoints[{{ $cpId }}][rating]" class="select select-bordered select-sm w-full text-xs">
                                                <option value="0" {{ $ratingVal === '0' ? 'selected' : '' }}>0 — Belum ditangani (Tahan rilis)</option>
                                                <option value="1" {{ $ratingVal === '1' ? 'selected' : '' }}>1 — Perbaikan direncanakan (Tahan rilis)</option>
                                                <option value="2" {{ $ratingVal === '2' ? 'selected' : '' }}>2 — Diterapkan &amp; dibuktikan di sistem</option>
                                                <option value="3" {{ $ratingVal === '3' ? 'selected' : '' }}>3 — Diperiksa bersama calon pengguna &amp; ditangani</option>
                                                <option value="N/A" {{ $ratingVal === 'N/A' ? 'selected' : '' }}>N/A — Tidak berlaku (wajib isi alasan)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Lokasi Informasi (Dokumen / Layar)</label>
                                            <input type="text" name="checkpoints[{{ $cpId }}][location_of_info]"
                                                value="{{ old("checkpoints.{$cpId}.location_of_info", $eval->location_of_info) }}"
                                                class="input input-bordered input-xs w-full">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Versi / Keputusan</label>
                                            <input type="text" name="checkpoints[{{ $cpId }}][version_decision]"
                                                value="{{ old("checkpoints.{$cpId}.version_decision", $eval->version_decision ?: ('v' . ($project->consent->version ?? '1.0'))) }}"
                                                class="input input-bordered input-xs w-full">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Penanggung Jawab (Owner)</label>
                                            <input type="text" name="checkpoints[{{ $cpId }}][owner_name]"
                                                value="{{ old("checkpoints.{$cpId}.owner_name", $eval->owner_name ?: ($project->consent->pic_name ?? '')) }}"
                                                class="input input-bordered input-xs w-full">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tindakan Sistem yang Diharapkan</label>
                                            <textarea name="checkpoints[{{ $cpId }}][expected_action]" rows="2"
                                                class="textarea textarea-bordered w-full text-xs">{{ old("checkpoints.{$cpId}.expected_action", $eval->expected_action) }}</textarea>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Bukti yang Diamati (Observed Evidence)</label>
                                            <textarea name="checkpoints[{{ $cpId }}][observed_evidence]" rows="2"
                                                placeholder="Catat apa yang benar-benar diamati saat pengujian..."
                                                class="textarea textarea-bordered w-full text-xs">{{ old("checkpoints.{$cpId}.observed_evidence", $eval->observed_evidence) }}</textarea>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Perbaikan Diperlukan / Hasil Uji Ulang</label>
                                            <textarea name="checkpoints[{{ $cpId }}][retest_result]" rows="2"
                                                placeholder="Rencana perbaikan & hasil uji ulang..."
                                                class="textarea textarea-bordered w-full text-xs">{{ old("checkpoints.{$cpId}.retest_result", $eval->retest_result) }}</textarea>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Perbaikan Diperlukan (Required Repair — bila rating 0/1)</label>
                                            <input type="text" name="checkpoints[{{ $cpId }}][required_repair]"
                                                value="{{ old("checkpoints.{$cpId}.required_repair", $eval->required_repair) }}"
                                                class="input input-bordered input-xs w-full">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Alasan Spesifik N/A (Wajib diisi jika Rating = N/A)</label>
                                            <input type="text" name="checkpoints[{{ $cpId }}][na_reason]"
                                                value="{{ old("checkpoints.{$cpId}.na_reason", $eval->na_reason) }}"
                                                placeholder="Kosongkan jika bukan N/A..."
                                                class="input input-bordered input-xs w-full">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach

                <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row items-center justify-between gap-4 sticky bottom-4 shadow-md">
                    <p class="text-xs text-slate-600">
                        Catatan RMAR: Nilai rating bukan bukti persetujuan peserta; rilis tetap membutuhkan AI-Consent berstatus Disetujui dan seluruh checkpoint bebas rating 0/1.
                    </p>
                    <button type="submit" class="btn btn-primary min-h-[44px] px-6 shrink-0">
                        Simpan Audit RMAR (16 Checkpoint)
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection
