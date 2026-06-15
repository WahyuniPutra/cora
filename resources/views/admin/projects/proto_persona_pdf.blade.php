<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Export Proto-Persona</title>
    <style>
        @page { margin: 22px 22px 28px 22px; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #0f172a;
            line-height: 1.35;
        }

        .pdf-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .logo {
            height: 28px;
            width: auto;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 2px 0;
        }

        .subtitle {
            font-size: 10px;
            color: #475569;
            margin: 0 0 12px 0;
        }

        .section {
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
        }

        .section-title {
            font-weight: bold;
            margin: 0 0 8px 0;
            font-size: 12px;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 0 10px 0;
        }

        .meta-table td {
            padding: 4px 6px;
            vertical-align: top;
            border: 1px solid #e2e8f0;
        }

        .meta-label {
            width: 180px;
            background: #f8fafc;
            color: #334155;
            font-weight: bold;
        }

        .pill {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 10px;
            font-size: 9px;
            border: 1px solid #94a3b8;
            color: #334155;
            background: #f1f5f9;
        }

        .pill.ok {
            border-color: #16a34a;
            color: #166534;
            background: #dcfce7;
        }

        .pill.muted {
            border-color: #cbd5e1;
            color: #64748b;
            background: #f8fafc;
        }

        .block-title {
            font-weight: bold;
            margin: 10px 0 6px 0;
        }

        .pre {
            font-family: DejaVu Sans Mono, monospace;
            white-space: pre-wrap;
            word-break: break-word;
            font-size: 9px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            padding: 8px 10px;
            border-radius: 6px;
        }
    </style>
</head>
<body>
    <div class="pdf-header">
        @if (!empty($logoDataUri))
            <img src="{{ $logoDataUri }}" alt="CORA" class="logo">
        @endif
        <div style="text-align: right;">
            <div class="title">Export Proto-Persona</div>
            <div class="subtitle">Dibuat pada {{ $exportedAt->format('d M Y H:i') }}</div>
        </div>
    </div>

    <table class="meta-table">
        <tr>
            <td class="meta-label">Project</td>
            <td>{{ $project->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Deskripsi Project</td>
            <td>{{ !empty($project->description) ? $project->description : '-' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Tiket</td>
            <td>
                <div><strong>{{ $ticket->code ?? '-' }}</strong></div>
                <div style="color:#475569; font-size:10px;">{{ $ticket->label ?? '-' }}</div>
            </td>
        </tr>
        <tr>
            <td class="meta-label">Mode Wawancara</td>
            <td>{{ $ticket->use_proto_persona ? 'Proto-Persona' : 'Baseline (tanpa proto-persona)' }}</td>
        </tr>
        <tr>
            <td class="meta-label">Jumlah Stakeholder</td>
            <td>{{ is_countable($stakeholderExports ?? []) ? count($stakeholderExports) : 0 }}</td>
        </tr>
    </table>

    @foreach (($stakeholderExports ?? []) as $stk)
        <div class="section">
            <div class="section-title">
                {{ $stk['no'] ?? '-' }}. {{ $stk['name'] ?? '-' }}
                @if (!empty($stk['role_label']) && $stk['role_label'] !== '-')
                    <span style="color:#475569; font-weight: normal;">— {{ $stk['role_label'] }}</span>
                @endif
                <span class="pill {{ !empty($stk['persona_exists']) ? 'ok' : 'muted' }}" style="margin-left: 6px;">
                    {{ !empty($stk['persona_exists']) ? 'Persona tersedia' : 'Persona belum tersedia' }}
                </span>
            </div>

            <table class="meta-table">
                <tr>
                    <td class="meta-label">Email</td>
                    <td>{{ $stk['email'] ?? '-' }}</td>
                    <td class="meta-label">Update Persona</td>
                    <td>{{ $stk['persona_updated_at'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Instansi</td>
                    <td>{{ $stk['institution'] ?? '-' }}</td>
                    <td class="meta-label">Posisi</td>
                    <td>{{ $stk['position'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Usia</td>
                    <td>{{ $stk['age'] ?? '-' }}</td>
                    <td class="meta-label">Jenis Kelamin</td>
                    <td>{{ $stk['gender'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Pendidikan</td>
                    <td>{{ $stk['education'] ?? '-' }}</td>
                    <td class="meta-label">Status Pekerjaan</td>
                    <td>{{ $stk['work_status'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Lokasi</td>
                    <td>{{ $stk['geographic_location'] ?? '-' }}</td>
                    <td class="meta-label">Lingkungan Keluarga</td>
                    <td>{{ $stk['family_environment'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Rutinitas Harian</td>
                    <td colspan="3">{{ $stk['daily_routine'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Kendala Saat Ini</td>
                    <td colspan="3">{{ $stk['current_constraints'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Harapan ke Depan</td>
                    <td colspan="3">{{ $stk['future_expectations'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Penguasaan Teknologi</td>
                    <td colspan="3">{{ $stk['tech_literacy'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Cerita Personal</td>
                    <td colspan="3">{{ $stk['personal_story'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Motivasi</td>
                    <td colspan="3">{{ $stk['motivation'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="meta-label">Gaya Komunikasi</td>
                    <td colspan="3">{{ $stk['communication_style'] ?? '-' }}</td>
                </tr>
            </table>

            <div class="block-title">Background Snapshot</div>
            <div class="pre">{{ $stk['background_snapshot'] ?? '-' }}</div>

            <div class="block-title">Konten Persona (JSON)</div>
            <div class="pre">{{ $stk['persona_content'] ?? '-' }}</div>
        </div>
    @endforeach
</body>
</html>
