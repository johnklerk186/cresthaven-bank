@extends('emails.layout')

@section('title', 'Website Contact Message')

@section('content')
    <p style="margin:0 0 16px;">You have received a new message from the website contact form.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#0a1b3d;border:1px solid #2c559e;border-radius:8px;margin:0 0 20px;">
        <tr>
            <td style="padding:16px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;width:25%;">From</td>
                        <td style="color:#e9eef9;padding:6px 0;">{{ $senderName }} &lt;{{ $senderEmail }}&gt;</td>
                    </tr>
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;">Subject</td>
                        <td style="color:#e9eef9;padding:6px 0;font-weight:bold;">{{ $subjectLine }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div style="background-color:#0a1b3d;border:1px solid #2c559e;border-radius:8px;padding:16px 20px;color:#e9eef9;font-size:14px;line-height:1.6;white-space:pre-line;">{{ $messageBody }}</div>
@endsection
