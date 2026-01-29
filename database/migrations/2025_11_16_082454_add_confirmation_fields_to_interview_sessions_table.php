<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('interview_sessions', function (Blueprint $table) {
            // setelah status biar rapi, bisa disesuaikan
            $table->boolean('awaiting_confirmation')
                ->default(false)
                ->after('status');

            $table->timestamp('summary_generated_at')
                ->nullable()
                ->after('ended_at');
        });
    }

    public function down(): void
    {
        Schema::table('interview_sessions', function (Blueprint $table) {
            $table->dropColumn(['awaiting_confirmation', 'summary_generated_at']);
        });
    }
};
