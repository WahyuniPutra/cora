<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class RagKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Bersihkan data lama agar tidak duplikat saat seeding ulang
        DB::table('rag_knowledge')->truncate(); 

        $data = [
            // =========================
            // GOOD QUESTION EXAMPLES (Admin Seeded)
            // =========================
            [
                'project_id' => null,
                'question' => 'Bisa ceritakan bagaimana proses kerja atau cara manual yang biasa Anda lakukan saat ini?',
                'validated_answer' => 'Pertanyaan pembuka yang baik untuk menggali user journey dan workflow existing (As-Is Process).',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Apa tantangan terbesar yang Anda hadapi dalam menyelesaikan tugas harian Anda saat ini?',
                'validated_answer' => 'Fokus pada pain points dan masalah utama pengguna (problem-oriented) sebelum ada sistem.',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Dalam pekerjaan Anda, aktivitas apa yang paling sering dilakukan dan paling butuh bantuan sistem?',
                'validated_answer' => 'Mengidentifikasi prioritas fitur (core needs) berdasarkan frekuensi dan urgensi.',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Jika Anda bisa meminta satu hal "ajaib" untuk mempermudah pekerjaan Anda, apa itu?',
                'validated_answer' => 'Pertanyaan "magic wand" untuk menggali kebutuhan tersembunyi (latent needs) atau ide solusi.',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Bagaimana Anda biasanya mengatasi masalah atau kesalahan yang terjadi dalam proses saat ini?',
                'validated_answer' => 'Menggali perilaku penanganan masalah (error handling behavior) dan workaround manual.',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Siapa saja yang biasanya terlibat atau harus Anda hubungi saat mengerjakan tugas ini?',
                'validated_answer' => 'Mengidentifikasi stakeholder lain atau kolaborasi dalam proses bisnis (workflow context).',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Informasi penting apa yang menurut Anda wajib selalu tampil dan mudah dilihat?',
                'validated_answer' => 'Spesifik menggali kebutuhan informasi (information needs) untuk dashboard atau report.',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Bisa ceritakan pengalaman sukses atau kondisi ideal dalam pekerjaan Anda yang ingin dipertahankan?',
                'validated_answer' => 'Validasi value positif yang tidak boleh hilang (success criteria).',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Apa tantangan utama dalam pengelolaan data akademik saat ini?',
                'validated_answer' => 'Contoh perbaikan dari pertanyaan kabur, lebih spesifik menggali masalah pada proses existing.',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Bagaimana proses akses informasi nilai akademik yang ideal menurut Anda?',
                'validated_answer' => 'Contoh menggali ekspektasi pengguna terhadap sistem baru (User Expectations).',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Apakah Anda pernah mengalami kesulitan administrasi di proses yang lama?',
                'validated_answer' => 'Contoh perbaikan dari pertanyaan tidak relevan, fokus ke masalah nyata (pain points).',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Bagaimana langkah-langkah yang biasanya Anda lakukan untuk mencari jadwal kuliah saat ini?',
                'validated_answer' => 'Contoh perbaikan dari pertanyaan rumit, memecah proses menjadi langkah sederhana (Task Analysis).',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Apa harapan utama Anda terhadap fitur registrasi yang baru nanti?',
                'validated_answer' => 'Contoh perbaikan dari pertanyaan leading, menggali harapan/goals.',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Sebagai mahasiswa, layanan apa yang paling sering Anda butuhkan dari kampus?',
                'validated_answer' => 'Contoh pertanyaan untuk memastikan kebutuhan pengguna akhir teridentifikasi.',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Apa tujuan utama yang ingin Anda capai dengan adanya portal akademik baru?',
                'validated_answer' => 'Contoh pertanyaan untuk menggali tujuan strategis (Business Goals/User Goals).',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'project_id' => null,
                'question' => 'Anda menyebutkan proses login lama sering gagal, bisa ceritakan dampaknya bagi Anda?',
                'validated_answer' => 'Contoh teknik probing untuk menggali dampak masalah (Impact Analysis).',
                'source_type' => 'admin_seed',
                'is_valid' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('rag_knowledge')->insert($data);
    }
}
