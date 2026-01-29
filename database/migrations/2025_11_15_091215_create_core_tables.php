<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | USERS (admin & stakeholder)
        |--------------------------------------------------------------------------
        */
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'stakeholder'])->default('stakeholder');
            $table->rememberToken();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | PROJECTS
        |--------------------------------------------------------------------------
        */
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // pembuat project (admin)
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | TICKETS (akses stakeholder ke project)
        |--------------------------------------------------------------------------
        */
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->string('code')->unique();
            $table->string('label')->nullable();       // misal: Kepala Sekolah, Guru BK, dsb.
            $table->integer('max_uses')->default(1);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | STAKEHOLDERS (user x project x ticket)
        |--------------------------------------------------------------------------
        */
        Schema::create('stakeholders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('ticket_id')->nullable()->constrained('tickets')->onDelete('set null');
            $table->string('role_label')->nullable();   // misal: Kepala Sekolah, Waka Kesiswaan
            $table->text('background')->nullable();     // background spesifik untuk project ini (boleh copy dari user)
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | INTERVIEW SESSIONS (room chat per stakeholder x project)
        |--------------------------------------------------------------------------
        */
        Schema::create('interview_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stakeholder_id')->constrained('stakeholders')->onDelete('cascade');
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->enum('status', ['ongoing', 'completed'])->default('ongoing');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | MESSAGES (chat antar stakeholder & agen LLM)
        |--------------------------------------------------------------------------
        */
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('interview_sessions')->onDelete('cascade');
            $table->foreignId('sender_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('sender', ['agent', 'stakeholder']);   // agent = LLM, stakeholder = user
            $table->text('content');
            $table->boolean('is_question')->default(false);      // true jika pesan dari agen berupa pertanyaan
            $table->boolean('validated')->default(false);        // true jika sudah lolos validasi Bano
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | QUESTION VALIDATIONS (opsional, log hasil cek per-pertanyaan)
        |--------------------------------------------------------------------------
        */
        Schema::create('question_validations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->constrained('messages')->onDelete('cascade');
            $table->json('violations')->nullable(); // daftar kesalahan (mis: ["QF4","CS3"])
            $table->boolean('passed')->default(false);
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | RAG KNOWLEDGE (pool pertanyaan yang SUDAH lolos validasi)
        |--------------------------------------------------------------------------
        | - hanya berisi pertanyaan yang sudah dianggap "benar"
        | - digunakan sebagai sumber RAG / self-learning
        |--------------------------------------------------------------------------
        */
        Schema::create('rag_knowledge', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained('projects')->onDelete('cascade');
            $table->text('question');                    // pertanyaan yang valid
            $table->text('validated_answer')->nullable(); // opsional: ringkasan jawaban/insight
            $table->string('source_type')->default('self_learned');
            // self_learned, self_repaired, admin_seed
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | STAKEHOLDER SUMMARIES (resume per stakeholder)
        |--------------------------------------------------------------------------
        */
        Schema::create('stakeholder_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stakeholder_id')->constrained('stakeholders')->onDelete('cascade');
            $table->text('summary')->nullable(); // ringkasan kebutuhan / insight
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | ANTIPOLA (taksonomi 34 kesalahan Bano et al., 2018)
        |--------------------------------------------------------------------------
        | - menyimpan kode kesalahan (QF1 ... TP4)
        | - deskripsi, contoh pertanyaan salah & benar
        | - menjadi acuan generate & validasi
        |--------------------------------------------------------------------------
        */
        Schema::create('antipola', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();          // QF1, QF2, ..., TP4
            $table->string('category');                // Question Formulation, dsb.
            $table->text('description');               // deskripsi kesalahan
            $table->text('bad_example')->nullable();   // contoh pertanyaan salah
            $table->text('good_example')->nullable();  // contoh pertanyaan benar
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | FALSEVALID (log pertanyaan yang GAGAL validasi + self-repair)
        |--------------------------------------------------------------------------
        | - menyimpan pertanyaan awal dari agen yang salah
        | - daftar kode kesalahan (violations)
        | - hasil self-repair + status apakah repair lolos
        |--------------------------------------------------------------------------
        */
        Schema::create('falsevalid', function (Blueprint $table) {
            $table->id();
            $table->foreignId('message_id')->nullable()->constrained('messages')->onDelete('cascade');
            $table->text('original_question');         // output awal LLM yang salah
            $table->json('violations');                // ["QF4","CS3", ...]
            $table->text('repair_question')->nullable(); // hasil self-repair
            $table->boolean('repair_passed')->default(false);
            $table->timestamps();
        });

        /*
        |--------------------------------------------------------------------------
        | PERSONAS (persona ad-hoc per stakeholder / project)
        |--------------------------------------------------------------------------
        | - digenerate dari background user/stakeholder
        | - digunakan RAG untuk memperkaya konteks agent
        |--------------------------------------------------------------------------
        */
        Schema::create('personas', function (Blueprint $table) {
            $table->id();
            // persona terkait stakeholder (bisa juga via user, tergantung desain)
            $table->foreignId('stakeholder_id')->constrained('stakeholders')->onDelete('cascade');
            $table->foreignId('project_id')->nullable()->constrained('projects')->onDelete('cascade');

            $table->enum('source_type', ['ad_hoc', 'admin_seed'])->default('ad_hoc');
            // snapshot background saat persona dibuat, supaya historisnya tidak hilang
            $table->text('background_snapshot')->nullable();
            // isi persona yang sudah digenerate LLM (profil, pain point, goal, dll)
            $table->longText('content');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personas');
        Schema::dropIfExists('falsevalid');
        Schema::dropIfExists('antipola');
        Schema::dropIfExists('stakeholder_summaries');
        Schema::dropIfExists('rag_knowledge');
        Schema::dropIfExists('question_validations');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('interview_sessions');
        Schema::dropIfExists('stakeholders');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('users');
    }
};
