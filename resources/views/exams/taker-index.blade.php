@extends('layouts.taker')
@section('title', 'All Exams')
@section('content')
    <div class="page-head">
        <div>
            <h1>All Exams</h1>
            <p class="page-head__subtitle">Every assessment across your enrolled classes.</p>
        </div>
    </div>



    <div class="card card-pad">
        <div class="flex items-center justify-between mb-16" style="flex-wrap:wrap;gap:12px;">
            <h3 style="font-size:16px;">Exam History</h3>
            <div class="tabbar">
                <button type="button" class="is-active" data-filter="all">All</button>
                <button type="button" data-filter="active">Active</button>
                <button type="button" data-filter="completed">Completed</button>
                <button type="button" data-filter="overdue">Overdue</button>
            </div>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Exam Title</th><th>Subject</th><th>Window</th><th>Status</th><th>Score</th><th></th></tr></thead>
                <tbody>
                    @forelse(($allExams ?? []) as $exam)
                        <tr data-status="{{ $exam->status }}">
                            <td class="cell-title">{{ $exam->title }}</td>
                            <td class="text-faint">{{ $exam->subject_name }}</td>
                            <td class="text-faint">{{ $exam->window_label }}</td>
                            <td><span class="badge badge--{{ $exam->status === 'overdue' ? 'fail' : ($exam->status === 'active' ? 'active' : ($exam->status === 'scheduled' ? 'scheduled' : ($exam->status === 'completed' ? 'completed' : 'closed'))) }}"><span class="dot"></span>{{ ucfirst($exam->status) }}</span></td>
                            <td>{{ $exam->score_label ?? '—' }}</td>
                            <td>
                                @if($exam->status === 'active')
                                    <a href="{{ route('taker.exams.instructions', $exam->exam_id) }}" class="btn btn-primary btn-sm">Take Exam</a>
                                @elseif($exam->status === 'scheduled')
                                    <button class="btn btn-ghost btn-sm" disabled>Locked</button>
                                @elseif($exam->attempt_id ?? null)
                                    <a href="{{ route('taker.exams.result', $exam->attempt_id) }}" class="btn btn-outline btn-sm">View Result</a>
                                @else
                                    <span class="text-xs text-faint">Missed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;padding:28px;color:var(--ink-400);font-size:13.5px;">No exam history yet. Complete an exam to see it here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.tabbar [data-filter]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tabbar [data-filter]').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            const filter = btn.dataset.filter;
            document.querySelectorAll('tbody tr[data-status]').forEach(row => {
                row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
            });
        });
    });
</script>
@endpush
