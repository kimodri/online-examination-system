@extends(auth()->user()->role === 'creator' ? 'layouts.faculty' : 'layouts.taker')
@section('title', 'Exam Review')
@section('content')
    <a href="{{ url()->previous() }}" class="text-xs fw-700 flex items-center gap-6 mb-12" style="color:var(--teal-700);width:fit-content;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" style="width:13px;height:13px;"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        {{ auth()->user()->role === 'creator' ? 'Back to Exam Results' : 'Back to Result History' }}
    </a>

    <div class="page-head">
        <div>
            <h1>{{ $attempt->exam_title ?? 'Advanced Biochemistry: Final Assessment' }}</h1>
            <p class="page-head__subtitle">Reviewing submission for <strong style="color:var(--ink-700);">{{ $attempt->student_name ?? auth()->user()->name ?? 'You' }}</strong> {{ isset($attempt->student_ref) ? '(ID: '.$attempt->student_ref.')' : '' }}</p>
        </div>
        <div class="flex gap-10">
            <div class="rank-tile accent"><div class="label">Final Score</div><div class="value">{{ $attempt->percentage ?? 84 }}%</div></div>
            <div class="rank-tile"><div class="label">Rank</div><div class="value">{{ $attempt->rank ?? 4 }}/{{ $attempt->rank_total ?? 42 }}</div></div>
        </div>
    </div>

    <div class="stat-row mb-24">
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <div><div class="stat-tile__value">{{ $attempt->duration_label ?? '42m 15s' }}</div><div class="stat-tile__label">Duration</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon" style="background:var(--green-bg);color:var(--green-fg);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg></div>
            <div><div class="stat-tile__value">{{ $attempt->correct_count ?? 42 }}/{{ $attempt->total_questions ?? 50 }}</div><div class="stat-tile__label">Correct</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon" style="background:var(--red-bg);color:var(--red-fg);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></div>
            <div><div class="stat-tile__value">{{ $attempt->incorrect_count ?? 8 }}/{{ $attempt->total_questions ?? 50 }}</div><div class="stat-tile__label">Incorrect</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
            <div><div class="stat-tile__value">{{ $attempt->unattempted_count ?? 0 }}</div><div class="stat-tile__label">Unattempted</div></div>
        </div>
    </div>

    <div class="flex-col gap-14">
        @forelse(($breakdown ?? []) as $i => $item)
            <div class="review-row">
                <div class="review-row__head">
                    <p>{{ $i + 1 }}. {{ $item->prompt }}</p>
                    <span class="badge {{ $item->status === 'correct' ? 'badge--active' : ($item->status === 'incorrect' ? 'badge--fail' : 'badge--closed') }}">
                        <span class="dot"></span>{{ ucfirst($item->status) }}
                    </span>
                </div>
                <div class="review-answer-grid">
                    <div class="review-answer-box {{ $item->status === 'correct' ? 'tone-correct' : ($item->status === 'incorrect' ? 'tone-incorrect' : 'tone-neutral') }}">
                        <span class="label">{{ auth()->user()->role === 'creator' ? "Student's Answer" : "Your Answer" }}</span>
                        <span class="value">{{ $item->your_answer ?? 'No answer' }}</span>
                    </div>
                    <div class="review-answer-box tone-correct">
                        <span class="label">Correct Answer</span>
                        <span class="value">{{ $item->correct_answer }}</span>
                    </div>
                </div>
                @if(!empty($item->explanation))
                    <div class="explanation-box">Explanation: {{ $item->explanation }}</div>
                @endif
            </div>
        @empty
            <div class="review-row">
                <div class="review-row__head"><p>1. Which enzyme is responsible for the unwinding of the DNA double helix during replication?</p><span class="badge badge--active"><span class="dot"></span>Correct</span></div>
                <div class="review-answer-grid">
                    <div class="review-answer-box tone-correct"><span class="label">{{ auth()->user()->role === 'creator' ? "Student's Answer" : "Your Answer" }}</span><span class="value">Helicase</span></div>
                    <div class="review-answer-box tone-correct"><span class="label">Correct Answer</span><span class="value">Helicase</span></div>
                </div>
            </div>
            <div class="review-row">
                <div class="review-row__head"><p>2. In the citric acid cycle, what molecule is combined with acetyl-CoA to form citrate?</p><span class="badge badge--fail"><span class="dot"></span>Incorrect</span></div>
                <div class="review-answer-grid">
                    <div class="review-answer-box tone-incorrect"><span class="label">{{ auth()->user()->role === 'creator' ? "Student's Answer" : "Your Answer" }}</span><span class="value">Pyruvate</span></div>
                    <div class="review-answer-box tone-correct"><span class="label">Correct Answer</span><span class="value">Oxaloacetate</span></div>
                </div>
                <div class="explanation-box">Explanation: Acetyl-CoA (2C) combines with Oxaloacetate (4C) to form Citrate (6C), catalyzed by citrate synthase. Pyruvate is the precursor that is converted into Acetyl-CoA before entering the cycle.</div>
            </div>
            <div class="review-row">
                <div class="review-row__head"><p>3. Identify the secondary structure depicted in the structural model provided.</p><span class="badge badge--active"><span class="dot"></span>Correct</span></div>
                <div class="review-answer-grid">
                    <div class="review-answer-box tone-correct"><span class="label">{{ auth()->user()->role === 'creator' ? "Student's Answer" : "Your Answer" }}</span><span class="value">Alpha Helix</span></div>
                    <div class="review-answer-box tone-correct"><span class="label">Correct Answer</span><span class="value">Alpha Helix</span></div>
                </div>
            </div>
        @endforelse
    </div>
@endsection
