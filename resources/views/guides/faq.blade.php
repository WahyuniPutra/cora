@extends('layouts.public')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';

    $tocItems = $isEn ? [
        ['id' => 'faq-umum', 'num' => '01', 'label' => 'General FAQ & Concepts'],
        ['id' => 'faq-aiconsent', 'num' => '02', 'label' => 'AI-Consent & Data Rights'],
        ['id' => 'faq-stakeholder', 'num' => '03', 'label' => 'Stakeholder FAQ'],
        ['id' => 'faq-elicitor', 'num' => '04', 'label' => 'Elicitor / Analyst FAQ'],
        ['id' => 'troubleshoot-stakeholder', 'num' => '05', 'label' => 'Stakeholder Troubleshooting'],
        ['id' => 'troubleshoot-elicitor', 'num' => '06', 'label' => 'Admin Troubleshooting'],
        ['id' => 'glosarium', 'num' => '07', 'label' => 'Technical Glossary'],
    ] : [
        ['id' => 'faq-umum', 'num' => '01', 'label' => 'FAQ Umum & Konsep'],
        ['id' => 'faq-aiconsent', 'num' => '02', 'label' => 'FAQ AI-Consent & Hak Data'],
        ['id' => 'faq-stakeholder', 'num' => '03', 'label' => 'FAQ Stakeholder'],
        ['id' => 'faq-elicitor', 'num' => '04', 'label' => 'FAQ Elicitor / Analis'],
        ['id' => 'troubleshoot-stakeholder', 'num' => '05', 'label' => 'Solusi Kendala Stakeholder'],
        ['id' => 'troubleshoot-elicitor', 'num' => '06', 'label' => 'Solusi Kendala Admin'],
        ['id' => 'glosarium', 'num' => '07', 'label' => 'Glosarium Istilah Teknis'],
    ];

    $faqGeneral = $isEn ? [
        [
            'q' => 'Can CORA Web be accessed from smartphones or tablets?',
            'a' => 'Yes. CORA Web is fully responsive (mobile-friendly), allowing smooth access from laptops, desktop PCs, tablets, and both Android and iOS smartphones without installing any additional app.',
        ],
        [
            'q' => 'How long does it take to complete one interview session?',
            'a' => 'On average, one session takes 10 to 20 minutes (approximately 8 to 15 message exchanges), depending on the depth of workflow context you share with the AI Assistant.',
        ],
        [
            'q' => 'Are interviewees required to understand programming or technical jargon?',
            'a' => 'Not at all. CORA AI is designed to understand everyday language and elicit real operational workflows. Simply describe your routines, challenges, and expectations in plain words.',
        ],
    ] : [
        [
            'q' => 'Apakah Web CORA dapat diakses dari smartphone atau tablet?',
            'a' => 'Ya. Web CORA dibangun dengan antarmuka responsif (mobile-friendly), sehingga dapat diakses dengan lancar dari laptop, komputer desktop, tablet, maupun smartphone Android dan iOS tanpa memasang aplikasi tambahan.',
        ],
        [
            'q' => 'Berapa lama waktu yang dibutuhkan untuk menyelesaikan satu sesi wawancara?',
            'a' => 'Rata-rata sesi wawancara berlangsung sekitar 10 hingga 20 menit (sekitar 8 sampai 15 pertukaran pesan), tergantung kelengkapan cerita alur kerja yang Anda bagikan kepada Asisten AI.',
        ],
        [
            'q' => 'Apakah narasumber wajib memahami istilah teknis pemrograman?',
            'a' => 'Sama sekali tidak. AI CORA dirancang untuk memahami bahasa sehari-hari dan menggali alur operasional nyata. Anda cukup menceritakan rutinitas, kendala, dan harapan apa adanya seperti berbicara dengan rekan kerja.',
        ],
    ];

    $faqConsent = $isEn ? [
        [
            'q' => 'Does CORA record my voice, camera, photos, or screen?',
            'a' => 'No. CORA is strictly a <strong>text-only</strong> AI interview platform. Only your chat messages are processed to produce your interview transcript — there is never any audio, voice, photo, camera, or video recording.',
        ],
        [
            'q' => 'Can I confirm my personal transcript copy but decline research analysis?',
            'a' => 'Yes. On the <strong>Transcript Review</strong> page, <em>Confirming Your Transcript Copy</em> is strictly separated from <em>Authorizing Research Analysis</em>. You can edit or redact lines, confirm your personal copy, decline research analysis, and still choose separately whether you welcome a follow-up interview.',
        ],
        [
            'q' => 'How do I edit a typo or remove a sensitive sentence I typed?',
            'a' => 'During the chat, type <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">delete my last answer</code> to redact your latest message immediately. After clicking <strong>End Interview (Stop)</strong> or <strong>Proceed to Review, Edit &amp; Redact Transcript</strong>, click <strong>Correct Text</strong> or <strong>Exclude / Redact</strong> on any reply. Redacted lines are never copied into your Participant Receipt, the Elicitor Report, or Analysis Exports.',
        ],
        [
            'q' => 'How do I withdraw my interview data after finishing?',
            'a' => 'Keep your unique <strong>Session Code</strong> (e.g., <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">CORA-XXXXXXXX</code>) shown on your Participant Receipt PDF. Within the withdrawal window, submit a withdrawal request from the Receipt/Review page or send your Session Code via email/WhatsApp to the named researcher. Your session is blocked immediately and deleted within the Deletion SLA.',
        ],
        [
            'q' => '[Admin] Why is the "Generate Interview Ticket" button locked on a new project?',
            'a' => 'CORA enforces a <strong>Dual Gatekeeper</strong> before releasing tickets: (1) <strong>AI-Consent</strong> must be 100% complete, conflict-free, and signed off in <strong>Preview &amp; Review ME4</strong>, and (2) all 16 checkpoints in the <strong>RMAR Walkthrough</strong> must be rated 2, 3, or N/A with a documented reason (zero 0/1 blockers).',
        ],
        [
            'q' => '[Admin] What file formats are supported for Explanatory Statement & Consent Form?',
            'a' => 'CORA accepts <strong>.pdf, .doc, .docx, and .md</strong> (up to 10 MB). You can also click <strong>Extract Draft from Documents (AI)</strong> to auto-populate draft form fields — results remain in Draft status and must be reviewed and signed off by a human researcher in ME4 Preview before release.',
        ],
    ] : [
        [
            'q' => 'Apakah CORA merekam suara, kamera, foto, atau layar saya?',
            'a' => 'Tidak. CORA adalah platform wawancara AI <strong>murni berbasis teks (text-only)</strong>. Hanya pesan teks percakapan yang diproses untuk menyusun transkrip — tidak pernah ada rekaman audio, suara, foto, kamera, maupun video.',
        ],
        [
            'q' => 'Bolehkah saya mengonfirmasi salinan transkrip pribadi namun menolak analisis riset?',
            'a' => 'Boleh. Di halaman <strong>Review Transkrip</strong>, <em>Konfirmasi Salinan Transkrip</em> dipisahkan secara mutlak dari <em>Izin Penggunaan untuk Analisis Riset</em>. Anda dapat mengedit/menghapus baris, mengonfirmasi salinan pribadi, menolak analisis riset, serta memilih terpisah apakah bersedia dihubungi untuk wawancara lanjutan (<em>follow-up</em>).',
        ],
        [
            'q' => 'Bagaimana cara mengedit salah ketik (typo) atau menghapus kalimat sensitif?',
            'a' => 'Saat masih di ruang chat, ketik <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">hapus jawaban saya</code> untuk langsung meredaksi pesan terakhir. Setelah klik <strong>Akhiri Sesi (Stop)</strong> atau tombol hijau <strong>Lanjut ke Review, Edit &amp; Hapus Transkrip</strong>, klik <strong>Koreksi Teks</strong> atau <strong>Jangan Sertakan / Redact</strong> pada baris mana pun. Baris yang dihapus tidak pernah disalin ke Participant Receipt, Laporan Elicitor, maupun Ekspor Analisis.',
        ],
        [
            'q' => 'Bagaimana cara menarik kembali data wawancara saya setelah sesi selesai?',
            'a' => 'Simpan <strong>Kode Sesi unik</strong> (misal <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">CORA-XXXXXXXX</code>) pada Participant Receipt PDF Anda. Dalam tenggat waktu penarikan, ajukan penarikan melalui tombol form web di halaman Receipt/Review atau kirim Kode Sesi melalui email/WhatsApp kepada peneliti. Data Anda langsung diblokir dan dihapus permanen sesuai SLA penghapusan.',
        ],
        [
            'q' => '[Admin] Mengapa tombol "Generate Tiket Wawancara" masih terkunci di proyek baru?',
            'a' => 'CORA menerapkan <strong>Dual Gatekeeper</strong> sebelum tiket dapat diterbitkan: (1) <strong>AI-Consent</strong> harus lengkap 100%, bebas konflik, dan di-<em>sign-off</em> pada <strong>Preview &amp; Review ME4</strong>, serta (2) seluruh 16 <em>checkpoint</em> pada <strong>RMAR Walkthrough</strong> bernilai 2, 3, atau N/A beralasan (nol pemblokir nilai 0/1).',
        ],
        [
            'q' => '[Admin] Format file apa saja yang didukung untuk Explanatory Statement & Consent Form?',
            'a' => 'CORA mendukung format <strong>.pdf, .doc, .docx, dan .md</strong> (maks. 10 MB). Anda juga dapat mengklik <strong>Ekstrak Draf dari Dokumen (AI)</strong> agar AI membantu mengisi draf form secara otomatis — hasil tetap berstatus Draft dan wajib ditinjau serta di-<em>sign-off</em> peneliti manusia di Preview ME4 sebelum dirilis.',
        ],
    ];

    $faqStakeholder = $isEn ? [
        [
            'q' => 'Can I pause the interview and continue on another day?',
            'a' => 'Absolutely. Click <strong>Pause Interview</strong> (or type <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">pause</code>) to freeze the chat immediately with <strong>no auto-resume timer</strong>. All messages are saved in real-time; whenever you return, check the readiness box and click <strong>Resume Interview</strong> to continue.',
        ],
        [
            'q' => 'Can my interview data be viewed publicly on the internet?',
            'a' => 'No. All conversations, transcripts, and summaries are private and protected. Only you and the authorized System Analysts (Elicitors) managing the study can access them.',
        ],
        [
            'q' => 'Can a stakeholder participate in multiple different interview projects?',
            'a' => 'Yes. Simply enter the new project ticket code in <strong>Join Project</strong>, and every project you join appears cleanly on your Stakeholder Dashboard.',
        ],
    ] : [
        [
            'q' => 'Apakah saya bisa menjeda (pause) wawancara dan melanjutkannya di hari lain?',
            'a' => 'Sangat bisa. Klik tombol <strong>Jeda (Pause)</strong> (atau ketik <code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">jeda</code>) untuk membekukan chat seketika <strong>tanpa timer auto-resume</strong>. Seluruh pesan tersimpan real-time; saat siap kembali, centang konfirmasi kesiapan pada banner jeda lalu klik <strong>Lanjutkan Wawancara</strong>.',
        ],
        [
            'q' => 'Apakah data wawancara saya dapat dilihat oleh publik di internet?',
            'a' => 'Tidak. Seluruh percakapan, transkrip, dan ringkasan kebutuhan bersifat privat dan terlindungi. Data hanya dapat diakses oleh Anda sendiri serta tim Analis Sistem (Elicitor) resmi yang mengelola proyek terkait.',
        ],
        [
            'q' => 'Bisakah satu stakeholder mengikuti lebih dari satu proyek wawancara yang berbeda?',
            'a' => 'Sangat bisa. Anda cukup memasukkan kode tiket proyek baru pada menu <strong>Gabung Proyek</strong>, dan seluruh riwayat proyek yang Anda ikuti akan tersusun rapi pada dashboard akun Anda.',
        ],
    ];

    $faqElicitor = $isEn ? [
        [
            'q' => 'Why cannot the project summary document (SRS Resume) be generated yet?',
            'a' => 'The project SRS resume and Analysis Export strictly require at least 1 stakeholder session that has both a <strong>Confirmed Transcript</strong> (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">transcript_state = confirmed</code>) AND explicit <strong>Research Analysis Permission</strong> (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">data_usage_state = allowed</code>). Sessions that declined analysis or withdrew data are automatically excluded.',
        ],
        [
            'q' => 'What should I do if a ticket has a high False Valid rate?',
            'a' => 'Review the Interview Goals on that ticket. Ensure each goal is concise and specific (SMART), does not bundle multiple topics into a single sentence (multi-question), and fits within the interviewee\'s role boundaries.',
        ],
        [
            'q' => 'How can I download complete Elicitor Reports or interview transcripts?',
            'a' => 'Open <strong>Interview Monitoring</strong> in the Admin Panel, select a session, open its <strong>Elicitor Report</strong> (redacted lines are already omitted), and click <strong>Download PDF</strong>.',
        ],
    ] : [
        [
            'q' => 'Mengapa dokumen resume proyek (SRS Resume) belum bisa di-generate?',
            'a' => 'Dokumen resume SRS dan Analysis Export secara ketat memerlukan minimal 1 sesi stakeholder yang telah memiliki <strong>Transkrip Terkonfirmasi</strong> (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">transcript_state = confirmed</code>) DAN <strong>Izin Analisis Riset</strong> (<code class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-800 text-xs">data_usage_state = allowed</code>). Sesi yang menolak analisis atau menarik data otomatis dikecualikan.',
        ],
        [
            'q' => 'Apa yang harus dilakukan jika tingkat False Valid tinggi pada suatu tiket?',
            'a' => 'Evaluasi kembali rumusan Sasaran Wawancara (Goals) pada tiket tersebut. Pastikan goals dirumuskan secara spesifik (SMART), tidak menggabungkan banyak topik dalam satu kalimat (multi-question), dan sesuai batasan peran narasumber.',
        ],
        [
            'q' => 'Bagaimana cara mengunduh Laporan Elicitor atau transkrip lengkap wawancara?',
            'a' => 'Buka menu <strong>Monitoring Wawancara</strong> di Admin Panel, pilih sesi yang diinginkan, buka <strong>Laporan Elicitor</strong> (baris yang direduksi peserta sudah otomatis dihilangkan), lalu klik <strong>Download PDF</strong>.',
        ],
    ];

    $tsStakeholder = $isEn ? [
        ['Ticket Code "Invalid" or "Not Found"', 'Typo in letters/numbers (e.g., letter O confused with digit 0) or stray spaces.', 'Double-check the ticket code in the invitation email and copy-paste it directly without extra spaces.'],
        ['Notice "Ticket Expired" or "Not Started Yet"', 'Current time is outside the scheduled active time window of the ticket.', 'Contact the administrator via Live Support Chat at the bottom-right corner to request a ticket schedule extension.'],
        ['Message "System is busy, please resend"', 'Temporary AI server traffic spike or brief internet drop.', 'Click <strong>Send Message (Retry)</strong> again without refreshing the page so your typed answer is preserved.'],
        ['Chat Does Not Auto-Scroll Down', 'Browser blocked auto-scroll or outdated browser version.', 'Use an updated version of Chrome, Edge, or Firefox and ensure JavaScript is enabled.'],
        ['Chat Input Locked / Paused Banner Shown', 'You paused the session earlier (CORA never auto-resumes paused interviews).', 'Check the readiness confirmation box on the amber Pause banner and click <strong>Resume Interview</strong>, or click <strong>End &amp; Review Transcript</strong>.'],
        ['Forgot Stakeholder Account Password', 'Forgotten password registered during account creation.', 'Contact your project admin through the floating Live Support button to request a password reset.'],
    ] : [
        ['Kode Tiket "Tidak Valid" atau "Tidak Ditemukan"', 'Salah ketik huruf/angka (misal huruf O tertukar angka 0) atau ada spasi berlebih.', 'Periksa kembali kode tiket pada undangan admin lalu salin-tempel (copy-paste) langsung tanpa spasi tambahan.'],
        ['Keterangan "Tiket Expired" atau "Belum Mulai"', 'Waktu saat ini berada di luar rentang jadwal aktif tiket (time window).', 'Hubungi administrator melalui Live Support Chat di pojok kanan bawah untuk meminta perpanjangan jadwal tiket.'],
        ['Pesan "Sistem Sedang Sibuk, Kirim Ulang"', 'Lonjakan antrean server AI sesaat atau koneksi internet sempat terputus.', 'Klik <strong>Kirim Pesan (Retry)</strong> kembali tanpa me-refresh halaman agar teks ketikan Anda tidak hilang.'],
        ['Chat Tidak Menggulir ke Bawah Otomatis', 'Browser memblokir auto-scroll atau versi browser sudah usang.', 'Gunakan Chrome, Edge, atau Firefox versi terbaru dan pastikan JavaScript aktif.'],
        ['Kotak Chat Terkunci / Muncul Banner Dijeda', 'Anda sebelumnya menekan tombol Jeda (CORA tidak pernah melanjutkan sesi secara otomatis).', 'Centang kotak konfirmasi kesiapan pada banner kuning Jeda lalu klik <strong>Lanjutkan Wawancara</strong>, atau klik <strong>Akhiri &amp; Review Transkrip</strong>.'],
        ['Lupa Password Akun Stakeholder', 'Lupa kata sandi yang digunakan saat registrasi akun.', 'Hubungi admin proyek melalui tombol Live Support biru di pojok kanan bawah untuk meminta reset password.'],
    ];

    $tsElicitor = $isEn ? [
        ['Ticket Notification Email Not Received', 'SMTP mail config inactive or message filtered into Spam.', 'Ask the stakeholder to check Spam, or click <em>Resend Email</em> on the project ticket table.'],
        ['High False Valid Rate', 'Interview goals are overly long, ambiguous, or mix multiple languages.', 'Rewrite goals into concise SMART points with clear scope and role boundaries.'],
        ['Cannot Generate SRS Resume', 'No sessions yet have both Confirmed Transcript and Allowed Research Analysis.', 'Verify at least 1 stakeholder completed Transcript Review with analysis permission granted.'],
        ['Cannot Publish AI-Consent / Ticket Locked', 'Missing required consent fields, audio/video recording wording conflict, rejected ME4 passage, or RMAR checkpoints rated 0/1.', 'Inspect the readiness checklist in <em>Manage AI-Consent</em>, clear warnings in <em>Preview &amp; Review ME4</em>, sign off, and ensure zero 0/1 blockers across all 16 RMAR checkpoints.'],
        ['Ticket "Max Uses" Quota Exhausted', 'More stakeholders attempted to join than the ticket\'s configured quota.', 'Create a new ticket or add capacity on the project management page.'],
    ] : [
        ['Email Notifikasi Tiket Belum Diterima', 'Konfigurasi SMTP belum aktif atau email masuk ke folder Spam.', 'Minta stakeholder memeriksa folder Spam, atau klik <em>Resend Email</em> pada tabel tiket proyek.'],
        ['Tingkat False Valid Tinggi', 'Target wawancara (goals) terlalu panjang, ambigu, atau mencampur banyak topik.', 'Perbaiki rumusan goals tiket menjadi poin singkat spesifik (SMART) sesuai batasan peran.'],
        ['Gagal Generate Resume SRS', 'Belum ada sesi dengan status Transkrip Terkonfirmasi sekaligus Izin Analisis Riset.', 'Pastikan minimal 1 stakeholder telah menyelesaikan Review Transkrip dengan izin analisis disetujui.'],
        ['AI-Consent Gagal Disetujui / Tiket Terkunci', 'Kolom wajib kosong, teks menyebut rekaman audio/video, ada bagian ME4 berstatus Ditolak, atau checkpoint RMAR bernilai 0/1.', 'Periksa panel kesiapan di <em>Kelola AI-Consent</em>, selesaikan peringatan di <em>Preview &amp; Review ME4</em>, lakukan Sign-off, dan pastikan seluruh 16 checkpoint RMAR bebas nilai 0/1.'],
        ['Kuota Tiket "Max Uses" Habis', 'Jumlah stakeholder yang bergabung melebihi kuota tiket yang diterbitkan.', 'Buat tiket baru atau tambah kuota stakeholder pada halaman manajemen proyek.'],
    ];

    $glossary = $isEn ? [
        ['Agreement of Communication (AoC)', 'The verification stage where CORA summarizes elicited requirements and invites stakeholder confirmation before Transcript Review.'],
        ['Question Antipattern', 'Flawed interview question patterns (leading questions, multi-question bundling, ambiguity, or excluded-topic leakage).'],
        ['False Valid', 'AI question drafts flagged by the quality validator, intercepted and repaired automatically before reaching the participant.'],
        ['Proto-Persona', 'User profile synthesized from Internal Layer demographics and External Layer work context to guide empathetic interviewing.'],
        ['Retrieval-Augmented Generation (RAG)', 'Verified domain knowledge retrieval architecture that enriches AI responses across sessions while respecting privacy rules.'],
        ['Software Requirements Specification (SRS)', 'Formal specification document consolidating functional and non-functional requirements from consented interviews.'],
        ['AI-Consent Gateway', 'Pre-interview informed consent screen that locks chat access until explicit participant agreement is recorded, separating mandatory from optional choices.'],
        ['ME4 ("Review Before Release" & "Show Who Checked It")', 'Human researcher sign-off workflow that freezes approved consent wording into an immutable snapshot and discloses source docs, drafting AI model, and named reviewer.'],
        ['RMAR Walkthrough', '16-checkpoint ethical readiness audit across Reach (RE), Meaning (ME), Authority (AU), and Revision (RV) that gates ticket release.'],
        ['Transcript Redaction & Participant Receipt', 'Line-level removal of sensitive replies (never copied into exports or reports) paired with a downloadable PDF receipt and unique Session Code for data withdrawal.'],
    ] : [
        ['Agreement of Communication (AoC)', 'Tahap verifikasi di mana CORA merangkum butir kebutuhan hasil wawancara dan meminta konfirmasi narasumber sebelum masuk ke Review Transkrip.'],
        ['Anti-Pola Pertanyaan (Antipattern)', 'Pola kesalahan perumusan pertanyaan wawancara (leading questions, multi-question, ambigu, atau melanggar batasan topik).'],
        ['False Valid', 'Draf pertanyaan AI yang terdeteksi melanggar standar kualitas validator, lalu dicegat dan diperbaiki otomatis sebelum terkirim ke peserta.'],
        ['Proto-Persona', 'Representasi profil pengguna berbasis demografi (Internal Layer) dan konteks kerja (External Layer) untuk memandu empati wawancara AI.'],
        ['Retrieval-Augmented Generation (RAG)', 'Arsitektur pencarian konteks pengetahuan terverifikasi yang memperkaya respons AI lintas sesi sambil menjaga privasi data.'],
        ['Software Requirements Specification (SRS)', 'Dokumen spesifikasi formal berisi kebutuhan fungsional dan non-fungsional sistem yang disintesis dari sesi berizin analisis.'],
        ['AI-Consent Gateway', 'Layar persetujuan eksplisit pra-wawancara yang mengunci ruang chat sampai peserta memberi persetujuan, memisahkan pilihan wajib dari opsional.'],
        ['ME4 ("Review Before Release" & "Show Who Checked It")', 'Alur peninjauan & sign-off peneliti manusia yang membekukan teks persetujuan terverifikasi dan menampilkan dokumen sumber, model AI draf, serta peneliti pemeriksa.'],
        ['RMAR Walkthrough', 'Audit internal 16 checkpoint pada dimensi Reach (RE), Meaning (ME), Authority (AU), dan Revision (RV) yang menjadi gatekeeper rilis tiket.'],
        ['Redaksi Transkrip & Participant Receipt', 'Penghapusan baris sensitif oleh peserta (tidak pernah disalin ke ekspor/laporan) disertai bukti partisipasi PDF dan Kode Sesi unik untuk penarikan data.'],
    ];
