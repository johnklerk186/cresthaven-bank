@extends('layouts.site')

@section('title', __('Privacy Policy').' · '.config('app.name'))

@section('content')
<section class="page-hero" style="background-image: url('{{ asset('images/hero/hero-3.jpg') }}');">
    <div class="site-container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('Home') }}</a><span>/</span><span>{{ __('Privacy Policy') }}</span>
        </nav>
        <h1>{{ __('Privacy Policy') }}</h1>
        <p style="color: rgba(255,255,255,0.8); margin-top: 8px; font-size: 0.85rem;">{{ __('Last updated: January 1, 2026') }}</p>
    </div>
</section>

<section class="section">
    <div class="site-container-narrow">
        <div style="display: flex; flex-direction: column; gap: 36px;">
            @foreach([
                ['Introduction', [
                    'This Privacy Policy explains how '.config('app.name').' ("the Fund", "we", "us") collects, uses, discloses, and safeguards your personal information when you use our website, member dashboard, mobile application, and related services (collectively, the "Services").',
                    'By creating an account or using our Services, you agree to the practices described in this policy. If you do not agree, please do not use the Services.',
                ]],
                ['Information We Collect', [
                    'We collect information you provide directly: your name, email address, phone number, date of birth, government issued identification details, residential address, employment information, and payment or bank account details used to fund your account.',
                    'We also collect information automatically: device identifiers, IP address, browser type, pages visited, transaction timestamps, and approximate location derived from your IP address.',
                    'When you contact member support, we retain the content of those communications for quality assurance and dispute resolution.',
                ]],
                ['How We Use Your Information', [
                    'We use your information to operate your account, process deposits and withdrawals, verify your identity under know your customer (KYC) requirements, detect and prevent fraud, meet regulatory and tax obligations, and send service related communications.',
                    'With your consent, we may also send product updates, rate alerts, and financial education materials. You may opt out of marketing communications at any time from your dashboard settings or via the unsubscribe link in any email.',
                ]],
                ['Information Sharing', [
                    'We do not sell your personal information. We share data only with service providers who assist in operating the Services (payment processors, identity verification vendors, cloud hosting), regulators and law enforcement when legally required, and in connection with a merger or acquisition.',
                    'Aggregated, anonymized statistics may be used for internal analysis and public reporting.',
                ]],
                ['Data Security', [
                    'We protect your information using industry standard safeguards: encryption in transit (TLS 1.2+) and at rest (AES-256), role based access controls, multifactor authentication for staff, and continuous fraud monitoring.',
                    'No method of transmission or storage is completely secure. You are responsible for keeping your password confidential and notifying us immediately of any suspected unauthorized access.',
                ]],
                ['Data Retention', [
                    'We retain your information for as long as your account is active and for the period required by applicable financial regulations, typically seven years after account closure for transaction records.',
                    'You may request deletion of your personal data, subject to legal retention obligations, by contacting our support team.',
                ]],
                ['Your Rights', [
                    'Depending on your jurisdiction, you may have the right to access, correct, export, or delete your personal information; to object to or restrict certain processing; and to withdraw consent for marketing communications.',
                    'To exercise any of these rights, '.(filled(setting('support_email')) ? 'contact us at '.setting('support_email') : 'reach us through the Contact page').'. We will respond within 30 days.',
                ]],
                ['Cookies', [
                    'We use cookies and similar technologies to keep you signed in, remember your preferences, and understand how the Services are used. You can control cookies through your browser settings, though disabling them may affect functionality.',
                ]],
                ['Changes to This Policy', [
                    'We may update this policy from time to time. Material changes will be announced on this page and, where appropriate, by email to account holders at least 30 days before they take effect.',
                ]],
                ['Contact Us', [
                    'Questions about this policy or our data practices? '.match (true) {
                        filled(setting('support_email')) && filled(setting('support_address')) => 'Reach our privacy team at '.setting('support_email').' or write to '.setting('support_address').'.',
                        filled(setting('support_email')) => 'Reach our privacy team at '.setting('support_email').'.',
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
