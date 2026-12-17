<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset your Cranzo password</title>
</head>
<body style="margin:0;padding:0;background:#f6f1e7;font-family:Segoe UI,Arial,sans-serif;color:#1b1613;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f6f1e7;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;background:#ffffff;border:1px solid #e8b84a;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background:#1b1613;padding:22px 28px;border-bottom:4px solid #e8b84a;">
                            <p style="margin:0;color:#e8b84a;font-size:12px;letter-spacing:0.16em;text-transform:uppercase;">Cranzo</p>
                            <h1 style="margin:8px 0 0;color:#fffdf9;font-size:26px;line-height:1.2;">Reset your password</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 12px;font-size:16px;">Hello {{ $name }},</p>
                            <p style="margin:0 0 12px;font-size:15px;line-height:1.6;color:#3f3832;">We received a request to reset the password for <strong>{{ $email }}</strong>. Use the button below to choose a new password.</p>
                            <p style="margin:24px 0;">
                                <a href="{{ $resetUrl }}" style="display:inline-block;background:#e8b84a;color:#1b1613;text-decoration:none;font-weight:700;border-radius:999px;padding:12px 22px;">Reset password</a>
                            </p>
                            <p style="margin:0 0 8px;font-size:13px;line-height:1.5;color:#5c534c;">This link expires in {{ $minutes }} minutes. If the button does not open, copy this address into your browser:</p>
                            <p style="margin:0;font-size:12px;line-height:1.5;word-break:break-all;color:#8a6a24;">{{ $resetUrl }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px;background:#fffdf9;border-top:1px solid #eadfce;">
                            <p style="margin:0;font-size:12px;color:#5c534c;">If you did not ask to reset your password, you can ignore this email.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
