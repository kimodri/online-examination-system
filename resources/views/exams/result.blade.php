@extends('layouts.taker')
@section('title', 'Exam Result')
@section('content')
    @php
        $pct = $attempt->percentage ?? 78;
        $passed = ($attempt->status ?? 'pass') === 'pass';
        $message = $pct >= 90
            ? "Outstanding performance! You've demonstrated a deep understanding of the material."
            : ($passed
                ? "Solid work. You've cleared the passing mark for this assessment."
                : "This one didn't go your way — review your answers below to see where it slipped.");
    @endphp

    <div class="flex gap-20" style="align-items:flex-start;flex-wrap:wrap;">
        <div class="card card-pad" style="flex:2;min-width:340px;">
            <div class="flex justify-end mb-4">
                <span class="badge {{ $passed ? 'badge--active' : 'badge--fail' }}">
                    <span class="dot"></span>{{ $passed ? 'Passed' : 'Failed' }}
                </span>
            </div>
            <div class="result-hero">
                <div class="score-ring" style="--pct:{{ $pct }};">
                    <div class="score-ring__inner"><b>{{ $pct }}%</b><span>Percentage</span></div>
                </div>
                <h2 style="font-size:21px;margin-bottom:10px;">{{ $attempt->exam_title ?? 'Advanced Macroeconomics Final' }}</h2>
                <p class="text-sm text-muted" style="max-width:420px;margin:0 auto 24px;">{{ $message }}</p>
                <div class="flex-col gap-10" style="max-width:280px;margin:0 auto;">
                    <a href="{{ route('taker.exams.review', $attempt->id ?? 1) }}" class="btn btn-primary btn-block">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        Review Answers
                    </a>
                    <a href="{{ route('taker.dashboard') }}" class="btn btn-outline btn-block">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <div class="card card-pad" style="flex:1;min-width:240px;">
            <div class="flex items-center gap-8 mb-14">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width:16px;height:16px;color:var(--teal-700);"><path d="M3 3v18h18"/><path d="M7 14l4-5 3 3 5-7"/></svg>
                <h3 style="font-size:15px;">Score Summary</h3>
            </div>
            <div class="flex gap-10 mb-14">
                <div class="score-summary-tile" style="flex:1;">
                    <div class="label">Raw Score</div>
                    <div class="value">{{ $attempt->score ?? 85 }}/{{ $attempt->total_questions ?? 100 }}</div>
                </div>
                <div class="score-summary-tile" style="flex:1;">
                    <div class="label">Total Time</div>
                    <div class="value">{{ $attempt->duration_label ?? '42:15' }}</div>
                </div>
            </div>
            <div class="score-summary-row"><span class="flex items-center gap-8"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:14px;height:14px;color:var(--green-fg);"><polyline points="20 6 9 17 4 12"/></svg>Correct Answers</span><strong style="color:var(--green-fg);">{{ $attempt->correct_count ?? 42 }}</strong></div>
            <div class="score-summary-row"><span class="flex items-center gap-8"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:14px;height:14px;color:var(--red-fg);"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Incorrect Answers</span><strong style="color:var(--red-fg);">{{ $attempt->incorrect_count ?? 8 }}</strong></div>
            <div class="score-summary-row"><span class="flex items-center gap-8"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:14px;height:14px;color:var(--ink-400);"><line x1="5" y1="12" x2="19" y2="12"/></svg>Unattempted</span><strong class="text-faint">{{ $attempt->unattempted_count ?? 0 }}</strong></div>
        </div>
    </div>
@endsection
