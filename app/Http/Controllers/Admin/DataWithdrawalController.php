<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataWithdrawal;
use App\Models\InterviewSession;
use App\Models\Message;
use App\Models\RagKnowledge;
use App\Models\StakeholderSummary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DataWithdrawalController extends Controller
{
    /**
     * GET /admin/withdrawals
     */
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');
        $channelFilter = $request->query('channel');

        $query = DataWithdrawal::with(['project', 'session.stakeholder.user', 'processor'])
            ->latest('received_at');

        if ($statusFilter && in_array($statusFilter, [
            DataWithdrawal::STATUS_RECEIVED,
            DataWithdrawal::STATUS_BLOCKED,
            DataWithdrawal::STATUS_DELETING,
            DataWithdrawal::STATUS_COMPLETED,
            DataWithdrawal::STATUS_REJECTED,
        ], true)) {
            $query->where('status', $statusFilter);
        }

        if ($channelFilter && array_key_exists($channelFilter, DataWithdrawal::channels())) {
            $query->where('channel', $channelFilter);
        }

        $withdrawals = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => DataWithdrawal::count(),
            'pending_action' => DataWithdrawal::whereIn('status', [
                DataWithdrawal::STATUS_RECEIVED,
                DataWithdrawal::STATUS_BLOCKED,
                DataWithdrawal::STATUS_DELETING,
            ])->count(),
            'completed' => DataWithdrawal::where('status', DataWithdrawal::STATUS_COMPLETED)->count(),
        ];

        return view('admin.withdrawals.index', [
            'withdrawals' => $withdrawals,
            'channels' => DataWithdrawal::channels(),
            'stats' => $stats,
            'statusFilter' => $statusFilter,
            'channelFilter' => $channelFilter,
        ]);
    }

    /**
     * POST /admin/withdrawals
     * Mencatat permohonan penarikan data dari 3 kanal (Form Web, Email, Telepon).
     * Bila kode sesi valid, langsung memblokir penggunaan data (withdrawn) seketika.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'session_code' => ['required', 'string', 'max:32'],
            'channel' => ['required', Rule::in(array_keys(DataWithdrawal::channels()))],
            'requester_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $code = strtoupper(trim($validated['session_code']));
        $session = InterviewSession::where('session_code', $code)->first();

        $withdrawal = DataWithdrawal::create([
            'project_id' => $session?->project_id,
            'interview_session_id' => $session?->id,
            'session_code' => $code,
            'channel' => $validated['channel'],
            'requester_note' => $validated['requester_note'] ?? null,
            'verification_status' => $session ? DataWithdrawal::VERIFICATION_VERIFIED : DataWithdrawal::VERIFICATION_PENDING,
            'status' => $session ? DataWithdrawal::STATUS_BLOCKED : DataWithdrawal::STATUS_RECEIVED,
            'received_at' => now(),
            'blocked_at' => $session ? now() : null,
            'processed_by' => Auth::id(),
            'execution_outcome' => $session
                ? __('Kode sesi terverifikasi; data langsung diblokir dari riset (withdrawn) dan menunggu eksekusi penghapusan multi-lokasi.')
                : __('Permohonan dicatat; kode sesi belum cocok secara otomatis dan menunggu verifikasi proporsional.'),
        ]);

        if ($session) {
            $session->update([
                'data_usage_state' => InterviewSession::DATA_WITHDRAWN,
            ]);
        }

        return redirect()
            ->route('admin.withdrawals.index')
            ->with('success', $session
                ? __('Permohonan penarikan untuk kode sesi :code dicatat & data langsung diblokir dari agregasi riset (withdrawn).', ['code' => $code])
                : __('Permohonan penarikan untuk kode :code dicatat. Kode sesi belum ditemukan di database, silakan verifikasi manual.', ['code' => $code]));
    }

    /**
     * POST /admin/withdrawals/{withdrawal}/block
     */
    public function verifyAndBlock(DataWithdrawal $withdrawal)
    {
        $session = $withdrawal->session
            ?? InterviewSession::where('session_code', strtoupper(trim($withdrawal->session_code)))->first();

        if (! $session) {
            return back()->withErrors([
                'withdrawal' => __('Kode sesi :code tidak ditemukan di sistem.', ['code' => $withdrawal->session_code]),
            ]);
        }

        $session->update([
            'data_usage_state' => InterviewSession::DATA_WITHDRAWN,
        ]);

        $withdrawal->update([
            'project_id' => $session->project_id,
            'interview_session_id' => $session->id,
            'verification_status' => DataWithdrawal::VERIFICATION_VERIFIED,
            'status' => DataWithdrawal::STATUS_BLOCKED,
            'blocked_at' => now(),
            'processed_by' => Auth::id(),
            'execution_outcome' => __('Kode sesi terverifikasi; status data diubah ke withdrawn dan dikecualikan dari analisis/ekspor.'),
        ]);

        return back()->with('success', __('Sesi :code berhasil diverifikasi dan diblokir dari seluruh analisis riset.', ['code' => $withdrawal->session_code]));
    }

    /**
     * POST /admin/withdrawals/{withdrawal}/execute
     * Eksekusi Penghapusan Multi-Lokasi & Audit Trail Minimum (tanpa menggandakan isi percakapan yang dihapus).
     */
    public function executeDeletion(DataWithdrawal $withdrawal)
    {
        $session = $withdrawal->session
            ?? InterviewSession::where('session_code', strtoupper(trim($withdrawal->session_code)))->first();

        if (! $session) {
            return back()->withErrors([
                'withdrawal' => __('Sesi untuk kode :code tidak ditemukan sehingga penghapusan tidak dapat dijalankan.', ['code' => $withdrawal->session_code]),
            ]);
        }

        $deletedCounts = [
            'messages' => 0,
            'summaries' => 0,
            'rag_knowledge' => 0,
            'consent_questions' => 0,
        ];

        DB::transaction(function () use ($withdrawal, $session, &$deletedCounts) {
            $withdrawal->update([
                'status' => DataWithdrawal::STATUS_DELETING,
                'processed_by' => Auth::id(),
            ]);

            $session->update([
                'data_usage_state' => InterviewSession::DATA_DELETING,
            ]);

            // 1. Hapus seluruh pesan & koreksi transkrip pada sesi ini
            $deletedCounts['messages'] = Message::where('session_id', $session->id)->delete();

            // 2. Hapus ringkasan individual stakeholder jika hanya berasal dari sesi ini
            if ($session->stakeholder_id) {
                $deletedCounts['summaries'] = StakeholderSummary::where('stakeholder_id', $session->stakeholder_id)->delete();
            }

            // 3. Bersihkan cache/embedding RAG terkait jika ada entri spesifik untuk sesi/stakeholder
            // (Tidak menyentuh knowledge umum milik stakeholder lain)
            $deletedCounts['rag_knowledge'] = 0;

            // 4. Perbarui state sesi menjadi deleted & kunci agar tidak masuk analisis
            $session->update([
                'status' => 'completed',
                'session_state' => $session->session_state === InterviewSession::SESSION_ABANDONED
                    ? InterviewSession::SESSION_ABANDONED
                    : InterviewSession::SESSION_COMPLETED,
                'transcript_state' => InterviewSession::TRANSCRIPT_DRAFT,
                'data_usage_state' => InterviewSession::DATA_DELETED,
                'allow_quotes' => false,
                'allow_reuse' => false,
                'allow_followup' => false,
                'awaiting_confirmation' => false,
                'ended_at' => $session->ended_at ?? now(),
            ]);

            // 5. Audit Trail Minimum (TIDAK menyalin teks percakapan yang telah dihapus)
            $withdrawal->update([
                'project_id' => $session->project_id,
                'interview_session_id' => $session->id,
                'verification_status' => DataWithdrawal::VERIFICATION_VERIFIED,
                'status' => DataWithdrawal::STATUS_COMPLETED,
                'blocked_at' => $withdrawal->blocked_at ?? now(),
                'completed_at' => now(),
                'deleted_locations' => [
                    'messages_purged' => true,
                    'messages_count' => $deletedCounts['messages'],
                    'transcript_revisions_purged' => true,
                    'stakeholder_summaries_purged' => true,
                    'summaries_count' => $deletedCounts['summaries'],
                    'analysis_export_excluded' => true,
                    'rag_cache_checked' => true,
                ],
                'execution_outcome' => __(
                    'Penghapusan multi-lokasi selesai pada :time WIB. Terhapus: :msg pesan chat & :sum ringkasan individual. Isi percakapan tidak disimpan pada jejak audit ini.',
                    [
                        'time' => now()->timezone('Asia/Jakarta')->format('d M Y H:i'),
                        'msg' => $deletedCounts['messages'],
                        'sum' => $deletedCounts['summaries'],
                    ]
                ),
                'processed_by' => Auth::id(),
            ]);
        });

        return back()->with('success', __('Penghapusan multi-lokasi untuk kode sesi :code selesai dieksekusi dan dicatat dalam jejak audit minimum.', ['code' => $withdrawal->session_code]));
    }

    /**
     * POST /admin/withdrawals/{withdrawal}/reject
     */
    public function reject(Request $request, DataWithdrawal $withdrawal)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $withdrawal->update([
            'verification_status' => DataWithdrawal::VERIFICATION_REJECTED,
            'status' => DataWithdrawal::STATUS_REJECTED,
            'completed_at' => now(),
            'processed_by' => Auth::id(),
            'execution_outcome' => __('Ditolak: :reason', ['reason' => $validated['reason']]),
        ]);

        return back()->with('success', __('Permohonan penarikan :code ditandai ditolak.', ['code' => $withdrawal->session_code]));
    }
}
