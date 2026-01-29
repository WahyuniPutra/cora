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
        Schema::create('rag_personas', function (Blueprint $table) {
            $table->id();
            $table->string('domain')->nullable()->index(); // e.g. Academic, Government
            $table->string('role')->nullable()->index();   // e.g. Dosen, Staff
            $table->text('tags')->nullable();     // e.g. "senior, gaptek, sibuk" untuk keyword matching
            $table->longText('content');          // JSON string contoh persona yang ideal (Few-Shot Example)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rag_personas');
    }
};
