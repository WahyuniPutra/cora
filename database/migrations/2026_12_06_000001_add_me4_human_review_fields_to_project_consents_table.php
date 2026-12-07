<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_consents', function (Blueprint $table) {
            // ME4: Keep the source (versi sumber dokumen resmi & detail model AI penyusun draf)
            $table->string('explanatory_statement_version', 64)->nullable()->after('explanatory_statement_uploaded_at');
            $table->string('consent_form_version', 64)->nullable()->after('consent_form_uploaded_at');
            $table->string('draft_ai_tool', 128)->nullable()->after('simplified_summary');
            $table->string('draft_ai_model', 128)->nullable()->after('draft_ai_tool');
            $table->string('draft_version', 32)->nullable()->after('draft_ai_model');

            // ME4: Review before release (teks persis participant-facing, review per bagian, review bahasa, feedback calon pengguna)
            $table->text('stakeholder_opening_notice')->nullable()->after('draft_version');
            $table->json('passage_reviews')->nullable()->after('stakeholder_opening_notice');
            $table->string('language_reviewer_name')->nullable()->after('passage_reviews');
            $table->text('language_review_notes')->nullable()->after('language_reviewer_name');
            $table->string('intended_user_feedback_status', 32)->default('not_yet_tested')->after('language_review_notes');
            $table->text('intended_user_feedback')->nullable()->after('intended_user_feedback_status');

            // ME4: Show who checked it & sign-off snapshot (versi belum ditinjau tetap tersembunyi dari stakeholder)
            $table->string('reviewer_name')->nullable()->after('intended_user_feedback');
            $table->string('reviewer_contact')->nullable()->after('reviewer_name');
            $table->timestamp('preview_checked_at')->nullable()->after('reviewer_contact');
            $table->string('review_decision', 32)->default('pending')->after('preview_checked_at');
            $table->text('review_decision_notes')->nullable()->after('review_decision');
            $table->json('published_snapshot')->nullable()->after('review_decision_notes');
        });
    }

    public function down(): void
    {
        Schema::table('project_consents', function (Blueprint $table) {
            $table->dropColumn([
                'explanatory_statement_version',
                'consent_form_version',
                'draft_ai_tool',
                'draft_ai_model',
                'draft_version',
                'stakeholder_opening_notice',
                'passage_reviews',
                'language_reviewer_name',
                'language_review_notes',
                'intended_user_feedback_status',
                'intended_user_feedback',
                'reviewer_name',
                'reviewer_contact',
                'preview_checked_at',
                'review_decision',
                'review_decision_notes',
                'published_snapshot',
            ]);
        });
    }
};
