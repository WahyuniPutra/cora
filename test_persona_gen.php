<?php

use App\Models\User;
use App\Models\Project;
use App\Models\Ticket;
use App\Models\Stakeholder;
use App\Services\PersonaService;
use App\Services\RagService;
use Illuminate\Support\Facades\Log;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// 1. Setup Data
echo "Setting up data...\n";
$admin = User::where('email', 'admin@admin.com')->first();
if (!$admin) {
    $admin = User::create([
        'name' => 'Admin Test',
        'email' => 'admin@admin.com',
        'password' => bcrypt('password'),
        'role' => 'admin'
    ]);
}

$project = Project::firstOrCreate(
    ['name' => 'Sistem Informasi Perpustakaan Desa'],
    [
        'description' => 'Sistem untuk mengelola peminjaman buku dan anggota perpustakaan desa.',
        'user_id' => $admin->id
    ]
);

$ticket = Ticket::firstOrCreate(
    ['code' => 'TICKET-PERPUS'],
    [
        'project_id' => $project->id,
        'label' => 'Kepala Perpustakaan',
        'goal' => 'Memahami alur peminjaman buku manual saat ini'
    ]
);

$user = User::where('email', 'slamet.riyadi@gmail.com')->first();
if (!$user) {
    $user = User::create([
        'name' => 'Slamet Riyadi',
        'email' => 'slamet.riyadi@gmail.com',
        'password' => bcrypt('password'),
        'role' => 'user',
        'date_of_birth' => '2006-05-15', // 20 tahun di 2026
        'education' => 'SMA',
        'position' => 'Siswa'
    ]);
} else {
    // Ensure DOB exists for test
    $user->update([
        'date_of_birth' => '2006-05-15',
        'education' => 'SMA',
        'position' => 'Siswa'
    ]);
}

$stakeholder = Stakeholder::updateOrCreate(
    [
        'user_id' => $user->id,
        'project_id' => $project->id,
    ],
    [
        'ticket_id' => $ticket->id,
        'role_label' => 'Siswa',
        // 'background' => '...', // REMOVED legacy field
        'daily_routine' => 'Saya siswa yang sering mencari buku pelajaran dan referensi tambahan.',
        'current_constraints' => 'Saya merasa pencarian buku manual memakan waktu lama.',
        'future_expectations' => 'Saya ingin bisa mencari dan memesan buku melalui aplikasi.',
        'tech_literacy' => 'High (Mahir) - Terbiasa dengan sistem digital/aplikasi baru',
    ]
);

echo "Stakeholder ID: " . $stakeholder->id . "\n";

// 2. Run Generation
echo "Generating Persona...\n";

