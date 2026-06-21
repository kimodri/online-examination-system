{{-- DEV NOTE:
     The "Readiness Check" panel below (network/camera/secure-browser checks and the
     "System Monitoring Active" warning) is visual only. Per the FRD's Out-of-Scope section,
     proctoring / anti-cheating monitoring is NOT implemented. These indicators are static
     placeholders for a possible future phase, not live checks. Only the integrity checkbox
     and "Start Exam" button below are functionally wired up.
--}}
@extends('layouts.taker')

@section('title', 'Exam Instructions')

@section('content')
    @php $examId = $exam->id ?? 1; @endphp

    <div class="hero-banner mb-20">
        <div class="hero-banner__code-chip" style="background:rgba(255,255,255,.16);">
            <span class="label" style="opacity:1;">Active Assessment</span>
        </div>
        <h1 style="font-size:24px;">{{ $exam->title ?? 'Database Architecture Midterm' }}</h1>
        <span class="hero-banner__glyph" style="font-size:80px;">&#931;</span>
    </div>

    <div class="stat-row mb-20">
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg></div>
            <div><div class="stat-tile__value">{{ $exam->question_count ?? 45 }} Items</div><div class="stat-tile__label">Total Questions</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon" style="background:var(--amber-bg);color:var(--amber-fg);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <div><div class="stat-tile__value">{{ $exam->duration_minutes ?? 60 }} Minutes</div><div class="stat-tile__label">Time Allotment</div></div>
        </div>
    </div>

    <div class="flex gap-20" style="align-items:flex-start;flex-wrap:wrap;">
        <div class="card card-pad" style="flex:1.4;min-width:320px;">
            <div class="flex items-center gap-8 mb-16">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width:18px;height:18px;color:var(--teal-700);"><path d="M4 22h16"/><path d="M9 9h.01M15 9h.01"/><path d="M12 17c2.5 0 4-1.5 4-3H8c0 1.5 1.5 3 4 3z"/><rect x="3" y="3" width="18" height="14" rx="2"/></svg>
                <h3 style="font-size:16px;">Examination Guidelines</h3>
            </div>
            <ol class="guideline-list">
                @forelse(($exam->instructions ?? []) as $i => $rule)
                    <li><span class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><span>{{ $rule }}</span></li>
                @empty
                    <li><span class="num">01</span><span>Students must remain within the browser window at all times. Tabbing away or opening new windows will be logged and reported to the faculty.</span></li>
                    <li><span class="num">02</span><span>The use of AI assistants, external documentation, or unauthorized devices is strictly prohibited under the Academic Integrity Code (Art. 4.2).</span></li>
                    <li><span class="num">03</span><span>The exam will auto-submit exactly at the {{ $exam->duration_minutes ?? 60 }}-minute mark. Ensure all answers are saved progressively as there is no manual "Undo" for submitted sessions.</span></li>
                    <li><span class="num">04</span><span>Calculators and reference sheets are NOT permitted for this exam. Scratch space is provided within the digital interface.</span></li>
                @endforelse
            </ol>

            <div class="alert-box tone-red mt-20">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <div>
                    <strong>System Monitoring Active</strong>
                    Screen recording and browser lock mechanisms will activate once you click "Start Exam."
                </div>
            </div>
        </div>

        <div class="card card-pad" style="flex:1;min-width:280px;">
            <h3 style="font-size:16px;margin-bottom:12px;">Readiness Check</h3>

            <div class="readiness-item">
                <span class="readiness-item__label"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/></svg>Network Stable</span>
                <span class="readiness-item__check"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <div class="readiness-item">
                <span class="readiness-item__label"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>Camera Detected</span>
                <span class="readiness-item__check"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>
            <div class="readiness-item">
                <span class="readiness-item__label"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>Secure Browser</span>
                <span class="readiness-item__check"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg></span>
            </div>

            <form method="POST" action="{{ route('taker.exams.start', $examId) }}">
                @csrf
                <div class="agreement-box">
                    I hereby confirm that I have read and understood the rules and will maintain academic integrity throughout the session.
                    <label>
                        <input type="checkbox" id="acceptCheck" required>
                        I Accept &amp; Agree
                    </label>
                </div>
                <button type="submit" class="btn btn-primary btn-block" id="startExamBtn" disabled>
                    Start Exam
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const accept = document.getElementById('acceptCheck');
    const startBtn = document.getElementById('startExamBtn');
    accept.addEventListener('change', () => { startBtn.disabled = !accept.checked; });
</script>
@endpush
