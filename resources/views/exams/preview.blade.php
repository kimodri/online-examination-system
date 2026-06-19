<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview: {{ $exam->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 680px;">
        <p class="mb-2"><a href="{{ route('subject.viewSubject', $exam->subject_id) }}">&larr; Back to subject</a></p>

        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h3 mb-0">{{ $exam->title }}</h1>
            @php
                $badge = ['draft' => 'secondary', 'published' => 'success', 'closed' => 'dark'][$exam->status] ?? 'secondary';
            @endphp
            <span class="badge bg-{{ $badge }}">{{ ucfirst($exam->status) }}</span>
        </div>
        <p class="text-muted">Duration: {{ $exam->duration_minutes }} min · Preview (correct answers hidden)</p>

        @if ($questions->isEmpty())
            <p class="text-muted">This exam has no questions.</p>
        @else
            @foreach ($questions as $index => $question)
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <p class="fw-semibold">{{ $index + 1 }}. {{ $question->question_text }}</p>
                        <div class="ms-2">
                            @foreach ($question->choices as $choice)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" disabled>
                                    <label class="form-check-label">{{ $choice }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</body>
</html>
