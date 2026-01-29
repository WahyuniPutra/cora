<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Undangan Wawancara Project</title>
</head>

<body style="margin:0;padding:0;background-color:#f4f4f7;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f7;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:600px;background-color:#ffffff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;">
                    <tr>
                        <td style="padding:20px 24px 16px 24px;background:linear-gradient(90deg,#2563eb,#1d4ed8);color:#eef2ff;">
                            <div style="font-size:12px;letter-spacing:.08em;text-transform:uppercase;opacity:.9;">
                                Undangan Wawancara Project
                            </div>
                            <div style="font-size:18px;font-weight:600;margin-top:6px;">
                                {{ $project->name }}
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:24px 24px 4px 24px;color:#111827;font-size:15px;line-height:1.6;">
                            <p style="margin:0 0 12px 0;">
                                Halo <strong>{{ $user->name }}</strong>,
                            </p>
                            <p style="margin:0 0 12px 0;">
                                Anda diundang untuk mengikuti sesi wawancara terkait project berikut:
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 24px 4px 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="border-radius:10px;border:1px solid #e5e7eb;background-color:#f9fafb;">
                                <tr>
                                    <td style="padding:14px 16px;">
                                        <div style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:4px;">
                                            Project
                                        </div>
                                        <div style="font-size:15px;font-weight:600;color:#111827;">
                                            {{ $project->name }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:0 16px 14px 16px;">
                                        <div style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:4px;">
                                            Kode Tiket
                                        </div>
                                        <div
                                            style="display:inline-block;font-size:16px;font-weight:700;color:#111827;background-color:#eff6ff;border:1px dashed #2563eb;border-radius:8px;padding:6px 12px;font-family:SFMono-Regular,Menlo,Monaco,Consolas,'Liberation Mono','Courier New',monospace;">
                                            {{ $ticket->code }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:0 16px 16px 16px;">
                                        <div style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:#6b7280;margin-bottom:4px;">
                                            Jadwal Wawancara
                                        </div>
                                        <div style="font-size:14px;color:#111827;line-height:1.6;">
                                            <div>Mulai: <strong>{{ $ticket->start_time ? $ticket->start_time->format('d M Y, H:i') : '-' }} WIB</strong></div>
                                            <div>Selesai: <strong>{{ $ticket->end_time ? $ticket->end_time->format('d M Y, H:i') : '-' }} WIB</strong></div>
                                        </div>
                                        <div style="font-size:11px;color:#6b7280;margin-top:4px;font-style:italic;">
                                            *Sesi wawancara hanya dapat dilakukan pada rentang waktu tersebut.
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 24px 8px 24px;color:#111827;font-size:15px;line-height:1.6;">
                            <p style="margin:0 0 10px 0;">
                                Untuk memulai, silakan buka halaman tiket pada sistem dan masukkan kode tiket di atas.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:4px 24px 20px 24px;">
                            <a href="{{ url('/ticket') }}"
                                style="display:inline-block;background-color:#2563eb;color:#ffffff;text-decoration:none;font-size:14px;font-weight:600;padding:10px 20px;border-radius:999px;">
                                Buka Halaman Tiket
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 24px 20px 24px;color:#6b7280;font-size:12px;line-height:1.6;">
                            <p style="margin:0 0 6px 0;">
                                Jika tombol di atas tidak berfungsi, Anda dapat membuka alamat berikut di browser:
                            </p>
                            <p style="margin:0;font-family:SFMono-Regular,Menlo,Monaco,Consolas,'Liberation Mono','Courier New',monospace;font-size:11px;color:#4b5563;">
                                {{ url('/ticket') }}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 24px 22px 24px;color:#9ca3af;font-size:11px;border-top:1px solid #e5e7eb;">
                            <p style="margin:10px 0 0 0;">
                                Email ini dikirim secara otomatis oleh sistem wawancara project. Mohon tidak membalas
                                langsung email ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
