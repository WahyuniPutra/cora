<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interview_sessions', function (Blueprint $table) {
            if (! Schema::hasColumn('interview_sessions', 'duration_limit_minutes')) {
                $table->unsignedSmallInteger('duration_limit_minutes')->nullable()->after('paused_at');
            }
            if (! Schema::hasColumn('interview_sessions', 'paused_seconds')) {
                $table->unsignedInteger('paused_seconds')->default(0)->after('duration_limit_minutes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('interview_sessions', function (Blueprint $table) {
            if (Schema::hasColumn('interview_sessions', 'paused_seconds')) {
                $table->dropColumn('paused_seconds');
            }
            if (Schema::hasColumn('interview_sessions', 'duration_limit_minutes')) {
                $table->dropColumn('duration_limit_minutes');
            }
        });
    }
};
