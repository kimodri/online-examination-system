@extends('layouts.taker')
@section('title', $subject->name ?? 'Class')
@section('content')
    @php $subjectId = $subject->id ?? 1; @endphp

    <div class="hero-banner mb-20">
        <span class="hero-banner__glyph">&Sigma;</span>
        <div class="hero-banner__code-chip">
            <div><span class="label">Class Code</span> <span class="code">{{ $subject->class_code ?? 'XJ29KP' }}</span></div>
            <button type="button" onclick="copyCode('{{ $subject->class_code ?? '' }}')" title="Copy code">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
            </button>
        </div>
        <h1>{{ $subject->name ?? 'Advanced Algorithms' }}</h1>
        <div class="hero-banner__creator">
            <div class="avatar">{{ strtoupper(substr($subject->creator_name ?? 'S', 0, 1)) }}</div>
            <div>
                <strong>{{ $subject->creator_name ?? 'Dr. Sarah Chen' }}</strong>
            </div>
        </div>
    </div>

    <div class="flex gap-20 mb-24" style="align-items:stretch;flex-wrap:wrap;">
        <div class="card card-pad" style="flex:1;min-width:200px;">
            <p class="text-xs fw-700 text-muted mb-8" style="text-transform:uppercase;letter-spacing:.04em;">Your Performance</p>
            @if(isset($performance['percent']))
                <p style="font-size:30px;font-weight:800;color:var(--ink-900);margin-bottom:10px;">{{ $performance['percent'] }}%</p>
                <div class="progress-bar"><div class="progress-bar__fill" style="width:{{ $performance['percent'] }}%;"></div></div>
                <a href="{{ route('taker.performance') }}?subject={{ $subjectId }}" class="text-xs fw-700 mt-12" style="display:inline-block;color:var(--teal-700);">View full performance &rarr;</a>
            @else
                <p style="font-size:30px;font-weight:800;color:var(--ink-400);margin-bottom:10px;">—</p>
                <p class="text-xs text-faint">Complete an exam to see your score here.</p>
            @endif
        </div>

        <div class="card card-pad" style="flex:2;min-width:320px;">
            @php $liveCount = ($upcomingExams ?? collect())->count(); @endphp
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 style="font-size:16px;">Your Exams</h3>
                    <p class="text-xs text-faint">Scheduled assessments and practice runs available for you.</p>
                </div>
                @if($liveCount > 0)
                    <span class="live-now-badge"><span class="dot"></span>{{ $liveCount }} Live Now</span>
                @endif
            </div>
            <div class="flex-col">
                @forelse(($upcomingExams ?? []) as $exam)
                    <div class="exam-row">
                        <div class="exam-row__icon tone-{{ $exam->icon_tone ?? 'blue' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div class="exam-row__body">
                            <div class="exam-row__title">{{ $exam->title }}</div>
                            <div class="exam-row__meta">{{ $exam->duration }} mins &nbsp;|&nbsp; {{ $exam->question_count }} Questions</div>
                        </div>
                        <div class="exam-row__deadline">
                            <div class="when {{ $exam->is_urgent ? 'is-urgent' : '' }}">{{ $exam->deadline_label }}</div>
                            <div class="sub">{{ $exam->tag_label ?? '' }}</div>
                        </div>
                        <a href="{{ route('taker.exams.instructions', $exam->exam_id ?? 1) }}" class="btn btn-primary btn-sm">Take Exam</a>
                    </div>
                @empty
                    <div class="empty-state" style="padding:28px 0;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        <strong>No active exams</strong>
                        <p>No assessments are live for this class right now.</p>
                    </div>
                @endforelse
            </div>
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
                <thead><tr><th>Exam Title</th><th>Window</th><th>Status</th><th>Score</th><th></th></tr></thead>
                <tbody>
                    @forelse(($allExams ?? []) as $exam)
                        <tr data-status="{{ $exam->status }}">
                            <td class="cell-title">{{ $exam->title }}</td>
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
                        <tr><td colspan="5" style="text-align:center;padding:28px;color:var(--ink-400);font-size:13.5px;">No exam history for this class yet.</td></tr>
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

    function copyCode(code) {
        navigator.clipboard.writeText(code);
        const toast = document.createElement('div');
        toast.className = 'copy-toast';
        toast.textContent = 'Class code copied!';
        document.body.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('is-visible'));
        setTimeout(() => { toast.classList.remove('is-visible'); setTimeout(() => toast.remove(), 250); }, 1800);
    }
</script>
@endpush
