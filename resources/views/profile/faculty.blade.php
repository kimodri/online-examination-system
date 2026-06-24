{{-- resources/views/profile/faculty.blade.php
     Dispatched from the shared `profile.view` route based on the logged-in user's role.
     Expected data:
       - $stats     ['active_classes' => int, 'total_students' => int, 'exams_created' => int]
       - $classes   Collection of the teacher's subjects for the list (id, name, code, credits, enrolled_count)
--}}
@extends('layouts.faculty')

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
                <h1>{{ auth()->user()->name ?? 'Teacher Name' }}</h1>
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
            <div><div class="stat-tile__value">{{ $stats['active_classes'] ?? 4 }}</div><div class="stat-tile__label" style="text-transform:uppercase;letter-spacing:.04em;font-size:10px;">Active Classes</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon" style="background:var(--gray-bg);color:var(--gray-fg);"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            <div><div class="stat-tile__value">{{ $stats['total_students'] ?? 182 }}</div><div class="stat-tile__label" style="text-transform:uppercase;letter-spacing:.04em;font-size:10px;">Total Students</div></div>
        </div>
        <div class="stat-tile">
            <div class="stat-tile__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></div>
            <div><div class="stat-tile__value">{{ $stats['exams_created'] ?? 4 }}</div><div class="stat-tile__label" style="text-transform:uppercase;letter-spacing:.04em;font-size:10px;">Total Exams Created</div></div>
        </div>
    </div>

    <div class="card" style="overflow:hidden;">
        <div class="list-header-bar">
            <span class="title">Current Classes List</span>
            <a href="{{ route('subject.viewAllSubjects') }}" class="text-xs fw-700" style="color:var(--teal-700);">View Classes</a>
        </div>
        @forelse(($classes ?? []) as $class)
            <div class="class-list-row accent-{{ ($loop->index % 4) + 1 }}">
                <div class="class-list-row__body">
                    <div class="class-list-row__title">{{ $class->name }}</div>
                    <div class="class-list-row__meta">Code: {{ $class->code ?? '—' }} @if(!empty($class->credits)) | Credits: {{ number_format($class->credits, 1) }} @endif</div>
                </div>
                <span class="class-list-row__pill">{{ $class->enrolled_count ?? 0 }} Students</span>
            </div>
        @empty
            @php
                $sample = [
                    ['AI Fundamentals & Ethics', 'CS-301', 4.0, 52],
                    ['Cognitive Architecture', 'PSY-412', 3.5, 45],
                    ['Doctoral Thesis Seminar', 'RES-900', 6.0, 12],
                ];
            @endphp
            <!-- @foreach($sample as $i => $c)
                <div class="class-list-row accent-{{ $i + 1 }}">
                    <div class="class-list-row__body">
                        <div class="class-list-row__title">{{ $c[0] }}</div>
                        <div class="class-list-row__meta">Code: {{ $c[1] }} | Credits: {{ number_format($c[2], 1) }}</div>
                    </div>
                    <span class="class-list-row__pill">{{ $c[3] }} Students</span>
                </div>
            @endforeach -->
            @foreach($classes as $class)
                <div class="class-list-row accent-{{ $class + 1 }}">
                    <div class="class-list-row__body">
                        <div class="class-list-row__title">{{ $class->name }}</div>
                        <div class="class-list-row__meta">Code: {{ $c->code }} | Credits: {{ number_format($class->credits, 1) }}</div>
                    </div>
                    <span class="class-list-row__pill">{{ $stats[1] }} Students</span>
                </div>
            @endforeach
        @endforelse
    </div>
@endsection
