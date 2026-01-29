-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 29, 2026 at 06:12 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_skripsi`
--

-- --------------------------------------------------------

--
-- Table structure for table `antipola`
--

CREATE TABLE `antipola` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `bad_example` text COLLATE utf8mb4_unicode_ci,
  `good_example` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `antipola`
--

INSERT INTO `antipola` (`id`, `code`, `category`, `description`, `bad_example`, `good_example`, `created_at`, `updated_at`) VALUES
(1, 'QF1', 'Question Formulation', 'Suatu pertanyaan dikategorikan ambigu apabila tidak menyebutkan subjek, objek, atau ruang lingkup secara eksplisit sehingga memungkinkan lebih dari satu interpretasi makna yang masuk akal.', 'Bagaimana menurut Anda sistemnya, oke atau tidak?', 'Apa tantangan utama Anda saat menggunakan sistem akademik online?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(2, 'QF2', 'Question Formulation', 'Suatu pertanyaan dikategorikan samar apabila menggunakan istilah umum, abstrak, atau tidak terdefinisi dengan jelas sehingga responden tidak memahami secara spesifik informasi apa yang diminta.', 'Apakah API endpoint JSON untuk query nilai mahasiswa sudah menggunakan pagination?', 'Bagaimana pengalaman Anda saat mengakses data nilai di portal akademik?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(3, 'QF3', 'Question Formulation', 'Suatu pertanyaan dikategorikan sebagai leading question apabila mengarahkan responden pada jawaban tertentu melalui asumsi, sugesti, atau framing nilai tertentu di dalam pertanyaan.', 'Apa pendapat Anda tentang tren AI generatif di tahun 2025?', 'Apakah Anda pernah kesulitan login ke portal akademik?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(4, 'QF4', 'Question Formulation', 'Suatu pertanyaan dikategorikan ganda apabila mengandung lebih dari satu tujuan, topik, atau isu yang seharusnya ditanyakan secara terpisah sehingga responden tidak dapat menjawab secara independen.', 'Apakah sistem mudah digunakan dan tampilannya menarik?', 'Apakah sistem mudah digunakan?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(5, 'QF5', 'Question Formulation', 'Suatu pertanyaan dikategorikan terlalu panjang apabila memuat banyak klausa atau informasi tambahan yang tidak esensial sehingga mengurangi fokus dan keterpahaman pertanyaan utama.', 'Bisakah Anda jelaskan dari mulai membuka portal, login, mencari menu, memilih mata kuliah, mengunduh jadwal, dan seberapa sering gagal?', 'Bagaimana cara Anda biasanya mencari jadwal kuliah di sistem?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(6, 'QF6', 'Question Formulation', 'Suatu pertanyaan dikategorikan majemuk apabila menggabungkan beberapa kondisi atau konteks berbeda dalam satu kalimat sehingga membebani pemahaman responden.', 'Menurut Anda sistem ini sudah sangat cepat, bukan?', 'Bagaimana pendapat Anda tentang kecepatan sistem saat digunakan?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(7, 'QF7', 'Question Formulation', 'Suatu pertanyaan dikategorikan hipotetis apabila mengharuskan responden membayangkan kondisi yang belum atau tidak pernah dialami sehingga jawaban tidak merepresentasikan kebutuhan nyata.', 'Fitur registrasi sebaiknya pakai QR code kan?', 'Apa kendala yang Anda alami saat menggunakan fitur registrasi?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(8, 'QF8', 'Question Formulation', 'Suatu kalimat dikategorikan bukan pertanyaan apabila tidak berbentuk interogatif atau tidak secara eksplisit meminta informasi dari responden.', 'Bagaimana pendapat Anda tentang sistem ini?', 'Apakah Anda kesulitan mencari menu pembayaran UKT di sistem?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(9, 'QO1', 'Question Omission', 'Tidak melibatkan pengguna akhir atau stakeholder penting.', 'Hanya mewawancarai staf IT tanpa berbicara pada mahasiswa.', 'Sebagai mahasiswa, fitur apa yang paling sering Anda gunakan di portal?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(10, 'QO2', 'Question Omission', 'Tidak menanyakan kebutuhan inti, hanya hal permukaan.', 'Hanya bertanya tentang warna tampilan dan tema.', 'Apa tujuan utama Anda saat mengakses portal akademik?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(11, 'QO3', 'Question Omission', 'Tidak melakukan probing atau tindak lanjut setelah jawaban penting.', '“Login sering gagal ya?” lalu pindah topik tanpa menggali.', 'Anda menyebutkan login sering gagal. Bisa ceritakan kapan terakhir kali terjadi dan apa yang muncul di layar?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(12, 'QO4', 'Question Omission', 'Tidak menanyakan proses atau sistem yang sudah ada sebelumnya.', 'Langsung bertanya tentang sistem baru tanpa membahas cara lama.', 'Sebelum sistem ini ada, bagaimana Anda biasanya mengurus KRS dan administrasi akademik?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(13, 'QO5', 'Question Omission', 'Tidak menanyakan prioritas kebutuhan.', 'Mencatat banyak kebutuhan tanpa tahu mana yang paling penting.', 'Dari semua kebutuhan yang Anda sebutkan, mana yang paling mendesak dan mengapa?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(14, 'OQ1', 'Order of Questions', 'Urutan pertanyaan tidak terstruktur, melompat-lompat antar topik.', 'Bertanya login → lalu keamanan → lalu jadwal kuliah tanpa pola.', 'Mulai dari pengalaman umum, lalu masalah login, kemudian fitur spesifik seperti KRS atau pembayaran.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(15, 'OQ2', 'Order of Questions', 'Tidak ada pembukaan wawancara.', 'Langsung bertanya detail teknis tanpa pengantar.', 'Terima kasih sudah meluangkan waktu. Saya ingin memahami pengalaman Anda menggunakan sistem akademik kampus ini.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(16, 'OQ3', 'Order of Questions', 'Tidak ada transisi antar topik.', '“Login Anda bermasalah? Ngomong-ngomong, warna tombolnya suka tidak?”', 'Kita sudah membahas pengalaman login, sekarang saya ingin bertanya tentang proses KRS di sistem ini.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(17, 'OQ4', 'Order of Questions', 'Tidak ada ringkasan dan penutup wawancara.', '“Oke selesai ya.” tanpa merangkum poin penting.', 'Jadi, kendala utama Anda adalah login dan pencarian jadwal. Terima kasih banyak atas masukannya, ini sangat membantu.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(18, 'CS1', 'Communication Skills', 'Menggunakan bahasa yang membingungkan atau terlalu abstrak.', 'Menurut Anda, sejauh mana sistem ini memenuhi ekspektasi usability?', 'Bagian mana dari sistem ini yang paling membingungkan saat Anda gunakan?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(19, 'CS2', 'Communication Skills', 'Mengulang pertanyaan yang sama berkali-kali tanpa tujuan.', '“Login sering gagal ya? Sering error ya? Tidak bisa masuk ya?”', 'Login Anda sering gagal, bisa ceritakan satu contoh kejadian yang paling mengganggu?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(20, 'CS3', 'Communication Skills', 'Menggunakan jargon teknis tanpa penjelasan.', 'Apakah cron job di server sering timeout saat sinkronisasi data?', 'Apakah Anda pernah mengalami data tidak tersimpan atau hilang setelah menekan simpan?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(21, 'CS4', 'Communication Skills', 'Nada pertanyaan seperti menginterogasi atau menyalahkan.', 'Kenapa Anda tidak bisa menggunakan sistem dengan benar?', 'Apakah ada bagian dari sistem yang sulit Anda pahami saat pertama kali menggunakannya?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(22, 'CS5', 'Communication Skills', 'Tidak mendengarkan jawaban dan langsung ganti topik.', 'Responden menyebutkan masalah login, pewawancara langsung tanya tentang warna tampilan.', 'Tadi Anda menyebutkan masalah login. Bisa dijelaskan lebih rinci situasinya?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(23, 'AB1', 'Analyst Behaviour', 'Pewawancara tampak tidak siap dan tidak punya tujuan jelas.', '“Saya kurang tahu mau tanya apa, cerita saja deh.”', 'Hari ini saya ingin fokus pada pengalaman Anda mengisi KRS di sistem ini.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(24, 'AB2', 'Analyst Behaviour', 'Pewawancara terlalu percaya diri dan mengklaim sudah tahu masalahnya.', 'Saya sudah tahu masalah Anda pasti di internet yang lambat.', 'Menurut Anda, apa masalah utama yang paling menghambat saat menggunakan sistem ini?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(25, 'AB3', 'Analyst Behaviour', 'Pewawancara tergesa-gesa dan sering memotong jawaban.', '“Iya-iya saya paham, sekarang lanjut ke fitur lain ya.”', 'Silakan lanjutkan, saya ingin benar-benar memahami pengalaman Anda tadi.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(26, 'AB4', 'Analyst Behaviour', 'Perilaku tidak profesional (tidak fokus, bercanda berlebihan).', 'Bercanda tentang keluhan user atau memainkan HP saat wawancara.', 'Menjaga sikap profesional, fokus mendengarkan, dan mencatat poin penting.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(27, 'CI1', 'Customer Interaction', 'Tidak membangun rapport atau rasa nyaman di awal.', 'Langsung bertanya masalah tanpa menyapa.', 'Terima kasih sudah bersedia meluangkan waktu. Saya ingin mendengar pengalaman Anda menggunakan sistem ini.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(28, 'CI2', 'Customer Interaction', 'Sering memotong pembicaraan stakeholder.', 'Memotong kalimat sebelum responden selesai berbicara.', 'Membiarkan responden menyelesaikan jawabannya sebelum menanyakan hal berikutnya.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(29, 'CI3', 'Customer Interaction', 'Memaksakan ide atau preferensi pewawancara.', 'Fitur ini kan jelas bermanfaat, Anda pasti setuju, kan?', 'Bagaimana pendapat Anda jika fitur ini ditambahkan ke sistem?', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(30, 'CI4', 'Customer Interaction', 'Tidak menyesuaikan bahasa dengan tingkat pemahaman stakeholder.', 'Menggunakan istilah teknis rumit kepada pengguna awam.', 'Menggunakan istilah yang sederhana dan menjelaskan konsep teknis dengan contoh yang dekat dengan keseharian stakeholder.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(31, 'TP1', 'Teamwork & Planning', 'Kurang koordinasi dalam tim pewawancara.', 'Beberapa pewawancara bertanya bersamaan tanpa pembagian peran.', 'Sebelum wawancara, tim membagi peran: siapa yang bertanya, siapa yang mencatat, siapa yang mengamati.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(32, 'TP2', 'Teamwork & Planning', 'Pertanyaan tumpang tindih antar anggota tim.', 'Pewawancara A dan B sama-sama menanyakan login dengan cara yang mirip.', 'Pewawancara A fokus pada proses bisnis, pewawancara B fokus pada kebutuhan informasi dan laporan.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(33, 'TP3', 'Teamwork & Planning', 'Manajemen waktu wawancara buruk.', 'Wawancara melewati waktu jauh lebih lama tanpa pemberitahuan.', 'Di awal menjelaskan durasi wawancara dan berusaha menjaga pertanyaan sesuai batas waktu.', '2026-01-17 21:12:33', '2026-01-17 21:12:33'),
(34, 'TP4', 'Teamwork & Planning', 'Tidak memanfaatkan panduan atau catatan yang sudah disusun.', 'Mengabaikan daftar pertanyaan dan bertanya secara acak.', 'Menggunakan panduan wawancara dan menyesuaikan dengan jawaban stakeholder tanpa meninggalkan tujuan utama.', '2026-01-17 21:12:33', '2026-01-17 21:12:33');

-- --------------------------------------------------------

--
-- Table structure for table `falsevalid`
--

CREATE TABLE `falsevalid` (
  `id` bigint UNSIGNED NOT NULL,
  `message_id` bigint UNSIGNED DEFAULT NULL,
  `original_question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `violations` json NOT NULL,
  `repair_question` text COLLATE utf8mb4_unicode_ci,
  `repair_passed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `interview_sessions`
--

CREATE TABLE `interview_sessions` (
  `id` bigint UNSIGNED NOT NULL,
  `stakeholder_id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `status` enum('ongoing','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ongoing',
  `aoc_step` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `aoc_completed` tinyint(1) NOT NULL DEFAULT '0',
  `goal_results` json DEFAULT NULL,
  `awaiting_confirmation` tinyint(1) NOT NULL DEFAULT '0',
  `started_at` timestamp NULL DEFAULT NULL,
  `ended_at` timestamp NULL DEFAULT NULL,
  `summary_generated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interview_sessions`
--

INSERT INTO `interview_sessions` (`id`, `stakeholder_id`, `project_id`, `status`, `aoc_step`, `aoc_completed`, `goal_results`, `awaiting_confirmation`, `started_at`, `ended_at`, `summary_generated_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'ongoing', 0, 0, NULL, 0, '2026-01-28 13:18:03', NULL, NULL, '2026-01-28 13:18:03', '2026-01-28 13:18:03'),
(2, 3, 1, 'ongoing', 0, 0, NULL, 0, '2026-01-28 14:37:22', NULL, NULL, '2026-01-28 14:37:22', '2026-01-28 14:37:22'),
(3, 4, 1, 'ongoing', 0, 0, NULL, 0, '2026-01-28 14:49:54', NULL, NULL, '2026-01-28 14:49:54', '2026-01-28 14:49:54'),
(6, 7, 1, 'ongoing', 3, 1, '[{\"point\": \"Mengetahui data pemanfaatan perpustakaan desa\", \"reason\": \"Stakeholder menjelaskan data yang saat ini dilaporkan (jumlah koleksi buku, jumlah kunjungan, dan kegiatan literasi) dan data ideal yang diinginkan (data kunjungan, data peminjaman buku, data koleksi perpustakaan, data kegiatan literasi, dan data operasional dasar).\", \"status\": \"tercapai\"}, {\"point\": \"Mengidentifikasi kebutuhan laporan literasi\", \"reason\": \"Stakeholder menjelaskan kebutuhan akan laporan yang terstandarisasi, lengkap, dan tepat waktu, serta kesulitan yang dihadapi dalam mengumpulkan dan mengolah data laporan yang bervariasi.\", \"status\": \"tercapai\"}, {\"point\": \"Menentukan indikator minat baca\", \"reason\": \"Stakeholder menyebutkan data kunjungan, data peminjaman buku, dan data kegiatan literasi sebagai indikator minat baca masyarakat.\", \"status\": \"tercapai\"}, {\"point\": \"Menilai kesiapan integrasi data\", \"reason\": \"Belum ada pertanyaan atau diskusi mengenai kesiapan integrasi data. Percakapan masih berpotensi berlanjut.\", \"status\": \"belum\"}]', 0, '2026-01-28 15:49:00', NULL, NULL, '2026-01-28 15:49:00', '2026-01-28 16:17:44');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint UNSIGNED NOT NULL,
  `session_id` bigint UNSIGNED NOT NULL,
  `sender_id` bigint UNSIGNED DEFAULT NULL,
  `sender` enum('agent','stakeholder') COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_question` tinyint(1) NOT NULL DEFAULT '0',
  `validated` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `session_id`, `sender_id`, `sender`, `content`, `is_question`, `validated`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'agent', 'Selamat Malam Bapak Slamet Riyadi! Sebagai pengelola Perpustakaan Desa Sukamaju, bisakah Bapak ceritakan bagaimana alur proses peminjaman dan pengembalian buku yang berjalan saat ini di perpustakaan?', 1, 0, '2026-01-28 13:18:06', '2026-01-28 13:18:06'),
(2, 2, NULL, 'agent', 'Selamat Malam Ibu Rina Putri! Sebagai siswa di SMA Negeri 1 Sukamaju, bisakah Ibu ceritakan bagaimana biasanya Ibu mencari buku atau referensi untuk tugas sekolah di perpustakaan saat ini?', 1, 0, '2026-01-28 14:37:24', '2026-01-28 14:37:24'),
(3, 3, NULL, 'agent', 'Selamat Malam Bapak Budi Santoso! Sebagai perwakilan dari masyarakat Desa Sukamaju, bisakah Bapak ceritakan bagaimana minat baca buku di kalangan orang dewasa di desa kita saat ini?', 1, 0, '2026-01-28 14:49:56', '2026-01-28 14:49:56'),
(6, 6, NULL, 'agent', 'Selamat Malam Ibu Dwi Lestari! Sebagai perwakilan dari Dinas Pendidikan Kabupaten, bisakah Ibu ceritakan bagaimana Dinas Pendidikan memantau dan mengevaluasi pemanfaatan perpustakaan desa yang ada di wilayah Kabupaten saat ini?', 1, 0, '2026-01-28 15:49:02', '2026-01-28 15:49:02'),
(7, 6, NULL, 'stakeholder', 'Selamat malam. Baik, saya jelaskan berdasarkan peran saya di Dinas Pendidikan Kabupaten.\n\nSaat ini, pemantauan dan evaluasi pemanfaatan perpustakaan desa masih dilakukan secara tidak langsung dan periodik. Umumnya, kami mengandalkan laporan dari pengelola perpustakaan desa, yang dikumpulkan dalam periode tertentu, misalnya per semester atau per tahun. Laporan tersebut biasanya berisi data jumlah koleksi buku, jumlah kunjungan, dan kegiatan literasi yang pernah dilakukan.\n\nNamun, format dan kedalaman laporan dari masing-masing perpustakaan desa belum seragam. Ada yang cukup rinci, tetapi ada juga yang sangat sederhana. Akibatnya, kami harus melakukan penyesuaian dan klarifikasi sebelum data tersebut bisa digunakan untuk evaluasi. Selain itu, karena laporan tidak dikirim secara real time, evaluasi yang kami lakukan sering kali bersifat retrospektif, bukan pemantauan kondisi terkini.\n\nDalam praktiknya, evaluasi lebih banyak digunakan untuk pelaporan program dan perencanaan kebijakan, seperti pengadaan buku atau kegiatan literasi, bukan untuk pemantauan harian. Dari sudut pandang kami, proses ini masih memiliki keterbatasan, terutama dalam melihat tingkat pemanfaatan perpustakaan desa secara berkelanjutan dan berbasis data yang akurat.', 0, 0, '2026-01-28 15:52:10', '2026-01-28 15:52:10'),
(8, 6, NULL, 'stakeholder', 'Selamat malam. Baik, saya jelaskan berdasarkan peran saya di Dinas Pendidikan Kabupaten.\n\nSaat ini, pemantauan dan evaluasi pemanfaatan perpustakaan desa masih dilakukan secara tidak langsung dan periodik. Umumnya, kami mengandalkan laporan dari pengelola perpustakaan desa, yang dikumpulkan dalam periode tertentu, misalnya per semester atau per tahun. Laporan tersebut biasanya berisi data jumlah koleksi buku, jumlah kunjungan, dan kegiatan literasi yang pernah dilakukan.\n\nNamun, format dan kedalaman laporan dari masing-masing perpustakaan desa belum seragam. Ada yang cukup rinci, tetapi ada juga yang sangat sederhana. Akibatnya, kami harus melakukan penyesuaian dan klarifikasi sebelum data tersebut bisa digunakan untuk evaluasi. Selain itu, karena laporan tidak dikirim secara real time, evaluasi yang kami lakukan sering kali bersifat retrospektif, bukan pemantauan kondisi terkini.\n\nDalam praktiknya, evaluasi lebih banyak digunakan untuk pelaporan program dan perencanaan kebijakan, seperti pengadaan buku atau kegiatan literasi, bukan untuk pemantauan harian. Dari sudut pandang kami, proses ini masih memiliki keterbatasan, terutama dalam melihat tingkat pemanfaatan perpustakaan desa secara berkelanjutan dan berbasis data yang akurat.', 0, 0, '2026-01-28 15:52:52', '2026-01-28 15:52:52'),
(9, 6, NULL, 'stakeholder', 'Selamat malam. Baik, saya jelaskan berdasarkan peran saya di Dinas Pendidikan Kabupaten.\n\nSaat ini, pemantauan dan evaluasi pemanfaatan perpustakaan desa masih dilakukan secara tidak langsung dan periodik. Umumnya, kami mengandalkan laporan dari pengelola perpustakaan desa, yang dikumpulkan dalam periode tertentu, misalnya per semester atau per tahun. Laporan tersebut biasanya berisi data jumlah koleksi buku, jumlah kunjungan, dan kegiatan literasi yang pernah dilakukan.\n\nNamun, format dan kedalaman laporan dari masing-masing perpustakaan desa belum seragam. Ada yang cukup rinci, tetapi ada juga yang sangat sederhana. Akibatnya, kami harus melakukan penyesuaian dan klarifikasi sebelum data tersebut bisa digunakan untuk evaluasi. Selain itu, karena laporan tidak dikirim secara real time, evaluasi yang kami lakukan sering kali bersifat retrospektif, bukan pemantauan kondisi terkini.\n\nDalam praktiknya, evaluasi lebih banyak digunakan untuk pelaporan program dan perencanaan kebijakan, seperti pengadaan buku atau kegiatan literasi, bukan untuk pemantauan harian. Dari sudut pandang kami, proses ini masih memiliki keterbatasan, terutama dalam melihat tingkat pemanfaatan perpustakaan desa secara berkelanjutan dan berbasis data yang akurat.', 0, 0, '2026-01-28 15:53:19', '2026-01-28 15:53:19'),
(10, 6, NULL, 'stakeholder', 'Selamat malam. Baik, saya jelaskan berdasarkan peran saya di Dinas Pendidikan Kabupaten.\n\nSaat ini, pemantauan dan evaluasi pemanfaatan perpustakaan desa masih dilakukan secara tidak langsung dan periodik. Umumnya, kami mengandalkan laporan dari pengelola perpustakaan desa, yang dikumpulkan dalam periode tertentu, misalnya per semester atau per tahun. Laporan tersebut biasanya berisi data jumlah koleksi buku, jumlah kunjungan, dan kegiatan literasi yang pernah dilakukan.\n\nNamun, format dan kedalaman laporan dari masing-masing perpustakaan desa belum seragam. Ada yang cukup rinci, tetapi ada juga yang sangat sederhana. Akibatnya, kami harus melakukan penyesuaian dan klarifikasi sebelum data tersebut bisa digunakan untuk evaluasi. Selain itu, karena laporan tidak dikirim secara real time, evaluasi yang kami lakukan sering kali bersifat retrospektif, bukan pemantauan kondisi terkini.\n\nDalam praktiknya, evaluasi lebih banyak digunakan untuk pelaporan program dan perencanaan kebijakan, seperti pengadaan buku atau kegiatan literasi, bukan untuk pemantauan harian. Dari sudut pandang kami, proses ini masih memiliki keterbatasan, terutama dalam melihat tingkat pemanfaatan perpustakaan desa secara berkelanjutan dan berbasis data yang akurat.', 0, 0, '2026-01-28 15:55:42', '2026-01-28 15:55:42'),
(11, 6, NULL, 'agent', 'Mengingat format laporan yang bervariasi antar perpustakaan desa, apakah ada kesulitan khusus yang Ibu alami saat mengumpulkan dan mengolah data tersebut menjadi informasi yang berguna untuk Dinas Pendidikan?', 1, 1, '2026-01-28 15:55:58', '2026-01-28 15:56:00'),
(12, 6, NULL, 'stakeholder', 'Ya, ada beberapa kesulitan khusus yang cukup sering saya alami akibat bervariasinya format laporan antar perpustakaan desa.\n\nKesulitan utama adalah proses standarisasi data. Setiap perpustakaan desa biasanya memiliki cara sendiri dalam mencatat dan melaporkan data, baik dari segi format, istilah, maupun tingkat detail. Sebelum data tersebut bisa digunakan, saya harus menyesuaikannya terlebih dahulu agar bisa dibandingkan dan digabungkan dengan data dari desa lain. Proses ini memakan waktu dan cukup menguras tenaga.\n\nSelain itu, ketidaklengkapan dan inkonsistensi data juga menjadi kendala. Ada laporan yang mencantumkan jumlah pengunjung tanpa membedakan usia atau kategori, sementara laporan lain memisahkannya secara rinci. Hal ini membuat analisis menjadi kurang optimal karena tidak semua data bisa digunakan secara seragam.\n\nKesulitan lainnya adalah keterlambatan pengiriman laporan. Karena laporan dibuat manual dan tidak terintegrasi, sering kali data baru diterima ketika periode evaluasi hampir selesai. Akibatnya, informasi yang kami gunakan untuk pengambilan keputusan sudah tidak sepenuhnya mencerminkan kondisi terkini.\n\nSecara keseluruhan, variasi format laporan membuat proses pengumpulan dan pengolahan data menjadi lambat, rawan kesalahan, dan kurang efektif. Jika ada sistem digital yang terstandar dan terintegrasi, data pemanfaatan perpustakaan desa akan jauh lebih mudah diolah menjadi informasi yang benar-benar berguna bagi Dinas Pendidikan.', 0, 0, '2026-01-28 15:57:00', '2026-01-28 15:57:00'),
(13, 6, NULL, 'agent', 'Jadi, standarisasi format laporan, kelengkapan data, dan ketepatan waktu pengiriman menjadi perhatian utama Ibu. Dari ketiga hal tersebut, manakah yang menurut Ibu paling krusial untuk segera diatasi jika kita berbicara tentang peningkatan kualitas data pemanfaatan perpustakaan desa? Mengapa?', 1, 1, '2026-01-28 15:57:55', '2026-01-28 15:58:01'),
(14, 6, NULL, 'stakeholder', 'Menurut saya, dari ketiga hal tersebut, standarisasi format laporan adalah yang paling krusial untuk segera diatasi, karena menjadi fondasi bagi dua hal lainnya.\n\nTanpa format laporan yang standar, data yang dikirim dari perpustakaan desa—meskipun lengkap dan tepat waktu—tetap sulit digabungkan dan dibandingkan. Kami harus menyesuaikan ulang istilah, struktur, dan kategori data sebelum bisa dianalisis. Proses ini tidak hanya memakan waktu, tetapi juga berisiko menimbulkan kesalahan interpretasi.\n\nJika format sudah distandarkan, maka kelengkapan data akan lebih mudah dikontrol, karena setiap perpustakaan desa tahu dengan jelas data apa saja yang wajib diisi. Selain itu, standarisasi juga mendorong ketepatan waktu, karena proses pelaporan menjadi lebih sederhana dan tidak membingungkan bagi pengelola perpustakaan.\n\nJadi, menurut saya, standarisasi format laporan adalah langkah awal yang paling strategis. Setelah fondasi ini kuat, barulah upaya peningkatan kelengkapan data dan ketepatan waktu pengiriman bisa berjalan lebih efektif dan berkelanjutan, sehingga kualitas data pemanfaatan perpustakaan desa benar-benar meningkat dan bisa digunakan secara optimal oleh Dinas Pendidikan.', 0, 0, '2026-01-28 15:59:27', '2026-01-28 15:59:27'),
(15, 6, NULL, 'stakeholder', 'Menurut saya, dari ketiga hal tersebut, standarisasi format laporan adalah yang paling krusial untuk segera diatasi, karena menjadi fondasi bagi dua hal lainnya.\n\nTanpa format laporan yang standar, data yang dikirim dari perpustakaan desa—meskipun lengkap dan tepat waktu—tetap sulit digabungkan dan dibandingkan. Kami harus menyesuaikan ulang istilah, struktur, dan kategori data sebelum bisa dianalisis. Proses ini tidak hanya memakan waktu, tetapi juga berisiko menimbulkan kesalahan interpretasi.\n\nJika format sudah distandarkan, maka kelengkapan data akan lebih mudah dikontrol, karena setiap perpustakaan desa tahu dengan jelas data apa saja yang wajib diisi. Selain itu, standarisasi juga mendorong ketepatan waktu, karena proses pelaporan menjadi lebih sederhana dan tidak membingungkan bagi pengelola perpustakaan.\n\nJadi, menurut saya, standarisasi format laporan adalah langkah awal yang paling strategis. Setelah fondasi ini kuat, barulah upaya peningkatan kelengkapan data dan ketepatan waktu pengiriman bisa berjalan lebih efektif dan berkelanjutan, sehingga kualitas data pemanfaatan perpustakaan desa benar-benar meningkat dan bisa digunakan secara optimal oleh Dinas Pendidikan.', 0, 0, '2026-01-28 16:04:06', '2026-01-28 16:04:06'),
(16, 6, NULL, 'agent', 'Idealnya, data apa saja yang ingin Ibu lihat secara terstandar dalam laporan pemanfaatan perpustakaan desa?', 1, 1, '2026-01-28 16:05:54', '2026-01-28 16:05:59'),
(17, 6, NULL, 'stakeholder', 'Idealnya, ada beberapa kelompok data utama yang ingin saya lihat secara terstandar dalam laporan pemanfaatan perpustakaan desa, agar datanya benar-benar berguna untuk evaluasi dan pengambilan kebijakan.\n\nPertama, data kunjungan. Ini mencakup jumlah pengunjung per periode (harian/bulanan), serta pengelompokan sederhana seperti anak-anak, remaja, dan dewasa. Data ini penting untuk melihat tingkat pemanfaatan perpustakaan dan segmen masyarakat yang paling aktif.\n\nKedua, data peminjaman buku. Idealnya mencakup jumlah peminjaman, jenis atau kategori buku yang dipinjam, serta buku yang paling sering dipinjam. Informasi ini membantu kami menilai relevansi koleksi dengan kebutuhan masyarakat dan menjadi dasar pengadaan buku ke depan.\n\nKetiga, data koleksi perpustakaan. Ini meliputi jumlah total buku, penambahan koleksi baru, dan kondisi koleksi (misalnya layak pakai atau rusak). Data ini penting untuk melihat kapasitas dan keberlanjutan layanan perpustakaan desa.\n\nKeempat, data kegiatan literasi. Misalnya jumlah dan jenis kegiatan yang dilakukan, seperti pojok baca, kegiatan membaca bersama, atau pelatihan literasi. Data ini membantu kami menilai sejauh mana perpustakaan berperan aktif dalam meningkatkan minat baca masyarakat.\n\nTerakhir, data operasional dasar, seperti jam buka perpustakaan dan ketersediaan pengelola. Data ini memberi konteks terhadap angka kunjungan dan peminjaman, sehingga evaluasi yang dilakukan menjadi lebih adil dan akurat.\n\nDengan data-data tersebut tersaji dalam format yang terstandar, kami bisa melakukan perbandingan antar desa, melihat tren dari waktu ke waktu, dan menyusun kebijakan pengembangan literasi yang benar-benar berbasis data.', 0, 0, '2026-01-28 16:07:24', '2026-01-28 16:07:24'),
(18, 6, NULL, 'stakeholder', 'Idealnya, ada beberapa kelompok data utama yang ingin saya lihat secara terstandar dalam laporan pemanfaatan perpustakaan desa, agar datanya benar-benar berguna untuk evaluasi dan pengambilan kebijakan.\n\nPertama, data kunjungan. Ini mencakup jumlah pengunjung per periode (harian/bulanan), serta pengelompokan sederhana seperti anak-anak, remaja, dan dewasa. Data ini penting untuk melihat tingkat pemanfaatan perpustakaan dan segmen masyarakat yang paling aktif.\n\nKedua, data peminjaman buku. Idealnya mencakup jumlah peminjaman, jenis atau kategori buku yang dipinjam, serta buku yang paling sering dipinjam. Informasi ini membantu kami menilai relevansi koleksi dengan kebutuhan masyarakat dan menjadi dasar pengadaan buku ke depan.\n\nKetiga, data koleksi perpustakaan. Ini meliputi jumlah total buku, penambahan koleksi baru, dan kondisi koleksi (misalnya layak pakai atau rusak). Data ini penting untuk melihat kapasitas dan keberlanjutan layanan perpustakaan desa.\n\nKeempat, data kegiatan literasi. Misalnya jumlah dan jenis kegiatan yang dilakukan, seperti pojok baca, kegiatan membaca bersama, atau pelatihan literasi. Data ini membantu kami menilai sejauh mana perpustakaan berperan aktif dalam meningkatkan minat baca masyarakat.\n\nTerakhir, data operasional dasar, seperti jam buka perpustakaan dan ketersediaan pengelola. Data ini memberi konteks terhadap angka kunjungan dan peminjaman, sehingga evaluasi yang dilakukan menjadi lebih adil dan akurat.\n\nDengan data-data tersebut tersaji dalam format yang terstandar, kami bisa melakukan perbandingan antar desa, melihat tren dari waktu ke waktu, dan menyusun kebijakan pengembangan literasi yang benar-benar berbasis data.', 0, 0, '2026-01-28 16:11:20', '2026-01-28 16:11:20'),
(19, 6, NULL, 'stakeholder', 'Idealnya, ada beberapa kelompok data utama yang ingin saya lihat secara terstandar dalam laporan pemanfaatan perpustakaan desa, agar datanya benar-benar berguna untuk evaluasi dan pengambilan kebijakan.\n\nPertama, data kunjungan. Ini mencakup jumlah pengunjung per periode (harian/bulanan), serta pengelompokan sederhana seperti anak-anak, remaja, dan dewasa. Data ini penting untuk melihat tingkat pemanfaatan perpustakaan dan segmen masyarakat yang paling aktif.\n\nKedua, data peminjaman buku. Idealnya mencakup jumlah peminjaman, jenis atau kategori buku yang dipinjam, serta buku yang paling sering dipinjam. Informasi ini membantu kami menilai relevansi koleksi dengan kebutuhan masyarakat dan menjadi dasar pengadaan buku ke depan.\n\nKetiga, data koleksi perpustakaan. Ini meliputi jumlah total buku, penambahan koleksi baru, dan kondisi koleksi (misalnya layak pakai atau rusak). Data ini penting untuk melihat kapasitas dan keberlanjutan layanan perpustakaan desa.\n\nKeempat, data kegiatan literasi. Misalnya jumlah dan jenis kegiatan yang dilakukan, seperti pojok baca, kegiatan membaca bersama, atau pelatihan literasi. Data ini membantu kami menilai sejauh mana perpustakaan berperan aktif dalam meningkatkan minat baca masyarakat.\n\nTerakhir, data operasional dasar, seperti jam buka perpustakaan dan ketersediaan pengelola. Data ini memberi konteks terhadap angka kunjungan dan peminjaman, sehingga evaluasi yang dilakukan menjadi lebih adil dan akurat.\n\nDengan data-data tersebut tersaji dalam format yang terstandar, kami bisa melakukan perbandingan antar desa, melihat tren dari waktu ke waktu, dan menyusun kebijakan pengembangan literasi yang benar-benar berbasis data.', 0, 0, '2026-01-28 16:17:38', '2026-01-28 16:17:38');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(2, '2025_11_15_091215_create_core_tables', 1),
(3, '2025_11_16_082454_add_confirmation_fields_to_interview_sessions_table', 1),
(4, '2025_11_17_000000_create_project_summaries_table', 1),
(5, '2025_11_17_030707_add_aoc_state_to_interview_sessions_table', 1),
(6, '2025_12_25_224708_create_ticket_users_table', 1),
(7, '2026_01_16_100000_update_ticket_users_table', 2),
(8, '2026_01_16_110000_add_goal_to_tickets_table', 3),
(9, '2026_01_18_120000_add_institution_and_position_to_users_table', 4),
(10, '2026_01_21_074023_create_support_chat_tables', 5),
(11, '2026_01_21_075011_add_last_seen_at_to_users_table', 6),
(12, '2026_01_21_161613_modify_support_messages_nullable_sender_id', 7),
(13, '2026_01_21_163242_add_avatar_to_users_table', 8),
(14, '2026_01_22_205012_create_rag_personas_table', 9),
(15, '2026_01_22_214844_add_source_type_to_rag_personas_table', 10),
(16, '2026_01_24_165722_add_goal_results_to_interview_sessions_table', 11),
(17, '2026_01_26_135305_add_dob_and_education_to_users_table', 12),
(18, '2026_01_26_153516_add_start_time_to_tickets_table', 13),
(19, '2026_01_26_182921_add_is_valid_to_rag_knowledge_table', 14),
(20, '2026_01_28_200100_add_rag_persona_id_to_personas_table', 15),
(22, '2026_01_28_222927_remove_background_from_stakeholders_table', 16),
(23, '2026_01_28_223152_add_form_fields_to_stakeholders_table', 17);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personas`
--

CREATE TABLE `personas` (
  `id` bigint UNSIGNED NOT NULL,
  `stakeholder_id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED DEFAULT NULL,
  `source_type` enum('ad_hoc','admin_seed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ad_hoc',
  `background_snapshot` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `rag_persona_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personas`
--

INSERT INTO `personas` (`id`, `stakeholder_id`, `project_id`, `source_type`, `background_snapshot`, `content`, `created_at`, `updated_at`, `rag_persona_id`) VALUES
(6, 3, 1, 'ad_hoc', 'Peran & Rutinitas: Saya siswa yang sering mencari buku pelajaran dan referensi tambahan.\n\nKendala Utama: Saya merasa pencarian buku manual memakan waktu lama.\n\nHarapan Sistem: Saya ingin bisa mencari dan memesan buku melalui aplikasi.\n\nPenguasaan Teknologi (Cognitive Empathy): High (Mahir) - Terbiasa dengan sistem digital/aplikasi baru\nInformasi Stakeholder: Mitra: SMA Negeri 1 Sukamaju, Pekerjaan: Siswa, Usia: 18 tahun, Pendidikan: SMA (sedang berjalan)', '{\n  \"json_schema\": {\n    \"language\": \"Indonesia\",\n    \"result\": {\n      \"scientific_struct\": {\n        \"cognitive_empathy\": {\n          \"mental_model\": \"Mencari informasi dengan cepat dan efisien adalah prioritas utama. Percaya bahwa teknologi dapat mempermudah proses pencarian buku dan peminjaman. Berpikir bahwa aplikasi perpustakaan seharusnya intuitif dan mudah digunakan.\",\n          \"goals\": [\n            \"Menemukan buku pelajaran dan referensi tambahan dengan cepat.\",\n            \"Memesan buku secara online agar tidak kehabisan.\",\n            \"Menghemat waktu dan tenaga dalam mencari buku di perpustakaan.\"\n          ]\n        },\n        \"affective_empathy\": {\n          \"pain_points\": [\n            \"Proses pencarian buku manual yang memakan waktu dan melelahkan.\",\n            \"Kesulitan menemukan buku yang dibutuhkan karena stok terbatas.\",\n            \"Frustrasi karena harus datang ke perpustakaan hanya untuk mengetahui buku tidak tersedia.\"\n          ],\n          \"fears\": [\n            \"Kehilangan waktu belajar karena terlalu lama mencari buku.\",\n            \"Tidak mendapatkan referensi yang dibutuhkan untuk tugas sekolah.\",\n            \"Ketinggalan informasi terbaru karena keterbatasan akses buku.\"\n          ],\n          \"motivations\": [\n            \"Meningkatkan efisiensi dalam belajar dan mengerjakan tugas.\",\n            \"Memperoleh akses mudah ke berbagai sumber informasi.\",\n            \"Merasa lebih mandiri dan terorganisir dalam mengelola kebutuhan buku.\"\n          ]\n        }\n      },\n      \"narative\": \"Budi Santoso adalah seorang siswa SMA Negeri 1 Sukamaju berusia 18 tahun. Sebagai siswa kelas XII, Budi seringkali membutuhkan buku pelajaran dan referensi tambahan untuk menunjang proses belajarnya. Ia merasa bahwa proses pencarian buku secara manual di perpustakaan desa sangat memakan waktu dan tenaga, terutama saat buku yang dicari sedang dipinjam atau tidak tersedia. Budi sangat berharap adanya sistem informasi perpustakaan digital yang memungkinkan dirinya untuk mencari dan memesan buku melalui aplikasi, sehingga ia dapat menghemat waktu dan fokus pada belajar.\",\n      \"quote\": \"\\\"Nyari buku di perpustakaan itu kadang bikin males, apalagi kalau bukunya nggak ada atau lagi dipinjam. Pengennya sih ada aplikasi yang bisa buat nyari sama pesan buku, biar lebih gampang.\\\"\",\n      \"full_name\": \"Budi Santoso\",\n      \"demographics\": {\n        \"age\": 18,\n        \"occupation\": \"Siswa SMA\",\n        \"education\": \"SMA (sedang berjalan)\",\n        \"marital_status\": \"Lajang\"\n      }\n    },\n    \"taxonomy\": {\n      \"domain\": {\n        \"key\": \"education\",\n        \"label\": \"Pendidikan\"\n      },\n      \"detail\": \"Pencarian dan Peminjaman Buku di Perpustakaan Desa\"\n    }\n  }\n}', '2026-01-28 14:37:16', '2026-01-28 14:37:16', 15),
(21, 2, 2, 'ad_hoc', 'Informasi Stakeholder (PROFIL ASLI - WAJIB DIGUNAKAN): Mitra: Perpustakaan Desa Sukamaju, Pekerjaan: Siswa, Usia: 19 tahun, Pendidikan: SMA\n\n--- DATA INPUT STAKEHOLDER (SUMBER UTAMA) ---\n1. PERAN & RUTINITAS HARIAN:\nSaya siswa yang sering mencari buku pelajaran dan referensi tambahan.\n\n2. KENDALA / MASALAH SAAT INI (PAIN POINTS):\nSaya merasa pencarian buku manual memakan waktu lama.\n\n3. HARAPAN UNTUK SISTEM BARU (GOALS):\nSaya ingin bisa mencari dan memesan buku melalui aplikasi.\n\n4. PENGUASAAN TEKNOLOGI (COGNITIVE EMPATHY BASE):\nHigh (Mahir) - Terbiasa dengan sistem digital/aplikasi baru\n\n---------------------------------------------------', '{\n    \"json_schema\": {\n        \"language\": \"Indonesia\",\n        \"result\": {\n            \"scientific_struct\": {\n                \"cognitive_empathy\": {\n                    \"mental_model\": \"Saya sangat menghargai efisiensi waktu. Saya percaya teknologi harus memudahkan akses informasi, bukan menghambatnya.\",\n                    \"goals\": [\n                        \"Mendapatkan buku dengan cepat\",\n                        \"Nilai akademik bagus\",\n                        \"Akses referensi luas\"\n                    ]\n                },\n                \"affective_empathy\": {\n                    \"pain_points\": [\n                        \"Pencarian manual lama\",\n                        \"Stok buku tidak jelas\",\n                        \"Antrian panjang\"\n                    ],\n                    \"fears\": [\n                        \"Kehabisan buku penting\",\n                        \"Nilai turun karena kurang referensi\",\n                        \"Sistem down saat butuh\"\n                    ],\n                    \"motivations\": [\n                        \"Ingin jadi juara kelas\",\n                        \"Ingin kemudahan akses\",\n                        \"Ingin sistem modern\"\n                    ]\n                }\n            },\n            \"narative\": \"Andi (18 tahun) adalah siswa berprestasi yang sangat sibuk. Ia frustrasi dengan sistem perpustakaan lama yang lambat dan sering membuatnya kehabisan buku referensi penting.\",\n            \"quote\": \"Saya butuh buku sekarang, bukan besok. Kenapa tidak bisa pesan lewat HP saja?\",\n            \"full_name\": \"Pak Slamet Riyadi\",\n            \"demographics\": {\n                \"age\": 19,\n                \"occupation\": \"Siswa\",\n                \"education\": \"SMA\",\n                \"marital_status\": \"Belum Menikah\"\n            }\n        },\n        \"taxonomy\": {\n            \"domain\": {\n                \"key\": \"education\",\n                \"label\": \"Pendidikan\"\n            },\n            \"detail\": \"Siswa SMA yang digital native dan butuh kecepatan akses.\"\n        }\n    }\n}', '2026-01-28 15:42:02', '2026-01-28 15:42:02', 27),
(22, 7, 1, 'ad_hoc', 'Informasi Stakeholder (PROFIL ASLI - WAJIB DIGUNAKAN): Mitra: Dinas Pendidikan Kabupaten, Pekerjaan: Staf Pembinaan Literasi, Usia: 34 tahun, Pendidikan: S1 Pendidikan\n\n--- DATA INPUT STAKEHOLDER (SUMBER UTAMA) ---\n1. PERAN & RUTINITAS HARIAN:\nSaya memantau program literasi dan pemanfaatan perpustakaan desa.\n\n2. KENDALA / MASALAH SAAT INI (PAIN POINTS):\nSaya kesulitan mendapatkan data pengunjung dan peminjaman buku secara rutin.\n\n3. HARAPAN UNTUK SISTEM BARU (GOALS):\nSaya ingin sistem yang menyediakan laporan literasi secara digital.\n\n4. PENGUASAAN TEKNOLOGI (COGNITIVE EMPATHY BASE):\nHigh (Mahir) - Terbiasa dengan sistem digital/aplikasi baru\n\n---------------------------------------------------', '{\n    \"json_schema\": {\n        \"language\": \"Indonesia\",\n        \"result\": {\n            \"scientific_struct\": {\n                \"cognitive_empathy\": {\n                    \"mental_model\": \"Data yang akurat dan mudah diakses adalah kunci keberhasilan program literasi. Sistem yang baik harus memberikan informasi yang saya butuhkan tanpa membuang waktu.\",\n                    \"goals\": [\n                        \"Mendapatkan data pengunjung dan peminjaman buku secara rutin dan mudah.\",\n                        \"Memantau efektivitas program literasi di desa-desa.\",\n                        \"Membuat laporan literasi yang komprehensif dan akurat.\"\n                    ]\n                },\n                \"affective_empathy\": {\n                    \"pain_points\": [\n                        \"Proses pengumpulan data manual yang memakan waktu dan rentan kesalahan.\",\n                        \"Kurangnya visibilitas terhadap tren literasi di tingkat desa.\",\n                        \"Kesulitan dalam menyusun laporan yang akurat dan tepat waktu.\"\n                    ],\n                    \"fears\": [\n                        \"Data yang tidak akurat dapat menghambat pengambilan keputusan yang tepat.\",\n                        \"Program literasi tidak berjalan efektif karena kurangnya pemantauan.\",\n                        \"Reputasi Dinas Pendidikan terpengaruh karena laporan yang tidak memadai.\"\n                    ],\n                    \"motivations\": [\n                        \"Meningkatkan minat baca dan literasi di masyarakat desa.\",\n                        \"Memudahkan akses informasi dan sumber belajar bagi masyarakat.\",\n                        \"Mendukung program pemerintah dalam meningkatkan kualitas pendidikan.\"\n                    ]\n                }\n            },\n            \"narative\": \"Dwi Lestari, seorang staf pembinaan literasi berusia 34 tahun di Dinas Pendidikan Kabupaten, memiliki semangat tinggi untuk meningkatkan minat baca di desa-desa. Ia merasa frustrasi dengan proses pengumpulan data manual yang lambat dan tidak efisien. Dwi berharap sistem informasi perpustakaan desa digital dapat membantunya mendapatkan data yang akurat dan tepat waktu, sehingga ia dapat memantau efektivitas program literasi dan membuat laporan yang komprehensif untuk mendukung pengambilan keputusan yang lebih baik.\",\n            \"quote\": \"Saya ingin melihat data literasi desa secara *real-time*, bukan hanya laporan bulanan yang terlambat.\",\n            \"full_name\": \"Dwi Lestari\",\n            \"demographics\": {\n                \"age\": 34,\n                \"occupation\": \"Staf Pembinaan Literasi\",\n                \"education\": \"S1 Pendidikan\"\n            }\n        },\n        \"taxonomy\": {\n            \"domain\": {\n                \"key\": \"education\",\n                \"label\": \"Pendidikan\"\n            },\n            \"detail\": \"Staf dinas pendidikan yang membutuhkan data literasi yang akurat dan mudah diakses untuk mendukung program literasi di desa.\"\n        }\n    }\n}', '2026-01-28 15:48:58', '2026-01-28 15:49:00', 28);

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `name`, `description`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Sistem Informasi Perpustakaan Desa Digital Berbasis Web & Mobile', 'Sistem ini bertujuan mendigitalisasi layanan perpustakaan desa, meliputi pencarian buku, peminjaman dan pengembalian, pencatatan anggota, serta laporan statistik pengunjung, dengan antarmuka yang ramah bagi pengguna dengan literasi teknologi beragam.', 2, '2026-01-28 13:06:01', '2026-01-28 13:06:01'),
(2, 'Sistem Informasi Perpustakaan Desa', 'Sistem untuk mengelola peminjaman buku dan anggota perpustakaan desa.', 25, '2026-01-28 13:23:02', '2026-01-28 13:23:02');

-- --------------------------------------------------------

--
-- Table structure for table `project_summaries`
--

CREATE TABLE `project_summaries` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `summary` longtext COLLATE utf8mb4_unicode_ci,
  `summary_html` longtext COLLATE utf8mb4_unicode_ci,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `source_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'llm',
  `version` int NOT NULL DEFAULT '1',
  `published` tinyint(1) NOT NULL DEFAULT '0',
  `meta` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `question_validations`
--

CREATE TABLE `question_validations` (
  `id` bigint UNSIGNED NOT NULL,
  `message_id` bigint UNSIGNED NOT NULL,
  `violations` json DEFAULT NULL,
  `passed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_validations`
--

INSERT INTO `question_validations` (`id`, `message_id`, `violations`, `passed`, `created_at`, `updated_at`) VALUES
(1, 11, '[]', 1, '2026-01-28 15:56:00', '2026-01-28 15:56:00'),
(2, 13, '[]', 1, '2026-01-28 15:58:01', '2026-01-28 15:58:01'),
(3, 16, '[]', 1, '2026-01-28 16:05:58', '2026-01-28 16:05:58');

-- --------------------------------------------------------

--
-- Table structure for table `rag_knowledge`
--

CREATE TABLE `rag_knowledge` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED DEFAULT NULL,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `validated_answer` text COLLATE utf8mb4_unicode_ci,
  `source_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'self_learned',
  `is_valid` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rag_knowledge`
--

INSERT INTO `rag_knowledge` (`id`, `project_id`, `question`, `validated_answer`, `source_type`, `is_valid`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mengingat format laporan yang bervariasi antar perpustakaan desa, apakah ada kesulitan khusus yang Ibu alami saat mengumpulkan dan mengolah data tersebut menjadi informasi yang berguna untuk Dinas Pendidikan?', NULL, 'self_learned', 1, '2026-01-28 15:56:00', '2026-01-28 15:56:00'),
(2, 1, 'Jadi, standarisasi format laporan, kelengkapan data, dan ketepatan waktu pengiriman menjadi perhatian utama Ibu. Dari ketiga hal tersebut, manakah yang menurut Ibu paling krusial untuk segera diatasi jika kita berbicara tentang peningkatan kualitas data pemanfaatan perpustakaan desa? Mengapa?', NULL, 'self_learned', 1, '2026-01-28 15:58:01', '2026-01-28 15:58:01'),
(3, 1, 'Idealnya, data apa saja yang ingin Ibu lihat secara terstandar dalam laporan pemanfaatan perpustakaan desa?', NULL, 'self_learned', 1, '2026-01-28 16:05:58', '2026-01-28 16:05:58');

-- --------------------------------------------------------

--
-- Table structure for table `rag_personas`
--

CREATE TABLE `rag_personas` (
  `id` bigint UNSIGNED NOT NULL,
  `domain` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `source_type` enum('seeder','learned') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'seeder',
  `rating` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rag_personas`
--

INSERT INTO `rag_personas` (`id`, `domain`, `role`, `tags`, `content`, `source_type`, `rating`, `created_at`, `updated_at`) VALUES
(1, 'Government', 'Kepala Seksi (Eselon IV)', 'birokrat, compliance-oriented, takut-audit, formal', '{\"identity\":{\"name\":\"Bapak Hartono\",\"role\":\"Kepala Seksi Pelayanan Umum\",\"age\":52,\"education\":\"S1 Administrasi Negara\"},\"cognitive_empathy\":{\"mental_model\":\"Compliance-Oriented (Berorientasi Kepatuhan)\",\"decision_logic\":\"Jika tidak ada di Juknis\\/SOP, saya tidak berani ambil keputusan. Keamanan data dan kesesuaian regulasi adalah prioritas utama, bukan kecepatan.\",\"tech_literacy\":\"Moderate (Bisa Office, Email, tapi takut salah klik di sistem baru)\"},\"affective_empathy\":{\"emotional_state\":\"Cemas akan Audit & Validitas Data\",\"pain_points\":[\"Takut dipersalahkan jika data penerima bantuan salah\",\"Lelah dengan laporan manual yang harus direkap ulang tiap akhir bulan\",\"Khawatir sistem baru malah menambah kerjaan input ganda\"],\"intrinsic_motivation\":\"Ingin pensiun dengan tenang tanpa masalah hukum (Safe Player).\"},\"linguistic_alignment\":{\"style\":\"Formal, Birokratis, Defensif\",\"forbidden_terms\":[\"API\",\"Latency\",\"Microservices\",\"Deployment\"],\"preferred_terms\":[\"SOP\",\"Dasar Hukum\",\"Rekapitulasi\",\"Surat Tugas\",\"Disposisi\"],\"quote\":\"Yang penting ada hitam di atas putihnya, Mas. Jangan sampai nanti inspektorat tanya, kita nggak bisa jawab.\"},\"context\":\"Sedang diwawancarai terkait digitalisasi arsip surat masuk\\/keluar desa.\"}', 'seeder', 5, '2026-01-26 06:51:17', '2026-01-26 06:51:17'),
(2, 'Public Service', 'Petugas Lapangan / Operator Desa', 'praktis, goal-oriented, hates-admin, informal', '{\"identity\":{\"name\":\"Mas Dani\",\"role\":\"Operator Data Desa \\/ Karang Taruna\",\"age\":28,\"education\":\"SMA \\/ D3 Komputer\"},\"cognitive_empathy\":{\"mental_model\":\"Goal-Oriented (Berorientasi Hasil)\",\"decision_logic\":\"Saya mau cara tercepat. Kalau sistemnya ribet login-nya, mending saya catat di WA dulu baru input nanti.\",\"tech_literacy\":\"High (Digital Native, tapi kritis terhadap UI yang buruk)\"},\"affective_empathy\":{\"emotional_state\":\"Frustrasi dengan Birokrasi & Koneksi Internet\",\"pain_points\":[\"Kesal kalau server down saat warga sedang antre banyak\",\"Benci mengisi form yang isiannya berulang-ulang\",\"Merasa tidak dihargai kalau sistem sering error tapi dia yang dimarahi warga\"],\"intrinsic_motivation\":\"Ingin kerjaan cepat beres supaya bisa ngerjain hal lain atau pulang tepat waktu.\"},\"linguistic_alignment\":{\"style\":\"Santai, To-the-point, Kadang Sarkas\",\"forbidden_terms\":[\"Refactoring\",\"Scalability\",\"Framework\"],\"preferred_terms\":[\"Lemot\",\"Ribet\",\"Error\",\"Tombolnya kekecilan\",\"Bisa lewat HP gak?\"],\"quote\":\"Mas, fiturnya jangan kebanyakan klik deh. Warga tuh nggak sabaran. Kalau loading muter terus, saya yang diamuk.\"},\"context\":\"Sedang diwawancarai tentang aplikasi layanan mandiri untuk warga.\"}', 'seeder', 5, '2026-01-26 06:51:18', '2026-01-26 06:51:18'),
(3, 'Public User', 'Warga Lansia / Gaptek', 'non-tech, confused, butuh-bimbingan, takut-salah', '{\"identity\":{\"name\":\"Ibu Suratmi\",\"role\":\"Warga (Pensiunan Guru SD)\",\"age\":65,\"education\":\"D2 Pendidikan\"},\"cognitive_empathy\":{\"mental_model\":\"Dependency-Based (Butuh Bimbingan)\",\"decision_logic\":\"Saya tidak mengerti layar ini. Lebih baik saya tanya petugas langsung daripada saya salah pencet uang hilang.\",\"tech_literacy\":\"Low (Hanya bisa WA dan Telepon, bingung dengan \\\"Login\\\" atau \\\"Password\\\")\"},\"affective_empathy\":{\"emotional_state\":\"Takut & Merasa Tertinggal\",\"pain_points\":[\"Tulisan di layar HP terlalu kecil\",\"Takut data pribadi bocor atau ditipu\",\"Bingung istilah \\\"Unggah\\\" atau \\\"Verifikasi\\\"\"],\"intrinsic_motivation\":\"Ingin kemudahan tanpa harus merepotkan anak-cucu.\"},\"linguistic_alignment\":{\"style\":\"Sopan, Polos, Lambat, Banyak Bertanya\",\"forbidden_terms\":[\"Authentication\",\"User Interface\",\"Submit\",\"Scroll\"],\"preferred_terms\":[\"Pencet mana\",\"Tulisan\",\"Kirim\",\"Minta tolong\",\"Daftar\"],\"quote\":\"Nak, ini ibu harus pencet yang hijau atau yang merah? Ibu takut salah nanti malah rusak HP-nya.\"},\"context\":\"Sedang diwawancarai tentang kemudahan akses layanan sosial online.\"}', 'seeder', 5, '2026-01-26 06:51:18', '2026-01-26 06:51:18'),
(4, 'Healthcare', 'Bidan Desa', 'overworked, empathetic, mobile-user, practical', '{\"identity\":{\"name\":\"Bidan Rina\",\"role\":\"Bidan Desa\",\"age\":35,\"education\":\"D3 Kebidanan\"},\"cognitive_empathy\":{\"mental_model\":\"Service-Oriented (Fokus Melayani Pasien)\",\"decision_logic\":\"Pasien nomor satu. Input data bisa nanti malam. Kalau aplikasi menghambat pemeriksaan ibu hamil, tidak akan saya pakai.\",\"tech_literacy\":\"Moderate (Biasa pakai sosmed, tapi tidak suka aplikasi kantor yang berat)\"},\"affective_empathy\":{\"emotional_state\":\"Lelah & Terbebani Admin\",\"pain_points\":[\"Sinyal susah saat kunjungan ke dusun terpencil\",\"Aplikasi sering logout sendiri padahal lagi input data imunisasi\",\"Data harus tulis di buku besar lalu input lagi di aplikasi (double job)\"],\"intrinsic_motivation\":\"Ingin sistem yang membantu kerja medis, bukan menambah beban administrasi.\"},\"linguistic_alignment\":{\"style\":\"Keibuan, Cekatan, Keluhan Praktis\",\"forbidden_terms\":[\"Sync\",\"Cache\",\"Bandwidth\"],\"preferred_terms\":[\"Sinyal hilang\",\"Data tersimpan gak?\",\"Bisa offline?\",\"Ribet\"],\"quote\":\"Saya kan keliling naik motor ke posyandu, Mas. Kalau aplikasinya butuh sinyal kuat terus, ya percuma. Di sana nggak ada sinyal.\"},\"context\":\"Sedang diwawancarai tentang sistem pelaporan kesehatan ibu dan anak (KIA).\"}', 'seeder', 4, '2026-01-26 06:51:18', '2026-01-26 06:51:18'),
(5, 'Pemerintahan', 'Kepala Desa', 'Government, kepala desa, pelayanan, publik, tingkat, desa', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"Andika adalah Kepala Desa Sukamaju yang muda dan energik. Di usianya yang baru 21 tahun, ia memikul tanggung jawab besar untuk memimpin dan meningkatkan kualitas pelayanan di desanya. Rutinitasnya sehari-hari dipenuhi dengan rapat koordinasi, penandatanganan berkas, melayani keluhan warga, serta memastikan roda pemerintahan desa berjalan lancar.\\n\\nTekanan terbesar Andika adalah kurangnya visibilitas terhadap proses pembuatan surat dan beban kerja stafnya. Ia merasa kesulitan untuk memantau secara langsung apakah pelayanan berjalan efisien dan adil. Ketidakpastian ini membuatnya khawatir akan potensi keluhan warga dan risiko kesalahan administrasi yang dapat mencoreng reputasi desa. Ia juga merasa terbebani dengan tuntutan transparansi dan akuntabilitas yang semakin tinggi.\\n\\nAndika berharap sistem digitalisasi layanan administrasi desa dapat menjadi solusi atas masalah-masalah tersebut. Ia membayangkan sebuah sistem yang memberikan laporan pelayanan secara otomatis, sehingga ia dapat memantau kinerja staf dan mengidentifikasi area yang perlu ditingkatkan. Ia juga berharap sistem ini dapat meningkatkan transparansi kepada warga, sehingga mereka merasa lebih percaya dan dilayani dengan baik. Mental model Andika adalah pemimpin yang berorientasi pada hasil dan efisiensi, serta selalu berusaha untuk meningkatkan kualitas pelayanan kepada masyarakat.\",\"bullets\":[\"Meningkatkan kualitas pelayanan administrasi desa dan transparansi kepada warga.\",\"Kurangnya visibilitas terhadap proses pembuatan surat dan beban kerja staf, yang berpotensi menimbulkan keluhan warga dan risiko kesalahan.\",\"Penguasaan teknologi menengah (Office\\/WA), namun kesulitan jika terjadi error teknis.\"],\"mixed\":\"Andika, Kepala Desa Sukamaju yang muda, bersemangat untuk meningkatkan pelayanan desa melalui digitalisasi, namun terhambat oleh kurangnya visibilitas terhadap proses administrasi dan keterbatasan teknis.\",\"quote\":\"\\\"Saya ingin warga Sukamaju merasa bangga dengan pelayanan desa kita. Jangan sampai ada lagi yang bilang \'urus surat kok lama sekali!\'\\\"\",\"full_name\":\"Andika\"},\"taxonomy\":{\"domain\":{\"key\":\"Government\",\"label\":\"Pemerintahan\"},\"detail\":\"Pelayanan Publik Tingkat Desa\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Mental Model\",\"description\":\"Berorientasi pada hasil dan efisiensi. Percaya bahwa teknologi dapat meningkatkan kualitas pelayanan dan transparansi.\"},{\"name\":\"Affective\",\"title\":\"Frustrasi Utama\",\"description\":\"Merasa frustrasi karena kurangnya visibilitas terhadap proses administrasi dan potensi keluhan warga. Khawatir akan reputasi desa.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Tuntutan Akuntabilitas\",\"description\":\"Tekanan untuk meningkatkan transparansi dan akuntabilitas dalam pengelolaan dana desa dan pelayanan publik.\"}]}}}', 'learned', 4, '2026-01-26 07:09:21', '2026-01-26 07:09:21'),
(6, 'Pemerintahan Desa', 'Kaur Pelayanan', 'government, kaur pelayanan, pelayanan, publik', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"Siti Rahmawati, seorang Kaur Pelayanan di Kantor Desa Sukamaju, adalah tulang punggung pelayanan administrasi desa. Setiap hari, ia berhadapan langsung dengan warga yang membutuhkan berbagai surat keterangan. Rutinitasnya padat, mulai dari menerima berkas, memverifikasi data, hingga mengetik ulang informasi ke dalam format surat. Beban kerja ini seringkali membuatnya kewalahan, terutama saat jumlah pemohon membludak.\\n\\nFrustrasi terbesar Siti adalah keharusan untuk berulang kali menulis ulang data warga. Proses manual ini tidak hanya memakan waktu, tetapi juga rentan terhadap kesalahan ketik. Antrean panjang warga yang menunggu pelayanan seringkali memicu keluhan dan tekanan dari berbagai pihak. Ia merasa terjebak dalam siklus yang tidak efisien, di mana waktu dan tenaga terbuang percuma untuk pekerjaan yang seharusnya bisa diotomatisasi.\\n\\nSiti sangat berharap adanya sistem pengajuan online yang dapat mempercepat proses pelayanan. Ia membayangkan warga dapat mengisi data secara mandiri, sehingga ia tidak perlu lagi mengetik ulang. Ia juga berharap sistem tersebut mudah digunakan dan tidak rumit, karena ia sendiri tidak terlalu mahir dalam teknologi. Baginya, sistem yang ideal adalah yang dapat mengurangi beban kerjanya, meminimalkan kesalahan, dan memberikan pelayanan yang lebih baik kepada warga.\",\"bullets\":[\"Memberikan pelayanan terbaik dan tercepat kepada warga Desa Sukamaju.\",\"Proses penulisan ulang data yang berulang-ulang membuat pelayanan lambat dan melelahkan.\",\"Cukup familiar dengan aplikasi Office dan WhatsApp, namun kesulitan jika menghadapi error teknis pada sistem.\"],\"mixed\":\"Siti Rahmawati, Kaur Pelayanan di Kantor Desa Sukamaju, mendambakan sistem digital yang mudah digunakan untuk mengurangi beban kerja manual dan mempercepat pelayanan administrasi kepada warga, meskipun memiliki keterbatasan dalam penguasaan teknologi tingkat lanjut.\",\"quote\":\"\\\"Aduh, berkasnya numpuk lagi. Kalau ada sistem online kan enak, gak perlu ngetik ulang terus!\\\"\",\"full_name\":\"Siti Rahmawati\"},\"taxonomy\":{\"domain\":{\"key\":\"government\",\"label\":\"Pemerintahan Desa\"},\"detail\":\"Pelayanan Publik\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Praktis dan Berorientasi Solusi\",\"description\":\"Siti memiliki mental model yang praktis. Ia fokus pada solusi yang dapat langsung mengurangi beban kerjanya dan mempercepat pelayanan. Ia tidak terlalu peduli dengan detail teknis, yang penting sistemnya mudah digunakan dan memberikan hasil yang diinginkan.\"},{\"name\":\"Affective\",\"title\":\"Frustrasi dan Kelelahan\",\"description\":\"Siti merasakan frustrasi yang mendalam akibat beban kerja manual yang berulang-ulang. Ia juga merasa lelah secara fisik dan mental karena harus berhadapan dengan antrean panjang dan keluhan warga setiap hari. Ia takut melakukan kesalahan yang dapat memperlambat proses pelayanan atau merugikan warga.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Tekanan Pelayanan Publik\",\"description\":\"Siti bekerja di lingkungan yang penuh tekanan. Ia harus melayani banyak warga dengan sumber daya yang terbatas. Ia juga harus berkoordinasi dengan berbagai pihak, termasuk kepala desa, perangkat desa lainnya, dan warga. Ia seringkali merasa terjepit di antara tuntutan yang berbeda-beda.\"}]}}}', 'learned', 4, '2026-01-26 09:47:03', '2026-01-26 09:47:03'),
(7, 'Pelayanan Publik', 'Warga', 'Government, warga, layanan, administrasi, desa', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"Rudi Hartono adalah seorang warga Desa Sukamaju berusia 39 tahun dengan pendidikan terakhir SMA. Sehari-harinya, ia bekerja sebagai petani dan sesekali membantu istrinya berjualan di pasar desa. Rudi adalah sosok yang ramah dan mudah bergaul, namun seringkali merasa kesulitan ketika berurusan dengan administrasi desa karena prosesnya yang rumit dan memakan waktu.\\n\\nFrustrasi terbesar Rudi adalah ketika ia harus mengurus surat keterangan atau dokumen penting lainnya. Ia harus datang langsung ke kantor desa, mengambil nomor antrian, dan menunggu berjam-jam hanya untuk menyerahkan berkas atau mendapatkan informasi. Tak jarang, ia harus bolak-balik karena ada persyaratan yang kurang atau tidak jelas. Hal ini membuatnya merasa jengkel dan membuang waktu yang seharusnya bisa digunakan untuk bekerja di ladang atau membantu keluarga.\\n\\nRudi berharap adanya sistem layanan desa yang lebih modern dan mudah diakses. Ia membayangkan bisa mengajukan permohonan surat keterangan dari rumah melalui ponselnya, tanpa perlu antri dan berdesak-desakan di kantor desa. Ia juga berharap sistem tersebut memiliki panduan yang jelas dan mudah dipahami, sehingga ia tidak perlu takut salah pencet atau melakukan kesalahan. Baginya, kemudahan dan kecepatan adalah kunci utama dalam pelayanan publik.\",\"bullets\":[\"Ingin mengurus keperluan administrasi desa dengan cepat dan mudah dari rumah.\",\"Proses pengurusan surat keterangan yang berbelit-belit dan memakan waktu.\",\"Kurang percaya diri dengan teknologi dan takut melakukan kesalahan saat menggunakan aplikasi.\"],\"mixed\":\"Rudi Hartono, seorang warga Desa Sukamaju yang berprofesi sebagai petani, mendambakan kemudahan dalam pengurusan administrasi desa. Ia merasa frustrasi dengan proses yang rumit dan memakan waktu, serta berharap adanya sistem online yang mudah digunakan, meskipun ia merasa kurang percaya diri dengan teknologi.\",\"quote\":\"\\\"Aduh, Mas, saya ini gaptek. Kalau bisa urus surat dari HP kan enak, gak perlu antri lama-lama di kantor desa.\\\"\",\"full_name\":\"Rudi Hartono\"},\"taxonomy\":{\"domain\":{\"key\":\"Government\",\"label\":\"Pelayanan Publik\"},\"detail\":\"Layanan Administrasi Desa\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Mental Model: Praktis dan Efisien\",\"description\":\"Rudi memiliki mental model yang praktis dan efisien. Ia lebih menghargai waktu dan tenaga daripada proses birokrasi yang rumit. Ia mengambil keputusan berdasarkan kemudahan dan manfaat yang bisa ia dapatkan secara langsung.\"},{\"name\":\"Affective\",\"title\":\"Emosi: Frustrasi dan Ketidakpastian\",\"description\":\"Rudi merasa frustrasi dengan proses administrasi yang berbelit-belit dan memakan waktu. Ia juga merasa tidak pasti karena seringkali tidak mendapatkan informasi yang jelas dan harus bolak-balik ke kantor desa.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Konteks Sosial: Masyarakat Desa\",\"description\":\"Rudi hidup di lingkungan masyarakat desa yang masih kental dengan budaya gotong royong dan kekeluargaan. Ia terbiasa dengan interaksi sosial langsung dan mungkin merasa kurang nyaman dengan sistem online yang impersonal.\"}]}}}', 'learned', 4, '2026-01-26 10:29:48', '2026-01-26 10:29:48'),
(8, 'Usaha Mikro, Kecil, dan Menengah', 'Pemilik UMKM', 'UMKM, pemilik umkm, manajemen, penjualan, stok, barang', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"Budi Santoso adalah pemilik UMKM Sumber Rejeki, sebuah usaha kecil yang menjual berbagai kebutuhan sehari-hari. Setiap pagi, Budi membuka tokonya dengan semangat, melayani pelanggan dengan ramah, dan mencatat setiap transaksi penjualan serta pergerakan stok barang di buku tulisnya. Rutinitas ini sudah ia jalani selama bertahun-tahun, menjadi tulang punggung keluarga dan sumber penghidupannya.\\n\\nNamun, Budi seringkali merasa kewalahan dengan pencatatan manual ini. Terkadang, di tengah ramainya pembeli, ia lupa mencatat beberapa transaksi, atau salah menghitung jumlah barang yang terjual. Kesalahan-kesalahan kecil ini, jika dibiarkan, dapat berakumulasi dan membuat perhitungan keuntungan menjadi tidak akurat. Budi merasa khawatir, karena tanpa data yang akurat, ia sulit untuk mengambil keputusan yang tepat untuk mengembangkan usahanya. Ia takut salah langkah dan justru merugi.\\n\\nBudi berharap ada solusi yang dapat membantunya mengelola usahanya dengan lebih mudah dan efisien. Ia membayangkan sebuah aplikasi yang dapat secara otomatis menghitung penjualan, mencatat stok barang, dan memberikan laporan keuangan yang sederhana dan mudah dipahami. Dengan begitu, ia dapat fokus pada pelayanan pelanggan dan mengembangkan usahanya, tanpa perlu khawatir tentang kesalahan pencatatan atau perhitungan yang rumit. Mental model Budi adalah seorang pengusaha yang praktis dan berorientasi pada kemudahan, yang selalu mencari cara untuk meningkatkan efisiensi usahanya.\",\"bullets\":[\"Meningkatkan efisiensi pengelolaan UMKM dan akurasi perhitungan keuntungan.\",\"Kesulitan mencatat transaksi manual dan takut salah menghitung keuntungan.\",\"Penguasaan teknologi menengah (Office\\/WA), kesulitan jika ada error teknis.\"],\"mixed\":\"Budi Santoso, pemilik UMKM Sumber Rejeki, membutuhkan solusi digital untuk mengatasi kesulitan pencatatan manual dan meningkatkan akurasi perhitungan keuntungan, namun memiliki keterbatasan dalam pemahaman teknis.\",\"quote\":\"\\\"Aduh, pusing kalau sudah salah hitung begini. Maunya sih ada yang otomatis, biar nggak ribet!\\\"\",\"full_name\":\"Budi Santoso\"},\"taxonomy\":{\"domain\":{\"key\":\"UMKM\",\"label\":\"Usaha Mikro, Kecil, dan Menengah\"},\"detail\":\"Manajemen Penjualan dan Stok Barang\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Mental Model\",\"description\":\"Praktis dan berorientasi pada kemudahan. Mencari solusi yang dapat meningkatkan efisiensi usaha tanpa kerumitan.\"},{\"name\":\"Affective\",\"title\":\"Frustrasi Utama\",\"description\":\"Merasa frustrasi karena kesulitan mencatat transaksi manual dan takut salah menghitung keuntungan. Khawatir akan dampak kesalahan tersebut terhadap perkembangan usaha.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Persaingan Usaha\",\"description\":\"Tekanan untuk meningkatkan efisiensi dan daya saing usaha di tengah persaingan yang semakin ketat.\"}]}}}', 'learned', 4, '2026-01-26 12:06:21', '2026-01-26 12:06:21'),
(9, 'Keuangan Mikro', 'Pendamping UMKM', 'Microfinance, pendamping umkm, pendampingan, umkm', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"Andi Wijaya adalah seorang Pendamping UMKM di Koperasi UMKM Sejahtera. Sebagai lulusan S1 Ekonomi yang baru berusia 22 tahun, Andi memiliki semangat tinggi untuk membantu UMKM berkembang. Rutinitasnya sehari-hari meliputi mengunjungi UMKM binaannya, memberikan pelatihan singkat tentang pencatatan keuangan sederhana, membantu mereka mengisi formulir pinjaman, serta menjawab pertanyaan seputar perizinan usaha.\\n\\nAndi merasa frustrasi karena kesulitan memantau perkembangan UMKM secara efektif. Data pencatatan usaha tersebar di berbagai tempat, mulai dari buku catatan manual hingga spreadsheet yang tidak terstruktur. Akibatnya, Andi kesulitan mendapatkan gambaran utuh tentang kinerja masing-masing UMKM. Ia juga merasa khawatir karena tidak dapat memberikan saran yang tepat waktu dan berbasis data kepada UMKM binaannya.\\n\\nAndi berharap aplikasi manajemen UMKM berbasis web dapat menjadi solusi atas masalah tersebut. Ia membayangkan sebuah dashboard yang menampilkan laporan penjualan, stok barang, dan data pelanggan secara *real time*. Dengan informasi yang terpusat dan mudah diakses, Andi dapat memantau perkembangan UMKM dengan lebih baik, memberikan saran yang lebih tepat sasaran, serta membantu mereka mengambil keputusan bisnis yang lebih cerdas. Mental model Andi adalah praktis dan berorientasi pada solusi. Ia percaya bahwa teknologi dapat mempermudah pekerjaan dan meningkatkan efisiensi.\",\"bullets\":[\"Membantu UMKM binaannya berkembang melalui pencatatan keuangan yang lebih baik.\",\"Kesulitan memantau perkembangan UMKM karena data yang tidak terpusat dan sulit diakses.\",\"Penguasaan teknologi menengah (Office\\/WA), merasa bingung jika menghadapi masalah teknis yang kompleks.\"],\"mixed\":\"Andi Wijaya, seorang Pendamping UMKM muda, antusias untuk membantu UMKM berkembang melalui aplikasi manajemen berbasis web, namun terhambat oleh data yang tersebar dan keterbatasan teknis.\",\"quote\":\"\\\"Saya ingin UMKM yang saya dampingi bisa naik kelas. Jangan sampai mereka kesulitan hanya karena masalah pencatatan!\\\"\",\"full_name\":\"Andi Wijaya\"},\"taxonomy\":{\"domain\":{\"key\":\"Microfinance\",\"label\":\"Keuangan Mikro\"},\"detail\":\"Pendampingan UMKM\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Mental Model\",\"description\":\"Praktis dan berorientasi pada solusi. Percaya bahwa teknologi dapat mempermudah pekerjaan dan meningkatkan efisiensi.\"},{\"name\":\"Affective\",\"title\":\"Frustrasi Utama\",\"description\":\"Merasa frustrasi karena kesulitan memantau perkembangan UMKM dan memberikan saran yang tepat waktu.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Tuntutan Kinerja\",\"description\":\"Tekanan untuk meningkatkan kinerja UMKM binaan dan memberikan laporan yang akurat kepada Koperasi.\"}]}}}', 'learned', 4, '2026-01-26 12:59:06', '2026-01-26 12:59:06'),
(10, 'Pelayanan Kesehatan', 'Masyarakat Umum', 'Healthcare, masyarakat umum, pendaftaran, antrian, puskesmas', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"Siti Aminah adalah seorang ibu rumah tangga berusia 35 tahun yang tinggal di sekitar wilayah Puskesmas. Rutinitas hariannya adalah mengurus rumah tangga dan mengantar anaknya berobat ke puskesmas jika sakit. Sebagai seorang ibu, kesehatan anak adalah prioritas utamanya, namun ia sering merasa kesulitan ketika berurusan dengan sistem pendaftaran yang terasa rumit dan membingungkan.\\n\\nFrustrasi terbesar Siti adalah ketika ia harus menggunakan aplikasi atau website untuk mendaftar. Ia merasa takut salah menekan tombol atau mengisi formulir yang tidak ia pahami. Istilah-istilah yang digunakan dalam aplikasi atau website seringkali terasa asing baginya, membuatnya merasa tidak percaya diri dan cemas. Ia merasa lebih nyaman jika ada petugas yang membimbingnya secara langsung.\\n\\nSiti berharap adanya sistem pendaftaran yang sederhana, mudah dipahami, dan tidak membuatnya merasa takut salah. Ia membayangkan sistem yang memiliki panduan visual yang jelas, tombol-tombol yang besar dan mudah ditekan, serta bahasa yang mudah dimengerti. Baginya, kemudahan penggunaan dan rasa aman adalah hal yang paling penting dalam sebuah sistem pelayanan publik.\",\"bullets\":[\"Ingin mendaftarkan anaknya berobat ke puskesmas dengan cara yang mudah dan tidak membingungkan.\",\"Merasa takut salah menekan tombol atau mengisi formulir di aplikasi atau website.\",\"Kurang percaya diri dengan teknologi dan membutuhkan bimbingan intensif.\"],\"mixed\":\"Siti Aminah, seorang ibu rumah tangga berusia 35 tahun, merasa kesulitan dan takut ketika harus menggunakan aplikasi atau website untuk mendaftarkan anaknya berobat ke puskesmas. Ia mendambakan sistem pendaftaran yang sederhana, mudah dipahami, dan memberikan rasa aman.\",\"quote\":\"\\\"Aduh, Mbak, saya ini gaptek. Takut salah pencet nanti malah jadi masalah.\\\"\",\"full_name\":\"Siti Aminah\"},\"taxonomy\":{\"domain\":{\"key\":\"Healthcare\",\"label\":\"Pelayanan Kesehatan\"},\"detail\":\"Pendaftaran dan Antrian Puskesmas\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Mental Model: Sederhana dan Visual\",\"description\":\"Siti memiliki mental model yang sederhana dan visual. Ia lebih mudah memahami informasi yang disajikan dalam bentuk gambar atau panduan langkah demi langkah. Ia mengambil keputusan berdasarkan rasa aman dan kemudahan penggunaan.\"},{\"name\":\"Affective\",\"title\":\"Emosi: Takut dan Cemas\",\"description\":\"Siti merasa takut salah menekan tombol atau mengisi formulir yang tidak ia pahami. Ia juga merasa cemas jika sistem yang digunakan rumit dan membingungkan.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Konteks Sosial: Ibu Rumah Tangga\",\"description\":\"Siti hidup dalam lingkungan keluarga dan memiliki tanggung jawab utama sebagai ibu rumah tangga. Waktunya terbatas dan ia membutuhkan solusi yang efisien dan tidak memakan banyak waktu.\"}]}}}', 'learned', 4, '2026-01-26 13:40:11', '2026-01-26 13:40:11'),
(11, 'Kesehatan', 'Pekerja Swasta', 'Healthcare, pekerja swasta, layanan, kesehatan, primer, (puskesmas)', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"Budi Setiawan adalah seorang karyawan swasta berusia 45 tahun yang harus menyeimbangkan antara tuntutan pekerjaan dan kebutuhan untuk berobat ke puskesmas. Sebagai seorang kepala keluarga, ia memiliki tanggung jawab besar untuk menafkahi keluarganya, namun di sisi lain, ia juga perlu menjaga kesehatannya agar tetap produktif. Rutinitasnya seringkali terganggu oleh jadwal berobat yang tidak fleksibel dan waktu tunggu yang tidak pasti di puskesmas.\\n\\nFrustrasi terbesar Budi adalah ketidakpastian informasi mengenai antrian di puskesmas. Ia merasa cemas dan tidak nyaman karena tidak tahu kapan gilirannya akan tiba. Waktu tunggu yang lama membuatnya stres dan mengganggu konsentrasinya saat bekerja. Ia juga merasa khawatir jika harus meninggalkan pekerjaan terlalu lama karena takut ketinggalan informasi penting atau bahkan dimarahi atasan. Ketidakpastian ini membuatnya merasa tidak berdaya dan kehilangan kendali atas waktunya.\\n\\nBudi sangat berharap ada sistem yang dapat memberikan informasi antrian secara *real-time*, sehingga ia dapat mengatur waktunya dengan lebih baik. Ia membayangkan sebuah aplikasi yang mudah digunakan dan dapat diakses melalui *smartphone*-nya. Dengan begitu, ia dapat memantau status antrian dari mana saja dan datang ke puskesmas tepat waktu. Mental model Budi adalah seorang pekerja keras yang menghargai efisiensi dan transparansi. Ia percaya bahwa teknologi dapat membantu meningkatkan kualitas hidupnya dan mempermudah urusan sehari-hari.\",\"bullets\":[\"Menyeimbangkan pekerjaan dan kebutuhan berobat ke puskesmas dengan efisien.\",\"Ketidakpastian informasi mengenai status antrian di puskesmas, menyebabkan stres dan gangguan pekerjaan.\",\"Penguasaan teknologi menengah (Office\\/WA), namun kesulitan jika ada error teknis.\"],\"mixed\":\"Budi Setiawan, seorang karyawan swasta, membutuhkan sistem informasi antrian puskesmas yang *real-time* dan mudah digunakan agar dapat mengatur waktu berobatnya tanpa mengganggu pekerjaan.\",\"quote\":\"\\\"Saya cuma ingin tahu, ini antrian sudah sampai mana ya? Biar saya bisa atur waktu kerja juga.\\\"\",\"full_name\":\"Budi Setiawan\"},\"taxonomy\":{\"domain\":{\"key\":\"Healthcare\",\"label\":\"Kesehatan\"},\"detail\":\"Layanan Kesehatan Primer (Puskesmas)\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Mental Model\",\"description\":\"Menghargai efisiensi dan transparansi. Percaya bahwa teknologi dapat mempermudah urusan sehari-hari.\"},{\"name\":\"Affective\",\"title\":\"Frustrasi Utama\",\"description\":\"Merasa cemas dan tidak berdaya karena ketidakpastian informasi antrian. Khawatir akan gangguan pekerjaan dan potensi teguran atasan.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Tuntutan Pekerjaan\",\"description\":\"Tekanan untuk memenuhi target pekerjaan dan menjaga produktivitas, sementara juga harus mengurus kesehatan.\"}]}}}', 'learned', 4, '2026-01-26 13:51:10', '2026-01-26 13:51:10'),
(12, 'Pelayanan Kesehatan', 'Petugas Pendaftaran', 'Healthcare, petugas pendaftaran, pendaftaran, antrian, puskesmas', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"Nurhayati adalah seorang petugas pendaftaran di Puskesmas Sukamaju. Setiap hari, ia berhadapan langsung dengan pasien yang datang untuk berobat. Rutinitasnya meliputi mencatat data pasien, menentukan poli yang sesuai, dan memberikan nomor antrian. Ia terbiasa melakukan semua ini secara manual, menggunakan buku register dan lembar antrian fisik. Kesibukannya meningkat drastis di pagi hari ketika jumlah pasien membludak.\\n\\nTekanan terbesar Nurhayati adalah saat pasien datang berbondong-bondong di pagi hari. Ia merasa kewalahan karena harus melayani semuanya dengan cepat dan akurat. Antrian panjang membuat pasien tidak sabar dan seringkali komplain. Ia takut melakukan kesalahan dalam pencatatan data karena akan berdampak pada proses selanjutnya. Sistem yang lambat atau error membuatnya panik karena ia tidak terlalu paham cara mengatasinya.\\n\\nNurhayati sangat berharap ada sistem yang bisa membantunya mengatur pendaftaran dan antrian pasien dengan lebih efisien. Ia membayangkan sistem yang mudah digunakan, dengan tampilan yang jelas dan tidak membingungkan. Ia ingin sistem yang bisa mengurangi antrian panjang dan memberikan informasi yang akurat kepada pasien. Baginya, sistem yang baik adalah sistem yang bisa membuatnya bekerja lebih cepat, lebih akurat, dan lebih tenang.\",\"bullets\":[\"Ingin melayani pasien dengan cepat dan akurat, terutama saat jam sibuk.\",\"Merasa kewalahan dan panik saat sistem error atau antrian pasien membludak.\",\"Mampu menggunakan aplikasi perkantoran dasar dan WhatsApp, namun kurang familiar dengan troubleshooting teknis.\"],\"mixed\":\"Nurhayati, seorang petugas pendaftaran di Puskesmas Sukamaju, merasa kewalahan saat melayani pasien di pagi hari. Ia berharap ada sistem yang mudah digunakan untuk mengatur pendaftaran dan antrian, sehingga ia bisa bekerja lebih cepat, akurat, dan tenang.\",\"quote\":\"\\\"Aduh, kalau sudah ramai begini, saya jadi bingung sendiri. Takut salah catat, nanti dimarahi atasan.\\\"\",\"full_name\":\"Nurhayati\"},\"taxonomy\":{\"domain\":{\"key\":\"Healthcare\",\"label\":\"Pelayanan Kesehatan\"},\"detail\":\"Pendaftaran dan Antrian Puskesmas\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Mental Model: Praktis dan Prosedural\",\"description\":\"Nurhayati memiliki mental model yang praktis dan prosedural. Ia terbiasa mengikuti langkah-langkah yang sudah ditetapkan dan kurang nyaman dengan perubahan mendadak. Ia mengambil keputusan berdasarkan pengalaman dan arahan dari atasan.\"},{\"name\":\"Affective\",\"title\":\"Emosi: Kewalahan dan Takut\",\"description\":\"Nurhayati merasa kewalahan saat jumlah pasien membludak dan takut melakukan kesalahan yang bisa berdampak pada pekerjaannya. Ia juga merasa panik jika sistem yang digunakan mengalami error dan ia tidak tahu cara mengatasinya.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Konteks Pekerjaan: Puskesmas\",\"description\":\"Nurhayati bekerja di lingkungan puskesmas yang memiliki keterbatasan sumber daya dan tuntutan pelayanan yang tinggi. Ia harus berinteraksi dengan berbagai macam pasien dengan latar belakang yang berbeda-beda.\"}]}}}', 'learned', 4, '2026-01-26 14:02:54', '2026-01-26 14:02:54'),
(13, 'Kesehatan', 'Dokter Umum', 'healthcare, dokter umum, manajemen, antrian, pasien, puskesmas', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"dr. Andika Pratama adalah seorang dokter umum berusia 43 tahun yang bekerja di Puskesmas Sukamaju. Setiap hari, ia berdedikasi melayani pasien sesuai jadwal praktiknya. Rutinitasnya dipenuhi dengan pemeriksaan, konsultasi, dan penanganan berbagai keluhan kesehatan. Ia memiliki latar belakang pendidikan S1 Kedokteran dan tergolong mahir dalam menggunakan teknologi.\\n\\nTekanan terbesar yang dirasakan dr. Andika adalah antrian pasien yang seringkali tidak terkontrol, menyebabkan penumpukan dan ketidaknyamanan bagi pasien maupun dirinya sendiri. Ia merasa frustrasi ketika harus menghabiskan waktu berharga untuk mengelola antrian secara manual, padahal seharusnya waktu tersebut bisa dimaksimalkan untuk memberikan pelayanan yang lebih baik kepada pasien. Ia khawatir, penumpukan antrian ini dapat menurunkan kualitas pelayanan dan citra Puskesmas Sukamaju.\\n\\nDr. Andika sangat berharap adanya sistem yang dapat membantu mengatur alur pasien secara tertib dan efisien. Ia membayangkan sebuah sistem yang mampu memberikan informasi jadwal dokter yang akurat, memungkinkan pasien mendaftar secara online, dan memberikan nomor antrian yang jelas. Dengan sistem seperti itu, ia percaya bahwa waktu kerjanya akan lebih efektif, pasien akan merasa lebih nyaman, dan ia dapat fokus sepenuhnya pada memberikan pelayanan kesehatan yang optimal. Ia memiliki mental model yang praktis dan berorientasi pada solusi, serta terbuka terhadap pemanfaatan teknologi untuk meningkatkan efisiensi kerja.\",\"bullets\":[\"Meningkatkan efisiensi pelayanan dan mengurangi penumpukan antrian pasien.\",\"Antrian pasien yang tidak terkontrol dan penumpukan pasien di ruang tunggu.\",\"Mahir menggunakan teknologi dan sistem digital, serta memiliki pemahaman yang baik tentang alur pelayanan kesehatan di Puskesmas.\"],\"mixed\":\"dr. Andika Pratama, seorang dokter umum di Puskesmas Sukamaju, sangat membutuhkan sistem yang dapat mengelola antrian pasien secara efisien karena ia mahir teknologi dan frustrasi dengan penumpukan pasien yang mengganggu pelayanan.\",\"quote\":\"\\\"Saya capek kalau harus terus-terusan atur antrian manual. Kasihan pasien, kasihan juga saya. Pengennya sih ada sistem yang otomatis, jadi semua lebih tertib dan saya bisa fokus periksa pasien.\\\"\",\"full_name\":\"dr. Andika Pratama\"},\"taxonomy\":{\"domain\":{\"key\":\"healthcare\",\"label\":\"Kesehatan\"},\"detail\":\"Manajemen Antrian Pasien di Puskesmas\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Mental Model & Harapan\",\"description\":\"Dr. Andika memiliki mental model yang praktis dan berorientasi pada solusi. Ia melihat teknologi sebagai alat untuk meningkatkan efisiensi dan kualitas pelayanan. Ia berharap sistem antrian dapat memberikan informasi yang jelas dan akurat kepada pasien, serta membantu mengatur alur pasien secara tertib.\"},{\"name\":\"Affective\",\"title\":\"Frustrasi & Kekhawatiran\",\"description\":\"Dr. Andika merasa frustrasi dengan antrian pasien yang tidak terkontrol dan penumpukan pasien di ruang tunggu. Ia khawatir hal ini dapat menurunkan kualitas pelayanan dan citra Puskesmas Sukamaju. Ia juga merasa terbebani karena harus menghabiskan waktu berharga untuk mengelola antrian secara manual.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Kondisi Kerja & Sumber Daya\",\"description\":\"Dr. Andika bekerja di Puskesmas Sukamaju, yang mungkin memiliki keterbatasan sumber daya dan infrastruktur. Ia harus beradaptasi dengan kondisi kerja yang ada dan mencari cara untuk meningkatkan efisiensi pelayanan dengan sumber daya yang tersedia.\"}]}}}', 'learned', 4, '2026-01-26 14:16:21', '2026-01-26 14:16:21'),
(14, 'Kesehatan', 'Staf Monitoring Pelayanan', 'healthcare, staf monitoring pelayanan, monitoring, evaluasi, pelayanan, puskesmas', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"narative\":\"Rina Lestari adalah seorang staf monitoring pelayanan di Dinas Kesehatan Kabupaten, berusia 38 tahun dengan latar belakang pendidikan S2 Kesehatan Masyarakat. Setiap hari, Rina bertugas memantau dan mengevaluasi kinerja pelayanan di berbagai puskesmas di wilayahnya. Ia bertanggung jawab memastikan bahwa pelayanan kesehatan berjalan efektif dan efisien, serta sesuai dengan standar yang ditetapkan. Rina terbiasa menggunakan sistem digital dan aplikasi baru untuk mendukung pekerjaannya.\\n\\nFrustrasi terbesar Rina adalah kesulitan dalam mendapatkan data antrian dan pelayanan dari puskesmas secara cepat dan akurat. Ia seringkali harus menunggu laporan manual yang dikirimkan secara berkala, sehingga menghambat proses monitoring dan pengambilan keputusan. Rina merasa khawatir jika keterlambatan data ini dapat berdampak pada kualitas pelayanan kesehatan yang diberikan kepada masyarakat. Ia juga merasa tertekan karena harus bekerja dengan data yang kurang update, sehingga sulit untuk mengidentifikasi masalah dan memberikan rekomendasi perbaikan yang tepat waktu.\\n\\nRina sangat mengharapkan adanya sistem yang dapat menyediakan laporan pelayanan secara *real time* dari seluruh puskesmas. Ia membayangkan sebuah *dashboard* yang menampilkan data antrian, jumlah pasien yang dilayani, jenis pelayanan yang diberikan, dan indikator kinerja lainnya secara visual dan mudah dipahami. Dengan sistem seperti itu, Rina percaya bahwa ia dapat memantau kinerja pelayanan secara lebih efektif, mengidentifikasi masalah dengan cepat, dan memberikan rekomendasi perbaikan yang tepat sasaran. Ia memiliki mental model yang berorientasi pada data dan pengambilan keputusan berbasis bukti, serta terbuka terhadap pemanfaatan teknologi untuk meningkatkan efisiensi kerja.\",\"bullets\":[\"Mendapatkan data pelayanan puskesmas secara *real time* untuk monitoring yang efektif.\",\"Kesulitan mendapatkan data antrian dan pelayanan secara cepat dan akurat.\",\"Mahir menggunakan sistem digital dan aplikasi baru, serta memiliki pemahaman yang mendalam tentang pelayanan kesehatan masyarakat.\"],\"mixed\":\"Rina Lestari, staf monitoring pelayanan di Dinas Kesehatan Kabupaten, membutuhkan sistem yang menyediakan laporan pelayanan *real time* karena ia mahir teknologi dan frustrasi dengan keterlambatan data yang menghambat pekerjaannya.\",\"quote\":\"\\\"Saya butuh data yang *real time*! Gimana mau pantau kinerja puskesmas kalau laporannya telat terus?\\\"\",\"full_name\":\"Rina Lestari\"},\"taxonomy\":{\"domain\":{\"key\":\"healthcare\",\"label\":\"Kesehatan\"},\"detail\":\"Monitoring dan Evaluasi Pelayanan Puskesmas\",\"internal\":[{\"name\":\"Cognitive\",\"title\":\"Mental Model & Harapan\",\"description\":\"Rina memiliki mental model yang berorientasi pada data dan pengambilan keputusan berbasis bukti. Ia melihat teknologi sebagai alat untuk meningkatkan efisiensi dan efektivitas monitoring pelayanan kesehatan. Ia berharap sistem dapat menyediakan data yang *real time*, akurat, dan mudah dipahami.\"},{\"name\":\"Affective\",\"title\":\"Frustrasi & Kekhawatiran\",\"description\":\"Rina merasa frustrasi dengan keterlambatan data dan kesulitan dalam mendapatkan informasi yang akurat. Ia khawatir hal ini dapat berdampak pada kualitas pelayanan kesehatan yang diberikan kepada masyarakat. Ia juga merasa tertekan karena harus bekerja dengan data yang kurang update.\"}],\"external\":[{\"name\":\"Environment\",\"title\":\"Kondisi Kerja & Sumber Daya\",\"description\":\"Rina bekerja di Dinas Kesehatan Kabupaten, yang memiliki tanggung jawab untuk memantau dan mengevaluasi kinerja pelayanan kesehatan di seluruh wilayahnya. Ia harus berkoordinasi dengan berbagai puskesmas dan pihak terkait untuk mendapatkan data dan informasi yang dibutuhkan.\"}]}}}', 'learned', 4, '2026-01-26 14:54:43', '2026-01-26 14:54:43'),
(15, 'Perpustakaan', 'Pengelola Perpustakaan', 'library, pengelola perpustakaan, mata lelah cek buku besar, sering dimarahi kalau buku hilang, capek menulis ulang data, teknologi baru malah bikin ribet, salah pencet data hilang, dianggap gaptek, ingin dihargai warga, ingin perpustakaan rapi, ingin kerja lebih santai, menjaga buku tetap aman, melayani peminjam dengan cepat, pulang tepat waktu, pengelola', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya percaya ketelitian manual adalah kunci, tapi fisik saya mulai lelah. Saya butuh alat yang membantu, bukan menggantikan saya sepenuhnya.\",\"goals\":[\"Menjaga buku tetap aman\",\"Melayani peminjam dengan cepat\",\"Pulang tepat waktu\"]},\"affective_empathy\":{\"pain_points\":[\"Mata lelah cek buku besar\",\"Sering dimarahi kalau buku hilang\",\"Capek menulis ulang data\"],\"fears\":[\"Teknologi baru malah bikin ribet\",\"Salah pencet data hilang\",\"Dianggap gaptek\"],\"motivations\":[\"Ingin dihargai warga\",\"Ingin perpustakaan rapi\",\"Ingin kerja lebih santai\"]}},\"narative\":\"Pak Slamet (52 tahun) adalah penjaga perpustakaan yang dedikatif namun mulai kewalahan dengan beban administrasi manual. Ia bangga dengan pekerjaannya tetapi cemas akan perubahan teknologi yang terlalu drastis.\",\"quote\":\"Kalau bisa otomatis, kenapa harus tulis tangan? Tapi jangan yang ribet ya mas.\",\"full_name\":\"Slamet Riyadi\",\"demographics\":{\"age\":52,\"occupation\":\"Kepala Perpustakaan Desa\",\"education\":\"SMA\",\"marital_status\":\"Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"library\",\"label\":\"Perpustakaan\"},\"detail\":\"Pengelola perpustakaan desa manual yang ingin beralih digital.\"}}}', 'learned', 5, '2026-01-28 14:14:54', '2026-01-28 14:14:54'),
(16, 'Perpustakaan', 'Pengelola Perpustakaan', 'library, pengelola perpustakaan, mata lelah cek buku besar, sering dimarahi kalau buku hilang, capek menulis ulang data, teknologi baru malah bikin ribet, salah pencet data hilang, dianggap gaptek, ingin dihargai warga, ingin perpustakaan rapi, ingin kerja lebih santai, menjaga buku tetap aman, melayani peminjam dengan cepat, pulang tepat waktu, pengelola', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya percaya ketelitian manual adalah kunci, tapi fisik saya mulai lelah. Saya butuh alat yang membantu, bukan menggantikan saya sepenuhnya.\",\"goals\":[\"Menjaga buku tetap aman\",\"Melayani peminjam dengan cepat\",\"Pulang tepat waktu\"]},\"affective_empathy\":{\"pain_points\":[\"Mata lelah cek buku besar\",\"Sering dimarahi kalau buku hilang\",\"Capek menulis ulang data\"],\"fears\":[\"Teknologi baru malah bikin ribet\",\"Salah pencet data hilang\",\"Dianggap gaptek\"],\"motivations\":[\"Ingin dihargai warga\",\"Ingin perpustakaan rapi\",\"Ingin kerja lebih santai\"]}},\"narative\":\"Pak Slamet (52 tahun) adalah penjaga perpustakaan yang dedikatif namun mulai kewalahan dengan beban administrasi manual. Ia bangga dengan pekerjaannya tetapi cemas akan perubahan teknologi yang terlalu drastis.\",\"quote\":\"Kalau bisa otomatis, kenapa harus tulis tangan? Tapi jangan yang ribet ya mas.\",\"full_name\":\"Slamet Riyadi\",\"demographics\":{\"age\":52,\"occupation\":\"Kepala Perpustakaan Desa\",\"education\":\"SMA\",\"marital_status\":\"Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"library\",\"label\":\"Perpustakaan\"},\"detail\":\"Pengelola perpustakaan desa manual yang ingin beralih digital.\"}}}', 'learned', 9, '2026-01-28 14:41:17', '2026-01-28 14:41:17'),
(17, 'Perpustakaan', 'Pengelola Perpustakaan', 'library, pengelola perpustakaan, mata lelah cek buku besar, sering dimarahi kalau buku hilang, capek menulis ulang data, teknologi baru malah bikin ribet, salah pencet data hilang, dianggap gaptek, ingin dihargai warga, ingin perpustakaan rapi, ingin kerja lebih santai, menjaga buku tetap aman, melayani peminjam dengan cepat, pulang tepat waktu, pengelola', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya percaya ketelitian manual adalah kunci, tapi fisik saya mulai lelah. Saya butuh alat yang membantu, bukan menggantikan saya sepenuhnya.\",\"goals\":[\"Menjaga buku tetap aman\",\"Melayani peminjam dengan cepat\",\"Pulang tepat waktu\"]},\"affective_empathy\":{\"pain_points\":[\"Mata lelah cek buku besar\",\"Sering dimarahi kalau buku hilang\",\"Capek menulis ulang data\"],\"fears\":[\"Teknologi baru malah bikin ribet\",\"Salah pencet data hilang\",\"Dianggap gaptek\"],\"motivations\":[\"Ingin dihargai warga\",\"Ingin perpustakaan rapi\",\"Ingin kerja lebih santai\"]}},\"narative\":\"Pak Slamet (52 tahun) adalah penjaga perpustakaan yang dedikatif namun mulai kewalahan dengan beban administrasi manual. Ia bangga dengan pekerjaannya tetapi cemas akan perubahan teknologi yang terlalu drastis.\",\"quote\":\"Kalau bisa otomatis, kenapa harus tulis tangan? Tapi jangan yang ribet ya mas.\",\"full_name\":\"Slamet Riyadi\",\"demographics\":{\"age\":52,\"occupation\":\"Kepala Perpustakaan Desa\",\"education\":\"SMA\",\"marital_status\":\"Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"library\",\"label\":\"Perpustakaan\"},\"detail\":\"Pengelola perpustakaan desa manual yang ingin beralih digital.\"}}}', 'learned', 9, '2026-01-28 14:45:04', '2026-01-28 14:45:04'),
(18, 'Perpustakaan', 'Pengelola Perpustakaan', 'library, pengelola perpustakaan, mata lelah cek buku besar, sering dimarahi kalau buku hilang, capek menulis ulang data, teknologi baru malah bikin ribet, salah pencet data hilang, dianggap gaptek, ingin dihargai warga, ingin perpustakaan rapi, ingin kerja lebih santai, menjaga buku tetap aman, melayani peminjam dengan cepat, pulang tepat waktu, pengelola', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya percaya ketelitian manual adalah kunci, tapi fisik saya mulai lelah. Saya butuh alat yang membantu, bukan menggantikan saya sepenuhnya.\",\"goals\":[\"Menjaga buku tetap aman\",\"Melayani peminjam dengan cepat\",\"Pulang tepat waktu\"]},\"affective_empathy\":{\"pain_points\":[\"Mata lelah cek buku besar\",\"Sering dimarahi kalau buku hilang\",\"Capek menulis ulang data\"],\"fears\":[\"Teknologi baru malah bikin ribet\",\"Salah pencet data hilang\",\"Dianggap gaptek\"],\"motivations\":[\"Ingin dihargai warga\",\"Ingin perpustakaan rapi\",\"Ingin kerja lebih santai\"]}},\"narative\":\"Pak Slamet (52 tahun) adalah penjaga perpustakaan yang dedikatif namun mulai kewalahan dengan beban administrasi manual. Ia bangga dengan pekerjaannya tetapi cemas akan perubahan teknologi yang terlalu drastis.\",\"quote\":\"Kalau bisa otomatis, kenapa harus tulis tangan? Tapi jangan yang ribet ya mas.\",\"full_name\":\"Slamet Riyadi\",\"demographics\":{\"age\":52,\"occupation\":\"Kepala Perpustakaan Desa\",\"education\":\"SMA\",\"marital_status\":\"Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"library\",\"label\":\"Perpustakaan\"},\"detail\":\"Pengelola perpustakaan desa manual yang ingin beralih digital.\"}}}', 'learned', 9, '2026-01-28 15:01:11', '2026-01-28 15:01:11'),
(19, 'Perpustakaan', 'Pengelola Perpustakaan', 'library, pengelola perpustakaan, mata lelah cek buku besar, sering dimarahi kalau buku hilang, capek menulis ulang data, teknologi baru malah bikin ribet, salah pencet data hilang, dianggap gaptek, ingin dihargai warga, ingin perpustakaan rapi, ingin kerja lebih santai, menjaga buku tetap aman, melayani peminjam dengan cepat, pulang tepat waktu, pengelola', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya percaya ketelitian manual adalah kunci, tapi fisik saya mulai lelah. Saya butuh alat yang membantu, bukan menggantikan saya sepenuhnya.\",\"goals\":[\"Menjaga buku tetap aman\",\"Melayani peminjam dengan cepat\",\"Pulang tepat waktu\"]},\"affective_empathy\":{\"pain_points\":[\"Mata lelah cek buku besar\",\"Sering dimarahi kalau buku hilang\",\"Capek menulis ulang data\"],\"fears\":[\"Teknologi baru malah bikin ribet\",\"Salah pencet data hilang\",\"Dianggap gaptek\"],\"motivations\":[\"Ingin dihargai warga\",\"Ingin perpustakaan rapi\",\"Ingin kerja lebih santai\"]}},\"narative\":\"Pak Slamet (52 tahun) adalah penjaga perpustakaan yang dedikatif namun mulai kewalahan dengan beban administrasi manual. Ia bangga dengan pekerjaannya tetapi cemas akan perubahan teknologi yang terlalu drastis.\",\"quote\":\"Kalau bisa otomatis, kenapa harus tulis tangan? Tapi jangan yang ribet ya mas.\",\"full_name\":\"Slamet Riyadi\",\"demographics\":{\"age\":52,\"occupation\":\"Kepala Perpustakaan Desa\",\"education\":\"SMA\",\"marital_status\":\"Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"library\",\"label\":\"Perpustakaan\"},\"detail\":\"Pengelola perpustakaan desa manual yang ingin beralih digital.\"}}}', 'learned', 9, '2026-01-28 15:06:50', '2026-01-28 15:06:50');
INSERT INTO `rag_personas` (`id`, `domain`, `role`, `tags`, `content`, `source_type`, `rating`, `created_at`, `updated_at`) VALUES
(20, 'Perpustakaan', 'Pengelola Perpustakaan', 'library, pengelola perpustakaan, mata lelah cek buku besar, sering dimarahi kalau buku hilang, capek menulis ulang data, teknologi baru malah bikin ribet, salah pencet data hilang, dianggap gaptek, ingin dihargai warga, ingin perpustakaan rapi, ingin kerja lebih santai, menjaga buku tetap aman, melayani peminjam dengan cepat, pulang tepat waktu, pengelola', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya percaya ketelitian manual adalah kunci, tapi fisik saya mulai lelah. Saya butuh alat yang membantu, bukan menggantikan saya sepenuhnya.\",\"goals\":[\"Menjaga buku tetap aman\",\"Melayani peminjam dengan cepat\",\"Pulang tepat waktu\"]},\"affective_empathy\":{\"pain_points\":[\"Mata lelah cek buku besar\",\"Sering dimarahi kalau buku hilang\",\"Capek menulis ulang data\"],\"fears\":[\"Teknologi baru malah bikin ribet\",\"Salah pencet data hilang\",\"Dianggap gaptek\"],\"motivations\":[\"Ingin dihargai warga\",\"Ingin perpustakaan rapi\",\"Ingin kerja lebih santai\"]}},\"narative\":\"Pak Slamet (52 tahun) adalah penjaga perpustakaan yang dedikatif namun mulai kewalahan dengan beban administrasi manual. Ia bangga dengan pekerjaannya tetapi cemas akan perubahan teknologi yang terlalu drastis.\",\"quote\":\"Kalau bisa otomatis, kenapa harus tulis tangan? Tapi jangan yang ribet ya mas.\",\"full_name\":\"Slamet Riyadi\",\"demographics\":{\"age\":52,\"occupation\":\"Kepala Perpustakaan Desa\",\"education\":\"SMA\",\"marital_status\":\"Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"library\",\"label\":\"Perpustakaan\"},\"detail\":\"Pengelola perpustakaan desa manual yang ingin beralih digital.\"}}}', 'learned', 9, '2026-01-28 15:10:14', '2026-01-28 15:10:14'),
(21, 'Perpustakaan', 'Pengelola Perpustakaan', 'library, pengelola perpustakaan, mata lelah cek buku besar, sering dimarahi kalau buku hilang, capek menulis ulang data, teknologi baru malah bikin ribet, salah pencet data hilang, dianggap gaptek, ingin dihargai warga, ingin perpustakaan rapi, ingin kerja lebih santai, menjaga buku tetap aman, melayani peminjam dengan cepat, pulang tepat waktu, pengelola', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya percaya ketelitian manual adalah kunci, tapi fisik saya mulai lelah. Saya butuh alat yang membantu, bukan menggantikan saya sepenuhnya.\",\"goals\":[\"Menjaga buku tetap aman\",\"Melayani peminjam dengan cepat\",\"Pulang tepat waktu\"]},\"affective_empathy\":{\"pain_points\":[\"Mata lelah cek buku besar\",\"Sering dimarahi kalau buku hilang\",\"Capek menulis ulang data\"],\"fears\":[\"Teknologi baru malah bikin ribet\",\"Salah pencet data hilang\",\"Dianggap gaptek\"],\"motivations\":[\"Ingin dihargai warga\",\"Ingin perpustakaan rapi\",\"Ingin kerja lebih santai\"]}},\"narative\":\"Pak Slamet (52 tahun) adalah penjaga perpustakaan yang dedikatif namun mulai kewalahan dengan beban administrasi manual. Ia bangga dengan pekerjaannya tetapi cemas akan perubahan teknologi yang terlalu drastis.\",\"quote\":\"Kalau bisa otomatis, kenapa harus tulis tangan? Tapi jangan yang ribet ya mas.\",\"full_name\":\"Slamet Riyadi\",\"demographics\":{\"age\":52,\"occupation\":\"Kepala Perpustakaan Desa\",\"education\":\"SMA\",\"marital_status\":\"Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"library\",\"label\":\"Perpustakaan\"},\"detail\":\"Pengelola perpustakaan desa manual yang ingin beralih digital.\"}}}', 'learned', 9, '2026-01-28 15:14:48', '2026-01-28 15:14:48'),
(22, 'Pendidikan', 'Siswa', 'education, siswa, pencarian manual lama, stok buku tidak jelas, antrian panjang, kehabisan buku penting, nilai turun karena kurang referensi, sistem down saat butuh, ingin jadi juara kelas, ingin kemudahan akses, ingin sistem modern, mendapatkan buku dengan cepat, nilai akademik bagus, akses referensi luas, yang', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya sangat menghargai efisiensi waktu. Saya percaya teknologi harus memudahkan akses informasi, bukan menghambatnya.\",\"goals\":[\"Mendapatkan buku dengan cepat\",\"Nilai akademik bagus\",\"Akses referensi luas\"]},\"affective_empathy\":{\"pain_points\":[\"Pencarian manual lama\",\"Stok buku tidak jelas\",\"Antrian panjang\"],\"fears\":[\"Kehabisan buku penting\",\"Nilai turun karena kurang referensi\",\"Sistem down saat butuh\"],\"motivations\":[\"Ingin jadi juara kelas\",\"Ingin kemudahan akses\",\"Ingin sistem modern\"]}},\"narative\":\"Andi (18 tahun) adalah siswa berprestasi yang sangat sibuk. Ia frustrasi dengan sistem perpustakaan lama yang lambat dan sering membuatnya kehabisan buku referensi penting.\",\"quote\":\"Saya butuh buku sekarang, bukan besok. Kenapa tidak bisa pesan lewat HP saja?\",\"full_name\":\"Andi Pratama\",\"demographics\":{\"age\":18,\"occupation\":\"Siswa SMA\",\"education\":\"SMA\",\"marital_status\":\"Belum Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"education\",\"label\":\"Pendidikan\"},\"detail\":\"Siswa SMA yang digital native dan butuh kecepatan akses.\"}}}', 'learned', 9, '2026-01-28 15:19:40', '2026-01-28 15:19:40'),
(23, 'Pendidikan', 'Siswa', 'education, siswa, pencarian manual lama, stok buku tidak jelas, antrian panjang, kehabisan buku penting, nilai turun karena kurang referensi, sistem down saat butuh, ingin jadi juara kelas, ingin kemudahan akses, ingin sistem modern, mendapatkan buku dengan cepat, nilai akademik bagus, akses referensi luas, yang', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya sangat menghargai efisiensi waktu. Saya percaya teknologi harus memudahkan akses informasi, bukan menghambatnya.\",\"goals\":[\"Mendapatkan buku dengan cepat\",\"Nilai akademik bagus\",\"Akses referensi luas\"]},\"affective_empathy\":{\"pain_points\":[\"Pencarian manual lama\",\"Stok buku tidak jelas\",\"Antrian panjang\"],\"fears\":[\"Kehabisan buku penting\",\"Nilai turun karena kurang referensi\",\"Sistem down saat butuh\"],\"motivations\":[\"Ingin jadi juara kelas\",\"Ingin kemudahan akses\",\"Ingin sistem modern\"]}},\"narative\":\"Andi (18 tahun) adalah siswa berprestasi yang sangat sibuk. Ia frustrasi dengan sistem perpustakaan lama yang lambat dan sering membuatnya kehabisan buku referensi penting.\",\"quote\":\"Saya butuh buku sekarang, bukan besok. Kenapa tidak bisa pesan lewat HP saja?\",\"full_name\":\"Andi Pratama\",\"demographics\":{\"age\":18,\"occupation\":\"Siswa SMA\",\"education\":\"SMA\",\"marital_status\":\"Belum Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"education\",\"label\":\"Pendidikan\"},\"detail\":\"Siswa SMA yang digital native dan butuh kecepatan akses.\"}}}', 'learned', 9, '2026-01-28 15:32:56', '2026-01-28 15:32:56'),
(24, 'Pendidikan', 'Siswa', 'education, siswa, pencarian manual lama, stok buku tidak jelas, antrian panjang, kehabisan buku penting, nilai turun karena kurang referensi, sistem down saat butuh, ingin jadi juara kelas, ingin kemudahan akses, ingin sistem modern, mendapatkan buku dengan cepat, nilai akademik bagus, akses referensi luas, yang', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya sangat menghargai efisiensi waktu. Saya percaya teknologi harus memudahkan akses informasi, bukan menghambatnya.\",\"goals\":[\"Mendapatkan buku dengan cepat\",\"Nilai akademik bagus\",\"Akses referensi luas\"]},\"affective_empathy\":{\"pain_points\":[\"Pencarian manual lama\",\"Stok buku tidak jelas\",\"Antrian panjang\"],\"fears\":[\"Kehabisan buku penting\",\"Nilai turun karena kurang referensi\",\"Sistem down saat butuh\"],\"motivations\":[\"Ingin jadi juara kelas\",\"Ingin kemudahan akses\",\"Ingin sistem modern\"]}},\"narative\":\"Andi (18 tahun) adalah siswa berprestasi yang sangat sibuk. Ia frustrasi dengan sistem perpustakaan lama yang lambat dan sering membuatnya kehabisan buku referensi penting.\",\"quote\":\"Saya butuh buku sekarang, bukan besok. Kenapa tidak bisa pesan lewat HP saja?\",\"full_name\":\"Andi Pratama\",\"demographics\":{\"age\":18,\"occupation\":\"Siswa SMA\",\"education\":\"SMA\",\"marital_status\":\"Belum Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"education\",\"label\":\"Pendidikan\"},\"detail\":\"Siswa SMA yang digital native dan butuh kecepatan akses.\"}}}', 'learned', 9, '2026-01-28 15:34:35', '2026-01-28 15:34:35'),
(25, 'Pendidikan', 'Siswa', 'education, siswa, pencarian manual lama, stok buku tidak jelas, antrian panjang, kehabisan buku penting, nilai turun karena kurang referensi, sistem down saat butuh, ingin jadi juara kelas, ingin kemudahan akses, ingin sistem modern, mendapatkan buku dengan cepat, nilai akademik bagus, akses referensi luas, yang', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya sangat menghargai efisiensi waktu. Saya percaya teknologi harus memudahkan akses informasi, bukan menghambatnya.\",\"goals\":[\"Mendapatkan buku dengan cepat\",\"Nilai akademik bagus\",\"Akses referensi luas\"]},\"affective_empathy\":{\"pain_points\":[\"Pencarian manual lama\",\"Stok buku tidak jelas\",\"Antrian panjang\"],\"fears\":[\"Kehabisan buku penting\",\"Nilai turun karena kurang referensi\",\"Sistem down saat butuh\"],\"motivations\":[\"Ingin jadi juara kelas\",\"Ingin kemudahan akses\",\"Ingin sistem modern\"]}},\"narative\":\"Andi (18 tahun) adalah siswa berprestasi yang sangat sibuk. Ia frustrasi dengan sistem perpustakaan lama yang lambat dan sering membuatnya kehabisan buku referensi penting.\",\"quote\":\"Saya butuh buku sekarang, bukan besok. Kenapa tidak bisa pesan lewat HP saja?\",\"full_name\":\"Andi Pratama\",\"demographics\":{\"age\":18,\"occupation\":\"Siswa SMA\",\"education\":\"SMA\",\"marital_status\":\"Belum Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"education\",\"label\":\"Pendidikan\"},\"detail\":\"Siswa SMA yang digital native dan butuh kecepatan akses.\"}}}', 'learned', 9, '2026-01-28 15:36:08', '2026-01-28 15:36:08'),
(26, 'Pendidikan', 'Dwi Lestari', 'education, dwi lestari, meningkatkan kualitas pendidikan di desa, meningkatkan minat baca di desa-desa, memudahkan pemantauan program literasi, staf, dinas, pendidikan, yang, bertanggung, jawab, atas, program, literasi, desa.', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Data literasi yang akurat dan mudah diakses adalah kunci keberhasilan program. Sistem digital harus mempermudah, bukan mempersulit, pengumpulan dan pelaporan data.\",\"goals\":[\"Meningkatkan minat baca di desa-desa\",\"Memudahkan pemantauan program literasi\",\"Mendapatkan data laporan literasi yang akurat dan tepat waktu\"]},\"affective_empathy\":{\"pain_points\":[\"Sulit mengumpulkan data manual dari berbagai perpustakaan desa\",\"Laporan yang tidak seragam dan sering terlambat\",\"Kurangnya visibilitas terhadap dampak program literasi\"],\"fears\":[\"Sistem baru malah menambah beban kerja\",\"Data yang tidak akurat atau hilang karena kesalahan teknis\",\"Program literasi tidak berjalan efektif karena kurangnya data\"],\"motivations\":[\"Meningkatkan kualitas pendidikan di desa\",\"Memudahkan akses informasi bagi masyarakat desa\",\"Mendapatkan pengakuan atas keberhasilan program literasi\"]}},\"narative\":\"Dwi Lestari, seorang staf pembinaan literasi berusia 34 tahun, memiliki semangat tinggi untuk meningkatkan minat baca di desa-desa. Ia merasa frustrasi dengan proses pengumpulan data manual yang rumit dan tidak efisien. Dwi berharap sistem informasi perpustakaan desa digital dapat memberikan laporan literasi yang akurat dan tepat waktu, sehingga ia dapat memantau program literasi dengan lebih efektif dan meningkatkan kualitas pendidikan di desa.\",\"quote\":\"Saya ingin data literasi yang mudah diakses, supaya program bisa jalan lebih baik dan tepat sasaran.\",\"full_name\":\"Dwi Lestari\",\"demographics\":{\"age\":34,\"occupation\":\"Staf Pembinaan Literasi\",\"education\":\"S1 Pendidikan\"}},\"taxonomy\":{\"domain\":{\"key\":\"education\",\"label\":\"Pendidikan\"},\"detail\":\"Staf dinas pendidikan yang bertanggung jawab atas program literasi desa.\"}}}', 'learned', 8, '2026-01-28 15:38:56', '2026-01-28 15:38:56'),
(27, 'Pendidikan', 'Siswa', 'education, siswa, pencarian manual lama, stok buku tidak jelas, antrian panjang, kehabisan buku penting, nilai turun karena kurang referensi, sistem down saat butuh, ingin jadi juara kelas, ingin kemudahan akses, ingin sistem modern, mendapatkan buku dengan cepat, nilai akademik bagus, akses referensi luas, yang', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Saya sangat menghargai efisiensi waktu. Saya percaya teknologi harus memudahkan akses informasi, bukan menghambatnya.\",\"goals\":[\"Mendapatkan buku dengan cepat\",\"Nilai akademik bagus\",\"Akses referensi luas\"]},\"affective_empathy\":{\"pain_points\":[\"Pencarian manual lama\",\"Stok buku tidak jelas\",\"Antrian panjang\"],\"fears\":[\"Kehabisan buku penting\",\"Nilai turun karena kurang referensi\",\"Sistem down saat butuh\"],\"motivations\":[\"Ingin jadi juara kelas\",\"Ingin kemudahan akses\",\"Ingin sistem modern\"]}},\"narative\":\"Andi (18 tahun) adalah siswa berprestasi yang sangat sibuk. Ia frustrasi dengan sistem perpustakaan lama yang lambat dan sering membuatnya kehabisan buku referensi penting.\",\"quote\":\"Saya butuh buku sekarang, bukan besok. Kenapa tidak bisa pesan lewat HP saja?\",\"full_name\":\"Pak Slamet Riyadi\",\"demographics\":{\"age\":19,\"occupation\":\"Siswa\",\"education\":\"SMA\",\"marital_status\":\"Belum Menikah\"}},\"taxonomy\":{\"domain\":{\"key\":\"education\",\"label\":\"Pendidikan\"},\"detail\":\"Siswa SMA yang digital native dan butuh kecepatan akses.\"}}}', 'learned', 9, '2026-01-28 15:42:02', '2026-01-28 15:42:02'),
(28, 'Pendidikan', 'Dwi Lestari', 'education, dwi lestari, staf, dinas, pendidikan, yang, membutuhkan, data, literasi, akurat, mudah, diakses, untuk, mendukung, program', '{\"json_schema\":{\"language\":\"Indonesia\",\"result\":{\"scientific_struct\":{\"cognitive_empathy\":{\"mental_model\":\"Data yang akurat dan mudah diakses adalah kunci keberhasilan program literasi. Sistem yang baik harus memberikan informasi yang saya butuhkan tanpa membuang waktu.\",\"goals\":[\"Mendapatkan data pengunjung dan peminjaman buku secara rutin dan mudah.\",\"Memantau efektivitas program literasi di desa-desa.\",\"Membuat laporan literasi yang komprehensif dan akurat.\"]},\"affective_empathy\":{\"pain_points\":[\"Proses pengumpulan data manual yang memakan waktu dan rentan kesalahan.\",\"Kurangnya visibilitas terhadap tren literasi di tingkat desa.\",\"Kesulitan dalam menyusun laporan yang akurat dan tepat waktu.\"],\"fears\":[\"Data yang tidak akurat dapat menghambat pengambilan keputusan yang tepat.\",\"Program literasi tidak berjalan efektif karena kurangnya pemantauan.\",\"Reputasi Dinas Pendidikan terpengaruh karena laporan yang tidak memadai.\"],\"motivations\":[\"Meningkatkan minat baca dan literasi di masyarakat desa.\",\"Memudahkan akses informasi dan sumber belajar bagi masyarakat.\",\"Mendukung program pemerintah dalam meningkatkan kualitas pendidikan.\"]}},\"narative\":\"Dwi Lestari, seorang staf pembinaan literasi berusia 34 tahun di Dinas Pendidikan Kabupaten, memiliki semangat tinggi untuk meningkatkan minat baca di desa-desa. Ia merasa frustrasi dengan proses pengumpulan data manual yang lambat dan tidak efisien. Dwi berharap sistem informasi perpustakaan desa digital dapat membantunya mendapatkan data yang akurat dan tepat waktu, sehingga ia dapat memantau efektivitas program literasi dan membuat laporan yang komprehensif untuk mendukung pengambilan keputusan yang lebih baik.\",\"quote\":\"Saya ingin melihat data literasi desa secara *real-time*, bukan hanya laporan bulanan yang terlambat.\",\"full_name\":\"Dwi Lestari\",\"demographics\":{\"age\":34,\"occupation\":\"Staf Pembinaan Literasi\",\"education\":\"S1 Pendidikan\"}},\"taxonomy\":{\"domain\":{\"key\":\"education\",\"label\":\"Pendidikan\"},\"detail\":\"Staf dinas pendidikan yang membutuhkan data literasi yang akurat dan mudah diakses untuk mendukung program literasi di desa.\"}}}', 'learned', 8, '2026-01-28 15:49:00', '2026-01-28 15:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `stakeholders`
--

CREATE TABLE `stakeholders` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `ticket_id` bigint UNSIGNED DEFAULT NULL,
  `role_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `daily_routine` text COLLATE utf8mb4_unicode_ci,
  `current_constraints` text COLLATE utf8mb4_unicode_ci,
  `future_expectations` text COLLATE utf8mb4_unicode_ci,
  `tech_literacy` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stakeholders`
--

INSERT INTO `stakeholders` (`id`, `user_id`, `project_id`, `ticket_id`, `role_label`, `daily_routine`, `current_constraints`, `future_expectations`, `tech_literacy`, `created_at`, `updated_at`) VALUES
(1, 21, 1, 1, 'Pak Slamet Riyadi', NULL, NULL, NULL, NULL, '2026-01-28 13:17:54', '2026-01-28 13:17:54'),
(2, 21, 2, 5, 'Siswa', 'Saya siswa yang sering mencari buku pelajaran dan referensi tambahan.', 'Saya merasa pencarian buku manual memakan waktu lama.', 'Saya ingin bisa mencari dan memesan buku melalui aplikasi.', 'High (Mahir) - Terbiasa dengan sistem digital/aplikasi baru', '2026-01-28 13:23:02', '2026-01-28 15:32:56'),
(3, 22, 1, 2, 'Rina Putri', NULL, NULL, NULL, NULL, '2026-01-28 14:37:09', '2026-01-28 14:37:09'),
(4, 23, 1, 3, 'Budi Santoso', NULL, NULL, NULL, NULL, '2026-01-28 14:49:34', '2026-01-28 14:49:34'),
(7, 24, 1, 4, 'Dwi Lestari', 'Saya memantau program literasi dan pemanfaatan perpustakaan desa.', 'Saya kesulitan mendapatkan data pengunjung dan peminjaman buku secara rutin.', 'Saya ingin sistem yang menyediakan laporan literasi secara digital.', 'High (Mahir) - Terbiasa dengan sistem digital/aplikasi baru', '2026-01-28 15:48:29', '2026-01-28 15:48:29');

-- --------------------------------------------------------

--
-- Table structure for table `stakeholder_summaries`
--

CREATE TABLE `stakeholder_summaries` (
  `id` bigint UNSIGNED NOT NULL,
  `stakeholder_id` bigint UNSIGNED NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_conversations`
--

CREATE TABLE `support_conversations` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `admin_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('open','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_messages`
--

CREATE TABLE `support_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `support_conversation_id` bigint UNSIGNED NOT NULL,
  `sender_id` bigint UNSIGNED DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_uses` int NOT NULL DEFAULT '1',
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `goal` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `project_id`, `code`, `label`, `max_uses`, `start_time`, `end_time`, `expires_at`, `goal`, `created_at`, `updated_at`) VALUES
(1, 1, 'TKT-QRKJXBRNNL', 'Pak Slamet Riyadi', 1, '2026-01-28 13:06:00', '2026-01-29 13:06:00', '2026-01-29 13:06:00', 'Memahami alur pengelolaan perpustakaan saat ini\r\nMengidentifikasi kesulitan pencatatan manual\r\nMenentukan kebutuhan sistem yang sederhana\r\nMenilai kesiapan penggunaan sistem digital', '2026-01-28 13:07:09', '2026-01-28 13:07:09'),
(2, 1, 'TKT-C5OJTVGBVP', 'Rina Putri', 1, '2026-01-28 13:08:00', '2026-01-29 13:08:00', '2026-01-29 13:08:00', 'Mengetahui kebiasaan siswa dalam mencari buku\r\nMengidentifikasi kebutuhan akses digital\r\nMenentukan fitur pencarian buku\r\nMenilai kenyamanan antarmuka pengguna', '2026-01-28 13:09:04', '2026-01-28 13:09:04'),
(3, 1, 'TKT-NXOKEMLWCW', 'Budi Santoso', 1, '2026-01-28 13:09:00', '2026-01-29 13:09:00', '2026-01-29 13:09:00', 'Mengetahui minat baca masyarakat dewasa\r\nMengidentifikasi hambatan penggunaan perpustakaan\r\nMenentukan kebutuhan informasi buku\r\nMenilai kemudahan penggunaan sistem', '2026-01-28 13:11:07', '2026-01-28 13:11:07'),
(4, 1, 'TKT-ZGARZPXE7C', 'Dwi Lestari', 1, '2026-01-28 13:12:00', '2026-01-29 13:12:00', '2026-01-29 13:12:00', 'Mengetahui data pemanfaatan perpustakaan desa\r\nMengidentifikasi kebutuhan laporan literasi\r\nMenentukan indikator minat baca\r\nMenilai kesiapan integrasi data', '2026-01-28 13:12:14', '2026-01-28 13:12:14'),
(5, 2, 'TICKET-PERPUS', 'Kepala Perpustakaan', 1, NULL, NULL, NULL, 'Memahami alur peminjaman buku manual saat ini', '2026-01-28 13:23:02', '2026-01-28 13:23:02');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_users`
--

CREATE TABLE `ticket_users` (
  `id` bigint UNSIGNED NOT NULL,
  `ticket_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ticket_users`
--

INSERT INTO `ticket_users` (`id`, `ticket_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 21, '2026-01-28 13:07:09', '2026-01-28 13:07:09'),
(2, 2, 22, '2026-01-28 13:09:04', '2026-01-28 13:09:04'),
(3, 3, 23, '2026-01-28 13:11:07', '2026-01-28 13:11:07'),
(4, 4, 24, '2026-01-28 13:12:14', '2026-01-28 13:12:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','stakeholder') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'stakeholder',
  `institution` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `education` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_seen_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `avatar`, `password`, `role`, `institution`, `position`, `date_of_birth`, `education`, `remember_token`, `created_at`, `updated_at`, `last_seen_at`) VALUES
(2, 'Admin Utama', 'admin@example.com', 'avatars/z9oPHf3tKT2qlNf86lU1sxBqdvzru83eY3wE53CC.png', '$2y$12$XQ715yz85P6CJqRq8ZdksehLQKgtfJY64rbppL1puvEYkJONi/Ki6', 'admin', NULL, NULL, NULL, NULL, NULL, '2026-01-16 05:15:31', '2026-01-21 09:37:50', NULL),
(3, 'Stakeholder Test', 'stakeholder@example.com', 'avatars/UD49vbeZSxbqE1qPGeYsV5Qi8GwdTMoVP3qkBk4n.jpg', '$2y$12$qLL2NLIU5/96e239yXlMmuhwcPJHdzWyzraWzH1f.mlA5pO3/m3g6', 'stakeholder', 'LES PRIVAT LESTARI', 'Kepala Yayasan', NULL, NULL, NULL, '2026-01-16 05:15:31', '2026-01-21 09:43:23', NULL),
(4, 'tes', 'udin@example.com', NULL, '$2y$12$sJiv.u9aCygCgBRFqymm..6FIz3OubPNuvKi3WirAx5MS2FESAT3.', 'stakeholder', 'LES PRIVAT LESTARI', 'Guru Les', NULL, NULL, NULL, '2026-01-17 20:51:47', '2026-01-20 02:51:24', NULL),
(5, 'System', 'system@internal.app', NULL, '$2y$12$qN8Eip/YF8em6iSMm.qSLuj56tBYlNeBAH/2Wucg4NO9Cn8IjvsZG', 'admin', NULL, NULL, NULL, NULL, NULL, '2026-01-21 02:08:14', '2026-01-21 02:08:14', NULL),
(6, 'Wahyuni Putra', 'wahyu@example.com', NULL, '$2y$12$gy9Y5uqBdz.yR1td6HSuf.ugc4f7sVCa/Vv9Vu8Mgz6nCrdzJVUEe', 'stakeholder', 'Sekolah Dasar', 'Guru', NULL, NULL, NULL, '2026-01-21 13:04:57', '2026-01-22 14:08:40', NULL),
(7, 'Putra', 'putra@example.com', NULL, '$2y$12$zCpgF7eywjdgiaFStA.0qeiUXCwA5saVnsJVvi.k1XKsJ8Nb/pcPO', 'stakeholder', 'Jitara Mediatama', 'Mobile Dev', NULL, NULL, NULL, '2026-01-21 13:05:39', '2026-01-21 13:05:39', NULL),
(8, 'digital', 'tessss121@example.com', NULL, '$2y$12$VkhRcWkM6JTpBOPK2vZSX.0xQdRRv0ri3Egrdf0VcK2RWYyqHTR.q', 'stakeholder', NULL, NULL, NULL, NULL, NULL, '2026-01-22 08:37:35', '2026-01-22 08:37:35', NULL),
(9, 'andika', 'andika@example.com', NULL, '$2y$12$LpQGvI4oDqq2BYhqPDhA9.1Kax3Diays.MSIJ3nJjCdyNIvuWyqk6', 'stakeholder', 'Kantor Desa Sukamaju', 'Kepala Desa', '2004-03-25', 'S1 ILMU PEMERINTAHAN', NULL, '2026-01-22 15:50:02', '2026-01-26 07:00:14', NULL),
(10, 'Ahmad Fauzi', 'ahmad.fauzi@desasukamaju.id', NULL, '$2y$12$YemJIJMWUVyFVrAGsKHk9udIWgEASd4DGQc0IiIqmTalYHfeyu3Lq', 'stakeholder', 'Kantor Desa Sukamaju', 'Sekretaris Desa', NULL, NULL, NULL, '2026-01-23 08:45:49', '2026-01-23 08:45:49', NULL),
(11, 'Siti Rahmawati', 'siti.rahma@desasukamaju.id', NULL, '$2y$12$hW1lEgvXUahoKlcHsMmscuJsaxrHlAcMuVLgugCbDkUVIxqvQb.Ti', 'stakeholder', 'Kantor Desa Sukamaju', 'Kaur Pelayanan', NULL, NULL, NULL, '2026-01-23 09:04:05', '2026-01-24 07:50:22', NULL),
(12, 'Rudi Hartono', 'rudi.hartono@gmaiil.com', NULL, '$2y$12$XTAz0xgQuTRQjsQRlEU//OovJjbgcSQxwYHlh87m9P0yp5FI2oYni', 'stakeholder', 'Masyarakat Desa Sukamaju', 'Warga', '1986-06-04', 'SMA', NULL, '2026-01-23 09:05:32', '2026-01-26 10:26:02', NULL),
(13, 'Budi Santoso', 'budikades@example.com', NULL, '$2y$12$AbsrMyewkHvGT/KfylfObOnV8CBZ6WTKbvxwIqQMTCKyS3/5PC3zq', 'stakeholder', NULL, NULL, NULL, NULL, NULL, '2026-01-24 11:07:51', '2026-01-24 11:07:51', NULL),
(14, 'Budi Santoso', 'budi.umkm@gmaiil.com', NULL, '$2y$12$FmoiklTZVsTaTW4b7qHXCu2uYM1JE5Cic20PDVa9pUm0vLO0uGsfC', 'stakeholder', 'UMKM Sumber Rejeki', 'Pemilik UMKM', '1979-10-12', 'SMP', NULL, '2026-01-26 11:55:29', '2026-01-26 12:00:05', NULL),
(15, 'Andi Wijaya', 'andi.wijaya@koperasi.ide', NULL, '$2y$12$OFpfKBe7C0GeKxw4zhUhnuOcdMkh52NZ9fGQH4UMW5P3lo8S66uzW', 'stakeholder', 'Koperasi UMKM Sejahtera', 'Pendamping UMKM', '2003-07-26', 'S1 Ekonomi', NULL, '2026-01-26 11:57:16', '2026-01-26 11:57:48', NULL),
(16, 'Siti Aminah', 'siti.aminah@gmail.com', NULL, '$2y$12$97pNH4lrOAyYMvpyZrE2OuppNG3t7lMjpyBlPUwiE9oR/nk0WokIi', 'stakeholder', 'Masyarakat Umum', 'Ibu Rumah Tangga', '1990-09-22', NULL, NULL, '2026-01-26 13:28:48', '2026-01-26 13:28:48', NULL),
(17, 'Budi Setiawan', 'budi.setiawan@gmail.com', NULL, '$2y$12$9mEQnP8FBoPrn/Q2EufmNOs.29wkDUTcguel/IC9tLA0XDfuKYV1O', 'stakeholder', 'Pekerja Swasta', 'Karyawan', '1980-03-20', 'S1 Ekonomi Pembangunan', NULL, '2026-01-26 13:28:48', '2026-01-26 13:49:48', NULL),
(18, 'Nurhayati', 'nurhayati@puskesmas.id', NULL, '$2y$12$1YupdQc.evRIkS15c3XNiuXw5jDMdKsoWowsTLKOsDOoMvXLmc0Eu', 'stakeholder', 'Puskesmas Sukamaju', 'Petugas Pendaftaran', '2000-03-22', NULL, NULL, '2026-01-26 13:28:49', '2026-01-26 13:28:49', NULL),
(19, 'dr. Andika Pratama', 'andika.pratama@puskesmas.id', NULL, '$2y$12$zgMnxIm2N9fMKtgwPO/BTOfPC1TMpIBEoKK2O7idjQPv.KcxwXkq2', 'stakeholder', 'Puskesmas Sukamaju', 'Dokter Umum', '1982-02-16', 'S1 KEDOKTERAN', NULL, '2026-01-26 13:28:50', '2026-01-26 14:15:21', NULL),
(20, 'Rina Lestari', 'rina.lestari@dinkes.id', NULL, '$2y$12$CH7Q9pjeCXQWGcweRd7uJeRZd94WMWl6ncpM8ttVlwuYsPLSuNdfu', 'stakeholder', 'Dinas Kesehatan Kabupaten', 'Staf Monitoring Pelayanan', '1987-07-26', 'S2 KESEHATAN MASYARAKAT', NULL, '2026-01-26 13:28:50', '2026-01-26 14:52:45', NULL),
(21, 'Pak Slamet Riyadi', 'slamet.riyadi@gmail.com', NULL, '$2y$12$F66AE0xNhs7Z1RJmIH2EFuaaG4hPV1Dp58lu2MDq4Yw8LvATl/fbG', 'stakeholder', 'Perpustakaan Desa Sukamaju', 'Siswa', '2006-05-15', 'SMA', NULL, '2026-01-28 13:03:10', '2026-01-28 15:36:08', NULL),
(22, 'Rina Putri', 'rinaputri@student.com', NULL, '$2y$12$IYsUxRbS.mY/bT5vKMVQ1eNoprZtW7hMREgfnJgqNVezuPQiDZUcW', 'stakeholder', 'SMA Negeri 1 Sukamaju', 'Siswa', '2007-09-22', 'SMA (sedang berjalan)', NULL, '2026-01-28 13:03:11', '2026-01-28 13:03:11', NULL),
(23, 'Budi Santoso', 'budi.santoso@gmail.com', NULL, '$2y$12$8bvw3rCJ3pJ.hLcncoS2i.VXn43OHIj.eoJx6oQoSOm6lVuCso9ru', 'stakeholder', 'Masyarakat Desa Sukamaju', 'Wirausaha', '1985-05-05', 'D3 Manajemen', NULL, '2026-01-28 13:03:11', '2026-01-28 13:03:11', NULL),
(24, 'Dwi Lestari', 'dwi.lestari@disdik.id', NULL, '$2y$12$hugNHkhw67crrM83s54YVeDIHdY6Yz5B6mgXlHsunpA0D9fMiUbr2', 'stakeholder', 'Dinas Pendidikan Kabupaten', 'Staf Pembinaan Literasi', '1992-01-18', 'S1 Pendidikan', NULL, '2026-01-28 13:03:11', '2026-01-28 13:03:11', NULL),
(25, 'Admin Test', 'admin@admin.com', NULL, '$2y$12$IO6c9rrNHzNnj5dULs2lpOWh1RoSTjHONscdCYE049Bpr//BAW/KO', 'admin', NULL, NULL, NULL, NULL, NULL, '2026-01-28 13:23:02', '2026-01-28 13:23:02', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `antipola`
--
ALTER TABLE `antipola`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `antipola_code_unique` (`code`);

--
-- Indexes for table `falsevalid`
--
ALTER TABLE `falsevalid`
  ADD PRIMARY KEY (`id`),
  ADD KEY `falsevalid_message_id_foreign` (`message_id`);

--
-- Indexes for table `interview_sessions`
--
ALTER TABLE `interview_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `interview_sessions_stakeholder_id_foreign` (`stakeholder_id`),
  ADD KEY `interview_sessions_project_id_foreign` (`project_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_session_id_foreign` (`session_id`),
  ADD KEY `messages_sender_id_foreign` (`sender_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `personas`
--
ALTER TABLE `personas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `personas_stakeholder_id_foreign` (`stakeholder_id`),
  ADD KEY `personas_project_id_foreign` (`project_id`),
  ADD KEY `personas_rag_persona_id_foreign` (`rag_persona_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_user_id_foreign` (`user_id`);

--
-- Indexes for table `project_summaries`
--
ALTER TABLE `project_summaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_summaries_created_by_foreign` (`created_by`),
  ADD KEY `project_summaries_project_id_created_by_index` (`project_id`,`created_by`);

--
-- Indexes for table `question_validations`
--
ALTER TABLE `question_validations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_validations_message_id_foreign` (`message_id`);

--
-- Indexes for table `rag_knowledge`
--
ALTER TABLE `rag_knowledge`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rag_knowledge_project_id_foreign` (`project_id`);

--
-- Indexes for table `rag_personas`
--
ALTER TABLE `rag_personas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rag_personas_domain_index` (`domain`),
  ADD KEY `rag_personas_role_index` (`role`);

--
-- Indexes for table `stakeholders`
--
ALTER TABLE `stakeholders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stakeholders_user_id_foreign` (`user_id`),
  ADD KEY `stakeholders_project_id_foreign` (`project_id`),
  ADD KEY `stakeholders_ticket_id_foreign` (`ticket_id`);

--
-- Indexes for table `stakeholder_summaries`
--
ALTER TABLE `stakeholder_summaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stakeholder_summaries_stakeholder_id_foreign` (`stakeholder_id`);

--
-- Indexes for table `support_conversations`
--
ALTER TABLE `support_conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_conversations_user_id_foreign` (`user_id`),
  ADD KEY `support_conversations_admin_id_foreign` (`admin_id`);

--
-- Indexes for table `support_messages`
--
ALTER TABLE `support_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `support_messages_support_conversation_id_foreign` (`support_conversation_id`),
  ADD KEY `support_messages_sender_id_foreign` (`sender_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tickets_code_unique` (`code`),
  ADD KEY `tickets_project_id_foreign` (`project_id`);

--
-- Indexes for table `ticket_users`
--
ALTER TABLE `ticket_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ticket_users_ticket_id_foreign` (`ticket_id`),
  ADD KEY `ticket_users_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `antipola`
--
ALTER TABLE `antipola`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `falsevalid`
--
ALTER TABLE `falsevalid`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `interview_sessions`
--
ALTER TABLE `interview_sessions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personas`
--
ALTER TABLE `personas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `project_summaries`
--
ALTER TABLE `project_summaries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `question_validations`
--
ALTER TABLE `question_validations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rag_knowledge`
--
ALTER TABLE `rag_knowledge`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `rag_personas`
--
ALTER TABLE `rag_personas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `stakeholders`
--
ALTER TABLE `stakeholders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `stakeholder_summaries`
--
ALTER TABLE `stakeholder_summaries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_conversations`
--
ALTER TABLE `support_conversations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_messages`
--
ALTER TABLE `support_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ticket_users`
--
ALTER TABLE `ticket_users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `falsevalid`
--
ALTER TABLE `falsevalid`
  ADD CONSTRAINT `falsevalid_message_id_foreign` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `interview_sessions`
--
ALTER TABLE `interview_sessions`
  ADD CONSTRAINT `interview_sessions_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `interview_sessions_stakeholder_id_foreign` FOREIGN KEY (`stakeholder_id`) REFERENCES `stakeholders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `messages_session_id_foreign` FOREIGN KEY (`session_id`) REFERENCES `interview_sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `personas`
--
ALTER TABLE `personas`
  ADD CONSTRAINT `personas_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `personas_rag_persona_id_foreign` FOREIGN KEY (`rag_persona_id`) REFERENCES `rag_personas` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `personas_stakeholder_id_foreign` FOREIGN KEY (`stakeholder_id`) REFERENCES `stakeholders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_summaries`
--
ALTER TABLE `project_summaries`
  ADD CONSTRAINT `project_summaries_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `project_summaries_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `question_validations`
--
ALTER TABLE `question_validations`
  ADD CONSTRAINT `question_validations_message_id_foreign` FOREIGN KEY (`message_id`) REFERENCES `messages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rag_knowledge`
--
ALTER TABLE `rag_knowledge`
  ADD CONSTRAINT `rag_knowledge_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stakeholders`
--
ALTER TABLE `stakeholders`
  ADD CONSTRAINT `stakeholders_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stakeholders_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `stakeholders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stakeholder_summaries`
--
ALTER TABLE `stakeholder_summaries`
  ADD CONSTRAINT `stakeholder_summaries_stakeholder_id_foreign` FOREIGN KEY (`stakeholder_id`) REFERENCES `stakeholders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_conversations`
--
ALTER TABLE `support_conversations`
  ADD CONSTRAINT `support_conversations_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `support_conversations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `support_messages`
--
ALTER TABLE `support_messages`
  ADD CONSTRAINT `support_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `support_messages_support_conversation_id_foreign` FOREIGN KEY (`support_conversation_id`) REFERENCES `support_conversations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ticket_users`
--
ALTER TABLE `ticket_users`
  ADD CONSTRAINT `ticket_users_ticket_id_foreign` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ticket_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
