<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Subject</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 520px;">
        <h1 class="h3 mb-4 text-center">Create a Subject</h1>

        {{-- Placeholder form. Final UI is owned by the frontend developer. --}}
        <form method="POST" action="{{ route('subject.submitCreateSubject') }}" class="card card-body shadow-sm">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Subject name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="e.g. MATH 101" required autofocus>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-muted">(optional)</span></label>
                <textarea id="description" name="description" rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Create Subject</button>
        </form>

        <p class="text-center mt-3 mb-0">
            <a href="{{ route('creator.dashboard') }}">&larr; Back to dashboard</a>
        </p>
    </div>
</body>
</html>
