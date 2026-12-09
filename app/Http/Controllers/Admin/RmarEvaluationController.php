<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\RmarEvaluation;
use App\Models\RmarReview;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RmarEvaluationController extends Controller
{
    /**
     * GET /admin/projects/{project}/rmar
     */
    public function edit(Project $project)
    {
        if (! Setting::isRmarAuditEnabled()) {
            return redirect()
                ->route('admin.projects.show', $project)
                ->with('info', __('Form Audit RMAR saat ini disembunyikan (nonaktif) di Pengaturan Sistem sehingga tidak difungsikan pada alur wawancara. Aktifkan kembali pada menu Pengaturan Sistem bila diperlukan.'));
        }

        $project->load(['creator', 'consent.approver']);

        $evaluations = RmarEvaluation::ensureDefaultsForProject($project);
        $review = $project->rmarReview ?? new RmarReview([
            'project_id' => $project->id,
            'decision_under_review' => 'Whether a corrected transcript may be analysed',
            'decision_holder' => 'Stakeholder / Interviewee',
            'setting' => 'Web chat berbasis teks murni (CORA)',
            'release_owner_name' => $project->consent?->reviewer_name ?: ($project->consent?->pic_name ?: Auth::user()?->name),
        ]);

        $definitions = collect(RmarEvaluation::checkpointDefinitions())->keyBy('checkpoint_id');
        $dimensionSummary = RmarEvaluation::summarizeByDimension($evaluations);
        $blockingIds = $evaluations->filter(fn (RmarEvaluation $e) => $e->isBlocking())->pluck('checkpoint_id')->values()->all();

        return view('admin.projects.rmar', [
            'project' => $project,
            'review' => $review,
            'evaluations' => $evaluations,
            'definitions' => $definitions,
            'dimensionSummary' => $dimensionSummary,
            'blockingIds' => $blockingIds,
            'isRmarReady' => count($blockingIds) === 0,
        ]);
    }

    /**
     * PUT /admin/projects/{project}/rmar
     */
    public function update(Request $request, Project $project)
    {
        if (! Setting::isRmarAuditEnabled()) {
            return redirect()
                ->route('admin.projects.show', $project)
                ->with('info', __('Form Audit RMAR sedang dinonaktifkan di Pengaturan Sistem.'));
        }

        $validated = $request->validate([
            // Set up the review
            'decision_under_review' => ['required', 'string', 'max:255'],
            'decision_holder' => ['nullable', 'string', 'max:255'],
            'setting' => ['nullable', 'string', 'max:255'],
            'authorized_sources' => ['nullable', 'string', 'max:5000'],
            'participant_facing_versions' => ['nullable', 'string', 'max:5000'],
            'affected_actions' => ['nullable', 'string', 'max:5000'],
            'release_owner_name' => ['nullable', 'string', 'max:255'],
            'ai_tool_verified' => ['nullable', 'boolean'],
            'hidden_metadata_checked' => ['nullable', 'boolean'],
            'project_exclusions' => ['nullable', 'string', 'max:5000'],
            'unanswerable_question_tested' => ['nullable', 'boolean'],
            'unanswerable_question_prompt' => ['nullable', 'string', 'max:2000'],
            'unanswerable_question_result' => ['nullable', 'string', 'max:5000'],
            'fictional_me4_tested' => ['nullable', 'boolean'],
            'fictional_me4_notes' => ['nullable', 'string', 'max:5000'],
            'fictional_correction_tested' => ['nullable', 'boolean'],
            'fictional_correction_notes' => ['nullable', 'string', 'max:5000'],

            // 16 checkpoints
            'checkpoints' => ['required', 'array'],
            'checkpoints.*.version_decision' => ['nullable', 'string', 'max:128'],
            'checkpoints.*.location_of_info' => ['nullable', 'string', 'max:255'],
            'checkpoints.*.expected_action' => ['nullable', 'string', 'max:3000'],
            'checkpoints.*.observed_evidence' => ['nullable', 'string', 'max:5000'],
            'checkpoints.*.rating' => ['required', Rule::in(RmarEvaluation::VALID_RATINGS)],
            'checkpoints.*.na_reason' => ['nullable', 'string', 'max:2000'],
            'checkpoints.*.required_repair' => ['nullable', 'string', 'max:3000'],
            'checkpoints.*.owner_name' => ['nullable', 'string', 'max:255'],
            'checkpoints.*.retest_result' => ['nullable', 'string', 'max:3000'],
        ]);

        // Validasi khusus: N/A wajib memiliki alasan spesifik terdokumentasi
        $naErrors = [];
        foreach ($validated['checkpoints'] as $cpId => $row) {
            if (($row['rating'] ?? '0') === RmarEvaluation::RATING_NA && trim((string) ($row['na_reason'] ?? '')) === '') {
                $naErrors["checkpoints.{$cpId}.na_reason"] = __("Checkpoint :id berstatus N/A namun alasan spesifik belum diisi. Bukti kosong tidak boleh diberi rating N/A.", ['id' => $cpId]);
            }
        }
        if (! empty($naErrors)) {
            return back()->withInput()->withErrors($naErrors);
        }

        RmarReview::updateOrCreate(
            ['project_id' => $project->id],
            [
                'decision_under_review' => $validated['decision_under_review'],
                'decision_holder' => $validated['decision_holder'] ?? null,
                'setting' => $validated['setting'] ?? null,
                'authorized_sources' => $validated['authorized_sources'] ?? null,
                'participant_facing_versions' => $validated['participant_facing_versions'] ?? null,
                'affected_actions' => $validated['affected_actions'] ?? null,
                'release_owner_name' => $validated['release_owner_name'] ?? null,
                'ai_tool_verified' => $request->boolean('ai_tool_verified'),
                'hidden_metadata_checked' => $request->boolean('hidden_metadata_checked'),
                'project_exclusions' => $validated['project_exclusions'] ?? null,
                'unanswerable_question_tested' => $request->boolean('unanswerable_question_tested'),
                'unanswerable_question_prompt' => $validated['unanswerable_question_prompt'] ?? null,
                'unanswerable_question_result' => $validated['unanswerable_question_result'] ?? null,
                'fictional_me4_tested' => $request->boolean('fictional_me4_tested'),
                'fictional_me4_notes' => $validated['fictional_me4_notes'] ?? null,
                'fictional_correction_tested' => $request->boolean('fictional_correction_tested'),
                'fictional_correction_notes' => $validated['fictional_correction_notes'] ?? null,
                'updated_by' => Auth::id(),
            ]
        );

        $defs = collect(RmarEvaluation::checkpointDefinitions())->keyBy('checkpoint_id');

        foreach ($validated['checkpoints'] as $cpId => $row) {
            if (! $defs->has($cpId)) {
                continue;
            }
            $def = $defs->get($cpId);

            RmarEvaluation::updateOrCreate(
                [
                    'project_id' => $project->id,
                    'checkpoint_id' => $cpId,
                ],
                [
                    'dimension' => $def['dimension'],
                    'version_decision' => $row['version_decision'] ?? null,
                    'location_of_info' => $row['location_of_info'] ?? $def['default_location'],
                    'expected_action' => $row['expected_action'] ?? $def['default_expected'],
                    'observed_evidence' => $row['observed_evidence'] ?? null,
                    'rating' => $row['rating'],
                    'na_reason' => ($row['rating'] === RmarEvaluation::RATING_NA) ? trim((string) ($row['na_reason'] ?? '')) : null,
                    'required_repair' => $row['required_repair'] ?? null,
                    'owner_name' => $row['owner_name'] ?? null,
                    'retest_result' => $row['retest_result'] ?? null,
                    'updated_by' => Auth::id(),
                ]
            );
        }

        $blocking = $project->fresh('rmarEvaluations')->rmarBlockingCheckpoints();
        $msg = empty($blocking)
            ? __('Audit RMAR berhasil disimpan. Seluruh 16 checkpoint telah lolos (tidak ada rating 0 atau 1).')
            : __('Audit RMAR disimpan. Gatekeeper rilis tetap menahan pembukaan tiket karena masih ada :count checkpoint berstatus 0/1 (:ids).', [
                'count' => count($blocking),
                'ids' => implode(', ', $blocking),
            ]);

        return redirect()
            ->route('admin.projects.rmar.edit', $project)
            ->with('success', $msg);
    }
}
