<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\InterviewSession;
use App\Models\Stakeholder;
use App\Models\Ticket;
use App\Services\PersonaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthTicketController extends Controller
{
    protected PersonaService $personaService;

    public function __construct(PersonaService $personaService)
    {
        $this->personaService = $personaService;
    }

    /**
     * Tampilkan form tiket + latar belakang.
     * Route: GET /ticket  → name: ticket.form
     */
    public function showTicketForm()
    {
        $user = Auth::user();

        // Ambil semua stakeholder record milik user ini (bisa beberapa project/tiket)
        $stakeholderIds = Stakeholder::where('user_id', $user->id)->pluck('id');

        // Ambil semua session wawancara terkait stakeholder-stakeholder tersebut
        $sessions = InterviewSession::whereIn('stakeholder_id', $stakeholderIds)
            ->whereHas('stakeholder', function ($q) {
                $q->whereNotNull('ticket_id');
            })
            ->with(['project.consent', 'stakeholder.summary']) // pastikan relasi ada
            ->orderByDesc('started_at')
            ->get();

        return view('stakeholder.ticket_form', compact('sessions'));
    }

    /**
     * Proses tiket + latar belakang, buat Stakeholder & Session + Persona.
     * Route: POST /ticket → name: ticket.handle
     */
    public function handleTicket(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'bg_role' => 'required|string',
            'bg_pain' => 'required|string',
            'bg_goal' => 'required|string',
            'bg_tech' => 'required|string',
            'bg_motivation' => 'required|string',
        ]);

        // Gabungkan input terstruktur menjadi satu string background (DEPRECATED: Now saved to individual columns)
        // $background = "Peran & Rutinitas: " . $request->bg_role . "\n\n" . ...

        // 1. Cari tiket
        $ticket = Ticket::where('code', $request->code)->first();

        if (! $ticket) {
            return back()->withErrors(['code' => __('Tiket tidak ditemukan.')])->withInput();
        }

        // 2. Cek Validasi Waktu Mulai & Cek Stakeholder yang Sudah Pernah Bergabung
        $now = now();
        $startTime = $ticket->start_time;
        $endTime = $ticket->end_time ?? $ticket->expires_at; // Fallback ke expires_at jika end_time null
        $user = Auth::user();

        if ($startTime && $now->lt($startTime)) {
            return back()->withErrors(['code' => __('Tiket belum bisa digunakan. Wawancara baru dibuka pada :time.', ['time' => $startTime->format('d M Y H:i')])])->withInput();
        }

        // 2b. Cek otorisasi tiket (jika tiket dibatasi untuk user tertentu)
        if ($ticket->users()->exists()) {
            if (! $ticket->users()->where('user_id', $user->id)->exists()) {
                return back()->withErrors(['code' => __('Tiket ini bersifat privat dan Anda tidak terdaftar sebagai penerima tiket ini.')])->withInput();
            }
        }

        // 3. Cek apakah user ini sudah pernah jadi stakeholder untuk tiket + project ini
        $existingStakeholder = Stakeholder::where('user_id', $user->id)
            ->where('project_id', $ticket->project_id)
            ->where('ticket_id', $ticket->id)
            ->first();

        $hasActiveSession = $existingStakeholder
            ? InterviewSession::where('stakeholder_id', $existingStakeholder->id)
                ->where('project_id', $ticket->project_id)
                ->where('status', 'ongoing')
                ->exists()
            : false;

        // Jadwal kedaluwarsa tiket hanya membatasi aktivasi baru; sesi wawancara yang sudah berjalan mengikuti Perkiraan Durasi AI-Consent.
        if (! $hasActiveSession && $endTime && $now->gt($endTime)) {
            return back()->withErrors(['code' => __('Tiket sudah kadaluarsa (berakhir pada :time).', ['time' => $endTime->format('d M Y H:i')])])->withInput();
        }

        if (! $existingStakeholder) {
            // User baru untuk tiket ini → cek kuota max_uses

            // Hitung berapa stakeholder yang sudah memakai tiket ini
            $currentUses = Stakeholder::where('ticket_id', $ticket->id)->count();

            if ($currentUses >= $ticket->max_uses) {
                return back()->withErrors([
                    'code' => __('Tiket ini sudah mencapai batas penggunaan (maksimal :max pengguna).', ['max' => $ticket->max_uses]),
                ])->withInput();
            }

            // Buat stakeholder baru (pemakaian tiket baru)
            $stakeholder = Stakeholder::create([
                'user_id' => $user->id,
                'project_id' => $ticket->project_id,
                'ticket_id' => $ticket->id,
                'role_label' => $ticket->label ?? 'Stakeholder',
                // 'background' => $background, // Removed
                'daily_routine' => $request->bg_role,
                'current_constraints' => $request->bg_pain,
                'future_expectations' => $request->bg_goal,
                'tech_literacy' => $request->bg_tech,
                'personal_story' => $request->bg_role,
                'motivation' => $request->bg_motivation,
            ]);
        } else {
            // User lama pakai tiket yang sama → Update data terbaru
            $stakeholder = $existingStakeholder;

            $stakeholder->update([
                // 'background' => $background, // Removed
                'daily_routine' => $request->bg_role,
                'current_constraints' => $request->bg_pain,
                'future_expectations' => $request->bg_goal,
                'tech_literacy' => $request->bg_tech,
                'personal_story' => $request->bg_role,
                'motivation' => $request->bg_motivation,
            ]);

            // Hapus persona lama agar digenerate ulang dengan data baru
            $stakeholder->personas()->where('project_id', $ticket->project_id)->delete();
        }

        $stakeholderId = $stakeholder->id;
        $useProtoPersona = $ticket->use_proto_persona ?? true;

        if ($useProtoPersona) {
            try {
                $freshStakeholder = Stakeholder::with(['project', 'user'])->find($stakeholderId);
                if ($freshStakeholder) {
                    app(PersonaService::class)->ensurePersonaForStakeholderProject($freshStakeholder);
                }
            } catch (\Throwable $e) {
                Log::warning('Gagal generate persona', [
                    'stakeholder_id' => $stakeholderId,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // 5. Cari session wawancara yang masih ongoing untuk stakeholder ini
        $session = InterviewSession::where('stakeholder_id', $stakeholder->id)
            ->where('project_id', $ticket->project_id)
            ->where('status', 'ongoing')
            ->first();

        if (! $session) {
            // Kalau belum ada session ongoing, buat baru dalam status pending_consent (Consent Gateway)
            $session = InterviewSession::create([
                'stakeholder_id' => $stakeholder->id,
                'project_id' => $ticket->project_id,
                'status' => 'ongoing',
                'session_state' => InterviewSession::SESSION_PENDING_CONSENT,
                'transcript_state' => InterviewSession::TRANSCRIPT_DRAFT,
                'data_usage_state' => InterviewSession::DATA_HELD,
                'started_at' => now(),
            ]);
        }

        // 6. Arahkan ke AI-Consent Gateway terlebih dahulu jika persetujuan belum diberikan
        if ($session->requiresConsentGateway()) {
            return redirect()->route('interview.consent.show', $session->id);
        }

        return redirect()->route('interview.show', $session->id);
    }
}
