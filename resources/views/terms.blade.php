<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terms of Service — Examora</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/examora_favicon_icon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #002045;
            --teal-dark: #0b6876;
            --teal: #0f6e7e;
            --gold: #c9962e;
            --gold-hover: #b3841f;
            --page-bg: #e3f6fa;
            --border-soft: #d3eaf0;
            --text-gray: #5b6168;
        }
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: var(--navy);
            background-color: var(--page-bg);
            margin: 0;
            padding-top: 73px; /* Header offset */
        }

        .examora-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            border-bottom: 1px solid var(--border-soft);
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .examora-header.scrolled {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding-top: 0.6rem !important;
            padding-bottom: 0.6rem !important;
            box-shadow: 0 4px 30px rgba(0, 32, 69, 0.08);
            border-bottom-color: rgba(0, 32, 69, 0.05);
        }
        .examora-logo { font-weight: 800; font-size: 1.4rem; color: var(--navy); text-decoration: none; }
        .examora-nav a { color: #aab0b8; text-decoration: none; font-weight: 500; font-size: .95rem; padding-bottom: .35rem; margin-right: 1.75rem; border-bottom: 2px solid transparent; }
        .examora-nav a.active { color: var(--teal); border-bottom-color: var(--teal); }
        .examora-nav a:hover { color: var(--teal); border-bottom-color: var(--teal); }
        .examora-nav:hover a.active:not(:hover) { color: #aab0b8; border-bottom-color: transparent; }
        .btn-examora-signin {
            background-color: var(--teal-dark);
            color: #fff !important;
            border: none;
            font-weight: 600;
            padding: 0.55rem 1.45rem;
            border-radius: 0.5rem;
            font-size: 0.92rem;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(11, 104, 118, 0.15);
            display: inline-block;
        }

        .btn-examora-signin:hover {
            background-color: var(--navy);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 32, 69, 0.2);
        }
        .btn-examora-signup { background-color: var(--gold); color: #fff; border: none; font-weight: 600; padding: .55rem 1.4rem; border-radius: .4rem; margin-right: .6rem; }
        .btn-examora-signup:hover { background-color: var(--gold-hover); color: #fff; }

        .legal-card { background: #fff; border-radius: 1rem; padding: 3rem; box-shadow: 0 1px 2px rgba(0,32,69,.04), 0 8px 24px rgba(0,32,69,.05); }
        .eyebrow { display: flex; align-items: center; gap: .5rem; font-weight: 700; font-size: .8rem; letter-spacing: .05em; text-transform: uppercase; color: var(--teal-dark); margin-bottom: .75rem; }
        .legal-card h1 { font-weight: 800; font-size: 2.3rem; color: var(--navy); }
        .legal-meta { display: flex; align-items: center; gap: .9rem; color: var(--text-gray); font-size: .9rem; margin-top: .5rem; }
        .version-pill { background: #dceaee; color: var(--teal-dark); font-weight: 600; font-size: .8rem; padding: .25rem .75rem; border-radius: 1rem; }
        .legal-card h2 { font-weight: 800; font-size: 1.5rem; color: var(--teal-dark); margin-top: 2.5rem; margin-bottom: 1rem; }
        .legal-card p { color: #2a2f36; line-height: 1.7; }
        .legal-quote {
            background: #eaf7fa; border-left: 4px solid var(--teal-dark);
            border-radius: .4rem; padding: 1.25rem 1.5rem; font-style: italic; color: var(--navy);
        }
        .obligation-item { display: flex; gap: .85rem; margin-bottom: 1.1rem; }
        .obligation-item i { color: var(--gold); font-size: 1.1rem; flex-shrink: 0; margin-top: .2rem; }
        .privacy-card { background: #eaf7fa; border-radius: .65rem; padding: 1.5rem; height: 100%; }
        .privacy-card i { color: var(--teal-dark); font-size: 1.3rem; margin-bottom: .6rem; display: block; }
        .privacy-card h3 { font-weight: 700; font-size: 1.05rem; margin-bottom: .4rem; }
        .privacy-card p { font-size: .9rem; color: var(--text-gray); margin: 0; }
        .liability-alert { background: #fbe2e2; color: #8a2c2a; border-radius: .5rem; padding: 1.25rem 1.5rem; }

        .footer-bottom { border-top: 1px solid var(--border-soft); padding: 1.5rem 0; margin-top: 2rem; font-size: .85rem; color: var(--text-gray); }
        .footer-bottom a { color: var(--navy); font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>

    <header class="examora-header py-3">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="examora-logo">
                <img src="{{ asset('images/examora_logo_header.png') }}" alt="Examora Logo" style="height: 38px;">
            </a>
            <div class="d-flex align-items-center">
                <nav class="examora-nav d-none d-md-flex align-items-center">
                    <a href="{{ url('/#about') }}" class="mb-0">About</a>
                    <a href="{{ url('/#help-center') }}" class="mb-0">Help Center</a>
                </nav>
                <div class="ms-3 d-none d-md-block">
                    <a href="{{ route('login.viewLogin') }}" class="btn-examora-signin text-decoration-none">Sign In</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <div class="legal-card">
            <div class="eyebrow"><i class="bi bi-file-earmark-text"></i> Regulatory Framework</div>
            <h1>Terms of Service</h1>
            <div class="legal-meta">
                <span><i class="bi bi-clock-history"></i> Last Updated: June 24, 2026</span>
                <span class="version-pill">Version 1.0.0</span>
            </div>
            <hr class="my-4" style="border-color: var(--border-soft);">

            <h2>1. Acceptance of Terms</h2>
            <p>By accessing and using the Examora Academic Portal (hereinafter "the Service"), you acknowledge that you have read, understood, and agreed to be bound by these Terms and Conditions. This agreement constitutes a legally binding contract between you and Examora Ltd.</p>
            <div class="legal-quote my-3">"Your continued use of the platform following the publication of changes to these terms signifies your acceptance of those changes."</div>
            <p>If you do not agree to these terms, you must immediately cease all access to the Service. The Service is intended for individuals who are at least 13 years of age, or the age of majority in your jurisdiction.</p>

            <h2>2. User Obligations</h2>
            <p>Users of Examora are expected to maintain the highest standards of academic integrity. By using our platform, you commit to the following obligations:</p>
            <div class="mt-3">
                <div class="obligation-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><strong>Authenticity:</strong> You must provide accurate and complete registration information and maintain the security of your credentials.</div>
                </div>
                <div class="obligation-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><strong>Academic Honesty:</strong> You will not use the platform to facilitate cheating, plagiarism, or any form of academic misconduct.</div>
                </div>
                <div class="obligation-item">
                    <i class="bi bi-check-circle-fill"></i>
                    <div><strong>System Integrity:</strong> You will not attempt to bypass security measures, scrape data without authorization, or inject malicious code.</div>
                </div>
            </div>

            <h2>3. Data Privacy</h2>
            <p>Your privacy is fundamental to our academic mission. We collect and process data in accordance with global standards, including GDPR and FERPA compliance.</p>
            <div class="row g-3 my-2">
                <div class="col-md-6">
                    <div class="privacy-card">
                        <i class="bi bi-database"></i>
                        <h3>Data Collection</h3>
                        <p>We collect profile info, assessment performance metrics, and interaction logs to improve educational outcomes.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="privacy-card">
                        <i class="bi bi-share"></i>
                        <h3>Third-Party Access</h3>
                        <p>We never sell your data. Information is shared only with verified institutional partners upon your explicit consent.</p>
                    </div>
                </div>
            </div>
            <p class="mt-3">Users have the right to request access to, correction of, or deletion of their personal data. All data transmission is encrypted using industry-standard TLS protocols.</p>

            <h2>4. Intellectual Property</h2>
            <p>All content, including but not limited to assessment questions, software architecture, branding, and pedagogical methodologies, is the exclusive property of Examora.</p>
            <p>Users are granted a non-exclusive, non-transferable license to access the content for personal, non-commercial educational use. Reproducing, distributing, or modifying platform content without written consent is strictly prohibited.</p>

            <h2>5. Liability Limitations</h2>
            <p>Examora provides the Service "as is" and "as available." We do not warrant that the Service will be uninterrupted or error-free. To the maximum extent permitted by law:</p>
            <div class="liability-alert mt-3">
                Examora shall not be liable for any indirect, incidental, special, consequential, or punitive damages, or any loss of profits or revenues, whether incurred directly or indirectly.
            </div>

            <h2>6. Governing Law</h2>
            <p>This agreement shall be governed by and construed in accordance with the laws applicable to academic institutions operating within the Republic of the Philippines, without regard to its conflict of law provisions.</p>

            <h2>7. Contact</h2>
            <p>Questions about these Terms can be directed to the Examora team via the <a href="{{ url('/#help-center') }}" style="color: var(--teal-dark); font-weight: 600;">Help Center</a>.</p>
        </div>

        <div class="footer-bottom d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
            <span>&copy; 2026 Web Development Project by De Leon, Ferriol, Magan, &amp; Valdez</span>
            <div>
                <a href="{{ url('/#help-center') }}" style="color: var(--navy); font-weight: 600; text-decoration: none; margin-right: 1.75rem;">Help Center</a>
                <a href="{{ route('terms') }}" style="color: var(--navy); font-weight: 600; text-decoration: none;">Terms of Service</a>
            </div>
        </div>
    </main>

    <script>
        // Header scroll effect
        const header = document.querySelector('.examora-header');
        if (header) {
            const handleScroll = () => {
                if (window.scrollY > 20) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            };
            window.addEventListener('scroll', handleScroll);
            handleScroll();
        }
    </script>
</body>
</html>
