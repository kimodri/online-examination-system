<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Account — Examora</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/examora_favicon_icon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #002045;
            --teal: #0b6876;
            --teal-deep: #2a7b87;
            --icon-bg: #eef1f4;
            --check-color: #0f6e7e;
            --text-gray: #5b6168;
            --border-soft: #e3e6ea;
        }

        * { box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f2f4f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .role-heading h1 {
            font-weight: 700;
            font-size: 1.9rem;
            color: var(--navy);
        }

        .role-heading p {
            color: var(--text-gray);
            font-size: 1rem;
            max-width: 560px;
            margin: 0 auto;
        }

        .status-banner {
            max-width: 560px;
            margin: 0 auto 1.5rem auto;
        }

        .role-card {
            background-color: #fff;
            border: 1px solid var(--border-soft);
            border-radius: 1rem;
            padding: 2.25rem 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .role-actions {
            margin-top: auto;
        }

        .role-card:hover {
            box-shadow: 0 0.75rem 1.75rem rgba(0, 32, 69, 0.08);
            transform: translateY(-2px);
        }

        .role-icon {
            width: 56px;
            height: 56px;
            border-radius: 0.75rem;
            background-color: var(--icon-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            color: var(--navy);
            margin-bottom: 1.25rem;
        }

        .role-card.taker .role-icon {
            background-color: #dceaee;
            color: var(--teal);
        }

        .role-card h2 {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--navy);
            margin-bottom: 0.6rem;
        }

        .role-card .role-desc {
            color: var(--text-gray);
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
        }

        .role-features {
            list-style: none;
            padding: 0;
            margin: 0 0 1.75rem 0;
        }

        .role-features li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.92rem;
            color: var(--navy);
            font-weight: 500;
            margin-bottom: 0.7rem;
        }

        .role-features i {
            color: #fff;
            background-color: var(--check-color);
            border-radius: 50%;
            width: 1.25rem;
            height: 1.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            flex-shrink: 0;
        }

        .btn-role {
            border: 1.5px solid var(--navy);
            color: var(--navy);
            background: transparent;
            font-weight: 700;
            padding: 0.7rem;
            border-radius: 0.6rem;
            width: 100%;
        }

        .btn-role:hover {
            background-color: var(--navy);
            color: #fff;
        }

        .btn-role.taker {
            border-color: var(--teal-deep);
            color: var(--teal-deep);
        }

        .btn-role.taker:hover {
            background-color: var(--teal-deep);
            color: #fff;
        }

        /* --- Guest mode: inline Log In / Register choice --- */
        .role-choice {
            display: none;
            gap: 0.6rem;
            margin-top: 0.85rem;
        }

        .role-choice.open {
            display: flex;
        }

        .role-choice a {
            flex: 1;
            text-align: center;
            padding: 0.6rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
        }

        .role-choice .choice-login {
            background-color: var(--navy);
            color: #fff;
        }

        .role-choice .choice-login:hover {
            background-color: #001530;
            color: #fff;
        }

        .role-choice .choice-register {
            border: 1.5px solid var(--border-soft);
            color: var(--navy);
        }

        .role-choice .choice-register:hover {
            border-color: var(--navy);
        }

        .role-card.taker .role-choice .choice-login {
            background-color: var(--teal-deep);
        }

        .role-card.taker .role-choice .choice-login:hover {
            background-color: #1f5e68;
        }
    </style>
</head>
<body>
    <div class="container py-5">

        <div class="role-heading text-center mb-5">
            <h1 class="mb-2">Create New Account</h1>
            @if ($authedMode)
                <p>Pick how you'll use Examora. You can manage multiple roles under one account.</p>
            @else
                <p>Select your primary objective to customize your Examora experience. You can manage multiple roles under one account.</p>
            @endif
        </div>

        @if (session('status'))
            <div class="alert alert-success status-banner text-center">{{ session('status') }}</div>
        @endif

        <div class="row justify-content-center g-4">
            <div class="col-md-5 col-lg-4">
                <div class="role-card">
                    <div class="role-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h2>I am a Creator</h2>
                    <p class="role-desc">
                        Empower your teaching. Build dynamic exams, manage class banks,
                        and analyze student performance with precision tools.
                    </p>
                    <ul class="role-features">
                        <li><i class="bi bi-check-lg"></i> Exam Builder &amp; Question Banks</li>
                        <li><i class="bi bi-check-lg"></i> Advanced Analytics Dashboard</li>
                        <li><i class="bi bi-check-lg"></i> Student Identity Verification</li>
                    </ul>

                    <div class="role-actions">
                        @if ($authedMode)
                            {{-- Flow B: finalize role on an already-registered, logged-in account. --}}
                            <form method="POST" action="{{ route('role.choose') }}">
                                @csrf
                                <input type="hidden" name="role" value="creator">
                                <button type="submit" class="btn btn-role">Join as Faculty</button>
                            </form>
                        @else
                            {{-- Flow A: guest picks the role first, then chooses Log In or Register. --}}
                            <button type="button" class="btn btn-role" onclick="document.getElementById('choice-creator').classList.toggle('open')">
                                Join as Faculty
                            </button>
                            <div id="choice-creator" class="role-choice">
                                <a href="{{ route('login.viewLogin') }}" class="choice-login">Log In</a>
                                <a href="{{ route('registration.viewRegistration', ['role' => 'creator']) }}" class="choice-register">Register</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-5 col-lg-4">
                <div class="role-card taker">
                    <div class="role-icon">
                        <i class="bi bi-mortarboard"></i>
                    </div>
                    <h2>I am a Taker</h2>
                    <p class="role-desc">
                        Focus on what matters. Access your curriculum, track your progress,
                        and take assessments in a distraction-free environment.
                    </p>
                    <ul class="role-features">
                        <li><i class="bi bi-check-lg"></i> Seamless Examination Interface</li>
                        <li><i class="bi bi-check-lg"></i> Progress Tracking &amp; Insights</li>
                        <li><i class="bi bi-check-lg"></i> Secure Academic Record Storage</li>
                    </ul>

                    <div class="role-actions">
                        @if ($authedMode)
                            <form method="POST" action="{{ route('role.choose') }}">
                                @csrf
                                <input type="hidden" name="role" value="taker">
                                <button type="submit" class="btn btn-role taker">Join as Student</button>
                            </form>
                        @else
                            <button type="button" class="btn btn-role taker" onclick="document.getElementById('choice-taker').classList.toggle('open')">
                                Join as Student
                            </button>
                            <div id="choice-taker" class="role-choice">
                                <a href="{{ route('login.viewLogin') }}" class="choice-login">Log In</a>
                                <a href="{{ route('registration.viewRegistration', ['role' => 'taker']) }}" class="choice-register">Register</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
</body>
</html>