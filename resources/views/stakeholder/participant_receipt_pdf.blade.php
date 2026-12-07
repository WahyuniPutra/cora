<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('Participant Receipt') }} - {{ $session->session_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; line-height: 1.45; }
        h1 { font-size: 17px; margin: 0 0 4px 0; }
        .sub { color: #475569; margin-bottom: 14px; }
        .box { border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px 12px; margin-bottom: 14px; }
        .title { font-weight: bold; font-size: 12px; background: #eff6ff; padding: 6px 8px; border: 1px solid #bfdbfe; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        td, th { border: 1px solid #cbd5e1; padding: 6px 8px; vertical-align: top; text-align: left; }
        .lbl { width: 185px; font-weight: bold; background: #f8fafc; }
        ul { margin: 0; padding-left: 16px; }
    </style>
</head>
<body>
    <h1>{{ __('Participant Receipt — Ringkasan Hak & Salinan Transkrip') }}</h1>
    <div class="sub">{{ __('Proyek') }}: {{ $project->name }} • {{ __('Kode Sesi') }}: <strong>{{ $session->session_code }}</strong></div>

    <div class="title">{{ __('1. Ringkasan Pilihan Persetujuan & Hak Anda') }}</div>
    <table>
        <tr><td class="lbl">{{ __('Kode Sesi / Versi') }}</td><td>{{ $consentSummary['session_code'] }} (Consent v{{ $consentSummary['consent_version'] }}, {{ __('Transkrip') }} v{{ $consentSummary['transcript_version'] }})</td></tr>
        <tr><td class="lbl">{{ __('Status Teknis') }}</td><td>{{ __('Sesi') }}: {{ $consentSummary['session_state'] }} | {{ __('Transkrip') }}: {{ $consentSummary['transcript_state'] }} | {{ __('Izin Data') }}: {{ $consentSummary['data_usage_state'] }}</td></tr>
        <tr>
            <td class="lbl">{{ __('Penggunaan yang Diizinkan (Permitted Uses)') }}</td>
            <td>
                @if (!empty($consentSummary['permitted_uses']))
                    <ul>@foreach ($consentSummary['permitted_uses'] as $u)<li>{{ $u }}</li>@endforeach</ul>
                @else
                    {{ __('Tidak ada penggunaan riset yang diizinkan.') }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="lbl">{{ __('Pengecualian (Exclusions)') }}</td>
            <td>
                @if (!empty($consentSummary['exclusions']))
                    <ul>@foreach ($consentSummary['exclusions'] as $e)<li>{{ $e }}</li>@endforeach</ul>
                @else
                    {{ __('Tidak ada pengecualian.') }}
                @endif
            </td>
        </tr>
        <tr><td class="lbl">{{ __('Wawancara Lanjutan (Follow-up)') }}</td><td>{{ $consentSummary['followup_label'] }}</td></tr>
        <tr><td class="lbl">{{ __('Batas Penarikan Data') }}</td><td>{{ $consentSummary['withdrawal_deadline_wib'] ?? '-' }}</td></tr>
        @if ($whoCheckedIt)
            <tr><td class="lbl">{{ __('Pemeriksa Versi Persetujuan (ME4)') }}</td><td>{{ $whoCheckedIt['statement'] }}</td></tr>
        @endif
    </table>

    <div class="title">{{ __('2. Salinan Transkrip Pribadi (Tanpa Bagian yang Dihapus/Direksi)') }}</div>
    <table>
        <thead>
            <tr><th style="width:110px;">{{ __('Waktu') }}</th><th style="width:95px;">{{ __('Pengirim') }}</th><th>{{ __('Isi') }}</th></tr>
        </thead>
        <tbody>
            @forelse ($cleanTranscript as $row)
                <tr>
                    <td>{{ $row['time'] }}</td>
                    <td>{{ $row['sender'] }}@if($row['was_corrected']) ({{ __('Dikoreksi') }})@endif</td>
                    <td>{!! nl2br(e($row['content'])) !!}</td>
                </tr>
            @empty
                <tr><td colspan="3">{{ __('Tidak ada teks percakapan yang tersimpan pada salinan ini.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
