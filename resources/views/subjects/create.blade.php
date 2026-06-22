{{-- resources/views/subjects/create.blade.php
     Route: GET /subjects/create  ->  subject.viewCreateSubject
            GET /subjects/{subject}/edit -> subject.viewEditSubject
     Submits to: POST /subjects   ->  subject.submitCreateSubject
                 POST /subjects/{subject}/edit -> subject.submitEditSubject
--}}
@extends('layouts.faculty')

@section('title', isset($subject) ? 'Edit Class' : 'Create New Class')

@section('content')
    @if(session('alert'))
        @push('modals')
        <div class="modal-backdrop is-open" id="duplicateClassModal">
            <div class="modal">
                <div class="modal__head">
                    <h3 style="font-size:18px; color: var(--ink-900);">Duplicate Class Name</h3>
                    <button type="button" class="modal__close" onclick="document.getElementById('duplicateClassModal').classList.remove('is-open')">✕</button>
                </div>
                <p class="text-sm text-muted mb-20" style="margin-top:8px;">{{ session('alert') }}</p>
                <div class="form-actions" style="margin-top:0; padding-top:16px;">
                    <button type="button" class="btn btn-primary" onclick="document.getElementById('duplicateClassModal').classList.remove('is-open')">Okay</button>
                </div>
            </div>
        </div>
        @endpush
    @endif

    <div class="breadcrumb">
        <a href="{{ route('subject.viewAllSubjects') }}">Classes</a> &gt; <span class="breadcrumb__current">{{ isset($subject) ? 'Edit Class' : 'Create New Class' }}</span>
    </div>

    <div class="page-head">
        <div>
            <h1>{{ isset($subject) ? 'Edit Class' : 'Create New Class' }}</h1>
            <p class="page-head__subtitle">{{ isset($subject) ? 'Update the details for this class.' : 'Define a new class and its details for the semester.' }}</p>
        </div>
    </div>

    <div class="card card-pad" style="max-width:900px; width: 100%;">
        <form method="POST" action="{{ isset($subject) ? route('subject.submitEditSubject', $subject->id) : route('subject.submitCreateSubject') }}">
            @csrf

            <div class="field">
                <label for="name">Class Name</label>
                <input type="text" id="name" name="name" placeholder="e.g., Intro to Computer Science" value="{{ old('name', $subject->name ?? '') }}" required>
                @error('name') <span class="text-xs" style="color:#c0463f;">{{ $message }}</span> @enderror
            </div>

            <div class="field">
                <label for="description">Class Description</label>
                <textarea id="description" name="description" maxlength="1000" placeholder="Provide a detailed overview of the class's curriculum, objectives, and prerequisites...">{{ old('description', $subject->description ?? '') }}</textarea>
                <div class="char-count"><span id="charCount">0</span> / 1000 characters</div>
                @error('description') <span class="text-xs" style="color:#c0463f;">{{ $message }}</span> @enderror
            </div>

            <div class="callout mb-16">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <div>
                    <strong>Academic Integrity Check</strong>
                    Ensure all details align with the university syllabus before finalizing.
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ isset($subject) ? route('subject.viewSubject', $subject->id) : route('subject.viewAllSubjects') }}" class="btn btn-ghost">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    {{ isset($subject) ? 'Save Changes' : 'Create Class' }}
                    @if(isset($subject))
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    @endif
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const desc = document.getElementById('description');
    const count = document.getElementById('charCount');
    if (desc && count) {
        const update = () => { count.textContent = desc.value.length; };
        desc.addEventListener('input', update);
        update();
    }
</script>
@endpush
