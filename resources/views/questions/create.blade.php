<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Question</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 640px;">
        <p class="mb-2"><a href="{{ route('subject.viewSubject', $subject->id) }}">&larr; Back to {{ $subject->name }}</a></p>
        <h1 class="h3 mb-4">Add Question</h1>

        @error('choices') <div class="alert alert-danger">{{ $message }}</div> @enderror

        <form method="POST" action="{{ route('question.submitCreateQuestion', $subject->id) }}" class="card card-body shadow-sm">
            @csrf

            <div class="mb-3">
                <label for="question_text" class="form-label">Question</label>
                <textarea id="question_text" name="question_text" rows="2"
                          class="form-control @error('question_text') is-invalid @enderror" required>{{ old('question_text') }}</textarea>
                @error('question_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <label class="form-label">Choices <span class="text-muted">(fill at least two; select the correct one)</span></label>
            @for ($i = 0; $i < 4; $i++)
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input type="radio" name="correct" value="{{ $i }}" {{ old('correct') == $i ? 'checked' : '' }}>
                    </div>
                    <input type="text" name="choice_texts[]" value="{{ old('choice_texts.' . $i) }}"
                           class="form-control" placeholder="Choice {{ $i + 1 }}">
                </div>
            @endfor

            <button type="submit" class="btn btn-primary w-100 mt-2">Save Question</button>
        </form>
    </div>
</body>
</html>
