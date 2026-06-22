@extends('layouts.exam-live')
@section('title', $attempt->exam_title ?? 'Exam in progress')
@section('content')
    @php
        $attemptId = $attempt->id ?? 1;
        $totalQuestions = ($questions ?? collect())->count() ?: 45;
        $durationSeconds = ($remainingSeconds ?? (($attempt->duration_minutes ?? 60) * 60));
    @endphp

    <header class="exam-topbar">
        <div class="flex items-center gap-16">
            <span class="app-header__brand" style="font-size:16px; display: flex; align-items: center;">
                <img src="{{ asset('images/examora_logo_header.png') }}" alt="Examora Logo" style="height: 24px;">
            </span>
            <span style="width:1px;height:22px;background:var(--line);"></span>
            <div>
                <div class="exam-topbar__sub" style="color:var(--teal-600);font-weight:700;letter-spacing:.05em;">LIVE EXAM</div>
                <div class="exam-topbar__title">{{ $attempt->exam_title ?? 'Advanced Biochemistry' }}</div>
            </div>
            <span class="badge badge--draft" id="questionPositionPill"><span class="dot"></span>Question 1 of {{ $totalQuestions }}</span>
        </div>
        <div class="flex items-center gap-14">
            <div class="timer-pill" id="timerPill">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span id="timerText">--:--</span>
            </div>
            <button type="button" class="icon-btn" title="Settings">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            </button>
        </div>
    </header>

    <div class="exam-main">
        <div class="flex gap-24" style="align-items:flex-start;flex-wrap:wrap;justify-content:center;">
            {{-- Center content: Question & Navigation Buttons --}}
            <div style="flex:2; min-width:320px; display:flex; flex-direction:column; align-items:center; gap:20px;">
                {{-- Question panel --}}
                <div class="card card-pad w-full" style="max-width:800px; margin:0;">
                    <div class="flex items-center justify-between mb-12">
                        <span class="text-xs text-faint"><svg style="width:13px;height:13px;vertical-align:-2px;margin-right:4px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>MCQ &middot; Single Correct &middot; 4 Marks</span>
                        <button type="button" class="text-xs fw-700" id="markReviewBtn" style="background:none;border:none;color:var(--ink-400);cursor:pointer;display:flex;align-items:center;gap:5px;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                            <span id="markReviewLabel">Review Later</span>
                        </button>
                    </div>

                    <p class="exam-question-text" id="questionText">Loading question…</p>

                    <div class="flex-col gap-10" id="choicesList"></div>
                </div>

                {{-- Navigation buttons --}}
                <div class="exam-footer-bar w-full" style="max-width:800px; margin:0;">
                    <div class="flex gap-10">
                        <button type="button" class="btn btn-ghost" id="prevBtn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                            Previous
                        </button>
                        <button type="button" class="btn btn-ghost" id="clearBtn">Clear Selection</button>
                    </div>
                    <div class="flex gap-10">
                        <button type="button" class="btn btn-ghost" id="reviewMarkedBtn" style="display:none;border-color:var(--amber-fg);color:var(--amber-fg);">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:14px;height:14px;margin-right:4px;"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                            Review Marked Questions
                        </button>
                        <button type="button" class="btn btn-primary" id="nextBtn">
                            Next Question
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>
                        <button type="button" class="btn" style="background:var(--amber-dot);color:#fff;" id="submitBtn">
                            Submit Exam
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Right sidebar: Navigator panel --}}
            <div class="exam-sidebar">
                <h3 style="font-size:14.5px;">Exam Navigator</h3>
                <p class="text-xs text-faint mb-14">Click to jump to any question.</p>
                <div class="question-nav-grid" id="navigatorGrid"></div>

                <div class="nav-legend mt-16" style="flex-direction:column;align-items:flex-start;gap:8px;">
                    <span><span class="swatch" style="background:var(--teal-300);"></span>Answered <span class="swatch" style="background:#fff;border:1px solid var(--amber-dot);margin-left:10px;"></span>Marked</span>
                    <span><span class="swatch" style="background:var(--teal-700);"></span>Current <span class="swatch" style="background:#fff;border:1px solid var(--line);margin-left:10px;"></span>Unvisited</span>
                </div>

                <div class="mt-20">
                    <div class="flex justify-between text-xs fw-700 mb-6"><span class="text-muted">Pacing</span><span id="pacingValue">100% Speed</span></div>
                    <div class="progress-bar"><div class="progress-bar__fill" id="pacingBar" style="width:100%;"></div></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
