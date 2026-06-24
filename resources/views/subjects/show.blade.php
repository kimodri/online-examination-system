@extends('layouts.faculty')
@push('styles')
    <style>
        .fab-create-exam {
            position: fixed;
            bottom: 32px;
            right: 32px;
            height: 48px;
            padding: 0 22px 0 16px;
            border-radius: 999px;
            background-color: var(--teal-700);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: var(--shadow-pop);
            z-index: 999;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
            letter-spacing: 0.01em;
            transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        .fab-create-exam:hover {
            background-color: var(--teal-800);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(11, 104, 118, 0.35);
            color: #ffffff;
        }
        .fab-create-exam:active {
            transform: translateY(0);
        }
        .fab-create-exam svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }
    </style>
@endpush

@section('title', $subject->name ?? 'Class')
@section('content')
    @php
        $subjectId = $subject->id ?? 1;
        $subjectName = $subject->name ?? 'Advanced Algorithms';
    @endphp
    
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

    <div class="breadcrumb">
        <a href="{{ route('subject.viewAllSubjects') }}">Classes</a> &gt; <span class="breadcrumb__current">{{ $subjectName }}</span>
    </div>

    <div class="page-head">
        <div>
            <h1>{{ $subjectName }}</h1>
            <p class="page-head__subtitle" style="max-width:560px;">
                {{ $subject->description ?? 'A comprehensive study of graph theory, dynamic programming, and complexity analysis for high-performance computing architectures.' }}
            </p>
        </div>
        <div class="flex items-center gap-10">
            <div class="access-code-box">
                <div><span class="label">Class Code: </span><span class="code">{{ $subject->class_code ?? 'XJ29KP' }}</span></div>
                <button type="button" class="copy-btn" title="Copy code" data-code="{{ $subject->class_code ?? '' }}" onclick="event.preventDefault();copyClassCode(this)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                </button>
            </div>
            <a href="{{ route('subject.viewEditSubject', $subjectId) }}" class="btn btn-ghost">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit Class
            </a>
        </div>
    </div>

    <div class="stat-row mb-24">
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12h6"/><path d="M9 16h6"/><path d="M9 8h1"/><rect x="4" y="3" width="16" height="18" rx="2"/></svg></div>
            <div><div class="stat-tile__value">{{ $stats['question_count'] ?? 121 }}</div><div class="stat-tile__label">Questions in the Bank</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
            <div><div class="stat-tile__value">{{ $stats['exam_count'] ?? 8 }}</div><div class="stat-tile__label">Total Exams</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            <div><div class="stat-tile__value">{{ $stats['student_count'] ?? 24 }}</div><div class="stat-tile__label">Total Students</div></div>
        </div>
    </div>

    <div class="section-tabs" id="subjectTabs">
        <a href="#" data-tab="questionbank" class="is-active">Question Bank</a>
        <a href="#" data-tab="exams" class="">Exams</a>
        <a href="#" data-tab="results" class="">Results</a>
        <a href="#" data-tab="students" class="">Students</a>
    </div>

    {{-- Exams tab --}}
    <section data-panel="exams" style="display:none;">
        <div class="card card-pad">
            <div class="flex items-center justify-between mb-16" style="flex-wrap:wrap;gap:12px;">
                <h3 style="font-size:17px;">Exam Management</h3>
                <div class="tabbar">
                    <button type="button" class="is-active" data-filter="all">All</button>
                    <button type="button" data-filter="active">Active</button>
                    <button type="button" data-filter="scheduled">Scheduled</button>
                    <button type="button" data-filter="closed">Closed</button>
                    <button type="button" data-filter="draft">Drafts</button>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Exam Title</th><th>Date</th><th>Questions</th><th>Status</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse(($exams ?? []) as $exam)
                            <tr data-status="{{ $exam->display_status }}">
                                <td><a href="{{ route('exam.viewPreviewExam', $exam->id) }}" class="cell-title">{{ $exam->title }}</a><div class="cell-sub">{{ $exam->meta }}</div></td>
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
                            <tr data-status="active">
                                <td colspan="5" style="text-align:center;padding:24px;color:var(--ink-500);">No exams created for this class yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>


    </section>

    {{-- Question Bank tab --}}
    <section data-panel="questionbank">
        <div class="card card-pad">
            <div class="flex items-center justify-between mb-16">
                <div>
                    <h3 style="font-size:17px;">Question Bank</h3>
                    <p class="text-faint text-sm">{{ $stats['question_count'] ?? 121 }} questions saved for {{ $subjectName }}.</p>
                </div>
                <a href="{{ route('question.viewQuestionBank', $subjectId) }}" class="btn btn-outline">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12h6"/><path d="M9 16h6"/><path d="M9 8h1"/><rect x="4" y="3" width="16" height="18" rx="2"/></svg>
                    Question Bank
                </a>
            </div>
            <div class="question-grid">
                @forelse(($questions ?? []) as $q)
                    <div class="bank-tile">
                        <div class="flex justify-between items-start mb-8" style="gap:12px;">
                            <p class="bank-tile__q" style="margin:0;flex:1;">{{ $q->prompt }}</p>
                            <div class="flex gap-6">
                                <a href="{{ route('question.viewEditQuestion', $q->id) }}" class="icon-action" title="Edit">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('question.submitDeleteQuestion', $q->id) }}" onsubmit="return confirm('Delete this question?');" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="icon-action" title="Delete" style="border-color:#f1c3c1;color:#c0463f;background:transparent;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;padding:4px;border-radius:4px;">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 24px; color: var(--ink-500);">
                        No questions in the bank for this class yet.
                    </div>
                @endforelse
            </div>
        </div>

    </section>

    {{-- Results tab --}}
    <section data-panel="results" style="display:none;">
        <div class="card card-pad">
            <h3 class="mb-16" style="font-size:17px;">Results by Exam</h3>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Exam Title</th><th>Status</th><th>Average Score</th><th></th></tr></thead>
                    <tbody>
                        @forelse(($exams ?? []) as $exam)
                            <tr>
                                <td class="cell-title">{{ $exam->title }}</td>
                                <td><span class="badge badge--{{ $exam->display_status }}"><span class="dot"></span>{{ ucfirst($exam->display_status) }}</span></td>
                                <td>{{ $exam->average_score ?? '—' }}</td>
                                <td><a href="{{ route('exam.viewExamResults', $exam->id) }}" class="btn btn-outline btn-sm">View Results</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 24px; color: var(--ink-500);">
                                    No exams have been created for this class yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Students tab --}}
    <section data-panel="students" style="display:none;">
        <div class="card card-pad">
            <div class="flex items-center justify-between mb-16">
                <div>
                    <h3 style="font-size:17px;">Enrolled Students</h3>
                    <p class="text-faint text-sm">{{ $stats['student_count'] ?? 0 }} students currently enrolled in this class.</p>
                </div>
                <a href="{{ route('subject.students.export', $subjectId) }}" class="btn btn-outline">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Export List
                </a>
            </div>

            <div class="table-wrap">
                <table class="data-table students-table" style="margin:0 4px;">
                    <thead>
                        <tr><th style="padding-left:14px; padding-top:14px">Student Name</th><th>Exams Taken</th><th>Missing Exams</th><th>Performance</th><th>Actions</th></tr>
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
        </div>
    </section>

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

    {{-- Floating Action Button to Create Exam --}}
    <a href="{{ route('exam.viewCreateExam', $subjectId) }}" class="fab-create-exam">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Create New Exam
    </a>
