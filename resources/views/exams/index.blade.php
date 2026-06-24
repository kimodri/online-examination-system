{{-- resources/views/exams/index.blade.php
     Suggested route: GET /exams  ->  exam.viewAllExams  (ExamController@viewAllExams)
     No wireframe was provided for this screen; styled to match the rest of the portal.
     Expected data:
       - $exams   Collection across all of the teacher's subjects (title, subject, datetime, question_count, status)
--}}
@extends('layouts.faculty')

@section('title', 'All Exams')

@section('content')
    <div class="page-head">
        <div>
            <h1>All Exams</h1>
            <p class="page-head__subtitle">Every exam across your classes, in one place.</p>
        </div>
        @if(($subjects ?? [])->isNotEmpty())
            <div class="flex gap-8 items-center">
                <select id="exam-subject-picker" style="height:38px;padding:0 12px;border:1px solid var(--line-soft);border-radius:8px;background:var(--surface-1);color:var(--ink-900);font-size:14px;">
                    <option value="" data-url="">All Classes</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->name }}" data-url="{{ route('exam.viewCreateExam', $subject->id) }}">{{ $subject->name }}</option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-primary" onclick="createExamWithSubject()">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Create New Exam
                </button>
            </div>
        @else
            <a href="{{ route('subject.viewAllSubjects') }}" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Create New Exam
            </a>
        @endif
    </div>

    <div class="card card-pad">
        <div class="flex items-center justify-between mb-16" style="flex-wrap:wrap;gap:12px;">
            <div class="tabbar">
                <button type="button" class="is-active" data-filter="all">All</button>
                <button type="button" data-filter="active">Active</button>
                <button type="button" data-filter="scheduled">Scheduled</button>
                <button type="button" data-filter="draft">Drafts</button>
                <button type="button" data-filter="closed">Closed</button>
            </div>
            <input type="text" placeholder="Search exams..." style="max-width:220px;">
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Exam Title</th><th>Class</th><th>Date</th><th>Questions</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse(($exams ?? []) as $exam)
                        <tr data-status="{{ $exam->display_status }}" data-class="{{ $exam->subject_name }}">
                            <td><a href="{{ route('exam.viewPreviewExam', $exam->id) }}" class="cell-title">{{ $exam->title }}</a></td>
                            <td>{{ $exam->subject_name }}</td>
                            <td>{{ $exam->datetime }}</td>
                            <td>{{ $exam->question_count }} Questions</td>
                            <td><span class="badge badge--{{ $exam->display_status }}"><span class="dot"></span>{{ ucfirst($exam->display_status) }}</span></td>
                            <td>
                                <div class="flex gap-8">
                                    <a href="{{ route('exam.viewEditExam', $exam->id) }}" class="icon-action" title="Edit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></a>
                                    <a href="{{ route('exam.viewExamResults', $exam->id) }}" class="icon-action" title="Results"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M7 13l4-4 3 3 5-6"/></svg></a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:24px;color:var(--ink-500);">No exams created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function applyFilters() {
        const statusFilter = document.querySelector('.tabbar .is-active')?.dataset.filter ?? 'all';
        const classFilter  = document.getElementById('exam-subject-picker')?.value ?? '';
        document.querySelectorAll('tbody tr[data-status]').forEach(row => {
            const statusMatch = statusFilter === 'all' || row.dataset.status === statusFilter;
            const classMatch  = !classFilter || row.dataset.class === classFilter;
            row.style.display = (statusMatch && classMatch) ? '' : 'none';
        });
    }

    function createExamWithSubject() {
        const select = document.getElementById('exam-subject-picker');
        const url = select.options[select.selectedIndex]?.dataset.url;
        if (url) {
            window.location = url;
        } else {
            document.getElementById('warningModal').classList.add('is-open');
        }
    }

    document.querySelectorAll('.tabbar [data-filter]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tabbar [data-filter]').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            applyFilters();
        });
    });

    document.getElementById('exam-subject-picker')?.addEventListener('change', applyFilters);
</script>
@endpush

@push('modals')
<div class="modal-backdrop" id="warningModal">
    <div class="modal">
        <div class="modal__head">
            <h3 style="font-size:18px; color: var(--ink-900);">Subject Required</h3>
            <button type="button" class="modal__close" onclick="document.getElementById('warningModal').classList.remove('is-open')">✕</button>
        </div>
        <p class="text-sm text-muted mb-20" style="margin-top:8px;">Please select a subject first in the dropdown to create a new exam.</p>
        <div class="form-actions" style="margin-top:0; padding-top:16px;">
            <button type="button" class="btn btn-primary" onclick="document.getElementById('warningModal').classList.remove('is-open')">Okay</button>
        </div>
    </div>
</div>
@endpush
