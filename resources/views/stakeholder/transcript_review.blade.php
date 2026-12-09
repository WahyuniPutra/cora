@extends('layouts.public')

@section('content')
    @php
        $picName = $published['pic_name'] ?? ($consent?->pic_name ?? 'Peneliti');
        $picEmail = $published['pic_email'] ?? ($consent?->pic_email ?? '-');
        $picPhone = $published['pic_phone'] ?? ($consent?->pic_phone ?? '-');
        $quotesEnabled = $published['quotes_option_enabled'] ?? ($consent ? (bool) $consent->quotes_option_enabled : true);
        $reuseEnabled = $published['reuse_option_enabled'] ?? ($consent ? (bool) $consent->reuse_option_enabled : true);
    @endphp

    <main class="min-h-screen bg-slate-50/70 py-8">
        <div class="site-container max-w-4xl mx-auto px-4 sm:px-6 space-y-6">

            {{-- Header --}}
            <div class="bg-white rounded-2xl border border-blue-200 shadow-xs p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="badge badge-info badge-outline text-xs mb-1.5">Pasca-Wawancara • Review Transkrip Granular</span>
                        <h1 class="text-2xl font-bold text-slate-900">Tinjau Transkrip &amp; Tentukan Penggunaan Data</h1>
                        <p class="text-xs text-slate-600 mt-1">
                            Kode Sesi: <strong class="font-mono text-blue-700">{{ $session->session_code }}</strong>
                            • Versi Transkrip: <strong>v{{ $session->transcript_version ?? 1 }}</strong>
                            • Status Data Saat Ini: <strong class="uppercase">{{ $session->data_usage_state }}</strong>
                        </p>
                    </div>
                    @if ($session->transcript_state === \App\Models\InterviewSession::TRANSCRIPT_CONFIRMED || $session->isWithdrawnOrDeleted())
                        <a href="{{ route('interview.receipt', $session) }}" class="btn btn-sm btn-primary shrink-0">
                            Lihat Participant Receipt →
                        </a>
                    @endif
                </div>
            </div>

            @if (session('info'))
                <div role="status" class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-950 text-sm">
                    {{ session('info') }}
                </div>
            @endif

            @if (session('success'))
                <div role="status" class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                    <ul class="list-disc list-inside text-xs space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tautan Review Nanti jika sudah dibuat --}}
            @if ($session->review_token)
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-900 space-y-1">
                    <div class="font-bold">Tautan Aman "Review Nanti" Aktif:</div>
                    <div class="font-mono break-all bg-white p-2 rounded border border-blue-100">{{ route('interview.review.token', $session->review_token) }}</div>
                    <div>Berlaku hingga: <strong>{{ $consentSummary['review_deadline_wib'] ?? '-' }}</strong> (Data tetap ditahan / <em>held</em>).</div>
                </div>
            @endif

            {{-- 1. TRANSKRIP TURN-BY-TURN DENGAN KONTROL KOREKSI & REDAKSI PER BARIS --}}
            <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200">
                    <h2 class="text-base font-bold text-slate-900">1. Salinan Transkrip Wawancara Anda (Koreksi atau Hapus Per Baris)</h2>
                    <p class="text-xs text-slate-500">Hanya berisi percakapan sesi Anda sendiri. Anda dapat mengoreksi teks atau menghapus/mengecualikan bagian tertentu sebelum mengonfirmasi.</p>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($messages as $idx => $msg)
                        <div class="p-5 space-y-2.5 {{ $msg->is_redacted ? 'bg-rose-50/40' : '' }}">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="badge {{ $msg->sender === 'agent' ? 'badge-ghost' : 'badge-primary' }} badge-sm">
                                        {{ $msg->sender === 'agent' ? 'CORA (AI)' : 'Interviewee (Anda)' }}
                                    </span>
                                    <span class="text-slate-400">Baris #{{ $idx + 1 }} • {{ $msg->created_at ? $msg->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') . ' WIB' : '-' }}</span>
                                    @if ($msg->corrected_content !== null && ! $msg->is_redacted)
                                        <span class="badge badge-info badge-xs">Telah Dikoreksi</span>
                                    @endif
                                    @if ($msg->is_redacted)
                                        <span class="badge badge-error badge-xs text-white">Direksi / Dikecualikan</span>
                                    @endif
                                </div>

                                @if (! $msg->is_redacted && ! $session->isWithdrawnOrDeleted())
                                    <div class="flex items-center gap-1.5">
                                        <button type="button"
                                            onclick="document.getElementById('edit-box-{{ $msg->id }}').classList.toggle('hidden')"
                                            class="btn btn-xs btn-outline btn-primary">
                                            Koreksi Teks
                                        </button>
                                        <form action="{{ route('interview.review.redact', [$session, $msg]) }}" method="POST"
                                            onsubmit="return confirm(@js(__('Kecualikan / hapus bagian ini dari transkrip dan analisis?')));">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-outline btn-error">
                                                Jangan Sertakan / Redact
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            @if ($msg->is_redacted)
                                <p class="text-xs italic text-rose-700">
                                    [Bagian ini telah Anda hapus/kecualikan. Teks asli tidak akan disalin ke Participant Receipt, Laporan Elicitor, maupun analisis riset.]
                                </p>
                            @else
                                <div class="text-sm text-slate-800 whitespace-pre-wrap leading-relaxed bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                                    {{ $msg->effectiveContent() }}
                                </div>

                                {{-- Inline Form Koreksi --}}
                                <form id="edit-box-{{ $msg->id }}" action="{{ route('interview.review.correct', [$session, $msg]) }}" method="POST" class="hidden space-y-2 pt-1">
                                    @csrf
                                    <textarea name="corrected_content" rows="3" required class="textarea textarea-bordered w-full text-sm">{{ $msg->effectiveContent() }}</textarea>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" onclick="document.getElementById('edit-box-{{ $msg->id }}').classList.add('hidden')" class="btn btn-xs btn-ghost">Batal</button>
                                        <button type="submit" class="btn btn-xs btn-primary">Simpan Koreksi</button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-400">Belum ada pesan pada sesi ini.</div>
                    @endforelse
                </div>
            </section>

            {{-- 2. FORM KEPUTUSAN TERPISAH (PERBAIKAN EMAIL §4.3: CONFIRM COPY != ENABLE ANALYSIS + FOLLOW-UP TERPISAH) --}}
            @if (! $session->isWithdrawnOrDeleted())
                <section class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-5">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">2. Keputusan Terpisah: Salinan Transkrip, Izin Analisis Riset, &amp; Follow-up</h2>
                        <p class="text-xs text-slate-600 mt-1">
                            Mengonfirmasi akurasi salinan transkrip Anda <strong>tidak otomatis</strong> mengizinkan penggunaan untuk analisis riset. Anda dapat mengonfirmasi salinan Anda sekaligus menolak analisis riset.
                        </p>
                    </div>

                    <form action="{{ route('interview.review.confirm', $session) }}" method="POST" class="space-y-4">
                        @csrf

                        {{-- Keputusan 1: Konfirmasi Salinan Transkrip --}}
                        <div class="p-4 rounded-xl border-2 border-blue-200 bg-blue-50/40">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="confirm_transcript_copy" value="1" class="checkbox checkbox-primary mt-0.5" required>
                                <span class="text-sm text-slate-800 leading-relaxed">
                                    <strong>[Keputusan 1 — Konfirmasi Salinan Transkrip]</strong>
                                    Transkrip versi ini (termasuk koreksi yang saya buat dan tanpa bagian yang saya hapus) sesuai dengan salinan jawaban yang ingin saya simpan.
                                </span>
                            </label>
                        </div>

                        {{-- Keputusan 2: Izin Analisis Riset (TERPISAH & UNCHECKED BY DEFAULT!) --}}
                        <div class="p-4 rounded-xl border-2 border-amber-200 bg-amber-50/40">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="hidden" name="authorize_research_analysis" value="0">
                                <input type="checkbox" name="authorize_research_analysis" value="1" class="checkbox checkbox-primary mt-0.5"
                                    {{ old('authorize_research_analysis') ? 'checked' : '' }}>
                                <span class="text-sm text-slate-800 leading-relaxed">
                                    <strong>[Keputusan 2 — Izin Analisis Riset (Terpisah &amp; Opsional)]</strong>
                                    Saya mengizinkan versi transkrip terkonfirmasi ini digunakan untuk analisis kebutuhan pada studi ini.
                                    <span class="block text-xs text-amber-900 mt-1">
                                        Biarkan <strong>tidak dicentang</strong> jika Anda ingin mengonfirmasi salinan Anda sendiri tetapi <strong>menolak penggunaan wawancara ini untuk analisis riset</strong>.
                                    </span>
                                </span>
                            </label>
                        </div>

                        {{-- Keputusan 3: Kesediaan Wawancara Lanjutan (Follow-up) Terpisah --}}
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 space-y-2">
                            <div class="text-sm font-bold text-slate-800">[Keputusan 3 — Wawancara Lanjutan (Follow-up Interview)] *</div>
                            <p class="text-xs text-slate-600">Apakah Anda bersedia dihubungi oleh peneliti apabila diperlukan wawancara lanjutan?</p>
                            <div class="flex flex-col sm:flex-row gap-4 pt-1 text-xs">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="allow_followup" value="1" class="radio radio-primary radio-sm"
                                        {{ old('allow_followup', $session->allow_followup === true ? '1' : '') === '1' ? 'checked' : '' }} required>
                                    <span>Ya, saya bersedia dihubungi untuk wawancara lanjutan</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="allow_followup" value="0" class="radio radio-primary radio-sm"
                                        {{ old('allow_followup', $session->allow_followup === false ? '0' : '') === '0' ? 'checked' : '' }} required>
                                    <span>Tidak, saya tidak bersedia untuk wawancara lanjutan</span>
                                </label>
                            </div>
                        </div>

                        {{-- Peninjauan Ulang Opsi Kutipan & Penggunaan Ulang --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                            @if ($quotesEnabled)
                                <label class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 cursor-pointer">
                                    <input type="hidden" name="allow_quotes" value="0">
                                    <input type="checkbox" name="allow_quotes" value="1" class="checkbox checkbox-primary checkbox-xs mt-0.5"
                                        {{ old('allow_quotes', $session->allow_quotes) ? 'checked' : '' }}>
                                    <span><strong>[Opsional]</strong> Izinkan kutipan langsung anonim (hanya berlaku bila analisis riset diizinkan).</span>
                                </label>
                            @endif
                            @if ($reuseEnabled)
                                <label class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 cursor-pointer">
                                    <input type="hidden" name="allow_reuse" value="0">
                                    <input type="checkbox" name="allow_reuse" value="1" class="checkbox checkbox-primary checkbox-xs mt-0.5"
                                        {{ old('allow_reuse', $session->allow_reuse) ? 'checked' : '' }}>
                                    <span><strong>[Opsional]</strong> Izinkan penggunaan ulang data teranonimisasi untuk riset lanjutan.</span>
                                </label>
                            @endif
                        </div>

                        {{-- Pertanyaan Pasca-Sesi (Opsional — muncul di Elicitor Report) --}}
                        <div>
                            <label for="post_question" class="block text-xs font-semibold text-slate-700 mb-1">
                                Pertanyaan atau Catatan untuk Peneliti (Opsional — akan ditampilkan pada Laporan Elicitor)
                            </label>
                            <textarea id="post_question" name="post_question" rows="2" class="textarea textarea-bordered w-full text-xs"
                                placeholder="Tuliskan jika ada pertanyaan terkait penggunaan data atau hasil wawancara ini...">{{ old('post_question') }}</textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                            <button type="submit" class="btn btn-primary min-h-[44px] px-6">
                                Simpan Keputusan &amp; Lihat Participant Receipt
                            </button>

                            <div class="flex flex-wrap items-center gap-2">
                                <button type="button" onclick="document.getElementById('reviewLaterForm').submit()"
                                    class="btn btn-outline btn-sm min-h-[42px]">
                                    Review Nanti (Tahan Data)
                                </button>
                                <button type="button" onclick="document.getElementById('withdrawRequestForm').submit()"
                                    class="btn btn-outline btn-error btn-sm min-h-[42px]">
                                    Tolak &amp; Ajukan Penghapusan Data
                                </button>
                            </div>
                        </div>
                    </form>

                    <form id="reviewLaterForm" action="{{ route('interview.review.later', $session) }}" method="POST" class="hidden">@csrf</form>
                    <form id="withdrawRequestForm" action="{{ route('interview.review.withdraw', $session) }}" method="POST"
                        onsubmit="return confirm(@js(__('Ajukan penarikan dan penghapusan permanen data wawancara sesi :code? Data akan langsung diblokir dari riset.', ['code' => $session->session_code])));"
                        class="hidden">@csrf</form>
                </section>
            @endif

            {{-- Kontak Peneliti --}}
            <div class="p-4 rounded-xl bg-white border border-slate-200 text-xs text-slate-600 flex flex-wrap items-center justify-between gap-2">
                <div><strong>Kontak Peneliti:</strong> {{ $picName }} ({{ $picEmail }} / {{ $picPhone }})</div>
                @if ($consentSummary['withdrawal_deadline_wib'])
                    <div><strong>Batas Penarikan Data:</strong> {{ $consentSummary['withdrawal_deadline_wib'] }}</div>
                @endif
            </div>
        </div>
    </main>
@endsection
