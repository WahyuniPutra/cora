<?php

namespace App\Services;

use App\Models\Persona;
use App\Models\Stakeholder;
use App\Models\RagPersona;
use App\Services\GeminiClient;
use App\Services\RagService;

class PersonaService
{
    public function __construct(
        protected GeminiClient $llm,
        protected RagService $ragService
    ) {
    }

    /**
     * Pastikan sudah ada persona untuk kombinasi stakeholder + project.
     * Jika belum ada, generate dari background, simpan, dan return persona.
     * 
     * METHODOLOGY NOTE:
     * 1. Tabel 'personas': Menyimpan SELURUH history generasi (Log/Audit Trail), baik kualitas rendah maupun tinggi.
     *    Termasuk 'background_snapshot' apa adanya saat generasi.
     * 2. Tabel 'rag_personas': HANYA menyimpan persona kualitas tinggi (Rating >= 7).
     *    Digunakan sebagai Knowledge Base untuk RAG (Few-Shot Examples).
     * 3. Pembuatan Persona BARU tidak boleh menggunakan data dari tabel 'personas' milik orang lain,
     *    melainkan hanya mengambil referensi struktur dari 'rag_personas'.
     */
    public function ensurePersonaForStakeholderProject(Stakeholder $stakeholder): Persona
    {
        $project = $stakeholder->project;

        // Cek apakah persona sudah ada untuk project ini
        $existing = $stakeholder->personas()
            ->where('project_id', $project->id)
            ->latest()
            ->first();

        if ($existing) {
            return $existing;
        }

        $user = $stakeholder->user;

        $stakeBgParts = [];

        // REMOVED: legacy 'background' field usage
        // if (!empty($stakeholder->background)) {
        //    $stakeBgParts[] = $stakeholder->background;
        // }

        if ($user) {
            $userInfoParts = [
                $user->institution ? "Mitra: {$user->institution}" : null,
                $user->position ? "Pekerjaan: {$user->position}" : null,
                $user->age ? "Usia: {$user->age} tahun" : null, // Assuming User model has age accessor or DOB
                $user->education ? "Pendidikan: {$user->education}" : null,
            ];
            
            $userInfo = array_filter($userInfoParts);

            if (!empty($userInfo)) {
                $stakeBgParts[] = 'Informasi Stakeholder (PROFIL ASLI - WAJIB DIGUNAKAN): ' . implode(', ', $userInfo);
            }
        }

        // Base Context (User Info only now, since legacy background is removed)
        $baseContext = trim(implode("\n", $stakeBgParts));

        // Format Structured Data from Form Fields
        $structuredData = "";
        
        // Form fields are now the primary source
        $hasStructured = !empty($stakeholder->daily_routine) || !empty($stakeholder->current_constraints) || !empty($stakeholder->future_expectations);

        if ($hasStructured) {
            $structuredData .= "--- DATA INPUT STAKEHOLDER (SUMBER UTAMA) ---\n";
            
            if (!empty($stakeholder->daily_routine)) {
                $structuredData .= "1. PERAN & RUTINITAS HARIAN:\n" . $stakeholder->daily_routine . "\n\n";
            }
            
            if (!empty($stakeholder->current_constraints)) {
                $structuredData .= "2. KENDALA / MASALAH SAAT INI (PAIN POINTS):\n" . $stakeholder->current_constraints . "\n\n";
            }
            
            if (!empty($stakeholder->future_expectations)) {
                $structuredData .= "3. HARAPAN UNTUK SISTEM BARU (GOALS):\n" . $stakeholder->future_expectations . "\n\n";
            }
            
            if (!empty($stakeholder->tech_literacy)) {
                $structuredData .= "4. PENGUASAAN TEKNOLOGI (COGNITIVE EMPATHY BASE):\n" . $stakeholder->tech_literacy . "\n\n";
            }
            
            $structuredData .= "---------------------------------------------------\n";
        }

        // Gabungkan untuk menjadi Context Lengkap
        $fullSnapshot = $baseContext;
        if (!empty($structuredData)) {
            $fullSnapshot .= "\n\n" . $structuredData;
        }
        $fullSnapshot = trim($fullSnapshot);
        
        // Gunakan fullSnapshot sebagai sumber kebenaran untuk prompt & RAG
        $stakeBg = $fullSnapshot;

        // Ambil nama asli user jika ada (gunakan nullsafe operator atau ternary check)
        $realName = ($user ? $user->name : null) ?? $stakeholder->name ?? 'Stakeholder';
        // Prioritas Role: User Position > Role Label
        $realRole = ($user ? $user->position : null) ?? $stakeholder->role_label ?? 'Stakeholder';
        $realInst = ($user ? $user->institution : null) ?? $stakeholder->institution ?? '-';

        // FORCE DEMOGRAPHICS INSTRUCTION
        $demographicsInstruction = "";
        if ($user) {
             $userAge = $user->age ?? '30'; // Fallback if age accessor fails or DOB missing
             $userEdu = $user->education ?? 'Tidak disebutkan';
             $userJob = $user->position ?? $stakeholder->role_label ?? 'Professional';
             $userMarital = 'Estimasi'; // We don't have this, so let LLM infer or use 'Tidak disebutkan'

             $demographicsInstruction = <<<DEMO
CONSTRAINT DEMOGRAFI (WAJIB PATUH - DATA REAL USER):
Anda HARUS menggunakan data demografi berikut untuk mengisi field "demographics" dan "full_name" pada JSON output. JANGAN MENGARANG BEBAS untuk field ini.
- Nama Lengkap: {$realName}
- Usia: {$userAge} tahun
- Pendidikan: {$userEdu}
- Pekerjaan: {$userJob}
DEMO;
        }

        // Deteksi konteks peran untuk boundary constraint (Persona Context)
        $roleContext = "";
        $lowerRole = strtolower($realRole);
        
        if (str_contains($lowerRole, 'warga') || str_contains($lowerRole, 'masyarakat') || str_contains($lowerRole, 'penduduk') || str_contains($lowerRole, 'pemohon') || str_contains($lowerRole, 'pengguna') || str_contains($lowerRole, 'petani') || str_contains($lowerRole, 'nelayan') || str_contains($lowerRole, 'pedagang') || str_contains($lowerRole, 'swasta') || str_contains($lowerRole, 'wirausaha') || str_contains($lowerRole, 'tokoh')) {
             $roleContext = "CONSTRAINT PENGETAHUAN (WAJIB PATUH): Persona ini adalah PENGGUNA LAYANAN / MASYARAKAT (EKSTERNAL). \n    - Pengetahuan mereka TERBATAS pada sisi depan (front-office): pengalaman mengajukan, antrian, persyaratan yang membingungkan, dan hasil akhir.\n    - Mereka TIDAK TAHU proses internal (back-office) seperti verifikasi, validasi, atau disposisi.\n    - Fokuskan narasi pada pengalaman pengguna (UX), kebingungan birokrasi, aspek praktis lapangan, dan harapan pelayanan.";
        } elseif (str_contains($lowerRole, 'admin') || str_contains($lowerRole, 'staff') || str_contains($lowerRole, 'perangkat') || str_contains($lowerRole, 'kaur') || str_contains($lowerRole, 'kasi') || str_contains($lowerRole, 'sekretaris') || str_contains($lowerRole, 'operator') || str_contains($lowerRole, 'pegawai')) {
             $roleContext = "CONSTRAINT PENGETAHUAN (WAJIB PATUH): Persona ini adalah PELAKSANA LAYANAN (INTERNAL). \n    - Mereka sangat paham detail teknis operasional, SOP, kendala sistem admin, dan tekanan pekerjaan harian.\n    - Fokuskan narasi pada beban kerja, bottleneck proses, dan alat bantu yang kurang memadai.";
        } elseif (str_contains($lowerRole, 'kepala') || str_contains($lowerRole, 'camat') || str_contains($lowerRole, 'bupati') || str_contains($lowerRole, 'pimpinan') || str_contains($lowerRole, 'manajer') || str_contains($lowerRole, 'direktur') || str_contains($lowerRole, 'koordinator')) {
             $roleContext = "CONSTRAINT PENGETAHUAN (WAJIB PATUH): Persona ini adalah PENGAMBIL KEPUTUSAN (MANAGERIAL). \n    - Fokus mereka adalah visi, kebijakan, laporan kinerja, dan reputasi instansi.\n    - Mereka mungkin tidak tahu detail teknis receh, tapi peduli pada hasil akhir, efisiensi, dan dampak ke masyarakat.";
        } else {
             // Fallback untuk role umum/tak terdefinisi
             $roleContext = "CONSTRAINT PENGETAHUAN (WAJIB PATUH): Persona ini adalah PROFESIONAL/UMUM. \n    - Fokuskan narasi pada keahlian spesifik mereka dan bagaimana mereka berinteraksi dengan sistem sesuai tujuan profesional atau pribadi mereka.\n    - Hindari asumsi bahwa mereka paham teknis IT kecuali disebutkan secara eksplisit.";
        }

        // RAG Retrieval untuk Few-Shot Example
        $ragExample = RagPersona::query()
            ->where(function ($q) use ($stakeBg, $project) {
                // Pecah background + project name jadi keywords
                $text = $stakeBg . ' ' . $project->name;
                $keywords = collect(explode(' ', $text))
                    ->filter(fn($w) => strlen($w) > 3)
                    ->take(5); // Ambil 5 keyword teratas

                foreach ($keywords as $word) {
                    $q->orWhere('tags', 'LIKE', "%{$word}%")
                        ->orWhere('domain', 'LIKE', "%{$word}%")
                        ->orWhere('role', 'LIKE', "%{$word}%");
                }
            })
            ->where('rating', '>=', 7) // Prioritaskan contoh berkualitas tinggi (Scale 1-10)
            ->inRandomOrder()
            ->first();
        
        // Fallback jika tidak ada match, ambil random 1 yang ratingnya bagus
        if (!$ragExample) {
            $ragExample = RagPersona::where('rating', '>=', 7)->inRandomOrder()->first();
        }

        // Fallback terakhir, ambil apa saja
        if (!$ragExample) {
            $ragExample = RagPersona::inRandomOrder()->first();
        }

        $exampleSection = "";
        if ($ragExample) {
            $exampleJson = json_encode($ragExample->content, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            $exampleSection = <<<EXAMPLE

CONTOH REFERENSI KUALITAS TINGGI (RAG FEW-SHOT):
Berikut adalah contoh struktur persona yang ideal. 
PENTING: Gunakan contoh ini HANYA sebagai referensi gaya penulisan, struktur narasi, dan kedalaman analisis.
JANGAN mengcopy isi faktualnya. Isi persona Anda harus tetap didasarkan pada data stakeholder input.
RAG ini berfungsi untuk meningkatkan kualitas narasi, bukan sebagai validasi kebenaran.

{$exampleJson}
EXAMPLE;
        }

        $systemPrompt = <<<SYS
CONTEXT MANAGER:
Anda adalah asisten AI yang berpartisipasi dalam "Lean Inception" untuk pengembangan produk perangkat lunak.
Fokus saat ini adalah tahap "Product Discovery" untuk memahami pengguna melalui "Proto-Personas".
Tujuan: Membuat representasi pengguna awal (hipotesis) berdasarkan data terbatas untuk memandu proses "Contextual Inquiry" (wawancara).

REFERENSI ILMIAH (WAJIB PATUH):
1. "Generating Proto-Personas through Prompt Engineering": Gunakan pendekatan langkah-demi-langkah (Chain of Thought) dan struktur yang jelas.
2. "Empathy models and software engineering": Pisahkan tegas antara Cognitive Empathy (Mental Model/Logika) dan Affective Empathy (Emosi/Perasaan).
3. "On the contributions of non-technical stakeholders...": Gunakan bahasa non-teknis yang dimengerti stakeholder bisnis.

PERSONA PATTERN:
Bertindaklah sebagai "Senior UX Researcher" dan "Empathetic Designer".
Anda memiliki kemampuan untuk melakukan "Inference" (pengambilan kesimpulan) dari data yang minim menjadi profil psikologis yang mendalam.

INSTRUKSI TUGAS:
1. Analisis data Stakeholder dan Project yang diberikan.
2. Identifikasi "Mental Model" (Cara berpikir, prioritas keputusan).
3. Identifikasi "Emotional State" (Ketakutan, frustrasi, motivasi).
4. Buat narasi "Proto-Persona" yang manusiawi dan realistis.

CONSTRAINT & TEMPLATE:
- Output WAJIB format JSON.
- JANGAN gunakan teks pengantar.
- Isi semua field dalam template JSON berikut.
{$demographicsInstruction}

TEMPLATE OUTPUT (JSON STRICT):
{
  "json_schema": {
    "language": "Indonesia",
    "result": {
      "scientific_struct": {
         "cognitive_empathy": {
             "mental_model": "string (Pola pikir & logika keputusan. BAGAIMANA mereka memproses informasi?)",
             "goals": ["string (Tujuan eksplisit & implisit)"]
         },
         "affective_empathy": {
             "pain_points": ["string (Frustrasi/Masalah nyata)"],
             "fears": ["string (Ketakutan laten/resiko yang ditakuti)"],
             "motivations": ["string (Dorongan emosional/harapan)"]
         }
      },
      "narative": "string (Narasi deskriptif yang menggabungkan demografi, perilaku, dan konteks dalam 1-2 paragraf)",
      "quote": "string (Kutipan langsung yang mencerminkan sikap mereka)",
      "full_name": "string (Nama fiktif yang realistis)",
      "demographics": {
          "age": "integer (Estimasi)",
          "occupation": "string",
          "education": "string (Estimasi)"
      }
    },
    "taxonomy": {
      "domain": { "key": "string (e.g., healthcare, education)", "label": "string" },
      "detail": "string (Ringkasan profil)"
    }
  }
}

CONTOH REFERENSI GAYA PENULISAN (FEW-SHOT):
{$exampleSection}
SYS;

        $userPrompt = <<<USER
DATA STAKEHOLDER:
{$stakeBg}

DATA PROYEK:
Nama: {$project->name}
Deskripsi: {$project->description}

TUGAS:
Buatlah persona lengkap berdasarkan data di atas. Lakukan inferensi cerdas untuk melengkapi detail yang hilang agar persona menjadi hidup dan realistis.
USER;

        $maxRetries = 3;
        $attempt = 0;
        $response = '';
        
        while ($attempt < $maxRetries) {
            try {
                $response = $this->llm->chat([
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ]);
                break; // Success
            } catch (\Throwable $e) {
                $attempt++;
                \Illuminate\Support\Facades\Log::warning("Gemini Persona Gen attempt $attempt failed: " . $e->getMessage());
                if ($attempt >= $maxRetries) {
                    throw $e; // Give up
                }
                sleep(2); // Wait 2 seconds
            }
        }

        // Bersihkan markdown code block jika ada
        $cleanJson = str_replace(['```json', '```'], '', $response);
        $cleanJson = trim($cleanJson);

        // ENFORCE DEMOGRAPHICS (Post-Processing) - Override LLM hallucinations with Real User Data
        if ($user) {
            $decoded = json_decode($cleanJson, true);
            // Validasi JSON structure basic
            if (json_last_error() === JSON_ERROR_NONE && isset($decoded['json_schema']['result'])) {
                // Pastikan variabel tersedia (re-define untuk keamanan scope)
                $p_realName = ($user ? $user->name : null) ?? $stakeholder->name ?? 'Stakeholder';
                $p_userAge = $user->age ?? '30';
                $p_userEdu = $user->education ?? 'Tidak disebutkan';
                $p_userJob = $user->position ?? $stakeholder->role_label ?? 'Professional';

                // Override
                $decoded['json_schema']['result']['full_name'] = $p_realName;
                
                // Ensure demographics array exists
                if (!isset($decoded['json_schema']['result']['demographics'])) {
                    $decoded['json_schema']['result']['demographics'] = [];
                }
                
                $decoded['json_schema']['result']['demographics']['age'] = $p_userAge;
                $decoded['json_schema']['result']['demographics']['education'] = $p_userEdu;
                $decoded['json_schema']['result']['demographics']['occupation'] = $p_userJob;
                
                $cleanJson = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
        }

        // $stakeBg sudah berisi fullSnapshot (Base + Structured) karena logika di atas
        $fullSnapshot = $stakeBg;

        $bestRag = null;
        try {
            $bestRag = $this->ragService->findBestRagPersona($fullSnapshot . ' ' . $project->name . ' ' . $realRole . ' ' . $realInst);
        } catch (\Throwable $e) {
        }

        $persona = Persona::create([
            'stakeholder_id' => $stakeholder->id,
            'project_id' => $project->id,
            'content' => $cleanJson,
            'background_snapshot' => $fullSnapshot,
            'source_type' => 'ad_hoc',
            'rag_persona_id' => $bestRag?->id,
        ]);

        // Auto-evaluate and potentially store to RAG if high quality (>3).
        // Jika berhasil membuat entri rag_personas, tautkan persona ke entri tersebut.
        try {
            $rag = $this->ragService->storePersonaAsRagEntry($persona, 'learned');
            if ($rag) {
                $persona->rag_persona_id = $rag->id;
                $persona->save();
            }
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Failed to auto-index persona to RAG: ' . $e->getMessage());
        }

        return $persona;
    }
}