@endphp

<style>
    html { scroll-behavior: smooth; }
    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }
    }
    .guide-toc-link.is-active {
        background-color: #eff6ff;
        color: #1d4ed8;
        font-weight: 600;
    }
    details > summary { list-style: none; }
    details > summary::-webkit-details-marker { display: none; }
</style>

<main class="min-h-screen bg-gradient-to-b from-slate-50 via-blue-50/20 to-slate-50 py-8 lg:py-10">
    <div class="site-container max-w-7xl mx-auto px-4 sm:px-6 space-y-8">

        {{-- HERO HEADER --}}
        <header class="bg-white border border-slate-200/90 rounded-2xl shadow-sm overflow-hidden">
            <div class="h-1.5 bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500"></div>
            <div class="p-6 sm:p-8 space-y-6">
                <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-5">
                    <div class="space-y-2.5 max-w-3xl">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80">
                            <svg aria-hidden="true" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                            {{ $isEn ? 'CORA Official Guide Book' : 'Buku Panduan Resmi CORA' }}
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                            {{ $isEn ? 'FAQ, Troubleshooting & Glossary' : 'FAQ, Pemecahan Masalah & Glosarium' }}
                        </h1>
                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            {{ $isEn
                                ? 'Quick answers about CORA interviews, AI-Consent & data withdrawal rights, practical troubleshooting tables for stakeholders and admins, plus a technical glossary.'
                                : 'Jawaban cepat seputar wawancara CORA, AI-Consent & hak penarikan data, tabel penanganan kendala teknis untuk stakeholder maupun admin, serta glosarium istilah.' }}
                        </p>
                    </div>

                    {{-- Segmented Guide Switcher --}}
                    <nav aria-label="Guide Switcher" class="inline-flex flex-wrap items-center gap-1.5 p-1.5 rounded-xl bg-slate-100 border border-slate-200/80 self-start shrink-0">
                        <a href="{{ route('guide.stakeholder') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold text-slate-700 hover:bg-white hover:text-slate-900 transition-colors">
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>{{ __('Stakeholder') }}</span>
                        </a>
                        <a href="{{ route('guide.elicitor') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold text-slate-700 hover:bg-white hover:text-slate-900 transition-colors">
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>{{ __('Elicitor / Admin') }}</span>
                        </a>
                        <a href="{{ route('guide.faq') }}" aria-current="page"
                            class="inline-flex items-center gap-1.5 px-3.5 h-9 rounded-lg text-xs font-semibold bg-blue-600 text-white shadow-xs">
                            <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                            </svg>
                            <span>{{ $isEn ? 'FAQ & Solutions' : 'FAQ & Solusi' }}</span>
                        </a>
                    </nav>
                </div>

                {{-- Live Search Filter Bar --}}
                <div class="pt-4 border-t border-slate-100">
                    <label for="faqSearchInput" class="sr-only">{{ $isEn ? 'Search FAQ, troubleshooting, and glossary' : 'Cari FAQ, troubleshooting, dan glosarium' }}</label>
                    <div class="relative flex items-center">
                        <svg aria-hidden="true" class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input id="faqSearchInput" type="search" autocomplete="off"
                            placeholder="{{ $isEn ? 'Search questions, error symptoms, or terms (e.g., AI-Consent, Pause, RMAR, Receipt)...' : 'Cari pertanyaan, gejala kendala, atau istilah (misal: AI-Consent, Jeda, RMAR, Receipt)...' }}"
                            class="w-full pl-10 pr-24 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 focus:outline-none transition-colors" />
                        <button id="faqSearchClear" type="button"
                            class="hidden absolute right-2.5 px-2.5 py-1 text-xs font-semibold text-slate-600 bg-slate-200/80 hover:bg-slate-200 rounded-lg transition-colors">
                            {{ $isEn ? 'Clear' : 'Reset' }}
                        </button>
                    </div>
                    <p id="faqSearchStatus" class="hidden text-xs text-slate-500 mt-2"></p>
                </div>
            </div>
        </header>

        {{-- WORKSPACE GRID --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- STICKY TOC SIDEBAR --}}
            <aside class="lg:col-span-3 lg:sticky lg:top-24">
                <div class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-xs space-y-3">
                    <h2 class="px-2.5 pt-1 font-bold text-[11px] uppercase tracking-wider text-slate-400">
                        {{ $isEn ? 'Help Navigation' : 'Navigasi Bantuan' }}
                    </h2>
                    <nav id="guideTocNav" class="space-y-0.5 text-xs font-medium">
                        @foreach ($tocItems as $item)
                            <a href="#{{ $item['id'] }}" data-toc-target="{{ $item['id'] }}"
                                class="guide-toc-link flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-slate-600 hover:text-blue-700 hover:bg-blue-50/70 transition-colors">
                                <span class="font-mono text-[10px] text-slate-400 w-4 shrink-0">{{ $item['num'] }}</span>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ route('contact') }}" class="btn btn-sm btn-outline border-slate-300 text-slate-700 hover:bg-slate-100 hover:border-slate-300 hover:text-slate-900 w-full min-h-[44px] normal-case gap-1.5">
                            <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                            <span>{{ $isEn ? 'Contact Us' : 'Hubungi Kami' }}</span>
                        </a>
                    </div>
                </div>
            </aside>

            {{-- MAIN CONTENT --}}
            <div class="lg:col-span-9 space-y-6">

                {{-- Empty Search State --}}
                <div id="faqEmptyState" class="hidden bg-white border border-slate-200 rounded-2xl p-8 text-center space-y-3">
                    <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-500 mx-auto flex items-center justify-center">
                        <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <h2 class="text-base font-bold text-slate-900">
                        {{ $isEn ? 'No matching help entries found' : 'Tidak ada hasil bantuan yang cocok' }}
                    </h2>
                    <p class="text-sm text-slate-600 max-w-md mx-auto">
                        {{ $isEn ? 'Try another keyword such as "Consent", "Ticket", "Pause", "PDF", or clear your search filter.' : 'Coba kata kunci lain seperti "Consent", "Tiket", "Jeda", "PDF", atau reset filter pencarian.' }}
                    </p>
                </div>

                {{-- 01 General FAQ --}}
                <section id="faq-umum" class="faq-section scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                            </svg>
                        </span>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                            {{ $isEn ? 'General FAQ & CORA System Concepts' : 'FAQ Umum & Konsep Sistem CORA' }}
                        </h2>
                    </div>

                    <div class="space-y-2.5">
                        @foreach ($faqGeneral as $idx => $item)
                            <details @if($idx === 0) open @endif class="faq-searchable group bg-slate-50/80 border border-slate-200/90 rounded-xl overflow-hidden open:bg-white open:border-blue-200 transition-colors">
                                <summary class="flex items-center justify-between gap-4 px-4 sm:px-5 py-3.5 cursor-pointer select-none font-semibold text-sm text-slate-900 hover:text-blue-700 transition-colors">
                                    <span>{{ $item['q'] }}</span>
                                    <svg aria-hidden="true" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200 group-open:rotate-180 group-open:text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </summary>
                                <div class="px-4 sm:px-5 pb-4 pt-0.5 text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                                    {!! $item['a'] !!}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </section>

                {{-- 02 AI-Consent & Data Rights FAQ --}}
                <section id="faq-aiconsent" class="faq-section scroll-mt-24 bg-white border-2 border-indigo-200 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </span>
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">
                                {{ $isEn ? 'Consent, Privacy & Governance' : 'Persetujuan, Privasi & Tata Kelola' }}
                            </span>
                            <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                                {{ $isEn ? 'AI-Consent, Privacy & Data Rights FAQ' : 'FAQ AI-Consent, Privasi & Hak Data Peserta' }}
                            </h2>
                        </div>
                    </div>

                    <div class="space-y-2.5">
                        @foreach ($faqConsent as $idx => $item)
                            <details @if($idx === 0) open @endif class="faq-searchable group bg-indigo-50/30 border border-indigo-200/70 rounded-xl overflow-hidden open:bg-white open:border-indigo-300 transition-colors">
                                <summary class="flex items-center justify-between gap-4 px-4 sm:px-5 py-3.5 cursor-pointer select-none font-semibold text-sm text-slate-900 hover:text-indigo-700 transition-colors">
                                    <span>{{ $item['q'] }}</span>
                                    <svg aria-hidden="true" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200 group-open:rotate-180 group-open:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </summary>
                                <div class="px-4 sm:px-5 pb-4 pt-0.5 text-sm text-slate-600 leading-relaxed border-t border-indigo-100/80">
                                    {!! $item['a'] !!}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </section>

                {{-- 03 Stakeholder FAQ --}}
                <section id="faq-stakeholder" class="faq-section scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                        </span>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                            {{ $isEn ? 'Stakeholder FAQ (Sessions, Tickets & Privacy)' : 'FAQ Khusus Stakeholder (Sesi, Tiket & Privasi)' }}
                        </h2>
                    </div>

                    <div class="space-y-2.5">
                        @foreach ($faqStakeholder as $item)
                            <details class="faq-searchable group bg-slate-50/80 border border-slate-200/90 rounded-xl overflow-hidden open:bg-white open:border-blue-200 transition-colors">
                                <summary class="flex items-center justify-between gap-4 px-4 sm:px-5 py-3.5 cursor-pointer select-none font-semibold text-sm text-slate-900 hover:text-blue-700 transition-colors">
                                    <span>{{ $item['q'] }}</span>
                                    <svg aria-hidden="true" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200 group-open:rotate-180 group-open:text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </summary>
                                <div class="px-4 sm:px-5 pb-4 pt-0.5 text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                                    {!! $item['a'] !!}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </section>

                {{-- 04 Elicitor FAQ --}}
                <section id="faq-elicitor" class="faq-section scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </span>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                            {{ $isEn ? 'System Analyst / Elicitor FAQ (Projects, QA & SRS)' : 'FAQ Khusus Analis Sistem / Elicitor (Proyek, Evaluasi & SRS)' }}
                        </h2>
                    </div>

                    <div class="space-y-2.5">
                        @foreach ($faqElicitor as $item)
                            <details class="faq-searchable group bg-slate-50/80 border border-slate-200/90 rounded-xl overflow-hidden open:bg-white open:border-blue-200 transition-colors">
                                <summary class="flex items-center justify-between gap-4 px-4 sm:px-5 py-3.5 cursor-pointer select-none font-semibold text-sm text-slate-900 hover:text-blue-700 transition-colors">
                                    <span>{{ $item['q'] }}</span>
                                    <svg aria-hidden="true" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200 group-open:rotate-180 group-open:text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </summary>
                                <div class="px-4 sm:px-5 pb-4 pt-0.5 text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                                    {!! $item['a'] !!}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </section>

                {{-- 05 Troubleshooting Stakeholder --}}
                <section id="troubleshoot-stakeholder" class="faq-section scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </span>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                            {{ $isEn ? 'Troubleshooting Guide for Stakeholders' : 'Panduan Pemecahan Masalah (Troubleshooting) Stakeholder' }}
                        </h2>
                    </div>

                    <div class="overflow-x-auto border border-slate-200/90 rounded-xl">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-600">
                                    <th class="px-4 py-3 w-[28%]">{{ $isEn ? 'Issue Symptom' : 'Gejala Kendala' }}</th>
                                    <th class="px-4 py-3 w-[32%]">{{ $isEn ? 'Possible Cause' : 'Kemungkinan Penyebab' }}</th>
                                    <th class="px-4 py-3">{{ $isEn ? 'Practical Solution' : 'Langkah Solusi Praktis' }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200/80 text-slate-600 leading-relaxed">
                                @foreach ($tsStakeholder as $row)
                                    <tr class="faq-searchable hover:bg-slate-50/70 transition-colors">
                                        <td class="px-4 py-3.5 align-top font-semibold text-slate-900">{{ $row[0] }}</td>
                                        <td class="px-4 py-3.5 align-top">{{ $row[1] }}</td>
                                        <td class="px-4 py-3.5 align-top">{!! $row[2] !!}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- 06 Troubleshooting Elicitor --}}
                <section id="troubleshoot-elicitor" class="faq-section scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                            </svg>
                        </span>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                            {{ $isEn ? 'Troubleshooting Guide for Elicitors / Admins' : 'Panduan Pemecahan Masalah (Troubleshooting) Elicitor / Admin' }}
                        </h2>
                    </div>

                    <div class="overflow-x-auto border border-slate-200/90 rounded-xl">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-600">
                                    <th class="px-4 py-3 w-[28%]">{{ $isEn ? 'Admin Issue Symptom' : 'Gejala Kendala Admin' }}</th>
                                    <th class="px-4 py-3 w-[32%]">{{ $isEn ? 'Technical Cause' : 'Penyebab Teknis' }}</th>
                                    <th class="px-4 py-3">{{ $isEn ? 'Resolution Steps' : 'Langkah Penanganan' }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200/80 text-slate-600 leading-relaxed">
                                @foreach ($tsElicitor as $row)
                                    <tr class="faq-searchable hover:bg-slate-50/70 transition-colors">
                                        <td class="px-4 py-3.5 align-top font-semibold text-slate-900">{{ $row[0] }}</td>
                                        <td class="px-4 py-3.5 align-top">{{ $row[1] }}</td>
                                        <td class="px-4 py-3.5 align-top">{!! $row[2] !!}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- 07 Glossary --}}
                <section id="glosarium" class="faq-section scroll-mt-24 bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0">
                            <svg aria-hidden="true" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                            </svg>
                        </span>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                            {{ $isEn ? 'Glossary & Technical Terms in CORA' : 'Glosarium & Daftar Istilah Teknis Sistem CORA' }}
                        </h2>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                        @foreach ($glossary as $term)
                            <div class="faq-searchable p-4 bg-slate-50/90 border border-slate-200/80 rounded-xl space-y-1 leading-relaxed">
                                <div class="font-bold text-slate-900">{{ $term[0] }}</div>
                                <p class="text-slate-600">{{ $term[1] }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>

            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // 1. Sticky TOC Scroll Spy
        const links = document.querySelectorAll('.guide-toc-link');
        const sections = Array.from(links).map(l => document.getElementById(l.dataset.tocTarget)).filter(Boolean);

        if ('IntersectionObserver' in window && sections.length > 0) {
            const setActive = (id) => {
                links.forEach(l => l.classList.toggle('is-active', l.dataset.tocTarget === id));
            };
            const observer = new IntersectionObserver((entries) => {
                const visible = entries.filter(e => e.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);
                if (visible.length > 0) setActive(visible[0].target.id);
            }, { rootMargin: '-15% 0px -70% 0px', threshold: 0.01 });

            sections.forEach(s => observer.observe(s));
            setActive(sections[0].id);
        }

        // 2. Live Search Filter for FAQ, Troubleshooting & Glossary
        const input = document.getElementById('faqSearchInput');
        const clearBtn = document.getElementById('faqSearchClear');
        const statusEl = document.getElementById('faqSearchStatus');
        const emptyEl = document.getElementById('faqEmptyState');
        const faqSections = document.querySelectorAll('.faq-section');
        const isEn = {{ $isEn ? 'true' : 'false' }};

        if (!input) return;

        const runFilter = () => {
            const q = input.value.trim().toLowerCase();
            clearBtn.classList.toggle('hidden', q === '');

            let totalMatches = 0;

            faqSections.forEach(sec => {
                const items = sec.querySelectorAll('.faq-searchable');
                let secMatches = 0;

                items.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    const matched = q === '' || text.includes(q);
                    item.classList.toggle('hidden', !matched);
                    if (matched) {
                        secMatches++;
                        totalMatches++;
                        if (q !== '' && item.tagName === 'DETAILS') {
                            item.open = true;
                        }
                    }
                });

                sec.classList.toggle('hidden', q !== '' && secMatches === 0);
            });

            if (q === '') {
                statusEl.classList.add('hidden');
                emptyEl.classList.add('hidden');
            } else {
                statusEl.classList.remove('hidden');
                statusEl.textContent = isEn
                    ? `Showing ${totalMatches} matching result(s) for "${input.value.trim()}".`
                    : `Menampilkan ${totalMatches} hasil cocok untuk "${input.value.trim()}".`;
                emptyEl.classList.toggle('hidden', totalMatches > 0);
            }
        };

        input.addEventListener('input', runFilter);
        clearBtn.addEventListener('click', () => {
            input.value = '';
            runFilter();
            input.focus();
        });
    });
</script>
@endsection
