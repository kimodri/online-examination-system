{{-- resources/views/questions/create.blade.php
     Route: GET /subjects/{subject}/questions/create  ->  question.viewCreateQuestion
     Submits to: POST /subjects/{subject}/questions    ->  question.submitCreateQuestion
     Fields per spec: Question, Choices A-D, Correct Answer.
     Can be rendered as a full page (as below) or lifted into a modal from the Exam
     Builder / Question Bank — markup is self-contained so either works.
--}}
@extends('layouts.faculty')

@section('title', 'Add Question')

@section('content')
    @php $subjectId = $subject->id ?? 1; @endphp

    <div class="breadcrumb">
        <a href="{{ route('subject.viewSubject', $subjectId) }}">{{ $subject->name ?? 'Advanced Algorithm' }}</a> &gt;
        <a href="{{ route('question.viewQuestionBank', $subjectId) }}">Question Bank</a> &gt;
        <span class="breadcrumb__current">Add Question</span>
    </div>

    <div class="page-head">
        <div>
            <h1>Add New Question</h1>
            <p class="page-head__subtitle">This question is saved to the class's bank and can be reused across exams.</p>
        </div>
    </div>

    <div class="card card-pad" style="max-width:720px;">
        <form method="POST" action="{{ route('question.submitCreateQuestion', $subjectId) }}">
            @csrf

            <div class="field">
                <label for="prompt">Question</label>
                <textarea id="prompt" name="prompt" rows="3" placeholder="e.g., What is the average-case time complexity of the Merge Sort algorithm?" required>{{ old('prompt') }}</textarea>
            </div>

            <div class="field">
                <label>Choices</label>
                <div class="flex-col gap-10">
                    @foreach(['A', 'B', 'C', 'D'] as $letter)
                        <div class="choice-option" style="cursor:default;">
                            <span class="letter">{{ $letter }}</span>
                            <input type="text" name="choices[{{ $letter }}]" placeholder="Choice {{ $letter }}" value="{{ old('choices.'.$letter) }}"
                                   style="border:none;padding:0;box-shadow:none;flex:1;" required>
                            <label class="flex items-center gap-6 text-xs text-faint" style="cursor:pointer;white-space:nowrap;">
                                <input type="radio" name="correct_choice" value="{{ $letter }}" {{ old('correct_choice') === $letter ? 'checked' : '' }} required>
                                Correct
                            </label>
                        </div>
                    @endforeach
                </div>
                <p class="hint mt-8">Select the radio button next to the correct answer.</p>
            </div>

            <div class="form-actions">
                <a href="{{ route('question.viewQuestionBank', $subjectId) }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Question</button>
            </div>
        </form>
    </div>
@endsection
