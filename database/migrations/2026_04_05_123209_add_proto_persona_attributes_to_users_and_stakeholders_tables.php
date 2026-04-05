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
        Schema::table('users', function (Blueprint $table) {
            $table->string('gender')->nullable()->after('date_of_birth');
            $table->string('work_status')->nullable()->after('education');
            $table->string('geographic_location')->nullable()->after('work_status');
            $table->string('family_environment')->nullable()->after('geographic_location');
        });

        Schema::table('stakeholders', function (Blueprint $table) {
            $table->text('personal_story')->nullable()->after('tech_literacy');
            $table->text('motivation')->nullable()->after('personal_story');
            $table->string('communication_style')->nullable()->after('motivation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['gender', 'work_status', 'geographic_location', 'family_environment']);
        });

        Schema::table('stakeholders', function (Blueprint $table) {
            $table->dropColumn(['personal_story', 'motivation', 'communication_style']);
        });
    }
};
