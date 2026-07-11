<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $details['subject'] ?? 'Website enquiry' }}</title>
</head>
<body style="margin:0; padding:0; background:#f6f7f9; font-family:Arial, sans-serif; color:#111827;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f6f7f9; padding:24px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px; background:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #e5e7eb;">
                    <tr>
                        <td style="padding:24px; border-bottom:1px solid #e5e7eb;">
                            <h1 style="margin:0; font-size:20px; line-height:1.3;">{{ $details['subject'] ?? 'Website enquiry' }}</h1>
                            <p style="margin:8px 0 0; color:#6b7280; font-size:14px;">New message from {{ config('cms.company_name') }} website.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 12px;"><strong>Name:</strong> {{ $details['name'] ?? 'N/A' }}</p>
                            <p style="margin:0 0 12px;"><strong>Email:</strong> {{ $details['email'] ?? 'N/A' }}</p>
                            <div style="margin-top:20px; padding:18px; background:#f9fafb; border-radius:12px; white-space:pre-line;">{{ $details['message'] ?? '' }}</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