try {
    // Force generation by deleting old persona if exists
    $stakeholder->personas()->delete();
    
    // Mock GeminiClient
    $mockLlm = new class extends \App\Services\GeminiClient {
        public function __construct() {}
        public function chat(array $messages, array $params = []): string {
            $content = $messages[0]['content'] ?? '';
            $userContent = $messages[1]['content'] ?? ($messages[0]['content'] ?? ''); 
            
            // Check which prompt it is (Evaluation or Generation)
            
            // 1. Evaluation Check (Look for "Persona Quality Auditor")
            if (str_contains($userContent, 'Persona Quality Auditor') || str_contains($content, 'Persona Quality Auditor')) {
                echo "[MOCK] Evaluating Persona Quality...\n";
                // Return a High Score (9/10)
                return json_encode([
                    "scores" => ["CE" => 9, "AE" => 9, "NC" => 9, "SP" => 8, "CS" => 10],
                    "reasoning" => "Struktur ilmiah lengkap. Cognitive dan Affective empathy terpisah dengan baik. Bahasa natural.",
                    "final_rating_1_to_10" => 9
                ]);
            }
            
            // 2. Generation Check (Look for "CONTEXT MANAGER")
            if (str_contains($content, 'CONTEXT MANAGER') || str_contains($content, 'Proto-Persona')) {
                echo "[MOCK] Generating Persona...\n";
                // Return the NEW Scientific JSON structure
                return json_encode([
                    "json_schema" => [
                        "language" => "Indonesia",
                        "result" => [
                            "scientific_struct" => [
                                "cognitive_empathy" => [
                                    "mental_model" => "Saya sangat menghargai efisiensi waktu. Saya percaya teknologi harus memudahkan akses informasi, bukan menghambatnya.",
                                    "goals" => ["Mendapatkan buku dengan cepat", "Nilai akademik bagus", "Akses referensi luas"]
                                ],
                                "affective_empathy" => [
                                    "pain_points" => ["Pencarian manual lama", "Stok buku tidak jelas", "Antrian panjang"],
                                    "fears" => ["Kehabisan buku penting", "Nilai turun karena kurang referensi", "Sistem down saat butuh"],
                                    "motivations" => ["Ingin jadi juara kelas", "Ingin kemudahan akses", "Ingin sistem modern"]
                                ]
                            ],
                            "narative" => "Andi (18 tahun) adalah siswa berprestasi yang sangat sibuk. Ia frustrasi dengan sistem perpustakaan lama yang lambat dan sering membuatnya kehabisan buku referensi penting.",
                            "quote" => "Saya butuh buku sekarang, bukan besok. Kenapa tidak bisa pesan lewat HP saja?",
                            "full_name" => "Andi Pratama",
                            "demographics" => [
                                "age" => 18,
                                "occupation" => "Siswa SMA",
                                "education" => "SMA",
                                "marital_status" => "Belum Menikah"
                            ]
                        ],
                        "taxonomy" => [
                            "domain" => ["key" => "education", "label" => "Pendidikan"],
                            "detail" => "Siswa SMA yang digital native dan butuh kecepatan akses."
                        ]
                    ]
                ]);
            }
            
            return "{}";
        }
    };
    
    // Inject mock LLM into RagService
    $ragService = new RagService($mockLlm);
    
    // Inject mock LLM and RagService into PersonaService
    $service = new PersonaService($mockLlm, $ragService);

    $persona = $service->ensurePersonaForStakeholderProject($stakeholder);
    
    echo "Persona Generated ID: " . $persona->id . "\n";
    
    // Verify Content
    $content = $persona->content;
    if (is_string($content)) $content = json_decode($content, true);
    
    echo "Check Structure:\n";
    if (isset($content['json_schema']['result']['scientific_struct'])) {
        echo "[OK] scientific_struct found.\n";
        $struct = $content['json_schema']['result']['scientific_struct'];
        echo "   - Mental Model: " . substr($struct['cognitive_empathy']['mental_model'], 0, 50) . "...\n";
        echo "   - Pain Points: " . implode(", ", $struct['affective_empathy']['pain_points']) . "\n";
    } else {
        echo "[FAIL] scientific_struct NOT found!\n";
    }

    if (isset($content['json_schema']['result']['demographics'])) {
        echo "[OK] demographics found.\n";
        echo "   - Name: " . $content['json_schema']['result']['full_name'] . "\n";
        echo "   - Age: " . $content['json_schema']['result']['demographics']['age'] . "\n";
        echo "   - Education: " . $content['json_schema']['result']['demographics']['education'] . "\n";
        echo "   - Occupation: " . $content['json_schema']['result']['demographics']['occupation'] . "\n";
    } else {
        echo "[FAIL] demographics NOT found!\n";
    }
    
    // Verify RAG
    if ($persona->ragPersona) {
        echo "Persona SAVED to RAG (Success)!\n";
        echo "RAG ID: " . $persona->ragPersona->id . "\n";
        echo "RAG Rating: " . $persona->ragPersona->rating . "\n";
        echo "RAG Tags: " . $persona->ragPersona->tags . "\n";
        
        // Check if tags include affective empathy keywords
        if (str_contains($persona->ragPersona->tags, 'lama') || str_contains($persona->ragPersona->tags, 'referensi')) {
             echo "[OK] Tags contain affective keywords.\n";
        }
    } else {
        echo "Persona NOT saved to RAG (Check evaluation logic).\n";
    }
    
} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
