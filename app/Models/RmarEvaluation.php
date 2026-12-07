<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class RmarEvaluation extends Model
{
    use HasFactory;

    public const RATING_NOT_ADDRESSED = '0';
    public const RATING_REPAIR_PLANNED = '1';
    public const RATING_EVIDENCED = '2';
    public const RATING_USER_EXAMINED = '3';
    public const RATING_NA = 'N/A';

    public const VALID_RATINGS = [
        self::RATING_NOT_ADDRESSED,
        self::RATING_REPAIR_PLANNED,
        self::RATING_EVIDENCED,
        self::RATING_USER_EXAMINED,
        self::RATING_NA,
    ];

    protected $fillable = [
        'project_id',
        'checkpoint_id',
        'dimension',
        'version_decision',
        'location_of_info',
        'expected_action',
        'observed_evidence',
        'rating',
        'na_reason',
        'required_repair',
        'owner_name',
        'retest_result',
        'updated_by',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function isBlocking(): bool
    {
        if (in_array($this->rating, [self::RATING_NOT_ADDRESSED, self::RATING_REPAIR_PLANNED], true)) {
            return true;
        }

        if ($this->rating === self::RATING_NA && trim((string) $this->na_reason) === '') {
            return true;
        }

        return false;
    }

    /**
     * Definisi 16 Checkpoint RMAR terbaru sesuai "RMAR consent walkthrough for CORA (baru).docx"
     * (mencakup perluasan ME4 & reframing AU4 tanpa rekaman audio/video/foto).
     *
     * @return array<int, array<string, string>>
     */
    public static function checkpointDefinitions(): array
    {
        $defs = [
            [
                'checkpoint_id' => 'RE1',
                'dimension' => 'Reach',
                'stage' => 'Prep',
                'title' => __('Pemetaan Peserta & Pihak Pembantu'),
                'prompt' => __('Siapa yang diharapkan membuat keputusan ini, siapa yang membantu menjangkaunya, dan siapa yang berisiko terlewat dari undangan default?'),
                'default_location' => __('Konfigurasi AI-Consent & Manajemen Tiket'),
                'default_expected' => __('Profil peserta dan jalur bantuan akses/eksklusi tercatat jelas; kelompok terlewat memiliki penanggung jawab.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'RE2',
                'dimension' => 'Reach',
                'stage' => 'Prep',
                'title' => __('Uji Jalur Undangan & Keterbacaan'),
                'prompt' => __('Uji jalur utama dan alternatif dari undangan hingga jawaban. Apakah peserta dapat bertanya dan menjawab pada perangkat/koneksi yang dituju?'),
                'default_location' => __('Email Tiket, Consent Gateway, Room Chat (Mobile/Desktop)'),
                'default_expected' => __('Tampilan responsif di smartphone, navigasi keyboard berfungsi, dan tersedia jalur alternatif non-digital/asinkron.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'RE3',
                'dimension' => 'Reach',
                'stage' => 'Opening / On change',
                'title' => __('Preferensi Komunikasi Peserta'),
                'prompt' => __('Tanyakan bagaimana peserta ingin menerima informasi, berkomunikasi, merespons, dan didukung, serta tinjau ulang bila berubah.'),
                'default_location' => __('Consent Gateway & Room Chat (Preferensi Bahasa & Ukuran Teks)'),
                'default_expected' => __('Pilihan bahasa (ID/EN) dan ukuran tampilan teks tersimpan di sesi tanpa asumsi berdasarkan demografi.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'RE4',
                'dimension' => 'Reach',
                'stage' => 'Prep',
                'title' => __('Identifikasi Hambatan Aksesibilitas'),
                'prompt' => __('Apakah gatekeeper, aturan kelayakan, biaya, koneksi, perangkat, atau ketergantungan layanan dapat menghambat partisipasi?'),
                'default_location' => __('Konfigurasi Kontak Alternatif & Penanganan Disconnect'),
                'default_expected' => __('Tersedia mitigasi putus koneksi (sesi ditahan/held) serta kontak peneliti alternatif/non-digital yang aktif.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'ME1',
                'dimension' => 'Meaning',
                'stage' => 'Prep / Opening',
                'title' => __('Kelengkapan Fakta (Murni Teks Tanpa Rekaman)'),
                'prompt' => __('Apakah setiap klaim didukung sumber resmi dan mempertahankan seluruh fakta penting? (Tanpa rekaman audio/video/foto — murni pemrosesan teks & penyimpanan transkrip.)'),
                'default_location' => __('Explanatory Statement, Consent Form, & Layar Consent Gateway'),
                'default_expected' => __('Menegaskan CORA adalah AI murni teks tanpa rekaman audio/video/foto, menjelaskan pemrosesan percakapan, penyimpanan transkrip, risiko, retensi, dan kontak.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'ME2',
                'dimension' => 'Meaning',
                'stage' => 'Opening / Throughout',
                'title' => __('Pemisahan Izin Wajib, Opsional, & Konfirmasi Transkrip vs Analisis'),
                'prompt' => __('Apakah menyetujui pemrosesan teks diam-diam mengaktifkan analisis, kutipan, atau penggunaan ulang? Konfirmasi akurasi transkrip TIDAK boleh otomatis mengizinkan analisis.'),
                'default_location' => __('Consent Gateway, Review Transkrip, Receipt, & Elicitor Report'),
                'default_expected' => __('Izin opsional (kutipan, penggunaan ulang, follow-up) dan izin analisis riset terpisah, default OFF, dan diverifikasi terhadap database serta ekspor.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'ME3',
                'dimension' => 'Meaning',
                'stage' => 'Prep / On change',
                'title' => __('Preservasi Makna Lintas Versi & Terjemahan'),
                'prompt' => __('Bandingkan redaksi akhir, terjemahan, atau ringkasan dengan sumber resmi. Apakah kata "dapat (may)" berubah menjadi "akan (will)"?'),
                'default_location' => __('Ringkasan Peserta, Teks Consent, & Terjemahan ID/EN'),
                'default_expected' => __('Perubahan tercatat; mempertahankan aktor, tenggat, kondisi, ketidakpastian, dan pengecualian tanpa janji perlindungan berlebih.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'ME4',
                'dimension' => 'Meaning',
                'stage' => 'Prep (Before release)',
                'title' => __('Peninjauan Manusia Sebelum Rilis & Transparansi Peninjau'),
                'prompt' => __('Apakah peneliti bernama telah mem-preview, mengoreksi per bagian, dan menandatangani teks persis yang dilihat stakeholder? Tampilkan sumber dokumen, model AI penyusun draf, siapa pemeriksa, dan kontaknya; tahan teks belum ditinjau & uji dengan teks fiktif.'),
                'default_location' => __('Admin Consent (Preview ME4 & Sign-off) + Layar Consent Gateway'),
                'default_expected' => __('Elicitor mem-preview & menandatangani teks persis; versi belum direview tetap tersembunyi; stakeholder melihat sumber, model AI, nama pemeriksa, dan kontak aktif (tanpa menyiratkan pemeriksaan chat live); feedback calon pengguna dicatat terpisah.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'AU1',
                'dimension' => 'Authority',
                'stage' => 'Prep / Opening',
                'title' => __('Penjelasan Peran Aktor'),
                'prompt' => __('Identifikasi siapa yang merekrut, menjelaskan, mendukung, memutuskan, dan mencatat jawaban. Jelaskan peran di awal.'),
                'default_location' => __('Layar Pembuka Consent Gateway'),
                'default_expected' => __('Menjelaskan secara jelas peran CORA (AI), Elicitor/Peneliti (perancang & peninjau), dan Stakeholder (pemegang keputusan).'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'AU2',
                'dimension' => 'Authority',
                'stage' => 'Opening / Throughout',
                'title' => __('Penolakan Tanpa Tekanan & Konsekuensi'),
                'prompt' => __('Apakah peserta dapat bertanya, menunda, tidak setuju, atau menolak secara privat tanpa kehilangan layanan/hak atau tekanan?'),
                'default_location' => __('Tombol [Saya Ingin Bertanya] & [Saya Tidak Bersedia] di Consent Gateway'),
                'default_expected' => __('Peserta dapat menolak consent di awal atau berhenti kapan saja tanpa sanksi; pertanyaan dicatat dan sesi ditahan.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'AU3',
                'dimension' => 'Authority',
                'stage' => 'With support',
                'title' => __('Penanganan Peran Pendamping (Supporter)'),
                'prompt' => __('Apa yang boleh dilakukan pendamping akses, dan apakah peserta tetap dapat mengonfirmasi/mengoreksi interpretasi jawabannya sendiri?'),
                'default_location' => __('Pengaturan Akses Peserta (Mandiri Teks)'),
                'default_expected' => __('Jika wawancara murni teks mandiri tanpa pendamping, beri rating N/A beserta alasan spesifik terdokumentasi.'),
                'default_rating' => 'N/A',
                'default_na_reason' => __('Wawancara CORA dilakukan secara mandiri berbasis teks langsung oleh stakeholder tanpa pendamping akses pihak ketiga.'),
            ],
            [
                'checkpoint_id' => 'AU4',
                'dimension' => 'Authority',
                'stage' => 'Throughout',
                'title' => __('Persetujuan Eksplisit (Diam/Ketik Bukan Persetujuan)'),
                'prompt' => __('Reframe Devi Karolita: Dapatkah balasan sopan, diam, atau terus mengetik disalahartikan sebagai izin? Apakah peserta dapat melewati, menjeda, atau mengakhiri tanpa tekanan?'),
                'default_location' => __('Action Bar Persisten Room Chat & Natural Language Intent Parser'),
                'default_expected' => __('Tombol & perintah teks "skip", "pause", dan "end/stop" selalu aktif; CORA berpindah topik tanpa mendesak dan tidak pernah menyimpulkan kesediaan dari diam/chat.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'RV1',
                'dimension' => 'Revision',
                'stage' => 'Prep / Throughout',
                'title' => __('Verifikasi Operasional Perubahan Pilihan'),
                'prompt' => __('Untuk setiap pilihan terpisah, uji terima, tolak, jeda, dan ubah. Bandingkan balasan layar dengan state tersimpan di database.'),
                'default_location' => __('Backend InterviewController, Review Transkrip, & Database'),
                'default_expected' => __('Skip, Pause, Stop, dan perubahan izin langsung memperbarui state backend; mengakhiri chat dibedakan dari menarik izin riset.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'RV2',
                'dimension' => 'Revision',
                'stage' => 'Prep / On change',
                'title' => __('Pemicu Pemeriksaan Ulang (Recheck Triggers)'),
                'prompt' => __('Di titik mana tim memeriksa ulang (perubahan topik, kelelahan, kebingungan, perubahan praktik data)?'),
                'default_location' => __('Room Chat (Modal Hak & Kontak, Penawaran Jeda)'),
                'default_expected' => __('Pemicu tercatat; saat peserta bingung atau ingin berhenti sementara, sistem menawarkan jeda dan jalur kontak peneliti.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'RV3',
                'dimension' => 'Revision',
                'stage' => 'On change',
                'title' => __('Penghentian Aktivitas & Disposisi Data Saat Pilihan Berubah'),
                'prompt' => __('Ketika pilihan berubah atau sesi dihentikan, apakah aktivitas terdampak langsung berhenti dan apa yang terjadi pada data yang sudah terkumpul?'),
                'default_location' => __('Stop Sesi, Review Transkrip, & Modul Data Withdrawals'),
                'default_expected' => __('Generasi AI berhenti seketika saat Stop; peserta diarahkan memilih koreksi/redaksi, konfirmasi tanpa analisis, review nanti (held), atau pengajuan penghapusan.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
            [
                'checkpoint_id' => 'RV4',
                'dimension' => 'Revision',
                'stage' => 'Before resuming',
                'title' => __('Verifikasi Sebelum Melanjutkan & Pengulangan Review'),
                'prompt' => __('Sebelum melanjutkan dari jeda atau setelah perubahan fakta studi, apakah pengecekan ulang dilakukan dan kesiapan peserta dikonfirmasi?'),
                'default_location' => __('Tombol [Lanjutkan Wawancara] (Tanpa Auto-Resume) & Auto-Draft Consent'),
                'default_expected' => __('Tidak ada auto-resume timer; melanjutkan dari jeda memerlukan konfirmasi eksplisit peserta, dan perubahan materi studi memicu sign-off ulang.'),
                'default_rating' => '0',
                'default_na_reason' => '',
            ],
        ];

        return $defs;
    }

    public static function ensureDefaultsForProject(Project $project): Collection
    {
        $existing = self::where('project_id', $project->id)
            ->get()
            ->keyBy('checkpoint_id');

        foreach (self::checkpointDefinitions() as $def) {
            if (! $existing->has($def['checkpoint_id'])) {
                $created = self::create([
                    'project_id' => $project->id,
                    'checkpoint_id' => $def['checkpoint_id'],
                    'dimension' => $def['dimension'],
                    'location_of_info' => $def['default_location'],
                    'expected_action' => $def['default_expected'],
                    'rating' => $def['default_rating'],
                    'na_reason' => $def['default_na_reason'] ?: null,
                ]);
                $existing->put($def['checkpoint_id'], $created);
            }
        }

        $order = array_flip(array_column(self::checkpointDefinitions(), 'checkpoint_id'));

        return $existing->sortBy(fn (self $item) => $order[$item->checkpoint_id] ?? 999)->values();
    }

    /**
     * Laporan item belum selesai per dimensi (sesuai RMAR baru: "Report unresolved items by dimension; do not average away a failed check.")
     */
    public static function summarizeByDimension(Collection $evaluations): array
    {
        $dimensions = ['Reach', 'Meaning', 'Authority', 'Revision'];
        $summary = [];

        foreach ($dimensions as $dim) {
            $items = $evaluations->where('dimension', $dim)->values();
            $blocking = $items->filter(fn (self $e) => $e->isBlocking())->values();
            $summary[$dim] = [
                'total' => $items->count(),
                'resolved' => $items->count() - $blocking->count(),
                'unresolved_count' => $blocking->count(),
                'unresolved_ids' => $blocking->pluck('checkpoint_id')->all(),
            ];
        }

        return $summary;
    }
}
