<?php

namespace App\Services;

use App\Models\ProjectConsent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use ZipArchive;

class ConsentDocumentExtractorService
{
    public function __construct(
        protected GeminiClient $llm
    ) {}

    /**
     * Aturan validasi unggahan dokumen sumber AI-Consent (.pdf, .doc, .docx, .md — maks. 10 MB).
     * Menangani keunikan MIME file Markdown (.md) di Windows/Linux yang sering terdeteksi sebagai text/plain.
     */
    public static function uploadValidationRules(): array
    {
        return [
            'nullable',
            'file',
            'max:10240',
            function (string $attribute, mixed $value, \Closure $fail): void {
                if (! $value instanceof UploadedFile) {
                    return;
                }

                $ext = strtolower($value->getClientOriginalExtension());
                $allowedExts = ['pdf', 'doc', 'docx', 'md'];
                if (! in_array($ext, $allowedExts, true)) {
                    $fail(__('Format file harus berupa PDF, DOC, DOCX, atau MD (.pdf, .doc, .docx, .md).'));

                    return;
                }

                $mime = strtolower((string) $value->getMimeType());
                $allowedMimes = [
                    'application/pdf',
                    'application/x-pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/zip',
                    'application/x-zip-compressed',
                    'text/markdown',
                    'text/x-markdown',
                    'text/plain',
                    'application/octet-stream',
                    'inode/x-empty',
                ];

                if ($mime !== '' && ! in_array($mime, $allowedMimes, true)) {
                    $fail(__('Tipe file (:mime) tidak diizinkan. Unggah dokumen resmi berformat PDF, DOC, DOCX, atau MD.', ['mime' => $mime]));
                }
            },
        ];
    }

    /**
     * Ekstrak teks mentah dari dokumen PDF, DOCX, DOC, atau Markdown (.md).
     */
    public function extractTextFromFile(string $absolutePath, ?string $originalName = null): string
    {
        if (! is_file($absolutePath) || ! is_readable($absolutePath)) {
            return '';
        }

        $ext = strtolower(pathinfo($originalName ?: $absolutePath, PATHINFO_EXTENSION));

        $raw = match ($ext) {
            'md', 'markdown', 'txt' => (string) @file_get_contents($absolutePath),
            'docx' => $this->extractDocxText($absolutePath),
            'pdf' => $this->extractPdfText($absolutePath),
            'doc' => $this->extractLegacyDocText($absolutePath),
            default => '',
        };

        return $this->normalizeText($raw);
    }

