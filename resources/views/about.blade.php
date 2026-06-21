<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us — Examora</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/examora_favicon_icon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #002045;
            --teal-dark: #0b6876;
            --teal: #0f6e7e;
            --teal-btn: #519cab;
            --teal-btn-hover: #468a98;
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

        /* ---------- Header (shared pattern across public pages) ---------- */
        .examora-header { border-bottom: 1px solid var(--border-soft); background: #fff; }
        .examora-logo { font-weight: 800; font-size: 1.4rem; color: var(--navy); text-decoration: none; }
        .examora-nav a { color: #aab0b8; text-decoration: none; font-weight: 500; font-size: .95rem; padding-bottom: .35rem; margin-right: 1.75rem; border-bottom: 2px solid transparent; }
        .examora-nav a.active { color: var(--teal); border-bottom-color: var(--teal); }
        .btn-examora-signin { background-color: var(--teal-dark); color: #fff; border: none; font-weight: 600; padding: .55rem 1.4rem; border-radius: .4rem; }
        .btn-examora-signin:hover { background-color: var(--navy); color: #fff; }
        .btn-examora-signup { background-color: var(--gold); color: #fff; border: none; font-weight: 600; padding: .55rem 1.4rem; border-radius: .4rem; margin-right: .6rem; }
        .btn-examora-signup:hover { background-color: var(--gold-hover); color: #fff; }

        /* ---------- Hero ---------- */
        .about-hero {
            background: #fff;
            border-radius: 1rem;
            padding: 3rem;
            box-shadow: 0 1px 2px rgba(0,32,69,.04), 0 8px 24px rgba(0,32,69,.05);
        }
        .pill-academic {
            display: inline-flex; align-items: center;
            background-color: #dceaee; color: var(--teal-dark);
            font-weight: 700; font-size: .8rem;
            padding: .35rem .85rem; border-radius: 2rem; margin-bottom: 1.25rem;
        }
        .about-hero h1 { font-weight: 800; font-size: 2.6rem; line-height: 1.15; color: var(--navy); }
        .about-hero p { color: var(--text-gray); font-size: 1.02rem; max-width: 480px; }
        .badge-rings {
            width: 220px; height: 220px; border-radius: 50%;
            background: #d9f0f4; display: flex; align-items: center; justify-content: center;
        }
        .badge-rings .inner {
            width: 150px; height: 150px; border-radius: 50%;
            background: var(--teal-dark); display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 3rem;
        }

        /* ---------- Our Story ---------- */
        .story-img-wrap { position: relative; border-radius: .75rem; overflow: hidden; aspect-ratio: 4/3; }
        .story-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .story-img-caption {
            position: absolute; left: 0; right: 0; bottom: 0;
            background: linear-gradient(0deg, rgba(0,15,30,.82), transparent);
            color: #fff; padding: 1.25rem 1.5rem;
        }
        .story-img-caption strong { font-size: 1.05rem; display: block; }
        .story-img-caption span { font-size: .82rem; opacity: .85; }
        .story-stats { display: flex; gap: 2.5rem; margin-top: 1.75rem; }
        .story-stats .num { font-weight: 800; font-size: 1.9rem; color: var(--teal-dark); }
        .story-stats .label { font-size: .82rem; color: var(--text-gray); }
        .story-stats .divider { width: 1px; background: var(--border-soft); }

        /* ---------- Pillars ---------- */
        .pillar-card {
            background: #fff; border: 1px solid var(--border-soft); border-radius: .85rem;
            padding: 1.75rem; height: 100%;
        }
        .pillar-card.highlight { background: var(--teal-dark); color: #fff; border-color: var(--teal-dark); }
        .pillar-card .icon { font-size: 1.5rem; color: var(--teal-dark); margin-bottom: .9rem; display: block; }
        .pillar-card.highlight .icon { color: #fff; }
        .pillar-card h3 { font-weight: 700; font-size: 1.1rem; margin-bottom: .5rem; }
        .pillar-card p { font-size: .9rem; color: var(--text-gray); margin: 0; }
        .pillar-card.highlight p { color: rgba(255,255,255,.85); }

        /* ---------- Team ---------- */
        .team-avatar {
            width: 100%; aspect-ratio: 1; border-radius: .75rem;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 800; font-size: 2.5rem;
            object-fit: cover;
        }
        .team-name { font-weight: 700; color: var(--navy); margin-top: .9rem; margin-bottom: .15rem; }
        .team-role { font-size: .78rem; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; color: var(--teal-dark); }

        /* ---------- CTA ---------- */
        .grad-cta { background-color: #07162b; border-radius: 1rem; padding: 3.5rem 2rem; text-align: center; }
        .grad-cta h2 { color: #fff; font-weight: 800; font-size: 2rem; }
        .grad-cta p { color: #b9c3cf; }
        .btn-explore { background-color: var(--teal-btn); color: #fff; border: none; font-weight: 700; padding: .75rem 1.75rem; border-radius: .6rem; }
        .btn-explore:hover { background-color: var(--teal-btn-hover); color: #fff; }
        .btn-github { background: transparent; border: 1.5px solid rgba(255,255,255,.3); color: #fff; font-weight: 700; padding: .75rem 1.75rem; border-radius: .6rem; }
        .btn-github:hover { border-color: #fff; color: #fff; }

        /* ---------- Footer ---------- */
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
                <a href="{{ route('about') }}" class="active">About</a>
                <a href="{{ route('help.center') }}">Help Center</a>
            </nav>
            <div>
                <a href="{{ route('registration.viewRegistration') }}" class="btn btn-examora-signup">Sign up</a>
                <a href="{{ route('login.viewLogin') }}" class="btn btn-examora-signin">Sign in</a>
            </div>
        </div>
    </header>

    <main class="container py-5">

        {{-- Hero --}}
        <section class="about-hero d-flex flex-wrap align-items-center justify-content-between gap-4 mb-5">
            <div style="max-width:560px;">
                <span class="pill-academic">Academic Driven</span>
                <h1 class="mb-3">Simplifying Online Assessments</h1>
                <p>Examora is a web-based Online Examination System developed as part of our Web Development course project. It allows educators to create subjects, build examinations, and monitor student performance, while enabling students to enroll and take assessments in a simple and organized environment.</p>
            </div>
            <div class="badge-rings">
                <div class="inner"><i class="bi bi-patch-check-fill"></i></div>
            </div>
        </section>

        {{-- Our Story --}}
        <section class="row g-5 align-items-center mb-5">
            <div class="col-lg-6">
                <div class="story-img-wrap bg-secondary-subtle">
                    {{-- Swap for a real team photo asset when available --}}
                    <img src="{{ asset('images/group3.JPG') }}" alt="Group 3 planning session">
                    <div class="story-img-caption">
                        <strong>Created in June 2026</strong>
                        <span>A final project requirement for Web Development</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-3">Our Story</h2>
                <p class="text-secondary">Examora was developed by Group 3 as a Web Development course project to create a centralized, user-friendly online examination platform.</p>
<p class="text-secondary">Designed to simplify assessments, the platform allows educators to manage subjects, build question banks, and monitor performance in one place, while enabling students to easily join classes, take examinations, and track their progress in a personalized dashboard.</p>

                <div class="story-stats">
                    <div><div class="num">5 days</div><div class="label">Project Development</div></div>
                    <div class="divider"></div>
                    <div><div class="num">99.9%</div><div class="label">Pure Will Power + 0.01% Coffee</div></div>
                </div>
            </div>
        </section>

        {{-- Foundational Pillars --}}
        <section class="mb-5">
            <h2 class="fw-bold text-center mb-4">Foundational Pillars</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="pillar-card">
                        <i class="bi bi-cup-hot icon"></i>
                        <h3>Coffee Consumption</h3>
                        <p>67 cups consumed throughout planning, debugging, and late-night coding sessions.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="pillar-card highlight">
                        <i class="bi bi-eye icon"></i>
                        <h3>Stress Fun Level</h3>
                        <p>Frequently reached critical levels whenever merge conflicts and unexpected bugs appeared. It was fun!</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="pillar-card">
                        <i class="bi bi-shield-check icon"></i>
                        <h3>Bugs Defeated</h3>
                        <p>Countless errors identified, fixed, and replaced with new ones again. Consider farming, it has worms too and cuter.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Group Three --}}
        <section class="mb-5">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div>
                    <h2 class="fw-bold mb-1">GROUP THREE</h2>
                    <p class="text-secondary mb-0">This project was developed by Group 3 from BSCS 3-5 for the Web Development course.</p>
                </div>
                <a href="mailto:hello@examora.edu" class="btn btn-examora-signup">Join Our Team</a>
            </div>

            <div class="row g-4">
                @php
                    $team = [
                        ['Andrea Mhar De Leon', 'Quality Assurance & Documentation', 'images/andrea.jpg'],
                        ['Angelica Mae Ferriol', 'Frontend Developer & UI/UX Designer', 'images/angelica.jpg'],
                        ['Kim Audrey Magan', 'Backend Development', 'images/kim.jpg'],
                        ['Denmar Valdez', 'Database Administrator & Backend Support', 'images/denmar.jpeg'],
                    ];
                @endphp
                @foreach($team as $member)
                    <div class="col-6 col-md-3">
                        <img src="{{ asset($member[2]) }}" alt="{{ $member[0] }}" class="team-avatar">
                        <div class="team-name">{{ $member[0] }}</div>
                        <div class="team-role">{{ $member[1] }}</div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- CTA --}}
        <section class="grad-cta mb-5">
            <h2 class="mb-3">Ready to graduate?</h2>
            <p class="mb-4">We survived Git conflicts, debugging sessions, and submission deadlines.<br>Now it's your turn to explore Examora.</p>
            <a href="{{ url('/') }}" class="btn btn-explore me-2">Explore the website</a>
            <a href="https://github.com" target="_blank" rel="noopener" class="btn btn-github">View Github</a>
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

</body>
</html>
