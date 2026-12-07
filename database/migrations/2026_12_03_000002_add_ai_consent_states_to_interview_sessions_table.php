<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interview_sessions', function (Blueprint $table) {
            if (! Schema::hasColumn('interview_sessions', 'session_code')) {
                $table->string('session_code', 32)->nullable()->unique()->after('id');
            }
            if (! Schema::hasColumn('interview_sessions', 'consent_version')) {
                $table->string('consent_version', 32)->nullable()->after('status');
            }
            if (! Schema::hasColumn('interview_sessions', 'consent_given_at')) {
                $table->timestamp('consent_given_at')->nullable()->after('consent_version');
            }
            if (! Schema::hasColumn('interview_sessions', 'consent_declined_at')) {
                $table->timestamp('consent_declined_at')->nullable()->after('consent_given_at');
            }
            if (! Schema::hasColumn('interview_sessions', 'allow_quotes')) {
                $table->boolean('allow_quotes')->default(false)->after('consent_declined_at');
            }
            if (! Schema::hasColumn('interview_sessions', 'allow_reuse')) {
                $table->boolean('allow_reuse')->default(false)->after('allow_quotes');
            }

            // State Decoupling (3 Dimensi Terpisah sesuai Dokumen Desain)
            if (! Schema::hasColumn('interview_sessions', 'session_state')) {
                $table->string('session_state', 32)->default('pending_consent')->after('allow_reuse');
            }
            if (! Schema::hasColumn('interview_sessions', 'transcript_state')) {
                $table->string('transcript_state', 32)->default('draft')->after('session_state');
            }
            if (! Schema::hasColumn('interview_sessions', 'data_usage_state')) {
                $table->string('data_usage_state', 32)->default('held')->after('transcript_state');
            }

            if (! Schema::hasColumn('interview_sessions', 'transcript_version')) {
                $table->unsignedInteger('transcript_version')->default(1)->after('data_usage_state');
            }
            if (! Schema::hasColumn('interview_sessions', 'paused_at')) {
                $table->timestamp('paused_at')->nullable()->after('transcript_version');
            }
            if (! Schema::hasColumn('interview_sessions', 'review_deadline_at')) {
                $table->timestamp('review_deadline_at')->nullable()->after('paused_at');
            }
            if (! Schema::hasColumn('interview_sessions', 'withdrawal_deadline_at')) {
                $table->timestamp('withdrawal_deadline_at')->nullable()->after('review_deadline_at');
            }
        });

        // Backfill data sesi lama agar kompatibel mundur (backward-compatible)
        $existingSessions = DB::table('interview_sessions')->select('id', 'status', 'session_code')->get();
        foreach ($existingSessions as $row) {
            $updates = [];
            if (empty($row->session_code)) {
                $updates['session_code'] = 'CORA-' . strtoupper(Str::random(8));
            }
            if ($row->status === 'completed') {
                $updates['session_state'] = 'completed';
                $updates['transcript_state'] = 'confirmed';
                $updates['data_usage_state'] = 'allowed';
            } elseif ($row->status === 'ongoing') {
                $updates['session_state'] = 'ongoing';
                $updates['transcript_state'] = 'draft';
                $updates['data_usage_state'] = 'held';
            }
            if (! empty($updates)) {
                DB::table('interview_sessions')->where('id', $row->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        Schema::table('interview_sessions', function (Blueprint $table) {
            $columns = [
                'session_code',
                'consent_version',
                'consent_given_at',
                'consent_declined_at',
                'allow_quotes',
                'allow_reuse',
                'session_state',
                'transcript_state',
                'data_usage_state',
                'transcript_version',
                'paused_at',
                'review_deadline_at',
                'withdrawal_deadline_at',
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('interview_sessions', $col)) {
                    if ($col === 'session_code') {
                        $table->dropUnique(['session_code']);
                    }
                    $table->dropColumn($col);
                }
            }
        });
    }
};
