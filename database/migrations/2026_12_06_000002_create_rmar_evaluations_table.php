<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rmar_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->string('decision_under_review')->default('Whether a corrected transcript may be analysed');
            $table->string('decision_holder')->nullable();
            $table->string('setting')->nullable();
            $table->text('authorized_sources')->nullable();
            $table->text('participant_facing_versions')->nullable();
            $table->text('affected_actions')->nullable();
            $table->string('release_owner_name')->nullable();
            $table->boolean('ai_tool_verified')->default(false);
            $table->boolean('hidden_metadata_checked')->default(false);
            $table->text('project_exclusions')->nullable();
            $table->boolean('unanswerable_question_tested')->default(false);
            $table->text('unanswerable_question_prompt')->nullable();
            $table->text('unanswerable_question_result')->nullable();
            $table->boolean('fictional_me4_tested')->default(false);
            $table->text('fictional_me4_notes')->nullable();
            $table->boolean('fictional_correction_tested')->default(false);
            $table->text('fictional_correction_notes')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique('project_id');
        });

        Schema::create('rmar_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->string('checkpoint_id', 8); // RE1..RV4
            $table->string('dimension', 24);    // Reach, Meaning, Authority, Revision
            $table->string('version_decision', 128)->nullable();
            $table->string('location_of_info')->nullable();
            $table->text('expected_action')->nullable();
            $table->text('observed_evidence')->nullable();
            $table->string('rating', 8)->default('0'); // 0, 1, 2, 3, N/A
            $table->text('na_reason')->nullable();
            $table->text('required_repair')->nullable();
            $table->string('owner_name')->nullable();
            $table->text('retest_result')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['project_id', 'checkpoint_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rmar_evaluations');
        Schema::dropIfExists('rmar_reviews');
    }
};
