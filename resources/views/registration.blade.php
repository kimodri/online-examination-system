<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 480px;">
        <h1 class="h3 mb-4 text-center">Create your account</h1>

        {{-- Placeholder registration form. Final shared landing/registration UI is owned by the frontend developer. --}}
        <form method="POST" action="{{ route('registration.submitRegistration') }}" class="card card-body shadow-sm">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Full name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror" required>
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

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">I am a...</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="role" id="role_taker"
                           value="taker" {{ old('role', 'taker') === 'taker' ? 'checked' : '' }}>
                    <label class="form-check-label" for="role_taker">Taker (Student)</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="role" id="role_creator"
                           value="creator" {{ old('role') === 'creator' ? 'checked' : '' }}>
                    <label class="form-check-label" for="role_creator">Creator (Faculty)</label>
                </div>
                @error('role') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Sign Up</button>
        </form>

        <p class="text-center mt-3 mb-0">
            Already have an account? <a href="{{ route('login.viewLogin') }}">Log in</a>
        </p>
    </div>
</body>
</html>
