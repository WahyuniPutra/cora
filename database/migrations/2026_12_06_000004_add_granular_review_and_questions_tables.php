<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interview_sessions', function (Blueprint $table) {
            $table->boolean('allow_followup')->nullable()->after('allow_reuse');
            $table->timestamp('transcript_confirmed_at')->nullable()->after('transcript_version');
            $table->timestamp('analysis_authorized_at')->nullable()->after('transcript_confirmed_at');
            $table->timestamp('analysis_declined_at')->nullable()->after('analysis_authorized_at');
            $table->string('preferred_language', 10)->nullable()->after('analysis_declined_at');
            $table->string('preferred_font_size', 16)->default('normal')->after('preferred_language');
            $table->string('review_token', 64)->nullable()->unique()->after('withdrawal_deadline_at');
            $table->json('consent_snapshot')->nullable()->after('review_token');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->text('corrected_content')->nullable()->after('content');
            $table->boolean('is_redacted')->default(false)->after('corrected_content');
            $table->timestamp('corrected_at')->nullable()->after('is_redacted');
            $table->timestamp('redacted_at')->nullable()->after('corrected_at');
            $table->boolean('is_skipped')->default(false)->after('redacted_at');
        });

        Schema::create('consent_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_session_id')->constrained('interview_sessions')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('stage', 32)->default('pre_interview'); // pre_interview, during_interview, post_interview
            $table->text('question_text');
            $table->string('status', 32)->default('open'); // open, answered
            $table->text('admin_response')->nullable();
            $table->foreignId('responded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consent_questions');

        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn([
                'corrected_content',
                'is_redacted',
                'corrected_at',
                'redacted_at',
                'is_skipped',
            ]);
        });

        Schema::table('interview_sessions', function (Blueprint $table) {
            $table->dropUnique(['review_token']);
            $table->dropColumn([
                'allow_followup',
                'transcript_confirmed_at',
                'analysis_authorized_at',
                'analysis_declined_at',
                'preferred_language',
                'preferred_font_size',
                'review_token',
                'consent_snapshot',
            ]);
        });
    }
};
