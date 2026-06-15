<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export RAG Persona</title>
    <style>
        @page {
            margin: 18mm 16mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.5;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .subtitle {
            color: #475569;
            margin-bottom: 18px;
        }
        .pdf-header {
            margin-bottom: 18px;
        }
        .logo {
            max-width: 220px;
            max-height: 70px;
            margin-bottom: 12px;
        }
        .section {
            margin-bottom: 18px;
            page-break-inside: auto;
        }
        .keep-together {
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 8px 10px;
            margin-bottom: 10px;
        }
        .subsection-title {
            font-size: 12px;
            font-weight: bold;
            margin: 0 0 8px 0;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .meta-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .meta-label {
            width: 170px;
            font-weight: bold;
            background: #f8fafc;
        }
        .paragraph {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            padding: 10px 12px;
        }
        .quote {
            border-left: 4px solid #fb923c;
            padding: 8px 10px;
            background: #fff7ed;
            font-style: italic;
        }
        .list {
            margin: 0;
            padding-left: 18px;
        }
        .list li {
            margin: 0 0 2px 0;
        }
        .muted {
            color: #64748b;
        }
        .pill {
            display: inline-block;
            padding: 2px 6px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 9px;
            margin-right: 4px;
            margin-bottom: 4px;
            background: #f8fafc;
        }
        .construct-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .construct-table th,
        .construct-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .construct-table th {
            background: #f8fafc;
            font-weight: bold;
            text-align: left;
        }
    </style>
</head>
<body>
    @php
        $content = $persona->content;
        if (is_string($content)) {
            $content = json_decode($content, true);
        }
        $result = $content['json_schema']['result'] ?? [];
        $internal = $result['internal_layer'] ?? [];
        $external = $result['external_layer'] ?? [];

        if (empty($internal) && (isset($result['full_name']) || isset($result['demographics']))) {
            $internal = [
                'full_name' => $result['full_name'] ?? null,
                'demographics' => $result['demographics'] ?? [],
            ];
        }

        $scientific = $external['scientific_struct'] ?? ($result['scientific_struct'] ?? []);
        $goals = $external['goals'] ?? ($scientific['cognitive_empathy']['goals'] ?? []);
        $painPoints = $external['pain_points'] ?? ($scientific['affective_empathy']['pain_points'] ?? []);
        $fears = $scientific['affective_empathy']['fears'] ?? [];
        $motivations = $scientific['affective_empathy']['motivations'] ?? [];

        if (empty($motivations) && !empty($external['motivation'])) {
            $motivations = is_array($external['motivation']) ? $external['motivation'] : [$external['motivation']];
        }

        $ppsEvaluation = $persona->ppsEvaluation;
        $ppsRawResult = $ppsEvaluation->raw_result ?? [];
        $ppsPassedThreshold = $ppsRawResult['passed_threshold'] ?? null;
        $ppsPassingThreshold = $ppsRawResult['passing_threshold'] ?? 5.5;
        $ppsRepairAttempts = $ppsRawResult['repair_attempts'] ?? 0;
    @endphp

    @if (!empty($logoDataUri))
        <div class="pdf-header">
            <img src="{{ $logoDataUri }}" alt="CORA" class="logo">
        </div>
    @endif

    <div class="title">Export RAG Persona</div>
    <div class="subtitle">Dibuat pada {{ optional($exportedAt)->format('d M Y H:i:s') ?? now()->format('d M Y H:i:s') }}</div>

    <div class="section keep-together">
        <div class="section-title">Metadata</div>
        <table class="meta-table">
            <tr>
                <td class="meta-label">ID Persona</td>
                <td>{{ $persona->id }}</td>
            </tr>
            <tr>
                <td class="meta-label">Waktu Dibuat</td>
                <td>{{ optional($persona->created_at)->format('d M Y H:i') ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Domain</td>
                <td>{{ $persona->domain ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Role</td>
                <td>{{ $persona->role ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Sumber</td>
                <td>{{ ($persona->source_type ?? '') === 'seeder' ? 'Seeder' : 'Learned' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Rating Kualitas</td>
                <td>{{ $persona->rating !== null ? ($persona->rating . '/10') : '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Tags</td>
                <td>
                    @php
                        $tags = array_values(array_filter(array_map('trim', explode(',', (string) ($persona->tags ?? '')))));
                    @endphp
                    @if (!empty($tags))
                        @foreach ($tags as $tag)
                            <span class="pill">{{ $tag }}</span>
                        @endforeach
                    @else
                        <span class="muted">-</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="meta-label">Skor PPS Otomatis</td>
                <td>
                    @if (($ppsSummary['overall_average'] ?? null) !== null)
                        {{ number_format((float) $ppsSummary['overall_average'], 2) }}/7
                    @else
                        <span class="muted">Belum diaudit</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="meta-label">Status Kelayakan PPS</td>
                <td>
                    @if ($ppsPassedThreshold === true)
                        Layak (≥ {{ number_format((float) $ppsPassingThreshold, 1) }}/7)
                    @elseif ($ppsPassedThreshold === false)
                        Perlu Revisi (&lt; {{ number_format((float) $ppsPassingThreshold, 1) }}/7)
                    @else
                        <span class="muted">-</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="meta-label">Percobaan Self-Repair (PPS)</td>
                <td>{{ (int) $ppsRepairAttempts }}</td>
            </tr>
        </table>
    </div>

    <div class="section keep-together">
        <div class="section-title">Demographics</div>
        <table class="meta-table">
            <tr>
                <td class="meta-label">Full Name</td>
                <td>{{ $internal['full_name'] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Age</td>
                <td>{{ $internal['demographics']['age'] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Education</td>
                <td>{{ $internal['demographics']['education'] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Occupation</td>
                <td>{{ $internal['demographics']['occupation'] ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="section keep-together">
        <div class="section-title">Narrative</div>
        <div class="paragraph">{{ $result['narative'] ?? '-' }}</div>
    </div>

    <div class="section keep-together">
        <div class="section-title">Direct Quote</div>
        <div class="quote">“{{ $result['quote'] ?? '-' }}”</div>
    </div>

    <div class="section">
        <div class="section-title">Empathy Map (Scientific Structure)</div>
        <div class="subsection-title">Cognitive Empathy</div>
        <table class="meta-table" style="margin-bottom: 12px;">
            <tr>
                <td class="meta-label">Mental Model</td>
                <td>{{ $scientific['cognitive_empathy']['mental_model'] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Goals</td>
                <td>
                    @if (is_array($goals) && count($goals) > 0)
                        <ul class="list">
                            @foreach ($goals as $goal)
                                <li>{{ $goal }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="muted">-</span>
                    @endif
                </td>
            </tr>
        </table>

        <div class="subsection-title">Affective Empathy</div>
        <table class="meta-table">
            <tr>
                <td class="meta-label">Pain Points</td>
                <td>
                    @if (is_array($painPoints) && count($painPoints) > 0)
                        <ul class="list">
                            @foreach ($painPoints as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="muted">-</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="meta-label">Fears</td>
                <td>
                    @if (is_array($fears) && count($fears) > 0)
                        <ul class="list">
                            @foreach ($fears as $fear)
                                <li>{{ $fear }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="muted">-</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="meta-label">Motivations</td>
                <td>
                    @if (is_array($motivations) && count($motivations) > 0)
                        <ul class="list">
                            @foreach ($motivations as $motivation)
                                <li>{{ $motivation }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span class="muted">-</span>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Ringkasan Construct PPS</div>
        @if ($ppsEvaluation)
            <table class="construct-table">
                <thead>
                    <tr>
                        <th style="width: 240px;">Konstruk</th>
                        <th style="width: 120px;">Rata-rata</th>
                        <th>Item Terpakai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ppsConstructs as $constructKey => $construct)
                        @php
                            $avg = $ppsEvaluation->construct_scores[$constructKey]['average'] ?? null;
                            $used = $ppsEvaluation->construct_scores[$constructKey]['applicable_item_count'] ?? 0;
                            $total = $ppsEvaluation->construct_scores[$constructKey]['total_item_count'] ?? count($construct['items']);
                        @endphp
                        <tr>
                            <td>{{ $construct['label'] }}</td>
                            <td>{{ $avg !== null ? number_format((float) $avg, 2) . '/7' : '-' }}</td>
                            <td>{{ (int) $used }}/{{ (int) $total }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="muted">Belum ada hasil audit PPS otomatis untuk persona ini.</div>
        @endif
    </div>
</body>
</html>
