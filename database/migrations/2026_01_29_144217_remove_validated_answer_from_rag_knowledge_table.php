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
        Schema::table('rag_knowledge', function (Blueprint $table) {
            $table->dropColumn('validated_answer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rag_knowledge', function (Blueprint $table) {
            $table->text('validated_answer')->nullable();
        });
    }
};
