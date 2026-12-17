@extends('emails.layout')

@section('title', 'Welcome · Cresthaven Bank')

@section('content')
    @php
        $accountLabel = match ($user->account_type) {
            'savings' => __('Savings Account'),
            'current' => __('Current Account'),
            'fixed_deposit' => __('Fixed Deposit'),
            default => $user->account_type,
        };
        $currency = \App\Support\Currency::supported()[\App\Support\Currency::forUser($user)]['label']
            ?? \App\Support\Currency::forUser($user);
    @endphp

    <p style="margin:0 0 16px;">Hello <strong style="color:#7db4ff;">{{ $user->name }}</strong>,</p>

    <p style="margin:0 0 16px;">Welcome to Cresthaven Bank. Your member account is now active and your ledger is ready.</p>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#0a1b3d;border:1px solid #2c559e;border-radius:8px;margin:0 0 20px;">
        <tr>
            <td style="padding:16px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;width:45%;">Account Type</td>
                        <td style="color:#e9eef9;padding:6px 0;font-weight:bold;">{{ $accountLabel }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;">Currency</td>
                        <td style="color:#e9eef9;padding:6px 0;">{{ $currency }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;">Member Since</td>
                        <td style="color:#e9eef9;padding:6px 0;">{{ $user->created_at?->format('F j, Y') ?? 'N/A' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 16px;">You can sign in anytime to view your balance, request deposits, and follow every transaction the fund records on your behalf.</p>

    <p style="margin:0;color:#9db0d4;font-size:13px;">With you at every step,<br>The Cresthaven Bank Team</p>
@endsection
