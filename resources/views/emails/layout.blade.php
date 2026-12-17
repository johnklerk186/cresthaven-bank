<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
</head>
<body style="margin:0;padding:0;background-color:#0a1b3d;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#0a1b3d;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background-color:#10275a;border:1px solid #2c559e;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="background:linear-gradient(135deg,#16336b 0%,#10275a 100%);padding:28px 32px;border-bottom:2px solid #7db4ff;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <div style="font-size:20px;font-weight:bold;color:#7db4ff;letter-spacing:1px;">&#9670; CRESTHAVEN BANK</div>
                                        <div style="font-size:12px;color:#9db0d4;margin-top:4px;">Banking with confidence.</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;color:#e9eef9;font-size:15px;line-height:1.6;">
                            @yield('content')
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px;background-color:#08142e;border-top:1px solid #2c559e;color:#9db0d4;font-size:12px;">
                            This is an automated message from Cresthaven Bank. Please do not reply to this email.
                            <br>&copy; {{ date('Y') }} Cresthaven Bank. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
