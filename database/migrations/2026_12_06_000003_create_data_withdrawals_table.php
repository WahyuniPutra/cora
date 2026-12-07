<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('interview_session_id')->nullable()->constrained('interview_sessions')->nullOnDelete();
            $table->string('session_code', 32)->index();
            $table->string('channel', 32)->default('web_form'); // web_form, email, telephone
            $table->text('requester_note')->nullable();
            $table->string('verification_status', 32)->default('pending'); // pending, verified, rejected
            $table->string('status', 32)->default('received'); // received, blocked, deleting, completed, rejected
            $table->timestamp('received_at')->useCurrent();
            $table->timestamp('blocked_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->json('deleted_locations')->nullable();
            $table->text('execution_outcome')->nullable(); // Minimum audit trail (never duplicates deleted chat content)
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_withdrawals');
    }
};
