<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Exam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 680px;">
        <p class="mb-2"><a href="{{ route('subject.viewSubject', $subject->id) }}">&larr; Back to {{ $subject->name }}</a></p>
        <h1 class="h3 mb-4">Create Exam</h1>

        @error('question_ids') <div class="alert alert-danger">{{ $message }}</div> @enderror

        <form method="POST" action="{{ route('exam.submitCreateExam', $subject->id) }}" class="card card-body shadow-sm">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Exam title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}"
                       class="form-control @error('title') is-invalid @enderror" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="duration_minutes" class="form-label">Duration (minutes)</label>
                    <input type="number" id="duration_minutes" name="duration_minutes" min="1" value="{{ old('duration_minutes') }}"
                           class="form-control @error('duration_minutes') is-invalid @enderror" required>
                    @error('duration_minutes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="starts_at" class="form-label">Starts at <span class="text-muted">(optional)</span></label>
                    <input type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at') }}"
                           class="form-control @error('starts_at') is-invalid @enderror">
                    @error('starts_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="ends_at" class="form-label">Ends at <span class="text-muted">(optional)</span></label>
                    <input type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at') }}"
                           class="form-control @error('ends_at') is-invalid @enderror">
                    @error('ends_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <label class="form-label">Questions <span class="text-muted">(select from the bank)</span></label>
            @if ($questions->isEmpty())
                <p class="text-muted">This subject has no questions yet. Add questions before publishing an exam.</p>
            @else
                <div class="mb-3">
                    @foreach ($questions as $question)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="question_ids[]"
                                   value="{{ $question->id }}" id="q{{ $question->id }}">
                            <label class="form-check-label" for="q{{ $question->id }}">{{ $question->question_text }}</label>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="d-flex gap-2">
                <button type="submit" name="action" value="draft" class="btn btn-outline-secondary w-50">Save as Draft</button>
                <button type="submit" name="action" value="publish" class="btn btn-primary w-50">Publish</button>
            </div>
        </form>
    </div>
</body>
</html>
