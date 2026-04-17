<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('persona_perception_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rag_persona_id')->constrained('rag_personas')->onDelete('cascade');
            $table->foreignId('evaluator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('task_context')->nullable();
            $table->string('evaluation_mode')->default('llm_auto');
            $table->string('evaluator_label')->nullable();
            $table->string('llm_model')->nullable();
            $table->json('responses');
            $table->json('construct_scores');
            $table->decimal('overall_score', 4, 2);
            $table->text('notes')->nullable();
            $table->json('raw_result')->nullable();
            $table->timestamps();

            $table->index(['rag_persona_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persona_perception_evaluations');
    }
};
