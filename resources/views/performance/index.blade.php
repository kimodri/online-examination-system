@extends('layouts.taker')
@section('title', 'Performance')
@section('content')
    <div class="page-head">
        <div>
            <h1>Your Performance Ledger</h1>
            <p class="page-head__subtitle">Every exam you've completed, grouped and filterable by subject.</p>
        </div>
        <div class="flex gap-10">
            <a href="{{ route('taker.performance.export', request()->query()) }}" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export CSV
            </a>
        </div>
    </div>

    <div class="card card-pad mb-20">
        <form method="GET" action="{{ route('taker.performance') }}" class="ledger-toolbar">
            <select name="subject">
                <option value="">All Subjects</option>
                @foreach(($subjects ?? []) as $s)
                    <option value="{{ $s->id }}" {{ request('subject') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                @endforeach
            </select>
            <select name="period">
                <option value="30" {{ request('period', '30') == '30' ? 'selected' : '' }}>Last 30 Days</option>
                <option value="90" {{ request('period') == '90' ? 'selected' : '' }}>Last 90 Days</option>
                <option value="all" {{ request('period') == 'all' ? 'selected' : '' }}>All Time</option>
            </select>
            <div class="status-pill-toggle">
                <button type="submit" name="status" value="" class="{{ !request('status') ? 'is-active' : '' }}">All</button>
                <button type="submit" name="status" value="pass" class="{{ request('status') === 'pass' ? 'is-active' : '' }}">Pass</button>
                <button type="submit" name="status" value="fail" class="{{ request('status') === 'fail' ? 'is-active' : '' }}">Fail</button>
            </div>
            <span class="text-xs text-faint" style="margin-left:auto;">Showing 1-{{ min(12, ($records->count() ?? 12)) }} of {{ $records->total() ?? 248 }} records</span>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Subject</th><th>Exam Name</th><th>Date</th><th>Score (%)</th><th>Avg (Class)</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse(($records ?? []) as $r)
                        <tr>
                            <td><a href="{{ route('taker.subjects.show', $r->subject_id ?? 1) }}" class="cell-title">{{ $r->subject_name }}</a><div class="cell-sub">Code: {{ $r->subject_code }}</div></td>
                            <td>{{ $r->exam_name }}</td>
                            <td class="text-faint">{{ $r->date }}</td>
                            <td class="fw-700" style="color:{{ $r->score_percent < 60 ? 'var(--red-fg)' : 'var(--ink-900)' }};">{{ $r->score_percent }}</td>
                            <td class="text-faint">{{ $r->class_average }}</td>
                            <td><span class="badge {{ $r->status === 'pass' ? 'badge--active' : 'badge--fail' }}" style="text-transform:uppercase;">{{ $r->status }}</span></td>
                            <td><a href="{{ route('taker.exams.review', $r->attempt_id ?? 1) }}" class="icon-action" title="Review"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg></a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:40px;color:var(--ink-400);font-size:13.5px;">
                                No exam records yet — complete an assessment to see your results here.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between mt-16">
            <span class="text-xs text-faint">Viewing {{ min(6, $records->count() ?? 6) }} of {{ $records->total() ?? 248 }} results</span>
            <div class="flex gap-6">
                <button type="button" class="icon-action" title="First"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg></button>
                <button type="button" class="icon-action" title="Previous"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg></button>
                <span class="text-xs fw-700 text-muted" style="padding:0 8px;display:flex;align-items:center;">Page {{ $records->currentPage() ?? 1 }} of {{ $records->lastPage() ?? 42 }}</span>
                <button type="button" class="icon-action" title="Next"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg></button>
                <button type="button" class="icon-action" title="Last"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg></button>
            </div>
        </div>
    </div>

    <div class="stat-row">
        <div class="stat-tile">
            <div><div class="stat-tile__label" style="text-transform:uppercase;letter-spacing:.04em;font-size:10px;">Overall Pass Rate</div>
                <div class="stat-tile__value" style="font-size:24px;color:var(--green-fg);">{{ $summary['pass_rate'] ?? 84.2 }}%</div>
                <div class="text-xs" style="color:var(--green-fg);">&#8599; +{{ $summary['pass_rate_delta'] ?? 2.4 }}% from last term</div>
            </div>
        </div>
        <div class="stat-tile">
            <div><div class="stat-tile__label" style="text-transform:uppercase;letter-spacing:.04em;font-size:10px;">Class Average</div>
                <div class="stat-tile__value" style="font-size:24px;">{{ $summary['class_average'] ?? 76.8 }}</div>
                <div class="text-xs text-faint">&mdash; Stable performance</div>
            </div>
        </div>
        <div class="stat-tile">
            <div><div class="stat-tile__label" style="text-transform:uppercase;letter-spacing:.04em;font-size:10px;">Total Submissions</div>
                <div class="stat-tile__value" style="font-size:24px;">{{ number_format($summary['total_submissions'] ?? 2482) }}</div>
                <div class="text-xs text-faint">Across {{ $summary['subject_count'] ?? 12 }} subjects</div>
            </div>
        </div>
    </div>
@endsection
