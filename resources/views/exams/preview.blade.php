{{-- resources/views/exams/preview.blade.php
     Route: GET /exams/{exam}/preview  ->  exam.viewPreviewExam
     No wireframe was provided for this screen; this gives the creator a read-only
     walkthrough of the exam exactly as a student would see it, with correct
     answers revealed since this view is creator-only.
     Expected data:
       - $exam        (id, title, subject_id, subject_name, duration, starts_at, ends_at, instructions, status)
       - $questions   Collection (prompt, choices[], correct_choice)
--}}
@extends('layouts.faculty')

@section('title', 'Preview Exam')

@section('content')
    @php
        $subjectId = $exam->subject_id ?? 1;
        $subjectName = $exam->subject_name ?? 'Class';
    @endphp

    <div class="breadcrumb">
        <a href="{{ route('subject.viewSubject', $subjectId) }}">{{ $subjectName }}</a> &gt; <span class="breadcrumb__current">Preview</span>
    </div>

    <div class="page-head">
        <div>
            <h1>{{ $exam->title ?? 'Untitled Exam' }}</h1>
            <p class="page-head__subtitle">This is exactly how students will see it. Correct answers are shown for your review only.</p>
        </div>
        <div class="flex gap-10">
            <a href="{{ route('exam.viewEditExam', $exam->id ?? 1) }}" class="btn btn-ghost">Back to Editor</a>
            <a href="{{ route('exam.viewExamResults', $exam->id ?? 1) }}" class="btn btn-primary">View Results</a>
        </div>
    </div>

    <div class="stat-row mb-20">
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
            <div><div class="stat-tile__value">{{ $exam->duration ?? 60 }} min</div><div class="stat-tile__label">Duration</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12h6"/><path d="M9 16h6"/><rect x="4" y="3" width="16" height="18" rx="2"/></svg></div>
            <div><div class="stat-tile__value">{{ $questions->count() ?? 0 }}</div><div class="stat-tile__label">Questions</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div>
            <div><div class="stat-tile__value">{{ $exam->starts_at ? \Illuminate\Support\Carbon::parse($exam->starts_at)->format('M d, Y · h:i A') : 'Not scheduled' }}</div><div class="stat-tile__label">Opens</div></div>
        </div>
        <div class="stat-tile">
            <span class="badge badge--{{ $exam->display_status ?? 'draft' }}"><span class="dot"></span>{{ ucfirst($exam->display_status ?? 'Draft') }}</span>
        </div>
    </div>

    @if(!empty($exam->instructions))
    <div class="callout mb-20">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <div><strong>Exam Instructions</strong><p style="margin:4px 0 0 0; white-space:pre-wrap;">{{ $exam->instructions }}</p></div>
    </div>
    @endif

    <div class="flex-col gap-12">
        @forelse(($questions ?? []) as $i => $question)
            <div class="question-card">
                <div class="question-card__head"><p>{{ $i + 1 }}. {{ $question->prompt }}</p></div>
                <div class="question-grid">
                    @foreach(($question->choices ?? []) as $letter => $choice)
                        <div class="choice-option {{ $letter === ($question->correct_choice ?? '') ? 'is-correct' : '' }}">
                            <span class="letter">{{ $letter }}</span>
                            <span>{{ $choice }}</span>
                            @if($letter === ($question->correct_choice ?? ''))
                                <svg style="margin-left:auto;width:15px;height:15px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div style="text-align: center; padding: 40px; color: var(--ink-500); background: #fff; border: 1px dashed var(--slate-300); border-radius: 8px;">
                No questions have been added to this exam yet.
            </div>
        @endforelse
    </div>
@endsection