    protected function extractDocxText(string $path): string
    {
        if (! class_exists(ZipArchive::class)) {
            return '';
        }

        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return '';
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (! is_string($xml) || $xml === '') {
            return '';
        }

        $xml = preg_replace('/<\/w:p>/i', "\n", $xml);
        $xml = preg_replace('/<\/w:tc>/i', ' | ', $xml);
        $xml = preg_replace('/<w:tab\b[^>]*\/>/i', "\t", $xml);
        $xml = preg_replace('/<w:br\b[^>]*\/>/i', "\n", $xml);

        return html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    protected function extractPdfText(string $path): string
    {
        // 1. Coba smalot/pdfparser jika tersedia
        if (class_exists(\Smalot\PdfParser\Parser::class)) {
            try {
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($path);
                $text = $pdf->getText();
                if (trim($text) !== '') {
                    return $text;
                }
            } catch (\Throwable $e) {
                Log::warning('Smalot PDF parser gagal, mencoba fallback', ['error' => $e->getMessage()]);
            }
        }

        // 2. Coba Python (pypdf / fitz) — sangat akurat untuk PDF universitas & tabel
        $pyScript = <<<'PY'
import sys
path = sys.argv[1]
text = ""
try:
    from pypdf import PdfReader
    reader = PdfReader(path)
    text = "\n\n".join((p.extract_text() or "") for p in reader.pages)
except Exception:
    try:
        import fitz
        doc = fitz.open(path)
        text = "\n\n".join(page.get_text("text") for page in doc)
    except Exception:
        text = ""
sys.stdout.buffer.write(text.encode("utf-8", errors="ignore"))
PY;

        foreach (['python', 'python3'] as $pyBin) {
            try {
                $process = new Process([$pyBin, '-c', $pyScript, $path]);
                $process->setTimeout(20);
                $process->run();
                if ($process->isSuccessful()) {
                    $out = trim($process->getOutput());
                    if ($out !== '') {
                        return $out;
                    }
                }
            } catch (\Throwable $e) {
                // Lanjut ke fallback berikutnya
            }
        }

        // 3. Coba pdftotext (poppler-utils pada server Linux)
        try {
            $process = new Process(['pdftotext', $path, '-']);
            $process->setTimeout(15);
            $process->run();
            if ($process->isSuccessful()) {
                $out = trim($process->getOutput());
                if ($out !== '') {
                    return $out;
                }
            }
        } catch (\Throwable $e) {
            // Lanjut ke pure PHP fallback
        }

        // 4. Fallback Pure-PHP FlateDecode stream text extractor
        return $this->extractPdfTextPurePhp($path);
    }

    protected function extractPdfTextPurePhp(string $path): string
    {
        $content = @file_get_contents($path);
        if (! is_string($content) || $content === '') {
            return '';
        }

        $chunks = [];
        if (preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $content, $matches)) {
            foreach ($matches[1] as $stream) {
                $decoded = @gzuncompress($stream);
                if ($decoded === false) {
                    $decoded = @gzinflate($stream);
                }
                if ($decoded === false) {
                    $decoded = $stream;
                }

                if (preg_match_all('/\(([^()]*)\)\s*Tj/s', $decoded, $tj)) {
                    $chunks[] = implode(' ', $tj[1]);
                }
                if (preg_match_all('/\[(.*?)\]\s*TJ/s', $decoded, $tjs)) {
                    foreach ($tjs[1] as $arr) {
                        if (preg_match_all('/\(([^()]*)\)/s', $arr, $inner)) {
                            $chunks[] = implode('', $inner[1]);
                        }
                    }
                }
            }
        }

        $text = implode("\n", $chunks);
        $text = str_replace(['\\(', '\\)', '\\\\', '\\n', '\\r', '\\t'], ['(', ')', '\\', "\n", '', ' '], $text);

        return $text;
    }

    protected function extractLegacyDocText(string $path): string
    {
        $raw = (string) @file_get_contents($path);
        if ($raw === '') {
            return '';
        }

        // Ambil segmen teks terbaca dari binary .doc
        $clean = preg_replace('/[^\x20-\x7E\r\n\t]/', ' ', $raw);

        return preg_replace('/\s{3,}/', "\n", (string) $clean);
    }

    protected function normalizeText(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $text = preg_replace('/\n{3,}/', "\n\n", (string) $text);

        return trim((string) $text);
    }

