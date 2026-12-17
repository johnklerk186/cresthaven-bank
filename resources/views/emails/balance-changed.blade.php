@extends('emails.layout')

@section('title', 'Account Activity · Cresthaven Bank')

@section('content')
    <p style="margin:0 0 16px;">Hello <strong style="color:#7db4ff;">{{ $user->name }}</strong>,</p>

    @if($transaction->isDeposit())
        <p style="margin:0 0 16px;">We are pleased to confirm that a <strong style="color:#4ade80;">deposit</strong> has been credited to your Cresthaven Bank account.</p>
    @else
        <p style="margin:0 0 16px;">We are writing to confirm that a <strong style="color:#f87171;">withdrawal</strong> has been processed on your Cresthaven Bank account.</p>
    @endif

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#0a1b3d;border:1px solid #2c559e;border-radius:8px;margin:0 0 20px;">
        <tr>
            <td style="padding:16px 20px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;width:45%;">Transaction Type</td>
                        <td style="color:#e9eef9;padding:6px 0;font-weight:bold;text-transform:capitalize;">{{ $transaction->type }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;">Payment Method</td>
                        <td style="color:#e9eef9;padding:6px 0;">{{ $transaction->paymentMethodLabel() }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;">Amount</td>
                        <td style="color:#7db4ff;padding:6px 0;font-weight:bold;">{{ money($transaction->amount, \App\Support\Currency::forUser($user)) }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;">Previous Balance</td>
                        <td style="color:#e9eef9;padding:6px 0;">{{ money($transaction->balance_before, \App\Support\Currency::forUser($user)) }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;">New Balance</td>
                        <td style="color:#e9eef9;padding:6px 0;font-weight:bold;">{{ money($transaction->balance_after, \App\Support\Currency::forUser($user)) }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;">Reference</td>
                        <td style="color:#e9eef9;padding:6px 0;font-family:monospace;font-size:13px;">{{ $transaction->reference ?? 'N/A' }}</td>
                    </tr>
                    @if($transaction->note)
                    <tr>
                        <td style="color:#9db0d4;padding:6px 0;vertical-align:top;">Note</td>
                        <td style="color:#e9eef9;padding:6px 0;">{{ $transaction->note }}</td>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
    </table>

    <p style="margin:0;color:#9db0d4;font-size:13px;">You can view your full transaction history anytime from your member dashboard.</p>
@endsection
