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
        Schema::table('rag_personas', function (Blueprint $table) {
            $table->enum('source_type', ['seeder', 'learned'])->default('seeder')->after('content');
            $table->integer('rating')->default(0)->after('source_type'); // 0 = belum dinilai, 1-5 = rating
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rag_personas', function (Blueprint $table) {
            $table->dropColumn(['source_type', 'rating']);
        });
    }
};