<div class="modal-backdrop" id="submitModal">
    <div class="modal" style="max-width:420px;padding:0;overflow:hidden;">
        <div style="background:var(--red-bg);padding:18px 24px;display:flex;align-items:center;gap:10px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:19px;height:19px;color:var(--red-fg);"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            <strong style="color:var(--red-fg);font-size:15px;">Confirm Submission</strong>
        </div>
        <div style="padding:22px 24px;">
            <p class="fw-700 mb-14" style="font-size:15px;">Are you sure you want to submit your exam?</p>
            
            <div class="alert-box tone-amber mb-16" id="submitAlertUnanswered" style="display: none;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <div>You have <span id="unansweredCount" class="fw-700">0</span> unanswered questions. <strong>You must answer all questions before submitting.</strong></div>
            </div>
            
            <div class="alert-box tone-amber mb-16" id="submitAlertReady">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <div>All questions answered! Once submitted, you will no longer be able to edit your responses for <span id="examNameInModal">{{ $attempt->exam_title ?? 'this exam' }}</span>.</div>
            </div>

            <div class="flex justify-between text-xs fw-700 mb-6"><span class="text-muted" style="text-transform:uppercase;letter-spacing:.04em;">Exam Progress</span><span id="progressPercentLabel">0% Complete</span></div>
            <div class="progress-bar mb-4"><div class="progress-bar__fill" id="progressBar" style="width:0%;"></div></div>
        </div>
        <div class="flex justify-between" style="padding:14px 24px;border-top:1px solid var(--line-soft);">
            <button type="button" class="btn btn-ghost" onclick="document.getElementById('submitModal').classList.remove('is-open')">Go Back</button>
            <form method="POST" action="{{ route('taker.exams.submit', $attemptId) }}" id="finalSubmitForm">
                @csrf
                <input type="hidden" name="answers" id="answersPayload">
                <button type="submit" class="btn" style="background:var(--red-dot);color:#fff;" id="confirmSubmitBtn">
                    Submit
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>
        </div>
    </div>
</div>

<div class="modal-backdrop" id="timeUpModal">
    <div class="modal" style="max-width:420px;padding:0;overflow:hidden;">
        <div style="background:var(--red-bg);padding:18px 24px;display:flex;align-items:center;gap:10px;">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:19px;height:19px;color:var(--red-fg);"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <strong style="color:var(--red-fg);font-size:15px;">Time's Up!</strong>
        </div>
        <div style="padding:22px 24px;">
            <p class="fw-700 mb-14" style="font-size:15px;">Your time for this exam has expired.</p>
            <div class="alert-box tone-amber mb-16">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                <div>Any questions you couldn't answer will be considered unattempted. Click <b>Okay</b> to view your results.</div>
            </div>
        </div>
        <div class="flex" style="padding:14px 24px;border-top:1px solid var(--line-soft);justify-content:center;">
            <button type="button" class="btn btn-primary" id="timeUpOkBtn">
                Okay
            </button>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
