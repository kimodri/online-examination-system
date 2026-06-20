<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Results: {{ $exam->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 860px;">
        <p class="mb-2"><a href="{{ route('subject.viewSubject', $exam->subject_id) }}">&larr; Back to subject</a></p>

        <h1 class="h3 mb-1">{{ $exam->title }} — Results</h1>
        <p class="text-muted">{{ $exam->duration_minutes }} min</p>

        @if ($stats === null)
            <div class="alert alert-secondary">No attempts yet — results appear once Takers complete this exam.</div>
        @else
            {{-- Class stats (recomputed on each load) --}}
            <div class="row g-3 mb-4">
                @php
                    $cards = [
                        ['Average', $stats['average']],
                        ['Highest', $stats['highest']],
                        ['Lowest', $stats['lowest']],
                        ['Attempts', $stats['count']],
                    ];
                @endphp
                @foreach ($cards as [$label, $value])
                    <div class="col-6 col-md-3">
                        <div class="card text-center shadow-sm">
                            <div class="card-body">
                                <div class="h4 mb-0">{{ $value }}</div>
                                <small class="text-muted">{{ $label }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="table-responsive">
                <table class="table align-middle bg-white shadow-sm">
                    <thead>
                        <tr>
                            <th>Taker</th>
                            <th>Score</th>
                            <th>Submitted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attempts as $attempt)
                            <tr>
                                <td>{{ $attempt->name }}</td>
                                <td>{{ $attempt->score ?? '—' }} / {{ $attempt->total_questions ?? '—' }}</td>
                                <td>{{ $attempt->submitted_at ?? '—' }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-secondary" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#attempt{{ $attempt->id }}">
                                        Breakdown
                                    </button>
                                </td>
                            </tr>
                            <tr class="collapse" id="attempt{{ $attempt->id }}">
                                <td colspan="4">
                                    <table class="table table-sm mb-0">
                                        <thead>
                                            <tr>
                                                <th>Question</th>
                                                <th>Their answer</th>
                                                <th>Correct answer</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($attempt->breakdown as $row)
                                                <tr>
                                                    <td>{{ $row->question_text }}</td>
                                                    <td>{{ $row->selected_text ?? '(skipped)' }}</td>
                                                    <td>{{ $row->correct_text ?? '—' }}</td>
                                                    <td>{!! $row->is_correct ? '<span class="text-success">&#10004;</span>' : '<span class="text-danger">&#10008;</span>' !!}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
