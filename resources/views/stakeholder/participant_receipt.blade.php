@extends('layouts.public')

@section('content')
    @php
        $picName = $published['pic_name'] ?? ($consent?->pic_name ?? 'Peneliti');
        $picEmail = $published['pic_email'] ?? ($consent?->pic_email ?? '-');
        $picPhone = $published['pic_phone'] ?? ($consent?->pic_phone ?? '-');
        $altName = $published['alt_contact_name'] ?? ($consent?->alt_contact_name ?? '-');
        $altEmail = $published['alt_contact_email'] ?? ($consent?->alt_contact_email ?? '-');
    @endphp

    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-4xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- Header --}}
            <div class="bg-white rounded-2xl border border-emerald-200 shadow-xs p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="badge badge-success text-white text-xs mb-1.5">Salinan Peserta • Participant Receipt</span>
                    <h1 class="text-2xl font-bold text-slate-900">Ringkasan Hak &amp; Salinan Transkrip Anda</h1>
                    <p class="text-xs text-slate-600 mt-1">
                        Studi: <strong>{{ $project->name }}</strong> • Kode Sesi Unik: <strong class="font-mono text-blue-700">{{ $session->session_code }}</strong>
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('interview.receipt.pdf', $session) }}" class="btn btn-sm btn-primary text-white">
                        Unduh Receipt (PDF)
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-outline border-slate-300">
                        Cetak
                    </button>
                    <a href="{{ route('interview.review', $session) }}" class="btn btn-sm btn-ghost">
                        Kembali ke Review
                    </a>
                </div>
            </div>

            @if (session('success'))
                <div role="status" class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Kartu Status Hak & Keputusan --}}
            <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="text-slate-500">Kode Sesi Unik</div>
                        <div class="font-mono font-bold text-base text-slate-900 mt-0.5">{{ $consentSummary['session_code'] }}</div>
                        <div class="text-slate-500 mt-1">Versi Consent: v{{ $consentSummary['consent_version'] }} • Transkrip v{{ $consentSummary['transcript_version'] }}</div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="text-slate-500">Status Transkrip &amp; Analisis</div>
                        <div class="font-bold text-sm mt-1 {{ $consentSummary['analysis_allowed'] ? 'text-emerald-700' : 'text-amber-800' }}">
                            Transkrip: {{ $consentSummary['transcript_state'] }}
                        </div>
                        <div class="font-bold text-sm {{ $consentSummary['analysis_allowed'] ? 'text-emerald-700' : 'text-amber-800' }}">
                            Izin Data: {{ $consentSummary['data_usage_state'] }}
                        </div>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="text-slate-500">Batas Penarikan Data (WIB)</div>
                        <div class="font-bold text-sm text-slate-900 mt-1">
                            {{ $consentSummary['withdrawal_deadline_wib'] ?? 'Mengikuti protokol studi' }}
                        </div>
                        <div class="text-slate-500 mt-1">Gunakan kode sesi di atas bila mengajukan penarikan.</div>
                    </div>
                </div>

                {{-- Permitted Uses vs Exclusions --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-1.5">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-800">Yang Diizinkan untuk Digunakan (Permitted Uses)</h2>
                        @if (! empty($consentSummary['permitted_uses']))
                            <ul class="list-disc list-inside text-xs text-emerald-900 space-y-1">
                                @foreach ($consentSummary['permitted_uses'] as $use)
                                    <li>{{ $use }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-xs text-slate-600 italic">Tidak ada penggunaan riset yang diizinkan.</p>
                        @endif
                    </div>

                    <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 space-y-1.5">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-amber-900">Pengecualian Anda (Exclusions)</h2>
                        @if (! empty($consentSummary['exclusions']))
                            <ul class="list-disc list-inside text-xs text-amber-900 space-y-1">
                                @foreach ($consentSummary['exclusions'] as $ex)
                                    <li>{{ $ex }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-xs text-slate-600 italic">Tidak ada pengecualian.</p>
                        @endif
                    </div>
                </div>

                {{-- Pilihan Follow-up & Kontak Peneliti --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-700 pt-2 border-t border-slate-100">
                    <div>
                        <div class="font-bold text-slate-900 mb-1">Pilihan Wawancara Lanjutan (Follow-up)</div>
                        <p>{{ $consentSummary['followup_label'] }}</p>
                    </div>
                    <div>
                        <div class="font-bold text-slate-900 mb-1">Kontak Peneliti Penanggung Jawab (PIC &amp; Alternatif)</div>
                        <p>{{ $picName }} — {{ $picEmail }} / {{ $picPhone }}</p>
                        <p class="text-slate-500">Alternatif: {{ $altName }} — {{ $altEmail }}</p>
                    </div>
                </div>

                @if ($whoCheckedIt)
                    <div class="p-3.5 rounded-xl bg-indigo-50/60 border border-indigo-200 text-xs text-slate-700">
                        <strong class="text-indigo-950">Pemeriksa Versi Persetujuan (ME4):</strong> {{ $whoCheckedIt['statement'] }}
                    </div>
                @endif

                {{-- Tombol Tarik Data jika belum ditarik --}}
                @if (! $session->isWithdrawnOrDeleted())
                    <div class="pt-3 border-t border-slate-100 flex justify-end">
                        <form action="{{ route('interview.review.withdraw', $session) }}" method="POST"
                            onsubmit="return confirm(@js(__('Ajukan penarikan & penghapusan data untuk kode sesi :code?', ['code' => $session->session_code])));">
                            @csrf
                            <button type="submit" class="btn btn-xs btn-outline btn-error">
                                Ajukan Penarikan / Penghapusan Data Sekarang
                            </button>
                        </form>
                    </div>
                @endif
            </section>

            {{-- Salinan Transkrip Pribadi Peserta (Hanya Sesi Ini, Bebas Konten Terhapus) --}}
            <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
                    <h2 class="text-base font-bold text-slate-900">Salinan Transkrip Pribadi Anda (Bebas Bagian yang Dihapus)</h2>
                    <p class="text-xs text-slate-500">Hanya menampilkan percakapan milik Anda sendiri; teks yang Anda hapus/redaksi tidak disalin ke salinan ini.</p>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($cleanTranscript as $row)
                        <div class="p-4 text-sm space-y-1">
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <strong class="text-slate-800">{{ $row['sender'] }}</strong>
                                <span>• {{ $row['time'] }}</span>
                                @if ($row['was_corrected'])
                                    <span class="badge badge-info badge-xs">Dikoreksi</span>
                                @endif
                            </div>
                            <div class="text-slate-800 whitespace-pre-wrap leading-relaxed">{{ $row['content'] }}</div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-500">
                            @if ($session->isWithdrawnOrDeleted())
                                Data percakapan telah ditarik/dihapus sesuai permohonan Anda.
                            @else
                                Tidak ada baris teks tersisa pada salinan ini.
                            @endif
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
@endsection
