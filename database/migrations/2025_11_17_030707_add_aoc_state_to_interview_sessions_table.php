<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('interview_sessions', function (Blueprint $table) {
            // 0 = belum mulai AOC, 1 = Action, 2 = Observation, 3 = Challenge, 4 = selesai AOC
            $table->unsignedTinyInteger('aoc_step')->default(0)->after('status');
            $table->boolean('aoc_completed')->default(false)->after('aoc_step');
        });
    }

    public function down(): void
    {
        Schema::table('interview_sessions', function (Blueprint $table) {
            $table->dropColumn(['aoc_step', 'aoc_completed']);
        });
    }
};