    /**
     * Gunakan LLM aktif untuk mengekstrak draf terstruktur form AI-Consent dari teks dokumen sumber
     * (Explanatory Statement & Consent Form). Hasil SELALU berstatus DRAFT dan WAJIB diperiksa manusia (ME4).
     *
     * @return array{
     *   fields: array<string, mixed>,
     *   source_media_conflict_detected: bool,
     *   ai_tool: string,
     *   ai_model: string,
     *   extracted_count: int
     * }
     */
    public function extractDraftFieldsWithLlm(string $explanatoryText, string $consentFormText = '', string $locale = 'id'): array
    {
        $combined = '';
        if (trim($explanatoryText) !== '') {
            $combined .= "=== EXPLANATORY STATEMENT ===\n" . mb_substr(trim($explanatoryText), 0, 14000) . "\n\n";
        }
        if (trim($consentFormText) !== '') {
            $combined .= "=== CONSENT FORM ===\n" . mb_substr(trim($consentFormText), 0, 8000) . "\n\n";
        }

        $sourceMediaConflict = preg_match(
            '/\b(audio[\s-]*record(ed|ing)?|video[\s-]*record(ed|ing)?|voice\s+recording|recorder\s+to\s+be\s+turned\s+off|face-to-face\/zoom|rekaman\s+(suara|audio|video)|merekam\s+(suara|audio|video))\b/iu',
            $combined
        ) === 1;

        $activeProvider = strtolower((string) config('gemini.provider', 'gemini'));
        $aiTool = $activeProvider === 'openai' ? 'CORA / OpenAI API' : 'CORA / Google Gemini';
        $aiModel = $activeProvider === 'openai'
            ? (string) config('openai.model', 'gpt-4o-mini')
            : (string) config('gemini.fast_model', 'gemini-2.5-flash');

        $isEnglish = $locale === 'en';
        $langInstruction = $isEnglish
            ? 'Write all extracted descriptions, simplified_summary, and stakeholder_opening_notice in clear, plain English.'
            : 'Tuliskan seluruh ringkasan, simplified_summary, stakeholder_opening_notice, dan deskripsi hasil ekstraksi dalam Bahasa Indonesia yang jelas, natural, dan akurat terhadap dokumen sumber (nama orang, institusi, email, nomor telepon, dan istilah resmi tetap dipertahankan apa adanya).';

        $systemPrompt = <<<SYS
You are an ethical research consent document parser for CORA (a strictly TEXT-ONLY AI requirements elicitation interview platform).
Your task is to extract structured DRAFT fields for CORA's AI-Consent form strictly from the uploaded Explanatory Statement and/or Consent Form.

CRITICAL ETHICAL & ACCURACY RULES (ME4):
1. GROUNDING ONLY: Extract ONLY facts explicitly stated in the provided documents. If a field is NOT present in the documents (for example, deletion SLA days, abandoned session retention days, or phone number), return null for that field — NEVER invent or fabricate missing facts.
2. TEXT-ONLY ADAPTATION FOR CORA: CORA is strictly TEXT-ONLY (no audio, voice, camera, photo, or video recording).
   - For `simplified_summary`, `stakeholder_opening_notice`, and `data_processed`: explicitly state that CORA is a text-only AI interview with NO audio/video/photo recording, processing chat messages into an interview transcript.
   - NEVER claim CORA records audio/video/photos.
3. OPTIONAL QUOTING LANGUAGE: If quoting is mentioned, always use conditional phrasing ("we may quote you anonymously if you agree" / "kami dapat mengutip Anda secara anonim jika Anda menyetujuinya"), NEVER coercive phrasing ("we will quote you").
4. NUMERIC FIELDS:
   - `estimated_duration_minutes`: integer only (if range like "50-60 minutes", use 60; if "up to 20 minutes", use 20; else null).
   - `transcript_review_days`: integer only (e.g., "30 days from receipt of transcript" -> 30; else null).
   - `withdrawal_deadline_days`: integer only (e.g., "up to 30 days after the interview" -> 30; else null).
   - `transcript_review_start_trigger`: one of "interview_end", "transcript_sent", "consent_signed", or null.
   - `withdrawal_start_trigger`: one of "interview_end", "transcript_confirmed", "consent_signed", or null.
5. CONTACTS:
   - Put the primary day-to-day researcher / PhD student researcher or Chief Investigator into `pic_name`, `pic_email`, `pic_phone`.
   - Put the ethics committee / complaints contact (e.g., MUHREC Executive Officer) or Chief Investigator into `alt_contact_name`, `alt_contact_email`, `alt_contact_phone`.
6. {$langInstruction}

Return STRICT JSON ONLY matching this exact schema (use null if unknown):
{
  "study_title": string|null,
  "study_purpose": string|null,
  "allowed_topics": string|null,
  "excluded_topics": string|null,
  "estimated_duration_minutes": integer|null,
  "participant_criteria": string|null,
  "risks": string|null,
  "benefits": string|null,
  "compensation": string|null,
  "pic_name": string|null,
  "pic_email": string|null,
  "pic_phone": string|null,
  "alt_contact_name": string|null,
  "alt_contact_email": string|null,
  "alt_contact_phone": string|null,
  "data_processed": string|null,
  "data_access_roles": string|null,
  "storage_location": string|null,
  "retention_period": string|null,
  "analysis_usage_desc": string|null,
  "quotes_option_enabled": boolean|null,
  "quotes_option_desc": string|null,
  "reuse_option_enabled": boolean|null,
  "reuse_option_desc": string|null,
  "transcript_review_days": integer|null,
  "transcript_review_start_trigger": string|null,
  "withdrawal_deadline_days": integer|null,
  "withdrawal_start_trigger": string|null,
  "anonymization_withdrawal_note": string|null,
  "simplified_summary": string|null,
  "stakeholder_opening_notice": string|null,
  "explanatory_statement_version": string|null,
  "consent_form_version": string|null
}
SYS;

        $response = $this->llm->chat([
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => "Extract the AI-Consent draft fields from these official source documents:\n\n" . $combined],
        ], [
            'model' => $aiModel,
            'temperature' => 0.1,
            'timeout_seconds' => 45,
            'max_retries' => 1,
        ]);

