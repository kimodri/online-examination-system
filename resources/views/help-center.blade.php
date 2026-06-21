<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Help Center — Examora</title>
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
        }

        .examora-header { border-bottom: 1px solid var(--border-soft); background: #fff; }
        .examora-logo { font-weight: 800; font-size: 1.4rem; color: var(--navy); text-decoration: none; }
        .examora-nav a { color: #aab0b8; text-decoration: none; font-weight: 500; font-size: .95rem; padding-bottom: .35rem; margin-right: 1.75rem; border-bottom: 2px solid transparent; }
        .examora-nav a.active { color: var(--teal); border-bottom-color: var(--teal); }
        .btn-examora-signin { background-color: var(--teal-dark); color: #fff; border: none; font-weight: 600; padding: .55rem 1.4rem; border-radius: .4rem; }
        .btn-examora-signin:hover { background-color: var(--navy); color: #fff; }
        .btn-examora-signup { background-color: var(--gold); color: #fff; border: none; font-weight: 600; padding: .55rem 1.4rem; border-radius: .4rem; margin-right: .6rem; }
        .btn-examora-signup:hover { background-color: var(--gold-hover); color: #fff; }

        .help-hero { text-align: center; padding: 2.5rem 0 1rem; }
        .help-hero h1 { font-weight: 800; font-size: 2.6rem; color: var(--navy); }
        .help-hero p { color: var(--text-gray); font-size: 1.02rem; }
        .search-box {
            max-width: 640px; margin: 1.75rem auto 0; background: #fff; border-radius: .85rem;
            box-shadow: 0 1px 2px rgba(0,32,69,.04), 0 8px 20px rgba(0,32,69,.06);
            display: flex; align-items: center; padding: .4rem .4rem .4rem 1.1rem;
        }
        .search-box i { color: var(--teal-dark); font-size: 1.1rem; margin-right: .75rem; }
        .search-box input { border: none; outline: none; flex: 1; font-size: 1rem; padding: .65rem 0; background: transparent; }

        .faq-card { background: #fff; border-radius: .65rem; box-shadow: 0 1px 2px rgba(0,32,69,.03); margin-bottom: .85rem; overflow: hidden; }
        .faq-question {
            display: flex; align-items: center; justify-content: space-between; gap: 1rem;
            padding: 1.1rem 1.4rem; cursor: pointer; font-weight: 700; color: var(--navy);
        }
        .faq-question i { transition: transform .2s ease; color: var(--teal-dark); flex-shrink: 0; }
        .faq-question.collapsed i { transform: rotate(-90deg); }
        .faq-answer { padding: 0 1.4rem 1.1rem; color: var(--text-gray); font-size: .92rem; }

        .still-need-help { background: #ffffff; border: 1px solid var(--border-soft); border-radius: .85rem; padding: 1.75rem; box-shadow: 0 4px 12px rgba(0,32,69,.03); }
        .still-need-help h3 { font-weight: 700; font-size: 1.15rem; margin-bottom: .6rem; }
        .still-need-help p { color: var(--text-gray); font-size: .92rem; }
        .btn-contact { background-color: var(--teal-dark); color: #fff; border: none; font-weight: 600; padding: .7rem 1.3rem; border-radius: .55rem; }
        .btn-contact:hover { background-color: var(--navy); color: #fff; }

        .resource-card { background: #ffffff; border: 1px solid var(--border-soft); border-radius: .85rem; padding: 2rem 1.5rem; text-align: center; height: 100%; box-shadow: 0 4px 12px rgba(0,32,69,.03); }
        .resource-card i { font-size: 1.7rem; color: var(--teal-dark); margin-bottom: .9rem; display: block; }
        .resource-card h3 { font-weight: 700; font-size: 1.05rem; margin-bottom: .5rem; }
        .resource-card p { color: var(--text-gray); font-size: .9rem; margin-bottom: .9rem; }
        .resource-card a { color: var(--teal-dark); font-weight: 700; text-decoration: none; font-size: .92rem; }
        .resource-card a:hover { color: var(--navy); }

        .site-footer { background-color: var(--page-bg); padding: 3.5rem 0 1.5rem; }
        .site-footer h6 { font-weight: 700; color: var(--navy); font-size: .85rem; margin-bottom: 1rem; }
        .site-footer a.link { color: var(--text-gray); text-decoration: none; font-size: .9rem; display: block; margin-bottom: .6rem; }
        .site-footer a.link:hover { color: var(--teal); }
        .site-footer .brand { font-weight: 800; font-size: 1.3rem; color: var(--navy); margin-bottom: .75rem; display: block; }
        .site-footer .desc { color: var(--text-gray); font-size: .9rem; max-width: 320px; }
        .site-footer .socials { display: flex; gap: .75rem; margin-top: 1.25rem; }
        .site-footer .socials a { width: 36px; height: 36px; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; color: var(--text-gray); }
        .footer-bottom { border-top: 1px solid var(--border-soft); padding-top: 1.25rem; margin-top: 2.5rem; font-size: .85rem; color: var(--text-gray); }
        .footer-bottom a { color: var(--navy); font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>

    <header class="examora-header py-3">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="examora-logo">
                <img src="{{ asset('images/examora_logo_header.png') }}" alt="Examora Logo" style="height: 38px;">
            </a>
            <nav class="examora-nav d-none d-md-flex">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('help.center') }}" class="active">Help Center</a>
            </nav>
            <div>
                <a href="{{ route('registration.viewRegistration') }}" class="btn btn-examora-signup">Sign up</a>
                <a href="{{ route('login.viewLogin') }}" class="btn btn-examora-signin">Sign in</a>
            </div>
        </div>
    </header>

    <main class="container py-4">

        <section class="help-hero">
            <h1>How can we help?</h1>
            <p>Search our knowledge base for answers, tutorials, and faculty resources.</p>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="faqSearch" placeholder="Type your question here...">
            </div>
        </section>

        <section class="row g-5 my-4">
            <div class="col-lg-4">
                <h2 class="fw-bold mb-2">Frequently Asked Questions</h2>
                <p class="text-secondary mb-4">Can't find what you're looking for? Here are the most common questions from our academic community.</p>

                <div class="still-need-help">
                    <h3>Still need help?</h3>
                    <p>Our support team is available 24/7 for critical exam issues.</p>
                    <a href="mailto:support@examora.edu" class="btn btn-contact">
                        <i class="bi bi-question-circle me-1"></i> Contact Support
                    </a>
                </div>
            </div>

            <div class="col-lg-8" id="faqList">
                @php
                    $faqs = [
                        [
                            'q' => 'How do I reset my institutional password?',
                            'a' => "To reset your password, click the 'Forgot Password' link on the login screen. You'll receive a reset link at your registered institutional email — it expires after 30 minutes for security.",
                        ],
                        [
                            'q' => 'What happens if my internet disconnects during an exam?',
                            'a' => "Examora features an 'Offline Continuity' mode. Your progress is saved locally and re-synced automatically once your connection returns, so you won't lose answered questions. The exam timer continues to run server-side regardless of your connection.",
                        ],
                        [
                            'q' => 'How can I view my detailed performance analytics?',
                            'a' => "Navigate to the 'Exams' tab in your dashboard and select 'Completed'. Click any exam to see your full score breakdown, or visit your Performance page for a history across every subject you've taken exams in.",
                        ],
                        [
                            'q' => 'Are my exams compatible with mobile devices?',
                            'a' => "Yes, Examora is fully responsive. However, for proctored exams, we highly recommend using a desktop or laptop for the most stable experience, since some exams may require a webcam or a wider screen for the question navigator.",
                        ],
                    ];
                @endphp
                @foreach($faqs as $i => $faq)
                    <div class="faq-card faq-item">
                        <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faqAnswer{{ $i }}" aria-expanded="true">
                            <span class="faq-q-text">{{ $faq['q'] }}</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                        <div id="faqAnswer{{ $i }}" class="collapse show">
                            <div class="faq-answer">{{ $faq['a'] }}</div>
                        </div>
                    </div>
                @endforeach
                <p class="text-secondary text-center mt-3 mb-0 d-none" id="noResults">No questions match your search.</p>
            </div>
        </section>

        <section class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="resource-card">
                    <i class="bi bi-collection-play"></i>
                    <h3>Video Tutorials</h3>
                    <p>Visual walk-throughs for every feature on the platform.</p>
                    <a href="#">Watch Now &rarr;</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="resource-card">
                    <i class="bi bi-file-earmark-text"></i>
                    <h3>Documentation</h3>
                    <p>For developers looking to integrate Examora into LMS systems.</p>
                    <a href="#">View Docs &rarr;</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="resource-card">
                    <i class="bi bi-people"></i>
                    <h3>Community Forum</h3>
                    <p>Discuss best practices with other educators and students.</p>
                    <a href="#">Join Discussion &rarr;</a>
                </div>
            </div>
        </section>

    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <span class="brand">Examora</span>
                    <p class="desc">Empowering academic institutions with precision-driven assessment tools designed for the future of education.</p>
                    <div class="socials">
                        <a href="#"><i class="bi bi-globe"></i></a>
                        <a href="#"><i class="bi bi-globe2"></i></a>
                        <a href="#"><i class="bi bi-share"></i></a>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <h6>Company</h6>
                    <a href="{{ route('about') }}" class="link">Our Story</a>
                    <a href="#" class="link">Careers</a>
                    <a href="#" class="link">Press Kit</a>
                    <a href="#" class="link">Contact</a>
                </div>
                <div class="col-md-3 col-6">
                    <h6>Legal</h6>
                    <a href="{{ route('terms') }}" class="link">Privacy Policy</a>
                    <a href="{{ route('terms') }}" class="link">Terms of Service</a>
                    <a href="#" class="link">Security Standards</a>
                    <a href="#" class="link">Compliance</a>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
                <span>&copy; 2026 Web Development Project by De Leon, Ferriol, Magan, &amp; Valdez</span>
                <a href="{{ route('terms') }}">Terms of Service &amp; Privacy Policy</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Chevron flips on collapse/expand
        document.querySelectorAll('.faq-question').forEach(q => {
            const target = document.querySelector(q.dataset.bsTarget);
            target.addEventListener('hide.bs.collapse', () => q.classList.add('collapsed'));
            target.addEventListener('show.bs.collapse', () => q.classList.remove('collapsed'));
        });

        // Lightweight client-side FAQ search
        const searchInput = document.getElementById('faqSearch');
        const items = document.querySelectorAll('.faq-item');
        const noResults = document.getElementById('noResults');
        searchInput.addEventListener('input', () => {
            const term = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;
            items.forEach(item => {
                const text = item.querySelector('.faq-q-text').textContent.toLowerCase();
                const match = text.includes(term);
                item.style.display = match ? '' : 'none';
                if (match) visibleCount++;
            });
            noResults.classList.toggle('d-none', visibleCount !== 0);
        });
    </script>
</body>
</html>
