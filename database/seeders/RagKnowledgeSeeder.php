<?php

namespace Database\Seeders;

use App\Models\RagKnowledge;
use App\Services\GeminiClient;
use App\Services\QuestionValidator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RagKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $validator = app(QuestionValidator::class);
        $gemini = app(GeminiClient::class);

        DB::table('rag_knowledge')->truncate();

        $questions = [
            'Bisa ceritakan bagaimana proses kerja atau cara manual yang biasa Anda lakukan saat ini?',
            'Apa tantangan terbesar yang Anda hadapi dalam menyelesaikan tugas harian Anda saat ini?',
            'Dalam pekerjaan Anda, aktivitas apa yang paling sering dilakukan dan paling menyita waktu?',
            'Jika Anda bisa meminta satu hal untuk mempermudah pekerjaan Anda, apa itu?',
            'Bagaimana Anda biasanya mengatasi masalah atau kesalahan yang terjadi dalam proses saat ini?',
            'Siapa saja yang biasanya terlibat atau harus Anda hubungi saat mengerjakan tugas ini?',
            'Informasi penting apa yang menurut Anda wajib selalu mudah dilihat saat bekerja?',
            'Bisa ceritakan kondisi ideal dalam pekerjaan Anda yang ingin dipertahankan?',
            'Apa dampak paling terasa bagi Anda ketika proses yang sekarang sedang ramai atau padat?',
            'Kapan biasanya terjadi keterlambatan, dan apa pemicu yang paling sering terjadi?',

            'Bagaimana alur pendaftaran pasien saat ini dari awal sampai pasien bertemu dokter?',
            'Di bagian mana pasien paling sering bingung atau salah paham saat membuat janji?',
            'Informasi apa yang biasanya kurang lengkap ketika pasien membuat janji lewat pesan?',
            'Hal apa yang paling sering membuat jadwal dokter berubah secara mendadak?',
            'Bagaimana cara Anda memastikan pasien benar-benar menerima konfirmasi jadwal?',
            'Dalam sehari, kapan jam tersibuk di klinik dan apa penyebab utamanya?',
            'Bagaimana Anda biasanya mengatur pasien yang datang tanpa janji ketika jadwal sudah penuh?',
            'Kriteria apa yang Anda pakai untuk menentukan urutan pasien ketika banyak yang datang bersamaan?',
            'Apa yang biasanya terjadi ketika pasien datang terlambat dari jadwalnya?',
            'Bagaimana Anda menangani permintaan pasien untuk pindah jadwal di hari yang sama?',
            'Kapan Anda memutuskan pasien perlu dipindahkan ke hari lain, dan apa alasannya?',
            'Informasi apa yang dokter butuhkan sebelum memulai sesi pelayanan hari itu?',
            'Apa yang paling mengganggu alur pelayanan ketika antrian sedang menumpuk?',
            'Bagaimana Anda biasanya memberi tahu pasien tentang perkiraan waktu tunggu?',
            'Apa saja pertanyaan yang paling sering ditanyakan pasien saat menunggu di klinik?',
            'Bagaimana Anda mencatat pasien yang tidak hadir, dan apa yang biasanya jadi penyebabnya?',
            'Apa pola umum pasien yang sering melewatkan janji, dan bagaimana Anda mengetahuinya?',
            'Kondisi seperti apa yang membuat pasien cenderung membatalkan janji mendadak?',
            'Bagaimana Anda membedakan pasien kontrol rutin dengan pasien keluhan baru saat penjadwalan?',
            'Apa yang menurut Anda paling membantu untuk mengurangi miskomunikasi antara admin dan dokter?',

            'Saat ini, bagaimana dokter mengetahui daftar pasien yang akan dilayani hari ini?',
            'Informasi apa yang paling dibutuhkan dokter untuk memulai konsultasi dengan cepat?',
            'Kapan dokter biasanya merasa terganggu karena interupsi terkait jadwal atau antrian?',
            'Bagaimana dokter menandai pasien yang sudah dilayani agar admin tidak salah mengarahkan pasien berikutnya?',
            'Apa yang dokter lakukan ketika ada pasien prioritas datang di tengah antrian?',
            'Bagaimana dokter biasanya menangani perbedaan antara jadwal yang tercatat dan pasien yang datang di lapangan?',
            'Apa yang paling sering membuat durasi konsultasi melebar dari perkiraan?',
            'Bagaimana dokter mengatur waktu agar pasien tetap merasa diperhatikan meski antrian banyak?',
            'Informasi apa yang dokter ingin tahu lebih awal ketika ada perubahan jadwal mendadak?',
            'Bagaimana cara dokter memastikan pasien memahami kapan harus kembali kontrol?',

            'Saat ini, bagaimana Anda sebagai pasien membuat janji sebelum datang ke klinik?',
            'Bagian mana yang paling membuat Anda ragu apakah jadwal Anda sudah tercatat?',
            'Kapan Anda biasanya baru sempat mengurus janji, dan apa yang membuat waktunya terbatas?',
            'Apa yang paling membuat Anda lupa atau terlewat janji kontrol?',
            'Bagaimana Anda biasanya memberi tahu klinik jika tidak bisa datang sesuai jadwal?',
            'Apa yang membuat Anda merasa tidak enak untuk membatalkan atau mengubah jadwal?',
            'Informasi apa yang Anda butuhkan agar bisa memperkirakan kapan sebaiknya berangkat ke klinik?',
            'Apa pengalaman paling melelahkan bagi Anda saat menunggu pelayanan di klinik?',
            'Apa yang biasanya Anda lakukan ketika jadwal berubah mendadak dan Anda sudah terlanjur siap berangkat?',
            'Kondisi seperti apa yang membuat Anda memilih datang tanpa janji?',
            'Apa yang membuat Anda merasa layanan berjalan tertib dan adil saat menunggu antrian?',
            'Bagaimana cara Anda memilih waktu kunjungan yang cocok dengan aktivitas harian Anda?',
            'Apa yang paling membantu untuk mengurangi waktu tunggu Anda di lokasi?',
            'Jika ada pendamping, bagaimana biasanya pembagian peran antara Anda dan pendamping saat mengurus janji?',
            'Informasi apa yang sebaiknya juga diketahui pendamping agar kunjungan berjalan lancar?',
            'Apa kendala utama yang Anda rasakan ketika harus memberi data diri lewat pesan singkat?',
            'Apa yang membuat Anda percaya bahwa jadwal dan informasi yang Anda terima itu sudah benar?',
            'Bagaimana Anda biasanya menyimpan informasi jadwal agar tidak lupa?',
            'Apa yang membuat Anda merasa tenang ketika menunggu giliran di klinik?',
            'Jika Anda pernah tidak hadir, apa penyebab utamanya waktu itu?',

            'Jika ada perubahan jadwal, cara penyampaian seperti apa yang paling jelas bagi Anda?',
            'Informasi apa yang harus ada dalam konfirmasi jadwal agar tidak menimbulkan salah paham?',
            'Bagaimana cara Anda mengetahui bahwa pesan konfirmasi yang Anda terima benar-benar resmi dari klinik?',
            'Kapan waktu yang paling tepat untuk menerima pengingat sebelum jadwal?',
            'Jika pengingat datang terlalu sering, apa dampaknya bagi Anda?',
            'Jika pengingat datang terlalu dekat dengan jadwal, apa dampaknya bagi Anda?',
            'Bagaimana Anda ingin diberi tahu jika perkiraan waktu tunggu berubah saat Anda sudah di perjalanan?',
            'Apa yang paling penting bagi Anda ketika harus menunggu, selain lamanya waktu tunggu?',
            'Apa indikator sederhana yang membuat Anda merasa antrian bergerak dengan baik?',
            'Apa yang menurut Anda membuat koordinasi antar petugas terasa rapi dari sudut pandang pasien?',
        ];

        $passedRows = [];
        $failedRows = [];
        $processed = 0;
        $total = count($questions);

        foreach ($questions as $question) {
            $processed++;
            $question = trim((string) $question);

            if ($question === '') {
                continue;
            }

            if (substr_count($question, '?') !== 1) {
                continue;
            }

            if (mb_strlen($question) > 300) {
                continue;
            }

            if ($this->command) {
                $this->command->line('Validating '.$processed.'/'.$total.': '.$question);
            }

            $repairResult = $validator->repairToPassStrict($question, 5);
            if (! (bool) ($repairResult['passed'] ?? false)) {
                $failedRows[] = [
                    'question' => $question,
                    'reason' => 'self_repair_failed',
                    'violations' => $repairResult['violations'] ?? [],
                ];

                continue;
            }

            $finalQuestion = (string) ($repairResult['final_question'] ?? $question);
            $sourceType = (bool) ($repairResult['repaired'] ?? false) ? 'admin_seed_repaired' : 'admin_seed';

            $embedding = $gemini->embed($finalQuestion);
            if (empty($embedding)) {
                $failedRows[] = [
                    'question' => $finalQuestion,
                    'reason' => 'embedding_failed',
                    'violations' => [],
                ];

                continue;
            }

            $row = [
                'project_id' => null,
                'question' => $finalQuestion,
                'source_type' => $sourceType,
                'is_valid' => true,
                'embedding' => $embedding,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            RagKnowledge::create($row);
            $passedRows[] = $row;

            if ($this->command && ($processed % 5 === 0)) {
                $this->command->info('Progress: '.$processed.'/'.count($questions).' diproses, '.count($passedRows).' tersimpan.');
            }
        }

        if ($this->command) {
            $this->command->info('RagKnowledgeSeeder selesai: '.count($passedRows).' pertanyaan lolos validator penuh + embedding.');

            if (! empty($failedRows)) {
                $samples = array_slice($failedRows, 0, 8);
                $sampleText = collect($samples)->map(function (array $row) {
                    $violations = empty($row['violations']) ? '-' : implode(',', $row['violations']);

                    return '- '.$row['reason'].' | '.$row['question'].' | violations: '.$violations;
                })->implode(PHP_EOL);

                $this->command->warn('Ada '.count($failedRows).' pertanyaan yang tidak disimpan karena gagal validasi penuh/embedding.');
                $this->command->warn("Sample:\n".$sampleText);
            }
        }
    }
}
