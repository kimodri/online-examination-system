<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Examora — Build your aura, one exam a time</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        }

        * { box-sizing: border-box; }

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
        }

        /* ---------- Header ---------- */
        .examora-header {
            border-bottom: 1px solid var(--border-soft);
            background: #fff;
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

        .examora-nav a.active {
            color: var(--teal);
            border-bottom-color: var(--teal);
        }

        .btn-examora-signin {
            background-color: var(--teal-dark);
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 0.55rem 1.4rem;
            border-radius: 0.4rem;
        }

        .btn-examora-signin:hover {
            background-color: var(--navy);
            color: #fff;
        }

        /* ---------- Hero ---------- */
        .examora-hero {
            flex: 1;
            background-color: var(--bg-soft);
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
        }

        .examora-hero h1 {
            font-weight: 800;
            font-size: 2.85rem;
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
            background-color: var(--teal-btn);
            color: #fff;
            border: none;
            font-weight: 600;
            font-size: 1.05rem;
            padding: 0.85rem 1.9rem;
            border-radius: 0.65rem;
        }

        .btn-examora-cta:hover {
            background-color: var(--teal-btn-hover);
            color: #fff;
        }

        .examora-hero-art {
            background-color: #d9d9d9;
            border-radius: 0.5rem;
            width: 100%;
            aspect-ratio: 1 / 1.05;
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

        @media (max-width: 767px) {
            .examora-hero h1 { font-size: 2.1rem; }
            .examora-hero-art { margin-top: 2.5rem; aspect-ratio: 16/10; }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="examora-header py-3">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ url('/') }}" class="examora-logo">Examora</a>

            <nav class="examora-nav d-none d-md-flex">
                <a href="{{ url('/') }}" class="active">Home</a>
                <a href="{{ route('about') }}">About</a>
                <a href="{{ route('help.center') }}">Help Center</a>
            </nav>

            <a href="{{ route('login.viewLogin') }}" class="btn btn-examora-signin">Sign in</a>
        </div>
    </header>

    <!-- Hero -->
    <section class="examora-hero py-5">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1 class="mb-4">
                        Build your aura,<br>
                        one exam a time<br>
                        with <span class="accent">Examora</span>
                    </h1>
                    <p class="lead mb-4">
                        Examora provides a streamlined, secure, and intuitive environment
                        for faculty to create assessments and students to showcase their
                        knowledge.
                    </p>
                    <a href="{{ route('registration.viewRegistration') }}" class="btn btn-examora-cta">
                        Get Started Free
                    </a>
                </div>
                <div class="col-lg-6">
                    <div class="examora-hero-art"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="examora-footer py-3">
        <div class="container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
            <span>&copy; 2026 Web Development Project by De Leon, Ferriol, Magan, &amp; Valdez</span>
            <div>
                <a href="{{ route('terms') }}">Terms of Service &amp; Privacy Policy</a>
            </div>
        </div>
    </footer>

</body>
</html>