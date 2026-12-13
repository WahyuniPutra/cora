@extends('layouts.public')

@section('content')
<main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
  <div class="site-container max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
      <div>
        <h3 class="text-2xl font-semibold text-slate-900">Resume Project: <span class="text-blue-600">{{ $project->name }}</span></h3>
        @if (!empty($project->description))
          <p class="text-sm text-slate-500 mt-2 max-w-3xl">{{ $project->description }}</p>
        @endif
      </div>
      <div class="flex items-center gap-2">
        <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost btn-sm flex items-center gap-2">
          <svg aria-hidden="true" class="w-4 h-4 -ml-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
          Kembali
        </a>
        @if($latestSummary)
          <a href="{{ route('admin.projects.resume.download_pdf', $project->id) }}" class="btn btn-primary btn-sm text-white">
            Download PDF
          </a>
        @endif
      </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
      <div class="alert alert-success mb-4">
        <div class="flex items-start gap-3">
          {{-- Heroicon: CheckCircle --}}
          <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2l4-4m1 8a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div class="prose-sm">{{ session('success') }}</div>
        </div>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-error mb-4">
        <div class="flex items-start gap-3">
          {{-- Heroicon: XCircle --}}
          <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M21 12A9 9 0 1112 3a9 9 0 019 9z" />
          </svg>
          <div class="prose-sm">{{ session('error') }}</div>
        </div>
      </div>
    @endif

    {{-- Ringkasan Sumber Data yang Memenuhi Syarat AI-Consent --}}
    @if(isset($resumeStats))
      <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 mb-5 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
          <div>
            <div class="text-sm font-semibold text-slate-900">Sumber Data Resume Proyek (Terfilter AI-Consent)</div>
            <p class="text-xs text-slate-500 mt-0.5">
              Resume otomatis menggabungkan sesi yang terkonfirmasi &amp; diizinkan untuk analisis, baik dari ringkasan percakapan maupun langsung dari transkrip jawaban (termasuk wawancara berhenti awal, waktu habis, atau pasca koreksi/redaksi).
            </p>
          </div>
          <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ ($resumeStats['eligible_count'] ?? 0) > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }} whitespace-nowrap self-start">
            {{ $resumeStats['eligible_count'] ?? 0 }} / {{ $resumeStats['total_sessions'] ?? 0 }} Sesi Siap Digabung
          </span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
          <div class="rounded-lg bg-blue-50/70 border border-blue-100 p-2.5">
            <div class="text-slate-500">Ringkasan + Jawaban</div>
            <div class="text-base font-bold text-blue-700 mt-0.5">{{ $resumeStats['summary_and_answers_count'] ?? 0 }}</div>
          </div>
          <div class="rounded-lg bg-indigo-50/70 border border-indigo-100 p-2.5">
            <div class="text-slate-500">Jawaban Langsung</div>
            <div class="text-base font-bold text-indigo-700 mt-0.5">{{ $resumeStats['direct_answers_count'] ?? 0 }}</div>
          </div>
          <div class="rounded-lg bg-slate-50 border border-slate-200 p-2.5">
            <div class="text-slate-500">Dikecualikan (Izin/Hold)</div>
            <div class="text-base font-bold text-slate-700 mt-0.5">{{ $resumeStats['excluded_consent_count'] ?? 0 }}</div>
          </div>
          <div class="rounded-lg bg-slate-50 border border-slate-200 p-2.5">
            <div class="text-slate-500">Tanpa Jawaban Tersisa</div>
            <div class="text-base font-bold text-slate-700 mt-0.5">{{ $resumeStats['excluded_no_answers_count'] ?? 0 }}</div>
          </div>
        </div>
      </div>
    @endif

    {{-- Content --}}
    @if(!$latestSummary)
      <div class="card bg-white border border-blue-100 shadow-sm">
        <div class="card-body p-6 text-center">
          <p class="mb-4 text-slate-700">Belum ada resume gabungan untuk project ini.</p>

          <form method="POST" action="{{ route('admin.projects.resume.generate', $project->id) }}">
            @csrf
            <button type="submit" class="btn btn-primary flex items-center gap-2">
              {{-- Heroicon: DocumentText --}}
              <svg aria-hidden="true" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 7h6m-6 4h.01M13 7h4a2 2 0 012 2v8a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4" />
              </svg>
              Gabungkan Resume Sekarang
            </button>
          </form>
        </div>
      </div>
    @else
      <div class="card bg-white border border-blue-100 shadow-sm mb-4 overflow-hidden">
        <div class="card-header px-6 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3 bg-slate-50 border-b border-slate-200">
          <div>
            <div class="text-base font-semibold text-slate-800">Resume Terbaru — Versi {{ $latestSummary->version }}</div>
            <div class="text-xs text-slate-500 mt-1">Dibuat {{ $latestSummary->created_at->format('d M Y H:i') }}</div>
          </div>
          <div class="badge badge-outline">{{ strtoupper($latestSummary->source_type ?? 'manual') }}</div>
        </div>

        <div class="card-body p-6 md:p-8">
          <div class="text-slate-800 leading-8 text-[17px] whitespace-pre-line" style="text-align: justify; text-justify: inter-word;">
            {{ trim($latestSummary->summary) }}
          </div>
        </div>

        <div class="card-footer px-6 py-4 flex justify-end gap-2 border-t border-slate-200 bg-slate-50">
          <a href="{{ route('admin.projects.resume.download_pdf', $project->id) }}" class="btn btn-primary btn-sm text-white">
            Download PDF
          </a>
          <form method="POST" action="{{ route('admin.projects.resume.generate', $project->id) }}" class="inline">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm flex items-center gap-2">
              <svg aria-hidden="true" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6" />
              </svg>
              Perbarui / Regenerate
            </button>
          </form>
        </div>
      </div>
    @endif

  </div>
</main>
@endsection
