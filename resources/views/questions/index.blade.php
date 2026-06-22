@extends('layouts.faculty')
@section('title', 'Question Bank')
@section('content')
    @php
        $subjectId = $subject->id ?? 1;
        $subjectName = $subject->name ?? 'Advanced Algorithm';
        $examId = request('exam');
    @endphp

    <div class="breadcrumb">
        <a href="{{ route('subject.viewSubject', $subjectId) }}">{{ $subjectName }}</a> &gt; <span class="breadcrumb__current">Question Bank</span>
    </div>

    <div class="page-head">
        <div>
            <h1>{{ $examId ? 'Select Exam Questions' : 'Question Bank' }}</h1>
        </div>

    </div>



    <div id="manual-selection-container">
        <div class="flex items-center justify-between mb-16" style="flex-wrap:wrap;gap:10px;">
            <a href="{{ route('question.viewCreateQuestion', $subjectId) }}{{ request()->has('exam') ? '?redirect_to=' . urlencode(request()->fullUrl()) : '' }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add New Question
            </a>
            <span class="text-xs text-faint">Showing 1-{{ min(12, ($questions->count() ?? 12)) }} of {{ $questions->total() ?? 148 }} questions</span>
        </div>

        <div class="grid" style="grid-template-columns:repeat(auto-fill, minmax(260px, 1fr));">
            @forelse(($questions ?? []) as $question)
                <div class="bank-tile">
                    <div class="bank-tile__top">
                        @if($examId)
                            <label class="flex items-center gap-8" style="cursor:pointer;">
                                <input type="checkbox" name="selected_questions[]" value="{{ $question->id }}" {{ in_array($question->id, $selectedIds ?? []) ? 'checked' : '' }}>
                            </label>
                        @else
                            <div></div>
                        @endif
                        <div class="flex gap-6">
                            <a href="{{ route('question.viewEditQuestion', $question->id) }}" class="icon-action" title="Edit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('question.submitDeleteQuestion', $question->id) }}" onsubmit="return confirm('Delete this question?');">
                                @csrf
                                <button type="submit" class="icon-action" title="Delete" style="border-color:#f1c3c1;color:#c0463f;background:transparent;cursor:pointer;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    <p class="bank-tile__q">{{ $question->prompt }}</p>
                    <div class="flex-col gap-8">
                        @foreach(($question->choices ?? []) as $letter => $choice)
                            <div class="bank-tile__choice"><span class="letter">{{ $letter }}</span>{{ $choice }}</div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; padding: 48px 24px; color: var(--ink-500);">
                    No questions in the bank for this class yet.
                </div>
            @endforelse
        </div>

        @if(!$questions->isEmpty())
        <div class="flex justify-between items-center mt-20 mb-20">
            <button type="button" class="btn btn-ghost">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="6 9 12 15 18 9"/></svg>
                Load More Questions
            </button>
        </div>
        @endif
    </div>

    @if($examId)
        <div class="card card-pad flex items-center justify-between" style="position:sticky;bottom:16px;flex-wrap:wrap;gap:12px;">
            <div>
                <p class="text-xs text-faint" style="letter-spacing:.04em;text-transform:uppercase;font-weight:700;">Selection Progress</p>
                <p class="fw-700" style="font-size:18px;"><span id="selectedCount">0</span> Questions selected</p>
            </div>
            <div class="flex gap-10">
                @if($examId !== 'new')
                    <a href="{{ route('exam.viewPreviewExam', $examId) }}" class="btn btn-dark" id="previewExamBtn">Preview Exam</a>
                @endif
                <a href="#" class="btn btn-primary" id="finalizeSelectionBtn">Finalize Selection &rarr;</a>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    const checkboxes = document.querySelectorAll('input[name="selected_questions[]"]');
    const counter = document.getElementById('selectedCount');
    const finalizeBtn = document.getElementById('finalizeSelectionBtn');
    const previewBtn = document.getElementById('previewExamBtn');

    const examId = "{{ $examId }}";
    const subjectId = "{{ $subjectId }}";

    function refreshCount() {
        if (!counter) return;
        const checked = Array.from(document.querySelectorAll('input[name="selected_questions[]"]:checked')).map(cb => cb.value);
        counter.textContent = checked.length;

        // Build query string
        let queryParams = new URLSearchParams();
        checked.forEach(id => {
            queryParams.append('question_ids[]', id);
        });

        // Copy form fields from URL to queryParams
        const urlParams = new URLSearchParams(window.location.search);
        const formFields = ['title', 'starts_date', 'starts_time', 'ends_date', 'ends_time', 'duration', 'instructions'];
        formFields.forEach(field => {
            if (urlParams.has(field)) {
                queryParams.set(field, urlParams.get(field));
            }
        });

        let finalizeUrl = '';
        if (examId === 'new') {
            finalizeUrl = `/subjects/${subjectId}/exams/create?` + queryParams.toString();
        } else {
            finalizeUrl = `/exams/${examId}/edit?` + queryParams.toString();
            if (previewBtn) {
                previewBtn.href = `/exams/${examId}/preview`;
            }
        }
        if (finalizeBtn) {
            finalizeBtn.href = finalizeUrl;
        }
    }
    checkboxes.forEach(cb => cb.addEventListener('change', refreshCount));
    refreshCount();


</script>
@endpush
