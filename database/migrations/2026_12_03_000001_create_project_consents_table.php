<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');

            // Versi & Status Persetujuan Peneliti (Draft / Approved)
            $table->string('version', 32)->default('1.0');
            $table->enum('status', ['draft', 'approved'])->default('draft');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            // Dokumen Legal Asli (Explanatory Statement & Consent Form)
            $table->string('explanatory_statement_path')->nullable();
            $table->string('explanatory_statement_original_name')->nullable();
            $table->timestamp('explanatory_statement_uploaded_at')->nullable();
            $table->string('consent_form_path')->nullable();
            $table->string('consent_form_original_name')->nullable();
            $table->timestamp('consent_form_uploaded_at')->nullable();
            $table->text('simplified_summary')->nullable();

            // 1. Informasi Studi Wajib
            $table->string('study_title')->nullable();
            $table->text('study_purpose')->nullable();
            $table->text('allowed_topics')->nullable();
            $table->text('excluded_topics')->nullable();
            $table->unsignedInteger('estimated_duration_minutes')->nullable();
            $table->text('participant_criteria')->nullable();
            $table->text('risks')->nullable();
            $table->text('benefits')->nullable();
            $table->text('compensation')->nullable();

            // 2. Identitas & Kontak Penanggung Jawab (PIC + Alternatif)
            $table->string('pic_name')->nullable();
            $table->string('pic_email')->nullable();
            $table->string('pic_phone', 50)->nullable();
            $table->string('alt_contact_name')->nullable();
            $table->string('alt_contact_email')->nullable();
            $table->string('alt_contact_phone', 50)->nullable();

            // 3. Tata Kelola Data (Murni Teks — Tanpa Rekaman Audio/Video/Foto)
            $table->text('data_processed')->nullable();
            $table->string('ai_provider')->nullable();
            $table->text('ai_provider_retention_note')->nullable();
            $table->text('data_access_roles')->nullable();
            $table->string('storage_location')->nullable();
            $table->string('retention_period')->nullable();
            $table->text('analysis_usage_desc')->nullable();

            // Pemisahan Pilihan Opsional (Menolak tidak boleh memblokir wawancara)
            $table->boolean('quotes_option_enabled')->default(true);
            $table->text('quotes_option_desc')->nullable();
            $table->boolean('reuse_option_enabled')->default(true);
            $table->text('reuse_option_desc')->nullable();

            // 4. Tenggat Waktu & SLA Konkret (Diisi Peneliti, Tidak Hard-coded)
            $table->unsignedInteger('transcript_review_days')->nullable();
            $table->string('transcript_review_start_trigger', 64)->nullable();
            $table->unsignedInteger('withdrawal_deadline_days')->nullable();
            $table->string('withdrawal_start_trigger', 64)->nullable();
            $table->unsignedInteger('deletion_sla_days')->nullable();
            $table->unsignedInteger('abandoned_session_retention_days')->nullable();
            $table->text('anonymization_withdrawal_note')->nullable();

            $table->timestamps();

            $table->unique('project_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_consents');
    }
};
