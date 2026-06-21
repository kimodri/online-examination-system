{{-- resources/views/profile/student.blade.php
     Dispatched from the shared `profile.view` route based on the logged-in user's role.
     Expected data:
       - $stats     ['classes_enrolled' => int, 'exams_taken' => int, 'missed_exams' => int]
       - $activity  Collection of recent completed attempts (title, completed_on, score,
                    total, grade, grade_tone: good|bad)
--}}
@extends('layouts.taker')

@section('title', 'My Profile')

@section('content')
    <div class="page-head">
        <div>
            <h1>Manage your Profile</h1>
            <p class="page-head__subtitle">Manage your account details and preferences.</p>
        </div>
    </div>

    <div class="profile-hero mb-24">
        <div class="profile-hero__left">
            <div class="profile-hero__avatar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-8 8-8s8 3.6 8 8"/></svg>
            </div>
            <div class="profile-hero__info">
                <h1>{{ auth()->user()->name ?? 'Alex Johnson' }}</h1>
                <span class="pill-badge">{{ auth()->user()->email ?? 'email@example.com' }}</span>
            </div>
        </div>
        <a href="{{ route('settings.view') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Edit Profile
        </a>
    </div>

    <div class="stat-row mb-24">
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></div>
            <div><div class="stat-tile__value">{{ $stats['classes_enrolled'] ?? 4 }}</div><div class="stat-tile__label" style="text-transform:uppercase;letter-spacing:.04em;font-size:10px;">Classes Enrolled</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon" style="background:var(--gray-bg);color:var(--gray-fg);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div>
            <div><div class="stat-tile__value">{{ $stats['exams_taken'] ?? 14 }}</div><div class="stat-tile__label" style="text-transform:uppercase;letter-spacing:.04em;font-size:10px;">Exams Taken</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon" style="background:var(--gray-bg);color:var(--gray-fg);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
            <div><div class="stat-tile__value">{{ $stats['missed_exams'] ?? 1 }}</div><div class="stat-tile__label" style="text-transform:uppercase;letter-spacing:.04em;font-size:10px;">Missed Exams</div></div>
        </div>
    </div>

    <div class="card card-pad">
        <div class="flex items-center justify-between mb-8">
            <h3 class="flex items-center gap-8" style="font-size:16px;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width:17px;height:17px;color:var(--teal-700);"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                Recent Exam Activity
            </h3>
            <a href="{{ route('taker.performance') }}" class="text-xs fw-700" style="color:var(--teal-700);">View All History</a>
        </div>
        @forelse(($activity ?? []) as $item)
            <div class="activity-row">
                <div class="activity-row__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12h6"/><path d="M9 16h6"/><rect x="4" y="3" width="16" height="18" rx="2"/></svg></div>
                <div class="activity-row__body">
                    <div class="activity-row__title">{{ $item->title }}</div>
                    <div class="activity-row__meta">Completed on {{ $item->completed_on }}</div>
                </div>
                <div class="activity-row__score">
                    <div class="value">{{ $item->score }} / {{ $item->total }}</div>
                    <div class="grade tone-{{ $item->grade_tone ?? 'good' }}">Grade: {{ $item->grade }}</div>
                </div>
            </div>
        @empty
            @php
                $sample = [
                    ['Neural Networks Final Exam', 'Oct 14, 2024', 94, 100, 'A', 'good'],
                    ['Advanced Biochemistry Quiz 3', 'Oct 10, 2024', 88, 100, 'A-', 'good'],
                    ['Statistical Modeling Midterm', 'Oct 05, 2024', 76, 100, 'B', 'bad'],
                ];
            @endphp
            @foreach($sample as $a)
                <div class="activity-row">
                    <div class="activity-row__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 12h6"/><path d="M9 16h6"/><rect x="4" y="3" width="16" height="18" rx="2"/></svg></div>
                    <div class="activity-row__body">
                        <div class="activity-row__title">{{ $a[0] }}</div>
                        <div class="activity-row__meta">Completed on {{ $a[1] }}</div>
                    </div>
                    <div class="activity-row__score">
                        <div class="value">{{ $a[2] }} / {{ $a[3] }}</div>
                        <div class="grade tone-{{ $a[5] }}">Grade: {{ $a[4] }}</div>
                    </div>
                </div>
            @endforeach
        @endforelse
    </div>
@endsection
