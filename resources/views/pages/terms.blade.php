@extends('layouts.site')

@section('title', __('Terms of Service').' · '.config('app.name'))

@section('content')
<section class="page-hero" style="background-image: url('{{ asset('images/hero/hero-2.jpg') }}');">
    <div class="site-container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('Home') }}</a><span>/</span><span>{{ __('Terms of Service') }}</span>
        </nav>
        <h1>{{ __('Terms of Service') }}</h1>
        <p style="color: rgba(255,255,255,0.8); margin-top: 8px; font-size: 0.85rem;">{{ __('Last updated: January 1, 2026') }}</p>
    </div>
</section>

<section class="section">
    <div class="site-container-narrow">
        <div style="display: flex; flex-direction: column; gap: 36px;">
            @foreach([
                ['Agreement to Terms', [
                    'These Terms of Service ("Terms") govern your access to and use of '.config('app.name').' ("the Fund", "we", "us"), including our website, member dashboard, mobile application, and all financial products offered through them.',
                    'By registering an account, accessing the Services, or conducting any transaction, you agree to be bound by these Terms and our Privacy Policy. If you are opening an account on behalf of a business or another person, you confirm you are authorized to do so.',
                ]],
                ['Eligibility', [
                    'You must be at least 18 years old (or the age of majority in your jurisdiction) and legally capable of entering into binding contracts to hold a member account.',
                    'We may decline or close accounts at our discretion where required by law or where we cannot complete identity verification.',
                ]],
                ['Your Account', [
                    'You are responsible for maintaining the confidentiality of your login credentials and for all activity that occurs under your account. Notify us immediately of any unauthorized use.',
                    'You agree to provide accurate, current, and complete information during registration and to keep it updated. Providing false information may result in account suspension.',
                ]],
                ['Deposits, Withdrawals & Transactions', [
                    'All deposits and withdrawals are processed at the discretion of the Fund and may be subject to review, verification, or holds required by anti money laundering (AML) and know your customer (KYC) regulations.',
                    'Interest rates, fees, and limits are published on our website and in your account documentation, and may change with notice as described in your account agreement.',
                    'Every transaction is recorded on your ledger with a unique reference number. You are responsible for reviewing your statements and reporting discrepancies within 60 days.',
                ]],
                ['Loans & Credit Products', [
                    'Loan products are subject to eligibility criteria, credit assessment, and approval. Rates, terms, and repayment schedules are set out in your individual loan agreement, which forms part of these Terms.',
                    'Failure to meet repayment obligations may result in penalties, suspension of services, or legal action as permitted by law.',
                ]],
                ['Prohibited Activities', [
                    'You may not use the Services for any unlawful purpose, including money laundering, terrorist financing, fraud, or evasion of sanctions. You may not attempt to breach security, scrape data, or interfere with the Services.',
                    'We monitor transactions for suspicious activity and may freeze accounts, request documentation, or report activity to authorities where required.',
                ]],
                ['Intellectual Property', [
                    'All content, trademarks, logos, and software comprising the Services are the property of the Fund or its licensors and are protected by intellectual property laws. You may not reproduce or distribute them without written permission.',
                ]],
                ['Disclaimers & Limitation of Liability', [
                    'The Services are provided "as is" without warranties of any kind, express or implied. We do not guarantee uninterrupted availability or error free operation.',
                    'To the maximum extent permitted by law, the Fund is not liable for indirect, incidental, or consequential damages arising from your use of the Services. Our aggregate liability shall not exceed the fees you paid us in the twelve months preceding the claim.',
                ]],
                ['Governing Law & Disputes', [
                    'These Terms are governed by the laws of the State of New York, without regard to conflict of law principles. Disputes shall first be addressed through our member support channels; unresolved disputes may be submitted to binding arbitration or the courts of New York.',
                ]],
                ['Changes to These Terms', [
                    'We may revise these Terms from time to time. Continued use of the Services after changes take effect constitutes acceptance. We will notify you of material changes by email or dashboard notice at least 30 days in advance.',
                ]],
                ['Contact', [
                    'Questions about these Terms? '.match (true) {
                        filled(setting('support_email')) && filled(setting('support_address')) => 'Contact our team at '.setting('support_email').' or write to '.setting('support_address').'.',
                        filled(setting('support_email')) => 'Contact our team at '.setting('support_email').'.',
                        filled(setting('support_address')) => 'Write to us at '.setting('support_address').'.',
                        default => 'Reach our team through the Contact page.',
                    },
                ]],
            ] as [$heading, $paragraphs])
                <section style="border-top: 1px solid var(--border); padding-top: 30px;">
                    <h2 style="margin-bottom: 14px; font-size: 1.25rem;">{{ $heading }}</h2>
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($paragraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</section>
@endsection