@endsection

@push('scripts')
<script>
    function copyTextToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        } else {
            // Fallback for non-HTTPS / HTTP
            const textArea = document.createElement("textarea");
            textArea.value = text;
            textArea.style.position = "fixed";
            textArea.style.left = "-999999px";
            textArea.style.top = "-999999px";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            return new Promise((res, rej) => {
                document.execCommand('copy') ? res() : rej();
                textArea.remove();
            });
        }
    }

    function copyClassCode(btn) {
        const code = btn.dataset.code;
        if (!code) return;
        copyTextToClipboard(code).then(() => {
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

    // Tab switching
    document.querySelectorAll('#subjectTabs a').forEach(tab => {
        tab.addEventListener('click', e => {
            e.preventDefault();
            document.querySelectorAll('#subjectTabs a').forEach(t => t.classList.remove('is-active'));
            tab.classList.add('is-active');
            const target = tab.dataset.tab;
            document.querySelectorAll('[data-panel]').forEach(p => {
                p.style.display = (p.dataset.panel === target) ? '' : 'none';
            });
        });
    });

    // Exam status filter chips
    document.querySelectorAll('.tabbar [data-filter]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tabbar [data-filter]').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            const filter = btn.dataset.filter;
            document.querySelectorAll('[data-panel="exams"] tbody tr').forEach(row => {
                row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
            });
        });
    });
</script>
@endpush

