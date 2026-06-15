<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export Wawancara Lengkap</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.45;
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
            margin-bottom: 18px;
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

        .meta-table,
        .transcript-table {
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

        .transcript-table th,
        .transcript-table td {
            border: 1px solid #cbd5e1;
            padding: 7px 8px;
            vertical-align: top;
        }

        .transcript-table th {
            background: #f8fafc;
            font-weight: bold;
            text-align: left;
        }

        .summary-card {
            border: 1px solid #cbd5e1;
            padding: 10px 12px;
            margin-bottom: 12px;
            border-radius: 6px;
        }

        .summary-header {
            font-weight: bold;
            margin-bottom: 6px;
        }

        .summary-meta {
            color: #475569;
            font-size: 10px;
            margin-bottom: 8px;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border: 1px solid #16a34a;
            color: #166534;
            background: #dcfce7;
            border-radius: 10px;
            font-size: 9px;
            margin-left: 6px;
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

    <div class="title">Export Wawancara Lengkap</div>
    <div class="subtitle">Dibuat pada {{ $exported_at }}</div>

    <div class="section">
        <div class="section-title">Metadata</div>
        <table class="meta-table">
            <tr>
                <td class="meta-label">Nama Project</td>
                <td>{{ $project_name }}</td>
            </tr>
            <tr>
                <td class="meta-label">Deskripsi Project</td>
                <td>{{ $project_description ?: '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Nama Stakeholder</td>
                <td>{{ $stakeholder_name }}</td>
            </tr>
            <tr>
                <td class="meta-label">Mitra</td>
                <td>{{ $mitra }}</td>
            </tr>
            <tr>
                <td class="meta-label">Role</td>
                <td>{{ $role }}</td>
            </tr>
            <tr>
                <td class="meta-label">Kode Ticket</td>
                <td>{{ $ticket_code }}</td>
            </tr>
            <tr>
                <td class="meta-label">Mode Proto-Persona</td>
                <td>{{ $proto_persona_mode ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Status Sesi</td>
                <td>{{ $session_status }}</td>
            </tr>
            <tr>
                <td class="meta-label">Mulai</td>
                <td>{{ $started_at }}</td>
            </tr>
            <tr>
                <td class="meta-label">Selesai</td>
                <td>{{ $ended_at }}</td>
            </tr>
            <tr>
                <td class="meta-label">Resume Individual Terakhir Tersimpan</td>
                <td>{{ $stored_summary_exists ? 'Tersedia' : 'Belum tersedia' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Semua Resume Individual</div>
        @forelse ($individual_summaries as $summary)
            <div class="summary-card">
                <div class="summary-header">
                    Resume {{ $summary['no'] }}
                    @if ($summary['is_latest_stored'])
                        <span class="badge">Versi terakhir tersimpan</span>
                    @endif
                </div>
                <div class="summary-meta">Waktu: {{ $summary['time'] }}</div>
                <div>{!! nl2br(e($summary['content'])) !!}</div>
            </div>
        @empty
            <div class="muted">Belum ada resume individual yang tersimpan di sesi ini.</div>
        @endforelse
    </div>

    <div class="section">
        <div class="section-title">Transkrip Wawancara</div>
        <table class="transcript-table">
            <thead>
                <tr>
                    <th style="width: 36px;">No</th>
                    <th style="width: 108px;">Waktu</th>
                    <th style="width: 84px;">Pengirim</th>
                    <th style="width: 86px;">Jenis</th>
                    <th>Konten</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transcript_rows as $row)
                    <tr>
                        <td>{{ $row['no'] }}</td>
                        <td>{{ $row['time'] }}</td>
                        <td>{{ $row['sender'] }}</td>
                        <td>{{ $row['type'] }}</td>
                        <td>{!! nl2br(e($row['content'])) !!}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted">Belum ada pesan dalam sesi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
