<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resume Project</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.6;
            margin: 24px 28px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .pdf-header {
            margin-bottom: 18px;
        }

        .logo {
            max-width: 220px;
            max-height: 70px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #475569;
            margin-bottom: 16px;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 13px;
            font-weight: bold;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 8px 10px;
            margin-bottom: 10px;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
        }

        .meta-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            vertical-align: top;
        }

        .meta-label {
            width: 180px;
            font-weight: bold;
            background: #f8fafc;
        }

        .stakeholder-card {
            border: 1px solid #cbd5e1;
            margin-bottom: 10px;
            page-break-inside: avoid;
        }

        .stakeholder-card-header {
            background: #f8fafc;
            border-bottom: 1px solid #cbd5e1;
            padding: 8px 10px;
            font-weight: bold;
        }

        .stakeholder-card-header .muted {
            font-weight: normal;
        }

        .stakeholder-meta {
            width: 100%;
            border-collapse: collapse;
        }

        .stakeholder-meta td {
            border: 1px solid #e2e8f0;
            padding: 7px 8px;
            vertical-align: top;
        }

        .stakeholder-label {
            width: 130px;
            background: #f8fafc;
            font-weight: bold;
        }

        .content-box {
            border: 1px solid #cbd5e1;
            padding: 14px 16px;
        }

        .resume-heading {
            font-size: 13px;
            font-weight: bold;
            margin: 0 0 10px 0;
            color: #0f172a;
        }

        .resume-paragraph {
            margin: 0 0 12px 0;
            text-align: justify;
        }

        .muted {
            color: #64748b;
        }
    </style>
</head>
<body>
    @if (!empty($logoDataUri))
        <div class="pdf-header">
            <img src="{{ $logoDataUri }}" alt="CORA" class="logo">
        </div>
    @endif

    <div class="title">Resume Project</div>
    <div class="subtitle">
        {{ $project->name }} | Versi {{ $latestSummary->version }} | Diekspor {{ $exportedAt->format('d M Y H:i') }}
    </div>

    <div class="section">
        <div class="section-title">Metadata</div>
        <table class="meta-table">
            <tr>
                <td class="meta-label">Nama Project</td>
                <td>{{ $project->name }}</td>
            </tr>
            <tr>
                <td class="meta-label">Deskripsi Project</td>
                <td>{{ $project->description ?: '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Versi Resume</td>
                <td>{{ $latestSummary->version }}</td>
            </tr>
            <tr>
                <td class="meta-label">Sumber</td>
                <td>{{ strtoupper($latestSummary->source_type ?? 'manual') }}</td>
            </tr>
            <tr>
                <td class="meta-label">Dibuat Pada</td>
                <td>{{ $latestSummary->created_at->format('d M Y H:i') }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Metadata Stakeholder Project</div>
        @forelse ($stakeholderMetadata as $stakeholder)
            <div class="stakeholder-card">
                <div class="stakeholder-card-header">
                    Stakeholder {{ $stakeholder['no'] }}: {{ $stakeholder['name'] }}
                    <span class="muted">| {{ $stakeholder['project_role'] }}</span>
                </div>
                <table class="stakeholder-meta">
                    <tr>
                        <td class="stakeholder-label">Jabatan</td>
                        <td>{{ $stakeholder['position'] }}</td>
                        <td class="stakeholder-label">Institusi</td>
                        <td>{{ $stakeholder['institution'] }}</td>
                    </tr>
                    <tr>
                        <td class="stakeholder-label">Ticket</td>
                        <td>{{ $stakeholder['ticket_code'] }}</td>
                        <td class="stakeholder-label">Label Ticket</td>
                        <td>{{ $stakeholder['ticket_label'] }}</td>
                    </tr>
                    <tr>
                        <td class="stakeholder-label">Periode</td>
                        <td>{{ $stakeholder['ticket_period'] }}</td>
                        <td class="stakeholder-label">Status Resume</td>
                        <td>{{ $stakeholder['summary_status'] }}</td>
                    </tr>
                    <tr>
                        <td class="stakeholder-label">Update Resume</td>
                        <td colspan="3">{{ $stakeholder['summary_updated_at'] }}</td>
                    </tr>
                </table>
            </div>
        @empty
            <div class="muted">Belum ada stakeholder pada project ini.</div>
        @endforelse
    </div>

    <div class="section">
        <div class="section-title">Isi Resume</div>
        <div class="content-box">
            @forelse ($summaryBlocks as $block)
                @if (($block['type'] ?? null) === 'heading')
                    <div class="resume-heading">{{ $block['content'] }}</div>
                @elseif (($block['type'] ?? null) === 'section')
                    <div class="resume-heading">{{ $block['heading'] }}</div>
                    @if (!empty($block['content']))
                        <div class="resume-paragraph">{{ $block['content'] }}</div>
                    @endif
                @else
                    <div class="resume-paragraph">{{ $block['content'] }}</div>
                @endif
            @empty
                <div class="muted">Isi resume belum tersedia.</div>
            @endforelse
        </div>
    </div>
</body>
</html>
