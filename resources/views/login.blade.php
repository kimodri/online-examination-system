<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In — Examora</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/examora_favicon_icon.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --navy: #002045;
            --teal: #0b6876;
            --teal-deep: #2a7b87;
            --teal-deep-hover: #1f5e68;
            --card-bg: #f0fcff;
            --border-soft: #c4c6cf;
            --text-gray: #6f747a;
        }

        * { box-sizing: border-box; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .examora-card {
            background-color: var(--card-bg);
            border: 1px solid #d9eef2;
            border-radius: 1rem;
            padding: 2.75rem 2.5rem;
            width: 100%;
            max-width: 480px;
        }

        @media (max-width: 480px) {
            .examora-card {
                padding: 1.5rem 1.25rem;
            }
        }

        .examora-card h1 {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--navy);
            margin-bottom: 0.25rem;
        }

        .examora-card h1 .accent {
            color: var(--teal);
        }

        .examora-card .subtitle {
            color: var(--text-gray);
            font-size: 0.95rem;
            margin-bottom: 1.75rem;
        }

        .examora-card label {
            font-weight: 600;
            color: var(--navy);
            font-size: 0.95rem;
        }

        .examora-card .form-control {
            border: 1px solid var(--border-soft);
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            background-color: #fff;
            text-overflow: ellipsis;
            white-space: nowrap;
            overflow: hidden;
        }

        .examora-card .form-control.is-invalid {
            padding-right: 2.5rem !important;
        }

        .examora-card .form-control::placeholder {
            text-overflow: ellipsis;
            overflow: hidden;
            white-space: nowrap;
        }

        .examora-card .form-control:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 0.2rem rgba(11, 104, 118, 0.15);
        }

        .forgot-link {
            color: var(--teal-deep);
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
        }

        .forgot-link:hover {
            color: var(--navy);
        }

        .form-check-label {
            color: var(--navy);
            font-weight: 500;
            font-size: 0.92rem;
        }

        .btn-examora-signin {
            background-color: var(--teal-deep);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.7rem;
            border-radius: 0.5rem;
        }

        .btn-examora-signin:hover {
            background-color: var(--teal-deep-hover);
            color: #fff;
        }

        .examora-footer-link {
            color: var(--text-gray);
            font-size: 0.9rem;
        }

        .examora-footer-link a {
            color: var(--teal-deep);
            font-weight: 600;
            text-decoration: none;
        }

        .examora-footer-link a:hover {
            color: var(--navy);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="d-flex justify-content-center">
            <div class="examora-card">
                <h1>Welcome to <span class="accent">Examora</span>!</h1>
                <p class="subtitle">Enter your credentials to access your dashboard.</p>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login.submitLogin') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="yourname@iskolarngbayan.pup.edu.ph" required autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" id="signin-btn" class="btn btn-examora-signin w-100">Sign In</button>
                </form>

                <p class="text-center examora-footer-link mt-4 mb-0">
                    New to Examora? <a href="{{ route('registration.viewRegistration') }}">Create Account</a>
                </p>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const email = document.getElementById('email');
            const password = document.getElementById('password');

            function clearEmailWarning() {
                email.classList.remove('is-invalid');
                const feedback = email.parentNode.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.style.display = 'none';
                }
            }

            function clearPasswordWarning() {
                password.classList.remove('is-invalid');
                const feedback = password.parentNode.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.style.display = 'none';
                }
            }

            if (email) {
                email.addEventListener('input', clearEmailWarning);
            }
            if (password) {
                password.addEventListener('input', clearPasswordWarning);
            }

            const signinBtn = document.getElementById('signin-btn');
            document.querySelector('form').addEventListener('submit', function () {
                signinBtn.disabled = true;
                signinBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Signing in…';
            });
        });
    </script>
</body>
</html>