{{-- resources/views/exams/results.blade.php
     Route: GET /exams/{exam}/results  ->  exam.viewExamResults
     No wireframe was provided; built from the listed components:
     Average Score, Highest Score, Lowest Score, Student List, Question Breakdown.
     Expected data:
       - $exam            (id, title, subject_id, subject_name, status)
       - $summary         ['average' => .., 'highest' => .., 'lowest' => .., 'submissions' => .., 'total_students' => ..]
       - $studentResults   Collection (name, email, score, percentage, status: pass/fail, submitted_at)
       - $questionBreakdown Collection (prompt, correct_count, total_count, percent_correct)
--}}
@extends('layouts.faculty')

@section('title', 'Exam Results')

@section('content')
    @php
        $subjectId = $exam->subject_id ?? 1;
        $subjectName = $exam->subject_name ?? 'Class';
        $avg = $summary['average'] ?? 0;
    @endphp

    <div class="breadcrumb">
        <a href="{{ route('subject.viewSubject', $subjectId) }}">{{ $subjectName }}</a> &gt; <span class="breadcrumb__current">Results</span>
    </div>

    <div class="page-head">
        <div>
            <h1>{{ $exam->title ?? 'Untitled Exam' }}</h1>
            <p class="page-head__subtitle">{{ $summary['submissions'] ?? 0 }} of {{ $summary['total_students'] ?? 0 }} students have submitted.</p>
        </div>
        <a href="{{ route('exam.viewPreviewExam', $exam->id ?? 1) }}" class="btn btn-outline">View Exam</a>
    </div>

    <div class="card card-pad mb-24">
        <div class="flex items-center gap-20" style="flex-wrap:wrap;">
            <div class="flex-col items-center" style="--pct: {{ $avg }};">
                <div class="score-ring" style="--pct:{{ $avg }};">
                    <div class="score-ring__inner"><b>{{ $avg }}%</b><span>Average</span></div>
                </div>
            </div>
            <div class="stat-row" style="flex:1;">
                <div class="stat-tile">
                    <div class="stat-tile__icon" style="background:var(--green-bg);color:var(--green-fg);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg></div>
                    <div><div class="stat-tile__value">{{ $summary['highest'] ?? 0 }}%</div><div class="stat-tile__label">Highest Score</div></div>
                </div>
                <div class="stat-tile">
                    <div class="stat-tile__icon" style="background:var(--red-bg);color:var(--red-fg);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg></div>
                    <div><div class="stat-tile__value">{{ $summary['lowest'] ?? 0 }}%</div><div class="stat-tile__label">Lowest Score</div></div>
                </div>
                <div class="stat-tile">
                    <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                    <div><div class="stat-tile__value">{{ $summary['submissions'] ?? 0 }}/{{ $summary['total_students'] ?? 0 }}</div><div class="stat-tile__label">Submitted</div></div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-tabs" id="resultsTabs">
        <a href="#" data-tab="students" class="is-active">Student List</a>
        <a href="#" data-tab="breakdown" class="">Question Breakdown</a>
    </div>

    <section data-panel="students">
        <div class="card">
            <div class="flex items-center justify-between" style="padding:18px 20px 0;">
                <h3 style="font-size:16px;">Student Results</h3>
                <button type="button" class="btn btn-outline btn-sm">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Export
                </button>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th style="padding-left:20px;">Student</th><th>Score</th><th>Percentage</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
                    <tbody>
                        @forelse(($studentResults ?? []) as $result)
                            <tr>
                                <td style="padding-left:20px;">
                                    <div class="row-avatar">
                                        <div class="avatar">{{ strtoupper(substr($result->name, 0, 1)) }}</div>
                                        <div><div class="cell-title">{{ $result->name }}</div><div class="cell-sub">{{ $result->email }}</div></div>
                                    </div>
                                </td>
                                <td>{{ $result->score }}</td>
                                <td>{{ $result->percentage }}%</td>
                                <td><span class="badge {{ $result->status === 'pass' ? 'badge--active' : 'badge--fail' }}"><span class="dot"></span>{{ ucfirst($result->status) }}</span></td>
                                <td class="text-faint">{{ $result->submitted_at }}</td>
                                <td><a href="#" class="btn btn-outline btn-sm">View</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 32px; color: var(--ink-500);">
                                    No students have submitted this exam yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section data-panel="breakdown" style="display:none;">
        <div class="card card-pad">
            <h3 class="mb-16" style="font-size:16px;">Per-Question Accuracy</h3>
            <div class="flex-col gap-16">
                @forelse(($questionBreakdown ?? []) as $i => $q)
                    <div>
                        <div class="flex justify-between mb-8"><span class="text-sm fw-700">{{ $i + 1 }}. {{ $q->prompt }}</span><span class="text-sm text-muted">{{ $q->correct_count }}/{{ $q->total_count }} correct</span></div>
                        <div class="progress-bar"><div class="progress-bar__fill" style="width:{{ $q->percent_correct }}%;"></div></div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 32px; color: var(--ink-500);">
                        No question performance data available.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('#resultsTabs a').forEach(tab => {
        tab.addEventListener('click', e => {
            e.preventDefault();
            document.querySelectorAll('#resultsTabs a').forEach(t => t.classList.remove('is-active'));
            tab.classList.add('is-active');
            const target = tab.dataset.tab;
            document.querySelectorAll('[data-panel]').forEach(p => {
                p.style.display = (p.dataset.panel === target) ? '' : 'none';
            });
        });
    });
</script>
@endpush
