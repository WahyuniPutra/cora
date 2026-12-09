@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-4xl mx-auto">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert alert-success mb-4">
                    <div class="flex items-start gap-3">
                        {{-- Heroicon: CheckCircle --}}
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2l4-4m1 8a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="prose-sm">{!! session('success') !!}</div>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info mb-4">
                    <div class="flex items-start gap-3">
                        {{-- Heroicon: InformationCircle --}}
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                        </svg>
                        <div class="prose-sm">{!! session('info') !!}</div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error mb-4">
                    <div class="flex items-start gap-3">
                        {{-- Heroicon: Exclamation --}}
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.29 3.86l-6.4 11.14A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                        <div class="prose-sm">
                            @foreach($errors->all() as $e)
                                <div>{{ $e }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            {{-- JS Notification Container --}}
            <div id="js-notification-container"></div>

            {{-- Card --}}
            <div class="card bg-white border border-blue-100 shadow-sm overflow-hidden">
                <div
                    class="card-body p-4 md:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-gradient-to-r from-blue-600 to-blue-500 text-white">
                    <div>
                        <div class="text-sm font-semibold">{{ __('Room Chat') }} - {{ $session->stakeholder->role_label }}</div>
                        <div class="text-xs opacity-90">
                            {{ __('Proyek') }}: {{ $session->project->name ?? '-' }}
                            • {{ __('Kode Sesi') }}: <span class="font-mono font-bold">{{ $session->session_code }}</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        @if (!empty($durationMinutes) && $remainingSeconds !== null && $session->status !== 'completed' && $session->session_state !== \App\Models\InterviewSession::SESSION_COMPLETED)
                            @php
                                $initSec = max(0, (int) $remainingSeconds);
                                $initH = intdiv($initSec, 3600);
                                $initM = intdiv($initSec % 3600, 60);
                                $initS = $initSec % 60;
                                $initFormatted = $initH > 0
                                    ? sprintf('%02d:%02d:%02d', $initH, $initM, $initS)
                                    : sprintf('%02d:%02d', $initM, $initS);
                                $pillClass = !empty($isPaused)
                                    ? 'bg-amber-100 border-amber-300 text-amber-950'
                                    : ($initSec <= 60
                                        ? 'bg-rose-100 border-rose-300 text-rose-900'
                                        : ($initSec <= 180
                                            ? 'bg-amber-100 border-amber-300 text-amber-950'
                                            : 'bg-white/15 border-white/30 text-white'));
                            @endphp
                            <div id="interview-countdown-pill"
                                title="{{ __('Acuan durasi wawancara: :minutes menit (dari AI-Consent)', ['minutes' => $durationMinutes]) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-semibold transition-colors {{ $pillClass }}">
                                <svg aria-hidden="true" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span id="interview-countdown-label">{{ !empty($isPaused) ? __('Sisa (Dijeda)') : __('Sisa Waktu') }}:</span>
                                <span id="interview-countdown-value" class="font-mono font-bold tabular-nums text-sm">{{ $initFormatted }}</span>
                            </div>
                        @endif

                        @if($session->status === 'completed' || $session->session_state === \App\Models\InterviewSession::SESSION_COMPLETED)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500 text-white whitespace-nowrap">{{ __('Selesai') }}</span>
                        @elseif(!empty($isPaused))
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-300 text-amber-950 whitespace-nowrap">{{ __('Dijeda (Paused)') }}</span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white text-slate-800 whitespace-nowrap">{{ __('Berjalan') }}</span>
                        @endif
                    </div>
                </div>

                {{-- ALWAYS-AVAILABLE PERSISTENT ACTION BAR (AU4, RV1, RV2, RV3, RV4) --}}
                <div class="px-4 py-3 bg-slate-50 border-b border-blue-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($canInteract)
                            <form action="{{ route('interview.skip', $session->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="btn btn-xs h-8 min-h-0 px-3 gap-1.5 btn-outline border-slate-300 bg-white text-slate-700 hover:bg-slate-100 normal-case">
                                    <svg aria-hidden="true" class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.688c0-.864.933-1.405 1.683-.977l7.108 4.062a1.125 1.125 0 010 1.953l-7.108 4.062A1.125 1.125 0 013 16.81V8.688zM12.75 8.688c0-.864.933-1.405 1.683-.977l7.108 4.062a1.125 1.125 0 010 1.953l-7.108 4.062a1.125 1.125 0 01-1.683-.977V8.688z" />
                                    </svg>
                                    <span>{{ __('Lewati (Skip)') }}</span>
                                </button>
                            </form>

                            <form action="{{ route('interview.pause', $session->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="btn btn-xs h-8 min-h-0 px-3 gap-1.5 bg-amber-100 hover:bg-amber-200 border border-amber-300 text-amber-950 normal-case">
                                    <svg aria-hidden="true" class="w-3.5 h-3.5 text-amber-700 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25v13.5m-7.5-13.5v13.5" />
                                    </svg>
                                    <span>{{ __('Jeda (Pause)') }}</span>
                                </button>
                            </form>

                            <form action="{{ route('interview.stop', $session->id) }}" method="POST" class="inline"
                                onsubmit="return confirm(@js(__('Akhiri sesi wawancara sekarang? Percakapan akan berhenti seketika dan Anda akan diarahkan ke halaman Review Transkrip untuk meninjau, mengoreksi, atau mengecualikan data.')));">
                                @csrf
                                <button type="submit" class="btn btn-xs h-8 min-h-0 px-3 gap-1.5 bg-rose-600 hover:bg-rose-700 border-0 text-white normal-case">
                                    <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5A2.25 2.25 0 017.5 5.25h9a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25h-9a2.25 2.25 0 01-2.25-2.25v-9z" />
                                    </svg>
                                    <span>{{ __('Akhiri Sesi (Stop)') }}</span>
                                </button>
                            </form>
                        @elseif (!empty($isPaused))
                            <span class="text-xs font-semibold text-amber-800">{{ __('Sesi dijeda — tidak ada auto-resume.') }}</span>
                            <form action="{{ route('interview.stop', $session->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="btn btn-xs h-8 min-h-0 px-3 gap-1.5 btn-outline btn-error normal-case">
                                    <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5A2.25 2.25 0 017.5 5.25h9a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25h-9a2.25 2.25 0 01-2.25-2.25v-9z" />
                                    </svg>
                                    <span>{{ __('Akhiri & Review Transkrip') }}</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('interview.review', $session->id) }}" class="btn btn-xs h-8 min-h-0 px-3 btn-primary text-white normal-case">
                                {{ __('Tinjau Transkrip & Pilihan Data') }}
                            </a>
                            <a href="{{ route('interview.receipt', $session->id) }}" class="btn btn-xs h-8 min-h-0 px-3 btn-outline border-slate-300 normal-case">
                                {{ __('Lihat Participant Receipt') }}
                            </a>
                        @endif
                    </div>

                    <button type="button" onclick="document.getElementById('rightsAndContactsModal').showModal()"
                        class="btn btn-xs h-8 min-h-0 px-3 gap-1.5 btn-outline btn-primary bg-white normal-case">
                        <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        <span>{{ __('Hak Saya & Kontak') }}</span>
                    </button>
                </div>

                {{-- PAUSED BANNER (RV4: Konfirmasi Kesiapan Sebelum Melanjutkan Tanpa Auto-Resume) --}}
                @if (!empty($isPaused))
                    <div class="p-5 bg-amber-50 border-b border-amber-200 space-y-3">
                        <div class="text-sm font-bold text-amber-900">{{ __('Sesi Wawancara Sedang Dijeda (Paused)') }}</div>
                        <p class="text-xs text-amber-800 leading-relaxed">
                            {{ __('Input pesan dibekukan dan tidak ada permintaan AI yang berjalan. Timer hitung mundur berhenti sementara dan tidak ada auto-resume. Silakan konfirmasi kesiapan Anda jika ingin melanjutkan wawancara.') }}
                        </p>
                        <form action="{{ route('interview.resume', $session->id) }}" method="POST" class="flex flex-col sm:flex-row sm:items-center gap-3">
                            @csrf
                            <label class="flex items-center gap-2 text-xs text-amber-950 cursor-pointer">
                                <input type="checkbox" name="confirm_ready" value="1" class="checkbox checkbox-warning checkbox-xs" required>
                                <span>{{ __('Saya siap melanjutkan wawancara berbasis teks ini sekarang.') }}</span>
                            </label>
                            <button type="submit" class="btn btn-xs h-8 min-h-0 px-3 gap-1.5 btn-success text-white shrink-0 normal-case">
                                <svg aria-hidden="true" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z" />
                                </svg>
                                <span>{{ __('Lanjutkan Wawancara') }}</span>
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Chat body --}}
                <div id="chat-body" data-stakeholder-name="{{ $session->stakeholder->user->name }}" class="p-4 md:p-6 h-96 overflow-y-auto bg-gradient-to-b from-white to-blue-50">
                    @forelse ($messages as $msg)
                    @if ($msg->sender === 'stakeholder')
                        {{-- Stakeholder message (right) --}}
                        <div class="mb-4 flex justify-end">
                            <div class="max-w-[85%]">
                                <div class="flex items-center justify-end gap-1 mb-1">
                                    <span class="text-xs text-slate-500 font-medium">{{ $session->stakeholder->user->name }}</span>
                                    <span class="text-xs text-slate-400">• {{ $msg->created_at->format('H:i') }}</span>
                                </div>
                                <div class="rounded-lg px-4 py-3 bg-blue-600 text-white shadow-sm">
                                    {{-- preserve simple line breaks --}}
                                    <div class="whitespace-pre-wrap break-words {{ $fontSizeClass ?? 'text-sm' }}">{{ $msg->effectiveContent() }}</div>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Agent message (left) --}}
                        <div class="mb-4 flex justify-start">
                            <div class="max-w-[85%]">
                                <div class="flex items-center gap-1 mb-1">
                                    <span class="text-xs text-slate-500 font-medium">{{ __('AI Assistant') }}</span>
                                    <span class="text-xs text-slate-400">• {{ $msg->created_at->format('H:i') }}</span>
                                </div>
                                <div class="rounded-lg px-4 py-3 bg-white border border-blue-100 shadow-sm text-slate-800">
                                    <div class="whitespace-pre-wrap break-words {{ $fontSizeClass ?? 'text-sm' }}">{{ $msg->effectiveContent() }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                        <p class="text-center text-sm text-slate-500">{{ __('Belum ada percakapan. Mulailah dengan menjawab pertanyaan agen.') }}</p>
                    @endforelse

                    {{-- Typing Indicator (Hidden by default) --}}
                    <div id="typing-indicator" class="mb-4 flex justify-start hidden">
                        <div class="max-w-[85%]">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="badge badge-primary">{{ __('Agen') }}</span>
                                <span class="text-xs text-base-content/60 animate-pulse">{{ __('sedang mengetik...') }}</span>
                            </div>
                            <div class="rounded-lg px-4 py-3 bg-base-100 border border-base-300 shadow-sm text-base-content w-fit">
                                <span class="loading loading-ball loading-xs"></span> 
                                <span class="loading loading-ball loading-sm"></span> 
                                <span class="loading loading-ball loading-md"></span> 
                                <span class="loading loading-ball loading-lg"></span> 
                                <span class="loading loading-ball loading-xl"></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BANNER KONFIRMASI RINGKASAN -> LANJUT KE REVIEW, EDIT & HAPUS TRANSKRIP --}}
                <div id="awaiting-confirm-banner"
                    class="{{ ($canInteract && $awaitingConfirm) ? '' : 'hidden' }} px-4 sm:px-6 py-4 bg-emerald-50 border-t border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs sm:text-sm text-emerald-950 leading-relaxed">
                        <div class="font-bold text-emerald-900">{{ __('Ringkasan Wawancara Siap — Langkah Berikutnya: Review & Edit Transkrip') }}</div>
                        <p class="text-xs text-emerald-800 mt-0.5">
                            {{ __('Ketik pesan di bawah jika masih ada tambahan, atau klik tombol di samping untuk meninjau, mengoreksi teks, menghapus/redact baris, serta memilih izin analisis secara terpisah.') }}
                        </p>
                    </div>
                    <form action="{{ route('interview.stop', $session->id) }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="btn btn-sm bg-emerald-600 hover:bg-emerald-700 border-0 text-white min-h-[40px] px-4 gap-1.5 normal-case whitespace-nowrap">
                            <svg aria-hidden="true" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" />
                            </svg>
                            <span>{{ __('Lanjut ke Review, Edit & Hapus Transkrip') }}</span>
                        </button>
                    </form>
                </div>

                {{-- Footer: composer --}}
                <div class="p-4 md:p-6 bg-white border-t border-blue-100">
                    @if($canInteract)
                                <form id="interview-form" method="POST" action="{{ route('interview.message', $session->id, false) }}">
                                    @csrf
                                    <label for="content" class="sr-only">{{ __('Pesan') }}</label>
                                    <textarea id="content" name="content" rows="3"
                                        class="textarea textarea-bordered w-full focus:ring-2 focus:ring-blue-300" placeholder="{{ $awaitingConfirm
                        ? __('Silakan tuliskan apakah ringkasan tadi sudah menggambarkan kebutuhan Anda, atau tambahkan hal yang dirasa kurang.')
                        : __('Ketik pertanyaan, klarifikasi, atau jawaban Anda di sini...') }}"></textarea>

                                    <div class="mt-3 flex items-center justify-between gap-4">
                                        <div class="text-sm text-slate-500">
                                            @if($awaitingConfirm)
                                                {{ __('Menunggu konfirmasi ringkasan...') }}
                                            @else
                                                {{ __('Kirim pesan untuk melanjutkan sesi.') }}
                                            @endif
                                        </div>

                                        <button type="submit" class="btn btn-primary gap-2 flex items-center">
                                            {{-- Heroicon: PaperAirplane --}}
                                            <svg aria-hidden="true" class="w-4 h-4 -rotate-45" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 19l9-7-9-7-2 3-7 1 7 3 2 7z" />
                                            </svg>
                                            <span>{{ $awaitingConfirm ? __('Kirim Konfirmasi') : __('Kirim Pesan') }}</span>
                                        </button>
                                    </div>
                                </form>
                    @else
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <p class="text-sm text-slate-500">
                                @if (!empty($isPaused))
                                    {{ __('Form pesan dikunci selama sesi dijeda. Konfirmasi kesiapan pada panel jeda di atas untuk melanjutkan.') }}
                                @elseif (!empty($isDurationExpired))
                                    {{ __('Durasi wawancara (:minutes menit) telah selesai. Data Anda aman dan ditahan (held) — silakan tinjau, edit/hapus baris transkrip, dan tentukan pilihan izin data Anda.', ['minutes' => $durationMinutes ?? '-']) }}
                                @else
                                    {{ __('Sesi ini sudah tidak dapat menerima pesan baru. Silakan tinjau transkrip dan tentukan pilihan penggunaan data Anda.') }}
                                @endif
                            </p>
                            @if (empty($isPaused))
                                <a href="{{ route('interview.review', $session->id) }}" class="btn btn-sm btn-primary">
                                    {{ __('Buka Review Transkrip') }} →
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    {{-- MODAL [Hak Saya & Kontak] (AU2, RV2, RE3, ME4) --}}
    <dialog id="rightsAndContactsModal" class="modal">
        <div class="modal-box max-w-xl space-y-4">
            <h3 class="font-bold text-lg text-slate-900">{{ __('Hak Anda & Kontak Peneliti') }}</h3>
            <div class="text-xs text-slate-700 space-y-2 leading-relaxed">
                <p><strong>Kode Sesi Unik:</strong> <span class="font-mono font-bold text-blue-700">{{ $session->session_code }}</span></p>
                <p><strong>Interaksi Murni Teks:</strong> Tidak ada rekaman audio, kamera, foto, atau video. Anda dapat mengetik <code>lewati</code>, <code>jeda</code>, <code>stop</code>, atau <code>hapus jawaban saya</code> kapan saja.</p>
                @if (!empty($publishedConsent['who_checked_it']))
                    <div class="p-3 rounded-lg bg-indigo-50 border border-indigo-200">
                        <strong>Pemeriksa Versi Persetujuan (ME4):</strong> {{ \App\Models\ProjectConsent::formatWhoCheckedItStatement($publishedConsent['who_checked_it']) }}
                    </div>
                @endif
                @if (!empty($publishedConsent) || !empty($consent))
                    @php
                        $cPicName = $publishedConsent['pic_name'] ?? $consent?->pic_name ?? '-';
                        $cPicEmail = $publishedConsent['pic_email'] ?? $consent?->pic_email ?? '-';
                        $cPicPhone = $publishedConsent['pic_phone'] ?? $consent?->pic_phone ?? '-';
                        $cAltName = $publishedConsent['alt_contact_name'] ?? $consent?->alt_contact_name ?? '-';
                        $cAltEmail = $publishedConsent['alt_contact_email'] ?? $consent?->alt_contact_email ?? '-';
                        $cAltPhone = $publishedConsent['alt_contact_phone'] ?? $consent?->alt_contact_phone ?? null;
                        $cAllowed = $publishedConsent['allowed_topics'] ?? $consent?->allowed_topics ?? null;
                        $cExcluded = $publishedConsent['excluded_topics'] ?? $consent?->excluded_topics ?? null;
                        $cReviewDays = $publishedConsent['transcript_review_days'] ?? $consent?->transcript_review_days ?? null;
                        $cWithdrawalDays = $publishedConsent['withdrawal_deadline_days'] ?? $consent?->withdrawal_deadline_days ?? null;
                        $cSlaDays = $publishedConsent['deletion_sla_days'] ?? $consent?->deletion_sla_days ?? null;
                    @endphp
                    @if ($cAllowed || $cExcluded)
                        <div class="p-3 rounded-lg bg-amber-50/70 border border-amber-200 space-y-1">
                            @if ($cAllowed)
                                <div><strong>Topik yang Diizinkan:</strong> {{ $cAllowed }}</div>
                            @endif
                            @if ($cExcluded)
                                <div><strong>Topik yang Dilarang / Jangan Bagikan:</strong> {{ $cExcluded }}</div>
                            @endif
                        </div>
                    @endif
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                        <div><strong>Peneliti Utama (PIC):</strong> {{ $cPicName }} ({{ $cPicEmail }} / {{ $cPicPhone }})</div>
                        <div><strong>Kontak Alternatif:</strong> {{ $cAltName }} ({{ $cAltEmail }}@if($cAltPhone) / {{ $cAltPhone }}@endif)</div>
                        @if ($cReviewDays || $cWithdrawalDays || $cSlaDays)
                            <div class="pt-1 text-[11px] text-slate-600">
                                <strong>Tenggat:</strong>
                                @if ($cReviewDays) Review Transkrip {{ $cReviewDays }} hari @endif
                                @if ($cWithdrawalDays) • Penarikan Data {{ $cWithdrawalDays }} hari @endif
                                @if ($cSlaDays) • SLA Hapus {{ $cSlaDays }} hari @endif
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Preferensi Bahasa & Ukuran Teks (RE3) --}}
            <form action="{{ route('interview.preferences', $session->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 items-end gap-2 pt-2 border-t border-slate-100">
                @csrf
                <div class="sm:col-span-5">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Bahasa Wawancara (RE3)</label>
                    <select name="preferred_language" class="select select-bordered select-xs w-full">
                        <option value="id" {{ app()->getLocale() === 'id' ? 'selected' : '' }}>Bahasa Indonesia</option>
                        <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                    </select>
                </div>
                <div class="sm:col-span-5">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ukuran Teks Chat (RE3)</label>
                    <select name="preferred_font_size" class="select select-bordered select-xs w-full">
                        <option value="normal" {{ ($session->preferred_font_size ?? 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="large" {{ ($session->preferred_font_size ?? '') === 'large' ? 'selected' : '' }}>Besar (Large)</option>
                        <option value="xlarge" {{ ($session->preferred_font_size ?? '') === 'xlarge' ? 'selected' : '' }}>Sangat Besar (Extra Large)</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="btn btn-xs btn-outline btn-primary w-full">Terapkan</button>
                </div>
            </form>

            {{-- Form Catat Pertanyaan ke Peneliti --}}
            <form action="{{ route('interview.consent.question', $session->id) }}" method="POST" class="space-y-2 pt-2 border-t border-slate-100">
                @csrf
                <input type="hidden" name="stage" value="during_interview">
                <label class="block text-xs font-semibold text-slate-700">Kirim Pertanyaan ke Peneliti (Tercatat pada Laporan Elicitor)</label>
                <textarea name="question_text" rows="2" required class="textarea textarea-bordered w-full text-xs"
                    placeholder="Tulis pertanyaan Anda kepada peneliti..."></textarea>
                <div class="flex justify-between items-center">
                    <button type="button" class="btn btn-ghost btn-xs" onclick="document.getElementById('rightsAndContactsModal').close()">Tutup</button>
                    <button type="submit" class="btn btn-primary btn-xs">Kirim ke Peneliti</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- AJAX Chat Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const i18nSending = @json(__('Mengirim...'));
            const i18nSystemBusyRetry = @json(__('Maaf sistem sedang sibuk, kirimkan ulang pesan.'));
            const i18nAiAssistant = @json(__('AI Assistant'));
            const chatBody = document.getElementById('chat-body');
            const stakeholderName = (chatBody && chatBody.dataset && chatBody.dataset.stakeholderName) ? chatBody.dataset.stakeholderName : '';
            const form = document.getElementById('interview-form');
            const indicator = document.getElementById('typing-indicator');
            const contentInput = document.getElementById('content');
            let typingHideTimer = null;

            function scheduleHideTyping(delayMs) {
                if (typingHideTimer) {
                    clearTimeout(typingHideTimer);
                    typingHideTimer = null;
                }
                typingHideTimer = setTimeout(() => {
                    indicator.classList.add('hidden');
                }, delayMs);
            }

            // Allow sending with Enter key
            if (contentInput && form) {
                contentInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        const submitEvent = new Event('submit', {
                            bubbles: true,
                            cancelable: true
                        });
                        form.dispatchEvent(submitEvent);
                    }
                });
            }

            // Helper to scroll to bottom
            function scrollToBottom() {
                if (chatBody) {
                    chatBody.scrollTop = chatBody.scrollHeight;
                }
            }

            // Initial scroll
            scrollToBottom();

            function pollForNewMessages(pollUrl, afterId, btn, originalBtnContent) {
                const maxAttempts = 30;
                let attempt = 0;
                let delayMs = 1500;

                const pollOnce = () => {
                    attempt++;

                    fetch(`${pollUrl}?after_id=${encodeURIComponent(afterId)}`, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(async response => {
                        const contentType = (response.headers.get('content-type') || '').toLowerCase();
                        const isJson = contentType.includes('application/json') || contentType.includes('+json');

                        if (!isJson) {
                            const text = await response.text();
                            const trimmed = (text || '').trim();
                            if (trimmed.startsWith('<')) {
                                const err = new Error('Server mengembalikan HTML (bukan JSON).');
                                err.status = response.status;
                                throw err;
                            }
                            try {
                                return JSON.parse(trimmed);
                            } catch (e) {
                                const err = new Error('Response server bukan JSON yang valid.');
                                err.status = response.status;
                                throw err;
                            }
                        }

                        const data = await response.json();
                        if (!response.ok) {
                            throw data || { error: 'Terjadi kesalahan pada server.' };
                        }
                        return data;
                    })
                    .then(data => {
                        const messages = (data && data.messages) ? data.messages : [];
                        if (messages.length > 0) {
                            scheduleHideTyping(0);
                            messages.forEach(msg => {
                                appendAgentMessage(msg.content);
                            });
                            scrollToBottom();

                            if (data.awaiting_confirmation) {
                                const banner = document.getElementById('awaiting-confirm-banner');
                                if (banner) {
                                    banner.classList.remove('hidden');
                                    banner.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                                }
                            }

                            if (data.notification) {
                                showNotification(data.notification.type, data.notification.message);
                            }

                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = originalBtnContent;
                            }

                            return;
                        }

                        if (attempt >= maxAttempts) {
                            throw new Error(@json(__('Jawaban agen masih diproses. Silakan coba lagi sebentar.')));
                        }

                        delayMs = Math.min(delayMs + 500, 5000);
                        setTimeout(pollOnce, delayMs);
                    })
                    .catch(error => {
                        console.error('Poll error:', error);
                        scheduleHideTyping(0);

                        let msg = i18nSystemBusyRetry;
                        if (error && error.error) {
                            msg = error.error;
                        } else if (error && error.status === 401) {
                            msg = @json(__('Sesi Anda telah berakhir. Silakan login ulang.'));
                        } else if (error && error.status === 419) {
                            msg = @json(__('Sesi Anda telah berakhir. Silakan muat ulang halaman lalu kirim ulang pesan.'));
                        } else if (error && error.message && error.message !== 'Failed to fetch' && error.message !== 'Server Error') {
                            msg = error.message;
                        }

                        showNotification('error', msg);

                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = originalBtnContent;
                        }
                    });
                };

                pollOnce();
            }

            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const message = contentInput.value.trim();
                    if (!message) return;

                    // 1. Append User Message immediately
                    appendUserMessage(message);

                    // 2. Reset input & Show loading
                    contentInput.value = '';
                    indicator.classList.remove('hidden');
                    scrollToBottom();

                    // Disable submit button
                    const btn = form.querySelector('button[type="submit"]');
                    const originalBtnContent = btn ? btn.innerHTML : '';
                    if (btn) {
                        btn.disabled = true;
                        btn.innerHTML = '<span class="loading loading-spinner loading-xs"></span> ' + i18nSending;
                    }

                    const requestHeaders = {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    };
                    const requestBody = JSON.stringify({ content: message });

                    const postJson = (url, allowRetryRedirect = true) => fetch(url, {
                        method: 'POST',
                        headers: requestHeaders,
                        body: requestBody
                    }).then(async response => {
                        const contentType = (response.headers.get('content-type') || '').toLowerCase();
                        const isJson = contentType.includes('application/json') || contentType.includes('+json');

                        if (response.redirected && response.url && !isJson) {
                            const targetUrl = response.url;
                            const lowerUrl = targetUrl.toLowerCase();
                            if (lowerUrl.includes('/login')) {
                                window.location.href = targetUrl;
                                return null;
                            }

                            if (allowRetryRedirect) {
                                try {
                                    const originPath = new URL(url, window.location.href).pathname;
                                    const targetPath = new URL(targetUrl, window.location.href).pathname;
                                    if (originPath === targetPath) {
                                        return postJson(targetUrl, false);
                                    }
                                } catch (e) {}
                            }

                            const err = new Error(@json(__('Request diarahkan ulang oleh server. Silakan muat ulang halaman lalu coba lagi.')));
                            err.status = response.status;
                            err.url = targetUrl;
                            throw err;
                        }

                        let data = null;
                        if (isJson) {
                            data = await response.json();
                        } else {
                            const text = await response.text();
                            const trimmed = (text || '').trim();
                            if (trimmed.startsWith('<')) {
                                const err = new Error(@json(__('Server mengembalikan HTML (bukan JSON). Kemungkinan sesi habis / redirect / error server.')));
                                err.status = response.status;
                                err.url = response.url;
                                throw err;
                            }
                            try {
                                data = JSON.parse(trimmed);
                            } catch (e) {
                                const err = new Error(@json(__('Response server bukan JSON yang valid.')));
                                err.status = response.status;
                                err.url = response.url;
                                throw err;
                            }
                        }

                        if (!response.ok) {
                            throw data || { error: @json(__('Terjadi kesalahan pada server.')) };
                        }

                        return data;
                    });

                    postJson(form.action)
                    .then(data => {
                        if (!data) return;
                        if (data.redirect) {
                            // If controller says redirect (e.g. session completed), do it
                            window.location.href = data.redirect;
                        } else if (data.processing && data.poll_url) {
                            pollForNewMessages(data.poll_url, data.after_id || 0, btn, originalBtnContent);
                        } else {
                            scheduleHideTyping(0);
                            // Handle messages
                            if (data.messages) {
                                // Append new agent messages
                                data.messages.forEach(msg => {
                                    appendAgentMessage(msg.content);
                                });
                                scrollToBottom();
                            }

                            // Handle notification
                            if (data.awaiting_confirmation) {
                                const banner = document.getElementById('awaiting-confirm-banner');
                                if (banner) {
                                    banner.classList.remove('hidden');
                                    banner.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                                }
                            }

                            if (data.notification) {
                                showNotification(data.notification.type, data.notification.message);
                            }
                            
                            // Re-enable button
                            if (btn) {
                                btn.disabled = false;
                                btn.innerHTML = originalBtnContent;
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        scheduleHideTyping(0);

                        if (error && error.duration_expired && error.redirect) {
                            showNotification('info', error.error || @json(__('Durasi wawancara telah selesai. Mengarahkan Anda ke halaman Review Transkrip...')));
                            if (textarea) textarea.disabled = true;
                            if (btn) btn.disabled = true;
                            setTimeout(() => { window.location.href = error.redirect; }, 1200);
                            return;
                        }
                        
                        // Default friendly message as requested by user
                        let msg = i18nSystemBusyRetry;
                        
                        // Use specific server error if available and safe to show
                        if (error.error) {
                            msg = error.error;
                        } else if (error.status === 401) {
                            msg = @json(__('Sesi Anda telah berakhir. Silakan login ulang.'));
                        } else if (error.status === 419) {
                            msg = @json(__('Sesi Anda telah berakhir. Silakan muat ulang halaman lalu kirim ulang pesan.'));
                        } else if (error.message && error.message !== 'Failed to fetch' && error.message !== 'Server Error') {
                             msg = error.message;
                        }

                        // Always show notification and allow retry (no reload)
                        showNotification('error', msg);
                        
                        // Re-enable button
                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = originalBtnContent;
                        }
                    });
                });
            }

            function showNotification(type, message) {
                const container = document.getElementById('js-notification-container');
                if (!container) return;

                // Map type to DaisyUI alert class & icon
                let alertClass = 'alert-info';
                let iconPath = 'M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z'; // Info

                if (type === 'success') {
                    alertClass = 'alert-success';
                    iconPath = 'M9 12l2 2l4-4m1 8a9 9 0 11-18 0 9 9 0 0118 0z';
                } else if (type === 'error') {
                    alertClass = 'alert-error';
                    iconPath = 'M10.29 3.86l-6.4 11.14A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z';
                }

                const html = `
                    <div class="alert ${alertClass} mb-4 shadow-lg transition-all duration-300 ease-in-out transform">
                        <div class="flex items-start gap-3 w-full">
                            <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${iconPath}" />
                            </svg>
                            <div class="prose-sm flex-1">${escapeHtml(message)}</div>
                            <button class="btn btn-sm btn-ghost btn-circle -mt-1 -mr-2" onclick="this.closest('.alert').remove()">✕</button>
                        </div>
                    </div>
                `;

                container.innerHTML = html;
                container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }

            function appendUserMessage(text) {
                const now = new Date();
                const timeString = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');

                const div = document.createElement('div');
                div.className = 'mb-4 flex justify-end';
                div.innerHTML = `
                    <div class="max-w-[85%]">
                        <div class="flex items-center justify-end gap-1 mb-1">
                            <span class="text-xs text-slate-500 font-medium">${escapeHtml(stakeholderName)}</span>
                            <span class="text-xs text-slate-400">• ${timeString}</span>
                        </div>
                        <div class="rounded-lg px-4 py-3 bg-blue-600 text-white shadow-sm">
                            <div class="whitespace-pre-wrap break-words text-sm">${escapeHtml(text)}</div>
                        </div>
                    </div>
                `;
                // Insert before indicator
                chatBody.insertBefore(div, indicator);
            }

            function appendAgentMessage(text) {
                const now = new Date();
                const timeString = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');

                const div = document.createElement('div');
                div.className = 'mb-4 flex justify-start';
                div.innerHTML = `
                    <div class="max-w-[85%]">
                        <div class="flex items-center gap-1 mb-1">
                            <span class="text-xs text-slate-500 font-medium">${escapeHtml(i18nAiAssistant)}</span>
                            <span class="text-xs text-slate-400">• ${timeString}</span>
                        </div>
                        <div class="rounded-lg px-4 py-3 bg-white border border-blue-100 shadow-sm text-slate-800">
                            <div class="whitespace-pre-wrap break-words text-sm">${escapeHtml(text)}</div>
                        </div>
                    </div>
                `;
                chatBody.insertBefore(div, indicator);
            }

            function escapeHtml(text) {
                if (!text) return '';
                const map = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };
                return text.replace(/[&<>"']/g, function(m) { return map[m]; });
            }

            // === LIVE INTERVIEW DURATION COUNTDOWN (ACUAN PERKIRAAN DURASI AI-CONSENT) ===
            (function initDurationCountdown() {
                const canRun = @json((bool) ($canInteract && !empty($durationMinutes) && $remainingSeconds !== null));
                if (!canRun) return;

                const pillEl = document.getElementById('interview-countdown-pill');
                const valEl = document.getElementById('interview-countdown-value');
                const labelEl = document.getElementById('interview-countdown-label');
                if (!pillEl || !valEl) return;

                const totalMinutes = @json((int) ($durationMinutes ?? 0));
                const timeoutUrl = @json(route('interview.timeout', $session->id, false));
                const reviewFallbackUrl = @json(route('interview.review', $session->id, false));
                const csrfToken = document.querySelector('input[name="_token"]')?.value || '';

                const i18nWarn3Min = @json(__('Perhatian: sisa waktu wawancara 3 menit lagi. Anda tetap dapat meninjau & mengedit transkrip setelah waktu selesai.'));
                const i18nTimeUp = @json(__('Waktu wawancara (:minutes menit) telah selesai. Data Anda ditahan (held) dan Anda sedang diarahkan ke halaman Review Transkrip...', ['minutes' => $durationMinutes ?? '-']));
                const i18nTimeUpLabel = @json(__('Waktu Habis'));

                let deadlineMs = Date.now() + (@json((int) ($remainingSeconds ?? 0)) * 1000);
                let warned3Min = @json((int) ($remainingSeconds ?? 0) <= 180);
                let finishing = false;
                let timerId = null;

                function formatSec(sec) {
                    const s = Math.max(0, Math.floor(sec));
                    const h = Math.floor(s / 3600);
                    const m = Math.floor((s % 3600) / 60);
                    const rem = s % 60;
                    const pad = n => String(n).padStart(2, '0');
                    return h > 0 ? `${pad(h)}:${pad(m)}:${pad(rem)}` : `${pad(m)}:${pad(rem)}`;
                }

                function applyTone(sec) {
                    pillEl.classList.remove(
                        'bg-white/15', 'border-white/30', 'text-white',
                        'bg-amber-100', 'border-amber-300', 'text-amber-950',
                        'bg-rose-100', 'border-rose-300', 'text-rose-900'
                    );
                    if (sec <= 60) {
                        pillEl.classList.add('bg-rose-100', 'border-rose-300', 'text-rose-900');
                    } else if (sec <= 180) {
                        pillEl.classList.add('bg-amber-100', 'border-amber-300', 'text-amber-950');
                    } else {
                        pillEl.classList.add('bg-white/15', 'border-white/30', 'text-white');
                    }
                }

                async function triggerAutoFinish() {
                    if (finishing) return;
                    finishing = true;

                    valEl.textContent = '00:00';
                    if (labelEl) labelEl.textContent = i18nTimeUpLabel + ':';
                    applyTone(0);

                    if (textarea) textarea.disabled = true;
                    const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
                    if (submitBtn) submitBtn.disabled = true;

                    try {
                        const res = await fetch(timeoutUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });
                        const data = await res.json().catch(() => ({}));

                        // Jika jam perangkat peserta sedikit lebih cepat dari server, sinkronkan ulang sisa detik
                        if (data && data.expired === false && typeof data.remaining_seconds === 'number' && data.remaining_seconds > 0) {
                            finishing = false;
                            if (textarea) textarea.disabled = false;
                            if (submitBtn) submitBtn.disabled = false;
                            deadlineMs = Date.now() + (data.remaining_seconds * 1000);
                            return;
                        }

                        if (timerId) clearInterval(timerId);
                        showNotification('info', (data && data.message) ? data.message : i18nTimeUp);
                        const target = (data && data.redirect) ? data.redirect : reviewFallbackUrl;
                        setTimeout(() => { window.location.href = target; }, 1400);
                    } catch (e) {
                        if (timerId) clearInterval(timerId);
                        showNotification('info', i18nTimeUp);
                        setTimeout(() => { window.location.href = reviewFallbackUrl; }, 1600);
                    }
                }

                function tick() {
                    const remaining = Math.ceil((deadlineMs - Date.now()) / 1000);
                    if (remaining <= 0) {
                        triggerAutoFinish();
                        return;
                    }
                    valEl.textContent = formatSec(remaining);
                    applyTone(remaining);

                    if (!warned3Min && totalMinutes > 3 && remaining <= 180) {
                        warned3Min = true;
                        showNotification('info', i18nWarn3Min);
                    }
                }

                tick();
                timerId = setInterval(tick, 500);
            })();
        });
    </script>
@endsection
