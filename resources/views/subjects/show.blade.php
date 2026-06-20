<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 860px;">
        <p class="mb-2"><a href="{{ route('creator.dashboard') }}">&larr; Back to dashboard</a></p>

        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <h1 class="h3 mb-1">{{ $subject->name }}</h1>
                <p class="text-muted mb-1">{{ $subject->description ?? 'No description.' }}</p>
                <span class="badge bg-dark fs-6 font-monospace">{{ $subject->class_code }}</span>
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        {{-- Question bank (FR-2.2) --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Question Bank</strong>
                <a href="{{ route('question.viewCreateQuestion', $subject->id) }}" class="btn btn-sm btn-primary">Add Question</a>
            </div>
            <div class="card-body">
                @if ($questions->isEmpty())
                    <p class="text-muted mb-0">No questions yet.</p>
                @else
                    <ul class="list-group">
                        @foreach ($questions as $question)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $question->question_text }}
                                    <span class="text-muted small">({{ $question->choice_count }} choices)</span>
                                </span>
                                <span class="d-flex gap-2">
                                    <a href="{{ route('question.viewEditQuestion', $question->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form method="POST" action="{{ route('question.submitDeleteQuestion', $question->id) }}"
                                          onsubmit="return confirm('Delete this question?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        {{-- Exams (FR-2.3) --}}
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Exams</strong>
                <a href="{{ route('exam.viewCreateExam', $subject->id) }}" class="btn btn-sm btn-primary">Create Exam</a>
            </div>
            <div class="card-body">
                @if ($exams->isEmpty())
                    <p class="text-muted mb-0">No exams yet.</p>
                @else
                    <ul class="list-group">
                        @foreach ($exams as $exam)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>
                                    {{ $exam->title }}
                                    <span class="text-muted small">
                                        ({{ $exam->question_count }} questions · {{ $exam->duration_minutes }} min)
                                    </span>
                                    @php
                                        $badge = ['draft' => 'secondary', 'scheduled' => 'info', 'active' => 'success', 'closed' => 'dark'][$exam->display_status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $badge }} ms-1">{{ ucfirst($exam->display_status) }}</span>
                                </span>
                                <span class="d-flex gap-2">
                                    <a href="{{ route('exam.viewPreviewExam', $exam->id) }}" class="btn btn-sm btn-outline-secondary">Preview</a>
                                    <a href="{{ route('exam.viewExamResults', $exam->id) }}" class="btn btn-sm btn-outline-primary">Results</a>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
