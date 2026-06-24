<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Examora — Build your aura, one exam a time</title>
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
            --bg-soft: #f7f9fb;
            --border-soft: #e5e8eb;
            --text-gray: #5b6168;
            --gold: #c9962e;
            --gold-hover: #b3841f;
        }

        * { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 73px; /* Offset for fixed header anchor scroll */
        }

        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: var(--navy);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            padding-top: 73px; /* Header offset */
        }

        /* ---------- Header ---------- */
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

        .examora-logo {
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--navy);
            text-decoration: none;
        }

        .examora-nav a {
            color: #aab0b8;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            padding-bottom: 0.35rem;
            margin-right: 1.75rem;
            border-bottom: 2px solid transparent;
        }

        .examora-nav a:last-child {
            margin-right: 0;
        }

        .examora-nav a.active {
            color: var(--teal);
            border-bottom-color: var(--teal);
        }

        .examora-nav a:hover {
            color: var(--teal);
            border-bottom-color: var(--teal);
        }

        .examora-nav:hover a.active:not(:hover) {
            color: #aab0b8;
            border-bottom-color: transparent;
        }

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

        /* ---------- Hero ---------- */
        .examora-hero {
            min-height: calc(100vh - 73px);
            background-color: var(--bg-soft);
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
        }

        .examora-hero h1 {
            font-weight: 800;
            font-size: clamp(1.55rem, 4vw + 0.8rem, 2.85rem);
            line-height: 1.15;
            color: var(--navy);
        }

        .examora-hero h1 .accent {
            color: var(--teal);
        }

        .examora-hero p.lead {
            color: var(--text-gray);
            font-size: 1.05rem;
            max-width: 460px;
        }

        .btn-examora-cta {
            background-color: var(--gold);
            color: #fff;
            border: none;
            font-weight: 600;
            font-size: 1.05rem;
            padding: 0.85rem 1.9rem;
            border-radius: 0.65rem;
            text-decoration: none;
        }

        .btn-examora-cta:hover {
            background-color: var(--gold-hover);
            color: #fff;
        }

        .examora-hero-art {
            width: 100%;
            max-height: calc(100vh - 200px);
            aspect-ratio: 1 / 1.05;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .examora-hero-art img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* ---------- Footer ---------- */
        .examora-footer {
            background-color: var(--bg-soft);
            border-top: 1px solid var(--border-soft);
            font-size: 0.85rem;
            color: var(--text-gray);
        }

        .examora-footer a {
            color: var(--navy);
            font-weight: 600;
            text-decoration: none;
            margin-left: 1.75rem;
        }

        .examora-footer a:hover {
            color: var(--teal);
        }

        @media (max-width: 991px) {
            .examora-hero {
                align-items: flex-start;
                min-height: auto;
            }
            .examora-hero .col-lg-6 {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .examora-hero p.lead {
                margin-left: auto;
                margin-right: auto;
            }
            .examora-hero .row {
                --bs-gutter-y: 2rem;
            }
            .examora-hero-art {
                margin-top: 0;
                margin-left: auto;
                margin-right: auto;
                max-width: 260px;
                aspect-ratio: 1 / 1;
            }
        }

        @media (max-width: 767px) {
            .examora-hero .row { --bs-gutter-y: 1.5rem; }
            .examora-hero-art { max-width: 220px; aspect-ratio: 1 / 1; }
        }

        @media (max-width: 480px) {
            .examora-hero-art { max-width: 180px; }
        }

        /* ---------- About Hero & Story ---------- */
        .pill-academic {
            display: inline-flex; align-items: center;
            background-color: #dceaee; color: var(--teal-dark);
            font-weight: 700; font-size: .8rem;
            padding: .35rem .85rem; border-radius: 2rem;
        }
        .badge-rings {
            width: 220px; height: 220px; border-radius: 50%;
            background: #d9f0f4; display: flex; align-items: center; justify-content: center;
        }
        .badge-rings .inner {
            width: 150px; height: 150px; border-radius: 50%;
            background: var(--teal-dark); display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 3rem;
        }

        .story-img-wrap { position: relative; border-radius: .75rem; overflow: hidden; aspect-ratio: 4/3; }
        .story-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .story-img-caption {
            position: absolute; left: 0; right: 0; bottom: 0;
            background: linear-gradient(0deg, rgba(0,15,30,.82), transparent);
            color: #fff; padding: 1.25rem 1.5rem;
        }
        .story-img-caption strong { font-size: 1.05rem; display: block; }
        .story-img-caption span { font-size: .82rem; opacity: .85; }
        .story-stats { display: flex; gap: 1.5rem; margin-top: 1.75rem; }
        .story-stats .num { font-weight: 800; font-size: 1.9rem; color: var(--teal-dark); line-height: 1; margin-bottom: .2rem; }
        .story-stats .label { font-size: .78rem; color: var(--text-gray); }
        .story-stats .divider { width: 1px; background: var(--border-soft); align-self: stretch; }
        .story-stat-icon { color: var(--teal-dark); font-size: .9rem; margin-bottom: .3rem; display: block; }

        .pillar-card {
            background: #fff; border: 1px solid var(--border-soft); border-radius: .85rem;
            padding: 1.75rem; height: 100%;
            box-shadow: 0 4px 15px rgba(0, 32, 69, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .pillar-card .icon { font-size: 1.5rem; color: var(--teal-dark); margin-bottom: .9rem; display: block; transition: color 0.3s ease; }
        .pillar-card h3 { font-weight: 700; font-size: 1.1rem; margin-bottom: .5rem; transition: color 0.3s ease; }
        .pillar-card p { font-size: .9rem; color: var(--text-gray); margin: 0; transition: color 0.3s ease; }
        .pillar-card:hover {
            background: var(--teal-dark);
            color: #fff;
            border-color: var(--teal-dark);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(11, 104, 118, 0.25);
        }
        .pillar-card:hover .icon {
            color: #fff;
        }
        .pillar-card:hover h3 {
            color: #fff;
        }
        .pillar-card:hover p {
            color: rgba(255, 255, 255, 0.9);
        }

        .team-avatar {
            width: 100%; aspect-ratio: 1; border-radius: .75rem;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 800; font-size: 2.5rem;
            object-fit: cover;
        }
        .team-name { font-weight: 700; color: var(--navy); margin-top: .9rem; margin-bottom: .15rem; }
        .team-role { font-size: .78rem; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; color: var(--teal-dark); }

        /* ---------- Help FAQ & Resources ---------- */
        .help-hero { text-align: center; padding: 1.5rem 0 1rem; }
        .search-box {
            max-width: 640px; margin: 1.5rem auto 0; background: #fff; border-radius: .85rem;
            box-shadow: 0 1px 2px rgba(0,32,69,.04), 0 8px 20px rgba(0,32,69,.06);
            display: flex; align-items: center; padding: .4rem .4rem .4rem 1.1rem;
            border: 1px solid var(--border-soft);
        }
        .search-box i { color: var(--teal-dark); font-size: 1.1rem; margin-right: .75rem; }
        .search-box input { border: none; outline: none; flex: 1; font-size: 1rem; padding: .65rem 0; background: transparent; }

        .faq-card { background: #fff; border-radius: .65rem; box-shadow: 0 1px 2px rgba(0,32,69,.03); margin-bottom: .85rem; overflow: hidden; border: 1px solid var(--border-soft); }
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

        /* ---------- About Feature Chips & Platform Card ---------- */
        .about-feature-chip {
            display: inline-flex; align-items: center; gap: .4rem;
            background: #fff; border: 1px solid var(--border-soft);
            border-radius: 2rem; padding: .45rem .9rem;
            font-size: .82rem; font-weight: 600; color: var(--navy);
        }
        .about-feature-chip i { color: var(--teal-dark); }

        .about-platform-card {
            background: #fff; border: 1px solid var(--border-soft);
            border-radius: 1rem; padding: 1.4rem 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 32, 69, 0.06);
            width: 100%; max-width: 280px;
        }
        .about-platform-card .card-label {
            font-size: .75rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .05em; color: var(--teal-dark); margin-bottom: .9rem;
        }
        .about-platform-row {
            display: flex; align-items: center; gap: .75rem;
            padding: .6rem 0; border-bottom: 1px solid var(--border-soft);
        }
        .about-platform-row:last-child { border-bottom: none; }
        .about-platform-row .abt-icon {
            width: 2.25rem; height: 2.25rem; border-radius: .5rem;
            background: #dceaee; display: flex; align-items: center; justify-content: center;
            color: var(--teal-dark); font-size: 1rem; flex-shrink: 0;
        }
        .about-platform-row .abt-label { font-size: .82rem; font-weight: 700; color: var(--navy); }
        .about-platform-row .abt-sub { font-size: .74rem; color: var(--text-gray); }

        .story-callout {
            background: #eef7f8; border-left: 3px solid var(--teal-dark);
            border-radius: 0 .5rem .5rem 0; padding: .85rem 1.15rem;
            margin: 1.25rem 0; font-style: italic;
            color: var(--teal-dark); font-weight: 600; font-size: .95rem;
        }
    </style>
</head>
<body>

    <!-- Header -->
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
                    @auth
                        <a href="{{ auth()->user()->role === 'creator' ? route('creator.dashboard') : route('taker.dashboard') }}" class="btn-examora-signin text-decoration-none">Dashboard</a>
                    @else
                        <a href="{{ route('login.viewLogin') }}" class="btn-examora-signin text-decoration-none">Sign In</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="examora-hero py-4 py-lg-5">
        <div class="container py-2 py-lg-3">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 class="mb-4">
                        Build your aura,<br class="d-none d-lg-inline">
                        one exam a time<br class="d-none d-lg-inline">
                        with <span class="accent">Examora</span>
                    </h1>
                    <p class="lead mb-4">
                        Examora provides a streamlined, secure, and intuitive environment
                        for faculty to create assessments and students to showcase their
                        knowledge.
                    </p>
                    <div>
                        @auth
                            <a href="{{ auth()->user()->role === 'creator' ? route('creator.dashboard') : route('taker.dashboard') }}" class="btn btn-examora-cta">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('registration.viewRegistration') }}" class="btn btn-examora-cta">
                                Create New Account
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="examora-hero-art">
                        <img src="{{ asset('images/examora_cat_mascot.svg') }}" alt="Examora Cat Mascot" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5" style="background-color: #fff; border-top: 1px solid var(--border-soft);">
        <div class="container py-4">
            
            {{-- About Hero --}}
            <div class="mb-5 p-4 p-lg-5 border rounded-4" style="background: var(--bg-soft);">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-7">
                        <span class="pill-academic">Academic Driven</span>
                        <h2 class="fw-bold mt-2 mb-3" style="font-size: 2.2rem; color: var(--navy); line-height: 1.2;">Assessments,<br>Built Different.</h2>
                        <p class="mb-4" style="color: var(--text-gray); font-size: 1.05rem;">Examora puts educators in full control — from question banks to real-time results — while giving students a clean, focused space to perform at their best.</p>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="about-feature-chip"><i class="bi bi-pencil-square"></i> Create &amp; Manage</span>
                            <span class="about-feature-chip"><i class="bi bi-graph-up-arrow"></i> Track Performance</span>
                            <span class="about-feature-chip"><i class="bi bi-shield-check"></i> Secure by Design</span>
                        </div>
                    </div>
                    <div class="col-lg-5 d-flex justify-content-center justify-content-lg-end">
                        <div class="about-platform-card">
                            <p class="card-label mb-0">Platform Overview</p>
                            <div class="about-platform-row">
                                <div class="abt-icon"><i class="bi bi-person-badge"></i></div>
                                <div><div class="abt-label">Educators</div><div class="abt-sub">Create, manage &amp; grade</div></div>
                            </div>
                            <div class="about-platform-row">
                                <div class="abt-icon"><i class="bi bi-mortarboard"></i></div>
                                <div><div class="abt-label">Students</div><div class="abt-sub">Enroll, take &amp; track</div></div>
                            </div>
                            <div class="about-platform-row">
                                <div class="abt-icon"><i class="bi bi-bar-chart-line"></i></div>
                                <div><div class="abt-label">Results</div><div class="abt-sub">Instant &amp; detailed</div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Our Story --}}
            <div class="row g-5 align-items-center mb-5">
                <div class="col-lg-6">
                    <div class="story-img-wrap bg-secondary-subtle">
                        <img src="{{ asset('images/group3.JPG') }}" alt="Group 3 planning session">
                        <div class="story-img-caption">
                            <strong>Created in June 2026</strong>
                            <span>A final project for Web Development</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3" style="color: var(--navy);">Our Story</h2>
                    <p class="text-secondary">Group 3 set out to solve a real problem: online exam management was fragmented and stressful for everyone involved. In five focused days, we built Examora — a unified platform where educators own the full assessment lifecycle and students have everything they need in one dashboard.</p>
                    <div class="story-callout">
                        "Five days. Four builders. One platform that actually works."
                    </div>
                    <div class="story-stats">
                        <div>
                            <i class="bi bi-calendar-check story-stat-icon"></i>
                            <div class="num">5</div><div class="label">Day Sprint</div>
                        </div>
                        <div class="divider"></div>
                        <div>
                            <i class="bi bi-people story-stat-icon"></i>
                            <div class="num">4</div><div class="label">Builders</div>
                        </div>
                        <div class="divider"></div>
                        <div>
                            <i class="bi bi-cup-hot story-stat-icon"></i>
                            <div class="num">99.9%</div><div class="label">Pure Willpower</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Foundational Pillars --}}
            <div class="mb-5">
                <h2 class="fw-bold text-center mb-4" style="color: var(--navy);">Foundational Pillars</h2>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="pillar-card">
                            <i class="bi bi-cup-hot icon"></i>
                            <h3>Coffee Consumption</h3>
                            <p>67 cups consumed throughout planning, debugging, and late-night coding sessions.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="pillar-card">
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
            </div>

            {{-- Group Three --}}
            <div class="mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <div>
                        <h2 class="fw-bold mb-1" style="color: var(--navy);">Group Three</h2>
                        <p class="text-secondary mb-0">This project was developed by Group 3 from BSCS 3-5 for the Web Development course.</p>
                    </div>
                </div>

                <div class="row g-4">
                    @php
                        $team = [
                            ['Andrea Mhar De Leon', 'Project Lead & Quality Assurance', 'images/andrea.jpg'],
                            ['Angelica Mae Ferriol', 'Frontend Developer & UI/UX Designer', 'images/angelica.jpg'],
                            ['Kim Audrey Magan', 'Backend Development', 'images/kim.jpg'],
                            ['Denmar Valdez', 'Database & Backend Support', 'images/denmar.jpeg'],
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
            </div>

        </div>
    </section>

    <!-- Help Center Section -->
    <section id="help-center" class="py-5" style="background-color: var(--bg-soft); border-top: 1px solid var(--border-soft);">
        <div class="container py-4">
            
            <div class="help-hero">
                <h2 class="fw-bold" style="font-size: 2.2rem; color: var(--navy);">How can we help?</h2>
                <p style="color: var(--text-gray);">Search our knowledge base for answers, tutorials, and faculty resources.</p>
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="faqSearch" placeholder="Type your question here...">
                </div>
            </div>

            <div class="row g-5 my-4">
                <div class="col-lg-4">
                    <h3 class="fw-bold mb-2" style="color: var(--navy); font-size: 1.5rem;">Frequently Asked Questions</h3>
                    <p class="text-secondary mb-4">Can't find what you're looking for? Here are the most common questions from our academic community.</p>

                    <div class="still-need-help">
                        <h3>Still need help?</h3>
                        <p>Our support team is available 24/7 for critical exam issues.</p>
                        <a href="mailto:andreamhar.deleon030@gmail.com" class="btn btn-contact">
                            <i class="bi bi-question-circle me-1"></i> Contact Support
                        </a>
                    </div>
                </div>

                <div class="col-lg-8" id="faqList">
                    @php
                        $faqs = [
                            [
                                'q' => 'How do I reset my password?',
                                'a' => "To reset your password, click the 'Forgot?' link on the login screen. You can also edit your password in your settings page once logged in.",
                            ],
                            [
                                'q' => 'What happens if my internet disconnects during an exam?',
                                'a' => "Examora features local answers auto-saving. Your answers are stored instantly as you check them, so you won't lose progress if you disconnect.",
                            ],
                            [
                                'q' => 'How can I view my detailed performance analytics?',
                                'a' => "Navigate to your Performance page for a detailed score history across every subject you've taken exams in, including class averages and pass rates.",
                            ],
                            [
                                'q' => 'Are exams compatible with mobile devices?',
                                'a' => "Yes, Examora is fully responsive and works on mobile phones, tablets, and desktops.",
                            ],
                        ];
                    @endphp
                    @foreach($faqs as $i => $faq)
                        <div class="faq-card faq-item">
                            <div class="faq-question collapsed" data-bs-toggle="collapse" data-bs-target="#faqAnswer{{ $i }}" aria-expanded="false">
                                <span class="faq-q-text">{{ $faq['q'] }}</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                            <div id="faqAnswer{{ $i }}" class="collapse">
                                <div class="faq-answer">{{ $faq['a'] }}</div>
                            </div>
                        </div>
                    @endforeach
                    <p class="text-secondary text-center mt-3 mb-0 d-none" id="noResults">No questions match your search.</p>
                </div>
            </div>

            <div class="row g-4 mb-5">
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
                        <i class="bi bi-discord"></i>
                        <h3>Community Discord</h3>
                        <p>Join our Discord server to connect with fellow students and educators.</p>
                        <a href="https://discord.gg/q4f38mN7">Join Discord Server &rarr;</a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="examora-footer py-3">
        <div class="container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
            <span>&copy; 2026 Web Development Project by De Leon, Ferriol, Magan, &amp; Valdez</span>
            <div>
                <a href="{{ url('/#help-center') }}">Help Center</a>
                <a href="{{ route('terms') }}">Terms of Service</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Chevron flips on collapse/expand
        document.querySelectorAll('.faq-question').forEach(q => {
            const target = document.querySelector(q.dataset.bsTarget);
            if (target) {
                target.addEventListener('hide.bs.collapse', () => q.classList.add('collapsed'));
                target.addEventListener('show.bs.collapse', () => q.classList.remove('collapsed'));
            }
        });

        // Lightweight client-side FAQ search
        const searchInput = document.getElementById('faqSearch');
        if (searchInput) {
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
        }

        // Header scroll effect & ScrollSpy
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

        // ScrollSpy logic to activate navbar links based on scroll position
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.examora-nav a[href*="#"]');

        if (sections.length > 0 && navLinks.length > 0) {
            const handleScrollSpy = () => {
                let currentId = '';
                const scrollPos = window.scrollY + 120; // offset for fixed header

                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    if (window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 50) {
                        currentId = sections[sections.length - 1].getAttribute('id');
                    } else if (scrollPos >= sectionTop) {
                        currentId = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (currentId && link.getAttribute('href').includes(`#${currentId}`)) {
                        link.classList.add('active');
                    }
                });
            };
            window.addEventListener('scroll', handleScrollSpy);
            handleScrollSpy();
        }
    </script>
</body>
</html>