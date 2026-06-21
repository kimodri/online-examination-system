@extends($role === 'creator' ? 'layouts.faculty' : 'layouts.taker')

@section('title', 'Terms & Privacy')

@push('styles')
<style>
    .legal-card-portal {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--line-soft);
        box-shadow: var(--shadow-card);
        padding: 32px;
    }
    .legal-card-portal h2 {
        font-size: 18px;
        color: var(--teal-700);
        margin-top: 24px;
        margin-bottom: 8px;
        font-weight: 700;
    }
    .legal-card-portal p {
        color: var(--ink-500);
        font-size: 14px;
        line-height: 1.65;
        margin-bottom: 16px;
    }
    .legal-meta-portal {
        display: flex;
        gap: 16px;
        color: var(--ink-400);
        font-size: 12px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--line-soft);
        padding-bottom: 12px;
    }
    .version-badge {
        background: var(--teal-100);
        color: var(--teal-700);
        font-weight: 700;
        padding: 2px 8px;
        border-radius: var(--radius-pill);
    }
    .quote-card {
        background: var(--line-soft);
        border-left: 4px solid var(--teal-600);
        padding: 12px 16px;
        border-radius: var(--radius-sm);
        font-style: italic;
        color: var(--ink-700);
        margin-bottom: 16px;
    }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Terms of Service & Privacy Policy</h1>
            <p class="page-head__subtitle">Please read our terms and policy rules for using Examora.</p>
        </div>
    </div>

    <div class="legal-card-portal">
        <div class="legal-meta-portal">
            <span>Last Updated: June 22, 2026</span>
            <span class="version-badge">Version 1.0.0</span>
        </div>

        <h2>1. Acceptance of Terms</h2>
        <p>By accessing and using the Examora Academic Portal (hereinafter "the Service"), you acknowledge that you have read, understood, and agreed to be bound by these Terms and Conditions. This agreement constitutes a legally binding contract between you and Examora Ltd.</p>
        <div class="quote-card">"Your continued use of the platform following the publication of changes to these terms signifies your acceptance of those changes."</div>
        <p>If you do not agree to these terms, you must immediately cease all access to the Service. The Service is intended for individuals who are at least 13 years of age, or the age of majority in your jurisdiction.</p>

        <h2>2. User Obligations</h2>
        <p>Users of Examora are expected to maintain the highest standards of academic integrity. By using our platform, you commit to the following obligations:</p>
        <p><strong>Authenticity:</strong> You must provide accurate and complete registration information and maintain the security of your credentials.</p>
        <p><strong>Academic Honesty:</strong> You will not use the platform to facilitate cheating, plagiarism, or any form of academic misconduct.</p>
        <p><strong>System Integrity:</strong> You will not attempt to bypass security measures, scrape data without authorization, or inject malicious code.</p>

        <h2>3. Data Privacy</h2>
        <p>Your privacy is fundamental to our academic mission. We collect and process data in accordance with global standards, including GDPR and FERPA compliance. We collect profile info, assessment performance metrics, and interaction logs to improve educational outcomes.</p>
        <p>We collect profile info, assessment performance metrics, and interaction logs to improve educational outcomes. We never sell your data. Information is shared only with verified institutional partners upon your explicit consent.</p>

        <h2>4. Intellectual Property</h2>
        <p>All content, including but not limited to assessment questions, software architecture, branding, and pedagogical methodologies, is the exclusive property of Examora.</p>
        <p>Users are granted a non-exclusive, non-transferable license to access the content for personal, non-commercial educational use. Reproducing, distributing, or modifying platform content without written consent is strictly prohibited.</p>

        <h2>5. Liability Limitations</h2>
        <p>Examora provides the Service "as is" and "as available." We do not warrant that the Service will be uninterrupted or error-free. Examora shall not be liable for any indirect, incidental, special, consequential, or punitive damages, or any loss of profits or revenues, whether incurred directly or indirectly.</p>
    </div>
@endsection
