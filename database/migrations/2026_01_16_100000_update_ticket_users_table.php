<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_users', function (Blueprint $table) {
            $table->foreignId('ticket_id')->after('id')->constrained('tickets')->onDelete('cascade');
            $table->foreignId('user_id')->after('ticket_id')->constrained('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('ticket_users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('ticket_id');
            $table->dropConstrainedForeignId('user_id');
        });
    }
};

