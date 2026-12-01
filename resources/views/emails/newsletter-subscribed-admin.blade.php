<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('New subscriber') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f8;font-family:system-ui,-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;line-height:1.5;color:#1a1a1a;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;background-color:#f4f6f8;">
    <tr>
        <td align="center" style="padding:40px 16px;">
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;border-collapse:collapse;background-color:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.06);">
                <tr>
                    <td style="padding:28px 32px;border-bottom:1px solid #e8ecf0;">
                        <p style="margin:0;font-size:13px;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;color:#64748b;">{{ config('app.name', 'NOTaBENZ') }}</p>
                        <h1 style="margin:8px 0 0;font-size:22px;font-weight:700;color:#0f172a;">{{ __('New newsletter subscriber') }}</h1>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px 32px;">
                        <p style="margin:0 0 8px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#64748b;">{{ __('Email') }}</p>
                        <p style="margin:0 0 16px;font-size:15px;color:#0f172a;">
                            <a href="mailto:{{ $subscriber->email }}" style="color:#0ea5e9;">{{ $subscriber->email }}</a>
                        </p>
                        <p style="margin:0 0 8px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:0.06em;color:#64748b;">{{ __('Subscribed') }}</p>
                        <p style="margin:0;font-size:15px;color:#0f172a;">{{ optional($subscriber->created_at)->format('d M Y, h:i A') }}</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
