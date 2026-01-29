<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('project_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            // ringkasan teks (bisa panjang)
            $table->longText('summary')->nullable();
            // optional: versi HTML atau polished output
            $table->longText('summary_html')->nullable();
            // siapa yang memicu pembuatan / menyimpan
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            // sumber: llm | manual | merged | rag
            $table->string('source_type', 50)->default('llm');
            // versioning sederhana
            $table->integer('version')->default(1);
            // apakah ini summary final / dipublish
            $table->boolean('published')->default(false);
            // metadata tambahan (mis: LLM model, prompt hash dsb.)
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'created_by']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_summaries');
    }
};
