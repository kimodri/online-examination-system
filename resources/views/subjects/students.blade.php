{{-- resources/views/subjects/students.blade.php
     Suggested route: GET /subjects/{subject}/students  ->  subject.viewEnrolledStudents
     Expected data:
       - $subject    The subject (id, name)
       - $students   Collection (name, email, exams_taken, exams_total, missing_exams, overall_avg)
--}}
@extends('layouts.faculty')

@section('title', 'Enrolled Students')

@section('content')
    @php $subjectId = $subject->id ?? 1; @endphp

    <div class="breadcrumb">
        <a href="{{ route('subject.viewAllSubjects') }}">Classes</a> &gt;
        <a href="{{ route('subject.viewSubject', $subjectId) }}">{{ $subject->name ?? 'Advanced Algorithms' }}</a> &gt;
        <span class="breadcrumb__current">Enrolled Students</span>
    </div>

    <div class="page-head">
        <h1>Enrolled Students</h1>
        <div class="flex gap-10">
            <button type="button" class="btn btn-outline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export List
            </button>
            <button type="button" class="btn btn-primary" onclick="document.getElementById('enrollModal').classList.add('is-open')">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                Enroll Student
            </button>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table students-table" style="margin:0 4px;">
                <thead>
                    <tr><th style="padding-left:14px; padding-top:14px">Student Name</th><th>Exams Taken</th><th>Missing Exams</th><th>Overall Avg</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse(($students ?? []) as $student)
                        <tr>
                            <td style="padding-left:14px;">
                                <div class="row-avatar">
                                    <div class="avatar">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
                                    <div><div class="cell-title">{{ $student->name }}</div><div class="cell-sub">{{ $student->email }}</div></div>
                                </div>
                            </td>
                            <td>{{ $student->exams_taken }}/{{ $student->exams_total }}</td>
                            <td class="{{ ($student->missing_exams ?? 0) > 0 ? 'cell-strong-warn' : '' }}">{{ $student->missing_exams ?? 0 }}</td>
                            <td><span class="badge {{ ($student->overall_avg ?? 0) >= 85 ? 'badge--active' : (($student->overall_avg ?? 0) >= 75 ? 'badge--draft' : 'badge--fail') }}">{{ $student->overall_avg }}%</span></td>
                            <td>
                                <form method="POST" action="{{ route('subject.deleteStudent', [$subjectId, $student->id]) }}" onsubmit="return confirm('Are you sure you want to unenroll this student?');" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="icon-action" title="Unenroll" style="border-color:#f1c3c1;color:#c0463f;background:transparent;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;padding:4px;border-radius:4px;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                             <td colspan="5" style="text-align:center;padding:24px;color:var(--ink-500);">No students enrolled in this class yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="text-align:center;padding:16px;border-top:1px solid var(--line-soft);">
            <a href="{{ route('subject.viewAllSubjects') }}" class="text-sm fw-700" style="color:var(--teal-700);">Back to Classes</a>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .students-table th,
    .students-table td { padding-top: 14px; padding-bottom: 14px; }
</style>
@endpush

@push('modals')
<div class="modal-backdrop" id="enrollModal">
    <div class="modal">
        <div class="modal__head">
            <h3 style="font-size:18px;">Enroll a Student</h3>
            <button type="button" class="modal__close" onclick="document.getElementById('enrollModal').classList.remove('is-open')">✕</button>
        </div>
        <p class="text-sm text-muted mb-16">Invite a student by email, or simply share your class code so they can join themselves.</p>
        <form method="POST" action="{{ route('subject.viewEnrolledStudents', $subjectId) }}">
            @csrf
            <div class="field">
                <label for="studentEmail">Student Email</label>
                <input type="email" id="studentEmail" name="email" placeholder="student@university.edu" required>
            </div>
            <div class="form-actions">
                <button type="button" class="btn btn-ghost" onclick="document.getElementById('enrollModal').classList.remove('is-open')">Cancel</button>
                <button type="submit" class="btn btn-primary">Send Invite</button>
            </div>
        </form>
    </div>
</div>
@endpush
