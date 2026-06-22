{{-- resources/views/subjects/index.blade.php
    FIX: this page now expects the real subject columns from the database:
    - class_code instead of code
    - enrolled_count computed in SubjectController@viewAllSubjects
--}}
@extends('layouts.faculty')

@section('title', 'Classes')

@section('content')
    <style>
        /* Management mode specific styles */
        .subject-card {
            position: relative;
            transition: outline 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
        }

        .management-active .subject-card {
            cursor: pointer;
        }

        .management-active .subject-card:hover {
            transform: translateY(-2px);
        }

        .subject-card--selected {
            outline: 3.5px solid var(--teal-600) !important;
            outline-offset: -3.5px;
            box-shadow: 0 8px 24px rgba(15, 92, 107, 0.25) !important;
        }

        .checkbox-wrapper {
            position: absolute;
            top: 12px;
            right: 14px;
            z-index: 10;
            width: 22px;
            height: 22px;
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid var(--teal-600);
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            pointer-events: none; /* Let the card handle click events */
        }

        .management-active .checkbox-wrapper {
            display: flex;
        }

        .subject-card--selected .checkbox-wrapper {
            background: var(--teal-600);
            border-color: var(--teal-600);
        }

        .checkbox-wrapper svg {
            width: 12px;
            height: 12px;
            stroke: white;
            stroke-width: 3;
            display: none;
        }

        .subject-card--selected .checkbox-wrapper svg {
            display: block;
        }

        /* Animate checkbox when selected */
        .subject-card--selected .checkbox-wrapper {
            transform: scale(1.1);
        }
    </style>

    <div class="page-head">
        <div>
            <h1>Your Classes</h1>
            <p class="page-head__subtitle">Manage your active classes and curriculum modules.</p>
        </div>
        @if(count($subjects ?? []) > 0)
            <div style="display: flex; gap: 10px; align-items: center;">
                <button type="button" id="btn-manage-courses" class="btn btn-outline">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" style="margin-right: 4px; vertical-align: middle; width: 16px; height: 16px;"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                    <span id="manage-btn-text">Manage Classes</span>
                </button>
                <button type="button" id="btn-delete-selected" class="btn btn-danger" style="display: none;" disabled>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" style="margin-right: 4px; vertical-align: middle; width: 16px; height: 16px;"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                    Delete Selected (<span id="delete-count">0</span>)
                </button>
            </div>
        @endif
    </div>

    @if(session('status'))
        <div class="alert alert-success" style="margin-bottom: 20px; padding: 12px 16px; background-color: var(--green-bg); color: var(--green-fg); border-radius: var(--radius-sm); border: 1px solid var(--green-dot);">
            {{ session('status') }}
        </div>
    @endif

    <form id="delete-subjects-form" action="{{ route('subject.submitBatchDeleteSubjects') }}" method="POST">
        @csrf
        <div class="grid">
            @forelse(($subjects ?? []) as $subject)
                <a href="{{ route('subject.viewSubject', $subject->id) }}" class="subject-card" style="display:flex;flex-direction:column;text-decoration:none;color:inherit;">
                    <div class="checkbox-wrapper">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <input type="checkbox" name="subject_ids[]" value="{{ $subject->id }}" class="card-checkbox" style="display: none;">

                    <div class="subject-card__banner {{ $loop->even ? 'alt' : '' }}" style="height:96px;">
                        <span class="chip">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            {{ $subject->enrolled_count ?? 0 }} Students
                        </span>
                    </div>
                    <div class="subject-card__body">
                        <span class="subject-card__code">{{ $subject->class_code ?? 'CS000' }}</span>
                        <div class="subject-card__title">{{ $subject->name ?? 'Untitled Class' }}</div>
                        <hr style="border:none;border-top:1px solid var(--line-soft);margin:2px 0 4px;">
                        <span class="btn btn-outline btn-sm" style="align-self:flex-start;">View</span>
                    </div>
                </a>
        @empty
            <div class="card card-pad empty-state-card" style="grid-column: 1 / -1; background: #fff; border: 1px solid var(--line-soft); border-radius: var(--radius-lg, 12px); box-shadow: var(--shadow-card); text-align: center; padding: 56px 32px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--teal-100); color: var(--teal-700); display: flex; align-items: center; justify-content: center; margin-bottom: 4px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 26px; height: 26px;"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <strong style="font-size: 18px; color: var(--ink-900); font-weight: 700; margin-bottom: 0;">No classes yet</strong>
                <p style="color: var(--ink-500); font-size: 14.5px; max-width: 440px; margin: 0 0 12px 0; line-height: 1.5;">Initialize your first class for the semester to begin building question banks and creating examinations.</p>
                <a href="{{ route('subject.viewCreateSubject') }}" class="btn btn-primary" style="text-decoration: none;">
                    Add a Class
                </a>
            </div>
        @endforelse

        @if(count($subjects ?? []) > 0)
            <a href="{{ route('subject.viewCreateSubject') }}" class="subject-card--new">
                <div class="plus-circle">+</div>
                <strong>Add New Class</strong>
                <p>Click to initialize a new class for the semester.</p>
            </a>
        @endif
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnManage = document.getElementById('btn-manage-courses');
            const btnDelete = document.getElementById('btn-delete-selected');
            const deleteCountSpan = document.getElementById('delete-count');
            const manageBtnText = document.getElementById('manage-btn-text');
            const cardsGrid = document.querySelector('.grid');
            const newSubjectCard = document.querySelector('.subject-card--new');
            const deleteForm = document.getElementById('delete-subjects-form');

            let isManagementMode = false;

            // Toggle management mode
            if (btnManage) {
                btnManage.addEventListener('click', function (e) {
                    e.preventDefault();
                    isManagementMode = !isManagementMode;

                    if (isManagementMode) {
                        // Enter management mode
                        manageBtnText.textContent = 'Cancel';
                        btnManage.classList.remove('btn-outline');
                        btnManage.classList.add('btn-ghost');
                        if (btnDelete) btnDelete.style.display = 'inline-flex';
                        cardsGrid.classList.add('management-active');
                        if (newSubjectCard) {
                            newSubjectCard.style.display = 'none';
                        }
                        updateDeleteButtonState();
                    } else {
                        // Exit management mode / Cancel
                        exitManagementMode();
                    }
                });
            }

            function exitManagementMode() {
                isManagementMode = false;
                if (manageBtnText) manageBtnText.textContent = 'Manage Classes';
                if (btnManage) {
                    btnManage.classList.add('btn-outline');
                    btnManage.classList.remove('btn-ghost');
                }
                if (btnDelete) btnDelete.style.display = 'none';
                cardsGrid.classList.remove('management-active');
                if (newSubjectCard) {
                    newSubjectCard.style.display = 'flex';
                }

                // Uncheck all checkboxes and remove selected styling
                const checkedBoxes = deleteForm.querySelectorAll('.card-checkbox');
                checkedBoxes.forEach(cb => {
                    cb.checked = false;
                    const card = cb.closest('.subject-card');
                    if (card) {
                        card.classList.remove('subject-card--selected');
                    }
                });
                updateDeleteButtonState();
            }

            // Handle clicking a subject card
            const subjectCards = document.querySelectorAll('.subject-card');
            subjectCards.forEach(card => {
                card.addEventListener('click', function (e) {
                    if (isManagementMode) {
                        // Prevent navigation
                        e.preventDefault();
                        e.stopPropagation();

                        const checkbox = card.querySelector('.card-checkbox');
                        if (checkbox) {
                            checkbox.checked = !checkbox.checked;
                            if (checkbox.checked) {
                                card.classList.add('subject-card--selected');
                            } else {
                                card.classList.remove('subject-card--selected');
                            }
                            updateDeleteButtonState();
                        }
                    }
                });
            });

            function updateDeleteButtonState() {
                if (!deleteCountSpan || !btnDelete) return;
                const checkedCount = deleteForm.querySelectorAll('.card-checkbox:checked').length;
                deleteCountSpan.textContent = checkedCount;
                if (checkedCount > 0) {
                    btnDelete.removeAttribute('disabled');
                } else {
                    btnDelete.setAttribute('disabled', 'true');
                }
            }

            // Submit batch delete
            if (btnDelete) {
                btnDelete.addEventListener('click', function (e) {
                    const checkedCount = deleteForm.querySelectorAll('.card-checkbox:checked').length;
                    if (checkedCount === 0) return;

                    if (confirm(`Are you sure you want to delete the ${checkedCount} selected class(es)? All exams, questions, and student attempts in these classes will be permanently deleted.`)) {
                        deleteForm.submit();
                    }
                });
            }
        });
    </script>
@endsection
