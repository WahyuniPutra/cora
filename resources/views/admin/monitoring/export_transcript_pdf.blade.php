<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Laporan Elicitor (Elicitor Report)') }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.45;
        }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 4px; }
        .pdf-header { margin-bottom: 16px; }
        .logo { max-width: 220px; max-height: 70px; margin-bottom: 10px; }
        .subtitle { color: #475569; margin-bottom: 16px; }
        .section { margin-bottom: 18px; }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 7px 10px;
            margin-bottom: 10px;
        }
        .meta-table, .transcript-table { width: 100%; border-collapse: collapse; }
        .meta-table td, .transcript-table th, .transcript-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: top;
        }
        .meta-label { width: 190px; font-weight: bold; background: #f8fafc; }
        .transcript-table th { background: #f8fafc; font-weight: bold; text-align: left; }
        .notice-box {
            border: 1px solid #f59e0b;
            background: #fffbeb;
            color: #92400e;
            padding: 10px 12px;
            border-radius: 6px;
        }
        .summary-card {
            border: 1px solid #cbd5e1;
            padding: 10px 12px;
            margin-bottom: 10px;
            border-radius: 6px;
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
        .muted { color: #64748b; }
        ul { margin: 0; padding-left: 16px; }
    </style>
</head>
<body>
    @if (!empty($logoDataUri))
        <div class="pdf-header">
            <img src="{{ $logoDataUri }}" alt="CORA" class="logo">
        </div>
    @endif

    <div class="title">{{ __('Laporan Elicitor (Elicitor Report)') }}</div>
    <div class="subtitle">{{ __('Kode Sesi') }}: <strong>{{ $session_code ?? '-' }}</strong> • {{ __('Dibuat pada') }} {{ $exported_at }}</div>

    {{-- 1. METADATA --}}
    <div class="section">
        <div class="section-title">{{ __('1. Metadata Sesi') }}</div>
        <table class="meta-table">
            <tr><td class="meta-label">{{ __('Nama Proyek') }}</td><td>{{ $project_name }}</td></tr>
            <tr><td class="meta-label">{{ __('Nama Stakeholder') }}</td><td>{{ $stakeholder_name }}</td></tr>
            <tr><td class="meta-label">{{ __('Mitra / Peran') }}</td><td>{{ $mitra }} / {{ $role }}</td></tr>
            <tr><td class="meta-label">{{ __('Kode Tiket') }}</td><td>{{ $ticket_code }} ({{ $proto_persona_mode ?? '-' }})</td></tr>
            <tr><td class="meta-label">{{ __('Mulai / Selesai') }}</td><td>{{ $started_at }} — {{ $ended_at }}</td></tr>
        </table>
    </div>

    {{-- 2. CONSENT SECTION --}}
    @if (!empty($consent_summary))
        <div class="section">
            <div class="section-title">{{ __('2. Bagian Persetujuan (Consent Section)') }}</div>
            <table class="meta-table">
                <tr>
                    <td class="meta-label">{{ __('Status Teknis (3 Dimensi)') }}</td>
                    <td>
                        {{ __('Sesi') }}: <strong>{{ $consent_summary['session_state'] }}</strong> |
                        {{ __('Transkrip') }}: <strong>{{ $consent_summary['transcript_state'] }}</strong> (v{{ $consent_summary['transcript_version'] }}) |
                        {{ __('Izin Penggunaan Data') }}: <strong>{{ $consent_summary['data_usage_state'] }}</strong>
                    </td>
                </tr>
                <tr>
                    <td class="meta-label">{{ __('Penggunaan yang Diizinkan (Permitted Uses)') }}</td>
                    <td>
                        @if (!empty($consent_summary['permitted_uses']))
                            <ul>
                                @foreach ($consent_summary['permitted_uses'] as $u)
                                    <li>{{ $u }}</li>
                                @endforeach
                            </ul>
                        @else
                            <span class="muted">{{ __('Tidak ada penggunaan riset yang diizinkan.') }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="meta-label">{{ __('Pengecualian (Exclusions)') }}</td>
                    <td>
                        @if (!empty($consent_summary['exclusions']))
                            <ul>
                                @foreach ($consent_summary['exclusions'] as $ex)
                                    <li>{{ $ex }}</li>
                                @endforeach
                            </ul>
                        @else
                            <span class="muted">{{ __('Tidak ada pengecualian.') }}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="meta-label">{{ __('Kesediaan Follow-up') }}</td>
                    <td>{{ $consent_summary['followup_label'] }}</td>
                </tr>
                <tr>
                    <td class="meta-label">{{ __('Pertanyaan yang Diajukan Peserta (Questions Raised)') }}</td>
                    <td>
                        @if (!empty($consent_summary['questions_raised']))
                            <ul>
                                @foreach ($consent_summary['questions_raised'] as $q)
                                    <li>
                                        [{{ $q['stage'] }}] {{ $q['question'] }}
                                        @if (!empty($q['admin_response']))
                                            <br><em>{{ __('Jawaban Peneliti:') }} {{ $q['admin_response'] }}</em>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <span class="muted">{{ __('Tidak ada pertanyaan yang diajukan peserta.') }}</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    @endif

    {{-- 3. RESUME & TRANSKRIP --}}
    @if (empty($analysis_allowed))
        <div class="section">
            <div class="section-title">{{ __('3. Status Konten Analisis') }}</div>
            <div class="notice-box">
                <strong>{{ __('Konten Transkrip & Ringkasan Dikecualikan dari Ekspor Analisis:') }}</strong>
                {{ __('Berdasarkan pilihan persetujuan peserta saat ini, teks wawancara tidak disertakan dalam ekspor analisis maupun ringkasan kebutuhan proyek.') }}
                ({{ __('Transkrip') }}: <code>{{ $consent_summary['transcript_state'] ?? '-' }}</code>, {{ __('Izin Data') }}: <code>{{ $consent_summary['data_usage_state'] ?? '-' }}</code>)
            </div>
        </div>
    @else
        <div class="section">
            <div class="section-title">{{ __('3. Ringkasan Individual') }}</div>
            @forelse ($individual_summaries as $summary)
                <div class="summary-card">
                    <div>
                        <strong>{{ __('Resume') }} {{ $summary['no'] }}</strong>
                        @if ($summary['is_latest_stored'])
                            <span class="badge">{{ __('Versi terakhir tersimpan') }}</span>
                        @endif
                    </div>
                    <div class="muted" style="font-size:10px; margin-bottom:6px;">{{ __('Waktu') }}: {{ $summary['time'] }}</div>
                    <div>{!! nl2br(e($summary['content'])) !!}</div>
                </div>
            @empty
                <div class="muted">{{ __('Belum ada resume individual yang tersimpan di sesi ini.') }}</div>
            @endforelse
        </div>

        <div class="section">
            <div class="section-title">{{ __('4. Transkrip Wawancara Terkonfirmasi (Bebas Konten yang Direksi)') }}</div>
            <table class="transcript-table">
                <thead>
                    <tr>
                        <th style="width: 34px;">{{ __('No') }}</th>
                        <th style="width: 104px;">{{ __('Waktu') }}</th>
                        <th style="width: 80px;">{{ __('Pengirim') }}</th>
                        <th style="width: 96px;">{{ __('Jenis') }}</th>
                        <th>{{ __('Konten') }}</th>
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
                            <td colspan="5" class="muted">{{ __('Tidak ada pesan untuk ditampilkan.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</body>
</html>
