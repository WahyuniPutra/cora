<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AntipolaSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('antipola')->insert([
            // =========================
            // 1. QUESTION FORMULATION
            // =========================
            [
                'code' => 'QF1',
                'category' => 'Question Formulation',
                'description' => 'Pertanyaan kabur atau ambigu.',
                'bad_example' => 'Bagaimana menurut Anda sistemnya, oke atau tidak?',
                'good_example' => 'Apa tantangan utama Anda saat menggunakan sistem akademik online?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QF2',
                'category' => 'Question Formulation',
                'description' => 'Pertanyaan terlalu teknis bagi stakeholder non-teknis.',
                'bad_example' => 'Apakah API endpoint JSON untuk query nilai mahasiswa sudah menggunakan pagination?',
                'good_example' => 'Bagaimana pengalaman Anda saat mengakses data nilai di portal akademik?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QF3',
                'category' => 'Question Formulation',
                'description' => 'Pertanyaan tidak relevan dengan konteks kebutuhan.',
                'bad_example' => 'Apa pendapat Anda tentang tren AI generatif di tahun 2025?',
                'good_example' => 'Apakah Anda pernah kesulitan login ke portal akademik?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QF4',
                'category' => 'Question Formulation',
                'description' => 'Pertanyaan ganda (double-barrelled).',
                'bad_example' => 'Apakah sistem mudah digunakan dan tampilannya menarik?',
                'good_example' => 'Apakah sistem mudah digunakan?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QF5',
                'category' => 'Question Formulation',
                'description' => 'Pertanyaan terlalu panjang dan rumit.',
                'bad_example' => 'Bisakah Anda jelaskan dari mulai membuka portal, login, mencari menu, memilih mata kuliah, mengunduh jadwal, dan seberapa sering gagal?',
                'good_example' => 'Bagaimana cara Anda biasanya mencari jadwal kuliah di sistem?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QF6',
                'category' => 'Question Formulation',
                'description' => 'Pertanyaan memimpin jawaban (leading question).',
                'bad_example' => 'Menurut Anda sistem ini sudah sangat cepat, bukan?',
                'good_example' => 'Bagaimana pendapat Anda tentang kecepatan sistem saat digunakan?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QF7',
                'category' => 'Question Formulation',
                'description' => 'Pertanyaan langsung menyorot solusi, bukan kebutuhan.',
                'bad_example' => 'Fitur registrasi sebaiknya pakai QR code kan?',
                'good_example' => 'Apa kendala yang Anda alami saat menggunakan fitur registrasi?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QF8',
                'category' => 'Question Formulation',
                'description' => 'Pertanyaan terlalu umum dan tidak fokus.',
                'bad_example' => 'Bagaimana pendapat Anda tentang sistem ini?',
                'good_example' => 'Apakah Anda kesulitan mencari menu pembayaran UKT di sistem?',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // =========================
            // 2. QUESTION OMISSION
            // =========================
            [
                'code' => 'QO1',
                'category' => 'Question Omission',
                'description' => 'Tidak melibatkan pengguna akhir atau stakeholder penting.',
                'bad_example' => 'Hanya mewawancarai staf IT tanpa berbicara pada mahasiswa.',
                'good_example' => 'Sebagai mahasiswa, fitur apa yang paling sering Anda gunakan di portal?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QO2',
                'category' => 'Question Omission',
                'description' => 'Tidak menanyakan kebutuhan inti, hanya hal permukaan.',
                'bad_example' => 'Hanya bertanya tentang warna tampilan dan tema.',
                'good_example' => 'Apa tujuan utama Anda saat mengakses portal akademik?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QO3',
                'category' => 'Question Omission',
                'description' => 'Tidak melakukan probing atau tindak lanjut setelah jawaban penting.',
                'bad_example' => '“Login sering gagal ya?” lalu pindah topik tanpa menggali.',
                'good_example' => 'Anda menyebutkan login sering gagal. Bisa ceritakan kapan terakhir kali terjadi dan apa yang muncul di layar?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QO4',
                'category' => 'Question Omission',
                'description' => 'Tidak menanyakan proses atau sistem yang sudah ada sebelumnya.',
                'bad_example' => 'Langsung bertanya tentang sistem baru tanpa membahas cara lama.',
                'good_example' => 'Sebelum sistem ini ada, bagaimana Anda biasanya mengurus KRS dan administrasi akademik?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'QO5',
                'category' => 'Question Omission',
                'description' => 'Tidak menanyakan prioritas kebutuhan.',
                'bad_example' => 'Mencatat banyak kebutuhan tanpa tahu mana yang paling penting.',
                'good_example' => 'Dari semua kebutuhan yang Anda sebutkan, mana yang paling mendesak dan mengapa?',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // =========================
            // 3. ORDER OF QUESTIONS
            // =========================
            [
                'code' => 'OQ1',
                'category' => 'Order of Questions',
                'description' => 'Urutan pertanyaan tidak terstruktur, melompat-lompat antar topik.',
                'bad_example' => 'Bertanya login → lalu keamanan → lalu jadwal kuliah tanpa pola.',
                'good_example' => 'Mulai dari pengalaman umum, lalu masalah login, kemudian fitur spesifik seperti KRS atau pembayaran.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'OQ2',
                'category' => 'Order of Questions',
                'description' => 'Tidak ada pembukaan wawancara.',
                'bad_example' => 'Langsung bertanya detail teknis tanpa pengantar.',
                'good_example' => 'Terima kasih sudah meluangkan waktu. Saya ingin memahami pengalaman Anda menggunakan sistem akademik kampus ini.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'OQ3',
                'category' => 'Order of Questions',
                'description' => 'Tidak ada transisi antar topik.',
                'bad_example' => '“Login Anda bermasalah? Ngomong-ngomong, warna tombolnya suka tidak?”',
                'good_example' => 'Kita sudah membahas pengalaman login, sekarang saya ingin bertanya tentang proses KRS di sistem ini.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'OQ4',
                'category' => 'Order of Questions',
                'description' => 'Tidak ada ringkasan dan penutup wawancara.',
                'bad_example' => '“Oke selesai ya.” tanpa merangkum poin penting.',
                'good_example' => 'Jadi, kendala utama Anda adalah login dan pencarian jadwal. Terima kasih banyak atas masukannya, ini sangat membantu.',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // =========================
            // 4. COMMUNICATION SKILLS
            // =========================
            [
                'code' => 'CS1',
                'category' => 'Communication Skills',
                'description' => 'Menggunakan bahasa yang membingungkan atau terlalu abstrak.',
                'bad_example' => 'Menurut Anda, sejauh mana sistem ini memenuhi ekspektasi usability?',
                'good_example' => 'Bagian mana dari sistem ini yang paling membingungkan saat Anda gunakan?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'CS2',
                'category' => 'Communication Skills',
                'description' => 'Mengulang pertanyaan yang sama berkali-kali tanpa tujuan.',
                'bad_example' => '“Login sering gagal ya? Sering error ya? Tidak bisa masuk ya?”',
                'good_example' => 'Login Anda sering gagal, bisa ceritakan satu contoh kejadian yang paling mengganggu?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'CS3',
                'category' => 'Communication Skills',
                'description' => 'Menggunakan jargon teknis tanpa penjelasan.',
                'bad_example' => 'Apakah cron job di server sering timeout saat sinkronisasi data?',
                'good_example' => 'Apakah Anda pernah mengalami data tidak tersimpan atau hilang setelah menekan simpan?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'CS4',
                'category' => 'Communication Skills',
                'description' => 'Nada pertanyaan seperti menginterogasi atau menyalahkan.',
                'bad_example' => 'Kenapa Anda tidak bisa menggunakan sistem dengan benar?',
                'good_example' => 'Apakah ada bagian dari sistem yang sulit Anda pahami saat pertama kali menggunakannya?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'CS5',
                'category' => 'Communication Skills',
                'description' => 'Tidak mendengarkan jawaban dan langsung ganti topik.',
                'bad_example' => 'Responden menyebutkan masalah login, pewawancara langsung tanya tentang warna tampilan.',
                'good_example' => 'Tadi Anda menyebutkan masalah login. Bisa dijelaskan lebih rinci situasinya?',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // =========================
            // 5. ANALYST BEHAVIOUR
            // =========================
            [
                'code' => 'AB1',
                'category' => 'Analyst Behaviour',
                'description' => 'Pewawancara tampak tidak siap dan tidak punya tujuan jelas.',
                'bad_example' => '“Saya kurang tahu mau tanya apa, cerita saja deh.”',
                'good_example' => 'Hari ini saya ingin fokus pada pengalaman Anda mengisi KRS di sistem ini.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'AB2',
                'category' => 'Analyst Behaviour',
                'description' => 'Pewawancara terlalu percaya diri dan mengklaim sudah tahu masalahnya.',
                'bad_example' => 'Saya sudah tahu masalah Anda pasti di internet yang lambat.',
                'good_example' => 'Menurut Anda, apa masalah utama yang paling menghambat saat menggunakan sistem ini?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'AB3',
                'category' => 'Analyst Behaviour',
                'description' => 'Pewawancara tergesa-gesa dan sering memotong jawaban.',
                'bad_example' => '“Iya-iya saya paham, sekarang lanjut ke fitur lain ya.”',
                'good_example' => 'Silakan lanjutkan, saya ingin benar-benar memahami pengalaman Anda tadi.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'AB4',
                'category' => 'Analyst Behaviour',
                'description' => 'Perilaku tidak profesional (tidak fokus, bercanda berlebihan).',
                'bad_example' => 'Bercanda tentang keluhan user atau memainkan HP saat wawancara.',
                'good_example' => 'Menjaga sikap profesional, fokus mendengarkan, dan mencatat poin penting.',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // =========================
            // 6. CUSTOMER INTERACTION
            // =========================
            [
                'code' => 'CI1',
                'category' => 'Customer Interaction',
                'description' => 'Tidak membangun rapport atau rasa nyaman di awal.',
                'bad_example' => 'Langsung bertanya masalah tanpa menyapa.',
                'good_example' => 'Terima kasih sudah bersedia meluangkan waktu. Saya ingin mendengar pengalaman Anda menggunakan sistem ini.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'CI2',
                'category' => 'Customer Interaction',
                'description' => 'Sering memotong pembicaraan stakeholder.',
                'bad_example' => 'Memotong kalimat sebelum responden selesai berbicara.',
                'good_example' => 'Membiarkan responden menyelesaikan jawabannya sebelum menanyakan hal berikutnya.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'CI3',
                'category' => 'Customer Interaction',
                'description' => 'Memaksakan ide atau preferensi pewawancara.',
                'bad_example' => 'Fitur ini kan jelas bermanfaat, Anda pasti setuju, kan?',
                'good_example' => 'Bagaimana pendapat Anda jika fitur ini ditambahkan ke sistem?',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'CI4',
                'category' => 'Customer Interaction',
                'description' => 'Tidak menyesuaikan bahasa dengan tingkat pemahaman stakeholder.',
                'bad_example' => 'Menggunakan istilah teknis rumit kepada pengguna awam.',
                'good_example' => 'Menggunakan istilah yang sederhana dan menjelaskan konsep teknis dengan contoh yang dekat dengan keseharian stakeholder.',
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // =========================
            // 7. TEAMWORK & PLANNING
            // =========================
            [
                'code' => 'TP1',
                'category' => 'Teamwork & Planning',
                'description' => 'Kurang koordinasi dalam tim pewawancara.',
                'bad_example' => 'Beberapa pewawancara bertanya bersamaan tanpa pembagian peran.',
                'good_example' => 'Sebelum wawancara, tim membagi peran: siapa yang bertanya, siapa yang mencatat, siapa yang mengamati.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'TP2',
                'category' => 'Teamwork & Planning',
                'description' => 'Pertanyaan tumpang tindih antar anggota tim.',
                'bad_example' => 'Pewawancara A dan B sama-sama menanyakan login dengan cara yang mirip.',
                'good_example' => 'Pewawancara A fokus pada proses bisnis, pewawancara B fokus pada kebutuhan informasi dan laporan.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'TP3',
                'category' => 'Teamwork & Planning',
                'description' => 'Manajemen waktu wawancara buruk.',
                'bad_example' => 'Wawancara melewati waktu jauh lebih lama tanpa pemberitahuan.',
                'good_example' => 'Di awal menjelaskan durasi wawancara dan berusaha menjaga pertanyaan sesuai batas waktu.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'TP4',
                'category' => 'Teamwork & Planning',
                'description' => 'Tidak memanfaatkan panduan atau catatan yang sudah disusun.',
                'bad_example' => 'Mengabaikan daftar pertanyaan dan bertanya secara acak.',
                'good_example' => 'Menggunakan panduan wawancara dan menyesuaikan dengan jawaban stakeholder tanpa meninggalkan tujuan utama.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