        $decoded = $this->decodeJsonObject((string) $response);
        $fields = $this->sanitizeExtractedFields($decoded, $aiModel);

        return [
            'fields' => $fields,
            'source_media_conflict_detected' => $sourceMediaConflict,
            'ai_tool' => $aiTool,
            'ai_model' => $aiModel,
            'extracted_count' => count($fields),
        ];
    }

    protected function decodeJsonObject(string $raw): array
    {
        $raw = trim($raw);
        if ($raw === '') {
            return [];
        }

        if (preg_match('/```json\s*(\{.*\})\s*```/s', $raw, $m)) {
            $raw = $m[1];
        } elseif (preg_match('/(\{.*\})/s', $raw, $m)) {
            $raw = $m[1];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    protected function sanitizeExtractedFields(array $raw, string $aiModel): array
    {
        $stringFields = [
            'study_title' => 255,
            'study_purpose' => 5000,
            'allowed_topics' => 5000,
            'excluded_topics' => 5000,
            'participant_criteria' => 5000,
            'risks' => 5000,
            'benefits' => 5000,
            'compensation' => 2000,
            'pic_name' => 255,
            'pic_phone' => 50,
            'alt_contact_name' => 255,
            'alt_contact_phone' => 50,
            'data_processed' => 5000,
            'data_access_roles' => 3000,
            'storage_location' => 255,
            'retention_period' => 255,
            'analysis_usage_desc' => 5000,
            'quotes_option_desc' => 3000,
            'reuse_option_desc' => 3000,
            'anonymization_withdrawal_note' => 5000,
            'simplified_summary' => 10000,
            'stakeholder_opening_notice' => 10000,
            'explanatory_statement_version' => 64,
            'consent_form_version' => 64,
        ];

        $clean = [];
        foreach ($stringFields as $key => $maxLen) {
            if (isset($raw[$key]) && is_string($raw[$key]) && trim($raw[$key]) !== '') {
                $clean[$key] = mb_substr(trim($raw[$key]), 0, $maxLen);
            }
        }

        // Validasi email agar tidak melanggar validasi email form
        foreach (['pic_email', 'alt_contact_email'] as $emailKey) {
            if (isset($raw[$emailKey]) && is_string($raw[$emailKey])) {
                $email = preg_replace('/\s+/', '', trim($raw[$emailKey]));
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $clean[$emailKey] = mb_substr($email, 0, 255);
                }
            }
        }

        // Integer fields
        $intRanges = [
            'estimated_duration_minutes' => [1, 480],
            'transcript_review_days' => [1, 365],
            'withdrawal_deadline_days' => [1, 3650],
        ];
        foreach ($intRanges as $intKey => [$min, $max]) {
            if (isset($raw[$intKey]) && is_numeric($raw[$intKey])) {
                $val = (int) $raw[$intKey];
                if ($val >= $min && $val <= $max) {
                    $clean[$intKey] = $val;
                }
            }
        }

        // Trigger enum validation
        $validTriggers = array_keys(ProjectConsent::TRIGGER_OPTIONS);
        foreach (['transcript_review_start_trigger', 'withdrawal_start_trigger'] as $trigKey) {
            if (isset($raw[$trigKey]) && in_array($raw[$trigKey], $validTriggers, true)) {
                $clean[$trigKey] = $raw[$trigKey];
            }
        }

        // Boolean options
        foreach (['quotes_option_enabled', 'reuse_option_enabled'] as $boolKey) {
            if (array_key_exists($boolKey, $raw) && is_bool($raw[$boolKey])) {
                $clean[$boolKey] = $raw[$boolKey];
            }
        }

        // Selalu set ai_provider yang aktif jika belum ada
        $activeProvider = strtolower((string) config('gemini.provider', 'gemini'));
        $clean['ai_provider'] = $activeProvider === 'openai'
            ? "OpenAI API ({$aiModel})"
            : "Google Gemini ({$aiModel})";

        return $clean;
    }
}
