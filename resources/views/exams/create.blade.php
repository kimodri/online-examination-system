@extends('layouts.faculty')
@section('title', 'Exam Builder')
@section('content')
    @push('styles')
    <style>
        .exam-meta-row {
            display: grid;
            grid-template-columns: 1fr 1fr 160px;
            gap: 18px;
        }
        .exam-meta-row .field:nth-child(3) {
            max-width: 180px;
        }
        @media (max-width: 1250px) {
            .exam-meta-row {
                grid-template-columns: 1fr 1fr;
            }
            .exam-meta-row .field:nth-child(3) {
                grid-column: span 2;
            }
        }
        @media (max-width: 768px) {
            .exam-meta-row {
                grid-template-columns: 1fr;
            }
            .exam-meta-row .field:nth-child(3) {
                grid-column: span 1;
            }
        }
    </style>
    @endpush
    @php
        $subjectId = $subject->id ?? 1;
        $subjectName = $subject->name ?? 'Advanced Algorithm';
    @endphp

    <div class="breadcrumb">
        <a href="{{ route('subject.viewAllSubjects') }}">Classes</a> &gt;
        <a href="{{ route('subject.viewSubject', $subjectId) }}">{{ $subjectName }}</a> &gt;
        <span class="breadcrumb__current">{{ isset($exam) ? 'Edit Exam' : 'Create New Exam' }}</span>
    </div>

    <form id="exam-builder-form" method="POST" action="{{ isset($exam) ? route('exam.submitEditExam', $exam->id) : route('exam.submitCreateExam', $subjectId) }}">
        @csrf

        <div class="page-head">
            <div style="flex:1;">
                <input type="text" name="title" value="{{ old('title', request('title', $exam->title ?? '')) }}"
                       placeholder="Untitled Exam"
                       style="border:none;background:transparent;font-size:26px;font-weight:800;color:var(--ink-900);padding:0;width:100%;">
                @error('title')
                    <div class="text-xs" style="color:#c0463f; margin-top:4px; font-weight:600;">{{ $message }}</div>
                @enderror
                <div id="title-error" class="text-xs" style="color:#c0463f; display:none; margin-top:4px; font-weight:600;">Exam Title is required to publish this exam.</div>
            </div>

        </div>

        <div class="card card-pad mb-20">
            <div class="field-row exam-meta-row">
                <div class="field">
                    <label>Starting Date &amp; Time</label>
                    <div class="flex gap-8">
                        <input type="date" name="starts_date" value="{{ old('starts_date', request('starts_date', $exam->starts_date ?? '')) }}">
                        <input type="time" name="starts_time" value="{{ old('starts_time', request('starts_time', $exam->starts_time ?? '')) }}">
                    </div>
                </div>
                <div class="field">
                    <label>End Date &amp; Time</label>
                    <div class="flex gap-8">
                        <input type="date" name="ends_date" value="{{ old('ends_date', request('ends_date', $exam->ends_date ?? '')) }}">
                        <input type="time" name="ends_time" value="{{ old('ends_time', request('ends_time', $exam->ends_time ?? '')) }}">
                    </div>
                </div>
                <div class="field">
                    <label>Duration (minutes)</label>
                    <input type="number" name="duration" min="1" value="{{ old('duration', request('duration', $exam->duration ?? 60)) }}">
                </div>
            </div>
            <div class="field" style="margin-bottom:0; margin-top:16px;">
                <label>Exam Instructions</label>
                <textarea name="instructions" rows="3" placeholder="e.g. No external materials or browser tabs allowed.">{{ old('instructions', request('instructions', $exam->instructions ?? '')) }}</textarea>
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
        <a href="{{ route('question.viewQuestionBank', $subjectId) }}?{{ $questionBankQuery }}" id="select-questions-btn" class="subject-card--new mb-20" style="min-height:110px;">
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

        function saveExamDraft() {
            const form = document.getElementById('exam-builder-form');
            if (!form) return;
            const draft = {
                title: form.querySelector('input[name="title"]').value,
                starts_date: form.querySelector('input[name="starts_date"]').value,
                starts_time: form.querySelector('input[name="starts_time"]').value,
                ends_date: form.querySelector('input[name="ends_date"]').value,
                ends_time: form.querySelector('input[name="ends_time"]').value,
                duration: form.querySelector('input[name="duration"]').value,
                instructions: form.querySelector('textarea[name="instructions"]').value,
                timestamp: Date.now()
            };
            sessionStorage.setItem('exam_builder_draft', JSON.stringify(draft));
        }

        function restoreExamDraft() {
            const raw = sessionStorage.getItem('exam_builder_draft');
            if (!raw) return;
            try {
                const draft = JSON.parse(raw);
                if (Date.now() - draft.timestamp < 20 * 60 * 1000) {
                    const form = document.getElementById('exam-builder-form');
                    if (form) {
                        if (draft.title !== undefined) form.querySelector('input[name="title"]').value = draft.title;
                        if (draft.starts_date !== undefined) form.querySelector('input[name="starts_date"]').value = draft.starts_date;
                        if (draft.starts_time !== undefined) form.querySelector('input[name="starts_time"]').value = draft.starts_time;
                        if (draft.ends_date !== undefined) form.querySelector('input[name="ends_date"]').value = draft.ends_date;
                        if (draft.ends_time !== undefined) form.querySelector('input[name="ends_time"]').value = draft.ends_time;
                        if (draft.duration !== undefined) form.querySelector('input[name="duration"]').value = draft.duration;
                        if (draft.instructions !== undefined) form.querySelector('textarea[name="instructions"]').value = draft.instructions;
                    }
                }
            } catch (e) {
                console.error('Failed to restore exam draft:', e);
            }
            sessionStorage.removeItem('exam_builder_draft');
        }

        // Restore any saved draft
        restoreExamDraft();

        const selectBtn = document.getElementById('select-questions-btn');
        if (selectBtn) {
            selectBtn.addEventListener('click', function(e) {
                e.preventDefault();
                saveExamDraft();

                const form = document.getElementById('exam-builder-form');
                const title = form.querySelector('input[name="title"]').value;
                const startsDate = form.querySelector('input[name="starts_date"]').value;
                const startsTime = form.querySelector('input[name="starts_time"]').value;
                const endsDate = form.querySelector('input[name="ends_date"]').value;
                const endsTime = form.querySelector('input[name="ends_time"]').value;
                const duration = form.querySelector('input[name="duration"]').value;
                const instructions = form.querySelector('textarea[name="instructions"]').value;

                const url = new URL(this.href, window.location.origin);
                url.searchParams.set('title', title);
                url.searchParams.set('starts_date', startsDate);
                url.searchParams.set('starts_time', startsTime);
                url.searchParams.set('ends_date', endsDate);
                url.searchParams.set('ends_time', endsTime);
                url.searchParams.set('duration', duration);
                url.searchParams.set('instructions', instructions);

                // Update question_ids[] from the DOM inputs
                const qIds = Array.from(form.querySelectorAll('input[name="question_ids[]"]')).map(input => input.value);
                url.searchParams.delete('question_ids[]'); // Clear existing
                qIds.forEach(id => {
                    url.searchParams.append('question_ids[]', id);
                });

                window.location.href = url.toString();
            });
        }



        // Save draft and update redirect_to on edit question links
        if (list) {
            list.addEventListener('click', (e) => {
                const editLink = e.target.closest('a[title="Edit question"]');
                if (editLink) {
                    e.preventDefault();
                    saveExamDraft();
                    
                    // Get current question IDs from the DOM
                    const qIds = Array.from(document.querySelectorAll('input[name="question_ids[]"]')).map(input => input.value);
                    const redirectUrl = new URL(window.location.href);
                    redirectUrl.searchParams.delete('question_ids[]'); // Clear existing
                    qIds.forEach(id => {
                        redirectUrl.searchParams.append('question_ids[]', id);
                    });
                    
                    const targetUrl = new URL(editLink.getAttribute('href'), window.location.origin);
                    targetUrl.searchParams.set('redirect_to', redirectUrl.toString());
                    
                    window.location.href = targetUrl.toString();
                }
            });
        }

        // Submit validation to prevent publishing with empty title or no questions
        const form = document.getElementById('exam-builder-form');
        if (form) {
            form.addEventListener('submit', function (e) {
                const submitter = e.submitter;
                if (submitter && submitter.value === 'publish') {
                    const titleInput = form.querySelector('input[name="title"]');
                    const titleError = document.getElementById('title-error');
                    if (titleInput && !titleInput.value.trim()) {
                        e.preventDefault();
                        if (titleError) {
                            titleError.style.display = 'block';
                        }
                        titleInput.focus();
                    } else {
                        if (titleError) {
                            titleError.style.display = 'none';
                        }

                        // Check if there are questions
                        const questionCount = form.querySelectorAll('input[name="question_ids[]"]').length;
                        if (questionCount === 0) {
                            e.preventDefault();
                            document.getElementById('noQuestionsModal').classList.add('is-open');
                        }
                    }
                }
            });
        }
    });
</script>
@endpush

@push('modals')
<div class="modal-backdrop" id="noQuestionsModal">
    <div class="modal">
        <div class="modal__head">
            <h3 style="font-size:18px; color: var(--ink-900);">Questions Required</h3>
            <button type="button" class="modal__close" onclick="document.getElementById('noQuestionsModal').classList.remove('is-open')">✕</button>
        </div>
        <p class="text-sm text-muted mb-20" style="margin-top:8px;">You cannot publish an exam if there are no questions added. Please add or select at least one question first.</p>
        <div class="form-actions" style="margin-top:0; padding-top:16px;">
            <button type="button" class="btn btn-primary" onclick="document.getElementById('noQuestionsModal').classList.remove('is-open')">Okay</button>
        </div>
    </div>
</div>
@endpush
