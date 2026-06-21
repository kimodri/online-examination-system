{{-- resources/views/dashboard/creator.blade.php
     Route: GET /creator/dashboard  ->  creator.dashboard
     Expected data from DashboardController@creatorDashboard:
       - $subjects        Collection of the teacher's subjects (name, code, student_count, access_code)
       - $ongoingExam     (optional) the single most relevant in-progress exam to spotlight
       - $recentExams     Collection of recent exams across subjects (title, subject, question_count, status, meta)
--}}
@extends('layouts.faculty')

@section('title', 'Home')

@section('content')
    <div class="page-head">
        <div>
            <h1>Hello, Teacher {{ auth()->user()->name ?? '[FirstName of the User]' }}!</h1>
            <p class="page-head__subtitle">Oversee your classes and exams.</p>
        </div>
        <button type="button" class="btn btn-outline">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export All
        </button>
    </div>

    <div class="grid mb-24" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
        @forelse(($subjects ?? []) as $subject)
            <a href="{{ route('subject.viewSubject', $subject->id) }}" class="subject-card" style="display:flex;">
                <div class="subject-card__banner {{ $loop->even ? 'alt' : '' }}">
                    <span class="chip">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        {{ $subject->enrolled_count ?? 0 }} Students
                    </span>
                </div>
                <div class="subject-card__body">
                    <div class="subject-card__title">{{ $subject->name ?? 'Untitled Class' }}</div>
                    <div class="subject-card__access">
                        <div>
                            <span class="label">Class Access Code</span>
                            <span class="code">{{ $subject->class_code ?? '------' }}</span>
                        </div>
                        <button type="button" class="copy-btn" title="Copy code" data-code="{{ $subject->class_code ?? '' }}" onclick="event.preventDefault();copyClassCode(this)">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                        </button>
                    </div>
                </div>
            </a>
        @empty
        @endforelse

        <a href="{{ route('subject.viewCreateSubject') }}" class="subject-card--new">
            <div class="plus-circle">+</div>
            <strong>New Class</strong>
            <p>Start a new classroom and invite students with a code.</p>
        </a>
    </div>

    <div class="card card-pad">
        @if($ongoingExam)
            <div class="flex items-center justify-between mb-16" style="flex-wrap:wrap;gap:10px; border-bottom: 1px solid var(--line-soft); padding-bottom: 16px;">
                <div class="flex items-center gap-12">
                    <div class="stat-tile__icon" style="background:var(--teal-700);color:#fff;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </div>
                    <div>
                        <p class="fw-700" style="font-size:15px;">{{ $ongoingExam->title }}</p>
                        <p class="text-faint text-xs">
                            <span class="fw-700" style="color:var(--ink-500);">On-going:</span>
                            {{ $ongoingExam->starts_at_formatted }} - {{ $ongoingExam->ends_at_formatted }}
                        </p>
                    </div>
                </div>
                <span class="pill-timer">{{ $ongoingExam->time_left }}</span>
            </div>
        @else
            <div class="flex items-center justify-between mb-16" style="flex-wrap:wrap;gap:10px; border-bottom: 1px solid var(--line-soft); padding-bottom: 16px;">
                <div class="flex items-center gap-12">
                    <div class="stat-tile__icon" style="background:var(--gray-bg);color:var(--gray-fg);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </div>
                    <div>
                        <p class="fw-700" style="font-size:15px; color: var(--ink-700);">No Ongoing Exams</p>
                        <p class="text-faint text-xs">There are currently no active exams for your classes.</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Exam Name</th><th>Start Date/Time</th><th>End Date/Time</th><th>Questions</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @forelse(($recentExams ?? []) as $exam)
                        <tr>
                            <td>
                                <a href="{{ route('exam.viewPreviewExam', $exam->id) }}" class="cell-title">{{ $exam->title }}</a>
                                <div class="cell-sub"><span style="font-weight:600;color:var(--teal-700);">{{ $exam->subject_name }}</span></div>
                            </td>
                            <td>{{ $exam->starts_at_formatted }}</td>
                            <td>{{ $exam->ends_at_formatted }}</td>
                            <td>{{ $exam->question_count }} Qs</td>
                            <td>
                                <span class="badge badge--{{ $exam->display_status }}"><span class="dot"></span>{{ ucfirst($exam->display_status) }}</span>
                            </td>
                            <td>
                                <div class="flex gap-8">
                                    <a href="{{ route('exam.viewEditExam', $exam->id) }}" class="icon-action" title="Edit">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <a href="{{ route('exam.viewExamResults', $exam->id) }}" class="icon-action" title="Results">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M7 13l4-4 3 3 5-6"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('exam.submitDeleteExam', $exam->id) }}" onsubmit="return confirm('Are you sure you want to delete this exam?');" style="margin:0;display:inline-block;">
                                        @csrf
                                        <button type="submit" class="icon-action" title="Delete" style="border-color:#f1c3c1;color:#c0463f;background:transparent;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;padding:4px;border-radius:4px;">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px;"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 32px; color: var(--ink-500);">
                                No exams created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{-- Toast notification --}}
    <div id="copy-toast" style="
        position:fixed;bottom:28px;left:50%;transform:translateX(-50%) translateY(16px);
        background:#1a1a1a;color:#fff;padding:10px 22px;border-radius:8px;
        font-size:14px;font-weight:500;letter-spacing:.01em;
        box-shadow:0 4px 16px rgba(0,0,0,.22);
        opacity:0;pointer-events:none;transition:opacity .2s ease,transform .2s ease;
        z-index:9999;white-space:nowrap;">
        Class Code Copied
    </div>
@endsection

@push('scripts')
<script>
    function copyClassCode(btn) {
        const code = btn.dataset.code;
        if (!code) return;
        navigator.clipboard.writeText(code).then(() => {
            const toast = document.getElementById('copy-toast');
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(-50%) translateY(0)';
            clearTimeout(toast._timer);
            toast._timer = setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(-50%) translateY(16px)';
            }, 2000);
        });
    }
</script>
@endpush
