@extends('layouts.taker')
@section('title', 'Classes')
@section('content')
    <div class="page-head">
        <div>
            <h1>Your Classes</h1>
            <p class="page-head__subtitle">Every subject you're enrolled in, in one place.</p>
        </div>
    </div>

    <div class="grid">
        @forelse(($subjects ?? []) as $subject)
            <a href="{{ route('taker.subjects.show', $subject->id) }}" class="subject-card" style="display:flex;flex-direction:column;text-decoration:none;color:inherit;">
                <div class="subject-card__banner {{ $loop->even ? 'alt' : '' }}" style="height:96px;">
                    <span class="chip">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" style="margin-right: 2px; vertical-align: middle;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        {{ $subject->creator_name }}
                    </span>
                </div>
                <div class="subject-card__body">
                    <span class="subject-card__code">Class Code: {{ $subject->code }}</span>
                    <div class="subject-card__title">{{ $subject->name }}</div>
                    <hr style="border:none;border-top:1px solid var(--line-soft);margin:2px 0 4px;">
                    <span class="btn btn-outline btn-sm" style="align-self:flex-start;">Enter Class</span>
                </div>
            </a>
        @empty
            <div class="card card-pad empty-state-card" style="grid-column: 1 / -1; background: #fff; border: 1px solid var(--line-soft); border-radius: var(--radius-lg, 12px); box-shadow: var(--shadow-card); text-align: center; padding: 56px 32px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;">
                <div style="width: 56px; height: 56px; border-radius: 50%; background: var(--teal-100); color: var(--teal-700); display: flex; align-items: center; justify-content: center; margin-bottom: 4px;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" style="width: 26px; height: 26px;"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
                <strong style="font-size: 18px; color: var(--ink-900); font-weight: 700; margin-bottom: 0;">No classes yet</strong>
                <p style="color: var(--ink-500); font-size: 14.5px; max-width: 440px; margin: 0 0 12px 0; line-height: 1.5;">Ask your instructor for a class code to enroll in a subject and start taking examinations.</p>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('joinModal').classList.add('is-open')">
                    Join a Class
                </button>
            </div>
        @endforelse

        @if(count($subjects ?? []) > 0)
            <button type="button" class="subject-card--new" style="border:1.5px dashed var(--line);" onclick="document.getElementById('joinModal').classList.add('is-open')">
                <div class="plus-circle">+</div>
                <strong>Join Another Class</strong>
                <p>Enter a class code from your instructor.</p>
            </button>
        @endif
    </div>
@endsection

@push('modals')
    <div class="modal-backdrop" id="joinModal">
        <div class="modal">
            <div class="modal__head">
                <h3 style="font-size:18px;">Join a Class</h3>
                <button type="button" class="modal__close" onclick="document.getElementById('joinModal').classList.remove('is-open')">✕</button>
            </div>
            <p class="text-sm text-muted mb-16">Enter the class code your instructor shared with you.</p>
            <form method="POST" action="{{ route('taker.subjects.join') }}">
                @csrf
                <div class="field">
                    <label for="class_code">Class Code</label>
                    <input type="text" id="class_code" name="class_code" placeholder="E.G. CS-401-2023" style="text-transform:uppercase;" required>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-ghost" onclick="document.getElementById('joinModal').classList.remove('is-open')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Join</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal-backdrop {{ session('already_enrolled') ? 'is-open' : '' }}" id="alreadyEnrolledModal">
        <div class="modal" style="text-align:center;">
            <div style="width:52px;height:52px;border-radius:50%;background:var(--amber-bg);color:var(--amber-fg);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            </div>
            <h3 style="font-size:18px;margin-bottom:6px;">Already Enrolled</h3>
            <p class="text-sm text-muted mb-16">You are already enrolled here.</p>
            <button type="button" class="btn btn-primary btn-block" onclick="document.getElementById('alreadyEnrolledModal').classList.remove('is-open')">Okay</button>
        </div>
    </div>
@endpush
