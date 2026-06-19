<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Question</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 640px;">
        <p class="mb-2"><a href="{{ route('subject.viewSubject', $question->subject_id) }}">&larr; Back to subject</a></p>
        <h1 class="h3 mb-4">Edit Question</h1>

        @error('choices') <div class="alert alert-danger">{{ $message }}</div> @enderror

        <form method="POST" action="{{ route('question.submitEditQuestion', $question->id) }}" class="card card-body shadow-sm">
            @csrf

            <div class="mb-3">
                <label for="question_text" class="form-label">Question</label>
                <textarea id="question_text" name="question_text" rows="2"
                          class="form-control @error('question_text') is-invalid @enderror" required>{{ old('question_text', $question->question_text) }}</textarea>
                @error('question_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <label class="form-label">Choices <span class="text-muted">(at least two; select the correct one)</span></label>

            {{-- Existing choices: keep their ids so rows are updated in place --}}
            @foreach ($choices as $i => $choice)
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input type="radio" name="correct" value="{{ $i }}" {{ $choice->is_correct ? 'checked' : '' }}>
                    </div>
                    <input type="hidden" name="choice_ids[{{ $i }}]" value="{{ $choice->id }}">
                    <input type="text" name="choice_texts[{{ $i }}]" value="{{ $choice->choice_text }}" class="form-control">
                </div>
            @endforeach

            {{-- Two blank slots for adding new choices --}}
            @for ($j = count($choices); $j < count($choices) + 2; $j++)
                <div class="input-group mb-2">
                    <div class="input-group-text">
                        <input type="radio" name="correct" value="{{ $j }}">
                    </div>
                    <input type="hidden" name="choice_ids[{{ $j }}]" value="">
                    <input type="text" name="choice_texts[{{ $j }}]" value="" class="form-control" placeholder="New choice (optional)">
                </div>
            @endfor

            <button type="submit" class="btn btn-primary w-100 mt-2">Update Question</button>
        </form>
    </div>
</body>
</html>
