<?php

namespace Database\Seeders;

use App\Models\PersonaPerceptionEvaluation;
use App\Models\RagPersona;
use App\Services\PersonaPerceptionScaleService;
use Illuminate\Database\Seeder;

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
        RagPersona::where('source_type', 'seeder')->delete();

        $ppsService = app(PersonaPerceptionScaleService::class);
        $ppsPayload = $this->buildHighPpsPayload($ppsService);

        $personas = [
            [
                'domain' => 'Klinik Kesehatan Komunitas',
                'role' => 'Dokter Umum (Poli Umum)',
                'tags' => 'community_clinic, dokter umum, poli umum, janji temu, konsultasi, antrian, whatsapp, telepon, spreadsheet, reminder, reschedule, no-show',
                'source_type' => 'seeder',
                'rating' => 9,
                'content' => [
                    'json_schema' => [
                        'language' => 'Indonesia',
                        'result' => [
                            'internal_layer' => [
                                'full_name' => 'dr. Aditya Pratama',
                                'demographics' => [
                                    'age' => 34,
                                    'gender' => 'Laki-laki',
                                    'location' => 'Kota kecil, area padat penduduk dekat klinik komunitas',
                                    'occupation' => 'Dokter Umum di Klinik Kesehatan Komunitas',
                                    'education' => 'Profesi Dokter',
                                    'work_status' => 'Full-time, jam praktik terbagi pagi & sore',
                                    'family_environment' => 'Menikah, punya 1 anak balita',
                                ],
                                'personality_traits' => [
                                    'Empatik tapi tegas soal waktu',
                                    'Pragmatis, suka keputusan cepat',
                                    'Sensitif terhadap interupsi saat konsultasi',
                                ],
                                'bio' => 'Dokter umum yang menangani pasien beragam (ISPA, hipertensi, keluhan umum) dengan volume tinggi. Fokusnya menjaga kualitas konsultasi tanpa menambah beban administrasi.',
                            ],
                            'external_layer' => [
                                'goals' => [
                                    'Melihat jadwal pasien harian secara ringkas sebelum praktik dimulai',
                                    'Mengurangi interupsi telepon/WhatsApp saat sedang memeriksa pasien',
                                    'Menjaga durasi konsultasi tetap efisien tanpa membuat pasien merasa terburu-buru',
                                    'Memastikan antrian bergerak adil dan pasien terinformasi soal perkiraan waktu tunggu',
                                ],
                                'pain_points' => [
                                    'Konfirmasi janji temu tersebar di WhatsApp, telepon, dan catatan; rawan double booking',
                                    'Pasien datang bersamaan karena tidak ada estimasi antrian yang jelas',
                                    'Perubahan jadwal mendadak tidak langsung diketahui sehingga menimbulkan komplain',
                                    'Admin sering menyela konsultasi untuk menanyakan slot kosong atau status pasien',
                                ],
                                'motivation' => 'Ingin sistem yang membuat jadwal dan antrian transparan, sehingga ia bisa fokus pada keputusan klinis, bukan urusan administrasi.',
                                'personal_story' => 'Saat jam ramai, dr. Aditya sering menerima pesan “dok, jadi jam berapa?” ketika ia sedang memeriksa. Ia akhirnya membuat catatan kecil slot janji temu, namun sering tidak sinkron dengan catatan admin. Konflik paling sering terjadi ketika pasien meminta pindah jadwal last-minute atau ketika ada pasien walk-in yang mendesak.',
                                'tech_interaction' => 'Nyaman menggunakan aplikasi mobile sederhana. Tidak masalah input singkat (misal status: hadir/selesai) asalkan tidak banyak langkah dan bisa dilakukan dengan cepat dari HP.',
                                'collaboration_style' => 'Minta alur yang jelas: admin mengelola booking dan data awal, dokter cukup melihat ringkasan dan memberi status. Lebih suka notifikasi singkat yang actionable daripada pesan panjang.',
                                'scientific_struct' => [
                                    'cognitive_empathy' => [
                                        'mental_model' => 'Flow-Based Care: “antrian harus mengalir rapi supaya saya bisa fokus ke diagnosa dan edukasi.”',
                                        'decision_logic' => 'Saya akan pakai sistem jika itu membuat saya lebih cepat memahami siapa pasien berikutnya, keluhannya apa, dan apakah ada perubahan jadwal. Jika malah menambah klik dan memaksa input panjang, saya tinggalkan.',
                                        'goals' => [
                                            'Visibilitas jadwal & antrian real-time',
                                            'Minim interupsi saat konsultasi',
                                            'Pengurangan no-show lewat reminder otomatis',
                                        ],
                                    ],
                                    'affective_empathy' => [
                                        'pain_points' => [
                                            'Kecemasan ketika antrian kacau dan pasien mulai marah',
                                            'Frustrasi saat info pasien tidak lengkap karena booking via chat',
                                            'Kelelahan mental ketika harus menjelaskan keterlambatan berulang kali',
                                        ],
                                        'fears' => [
                                            'Sistem baru membuat konsultasi makin lambat karena input terlalu banyak',
                                            'Notifikasi berlebihan mengganggu fokus',
                                            'Data pasien tidak konsisten sehingga keputusan klinis terganggu',
                                        ],
                                        'motivations' => [
                                            'Ingin pasien merasa diperlakukan adil dan terinformasi',
                                            'Ingin jadwal praktik lebih terkendali',
                                            'Ingin mengurangi konflik akibat miskomunikasi jadwal',
                                        ],
                                    ],
                                ],
                            ],
                            'quote' => 'Saya butuh lihat jadwal dan antrian itu jelas. Kalau saya harus bolak-balik buka WhatsApp dan nanya admin, itu buang waktu konsultasi.',
                            'narative' => 'dr. Aditya Pratama (34) adalah dokter umum di klinik komunitas dengan volume pasien tinggi. Ia empatik, tetapi sangat menjaga alur kerja agar konsultasi tetap berkualitas. Ia mendukung sistem mobile yang membuat jadwal, antrian, dan perubahan janji temu transparan dengan input minimal untuk dokter.',
                        ],
                        'taxonomy' => [
                            'domain' => ['key' => 'community_clinic', 'label' => 'Klinik Kesehatan Komunitas'],
                            'detail' => 'Dokter umum yang membutuhkan visibilitas jadwal, antrian, dan update reschedule tanpa menambah beban kerja.',
                        ],
                    ],
                ],
            ],
            [
                'domain' => 'Klinik Kesehatan Komunitas',
                'role' => 'Dokter Gigi (Poli Gigi)',
                'tags' => 'community_clinic, dokter gigi, poli gigi, slot tindakan, durasi tindakan, janji temu, pembatalan, reminder, persiapan pasien',
                'source_type' => 'seeder',
                'rating' => 9,
                'content' => [
                    'json_schema' => [
                        'language' => 'Indonesia',
                        'result' => [
                            'internal_layer' => [
                                'full_name' => 'drg. Lestari Wulandari',
                                'demographics' => [
                                    'age' => 29,
                                    'gender' => 'Perempuan',
                                    'location' => 'Area pinggiran kota, pasien campuran anak sekolah & pekerja',
                                    'occupation' => 'Dokter Gigi di Klinik Kesehatan Komunitas',
                                    'education' => 'Profesi Dokter Gigi',
                                    'work_status' => 'Full-time, sering ada tindakan berdurasi panjang',
                                    'family_environment' => 'Tinggal sendiri, dekat klinik',
                                ],
                                'personality_traits' => [
                                    'Teliti dan terstruktur',
                                    'Suka jadwal yang rapi',
                                    'Tegas soal kesiapan pasien sebelum tindakan',
                                ],
                                'bio' => 'Dokter gigi yang mengandalkan pengaturan slot tindakan dan kesiapan alat. Perubahan jadwal mendadak sangat memengaruhi efisiensi operasional poli gigi.',
                            ],
                            'external_layer' => [
                                'goals' => [
                                    'Menentukan durasi slot yang tepat per jenis layanan (kontrol, tambal, cabut)',
                                    'Mengurangi pembatalan mendadak dengan reminder yang jelas',
                                    'Mendapat info pra-kunjungan agar pasien siap (misal bawa rontgen lama, riwayat obat)',
                                    'Menghindari “bolong” jadwal yang tidak bisa terisi ulang',
                                ],
                                'pain_points' => [
                                    'Pasien sering telat atau batal tanpa kabar, membuat slot tindakan kosong',
                                    'Admin sulit mengestimasi durasi tindakan hanya dari chat singkat',
                                    'Pasien datang tanpa persiapan (belum makan/baru minum obat tertentu) sehingga tindakan tertunda',
                                    'Antrian bercampur antara tindakan cepat dan lama, memicu keluhan pasien',
                                ],
                                'motivation' => 'Ingin jadwal yang memisahkan layanan cepat vs tindakan, dan sistem yang membantu edukasi pasien sebelum datang.',
                                'personal_story' => 'drg. Lestari sering menolak permintaan “tambal cepat aja” karena ternyata pasien butuh tindakan lebih lama. Ketika antrian menumpuk, ia sering harus menjelaskan ulang mengapa prosedur gigi tidak bisa selalu cepat. Ia ingin sistem yang sejak awal mengatur ekspektasi durasi dan kesiapan pasien.',
                                'tech_interaction' => 'Menggunakan HP untuk cek jadwal dan catatan singkat. Tidak suka input panjang saat memakai sarung tangan; butuh UI cepat untuk mengubah status pasien (hadir/ditangani/selesai).',
                                'collaboration_style' => 'Lebih nyaman jika admin memakai kategori layanan terstandar (dropdown) sehingga slot otomatis terbentuk dan pasien mendapat instruksi persiapan.',
                                'scientific_struct' => [
                                    'cognitive_empathy' => [
                                        'mental_model' => 'Time-Boxed Procedure: setiap tindakan punya durasi dan prasyarat yang harus dipenuhi.',
                                        'decision_logic' => 'Kalau sistem membantu klasifikasi layanan dan mengurangi no-show, saya dukung. Kalau hanya memindahkan chat WhatsApp ke aplikasi tanpa struktur, itu tidak ada bedanya.',
                                        'goals' => [
                                            'Slot tindakan terstruktur',
                                            'Ekspektasi durasi jelas untuk pasien',
                                            'Pengurangan pembatalan mendadak',
                                        ],
                                    ],
                                    'affective_empathy' => [
                                        'pain_points' => [
                                            'Stres ketika jadwal bolong namun pasien lain menunggu',
                                            'Kesal ketika pasien tidak siap sehingga tindakan tertunda',
                                            'Lelah menghadapi komplain durasi tanpa data antrian yang jelas',
                                        ],
                                        'fears' => [
                                            'Salah estimasi durasi membuat antrian kacau',
                                            'Sistem notifikasi gagal sehingga pasien lupa jadwal',
                                            'Data tindakan tidak tercatat rapi dan mengulang penjelasan setiap kali',
                                        ],
                                        'motivations' => [
                                            'Ingin poli gigi berjalan tepat waktu',
                                            'Ingin pasien paham proses dan persiapan',
                                            'Ingin komunikasi dengan admin berbasis kategori layanan yang sama',
                                        ],
                                    ],
                                ],
                            ],
                            'quote' => 'Kalau pasien cabut gigi itu beda durasinya dengan kontrol. Saya butuh jadwal yang memang ngatur jenis layanannya, bukan cuma “datang jam sekian”.',
                            'narative' => 'drg. Lestari (29) adalah dokter gigi yang menuntut struktur slot tindakan agar poli gigi tidak kacau. Ia mendukung sistem mobile yang membantu klasifikasi layanan, edukasi pra-kunjungan, dan reminder yang menekan pembatalan mendadak.',
                        ],
                        'taxonomy' => [
                            'domain' => ['key' => 'community_clinic', 'label' => 'Klinik Kesehatan Komunitas'],
                            'detail' => 'Dokter gigi yang memerlukan penjadwalan berbasis durasi tindakan dan instruksi pra-kunjungan.',
                        ],
                    ],
                ],
            ],
            [
                'domain' => 'Klinik Kesehatan Komunitas',
                'role' => 'Dokter Tamu Paruh Waktu (Spesialis Penyakit Dalam)',
                'tags' => 'community_clinic, dokter spesialis, part-time, jadwal terbatas, reschedule, no-show, notifikasi perubahan, koordinasi admin',
                'source_type' => 'seeder',
                'rating' => 9,
                'content' => [
                    'json_schema' => [
                        'language' => 'Indonesia',
                        'result' => [
                            'internal_layer' => [
                                'full_name' => 'dr. Hendra Saputra, Sp.PD',
                                'demographics' => [
                                    'age' => 45,
                                    'gender' => 'Laki-laki',
                                    'location' => 'Praktik utama di rumah sakit kota, datang ke klinik komunitas 2x seminggu',
                                    'occupation' => 'Dokter Spesialis Penyakit Dalam (Dokter Tamu)',
                                    'education' => 'Spesialis Penyakit Dalam',
                                    'work_status' => 'Paruh waktu (visiting doctor), jadwal ketat',
                                    'family_environment' => 'Menikah, anak remaja',
                                ],
                                'personality_traits' => [
                                    'Terstruktur dan perfeksionis soal jadwal',
                                    'Suka informasi ringkas sebelum bertemu pasien',
                                    'Cepat mengambil keputusan berbasis data',
                                ],
                                'bio' => 'Dokter spesialis dengan jam praktik terbatas. Sangat membutuhkan kepastian slot, daftar pasien, dan perubahan jadwal yang cepat agar kunjungan tidak berantakan.',
                            ],
                            'external_layer' => [
                                'goals' => [
                                    'Melihat daftar pasien dan ringkasan keluhan sebelum hari praktik',
                                    'Mengurangi no-show pada jadwal yang terbatas',
                                    'Memastikan admin menempatkan pasien sesuai prioritas (kontrol rutin vs kasus butuh evaluasi cepat)',
                                    'Mendapat notifikasi perubahan jadwal dalam bentuk keputusan yang jelas (diterima/ditolak)',
                                ],
                                'pain_points' => [
                                    'Pasien spesialis sering menunggu lama karena jam kedatangan dokter berubah namun tidak tersampaikan',
                                    'Permintaan pindah jadwal datang lewat banyak kanal sehingga sering terlewat',
                                    'Data keluhan pasien terlalu singkat dari chat sehingga sulit mempersiapkan alur konsultasi',
                                    'Slot terbatas terbuang karena no-show tanpa reminder yang kuat',
                                ],
                                'motivation' => 'Ingin klinik komunitas tetap rapi dan profesional meski dokter datang paruh waktu, sehingga pasien percaya dan tidak kecewa.',
                                'personal_story' => 'Sebagai dokter tamu, dr. Hendra sering datang dari rumah sakit setelah rapat mendadak. Jika admin tidak punya mekanisme update otomatis, pasien menganggap dokter “tidak datang”. Ia ingin sistem yang mengumumkan perubahan secara resmi dan mengatur ulang slot tanpa drama.',
                                'tech_interaction' => 'Nyaman dengan aplikasi, tetapi menolak yang bertele-tele. Butuh fitur “approve perubahan jadwal” dan “lihat ringkasan pasien” dalam 1-2 layar.',
                                'collaboration_style' => 'Memberi aturan slot dan kategori pasien. Admin mengeksekusi perubahan, dokter hanya memberi persetujuan untuk kasus tertentu dan memantau daftar.',
                                'scientific_struct' => [
                                    'cognitive_empathy' => [
                                        'mental_model' => 'Capacity Management: kapasitas waktu terbatas harus dialokasikan ke pasien yang tepat.',
                                        'decision_logic' => 'Saya akan pakai sistem jika itu mengurangi kebingungan pasien dan memudahkan koordinasi perubahan jadwal. Kalau masih ada chat manual yang bercabang, itu tetap berisiko.',
                                        'goals' => [
                                            'Pengelolaan slot spesialis yang ketat',
                                            'Notifikasi perubahan jadwal yang resmi',
                                            'Penekanan no-show',
                                        ],
                                    ],
                                    'affective_empathy' => [
                                        'pain_points' => [
                                            'Tidak enak hati saat pasien menunggu karena miskomunikasi jadwal',
                                            'Terganggu ketika perubahan jadwal diurus lewat chat pribadi',
                                            'Frustrasi ketika kasus sederhana memakan slot yang seharusnya untuk pasien prioritas',
                                        ],
                                        'fears' => [
                                            'Reputasi klinik buruk karena update jadwal terlambat',
                                            'Pasien salah paham soal jadwal dan marah di lokasi',
                                            'Informasi pasien tidak cukup sehingga konsultasi berulang-ulang',
                                        ],
                                        'motivations' => [
                                            'Ingin waktu praktiknya berdampak maksimal',
                                            'Ingin pasien merasa dihargai lewat kepastian jadwal',
                                            'Ingin koordinasi yang profesional antara dokter dan admin',
                                        ],
                                    ],
                                ],
                            ],
                            'quote' => 'Saya tidak masalah jadwal berubah, tapi pasien harus tahu secara resmi. Slot saya terbatas—yang terpenting kepastian dan prioritasnya jelas.',
                            'narative' => 'dr. Hendra (45) adalah dokter spesialis tamu dengan jam praktik ketat. Ia membutuhkan sistem yang memberi kepastian slot, reminder kuat, dan notifikasi perubahan jadwal yang tidak bergantung pada chat pribadi.',
                        ],
                        'taxonomy' => [
                            'domain' => ['key' => 'community_clinic', 'label' => 'Klinik Kesehatan Komunitas'],
                            'detail' => 'Dokter spesialis tamu yang butuh kepastian slot dan update jadwal resmi untuk mengurangi no-show dan kebingungan pasien.',
                        ],
                    ],
                ],
            ],
            [
                'domain' => 'Klinik Kesehatan Komunitas',
                'role' => 'Staf Administrasi (Pendaftaran & Konfirmasi Janji)',
                'tags' => 'community_clinic, admin, pendaftaran, konfirmasi, whatsapp, telepon, spreadsheet, pencatatan, reminder, reschedule, human error',
                'source_type' => 'seeder',
                'rating' => 9,
                'content' => [
                    'json_schema' => [
                        'language' => 'Indonesia',
                        'result' => [
                            'internal_layer' => [
                                'full_name' => 'Siti Rahmawati',
                                'demographics' => [
                                    'age' => 26,
                                    'gender' => 'Perempuan',
                                    'location' => 'Sekitar klinik, akses transportasi mudah',
                                    'occupation' => 'Staf Administrasi / Front Desk Klinik',
                                    'education' => 'D3 Administrasi Perkantoran',
                                    'work_status' => 'Full-time, jam sibuk pagi',
                                    'family_environment' => 'Tinggal dengan orang tua',
                                ],
                                'personality_traits' => [
                                    'Ramah, cepat tanggap',
                                    'Teliti saat input data, tapi mudah kewalahan saat multitasking',
                                    'Suka template dan checklist',
                                ],
                                'bio' => 'Staf administrasi yang menjadi “pusat komunikasi” klinik: menerima booking via WhatsApp/telepon, mencatat di buku/spreadsheet, mengingatkan pasien, dan mengatur ulang jadwal.',
                            ],
                            'external_layer' => [
                                'goals' => [
                                    'Punya satu tempat untuk semua booking, konfirmasi, reschedule, dan pembatalan',
                                    'Mengurangi kesalahan input (nama, nomor, jam) saat klinik ramai',
                                    'Mengirim reminder otomatis tanpa perlu chat satu per satu',
                                    'Memberi dokter daftar pasien yang jelas beserta status kehadiran',
                                ],
                                'pain_points' => [
                                    'Chat WhatsApp bertumpuk, panggilan masuk bersamaan, dan pasien datang langsung tanpa janji',
                                    'Pencatatan ganda (buku + spreadsheet) membuat data sering tidak sinkron',
                                    'Pasien sering lupa jadwal karena tidak ada reminder yang konsisten',
                                    'Sulit menjawab pertanyaan “antrian saya nomor berapa” karena data tidak real-time',
                                ],
                                'motivation' => 'Ingin alur kerja admin lebih ringan dan rapi, supaya bisa melayani pasien dengan tenang tanpa takut salah catat.',
                                'personal_story' => 'Siti sering menerima booking dengan format berantakan: ada yang hanya kirim “dok, jam 10 ya” tanpa nama lengkap. Ia harus bolak-balik menanyakan detail, sementara pasien lain menelepon. Saat salah tulis jam, pasien marah di tempat dan menyalahkan admin. Ia ingin sistem yang memaksa format data minimal dan otomatis memberi konfirmasi.',
                                'tech_interaction' => 'Terbiasa memakai WhatsApp Web dan spreadsheet. Bisa belajar aplikasi baru jika langkahnya sederhana dan mempercepat kerja, bukan menambah screen.',
                                'collaboration_style' => 'Butuh role yang jelas: admin pegang jadwal, dokter tinggal lihat dan update status. Butuh notifikasi yang bisa dijadikan “bukti” konfirmasi ke pasien.',
                                'scientific_struct' => [
                                    'cognitive_empathy' => [
                                        'mental_model' => 'Single Source of Truth: satu data jadwal harus jadi patokan semua pihak.',
                                        'decision_logic' => 'Saya akan pakai sistem kalau booking lebih cepat daripada mengetik ulang di spreadsheet dan bisa mengurangi chat bolak-balik. Kalau harus input panjang, saya tetap balik ke WhatsApp.',
                                        'goals' => [
                                            'Otomatisasi booking & reminder',
                                            'Pengurangan human error',
                                            'Visibilitas antrian untuk pasien',
                                        ],
                                    ],
                                    'affective_empathy' => [
                                        'pain_points' => [
                                            'Cemas saat banyak chat masuk dan takut ada yang terlewat',
                                            'Terbebani ketika pasien komplain karena miskomunikasi jadwal',
                                            'Lelah ketika harus mengingatkan pasien satu per satu',
                                        ],
                                        'fears' => [
                                            'Salah input menyebabkan konflik dan menurunkan kepercayaan pasien',
                                            'Sistem baru menambah pekerjaan dibanding cara lama',
                                            'Notifikasi tidak terkirim sehingga pasien merasa tidak dikonfirmasi',
                                        ],
                                        'motivations' => [
                                            'Ingin kerja lebih terstruktur dan tidak panik saat jam ramai',
                                            'Ingin komunikasi dengan pasien terasa profesional',
                                            'Ingin dokter percaya pada data admin',
                                        ],
                                    ],
                                ],
                            ],
                            'quote' => 'Kalau ada satu sistem yang otomatis konfirmasi dan ingetin pasien, saya nggak perlu ngejar chat sampai malam.',
                            'narative' => 'Siti (26) adalah staf front desk yang mengelola booking lewat WhatsApp, telepon, dan catatan manual. Ia membutuhkan sistem mobile yang menyatukan pencatatan, konfirmasi, reminder, dan status antrian agar human error turun dan kerja admin tidak makin kompleks.',
                        ],
                        'taxonomy' => [
                            'domain' => ['key' => 'community_clinic', 'label' => 'Klinik Kesehatan Komunitas'],
                            'detail' => 'Admin pendaftaran yang butuh otomatisasi booking, reminder, dan pengurangan human error tanpa menambah kompleksitas kerja.',
                        ],
                    ],
                ],
            ],
            [
                'domain' => 'Klinik Kesehatan Komunitas',
                'role' => 'Staf Administrasi (Rekam Medis & Data Pasien)',
                'tags' => 'community_clinic, rekam medis, data pasien, privasi, validasi, bpjs, rujukan, dokumen, antrian, integrasi dokter',
                'source_type' => 'seeder',
                'rating' => 9,
                'content' => [
                    'json_schema' => [
                        'language' => 'Indonesia',
                        'result' => [
                            'internal_layer' => [
                                'full_name' => 'Rudi Hartawan',
                                'demographics' => [
                                    'age' => 41,
                                    'gender' => 'Laki-laki',
                                    'location' => 'Sekitar klinik, sering berkoordinasi dengan fasilitas kesehatan lain',
                                    'occupation' => 'Petugas Rekam Medis / Data Pasien',
                                    'education' => 'S1 Kesehatan Masyarakat',
                                    'work_status' => 'Full-time',
                                    'family_environment' => 'Menikah, punya 2 anak',
                                ],
                                'personality_traits' => [
                                    'Teliti, detail-oriented',
                                    'Protektif terhadap privasi pasien',
                                    'Suka proses yang ada jejak audit',
                                ],
                                'bio' => 'Petugas yang memastikan data pasien rapi dan aman: identitas, riwayat kunjungan, berkas, dan kelengkapan data administrasi.',
                            ],
                            'external_layer' => [
                                'goals' => [
                                    'Mengurangi data pasien yang tidak lengkap sejak proses booking',
                                    'Memastikan identitas dan kontak benar agar reminder dan komunikasi tepat',
                                    'Menjaga privasi dan akses data sesuai peran',
                                    'Mempercepat proses registrasi ulang pasien lama saat klinik ramai',
                                ],
                                'pain_points' => [
                                    'Data dari WhatsApp sering tidak standar (nama panggilan, nomor ganti-ganti)',
                                    'Banyak pasien datang tanpa data awal sehingga input dilakukan saat antre panjang',
                                    'Dokumen pendukung (rujukan/hasil lab) sering tertinggal karena tidak ada checklist pra-kunjungan',
                                    'Sulit melacak perubahan jadwal/riwayat komunikasi jika hanya lewat chat pribadi',
                                ],
                                'motivation' => 'Ingin data pasien menjadi rapi sejak awal, sehingga dokter bisa fokus dan pasien tidak menunggu lama untuk urusan administrasi.',
                                'personal_story' => 'Rudi pernah mengalami kasus nomor telepon pasien salah satu digit sehingga reminder terkirim ke orang lain. Sejak itu ia ingin sistem yang memvalidasi format data dan membatasi siapa yang bisa melihat informasi sensitif. Ia juga ingin rekam jejak perubahan jadwal agar ketika ada komplain, klinik punya data yang jelas.',
                                'tech_interaction' => 'Nyaman dengan aplikasi yang punya form terstruktur, validasi otomatis, dan fitur pencarian cepat. Menghindari input manual berulang.',
                                'collaboration_style' => 'Mendorong admin front desk mengumpulkan data minimal yang benar; dokter melihat ringkasan tanpa perlu mengakses detail sensitif kecuali diperlukan.',
                                'scientific_struct' => [
                                    'cognitive_empathy' => [
                                        'mental_model' => 'Data Integrity First: data yang benar di awal mencegah masalah panjang di belakang.',
                                        'decision_logic' => 'Kalau sistem memaksa data minimal yang valid dan punya kontrol akses, itu membantu. Kalau semua orang bisa ubah data tanpa jejak, itu berbahaya.',
                                        'goals' => [
                                            'Validasi data pasien',
                                            'Kontrol akses & jejak perubahan',
                                            'Registrasi lebih cepat',
                                        ],
                                    ],
                                    'affective_empathy' => [
                                        'pain_points' => [
                                            'Tegang saat ada komplain dan sulit membuktikan riwayat perubahan jadwal',
                                            'Kesal ketika data harus dikoreksi berulang karena input asal-asalan',
                                            'Khawatir saat privasi pasien tidak terjaga karena file tersebar',
                                        ],
                                        'fears' => [
                                            'Kebocoran data pasien dari kanal komunikasi informal',
                                            'Reminder salah sasaran karena data kontak tidak valid',
                                            'Dokter menerima data yang tidak konsisten sehingga keputusan klinis terganggu',
                                        ],
                                        'motivations' => [
                                            'Ingin klinik dipercaya karena rapi dan aman',
                                            'Ingin alur registrasi tidak membuat pasien menunggu lama',
                                            'Ingin kesalahan data turun drastis',
                                        ],
                                    ],
                                ],
                            ],
                            'quote' => 'Kalau data pasien rapi dari awal, antrian nggak macet di depan. Yang saya butuh: form yang memaksa data benar dan ada jejak perubahan.',
                            'narative' => 'Rudi (41) adalah petugas rekam medis yang fokus pada integritas dan keamanan data pasien. Ia membutuhkan sistem penjadwalan yang terstruktur, validasi input, dan kontrol akses agar proses registrasi cepat dan privasi terjaga.',
                        ],
                        'taxonomy' => [
                            'domain' => ['key' => 'community_clinic', 'label' => 'Klinik Kesehatan Komunitas'],
                            'detail' => 'Petugas rekam medis yang butuh data pasien terstandar, aman, dan dapat ditelusuri untuk mendukung penjadwalan serta komunikasi.',
                        ],
                    ],
                ],
            ],
            [
                'domain' => 'Klinik Kesehatan Komunitas',
                'role' => 'Koordinator Klinik (Operasional & Penjadwalan)',
                'tags' => 'community_clinic, koordinator, operasional, beban kerja, visibilitas jadwal, kapasitas, no-show rate, perubahan jadwal, kebijakan antrian',
                'source_type' => 'seeder',
                'rating' => 9,
                'content' => [
                    'json_schema' => [
                        'language' => 'Indonesia',
                        'result' => [
                            'internal_layer' => [
                                'full_name' => 'Ratna Kusumawardani',
                                'demographics' => [
                                    'age' => 38,
                                    'gender' => 'Perempuan',
                                    'location' => 'Area klinik komunitas, koordinasi dengan RT/RW untuk promosi layanan',
                                    'occupation' => 'Koordinator Klinik / Manajer Operasional',
                                    'education' => 'S1 Administrasi Kesehatan',
                                    'work_status' => 'Full-time',
                                    'family_environment' => 'Menikah, punya 2 anak sekolah',
                                ],
                                'personality_traits' => [
                                    'Sistematis, suka indikator kinerja',
                                    'Berorientasi pelayanan publik',
                                    'Realistis: menolak perubahan yang menambah beban staf',
                                ],
                                'bio' => 'Koordinator yang memastikan layanan klinik berjalan lancar: alokasi tenaga, aturan antrian, evaluasi no-show, dan memastikan pasien tidak kecewa.',
                            ],
                            'external_layer' => [
                                'goals' => [
                                    'Membuat jadwal dokter dan layanan yang mudah dipahami semua pihak',
                                    'Menekan no-show lewat reminder dan kebijakan reschedule yang jelas',
                                    'Mengurangi waktu tunggu dan komplain pasien dengan transparansi antrian',
                                    'Memastikan sistem baru tidak menambah kompleksitas kerja staf',
                                ],
                                'pain_points' => [
                                    'Sulit memetakan jam puncak dan beban kerja karena data tersebar di catatan dan spreadsheet',
                                    'Keluhan pasien meningkat saat dokter terlambat dan tidak ada update resmi',
                                    'Staf kelelahan karena harus menjawab pertanyaan status antrian berulang',
                                    'Reschedule mendadak membuat jam praktik berantakan dan menimbulkan konflik',
                                ],
                                'motivation' => 'Ingin klinik komunitas terasa profesional, rapi, dan ramah, meski sumber daya terbatas.',
                                'personal_story' => 'Ratna sering menjadi penengah ketika pasien merasa “dijanjiin jam sekian” tapi ternyata masih menunggu lama. Ia ingin kebijakan antrian yang transparan dan indikator sederhana: berapa pasien hari ini, berapa yang no-show, dan slot mana yang sering kosong. Namun ia menolak sistem yang memaksa staf mengisi banyak field baru.',
                                'tech_interaction' => 'Nyaman melihat dashboard ringkas di HP/laptop (jadwal, antrian, no-show). Tidak ikut input detail, tetapi butuh laporan otomatis dari data operasional.',
                                'collaboration_style' => 'Menyusun SOP operasional dan memastikan setiap peran paham tanggung jawab. Lebih suka sistem yang memberi kontrol kebijakan tanpa membuat staf harus “menjadi operator IT”.',
                                'scientific_struct' => [
                                    'cognitive_empathy' => [
                                        'mental_model' => 'Lean Operations: hilangkan langkah yang tidak memberi nilai ke pasien.',
                                        'decision_logic' => 'Saya dukung sistem jika itu mengurangi waktu tunggu dan menurunkan komplain dengan usaha minimal dari staf. Jika butuh input tambahan tanpa manfaat jelas, staf akan menolak.',
                                        'goals' => [
                                            'Transparansi jadwal & antrian',
                                            'Laporan no-show otomatis',
                                            'Beban kerja staf tidak naik',
                                        ],
                                    ],
                                    'affective_empathy' => [
                                        'pain_points' => [
                                            'Terbebani menangani komplain karena miskomunikasi jadwal',
                                            'Khawatir staf burnout karena multitasking terus',
                                            'Frustrasi ketika data operasional tidak bisa dipakai untuk perbaikan',
                                        ],
                                        'fears' => [
                                            'Sistem baru membuat antrian makin lambat karena proses input',
                                            'Pasien kehilangan kepercayaan karena notifikasi tidak konsisten',
                                            'Pengukuran kinerja tidak akurat karena data tidak rapi',
                                        ],
                                        'motivations' => [
                                            'Ingin pengalaman pasien terasa tertib dan manusiawi',
                                            'Ingin staf lebih tenang dan fokus melayani',
                                            'Ingin keputusan operasional berbasis data sederhana',
                                        ],
                                    ],
                                ],
                            ],
                            'quote' => 'Saya setuju digital, tapi jangan sampai staf malah tambah kerja. Sistemnya harus bikin antrian lebih jelas dan komplain turun.',
                            'narative' => 'Ratna (38) adalah koordinator operasional yang fokus pada pengalaman pasien dan kesejahteraan staf. Ia membutuhkan sistem penjadwalan yang memberi transparansi, mengurangi no-show, dan menyediakan laporan otomatis tanpa menambah beban administrasi.',
                        ],
                        'taxonomy' => [
                            'domain' => ['key' => 'community_clinic', 'label' => 'Klinik Kesehatan Komunitas'],
                            'detail' => 'Koordinator operasional yang menilai sistem dari dampaknya terhadap waktu tunggu, no-show, dan beban kerja staf.',
                        ],
                    ],
                ],
            ],
            [
                'domain' => 'Klinik Kesehatan Komunitas',
                'role' => 'Pasien (Ibu Hamil / Ibu Balita)',
                'tags' => 'community_clinic, pasien, ibu hamil, balita, reminder, literasi digital sedang, reschedule, antrian, menunggu lama, whatsapp',
                'source_type' => 'seeder',
                'rating' => 9,
                'content' => [
                    'json_schema' => [
                        'language' => 'Indonesia',
                        'result' => [
                            'internal_layer' => [
                                'full_name' => 'Nurul Aisyah',
                                'demographics' => [
                                    'age' => 27,
                                    'gender' => 'Perempuan',
                                    'location' => 'Kampung dekat klinik, transportasi motor/ojek',
                                    'occupation' => 'Ibu rumah tangga (sesekali jualan online)',
                                    'education' => 'SMA',
                                    'work_status' => 'Tidak tetap',
                                    'family_environment' => 'Menikah, punya 1 anak balita, sedang hamil anak kedua',
                                ],
                                'personality_traits' => [
                                    'Suka kepastian dan jadwal jelas',
                                    'Cemas jika harus menunggu lama dengan anak',
                                    'Mudah mengikuti panduan jika dibuat sederhana',
                                ],
                                'bio' => 'Pasien yang butuh layanan rutin dan kontrol. Mengandalkan WhatsApp untuk komunikasi, ingin sistem yang mudah dan mengurangi waktu menunggu.',
                            ],
                            'external_layer' => [
                                'goals' => [
                                    'Booking kontrol tanpa harus menelepon berkali-kali',
                                    'Mendapat reminder supaya tidak lupa jadwal',
                                    'Bisa reschedule jika anak sakit atau ada urusan mendadak',
                                    'Mengetahui perkiraan waktu tunggu agar bisa mengatur berangkat',
                                ],
                                'pain_points' => [
                                    'Sering bingung apakah booking sudah tercatat atau belum',
                                    'Menunggu lama di klinik sambil mengurus anak kecil',
                                    'Lupa jadwal kontrol karena banyak aktivitas rumah',
                                    'Tak enak membatalkan lewat chat karena takut dianggap tidak sopan',
                                ],
                                'motivation' => 'Ingin proses yang jelas dan tidak bikin sungkan: ada tombol reschedule/batal yang “resmi”.',
                                'personal_story' => 'Nurul pernah datang sesuai janji dari chat WhatsApp, tetapi ternyata admin mencatat jam yang berbeda. Ia akhirnya menunggu lama sambil menenangkan anaknya. Ia ingin sistem yang memberi bukti konfirmasi dan update antrian agar ia bisa datang lebih tepat waktu.',
                                'tech_interaction' => 'Terbiasa WhatsApp dan aplikasi belanja. Butuh tampilan sederhana dengan bahasa sehari-hari dan notifikasi yang jelas.',
                                'collaboration_style' => 'Lebih nyaman jika ada chat template atau tombol pilihan, bukan harus mengetik panjang. Jika ada petunjuk yang jelas, ia patuh.',
                                'scientific_struct' => [
                                    'cognitive_empathy' => [
                                        'mental_model' => 'Certainty Seeking: merasa aman jika ada konfirmasi dan status yang bisa dilihat.',
                                        'decision_logic' => 'Saya akan pakai aplikasi kalau bisa booking cepat dan ada bukti jadwalnya. Kalau ribet dan banyak form, saya balik ke WhatsApp.',
                                        'goals' => [
                                            'Konfirmasi janji temu yang jelas',
                                            'Reminder otomatis',
                                            'Estimasi antrian',
                                        ],
                                    ],
                                    'affective_empathy' => [
                                        'pain_points' => [
                                            'Cemas saat menunggu lama dengan anak kecil',
                                            'Malu jika harus menanyakan ulang status booking',
                                            'Kesal ketika informasi jadwal berubah tapi tidak diberi tahu',
                                        ],
                                        'fears' => [
                                            'Takut salah jadwal dan harus menunggu lebih lama',
                                            'Takut tidak kebagian antrean jika datang terlambat',
                                            'Takut proses booking dianggap “belum masuk”',
                                        ],
                                        'motivations' => [
                                            'Ingin merasa diprioritaskan sebagai ibu hamil',
                                            'Ingin bisa mengatur waktu rumah tangga',
                                            'Ingin pengalaman klinik lebih tenang',
                                        ],
                                    ],
                                ],
                            ],
                            'quote' => 'Saya maunya ada konfirmasi yang jelas. Kalau saya bisa lihat antrian kira-kira jam berapa, saya nggak perlu nunggu lama sambil bawa anak.',
                            'narative' => 'Nurul (27) adalah ibu hamil yang mengandalkan WhatsApp dan butuh kepastian jadwal. Ia membutuhkan booking sederhana, reminder, dan estimasi antrian agar kunjungan klinik tidak menguras energi.',
                        ],
                        'taxonomy' => [
                            'domain' => ['key' => 'community_clinic', 'label' => 'Klinik Kesehatan Komunitas'],
                            'detail' => 'Pasien ibu hamil/balita yang butuh konfirmasi jelas, reminder, reschedule mudah, dan estimasi antrian.',
                        ],
                    ],
                ],
            ],
            [
                'domain' => 'Klinik Kesehatan Komunitas',
                'role' => 'Pasien (Lansia dengan Pendamping)',
                'tags' => 'community_clinic, pasien, lansia, pendamping, literasi digital rendah, aksesibilitas, font besar, telepon, reminder, no-show',
                'source_type' => 'seeder',
                'rating' => 9,
                'content' => [
                    'json_schema' => [
                        'language' => 'Indonesia',
                        'result' => [
                            'internal_layer' => [
                                'full_name' => 'Hadi Sutrisno',
                                'demographics' => [
                                    'age' => 68,
                                    'gender' => 'Laki-laki',
                                    'location' => 'Perumahan lama, akses ke klinik butuh diantar',
                                    'occupation' => 'Pensiunan sopir',
                                    'education' => 'SMP',
                                    'work_status' => 'Pensiun',
                                    'family_environment' => 'Tinggal dengan istri, anak bekerja dan menjadi pendamping saat kontrol',
                                ],
                                'personality_traits' => [
                                    'Sopan, tidak enak merepotkan',
                                    'Khawatir salah pencet di HP',
                                    'Lebih percaya komunikasi langsung/telepon',
                                ],
                                'bio' => 'Pasien lansia dengan kontrol rutin penyakit kronis. Mengandalkan anak sebagai pendamping untuk urusan teknologi dan transportasi.',
                            ],
                            'external_layer' => [
                                'goals' => [
                                    'Tidak lupa jadwal kontrol dan minum obat',
                                    'Bisa booking tanpa harus paham aplikasi yang rumit',
                                    'Mendapat info jelas jam datang agar tidak menunggu terlalu lama',
                                    'Mendapat opsi komunikasi yang ramah lansia (telepon/SMS/WA sederhana)',
                                ],
                                'pain_points' => [
                                    'Sulit membaca tulisan kecil di HP dan mudah salah pencet',
                                    'Sering bingung soal “akun”, “password”, dan verifikasi',
                                    'Anak tidak selalu bisa cepat membalas chat saat bekerja',
                                    'Menunggu lama membuat cepat lelah dan pusing',
                                ],
                                'motivation' => 'Ingin proses yang tidak membuatnya merasa “gaptek”, dan tetap bisa dilayani dengan cara sederhana.',
                                'personal_story' => 'Pak Hadi pernah datang pagi karena takut kehabisan antrean, tetapi ternyata dokter baru datang siang. Ia menunggu berjam-jam dan akhirnya lemas. Ia berharap ada informasi jam datang yang lebih tepat dan reminder yang juga masuk ke HP anaknya sebagai pendamping.',
                                'tech_interaction' => 'Menggunakan HP untuk telepon dan WhatsApp sederhana. Jika ada aplikasi, harus bisa dipakai oleh pendamping sebagai “pengelola jadwal” tanpa membingungkan pasien.',
                                'collaboration_style' => 'Lebih nyaman jika sistem memberi pilihan: pasien pakai tampilan sederhana, pendamping punya akses untuk booking/reschedule dan menerima notifikasi.',
                                'scientific_struct' => [
                                    'cognitive_empathy' => [
                                        'mental_model' => 'Assisted Care: teknologi harus mendukung pendamping, bukan memaksa lansia mengerjakan semuanya.',
                                        'decision_logic' => 'Saya ikut saja kalau anak saya bilang sudah diatur. Yang penting saya tahu jam datangnya dan tidak menunggu lama.',
                                        'goals' => [
                                            'Reminder yang sampai ke pendamping',
                                            'Aksesibilitas tinggi',
                                            'Kepastian jam layanan',
                                        ],
                                    ],
                                    'affective_empathy' => [
                                        'pain_points' => [
                                            'Takut dianggap merepotkan',
                                            'Cemas kalau salah pencet dan data hilang',
                                            'Lelah fisik saat menunggu lama',
                                        ],
                                        'fears' => [
                                            'Takut ketinggalan jadwal karena tidak paham notifikasi',
                                            'Takut ditipu atau data pribadi bocor',
                                            'Takut antre ulang jika salah prosedur booking',
                                        ],
                                        'motivations' => [
                                            'Ingin kontrol rutin berjalan lancar',
                                            'Ingin tetap mandiri semampunya',
                                            'Ingin diperlakukan dengan sabar',
                                        ],
                                    ],
                                ],
                            ],
                            'quote' => 'Saya nggak terlalu paham HP, Nak. Yang penting saya dikasih tahu jam berapa datangnya, biar nggak nunggu lama sampai lemes.',
                            'narative' => 'Pak Hadi (68) adalah pasien lansia dengan literasi digital rendah yang mengandalkan pendamping. Ia membutuhkan reminder yang juga diterima pendamping, tampilan sederhana, dan kepastian jam layanan agar tidak kelelahan menunggu.',
                        ],
                        'taxonomy' => [
                            'domain' => ['key' => 'community_clinic', 'label' => 'Klinik Kesehatan Komunitas'],
                            'detail' => 'Pasien lansia dengan pendamping yang membutuhkan aksesibilitas, reminder multi-channel, dan estimasi waktu tunggu.',
                        ],
                    ],
                ],
            ],
            [
                'domain' => 'Klinik Kesehatan Komunitas',
                'role' => 'Pasien (Pekerja Shift / Waktu Terbatas)',
                'tags' => 'community_clinic, pasien, pekerja shift, waktu terbatas, booking cepat, reschedule, notifikasi, no-show, slot malam',
                'source_type' => 'seeder',
                'rating' => 9,
                'content' => [
                    'json_schema' => [
                        'language' => 'Indonesia',
                        'result' => [
                            'internal_layer' => [
                                'full_name' => 'Andi Nugroho',
                                'demographics' => [
                                    'age' => 31,
                                    'gender' => 'Laki-laki',
                                    'location' => 'Kawasan industri dekat klinik',
                                    'occupation' => 'Pekerja pabrik (shift)',
                                    'education' => 'SMK',
                                    'work_status' => 'Shift bergantian (pagi/malam)',
                                    'family_environment' => 'Menikah, punya 1 anak',
                                ],
                                'personality_traits' => [
                                    'Praktis dan langsung',
                                    'Tidak suka menunggu',
                                    'Butuh kontrol atas jadwal',
                                ],
                                'bio' => 'Pasien dengan waktu terbatas yang sulit menelepon saat jam kerja. Lebih suka self-service booking dan reschedule yang cepat.',
                            ],
                            'external_layer' => [
                                'goals' => [
                                    'Booking tanpa harus telepon di jam kerja',
                                    'Mendapat slot yang cocok dengan jadwal shift',
                                    'Bisa reschedule cepat jika tiba-tiba lembur',
                                    'Mengetahui estimasi antrian agar bisa datang tepat waktu',
                                ],
                                'pain_points' => [
                                    'Tidak bisa angkat telepon saat bekerja; chat sering dibalas lama',
                                    'No-show terjadi karena jadwal berubah mendadak (lembur) tapi reschedule sulit',
                                    'Menunggu lama membuatnya berisiko terlambat masuk kerja',
                                    'Bingung jam layanan yang tersedia jika hanya lewat pesan',
                                ],
                                'motivation' => 'Ingin proses booking yang seperti pesan layanan lain: pilih slot, dapat konfirmasi, dan bisa ubah jadwal tanpa drama.',
                                'personal_story' => 'Andi pernah mencoba booking lewat WhatsApp saat istirahat, tetapi balasan admin baru datang setelah ia kembali bekerja. Ketika ia datang sesuai perkiraan, antrian ternyata masih panjang. Ia ingin aplikasi yang menampilkan slot tersedia real-time dan memberi reminder yang tepat waktu.',
                                'tech_interaction' => 'Terbiasa aplikasi mobile (ojek online, e-wallet). Nyaman dengan alur “pilih-jadwal-konfirmasi” dan notifikasi singkat.',
                                'collaboration_style' => 'Lebih suka interaksi minim: sistem memberi pilihan slot, admin hanya menangani pengecualian. Menghargai notifikasi yang jelas tentang perubahan dan estimasi.',
                                'scientific_struct' => [
                                    'cognitive_empathy' => [
                                        'mental_model' => 'Time Budgeting: semua aktivitas harus pas dengan jendela waktu kerja.',
                                        'decision_logic' => 'Saya akan pakai kalau bisa booking dan ubah jadwal cepat, serta saya tahu kapan harus datang. Kalau tetap harus chat bolak-balik, saya malas.',
                                        'goals' => [
                                            'Self-service booking',
                                            'Reschedule cepat',
                                            'Estimasi waktu tunggu',
                                        ],
                                    ],
                                    'affective_empathy' => [
                                        'pain_points' => [
                                            'Kesal saat waktu istirahat habis untuk urusan booking',
                                            'Cemas jika terlambat kerja karena antrian',
                                            'Frustrasi ketika reschedule dianggap merepotkan admin',
                                        ],
                                        'fears' => [
                                            'Takut denda/teguran kerja karena antre lama',
                                            'Takut slot habis karena konfirmasi lambat',
                                            'Takut dianggap no-show padahal ingin reschedule',
                                        ],
                                        'motivations' => [
                                            'Ingin layanan cepat dan pasti',
                                            'Ingin tetap sehat tanpa mengganggu pekerjaan',
                                            'Ingin fleksibilitas jadwal',
                                        ],
                                    ],
                                ],
                            ],
                            'quote' => 'Saya nggak bisa telepon pas kerja. Kalau bisa pilih jam di aplikasi, dapat konfirmasi, dan tahu antriannya, itu baru enak.',
                            'narative' => 'Andi (31) adalah pekerja shift yang membutuhkan booking dan reschedule cepat karena jadwal kerja sering berubah. Ia membutuhkan self-service slot, konfirmasi instan, dan estimasi antrian agar kunjungan klinik tidak mengganggu pekerjaan.',
                        ],
                        'taxonomy' => [
                            'domain' => ['key' => 'community_clinic', 'label' => 'Klinik Kesehatan Komunitas'],
                            'detail' => 'Pasien pekerja shift yang butuh fleksibilitas jadwal, booking cepat, reschedule mudah, dan informasi antrian.',
                        ],
                    ],
                ],
            ],
        ];

        foreach ($personas as $p) {
            $ragPersona = RagPersona::create($p);

            PersonaPerceptionEvaluation::updateOrCreate(
                [
                    'rag_persona_id' => $ragPersona->id,
                    'evaluation_mode' => 'llm_auto',
                ],
                [
                    'evaluator_id' => null,
                    'task_context' => $ppsService->getDefaultTaskContext(),
                    'evaluation_mode' => 'llm_auto',
                    'evaluator_label' => 'LLM PPS Auditor',
                    'llm_model' => 'seeded',
                    'responses' => $ppsPayload['responses'],
                    'construct_scores' => $ppsPayload['construct_scores'],
                    'overall_score' => $ppsPayload['overall_score'],
                    'notes' => 'Seeded PPS audit (text-only persona).',
                    'raw_result' => [
                        'adaptation_note' => $ppsService->getAdaptationNote(),
                        'has_visual' => false,
                        'repair_attempts' => 0,
                        'passed_threshold' => true,
                        'passing_threshold' => $ppsService->getPassingOverallScore(),
                    ],
                ]
            );
        }
    }

    private function buildHighPpsPayload(PersonaPerceptionScaleService $ppsService): array
    {
        $responses = [];
        $imageDependentItems = $ppsService->getImageDependentItems();

        foreach ($ppsService->getItemKeys() as $itemKey) {
            $responses[$itemKey] = in_array($itemKey, $imageDependentItems, true) ? null : 6;
        }

        foreach ([
            'credibility_1',
            'credibility_2',
            'credibility_4',
            'consistency_1',
            'consistency_3',
            'consistency_4',
            'completeness_1',
            'completeness_2',
            'completeness_3',
            'completeness_4',
            'clarity_1',
            'clarity_2',
            'clarity_3',
            'clarity_4',
            'empathy_1',
            'empathy_3',
            'wtu_1',
            'wtu_3',
            'wtu_4',
        ] as $itemKey) {
            if (array_key_exists($itemKey, $responses) && $responses[$itemKey] !== null) {
                $responses[$itemKey] = 7;
            }
        }

        $scores = $ppsService->scoreResponses($responses);

        return [
            'responses' => $responses,
            'construct_scores' => $scores['construct_scores'],
            'overall_score' => $scores['overall_score'] ?? 6.2,
        ];
    }
}
