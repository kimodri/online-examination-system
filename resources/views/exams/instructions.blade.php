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

    <div class="card card-pad w-full">
        <div class="flex items-center gap-8 mb-16" style="border-bottom: 1px solid var(--line-soft); padding-bottom: 12px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width:18px;height:18px;color:var(--teal-700);"><path d="M4 22h16"/><path d="M9 9h.01M15 9h.01"/><path d="M12 17c2.5 0 4-1.5 4-3H8c0 1.5 1.5 3 4 3z"/><rect x="3" y="3" width="18" height="14" rx="2"/></svg>
            <h3 style="font-size:16px;">Examination Guidelines</h3>
        </div>
        <ol class="guideline-list" style="margin-bottom: 24px;">
            @forelse(($exam->instructions ?? []) as $i => $rule)
                <li style="border-bottom: 1px solid var(--line-soft); padding-bottom: 12px; margin-bottom: 12px;"><span class="num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span><span>{{ $rule }}</span></li>
            @empty
                <li style="border-bottom: 1px solid var(--line-soft); padding-bottom: 12px; margin-bottom: 12px;"><span class="num">01</span><span>Students must remain within the browser window at all times. Tabbing away or opening new windows will be logged and reported to the faculty.</span></li>
                <li style="border-bottom: 1px solid var(--line-soft); padding-bottom: 12px; margin-bottom: 12px;"><span class="num">02</span><span>The use of AI assistants, external documentation, or unauthorized devices is strictly prohibited under the Academic Integrity Code (Art. 4.2).</span></li>
                <li style="border-bottom: 1px solid var(--line-soft); padding-bottom: 12px; margin-bottom: 12px;"><span class="num">03</span><span>The exam will auto-submit exactly at the {{ $exam->duration_minutes ?? 60 }}-minute mark. Ensure all answers are saved progressively as there is no manual "Undo" for submitted sessions.</span></li>
                <li style="border-bottom: 1px solid var(--line-soft); padding-bottom: 12px; margin-bottom: 12px;"><span class="num">04</span><span>Calculators and reference sheets are NOT permitted for this exam. Scratch space is provided within the digital interface.</span></li>
            @endforelse
        </ol>

        <form method="POST" action="{{ route('taker.exams.start', $examId) }}" style="margin-top:24px;">
            @csrf
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px;">
                <input type="checkbox" id="acceptCheck" style="width: 20px; height: 20px; accent-color: var(--teal-600); cursor: pointer;" required>
                <label for="acceptCheck" style="font-weight: 500; font-size: 15px; color: var(--ink-800); cursor: pointer; display: flex; align-items: center;">I accept and agree to the examination guidelines.</label>
            </div>
            <div style="display: flex; justify-content: center;">
                <button type="submit" class="btn btn-primary" id="startExamBtn" style="max-width: 320px; width: 100%; border-radius: 30px; height: 50px; font-size: 16px; display: flex; align-items: center; justify-content: center; gap: 8px;" disabled>
                    Start Exam
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const accept = document.getElementById('acceptCheck');
    const startBtn = document.getElementById('startExamBtn');
    accept.addEventListener('change', () => { startBtn.disabled = !accept.checked; });
</script>
@endpush
