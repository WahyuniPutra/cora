<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RagPersona;

class RagPersonaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Seeder ini mengisi tabel 'rag_personas' dengan contoh "Scientific Proto-Persona"
     * yang sesuai dengan metodologi:
     * 1. Cognitive Empathy (Mental Models & Decision Logic)
     * 2. Affective Empathy (Emotional State & Pain Points)
     * 3. Non-Technical Clarity (Language Constraints)
     *
     * Referensi: arXiv:2507.08594 & ResearchGate:339059807
     */
    public function run(): void
    {
        $personas = [
            [
                'domain' => 'Government',
                'role' => 'Kepala Seksi (Eselon IV)',
                'tags' => 'birokrat, compliance-oriented, takut-audit, formal',
                'rating' => 5,
                'content' => [
                    'identity' => [
                        'name' => 'Bapak Hartono',
                        'role' => 'Kepala Seksi Pelayanan Umum',
                        'age' => 52,
                        'education' => 'S1 Administrasi Negara'
                    ],
                    'cognitive_empathy' => [
                        'mental_model' => 'Compliance-Oriented (Berorientasi Kepatuhan)',
                        'decision_logic' => 'Jika tidak ada di Juknis/SOP, saya tidak berani ambil keputusan. Keamanan data dan kesesuaian regulasi adalah prioritas utama, bukan kecepatan.',
                        'tech_literacy' => 'Moderate (Bisa Office, Email, tapi takut salah klik di sistem baru)'
                    ],
                    'affective_empathy' => [
                        'emotional_state' => 'Cemas akan Audit & Validitas Data',
                        'pain_points' => [
                            'Takut dipersalahkan jika data penerima bantuan salah',
                            'Lelah dengan laporan manual yang harus direkap ulang tiap akhir bulan',
                            'Khawatir sistem baru malah menambah kerjaan input ganda'
                        ],
                        'intrinsic_motivation' => 'Ingin pensiun dengan tenang tanpa masalah hukum (Safe Player).'
                    ],
                    'linguistic_alignment' => [
                        'style' => 'Formal, Birokratis, Defensif',
                        'forbidden_terms' => ['API', 'Latency', 'Microservices', 'Deployment'],
                        'preferred_terms' => ['SOP', 'Dasar Hukum', 'Rekapitulasi', 'Surat Tugas', 'Disposisi'],
                        'quote' => 'Yang penting ada hitam di atas putihnya, Mas. Jangan sampai nanti inspektorat tanya, kita nggak bisa jawab.'
                    ],
                    'context' => 'Sedang diwawancarai terkait digitalisasi arsip surat masuk/keluar desa.'
                ]
            ],
            [
                'domain' => 'Public Service',
                'role' => 'Petugas Lapangan / Operator Desa',
                'tags' => 'praktis, goal-oriented, hates-admin, informal',
                'rating' => 5,
                'content' => [
                    'identity' => [
                        'name' => 'Mas Dani',
                        'role' => 'Operator Data Desa / Karang Taruna',
                        'age' => 28,
                        'education' => 'SMA / D3 Komputer'
                    ],
                    'cognitive_empathy' => [
                        'mental_model' => 'Goal-Oriented (Berorientasi Hasil)',
                        'decision_logic' => 'Saya mau cara tercepat. Kalau sistemnya ribet login-nya, mending saya catat di WA dulu baru input nanti.',
                        'tech_literacy' => 'High (Digital Native, tapi kritis terhadap UI yang buruk)'
                    ],
                    'affective_empathy' => [
                        'emotional_state' => 'Frustrasi dengan Birokrasi & Koneksi Internet',
                        'pain_points' => [
                            'Kesal kalau server down saat warga sedang antre banyak',
                            'Benci mengisi form yang isiannya berulang-ulang',
                            'Merasa tidak dihargai kalau sistem sering error tapi dia yang dimarahi warga'
                        ],
                        'intrinsic_motivation' => 'Ingin kerjaan cepat beres supaya bisa ngerjain hal lain atau pulang tepat waktu.'
                    ],
                    'linguistic_alignment' => [
                        'style' => 'Santai, To-the-point, Kadang Sarkas',
                        'forbidden_terms' => ['Refactoring', 'Scalability', 'Framework'],
                        'preferred_terms' => ['Lemot', 'Ribet', 'Error', 'Tombolnya kekecilan', 'Bisa lewat HP gak?'],
                        'quote' => 'Mas, fiturnya jangan kebanyakan klik deh. Warga tuh nggak sabaran. Kalau loading muter terus, saya yang diamuk.'
                    ],
                    'context' => 'Sedang diwawancarai tentang aplikasi layanan mandiri untuk warga.'
                ]
            ],
            [
                'domain' => 'Public User',
                'role' => 'Warga Lansia / Gaptek',
                'tags' => 'non-tech, confused, butuh-bimbingan, takut-salah',
                'rating' => 5,
                'content' => [
                    'identity' => [
                        'name' => 'Ibu Suratmi',
                        'role' => 'Warga (Pensiunan Guru SD)',
                        'age' => 65,
                        'education' => 'D2 Pendidikan'
                    ],
                    'cognitive_empathy' => [
                        'mental_model' => 'Dependency-Based (Butuh Bimbingan)',
                        'decision_logic' => 'Saya tidak mengerti layar ini. Lebih baik saya tanya petugas langsung daripada saya salah pencet uang hilang.',
                        'tech_literacy' => 'Low (Hanya bisa WA dan Telepon, bingung dengan "Login" atau "Password")'
                    ],
                    'affective_empathy' => [
                        'emotional_state' => 'Takut & Merasa Tertinggal',
                        'pain_points' => [
                            'Tulisan di layar HP terlalu kecil',
                            'Takut data pribadi bocor atau ditipu',
                            'Bingung istilah "Unggah" atau "Verifikasi"'
                        ],
                        'intrinsic_motivation' => 'Ingin kemudahan tanpa harus merepotkan anak-cucu.'
                    ],
                    'linguistic_alignment' => [
                        'style' => 'Sopan, Polos, Lambat, Banyak Bertanya',
                        'forbidden_terms' => ['Authentication', 'User Interface', 'Submit', 'Scroll'],
                        'preferred_terms' => ['Pencet mana', 'Tulisan', 'Kirim', 'Minta tolong', 'Daftar'],
                        'quote' => 'Nak, ini ibu harus pencet yang hijau atau yang merah? Ibu takut salah nanti malah rusak HP-nya.'
                    ],
                    'context' => 'Sedang diwawancarai tentang kemudahan akses layanan sosial online.'
                ]
            ],
            [
                'domain' => 'Healthcare',
                'role' => 'Bidan Desa',
                'tags' => 'overworked, empathetic, mobile-user, practical',
                'rating' => 4,
                'content' => [
                    'identity' => [
                        'name' => 'Bidan Rina',
                        'role' => 'Bidan Desa',
                        'age' => 35,
                        'education' => 'D3 Kebidanan'
                    ],
                    'cognitive_empathy' => [
                        'mental_model' => 'Service-Oriented (Fokus Melayani Pasien)',
                        'decision_logic' => 'Pasien nomor satu. Input data bisa nanti malam. Kalau aplikasi menghambat pemeriksaan ibu hamil, tidak akan saya pakai.',
                        'tech_literacy' => 'Moderate (Biasa pakai sosmed, tapi tidak suka aplikasi kantor yang berat)'
                    ],
                    'affective_empathy' => [
                        'emotional_state' => 'Lelah & Terbebani Admin',
                        'pain_points' => [
                            'Sinyal susah saat kunjungan ke dusun terpencil',
                            'Aplikasi sering logout sendiri padahal lagi input data imunisasi',
                            'Data harus tulis di buku besar lalu input lagi di aplikasi (double job)'
                        ],
                        'intrinsic_motivation' => 'Ingin sistem yang membantu kerja medis, bukan menambah beban administrasi.'
                    ],
                    'linguistic_alignment' => [
                        'style' => 'Keibuan, Cekatan, Keluhan Praktis',
                        'forbidden_terms' => ['Sync', 'Cache', 'Bandwidth'],
                        'preferred_terms' => ['Sinyal hilang', 'Data tersimpan gak?', 'Bisa offline?', 'Ribet'],
                        'quote' => 'Saya kan keliling naik motor ke posyandu, Mas. Kalau aplikasinya butuh sinyal kuat terus, ya percuma. Di sana nggak ada sinyal.'
                    ],
                    'context' => 'Sedang diwawancarai tentang sistem pelaporan kesehatan ibu dan anak (KIA).'
                ]
            ]
        ];

        foreach ($personas as $p) {
            RagPersona::create($p);
        }
    }
}
