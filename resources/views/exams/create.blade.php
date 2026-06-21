{{-- resources/views/exams/create.blade.php
     Route: GET /subjects/{subject}/exams/create  ->  exam.viewCreateExam
     Submits to: POST /subjects/{subject}/exams    ->  exam.submitCreateExam
     Expected data:
       - $subject     The parent subject (id, name)
       - $exam        (optional) existing exam being edited (title, starts_at, ends_at, duration, instructions)
       - $questions   Collection of questions already added to this exam (prompt, choices[], correct_choice, id)
--}}
@extends('layouts.faculty')

@section('title', 'Exam Builder')

@section('content')
    @php
        $subjectId = $subject->id ?? 1;
        $subjectName = $subject->name ?? 'Advanced Algorithm';
    @endphp

    <div class="breadcrumb">
        <a href="{{ route('subject.viewAllSubjects') }}">Classes</a> &gt;
        <a href="{{ route('subject.viewSubject', $subjectId) }}">{{ $subjectName }}</a> &gt;
        <span class="breadcrumb__current">{{ isset($exam) ? 'Edit Exam' : 'Create New Exam' }}</span>
    </div>

    <form method="POST" action="{{ isset($exam) ? route('exam.submitEditExam', $exam->id) : route('exam.submitCreateExam', $subjectId) }}">
        @csrf

        <div class="page-head">
            <div style="flex:1;">
                <input type="text" name="title" value="{{ $exam->title ?? old('title') }}"
                       placeholder="Untitled Exam"
                       style="border:none;background:transparent;font-size:26px;font-weight:800;color:var(--ink-900);padding:0;width:100%;">
            </div>
            <button type="button" class="btn btn-primary" data-url="{{ route('question.viewCreateQuestion', $subjectId) }}" onclick="window.location=this.dataset.url">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add New Question
            </button>
        </div>

        <div class="card card-pad mb-20">
            <div class="field-row" style="grid-template-columns: 1fr 1fr 160px;">
                <div class="field">
                    <label>Starting Date &amp; Time</label>
                    <div class="flex gap-8">
                        <input type="date" name="starts_date" value="{{ $exam->starts_date ?? old('starts_date') }}">
                        <input type="time" name="starts_time" value="{{ $exam->starts_time ?? old('starts_time') }}">
                    </div>
                </div>
                <div class="field">
                    <label>End Date &amp; Time</label>
                    <div class="flex gap-8">
                        <input type="date" name="ends_date" value="{{ $exam->ends_date ?? old('ends_date') }}">
                        <input type="time" name="ends_time" value="{{ $exam->ends_time ?? old('ends_time') }}">
                    </div>
                </div>
                <div class="field">
                    <label>Duration (minutes)</label>
                    <input type="number" name="duration" min="1" value="{{ $exam->duration ?? old('duration', 60) }}">
                </div>
            </div>
            <div class="field" style="margin-bottom:0; margin-top:16px;">
                <label>Exam Instructions</label>
                <textarea name="instructions" rows="3" placeholder="e.g. No external materials or browser tabs allowed.">{{ $exam->instructions ?? old('instructions') }}</textarea>
            </div>
        </div>

        <div class="flex-col gap-12 mb-12" id="exam-questions-list">
            @forelse(($questions ?? []) as $i => $question)
                <div class="question-card" data-question-id="{{ $question->id }}">
                    <input type="hidden" name="question_ids[]" value="{{ $question->id }}">
                    <div class="question-card__head">
                        <p>{{ $i + 1 }}. {{ $question->prompt }}</p>
                        <div class="flex gap-8">
                            <a href="{{ route('question.viewEditQuestion', $question->id) }}?redirect_to={{ urlencode(request()->fullUrl()) }}" class="icon-action" title="Edit question">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <button type="button" class="icon-action remove-question-btn" title="Remove question" style="border-color:#f1c3c1;color:#c0463f;background:transparent;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;padding:4px;border-radius:4px;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/></svg>
                            </button>
                        </div>
                    </div>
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
                <div class="question-card">
                    <p style="padding: 16px; text-align: center; color: var(--ink-500);">No questions added to this exam yet.</p>
                </div>
            @endforelse
        </div>

        @php
            $currentQuestionIds = collect($questions ?? [])->pluck('id')->all();
            $questionBankQuery = http_build_query([
                'exam' => isset($exam) ? $exam->id : 'new',
                'question_ids' => $currentQuestionIds
            ]);
        @endphp
        <a href="{{ route('question.viewQuestionBank', $subjectId) }}?{{ $questionBankQuery }}" class="subject-card--new mb-20" style="min-height:110px;">
            <div class="plus-circle">+</div>
            <strong>Select New Questions</strong>
            <p>Click to add new questions from the Question Bank.</p>
        </a>

        <div class="form-actions">
            <button type="submit" name="action" value="draft" class="btn btn-dark">Save as Draft</button>
            <button type="submit" name="action" value="publish" class="btn btn-primary">Publish Exam</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const list = document.getElementById('exam-questions-list');
        if (list) {
            list.addEventListener('click', (e) => {
                const btn = e.target.closest('.remove-question-btn');
                if (btn) {
                    if (confirm('Remove this question from the exam?')) {
                        const card = btn.closest('.question-card');
                        if (card) {
                            card.remove();
                            // Re-index questions
                            const cards = list.querySelectorAll('.question-card');
                            if (cards.length === 0) {
                                list.innerHTML = `<div class="question-card"><p style="padding: 16px; text-align: center; color: var(--ink-500);">No questions added to this exam yet.</p></div>`;
                            } else {
                                cards.forEach((c, idx) => {
                                    const textNode = c.querySelector('.question-card__head p');
                                    if (textNode) {
                                        const originalText = textNode.textContent;
                                        const dotIndex = originalText.indexOf('.');
                                        const promptText = dotIndex !== -1 ? originalText.substring(dotIndex + 1).trim() : originalText;
                                        textNode.textContent = `${idx + 1}. ${promptText}`;
                                    }
                                });
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