(function () {
    @php
        $mappedQuestions = ($questions ?? collect())->map(function($q) {
            return [
                'id' => $q->id,
                'prompt' => $q->prompt ?? $q->question_text ?? '',
                'choices' => collect($q->choices ?? [])->map(function($c, $i) {
                    return [
                        'id' => is_object($c) ? ($c->id ?? $i) : (is_array($c) ? ($c['id'] ?? $i) : $i),
                        'text' => is_object($c) ? ($c->choice_text ?? $c->text ?? $c) : (is_array($c) ? ($c['choice_text'] ?? $c['text'] ?? $c) : $c)
                    ];
                })->values()
            ];
        })->values();
        $mappedAnswers = $savedAnswers ?? (object) [];
    @endphp

    const questions = @json($mappedQuestions);
    const savedAnswers = @json($mappedAnswers); // { [question_id]: choice_id }
    let remainingSeconds = {{ (int) $durationSeconds }};
    const saveAnswerUrlBase = '{{ Route::has("taker.exams.saveAnswer") ? route("taker.exams.saveAnswer", $attemptId) : "" }}';
    const autoSubmitForm = document.getElementById('finalSubmitForm');

    // ---- Fallback demo data so this page is reviewable without a backend wired up ----
    const demoQuestions = [
        { id: 1, prompt: 'Which of the following metabolic pathways occurs exclusively in the mitochondria, and what is its primary rate-limiting enzyme in hepatic tissue?', choices: [
            { id: 'a', text: 'Glycolysis; Phosphofructokinase-1 (PFK-1)' },
            { id: 'b', text: 'Beta-oxidation of fatty acids; Carnitine palmitoyltransferase I (CPT1)' },
            { id: 'c', text: 'Pentose Phosphate Pathway; Glucose-6-phosphate dehydrogenase' },
            { id: 'd', text: 'Fatty acid synthesis; Acetyl-CoA carboxylase (ACC)' },
        ]},
        { id: 2, prompt: 'In the citric acid cycle, what molecule combines with acetyl-CoA to form citrate?', choices: [
            { id: 'a', text: 'Pyruvate' }, { id: 'b', text: 'Oxaloacetate' }, { id: 'c', text: 'Succinate' }, { id: 'd', text: 'Malate' },
        ]},
        { id: 3, prompt: 'Identify the secondary structure stabilized primarily by hydrogen bonds between backbone N-H and C=O groups four residues apart.', choices: [
            { id: 'a', text: 'Beta Sheet' }, { id: 'b', text: 'Alpha Helix' }, { id: 'c', text: 'Random Coil' }, { id: 'd', text: 'Beta Turn' },
        ]},
    ];

    const Q = questions.length ? questions : demoQuestions;
    let current = 0;
    const answers = {};       // question index -> choice id
    const markedForReview = {}; // question index -> bool
    const visited = {};       // question index -> bool

    Q.forEach((q, i) => {
        const saved = savedAnswers && savedAnswers[q.id];
        if (saved !== undefined) answers[i] = saved;
    });

    // ---- Rendering ----
    function renderQuestion() {
        const q = Q[current];
        visited[current] = true;
        document.getElementById('questionPositionPill').innerHTML = '<span class="dot"></span>Question ' + (current + 1) + ' of ' + Q.length;
        document.getElementById('questionText').textContent = q.prompt;

        const list = document.getElementById('choicesList');
        list.innerHTML = '';
        q.choices.forEach((choice, idx) => {
            const letter = String.fromCharCode(65 + idx);
            const selected = answers[current] === choice.id;
            const opt = document.createElement('label');
            opt.className = 'answer-option' + (selected ? ' is-selected' : '');
            opt.innerHTML = `
                <input type="radio" name="choice" ${selected ? 'checked' : ''}>
                <span class="letter">${letter}</span>
                <span style="flex:1;">${choice.text}</span>
                ${selected ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" style="width:16px;height:16px;color:var(--teal-700);"><polyline points="20 6 9 17 4 12"/></svg>' : ''}
            `;
            opt.addEventListener('click', () => selectChoice(choice.id));
            list.appendChild(opt);
        });

        document.getElementById('markReviewLabel').textContent = markedForReview[current] ? 'Marked' : 'Review Later';
        document.getElementById('markReviewBtn').style.color = markedForReview[current] ? 'var(--amber-fg)' : 'var(--ink-400)';

        document.getElementById('prevBtn').disabled = current === 0;
        const nextBtn = document.getElementById('nextBtn');
        const reviewMarkedBtn = document.getElementById('reviewMarkedBtn');
        const hasMarked = Object.keys(markedForReview).some(idx => markedForReview[idx] === true);

        if (current === Q.length - 1) {
            nextBtn.style.display = 'none';
            if (hasMarked && reviewMarkedBtn) {
                reviewMarkedBtn.style.display = '';
            } else if (reviewMarkedBtn) {
                reviewMarkedBtn.style.display = 'none';
            }
        } else {
            nextBtn.style.display = '';
            nextBtn.innerHTML = 'Next Question <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';
            if (reviewMarkedBtn) {
                reviewMarkedBtn.style.display = 'none';
            }
        }
        renderNavigator();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function renderNavigator() {
        const grid = document.getElementById('navigatorGrid');
        grid.innerHTML = '';
        Q.forEach((q, i) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = i + 1;
            let cls = '';
            if (i === current) cls += ' is-current';
            else if (answers[i] !== undefined) cls += ' is-answered';
            if (markedForReview[i]) cls += ' is-flagged';
            btn.className = cls.trim();
            btn.addEventListener('click', () => { current = i; renderQuestion(); });
            grid.appendChild(btn);
        });

        const answeredCount = Object.keys(answers).length;
        const pacingPct = Math.min(100, Math.round((answeredCount / Q.length) * 100) || 0);
        document.getElementById('pacingValue').textContent = pacingPct + '% Speed';
        document.getElementById('pacingBar').style.width = pacingPct + '%';
    }

    function selectChoice(choiceId) {
        answers[current] = choiceId;
        renderQuestion();
        autosave(Q[current].id, choiceId);
    }

    function autosave(questionId, choiceId) {
        // FR-5.2: answers auto-save on every interaction. Fails silently if the
        // endpoint isn't wired up yet — the in-memory state above is still correct.
        if (!saveAnswerUrlBase) return;
        fetch(saveAnswerUrlBase, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '' },
            body: JSON.stringify({ question_id: questionId, choice_id: choiceId }),
        }).catch(() => { /* offline-tolerant: state is preserved client-side regardless */ });
    }

    let isSubmitting = false;

    // ---- Controls ----
    document.getElementById('prevBtn').addEventListener('click', () => { if (current > 0) { current--; renderQuestion(); } });
    document.getElementById('nextBtn').addEventListener('click', () => { if (current < Q.length - 1) { current++; renderQuestion(); } });
    document.getElementById('clearBtn').addEventListener('click', () => {
        delete answers[current];
        renderQuestion();
        autosave(Q[current].id, null);
    });
    document.getElementById('markReviewBtn').addEventListener('click', () => { markedForReview[current] = !markedForReview[current]; renderQuestion(); });

    document.getElementById('submitBtn').addEventListener('click', openSubmitModal);

    const reviewMarkedBtn = document.getElementById('reviewMarkedBtn');
    if (reviewMarkedBtn) {
        reviewMarkedBtn.addEventListener('click', () => {
            const firstMarked = Q.findIndex((q, idx) => markedForReview[idx] === true);
            if (firstMarked !== -1) {
                current = firstMarked;
                renderQuestion();
            }
        });
    }

    function openSubmitModal() {
        const unanswered = Q.length - Object.keys(answers).length;
        const completePct = Math.round((Object.keys(answers).length / Q.length) * 100);
        
        // Show/hide alert boxes based on unanswered count
        if (unanswered > 0) {
            document.getElementById('unansweredCount').textContent = unanswered;
            document.getElementById('submitAlertUnanswered').style.display = 'flex';
            document.getElementById('submitAlertReady').style.display = 'none';
            document.getElementById('confirmSubmitBtn').style.display = 'none'; // hide submit button
        } else {
            document.getElementById('submitAlertUnanswered').style.display = 'none';
            document.getElementById('submitAlertReady').style.display = 'flex';
            document.getElementById('confirmSubmitBtn').style.display = 'inline-flex'; // show submit button
        }
        
        document.getElementById('progressPercentLabel').textContent = completePct + '% Complete';
        document.getElementById('progressBar').style.width = completePct + '%';
        document.getElementById('answersPayload').value = JSON.stringify(answers);
        document.getElementById('submitModal').classList.add('is-open');
    }

    autoSubmitForm.addEventListener('submit', () => {
        isSubmitting = true;
    });

    document.getElementById('timeUpOkBtn').addEventListener('click', () => {
        isSubmitting = true;
        autoSubmitForm.submit();
    });

    // ---- Timer (server-computed remaining seconds; client only displays/counts down) ----
    function tick() {
        if (remainingSeconds <= 0) {
            remainingSeconds = 0;
            updateTimerDisplay();
            // Show the popup instead of auto-submitting immediately
            document.getElementById('answersPayload').value = JSON.stringify(answers);
            isSubmitting = true;
            document.getElementById('timeUpModal').classList.add('is-open');
            return;
        }
        remainingSeconds--;
        updateTimerDisplay();
        setTimeout(tick, 1000);
    }

    function updateTimerDisplay() {
        const m = Math.floor(remainingSeconds / 60);
        const s = remainingSeconds % 60;
        document.getElementById('timerText').textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        const pill = document.getElementById('timerPill');
        pill.classList.remove('is-warning', 'is-critical');
        if (remainingSeconds <= 60) pill.classList.add('is-critical');
        else if (remainingSeconds <= 300) pill.classList.add('is-warning');
    }

    // ---- Boot ----
    if (!remainingSeconds || remainingSeconds <= 0) remainingSeconds = 60 * 60; // demo fallback: 60 min
    renderQuestion();
    updateTimerDisplay();
    tick();

    // Warn before an accidental tab close / navigation mid-attempt.
    window.addEventListener('beforeunload', (e) => {
        if (isSubmitting) return;
        e.preventDefault();
        e.returnValue = '';
    });
})();
</script>
@endpush
