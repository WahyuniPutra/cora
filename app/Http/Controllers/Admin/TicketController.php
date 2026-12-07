<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Stakeholder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\InterviewTicketMail;

class TicketController extends Controller
{
    /**
     * GET /admin/projects/{project}/tickets
     */
    public function index(Project $project)
    {
        $tickets = $project->tickets()->latest()->get();

        // stakeholder untuk dropdown (jika ingin pilih user)
        $stakeholders = User::where('role', 'stakeholder')
            ->orderBy('name')
            ->get();

        return view('admin.tickets.index', compact('project', 'tickets', 'stakeholders'));
    }

    /**
     * POST /admin/projects/{project}/tickets
     */
    public function store(Request $request, Project $project)
    {
        // Gatekeeper Tahap 1: Blokir publikasi tiket jika AI-Consent belum lengkap & disetujui peneliti
        if (! $project->isConsentReadyForRelease()) {
            return back()
                ->withInput()
                ->withErrors([
                    'consent' => __('Publikasi tiket diblokir: Konfigurasi AI-Consent untuk proyek ini belum lengkap atau belum berstatus Disetujui Peneliti. Silakan lengkapi dan setujui pada halaman Konfigurasi AI-Consent terlebih dahulu.'),
                ]);
        }

        // Gatekeeper Tahap 2 (RMAR): Blokir publikasi tiket jika ada checkpoint RMAR bernilai 0 atau 1
        if (! $project->isRmarReadyForRelease(false)) {
            $blockingIds = $project->rmarBlockingCheckpoints();

            return back()
                ->withInput()
                ->withErrors([
                    'rmar' => __('Publikasi tiket diblokir oleh Gatekeeper RMAR: masih ada checkpoint berstatus rating 0/1 atau N/A tanpa alasan (:ids). Selesaikan perbaikan dan uji ulang pada halaman Audit RMAR terlebih dahulu.', [
                        'ids' => implode(', ', $blockingIds),
                    ]),
                ]);
        }

        $data = $request->validate([
            'label' => 'required|string|max:255',
            'max_uses' => 'nullable|integer|min:1',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'goal' => 'required|string',
            'use_proto_persona' => 'nullable|boolean',
            'users' => 'required|array|min:1',
            'users.*' => 'exists:users,id',
        ], [
            'end_time.after' => __('Waktu selesai harus setelah waktu mulai (pastikan ada rentang waktu).'),
        ]);

        // Max uses disesuaikan dengan jumlah stakeholder yang dipilih
        $maxUses = count($data['users']);
        $useProtoPersona = $request->has('use_proto_persona')
            ? $request->boolean('use_proto_persona')
            : true;

        $ticket = Ticket::create([
            'project_id' => $project->id,
            'label' => $data['label'],
            'max_uses' => $maxUses,
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'expires_at' => $data['end_time'], // Fallback ke legacy column
            'goal' => $data['goal'],
            'use_proto_persona' => $useProtoPersona,
        ]);

        if (!empty($data['users'])) {
            $now = now();
            $rows = [];

            foreach ($data['users'] as $userId) {
                $user = User::find($userId);
                if ($user) {
                    Mail::to($user->email)
                        ->queue(new InterviewTicketMail($ticket, $user));

                    $rows[] = [
                        'ticket_id' => $ticket->id,
                        'user_id' => $user->id,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if (!empty($rows)) {
                DB::table('ticket_users')->upsert(
                    $rows,
                    ['ticket_id', 'user_id'],
                    []
                );
            }
        }

        return back()->with(
            'success',
            __('Tiket berhasil dibuat dengan kode: :code', ['code' => $ticket->code])
        );
    }

    public function resend(Request $request, Ticket $ticket)
    {
        $stakeholderUserIds = Stakeholder::where('ticket_id', $ticket->id)
            ->pluck('user_id')
            ->toArray();

        $invitedUserIds = DB::table('ticket_users')
            ->where('ticket_id', $ticket->id)
            ->pluck('user_id')
            ->toArray();

        $userIds = array_unique(array_merge($stakeholderUserIds, $invitedUserIds));

        if (empty($userIds)) {
            return back()->withErrors([
                'users' => __('Belum ada penerima yang terkait dengan tiket ini.'),
            ]);
        }

        $users = User::whereIn('id', $userIds)->get();

        foreach ($users as $user) {
            Mail::to($user->email)
                ->queue(new InterviewTicketMail($ticket, $user));
        }

        return back()->with('success', __('Email berhasil dikirim ulang.'));
    }


    /**
     * DELETE /admin/tickets/{ticket}
     */
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return back()->with('success', __('Tiket berhasil dihapus.'));
    }
}
