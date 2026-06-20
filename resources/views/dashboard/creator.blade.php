<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Creator Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5" style="max-width: 800px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">My Subjects</h1>
            <div>
                <a href="{{ route('subject.viewCreateSubject') }}" class="btn btn-primary">Create Subject</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">Log out</button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($subjects->isEmpty())
            <div class="card card-body text-center text-muted">
                You have no subjects yet. Click <strong>Create Subject</strong> to get started.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle bg-white shadow-sm">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Class Code</th>
                            <th>Enrolled</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subjects as $subject)
                            <tr>
                                <td>{{ $subject->name }}</td>
                                <td>{{ $subject->description ?? '—' }}</td>
                                <td>
                                    <span class="badge bg-dark fs-6 font-monospace">{{ $subject->class_code }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary ms-1"
                                            onclick="navigator.clipboard.writeText('{{ $subject->class_code }}')">
                                        Copy
                                    </button>
                                </td>
                                <td><span class="badge bg-info text-dark">{{ $subject->enrolled_count }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('subject.viewSubject', $subject->id) }}" class="btn btn-sm btn-outline-primary">Manage</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</body>
</html>
