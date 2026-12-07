<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectConsent;
use App\Services\ConsentDocumentExtractorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProjectConsentController extends Controller
{
    /**
     * Tampilkan halaman konfigurasi AI-Consent untuk sebuah Project.
     */
    public function edit(Project $project)
    {
        $project->load(['creator', 'consent.approver']);

        $activeProvider = strtolower((string) config('gemini.provider', 'gemini'));
        $defaultAiTool = $activeProvider === 'openai' ? 'CORA / OpenAI API' : 'CORA / Google Gemini';
        $defaultAiModel = $activeProvider === 'openai'
            ? (string) config('openai.model', 'gpt-4o-mini')
            : (string) config('gemini.fast_model', 'gemini-2.5-flash');

        $consent = $project->consent ?? new ProjectConsent([
            'project_id' => $project->id,
            'version' => '1.0',
            'status' => ProjectConsent::STATUS_DRAFT,
            'study_title' => $project->name,
            'quotes_option_enabled' => true,
            'reuse_option_enabled' => true,
            'draft_ai_tool' => $defaultAiTool,
            'draft_ai_model' => $defaultAiModel,
            'draft_version' => 'draft-1.0',
            'intended_user_feedback_status' => ProjectConsent::FEEDBACK_NOT_TESTED,
        ]);

        return view('admin.projects.consent', [
            'project' => $project,
            'consent' => $consent,
            'missingFields' => $consent->missingRequiredFields(),
            'conflictWarnings' => $consent->conflictWarnings(),
            'advisoryWarnings' => $consent->advisoryWarnings(),
            'completionPct' => $consent->completionPercentage(),
            'triggerOptions' => ProjectConsent::triggerOptions(),
            'whoCheckedIt' => $consent->whoCheckedItDetails(),
            'previewPassages' => $consent->stakeholderPreviewPassages(),
        ]);
    }

    /**
     * ME4 ("Review before release"): Halaman preview persis tampilan stakeholder
     * dengan kontrol edit/tolak per bagian (passage-by-passage) sebelum sign-off.
     */
    public function preview(Project $project)
    {
        $project->load(['creator', 'consent.approver']);

        $consent = $project->consent;
        if (! $consent) {
            return redirect()
                ->route('admin.projects.consent.edit', $project)
                ->withErrors(['consent' => __('Simpan draft konfigurasi AI-Consent terlebih dahulu sebelum membuka preview ME4.')]);
        }

        return view('admin.projects.consent_preview', [
            'project' => $project,
            'consent' => $consent,
            'passages' => $consent->stakeholderPreviewPassages(),
            'whoCheckedIt' => $consent->whoCheckedItDetails(),
            'publishedSnapshot' => $consent->published_snapshot,
            'missingFields' => $consent->missingRequiredFields(),
            'conflictWarnings' => $consent->conflictWarnings(),
            'advisoryWarnings' => $consent->advisoryWarnings(),
        ]);
    }

    /**
     * ME4: Simpan hasil review per bagian (edit / approve / reject passage)
     * dan koreksi teks persis tanpa mempublikasikan versi yang belum ditandatangani.
     */
    public function reviewPassages(Request $request, Project $project)
    {
        $consent = $project->consent;
        if (! $consent) {
            return redirect()
                ->route('admin.projects.consent.edit', $project)
                ->withErrors(['consent' => __('Konfigurasi AI-Consent belum tersedia.')]);
        }

        $validated = $request->validate([
            'stakeholder_opening_notice' => ['nullable', 'string', 'max:10000'],
            'quotes_option_desc' => ['nullable', 'string', 'max:3000'],
            'reuse_option_desc' => ['nullable', 'string', 'max:3000'],
            'reviewer_name' => ['nullable', 'string', 'max:255'],
            'reviewer_contact' => ['nullable', 'string', 'max:255'],
            'review_decision_notes' => ['nullable', 'string', 'max:5000'],
            'passage_reviews' => ['nullable', 'array'],
            'passage_reviews.*.status' => ['required', Rule::in(['approved', 'edited', 'rejected'])],
            'passage_reviews.*.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $hasRejected = false;
        $cleanReviews = [];
        foreach (($validated['passage_reviews'] ?? []) as $key => $item) {
            $status = $item['status'] ?? 'approved';
            if ($status === 'rejected') {
                $hasRejected = true;
            }
            $cleanReviews[(string) $key] = [
                'status' => $status,
                'notes' => trim((string) ($item['notes'] ?? '')),
                'reviewed_by' => Auth::user()?->name,
                'reviewed_at' => now()->toIso8601String(),
            ];
        }

        if ($request->has('stakeholder_opening_notice')) {
            $consent->stakeholder_opening_notice = $validated['stakeholder_opening_notice'];
        }
        if ($request->has('quotes_option_desc')) {
            $consent->quotes_option_desc = $validated['quotes_option_desc'];
        }
        if ($request->has('reuse_option_desc')) {
            $consent->reuse_option_desc = $validated['reuse_option_desc'];
        }
        if (! empty($validated['reviewer_name'])) {
            $consent->reviewer_name = $validated['reviewer_name'];
        }
        if (! empty($validated['reviewer_contact'])) {
            $consent->reviewer_contact = $validated['reviewer_contact'];
        }

        $consent->passage_reviews = $cleanReviews;
        $consent->preview_checked_at = now();
        $consent->review_decision_notes = $validated['review_decision_notes'] ?? $consent->review_decision_notes;
        $consent->review_decision = $hasRejected ? ProjectConsent::REVIEW_REJECTED : ProjectConsent::REVIEW_HELD;

        // Perubahan redaksi dari preview selalu kembali ke Draft hingga di-sign-off secara eksplisit
        $consent->status = ProjectConsent::STATUS_DRAFT;
        $consent->approved_by = null;
        $consent->approved_at = null;
        $consent->save();

        $msg = $hasRejected
            ? __('Hasil review ME4 disimpan. Karena masih ada bagian berstatus Ditolak (Rejected), versi ini ditahan hingga diperbaiki.')
            : __('Hasil review & koreksi preview ME4 tersimpan sebagai Draft. Klik "Setujui & Aktifkan" untuk menerbitkan versi ini ke stakeholder.');

        return redirect()
            ->route('admin.projects.consent.preview', $project)
            ->with('success', $msg);
    }

    /**
     * Simpan / perbarui konfigurasi AI-Consent.
     * Catatan etik & ME4: unggahan dokumen atau perubahan isi otomatis menempatkan
     * status kembali ke Draft agar peneliti wajib meninjau ulang sebelum rilis.
     * Snapshot yang sudah dipublikasikan TIDAK ditimpa oleh draft yang belum ditinjau.
     */
    public function update(Request $request, Project $project)
    {
        $triggerKeys = array_keys(ProjectConsent::TRIGGER_OPTIONS);

        $validated = $request->validate([
            'version' => ['required', 'string', 'max:32'],
            'explanatory_statement' => ConsentDocumentExtractorService::uploadValidationRules(),
            'explanatory_statement_version' => ['nullable', 'string', 'max:64'],
            'consent_form' => ConsentDocumentExtractorService::uploadValidationRules(),
            'consent_form_version' => ['nullable', 'string', 'max:64'],
            'simplified_summary' => ['nullable', 'string', 'max:10000'],

            // ME4: Keep the source & Human review metadata
            'draft_ai_tool' => ['nullable', 'string', 'max:128'],
            'draft_ai_model' => ['nullable', 'string', 'max:128'],
            'draft_version' => ['nullable', 'string', 'max:32'],
            'stakeholder_opening_notice' => ['nullable', 'string', 'max:10000'],
            'language_reviewer_name' => ['nullable', 'string', 'max:255'],
            'language_review_notes' => ['nullable', 'string', 'max:5000'],
            'intended_user_feedback_status' => ['nullable', Rule::in([ProjectConsent::FEEDBACK_NOT_TESTED, ProjectConsent::FEEDBACK_TESTED])],
            'intended_user_feedback' => ['nullable', 'string', 'max:5000'],
            'reviewer_name' => ['nullable', 'string', 'max:255'],
            'reviewer_contact' => ['nullable', 'string', 'max:255'],
            'review_decision_notes' => ['nullable', 'string', 'max:5000'],

            // Informasi Studi
            'study_title' => ['nullable', 'string', 'max:255'],
            'study_purpose' => ['nullable', 'string', 'max:5000'],
            'allowed_topics' => ['nullable', 'string', 'max:5000'],
            'excluded_topics' => ['nullable', 'string', 'max:5000'],
            'estimated_duration_minutes' => ['nullable', 'integer', 'min:1', 'max:480'],
            'participant_criteria' => ['nullable', 'string', 'max:5000'],
            'risks' => ['nullable', 'string', 'max:5000'],
            'benefits' => ['nullable', 'string', 'max:5000'],
            'compensation' => ['nullable', 'string', 'max:2000'],

            // Kontak PIC & Alternatif
            'pic_name' => ['nullable', 'string', 'max:255'],
            'pic_email' => ['nullable', 'email', 'max:255'],
            'pic_phone' => ['nullable', 'string', 'max:50'],
            'alt_contact_name' => ['nullable', 'string', 'max:255'],
            'alt_contact_email' => ['nullable', 'email', 'max:255'],
            'alt_contact_phone' => ['nullable', 'string', 'max:50'],

            // Pengelolaan Data
            'data_processed' => ['nullable', 'string', 'max:5000'],
            'ai_provider' => ['nullable', 'string', 'max:255'],
            'ai_provider_retention_note' => ['nullable', 'string', 'max:5000'],
            'data_access_roles' => ['nullable', 'string', 'max:3000'],
            'storage_location' => ['nullable', 'string', 'max:255'],
            'retention_period' => ['nullable', 'string', 'max:255'],
            'analysis_usage_desc' => ['nullable', 'string', 'max:5000'],
            'quotes_option_enabled' => ['nullable', 'boolean'],
            'quotes_option_desc' => ['nullable', 'string', 'max:3000'],
            'reuse_option_enabled' => ['nullable', 'boolean'],
            'reuse_option_desc' => ['nullable', 'string', 'max:3000'],

            // Tenggat Waktu & SLA
            'transcript_review_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'transcript_review_start_trigger' => ['nullable', 'string', Rule::in($triggerKeys)],
            'withdrawal_deadline_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'withdrawal_start_trigger' => ['nullable', 'string', Rule::in($triggerKeys)],
            'deletion_sla_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'abandoned_session_retention_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'anonymization_withdrawal_note' => ['nullable', 'string', 'max:5000'],
        ]);

        $consent = $project->consent()->firstOrNew([
            'project_id' => $project->id,
        ]);

        $wasApproved = $consent->exists && $consent->isApproved();

        $consent->fill([
            'version' => trim($validated['version']),
            'explanatory_statement_version' => $validated['explanatory_statement_version'] ?? $consent->explanatory_statement_version,
            'consent_form_version' => $validated['consent_form_version'] ?? $consent->consent_form_version,
            'simplified_summary' => $validated['simplified_summary'] ?? null,
            'draft_ai_tool' => $validated['draft_ai_tool'] ?? $consent->draft_ai_tool,
            'draft_ai_model' => $validated['draft_ai_model'] ?? $consent->draft_ai_model,
            'draft_version' => $validated['draft_version'] ?? $consent->draft_version,
            'stakeholder_opening_notice' => $validated['stakeholder_opening_notice'] ?? $consent->stakeholder_opening_notice,
            'language_reviewer_name' => $validated['language_reviewer_name'] ?? $consent->language_reviewer_name,
            'language_review_notes' => $validated['language_review_notes'] ?? $consent->language_review_notes,
            'intended_user_feedback_status' => $validated['intended_user_feedback_status'] ?? ($consent->intended_user_feedback_status ?: ProjectConsent::FEEDBACK_NOT_TESTED),
            'intended_user_feedback' => $validated['intended_user_feedback'] ?? $consent->intended_user_feedback,
            'reviewer_name' => $validated['reviewer_name'] ?? $consent->reviewer_name,
            'reviewer_contact' => $validated['reviewer_contact'] ?? $consent->reviewer_contact,
            'review_decision_notes' => $validated['review_decision_notes'] ?? $consent->review_decision_notes,
            'study_title' => $validated['study_title'] ?? null,
            'study_purpose' => $validated['study_purpose'] ?? null,
            'allowed_topics' => $validated['allowed_topics'] ?? null,
            'excluded_topics' => $validated['excluded_topics'] ?? null,
            'estimated_duration_minutes' => $validated['estimated_duration_minutes'] ?? null,
            'participant_criteria' => $validated['participant_criteria'] ?? null,
            'risks' => $validated['risks'] ?? null,
            'benefits' => $validated['benefits'] ?? null,
            'compensation' => $validated['compensation'] ?? null,
            'pic_name' => $validated['pic_name'] ?? null,
            'pic_email' => $validated['pic_email'] ?? null,
            'pic_phone' => $validated['pic_phone'] ?? null,
            'alt_contact_name' => $validated['alt_contact_name'] ?? null,
            'alt_contact_email' => $validated['alt_contact_email'] ?? null,
            'alt_contact_phone' => $validated['alt_contact_phone'] ?? null,
            'data_processed' => $validated['data_processed'] ?? null,
            'ai_provider' => $validated['ai_provider'] ?? null,
            'ai_provider_retention_note' => $validated['ai_provider_retention_note'] ?? null,
            'data_access_roles' => $validated['data_access_roles'] ?? null,
            'storage_location' => $validated['storage_location'] ?? null,
            'retention_period' => $validated['retention_period'] ?? null,
            'analysis_usage_desc' => $validated['analysis_usage_desc'] ?? null,
            'quotes_option_enabled' => $request->boolean('quotes_option_enabled'),
            'quotes_option_desc' => $validated['quotes_option_desc'] ?? null,
            'reuse_option_enabled' => $request->boolean('reuse_option_enabled'),
            'reuse_option_desc' => $validated['reuse_option_desc'] ?? null,
            'transcript_review_days' => $validated['transcript_review_days'] ?? null,
            'transcript_review_start_trigger' => $validated['transcript_review_start_trigger'] ?? null,
            'withdrawal_deadline_days' => $validated['withdrawal_deadline_days'] ?? null,
            'withdrawal_start_trigger' => $validated['withdrawal_start_trigger'] ?? null,
            'deletion_sla_days' => $validated['deletion_sla_days'] ?? null,
            'abandoned_session_retention_days' => $validated['abandoned_session_retention_days'] ?? null,
            'anonymization_withdrawal_note' => $validated['anonymization_withdrawal_note'] ?? null,
        ]);

        // Upload Explanatory Statement (dokumen asli tidak otomatis menyetujui consent)
        if ($request->hasFile('explanatory_statement')) {
            if ($consent->explanatory_statement_path && Storage::disk('local')->exists($consent->explanatory_statement_path)) {
                Storage::disk('local')->delete($consent->explanatory_statement_path);
            }
            $file = $request->file('explanatory_statement');
            $path = $file->store("private/project-consents/{$project->id}", 'local');
            $consent->explanatory_statement_path = $path;
            $consent->explanatory_statement_original_name = $file->getClientOriginalName();
            $consent->explanatory_statement_uploaded_at = now();
        }

        // Upload Consent Form
        if ($request->hasFile('consent_form')) {
            if ($consent->consent_form_path && Storage::disk('local')->exists($consent->consent_form_path)) {
                Storage::disk('local')->delete($consent->consent_form_path);
            }
            $file = $request->file('consent_form');
            $path = $file->store("private/project-consents/{$project->id}", 'local');
            $consent->consent_form_path = $path;
            $consent->consent_form_original_name = $file->getClientOriginalName();
            $consent->consent_form_uploaded_at = now();
        }

        // Setiap penyimpanan perubahan menuntut peninjauan & persetujuan ulang peneliti (status Draft)
        // ME4: published_snapshot tidak ditimpa sehingga versi yang belum ditinjau tetap tersembunyi
        $consent->status = ProjectConsent::STATUS_DRAFT;
        $consent->approved_by = null;
        $consent->approved_at = null;
        $consent->review_decision = ProjectConsent::REVIEW_PENDING;
        $consent->save();

        $message = $wasApproved
            ? __('Konfigurasi AI-Consent diperbarui. Karena terjadi perubahan materi/dokumen, status dikembalikan ke Draft untuk peninjauan & persetujuan ulang peneliti (ME4).')
            : __('Draft konfigurasi AI-Consent berhasil disimpan.');

        return redirect()
            ->route('admin.projects.consent.edit', $project)
            ->with('success', $message);
    }

    /**
     * Setujui dan aktifkan konfigurasi AI-Consent (Gatekeeper + ME4 Sign-off).
     */
    public function approve(Request $request, Project $project)
    {
        $consent = $project->consent;

        if (! $consent) {
            return redirect()
                ->route('admin.projects.consent.edit', $project)
                ->withErrors(['consent' => __('Konfigurasi AI-Consent belum disimpan. Simpan draft terlebih dahulu.')]);
        }

        $missing = $consent->missingRequiredFields();
        if (! empty($missing)) {
            $fieldsPreview = implode(', ', array_slice($missing, 0, 5)) . (count($missing) > 5 ? ', ...' : '.');

            return redirect()
                ->route('admin.projects.consent.edit', $project)
                ->withErrors([
                    'consent' => __('Persetujuan diblokir karena masih ada :count isian wajib yang kosong: :fields', [
                        'count' => count($missing),
                        'fields' => $fieldsPreview,
                    ]),
                ]);
        }

        $conflicts = $consent->conflictWarnings();
        if (! empty($conflicts)) {
            return redirect()
                ->route('admin.projects.consent.edit', $project)
                ->withErrors([
                    'consent' => __('Persetujuan diblokir karena ditemukan potensi konflik/ketidaksesuaian kebijakan: :conflict', [
                        'conflict' => $conflicts[0],
                    ]),
                ]);
        }

        $user = Auth::user();
        if (trim((string) $consent->reviewer_name) === '') {
            $consent->reviewer_name = $user?->name ?: $consent->pic_name;
        }
        if (trim((string) $consent->reviewer_contact) === '') {
            $consent->reviewer_contact = trim(($consent->pic_email ?? '') . ($consent->pic_phone ? ' / ' . $consent->pic_phone : ''));
        }

        $consent->status = ProjectConsent::STATUS_APPROVED;
        $consent->approved_by = Auth::id();
        $consent->approved_at = now();
        $consent->preview_checked_at = $consent->preview_checked_at ?? now();
        $consent->review_decision = ProjectConsent::REVIEW_APPROVED;
        $consent->published_snapshot = $consent->buildPublishedSnapshot();
        $consent->save();

        return redirect()
            ->route('admin.projects.consent.edit', $project)
            ->with('success', __('Konfigurasi AI-Consent versi :version telah ditinjau dan disetujui peneliti (ME4 Sign-off). Versi terverifikasi kini dipublikasikan.', [
                'version' => $consent->version,
            ]));
    }

    /**
     * Kembalikan status ke Draft untuk revisi.
     */
    public function revertToDraft(Project $project)
    {
        $consent = $project->consent;

        if ($consent) {
            $consent->status = ProjectConsent::STATUS_DRAFT;
            $consent->approved_by = null;
            $consent->approved_at = null;
            $consent->review_decision = ProjectConsent::REVIEW_HELD;
            $consent->save();
        }

        return redirect()
            ->route('admin.projects.consent.edit', $project)
            ->with('success', __('Status AI-Consent dikembalikan ke Draft. Publikasi tiket baru sementara ditahan hingga disetujui kembali.'));
    }

    /**
     * Ekstrak draf isian form AI-Consent secara otomatis dari dokumen sumber resmi
     * (Explanatory Statement & Consent Form berformat .pdf, .doc, .docx, atau .md) menggunakan LLM.
     * Sesuai ME4: hasil SELALU berstatus Draft (tidak dipublikasikan) dan WAJIB ditinjau & di-sign-off manusia.
     */
    public function extractFromDocuments(Request $request, Project $project, ConsentDocumentExtractorService $extractor)
    {
        $request->validate([
            'version' => ['nullable', 'string', 'max:32'],
            'explanatory_statement' => ConsentDocumentExtractorService::uploadValidationRules(),
            'consent_form' => ConsentDocumentExtractorService::uploadValidationRules(),
        ]);

        $consent = $project->consent()->firstOrNew([
            'project_id' => $project->id,
        ]);

        if (! $consent->version) {
            $consent->version = trim((string) $request->input('version', '1.0')) ?: '1.0';
        }

        // Simpan file baru jika langsung diunggah bersamaan dengan klik tombol Ekstrak
        if ($request->hasFile('explanatory_statement')) {
            if ($consent->explanatory_statement_path && Storage::disk('local')->exists($consent->explanatory_statement_path)) {
                Storage::disk('local')->delete($consent->explanatory_statement_path);
            }
            $file = $request->file('explanatory_statement');
            $consent->explanatory_statement_path = $file->store("private/project-consents/{$project->id}", 'local');
            $consent->explanatory_statement_original_name = $file->getClientOriginalName();
            $consent->explanatory_statement_uploaded_at = now();
        }

        if ($request->hasFile('consent_form')) {
            if ($consent->consent_form_path && Storage::disk('local')->exists($consent->consent_form_path)) {
                Storage::disk('local')->delete($consent->consent_form_path);
            }
            $file = $request->file('consent_form');
            $consent->consent_form_path = $file->store("private/project-consents/{$project->id}", 'local');
            $consent->consent_form_original_name = $file->getClientOriginalName();
            $consent->consent_form_uploaded_at = now();
        }

        if (! $consent->explanatory_statement_path && ! $consent->consent_form_path) {
            return redirect()
                ->route('admin.projects.consent.edit', $project)
                ->withErrors(['consent' => __('Unggah minimal satu dokumen Explanatory Statement atau Consent Form (.pdf, .docx, atau .md) terlebih dahulu sebelum mengekstrak draf.')]);
        }

        $explanatoryText = '';
        if ($consent->explanatory_statement_path && Storage::disk('local')->exists($consent->explanatory_statement_path)) {
            $explanatoryText = $extractor->extractTextFromFile(
                Storage::disk('local')->path($consent->explanatory_statement_path),
                $consent->explanatory_statement_original_name
            );
        }

        $consentFormText = '';
        if ($consent->consent_form_path && Storage::disk('local')->exists($consent->consent_form_path)) {
            $consentFormText = $extractor->extractTextFromFile(
                Storage::disk('local')->path($consent->consent_form_path),
                $consent->consent_form_original_name
            );
        }

        if (trim($explanatoryText) === '' && trim($consentFormText) === '') {
            $consent->status = ProjectConsent::STATUS_DRAFT;
            $consent->save();

            return redirect()
                ->route('admin.projects.consent.edit', $project)
                ->withErrors(['consent' => __('Teks tidak dapat diekstrak dari dokumen yang diunggah (misalnya PDF hasil pindaian gambar tanpa lapisan teks). Silakan unggah PDF berbasis teks, DOCX, atau MD, atau isi form secara manual.')]);
        }

        try {
            $result = $extractor->extractDraftFieldsWithLlm($explanatoryText, $consentFormText, app()->getLocale());
        } catch (\Throwable $e) {
            Log::error('AI-Consent document extraction failed', [
                'project_id' => $project->id,
                'error' => $e->getMessage(),
            ]);

            $consent->status = ProjectConsent::STATUS_DRAFT;
            $consent->save();

            return redirect()
                ->route('admin.projects.consent.edit', $project)
                ->withErrors(['consent' => __('Ekstraksi draf AI gagal: :error', ['error' => $e->getMessage()])]);
        }

        // Terapkan field hasil ekstraksi ke Draft (ME4: selalu status Draft & tidak menimpa published_snapshot)
        foreach ($result['fields'] as $field => $value) {
            $consent->{$field} = $value;
        }

        $consent->draft_ai_tool = $result['ai_tool'];
        $consent->draft_ai_model = $result['ai_model'];
        if (trim((string) $consent->draft_version) === '') {
            $consent->draft_version = 'draft-' . ($consent->version ?: '1.0');
        }
        $consent->status = ProjectConsent::STATUS_DRAFT;
        $consent->approved_by = null;
        $consent->approved_at = null;
        $consent->review_decision = ProjectConsent::REVIEW_PENDING;
        $consent->save();

        $redirect = redirect()
            ->route('admin.projects.consent.edit', $project)
            ->with('success', __('Berhasil mengekstrak :count isian draf dari dokumen sumber menggunakan :tool (:model). Status tetap Draft — harap periksa setiap bagian & lakukan Sign-off pada Preview ME4 sebelum rilis.', [
                'count' => $result['extracted_count'],
                'tool' => $result['ai_tool'],
                'model' => $result['ai_model'],
            ]));

        if ($result['source_media_conflict_detected']) {
            $redirect->with('warning', __('Peringatan Adaptasi CORA (ME1/ME4): Dokumen sumber asli terdeteksi menyebut rekaman audio/video atau wawancara Zoom. Karena CORA adalah wawancara murni teks tanpa rekaman media, ringkasan draf telah disesuaikan agar murni teks — mohon verifikasi kecocokannya dengan protokol etik Anda sebelum menyetujui.'));
        }

        return $redirect;
    }

    /**
     * Unduh dokumen asli Explanatory Statement atau Consent Form secara aman.
     */
    public function downloadDocument(Project $project, string $type)
    {
        if (! in_array($type, ['explanatory_statement', 'consent_form'], true)) {
            abort(404);
        }

        $consent = $project->consent;
        if (! $consent) {
            abort(404);
        }

        $pathColumn = "{$type}_path";
        $nameColumn = "{$type}_original_name";

        $path = $consent->{$pathColumn};
        if (! $path || ! Storage::disk('local')->exists($path)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        $downloadName = $consent->{$nameColumn} ?: basename($path);
        $headers = [];
        if (strtolower(pathinfo($downloadName, PATHINFO_EXTENSION)) === 'md') {
            $headers['Content-Type'] = 'text/markdown; charset=UTF-8';
        }

        return Storage::disk('local')->download($path, $downloadName, $headers);
    }

    /**
     * Hapus file dokumen terunggah (Explanatory Statement atau Consent Form) secara terpisah.
     */
    public function deleteDocument(Project $project, string $type)
    {
        if (! in_array($type, ['explanatory_statement', 'consent_form'], true)) {
            abort(404);
        }

        $consent = $project->consent;
        if (! $consent) {
            return redirect()
                ->route('admin.projects.consent.edit', $project)
                ->with('success', __('Tidak ada dokumen untuk dihapus.'));
        }

        $pathColumn = "{$type}_path";
        $nameColumn = "{$type}_original_name";
        $uploadedColumn = "{$type}_uploaded_at";

        $path = $consent->{$pathColumn};
        $removedName = $consent->{$nameColumn} ?: basename((string) $path);

        if ($path && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }

        $consent->{$pathColumn} = null;
        $consent->{$nameColumn} = null;
        $consent->{$uploadedColumn} = null;

        // Menghapus dokumen sumber mewajibkan peninjauan ulang (ME4)
        $consent->status = ProjectConsent::STATUS_DRAFT;
        $consent->approved_by = null;
        $consent->approved_at = null;
        $consent->review_decision = ProjectConsent::REVIEW_PENDING;
        $consent->save();

        $docLabel = $type === 'explanatory_statement' ? 'Explanatory Statement' : 'Consent Form';

        return redirect()
            ->route('admin.projects.consent.edit', $project)
            ->with('success', __('Dokumen :doc (:name) berhasil dihapus. Status AI-Consent dikembalikan ke Draft.', [
                'doc' => $docLabel,
                'name' => $removedName,
            ]));
    }

    /**
     * Reset seluruh form konfigurasi AI-Consent & hapus file dokumen yang telah diunggah.
     */
    public function reset(Project $project)
    {
        $consent = $project->consent;

        if ($consent) {
            foreach (['explanatory_statement_path', 'consent_form_path'] as $col) {
                $path = $consent->{$col};
                if ($path && Storage::disk('local')->exists($path)) {
                    Storage::disk('local')->delete($path);
                }
            }

            $consent->delete();
        }

        return redirect()
            ->route('admin.projects.consent.edit', $project)
            ->with('success', __('Form konfigurasi AI-Consent dan seluruh dokumen terunggah berhasil direset. Anda dapat mulai mengisi ulang dari awal.'));
    }
}
