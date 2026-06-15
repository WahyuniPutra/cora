<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class PersonaPerceptionScaleService
{
    public function __construct(
        protected GeminiClient $llm
    ) {}

    /**
     * PPS constructs and items adapted from Salminen et al. (2020).
     */
    public function getConstructs(): array
    {
        return [
            'credibility' => [
                'label' => 'Credibility',
                'definition' => 'Mengukur seberapa kredibel, realistis, dan autentik persona dipersepsikan.',
                'items' => [
                    'credibility_1' => 'The persona seems like a real person.',
                    'credibility_2' => 'I have met people like this persona.',
                    'credibility_3' => 'The picture of the persona looks authentic.',
                    'credibility_4' => 'The persona seems to have a personality.',
                ],
            ],
            'consistency' => [
                'label' => 'Consistency',
                'definition' => 'Mengukur konsistensi informasi di dalam profil persona.',
                'items' => [
                    'consistency_1' => 'The quotes of the persona match other information shown in the persona profile.',
                    'consistency_2' => 'The picture of the persona matches other information shown in the persona profile.',
                    'consistency_3' => 'The persona information seems consistent.',
                    'consistency_4' => "The persona's demographic information (age, gender, country) corresponds with other information shown in the persona profile.",
                ],
            ],
            'completeness' => [
                'label' => 'Completeness',
                'definition' => 'Mengukur sejauh mana persona memuat informasi esensial yang dibutuhkan.',
                'items' => [
                    'completeness_1' => 'The persona profile is detailed enough to make decisions about the customers it describes.',
                    'completeness_2' => 'The persona profile seems complete.',
                    'completeness_3' => 'The persona profile provides enough information to understand the people it describes.',
                    'completeness_4' => 'The persona profile is not missing vital information.',
                ],
            ],
            'clarity' => [
                'label' => 'Clarity',
                'definition' => 'Mengukur kejelasan penyajian informasi persona.',
                'items' => [
                    'clarity_1' => 'The information about the persona is well presented.',
                    'clarity_2' => 'The text in the persona profile is clear enough to read.',
                    'clarity_3' => 'The information in the persona profile is easy to understand.',
                    'clarity_4' => 'The persona is memorable.',
                ],
            ],
            'likability' => [
                'label' => 'Likability',
                'definition' => 'Mengukur seberapa disukai persona oleh evaluator.',
                'items' => [
                    'likability_1' => 'I find this persona likable.',
                    'likability_2' => 'I could be friends with this persona.',
                    'likability_3' => 'This persona feels like someone I could spend time with.',
                    'likability_4' => 'This persona is interesting.',
                ],
            ],
            'empathy' => [
                'label' => 'Empathy',
                'definition' => 'Mengukur kemampuan evaluator untuk memahami dan berempati dengan persona.',
                'items' => [
                    'empathy_1' => 'I feel like I understand this persona.',
                    'empathy_2' => 'I feel strong ties to this persona.',
                    'empathy_3' => 'I can imagine a day in the life of this persona.',
                ],
            ],
            'similarity' => [
                'label' => 'Similarity',
                'definition' => 'Mengukur kemiripan yang dirasakan evaluator terhadap persona.',
                'items' => [
                    'similarity_1' => 'This persona feels similar to myself.',
                    'similarity_2' => 'The persona and I think alike.',
                    'similarity_3' => 'The persona and I share similar interests.',
                    'similarity_4' => 'I believe I would agree with this persona on most matters.',
                ],
            ],
            'willingness_to_use' => [
                'label' => 'Willingness to Use',
                'definition' => 'Mengukur kemauan evaluator untuk memakai persona dalam tugas nyata.',
                'items' => [
                    'wtu_1' => 'I would make use of this persona in my task.',
                    'wtu_2' => 'I would like to know more about this persona.',
                    'wtu_3' => 'I can imagine ways to make use of the persona information in my task.',
                    'wtu_4' => 'This persona would improve my ability to make decisions about the customers it describes.',
                ],
            ],
        ];
    }

    public function getItemKeys(): array
    {
        $keys = [];

        foreach ($this->getConstructs() as $construct) {
            $keys = array_merge($keys, array_keys($construct['items']));
        }

        return $keys;
    }

    public function getValidationRules(): array
    {
        $rules = [];

        foreach ($this->getItemKeys() as $key) {
            $rules["responses.$key"] = ['required', 'integer', 'between:1,7'];
        }

        return $rules;
    }

    public function scoreResponses(array $responses): array
    {
        $constructScores = [];
        $allScores = [];

        foreach ($this->getConstructs() as $constructKey => $construct) {
            $itemScores = [];
            $totalItemCount = count($construct['items']);

            foreach (array_keys($construct['items']) as $itemKey) {
                if (! array_key_exists($itemKey, $responses)) {
                    continue;
                }

                if ($responses[$itemKey] === null || $responses[$itemKey] === 'N/A') {
                    continue;
                }

                $score = (int) $responses[$itemKey];
                $itemScores[$itemKey] = $score;
                $allScores[] = $score;
            }

            $average = count($itemScores) > 0
                ? round(array_sum($itemScores) / count($itemScores), 2)
                : null;

            $constructScores[$constructKey] = [
                'label' => $construct['label'],
                'average' => $average,
                'item_count' => count($itemScores),
                'applicable_item_count' => count($itemScores),
                'total_item_count' => $totalItemCount,
                'na_item_count' => $totalItemCount - count($itemScores),
            ];
        }

        $overall = count($allScores) > 0
            ? round(array_sum($allScores) / count($allScores), 2)
            : null;

        return [
            'construct_scores' => $constructScores,
            'overall_score' => $overall,
        ];
    }

    public function summarizeEvaluations(iterable $evaluations): array
    {
        $collection = $evaluations instanceof Collection ? $evaluations : collect($evaluations);
        $count = $collection->count();
        $constructs = $this->getConstructs();

        $constructAverages = [];
        foreach (array_keys($constructs) as $constructKey) {
            $values = $collection
                ->pluck("construct_scores.$constructKey.average")
                ->filter(fn ($value) => $value !== null)
                ->map(fn ($value) => (float) $value)
                ->values();

            $constructAverages[$constructKey] = [
                'label' => $constructs[$constructKey]['label'],
                'average' => $values->isNotEmpty()
                    ? round($values->avg(), 2)
                    : null,
            ];
        }

        return [
            'count' => $count,
            'overall_average' => $count > 0
                ? round((float) $collection->avg('overall_score'), 2)
                : null,
            'construct_averages' => $constructAverages,
        ];
    }

    public function getDefaultTaskContext(): string
    {
        return 'mengambil keputusan desain dan pengembangan sistem berdasarkan persona';
    }

    public function getPassingOverallScore(): float
    {
        return 5.5;
    }

    public function getImageDependentItems(): array
    {
        return [
            'credibility_3',
            'consistency_2',
        ];
    }

    public function getAdaptationNote(): string
    {
        return 'PPS diadaptasi untuk persona text-only. Item berbasis gambar ditandai N/A dan tidak dihitung dalam skor.';
    }

    public function evaluateWithLlm(array $personaContent, string $originalInput = '', ?string $taskContext = null): array
    {
        $taskContext ??= $this->getDefaultTaskContext();
        $hasVisual = $this->personaHasVisualRepresentation($personaContent);
        $prompt = $this->buildEvaluationPrompt($personaContent, $originalInput, $taskContext, $hasVisual);
        $model = (string) config('gemini.fast_model', config('gemini.model', 'gemini-2.5-flash'));

        try {
            $response = $this->llm->chat([
                ['role' => 'user', 'content' => $prompt],
            ], [
                'model' => $model,
                'temperature' => 0.1,
                'top_p' => 0.8,
                'timeout_seconds' => 60,
                'max_retries' => 2,
                'base_delay_ms' => 750,
            ]);

            $parsed = $this->parseEvaluationResponse($response);
            $responses = $this->normalizeResponses($parsed['responses'] ?? [], $hasVisual);
            $scores = $this->scoreResponses($responses);

            return [
                'task_context' => $taskContext,
                'responses' => $responses,
                'construct_scores' => $scores['construct_scores'],
                'overall_score' => $scores['overall_score'] ?? 4.0,
                'rating_1_to_10' => $this->convertOverallScoreToTenPoint($scores['overall_score'] ?? 4.0),
                'reasoning' => $parsed['reasoning'] ?? 'Evaluasi PPS otomatis berhasil dihitung oleh LLM.',
                'llm_model' => $this->normalizeChatModelName($model),
                'adaptation_note' => ! $hasVisual ? $this->getAdaptationNote() : null,
                'has_visual' => $hasVisual,
                'raw_result' => $parsed,
            ];
        } catch (\Throwable $e) {
            Log::warning('Failed to evaluate persona with PPS', [
                'error' => $e->getMessage(),
            ]);

            $responses = $this->getNeutralResponses($hasVisual);
            $scores = $this->scoreResponses($responses);

            return [
                'task_context' => $taskContext,
                'responses' => $responses,
                'construct_scores' => $scores['construct_scores'],
                'overall_score' => $scores['overall_score'] ?? 4.0,
                'rating_1_to_10' => $this->convertOverallScoreToTenPoint($scores['overall_score'] ?? 4.0),
                'reasoning' => 'LLM gagal memberikan audit PPS, sehingga sistem memakai skor netral sebagai fallback.',
                'llm_model' => $this->normalizeChatModelName($model),
                'adaptation_note' => ! $hasVisual ? $this->getAdaptationNote() : null,
                'has_visual' => $hasVisual,
                'raw_result' => [
                    'error' => $e->getMessage(),
                ],
            ];
        }
    }

    protected function normalizeChatModelName(string $model): string
    {
        $model = trim($model);
        if ($model === '' || $model === 'gemini-flash-latest' || $model === 'gemini-2.0-flash' || $model === 'gemini-1.5-flash') {
            return 'gemini-2.5-flash';
        }

        return $model;
    }

    public function convertOverallScoreToTenPoint(float $overallScore): int
    {
        $normalized = round(($overallScore / 7) * 10);

        return max(1, min(10, (int) $normalized));
    }

    protected function buildEvaluationPrompt(array $personaContent, string $originalInput, string $taskContext, bool $hasVisual): string
    {
        $constructs = $this->getConstructs();
        $constructPayload = [];

        foreach ($constructs as $constructKey => $construct) {
            $constructPayload[$constructKey] = [
                'label' => $construct['label'],
                'definition' => $construct['definition'],
                'items' => $construct['items'],
            ];
        }

        $constructJson = json_encode($constructPayload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $personaJson = json_encode($personaContent, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $imageDependentJson = json_encode($this->getImageDependentItems(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $visualInstruction = $hasVisual
            ? 'Persona memiliki representasi visual, jadi item berbasis gambar tetap harus diberi skor 1-7.'
            : 'Persona TIDAK memiliki representasi visual. Untuk item berbasis gambar, kembalikan null (N/A) dan jangan dipaksa memberi skor 1-7.';

        return <<<PROMPT
Anda adalah auditor otomatis untuk mengevaluasi kualitas persona menggunakan Persona Perception Scale (PPS) dari Salminen et al. (2020).

TUJUAN:
- Nilai persona seolah-olah Anda adalah evaluator ahli yang akan memakai persona ini untuk {$taskContext}.
- Gunakan item PPS asli sebagai instrumen scoring.
- Berikan skor Likert 1-7 untuk SETIAP item.
- 1 = sangat tidak setuju, 7 = sangat setuju.

ATURAN PENTING:
- Nilai hanya berdasarkan informasi yang benar-benar ada pada persona.
- Jangan mengarang bukti yang tidak muncul di persona.
- Jika persona tidak menampilkan elemen tertentu yang menjadi syarat item, jangan mengarang. Gunakan null hanya jika item memang tidak applicable.
- Untuk konstruk consistency, bandingkan persona dengan INPUT DATA ASLI.
- Output harus JSON saja tanpa markdown.
- {$visualInstruction}

INPUT DATA ASLI:
{$originalInput}

PERSONA JSON:
{$personaJson}

KONSTRUK DAN ITEM PPS:
{$constructJson}

ITEM BERBASIS GAMBAR:
{$imageDependentJson}

FORMAT OUTPUT JSON:
{
  "responses": {
    "credibility_1": 1,
    "credibility_2": 1,
    "credibility_3": null,
    "... semua item PPS harus terisi, dan item N/A diisi null ...": 1
  },
  "reasoning": "Ringkasan singkat kekuatan dan kelemahan persona berdasarkan PPS."
}
PROMPT;
    }

    protected function parseEvaluationResponse(string $response): array
    {
        $clean = str_replace(['```json', '```'], '', $response);
        $clean = trim($clean);

        $decoded = json_decode($clean, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        return [
            'responses' => $this->extractResponsesFromText($clean),
            'reasoning' => $clean,
        ];
    }

    protected function normalizeResponses(array $responses, bool $hasVisual): array
    {
        $normalized = $this->getNeutralResponses($hasVisual);
        $imageDependentItems = $this->getImageDependentItems();

        foreach ($this->getItemKeys() as $itemKey) {
            if (! array_key_exists($itemKey, $responses)) {
                continue;
            }

            if (
                in_array($itemKey, $imageDependentItems, true)
                && ! $hasVisual
                && ($responses[$itemKey] === null || $responses[$itemKey] === 'N/A' || $responses[$itemKey] === 'n/a')
            ) {
                $normalized[$itemKey] = null;

                continue;
            }

            if ($responses[$itemKey] === null || $responses[$itemKey] === 'N/A' || $responses[$itemKey] === 'n/a') {
                $normalized[$itemKey] = null;

                continue;
            }

            $normalized[$itemKey] = max(1, min(7, (int) $responses[$itemKey]));
        }

        return $normalized;
    }

    protected function getNeutralResponses(bool $hasVisual = true): array
    {
        $responses = [];
        $imageDependentItems = $this->getImageDependentItems();

        foreach ($this->getItemKeys() as $itemKey) {
            $responses[$itemKey] = (! $hasVisual && in_array($itemKey, $imageDependentItems, true))
                ? null
                : 4;
        }

        return $responses;
    }

    protected function extractResponsesFromText(string $text): array
    {
        $responses = [];

        foreach ($this->getItemKeys() as $itemKey) {
            if (preg_match('/"'.preg_quote($itemKey, '/').'"\s*:\s*([1-7])/', $text, $matches)) {
                $responses[$itemKey] = (int) $matches[1];

                continue;
            }

            if (preg_match('/"'.preg_quote($itemKey, '/').'"\s*:\s*(null|"N\/A"|"n\/a")/i', $text)) {
                $responses[$itemKey] = null;
            }
        }

        return $responses;
    }

    protected function personaHasVisualRepresentation(array $personaContent): bool
    {
        $flattened = strtolower(json_encode($personaContent, JSON_UNESCAPED_UNICODE) ?: '');

        if ($flattened === '') {
            return false;
        }

        $visualIndicators = [
            'image',
            'picture',
            'photo',
            'avatar',
            '.png',
            '.jpg',
            '.jpeg',
            '.webp',
            'http://',
            'https://',
        ];

        foreach ($visualIndicators as $indicator) {
            if (str_contains($flattened, $indicator)) {
                return true;
            }
        }

        return false;
    }
}
