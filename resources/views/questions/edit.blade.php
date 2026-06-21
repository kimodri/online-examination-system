{{-- resources/views/questions/edit.blade.php
     Route: GET /questions/{question}/edit  ->  question.viewEditQuestion
     Submits to: POST /questions/{question}  ->  question.submitEditQuestion
     Same UI as questions/create.blade.php, pre-filled with the question's existing data.
     Expected data:
       - $question   (id, subject_id, prompt, choices{A:..,B:..,C:..,D:..}, correct_choice)
--}}
@extends('layouts.faculty')

@section('title', 'Edit Question')

@section('content')
    @php $subjectId = $question->subject_id ?? 1; @endphp

    <div class="breadcrumb">
        <a href="{{ route('subject.viewSubject', $subjectId) }}">{{ $question->subject_name ?? 'Advanced Algorithm' }}</a> &gt;
        <a href="{{ route('question.viewQuestionBank', $subjectId) }}">Question Bank</a> &gt;
        <span class="breadcrumb__current">Edit Question</span>
    </div>

    <div class="page-head">
        <div>
            <h1>Edit Question</h1>
            <p class="page-head__subtitle">Changes apply everywhere this question is used.</p>
        </div>
    </div>

    <div class="card card-pad" style="max-width:720px;">
        {{-- Note: the delete action below is a separate <form> rendered outside this one,
             since HTML does not allow forms to be nested. Its button stays visually
             grouped with Cancel/Save via the .form-actions.split wrapper. --}}
        <form id="editQuestionForm" method="POST" action="{{ route('question.submitEditQuestion', $question->id ?? 1) }}">
            @csrf

            <div class="field">
                <label for="prompt">Question</label>
                <textarea id="prompt" name="prompt" rows="3" required>{{ old('prompt', $question->prompt ?? 'What is the average-case time complexity of the Merge Sort algorithm?') }}</textarea>
            </div>

            <div class="field" style="margin-bottom:0;">
                <label>Choices</label>
                <div class="flex-col gap-10">
                    @php
                        $existingChoices = $question->choices ?? ['A' => 'O(n log n)', 'B' => 'O(n²)', 'C' => 'O(log n)', 'D' => 'O(n)'];
                        $existingCorrect = $question->correct_choice ?? 'B';
                    @endphp
                    @foreach(['A', 'B', 'C', 'D'] as $letter)
                        <div class="choice-option" style="cursor:default;">
                            <span class="letter">{{ $letter }}</span>
                            <input type="text" name="choices[{{ $letter }}]" value="{{ old('choices.'.$letter, $existingChoices[$letter] ?? '') }}"
                                   style="border:none;padding:0;box-shadow:none;flex:1;" required>
                            <label class="flex items-center gap-6 text-xs text-faint" style="cursor:pointer;white-space:nowrap;">
                                <input type="radio" name="correct_choice" value="{{ $letter }}" {{ old('correct_choice', $existingCorrect) === $letter ? 'checked' : '' }} required>
                                Correct
                            </label>
                        </div>
                    @endforeach
                </div>
                <p class="hint mt-8">Select the radio button next to the correct answer.</p>
            </div>
        </form>

        <div class="form-actions split">
            <form method="POST" action="{{ route('question.submitDeleteQuestion', $question->id ?? 1) }}" onsubmit="return confirm('Delete this question? This cannot be undone.');">
                @csrf
                <button type="submit" class="btn btn-danger">Delete Question</button>
            </form>
            <div class="flex gap-10">
                <a href="{{ route('question.viewQuestionBank', $subjectId) }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" form="editQuestionForm" class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </div>
@endsection
