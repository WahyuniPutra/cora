<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use App\Models\User;
use App\Services\GeminiClient;
use App\Services\InterviewSessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class InterviewController extends Controller
{
    public function __construct(
        protected InterviewSessionService $interviewService,
        protected GeminiClient $llm
    ) {}

    /**
     * Tampilkan room chat.
     */
    public function show(InterviewSession $session)
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }
        $user = User::findOrFail($userId);

        // Pastikan session ini milik stakeholder yang login
        if ($session->stakeholder->user_id !== $user->id) {
            abort(403);
        }

        $messages = $session->messages()
            ->orderBy('created_at')
            ->get();

        if ($messages->isEmpty()) {
            $hour = now()->setTimezone('Asia/Jakarta')->hour;
            $greetingTime = match (true) {
                $hour >= 4 && $hour < 11 => 'Selamat Pagi',
                $hour >= 11 && $hour < 15 => 'Selamat Siang',
                $hour >= 15 && $hour < 18 => 'Selamat Sore',
                default => 'Selamat Malam',
            };

            $name = $session->stakeholder->user->name ?? 'Bapak/Ibu';
            $projectName = $session->project->name ?? 'project ini';
            $greeting = "{$greetingTime} Bapak/Ibu {$name}! Untuk memulai, bisa ceritakan bagaimana proses kerja Anda saat ini yang paling terkait dengan \"{$projectName}\"?";

            $session->messages()->create([
                'sender' => 'agent',
                'content' => $greeting,
                'is_question' => true,
            ]);

            $messages = $session->messages()
                ->orderBy('created_at')
                ->get();
        }

        // Info tiket & status
        $ticket = $session->stakeholder->ticket;
        if (! $ticket) {
            abort(404);
        }

        // Cek validasi waktu
        $now = now();
        $startTime = $ticket->start_time;
        $endTime = $ticket->end_time ?? $ticket->expires_at;

        $isNotStarted = $startTime && $now->lt($startTime);
        $isExpired = $endTime && $now->gt($endTime);

        // Boleh kirim pesan kalau:
        // - status masih ongoing
        // - tiket SUDAH mulai DAN BELUM expired
        $canInteract = ! $isNotStarted && ! $isExpired && $session->status === 'ongoing';

        return view('stakeholder.interview', [
            'session' => $session,
            'messages' => $messages,
            'canInteract' => $canInteract,
            'isExpired' => $isExpired,
            'isNotStarted' => $isNotStarted,
            'startTime' => $startTime,
            'awaitingConfirm' => $session->awaiting_confirmation,
        ]);
    }

    /**
     * Kirim pesan stakeholder + kelola mode normal / konfirmasi summary.
     */
    public function sendMessage(Request $request, InterviewSession $session)
    {
        $request->validate([
            'content' => 'required|string',
        ]);

        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }
        $user = User::findOrFail($userId);

        if ($session->stakeholder->user_id !== $user->id) {
            abort(403);
        }

        $ticket = $session->stakeholder->ticket;
        if (! $ticket) {
            abort(404);
        }

        // Cek validasi waktu
        $now = now();
        $startTime = $ticket->start_time;
        $endTime = $ticket->end_time ?? $ticket->expires_at;

        $isNotStarted = $startTime && $now->lt($startTime);
        $isExpired = $endTime && $now->gt($endTime);

        // 1) Kalau sesi sudah completed → tidak boleh kirim pesan
        if ($session->status === 'completed') {
            if ($request->wantsJson()) {
                return response()->json([
                    'error' => __('Sesi ini sudah diakhiri.'),
                ], 422);
            }

            return back()->withErrors([
                'content' => __('Sesi ini sudah diakhiri. Anda masih bisa melihat riwayat, tetapi tidak dapat mengirim pesan baru.'),
            ]);
        }

        // 2) Kalau tiket BELUM MULAI → tolak
        if ($isNotStarted) {
            if ($request->wantsJson()) {
                return response()->json([
                    'error' => __('Wawancara belum dimulai.'),
                ], 422);
            }

            return back()->withErrors([
                'content' => __('Sesi wawancara belum dimulai. Silakan kembali pada :time.', ['time' => $startTime->format('d M Y H:i')]),
            ]);
        }

        // 3) Kalau tiket EXPIRED → tolak
        if ($isExpired) {
            if ($request->wantsJson()) {
                return response()->json([
                    'error' => __('Tiket expired.'),
                ], 422);
            }

            return back()->withErrors([
                'content' => __('Tiket Anda sudah kadaluarsa. Riwayat sesi ini masih dapat dilihat, namun pesan baru tidak dapat dikirim.'),
            ]);
        }

        $text = trim($request->input('content'));
        $lastId = 0;

        // 3) Mode KONFIRMASI ringkasan
        if ($session->awaiting_confirmation) {
            // Simpan jawaban stakeholder ke chat
            $msg = $session->messages()->create([
                'sender' => 'stakeholder',
                'content' => $text,
            ]);
            $lastId = $msg->id;

            $lower = mb_strtolower($text, 'UTF-8');

            // Deteksi YA yang kuat
            $containsYa = preg_match('/\b(ya|iya|yap|yup|yes|yeah|yep|sure|ok|okay|correct)\b/u', $lower);
            $containsSudah = str_contains($lower, 'sudah');
            $containsCukup = str_contains($lower, 'cukup');
            $containsYesPhrase = str_contains($lower, 'that is all')
                || str_contains($lower, "that's all")
                || str_contains($lower, 'nothing else')
                || str_contains($lower, 'no more');

            // Deteksi NO yang kuat / Koreksi / Tambahan
            $containsBelum = str_contains($lower, 'belum');
            $containsKurang = str_contains($lower, 'kurang');
            $containsTidakPuas = str_contains($lower, 'tidak puas')
                || str_contains($lower, 'tidak sesuai')
                || str_contains($lower, 'tidak menggambarkan');
            $containsNo = preg_match('/\b(no|nope|nah)\b/u', $lower);
            $containsNotYet = str_contains($lower, 'not yet')
                || str_contains($lower, 'not complete')
                || str_contains($lower, 'not accurate')
                || str_contains($lower, 'missing');

            // Tambahan kata kunci indikasi user ingin lanjut bicara
            $containsLanjut = str_contains($lower, 'tambah')
                || str_contains($lower, 'ingin')
                || str_contains($lower, 'sebenarnya')
                || str_contains($lower, 'tapi')
                || str_contains($lower, 'namun')
                || str_contains($lower, 'koreksi')
                || str_contains($lower, 'salah')
                || str_contains($lower, 'ubah')
                || str_contains($lower, 'ganti')
                || str_contains($lower, 'lupa')
                || str_contains($lower, 'ketinggalan');
            $containsContinue = str_contains($lower, 'add')
                || str_contains($lower, 'actually')
                || str_contains($lower, 'but')
                || str_contains($lower, 'however')
                || str_contains($lower, 'correction')
                || str_contains($lower, 'wrong')
                || str_contains($lower, 'change')
                || str_contains($lower, 'forgot')
                || str_contains($lower, 'continue');

            // "tidak ada tambahan" sering sebenarnya YES
            $containsTidakAdaTambahan = str_contains($lower, 'tidak ada tambahan')
                || str_contains($lower, 'tidak ada yang perlu ditambahkan')
                || str_contains($lower, 'cukup itu saja')
                || str_contains($lower, 'sudah cukup');
            $containsNoMore = str_contains($lower, 'no additional')
                || str_contains($lower, 'no need to add')
                || $containsYesPhrase;

            // Aturan:
            // - Kalau ada kata "belum", "kurang", "tidak puas/sesuai" → NO (Lanjut sesi)
            // - Kalau ada indikasi user ingin nambah info (containsLanjut) → NO (Lanjut sesi)
            // - Kalau ada "tidak ada tambahan" → YES (override 'tidak')
            // - Kalau ada "ya/sudah/cukup" dan TIDAK ada sinyal NO → YES

            $isNo = ($containsBelum || $containsKurang || $containsTidakPuas || $containsLanjut || $containsNo || $containsNotYet || $containsContinue) && ! $containsTidakAdaTambahan && ! $containsNoMore;

            $isYes = $containsTidakAdaTambahan
                || $containsNoMore
                || (
                    ($containsYa || $containsSudah || $containsCukup)
                    && ! $isNo   // jangan bertabrakan dengan NO kuat
                );

            // Logika Fallback: Jika teks cukup panjang (> 5 kata) dan tidak terdeteksi YES secara eksplisit,
            // asumsikan itu adalah informasi deskriptif tambahan -> Lanjut sesi.
            if (! $isYes && ! $isNo && str_word_count($text) > 5) {
                $isNo = true;
            }

            // Jawaban "ya" → akhiri sesi
            if ($isYes && ! $isNo) {
                $session->update([
                    'status' => 'completed',
                    'awaiting_confirmation' => false,
                    'ended_at' => now(),
                ]);

                $session->messages()->create([
                    'sender' => 'agent',
                    'content' => __('Terima kasih, sesi wawancara telah diakhiri. Ringkasan kebutuhan Anda akan digunakan sebagai dasar perancangan sistem.'),
                ]);

                if ($request->wantsJson()) {
                    session()->flash('success', __('Sesi wawancara telah diakhiri berdasarkan konfirmasi Anda.'));

                    return response()->json([
                        'redirect' => route('interview.show', $session->id),
                    ]);
                }

                return redirect()
                    ->route('interview.show', $session->id)
                    ->with('success', __('Sesi wawancara telah diakhiri berdasarkan konfirmasi Anda.'));
            }

            // Jawaban "tidak" → lanjutkan sesi lagi (kembali ke mode normal)
            if ($isNo && ! $isYes) {
                $session->update([
                    'awaiting_confirmation' => false,
                ]);

                // Agen lanjut menggali dengan pertanyaan baru (Manual override untuk menghindari pertanyaan tentang "rangkuman")
                $session->messages()->create([
                    'sender' => 'agent',
                    'content' => __('Baik, mari kita lanjutkan. Bagian mana dari proses kerja atau kebutuhan Anda yang menurut Anda belum kita bahas secara mendalam?'),
                    'is_question' => true,
                ]);

                if ($request->wantsJson()) {
                    $newMessages = $session->messages()->where('id', '>', $lastId)->get();

                    return response()->json([
                        'messages' => $newMessages,
                        'notification' => [
                            'type' => 'info',
                            'message' => __('Sesi dilanjutkan kembali untuk menggali kebutuhan lebih dalam.'),
                        ],
                    ]);
                }

                return redirect()
                    ->route('interview.show', $session->id)
                    ->with('info', __('Sesi dilanjutkan kembali untuk menggali kebutuhan lebih dalam.'));
            }

            // Jawaban ambigu → agen minta klarifikasi
            $session->messages()->create([
                'sender' => 'agent',
                'content' => __('Terima kasih. Apakah ringkasan tadi sudah cukup menggambarkan kebutuhan Anda, atau masih ada hal penting yang perlu ditambahkan?'),
                'is_question' => true,
            ]);

            if ($request->wantsJson()) {
                $newMessages = $session->messages()->where('id', '>', $lastId)->get();

                return response()->json([
                    'messages' => $newMessages,
                ]);
            }

            return redirect()->route('interview.show', $session->id);
        }

        $msg = $session->messages()->create([
            'sender' => 'stakeholder',
            'content' => $text,
        ]);
        $lastId = $msg->id;

        if ($request->wantsJson()) {
            $sessionId = $session->id;

            dispatch(function () use ($sessionId) {
                $session = InterviewSession::with(['stakeholder.user', 'stakeholder.ticket', 'project'])->find($sessionId);
                if (! $session || $session->status !== 'ongoing') {
                    return;
                }

                try {
                    set_time_limit(120);

                    $service = app(InterviewSessionService::class);

                    if ($service->shouldEndBasedOnGoal($session)) {
                        $service->generateAndStoreSummary($session);

                        return;
                    }

                    $result = $service->handleTurn($session);
                    if (! $result) {
                        $session->messages()->create([
                            'sender' => 'agent',
                            'content' => __('Baik. Untuk memperjelas, bagian mana dari proses kerja Anda yang paling sering menyita waktu atau paling sering menimbulkan kendala?'),
                            'is_question' => true,
                        ]);
                    }
                } catch (\Throwable $e) {
                    Log::error('Async interview generation failed', [
                        'session_id' => $sessionId,
                        'error' => $e->getMessage(),
                    ]);

                    try {
                        $session->messages()->create([
                            'sender' => 'agent',
                            'content' => __('Baik, saya tangkap. Untuk melanjutkan, bisa ceritakan contoh kasus terbaru yang Anda alami terkait proses tersebut (kapan terjadi dan apa dampaknya)?'),
                            'is_question' => true,
                        ]);
                    } catch (\Throwable $e2) {
                    }
                }
            })->afterResponse();

            return response()->json([
                'processing' => true,
                'poll_url' => route('interview.poll', $session->id, false),
                'after_id' => $lastId,
            ], 202);
        }

        return redirect()->route('interview.show', $session->id);
    }

    public function poll(Request $request, InterviewSession $session)
    {
        if (! $request->expectsJson()) {
            abort(404);
        }

        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }
        $user = User::findOrFail($userId);

        if ($session->stakeholder->user_id !== $user->id) {
            abort(403);
        }

        if (! $session->stakeholder->ticket) {
            abort(404);
        }

        $afterId = (int) $request->query('after_id', 0);

        $newMessages = $session->messages()
            ->where('id', '>', $afterId)
            ->where(function ($q) {
                $q->where('sender', 'stakeholder')
                    ->orWhere(function ($q2) {
                        $q2->where('sender', 'agent')
                            ->where(function ($q3) {
                                $q3->where('is_question', false)
                                    ->orWhere('validated', true);
                            });
                    });
            })
            ->orderBy('id')
            ->get();

        return response()->json([
            'messages' => $newMessages,
        ]);
    }

    /**
     * (Opsional) Halaman ringkasan (kalau mau dipisah dari chat).
     */
    public function summary(InterviewSession $session)
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }
        $user = User::findOrFail($userId);
        if ($session->stakeholder->user_id !== $user->id) {
            abort(403);
        }

        $messages = $session->messages()
            ->orderBy('created_at')
            ->get();

        $stakeholder = $session->stakeholder;
        $summary = $stakeholder->summary?->summary ?? null;

        return view('stakeholder.interview_summary', compact('session', 'messages', 'summary'));
    }

    /**
     * Tombol "Akhiri wawancara" → generate ringkasan + simpan ke stakeholder_summaries
     * dan set sesi ke mode menunggu konfirmasi.
     */
    public function requestEnd(InterviewSession $session, Request $request)
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }
        $user = User::findOrFail($userId);
        if ($session->stakeholder->user_id !== $user->id) {
            abort(403);
        }

        if ($session->status === 'completed') {
            return redirect()
                ->route('interview.show', $session->id)
                ->with('info', __('Sesi ini sudah diakhiri.'));
        }

        try {
            $this->interviewService->generateAndStoreSummary($session);
        } catch (\Throwable $e) {
            return back()->withErrors(['end' => 'Gagal membuat ringkasan: '.$e->getMessage()]);
        }

        return redirect()
            ->route('interview.show', $session->id)
            ->with('success', __('Ringkasan wawancara telah disimpan dan dikirim. Silakan konfirmasi melalui chat.'));
    }

    /**
     * Menampilkan daftar semua sesi wawancara milik stakeholder ini.
     */
    public function index()
    {
        $userId = Auth::id();
        if (! $userId) {
            abort(403);
        }
        $user = User::findOrFail($userId);

        // Ambil stakeholder (user ini bisa punya beberapa project)
        $stakeholders = $user->stakeholders()->with(['project', 'sessions'])->get();

        // Ambil semua session wawancara dari semua project
        $sessions = InterviewSession::whereIn(
            'stakeholder_id',
            $stakeholders->pluck('id')
        )
            ->whereHas('stakeholder', function ($q) {
                $q->whereNotNull('ticket_id');
            })
            ->with(['project', 'messages', 'stakeholder.ticket']) // Load ticket untuk cek expired
            ->latest()
            ->get();

        // Lazy update status expired di list
        foreach ($sessions as $s) {
            $t = $s->stakeholder->ticket;
            $endTime = $t ? ($t->end_time ?? $t->expires_at) : null;

            if ($t && $endTime && now()->gt($endTime) && $s->status !== 'completed') {
                $s->update([
                    'status' => 'completed',
                    'ended_at' => $s->ended_at ?? now(),
                ]);
            }
        }

        return view('stakeholder.interview_index', compact('sessions'));
    }
}
