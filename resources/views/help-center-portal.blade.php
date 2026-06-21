@extends($role === 'creator' ? 'layouts.faculty' : 'layouts.taker')

@section('title', 'Help Center')

@push('styles')
<style>
    .help-search-container {
        background: var(--bg-card);
        border-radius: var(--radius-lg);
        border: 1px solid var(--line-soft);
        box-shadow: var(--shadow-card);
        padding: 16px 20px;
    }
    .search-bar-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--bg-app);
        border-radius: var(--radius-md);
        padding: 8px 16px;
        border: 1px solid var(--line);
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .search-bar-wrap:focus-within {
        border-color: var(--teal-500);
        box-shadow: 0 0 0 3px rgba(28, 130, 148, 0.15);
    }
    .search-icon {
        width: 20px;
        height: 20px;
        color: var(--teal-600);
        flex-shrink: 0;
    }
    .search-bar-wrap input {
        border: none;
        background: transparent;
        outline: none;
        flex: 1;
        font-size: 15px;
        color: var(--ink-900);
        padding: 6px 0;
    }
    .search-bar-wrap input::placeholder {
        color: var(--ink-400);
    }

    .help-grid {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 900px) {
        .help-grid {
            grid-template-columns: 1fr;
        }
    }

    .support-card {
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 14px;
    }
    .support-icon-badge {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: var(--teal-100);
        color: var(--teal-700);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .support-icon-badge svg {
        width: 26px;
        height: 26px;
    }
    .support-card h3 {
        font-size: 18px;
        font-weight: 700;
    }
    .support-card p {
        font-size: 13.5px;
        color: var(--ink-500);
        line-height: 1.5;
    }

    .resources-stack {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .resource-item {
        display: flex;
        gap: 16px;
        align-items: start;
    }
    .res-icon {
        width: 24px;
        height: 24px;
        color: var(--teal-600);
        flex-shrink: 0;
        margin-top: 2px;
    }
    .resource-item h4 {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .resource-item p {
        font-size: 13px;
        color: var(--ink-500);
        margin-bottom: 8px;
        line-height: 1.45;
    }
    .res-link {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--teal-700);
        transition: color 0.15s ease;
    }
    .res-link:hover {
        color: var(--teal-900);
    }

    /* Accordion styles using <details> and <summary> */
    .faq-accordion {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .faq-details {
        border: 1px solid var(--line-soft);
        border-radius: var(--radius-md);
        overflow: hidden;
        background: var(--bg-card);
        transition: border-color 0.15s ease;
    }
    .faq-details[open] {
        border-color: var(--teal-100);
        background: var(--line-soft);
    }
    .faq-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
        cursor: pointer;
        font-weight: 700;
        color: var(--ink-900);
        list-style: none; /* Hide default summary arrow */
    }
    .faq-summary::-webkit-details-marker {
        display: none; /* Hide default summary arrow on Safari */
    }
    .faq-chevron {
        width: 18px;
        height: 18px;
        color: var(--teal-600);
        transition: transform 0.2s ease;
    }
    .faq-details[open] .faq-chevron {
        transform: rotate(180deg);
    }
    .faq-content {
        padding: 0 20px 16px 20px;
        font-size: 14px;
        color: var(--ink-500);
        line-height: 1.6;
        border-top: 1px solid transparent;
    }
    .faq-details[open] .faq-content {
        border-top-color: rgba(0, 0, 0, 0.03);
    }

    .no-results-msg {
        text-align: center;
        padding: 40px 20px;
        color: var(--ink-500);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Layout spacing utilities */
    .mb-24 { margin-bottom: 24px; }
    .mb-16 { margin-bottom: 16px; }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Help Center</h1>
            <p class="page-head__subtitle">Find answers to common questions, view tutorials, and contact support.</p>
        </div>
    </div>

    <div class="help-search-container mb-24">
        <div class="search-bar-wrap">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="search-icon"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="portalFaqSearch" placeholder="Search for questions (e.g. password, connection, mobile)...">
        </div>
    </div>

    <div class="help-grid">
        <!-- Left side: support contact & useful resources -->
        <div class="help-sidebar-col">
            <div class="card card-pad mb-24 support-card">
                <div class="support-icon-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 2-3 4"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <h3>Still need help?</h3>
                <p>Our support team is online 24/7 to resolve any test or platform issues.</p>
                <a href="mailto:support@examora.edu" class="btn btn-primary btn-block">
                    Contact Support
                </a>
            </div>

            <div class="resources-stack">
                <div class="card card-pad resource-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="res-icon"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                    <div>
                        <h4>Video Tutorials</h4>
                        <p>Visual guides to walk you through all key platform features.</p>
                        <a href="#" class="res-link">Watch Now &rarr;</a>
                    </div>
                </div>
                
                <div class="card card-pad resource-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="res-icon"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <div>
                        <h4>Documentation</h4>
                        <p>Detailed articles on navigation, settings, and requirements.</p>
                        <a href="#" class="res-link">View Docs &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right side: FAQ Accordion -->
        <div class="help-main-col">
            <div class="card card-pad">
                <h3 class="mb-16">Frequently Asked Questions</h3>
                <div class="faq-accordion" id="portalFaqList">
                    @php
                        $faqs = [
                            [
                                'q' => 'How do I reset my institutional password?',
                                'a' => "To reset your password, click the 'Forgot Password' link on the login screen. You'll receive a reset link at your registered institutional email — it expires after 30 minutes for security.",
                            ],
                            [
                                'q' => 'What happens if my internet disconnects during an exam?',
                                'a' => "Examora features an 'Offline Continuity' mode. Your progress is saved locally and re-synced automatically once your connection returns, so you won't lose answered questions. The exam timer continues to run server-side regardless of your connection.",
                            ],
                            [
                                'q' => 'How can I view my detailed performance analytics?',
                                'a' => "Navigate to the 'Exams' tab in your dashboard and select 'Completed'. Click any exam to see your full score breakdown, or visit your Performance page for a history across every subject you've taken exams in.",
                            ],
                            [
                                'q' => 'Are my exams compatible with mobile devices?',
                                'a' => "Yes, Examora is fully responsive. However, for proctored exams, we highly recommend using a desktop or laptop for the most stable experience, since some exams may require a webcam or a wider screen for the question navigator.",
                            ],
                        ];
                    @endphp
                    @foreach($faqs as $i => $faq)
                        <details class="faq-details" id="faq-{{ $i }}" {{ $i === 0 ? 'open' : '' }}>
                            <summary class="faq-summary">
                                <span class="faq-q-text">{{ $faq['q'] }}</span>
                                <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                            </summary>
                            <div class="faq-content">
                                <p>{{ $faq['a'] }}</p>
                            </div>
                        </details>
                    @endforeach
                    <div class="no-results-msg" id="portalNoResults" style="display: none;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 48px; height: 48px; color: var(--ink-400); margin-bottom: 12px;"><circle cx="12" cy="12" r="10"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                        <p>No questions match your search.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('portalFaqSearch');
        const items = document.querySelectorAll('.faq-details');
        const noResults = document.getElementById('portalNoResults');

        searchInput.addEventListener('input', () => {
            const term = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;
            
            items.forEach(item => {
                const questionText = item.querySelector('.faq-q-text').textContent.toLowerCase();
                const answerText = item.querySelector('.faq-content').textContent.toLowerCase();
                const match = questionText.includes(term) || answerText.includes(term);
                
                item.style.display = match ? '' : 'none';
                if (match) {
                    visibleCount++;
                }
            });
            
            noResults.style.display = visibleCount === 0 ? 'flex' : 'none';
        });
    });
</script>
@endpush
