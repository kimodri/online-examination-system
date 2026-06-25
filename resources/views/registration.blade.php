<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create your account — Examora</title>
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
            max-width: 500px;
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

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background-color: #dceaee;
            color: var(--teal-deep);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.35rem 0.75rem;
            border-radius: 2rem;
            margin-bottom: 1.5rem;
        }

        .examora-card label {
            font-weight: 600;
            color: var(--navy);
            font-size: 0.95rem;
        }

        .examora-card .form-control,
        .examora-card .form-select {
            border: 1px solid var(--border-soft);
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            background-color: #fff;
        }

        .examora-card .form-control.is-invalid {
            padding-right: 2.5rem !important;
        }

        .examora-card .form-control:focus,
        .examora-card .form-select:focus {
            border-color: var(--teal);
            box-shadow: 0 0 0 0.2rem rgba(11, 104, 118, 0.15);
        }

        .form-text {
            color: var(--text-gray);
            font-size: 0.85rem;
        }

        .btn-examora-signup {
            background-color: var(--teal-deep);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.7rem;
            border-radius: 0.5rem;
        }

        .btn-examora-signup:hover {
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
                <h1>Create your <span class="accent">Examora</span> account</h1>
                <p class="subtitle">
                    Set up your account to start building or joining classes and taking exams.
                </p>

                <form method="POST" action="{{ route('registration.submitRegistration') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Full name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" required autofocus>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="juan@iskolarngbayan.pup.edu.ph" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Minimum 8 characters.</div>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" required>
                    </div>

                    <button type="submit" id="signup-btn" class="btn btn-examora-signup w-100">Create Account</button>
                </form>

                <p class="text-center examora-footer-link mt-4 mb-0">
                    Already have an account? <a href="{{ route('login.viewLogin') }}">Log in</a>
                </p>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const confirmation = document.getElementById('password_confirmation');

            function handlePasswordChange() {
                if (password.value === confirmation.value && password.value !== '') {
                    password.classList.remove('is-invalid');
                    confirmation.classList.remove('is-invalid');
                    const feedback = password.parentNode.querySelector('.invalid-feedback');
                    if (feedback) {
                        feedback.style.display = 'none';
                    }
                }
            }

            function handleEmailChange() {
                email.classList.remove('is-invalid');
                const feedback = email.parentNode.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.style.display = 'none';
                }
            }

            password.addEventListener('input', handlePasswordChange);
            confirmation.addEventListener('input', handlePasswordChange);
            email.addEventListener('input', handleEmailChange);

            const signupBtn = document.getElementById('signup-btn');
            document.querySelector('form').addEventListener('submit', function () {
                signupBtn.disabled = true;
                signupBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Creating account…';
            });
        });
    </script>
</body>
</html>