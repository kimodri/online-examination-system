@extends('layouts.taker')
@section('title', 'Home')
@section('content')
    <div class="page-head">
        <div>
            <h1>Hello, {{ auth()->user()->name ?? 'Alex Rivera' }}!</h1>
            <p class="page-head__subtitle">Welcome back to your academic hub. Ready for your assessments?</p>
        </div>
    </div>

    {{-- Join a class — compact bar --}}
    <div class="card card-pad mb-20" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
        <div class="stat-tile__icon" style="background:var(--teal-100);color:var(--teal-700);flex-shrink:0;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <div style="flex:1;min-width:0;">
            <p class="fw-700" style="font-size:14.5px;color:var(--ink-900);">Join a Class</p>
            <p class="text-xs text-faint">Enter the code from your instructor to enroll instantly.</p>
        </div>
        <form method="POST" action="{{ route('taker.subjects.join') }}" class="flex gap-8" style="flex-shrink:0;">
            @csrf
            <input type="text" name="class_code" placeholder="Class code" style="width:180px;text-transform:uppercase;" required>
            <button type="submit" class="btn btn-primary">Join</button>
        </form>
        @error('class_code') <span class="text-xs" style="color:#c0463f;width:100%;">{{ $message }}</span> @enderror
    </div>

    {{-- Active Exams — table --}}
    @php $activeCount = ($activeExams ?? collect())->count(); @endphp
    <div class="card card-pad mb-24">
        <div class="flex items-center justify-between mb-12">
            <h3 style="font-size:16px;">Active Exams</h3>
            @if($activeCount > 0)
                <span class="live-now-badge"><span class="dot"></span>{{ $activeCount }} Ongoing</span>
            @endif
        </div>
        <div class="flex-col">
            @forelse(($activeExams ?? []) as $exam)
                <div class="exam-row">
                    <div class="exam-row__icon tone-{{ $exam->icon_tone ?? 'blue' }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="exam-row__body">
                        <div class="exam-row__title">{{ $exam->title }}</div>
                        <div class="exam-row__meta">{{ $exam->duration }} mins &nbsp;|&nbsp; {{ $exam->question_count }} Questions</div>
                        <div class="exam-row__meta" style="margin-top:2px;color:var(--teal-700);font-weight:600;">{{ $exam->subject_name }}</div>
                    </div>
                    <div class="exam-row__deadline">
                        <div class="when {{ $exam->is_urgent ? 'is-urgent' : '' }}">{{ $exam->deadline_label }}</div>
                        <div class="sub">{{ $exam->window_label }}</div>
                    </div>
                    <a href="{{ route('taker.exams.instructions', $exam->exam_id) }}" class="btn btn-primary btn-sm">Take Exam</a>
                </div>
            @empty
                <div class="empty-state" style="padding:28px 0;">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    <strong>No active exams</strong>
                    <p>No assessments are live across your enrolled classes right now.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="flex items-center justify-between mb-16">
        <h3 style="font-size:17px;">Your enrolled classes</h3>
        <a href="{{ route('taker.subjects.index') }}" class="text-xs fw-700" style="color:var(--teal-700);">View all &rarr;</a>
    </div>

    <div class="grid">
        @forelse(($subjects ?? []) as $subject)
            <a href="{{ route('taker.subjects.show', $subject->id) }}" class="subject-card" style="display:flex;flex-direction:column;text-decoration:none;color:inherit;">
                <div class="subject-card__banner {{ $loop->even ? 'alt' : '' }}" style="height:96px;">
                    <span class="chip">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" style="margin-right: 2px; vertical-align: middle;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        {{ $subject->creator_name }}
                    </span>
                </div>
                <div class="subject-card__body">
                    <span class="subject-card__code">Class Code: {{ $subject->code }}</span>
                    <div class="subject-card__title">{{ $subject->name }}</div>
                    <hr style="border:none;border-top:1px solid var(--line-soft);margin:2px 0 4px;">
                    <span class="btn btn-outline btn-sm" style="align-self:flex-start;">Enter Class</span>
                </div>
            </a>
        @empty
            <div class="empty-state" style="grid-column:1/-1;padding:48px 0;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                <strong>No classes yet</strong>
                <p>Enter a class code above to enroll in your first class.</p>
            </div>
        @endforelse
    </div>
@endsection

@push('modals')
    {{-- Step 2 of the Join flow: shown automatically after a successful enrollment redirect
         (controller should flash `joined` with the subject's name + creator name). --}}
    <div class="modal-backdrop {{ isset($joined) ? 'is-open' : '' }}" id="joinedModal">
        <div class="modal" style="text-align:center;">
            <div style="width:52px;height:52px;border-radius:50%;background:var(--green-bg);color:var(--green-fg);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h3 style="font-size:18px;margin-bottom:6px;">You're in!</h3>
            <p class="text-sm text-muted mb-16">You've successfully joined <strong style="color:var(--ink-900);">{{ $joined['name'] ?? '' }}</strong>, taught by {{ $joined['creator'] ?? '' }}.</p>
            <button type="button" class="btn btn-primary btn-block" onclick="document.getElementById('joinedModal').classList.remove('is-open')">Got it</button>
        </div>
    </div>

    <div class="modal-backdrop {{ session('already_enrolled') ? 'is-open' : '' }}" id="alreadyEnrolledModal">
        <div class="modal" style="text-align:center;">
            <div style="width:52px;height:52px;border-radius:50%;background:var(--amber-bg);color:var(--amber-fg);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            </div>
            <h3 style="font-size:18px;margin-bottom:6px;">Already Enrolled</h3>
            <p class="text-sm text-muted mb-16">You are already enrolled here.</p>
            <button type="button" class="btn btn-primary btn-block" onclick="document.getElementById('alreadyEnrolledModal').classList.remove('is-open')">Okay</button>
        </div>
    </div>
@endpush
