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
        Schema::table('stakeholders', function (Blueprint $table) {
            $table->text('daily_routine')->nullable()->after('role_label');
            $table->text('current_constraints')->nullable()->after('daily_routine');
            $table->text('future_expectations')->nullable()->after('current_constraints');
            $table->string('tech_literacy')->nullable()->after('future_expectations');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stakeholders', function (Blueprint $table) {
            $table->dropColumn(['daily_routine', 'current_constraints', 'future_expectations', 'tech_literacy']);
        });
    }
};
