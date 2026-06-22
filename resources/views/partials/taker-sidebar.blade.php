<aside class="sidebar">
    <nav class="sidebar__nav">
        <a href="{{ route('taker.dashboard') }}"
           class="nav-link {{ request()->routeIs('taker.dashboard') ? 'is-active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 9.5 12 3l9 6.5"/><path d="M5 9.5V21h14V9.5"/>
            </svg>
            <span class="nav-label">Home</span>
        </a>
        <a href="{{ route('taker.subjects.index') }}"
           class="nav-link {{ request()->routeIs('taker.subjects.*') ? 'is-active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
            <span class="nav-label">Classes</span>
        </a>
        <a href="{{ route('taker.exams.index') }}"
           class="nav-link {{ request()->routeIs('taker.exams.index', 'taker.exams.instructions', 'taker.exams.live') ? 'is-active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 11l3 3L22 4"/>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
            </svg>
            <span class="nav-label">All Exams</span>
        </a>
        <a href="{{ route('taker.performance') }}"
           class="nav-link {{ request()->routeIs('taker.performance', 'taker.exams.result', 'taker.exams.review') ? 'is-active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3v18h18"/><path d="M7 14l4-5 3 3 5-7"/>
            </svg>
            <span class="nav-label">Performance</span>
        </a>
    </nav>

    <div class="sidebar__footer">
        <a href="{{ Route::has('help.center.portal') ? route('help.center.portal') : '#' }}"
           class="nav-link {{ request()->routeIs('help.center.portal') ? 'is-active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 2-3 4"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <span class="nav-label">Help Center</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link is-danger" style="border:none;background:none;width:100%;text-align:left;cursor:pointer;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                <span class="nav-label">Logout</span>
            </button>
        </form>
    </div>
</aside>

{{-- Logout Confirmation Modal --}}
<div id="logout-confirm-modal" class="modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 41, 58, 0.4); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.25s ease;">
    <div class="modal-content" style="background: white; border-radius: var(--radius-lg, 18px); padding: 32px 28px; width: 100%; max-width: 400px; box-shadow: var(--shadow-pop, 0 10px 30px rgba(11, 58, 68, 0.18)); text-align: center; transform: scale(0.9); transition: transform 0.25s ease;">
        <div style="background: var(--red-bg, #fbe2e2); color: var(--red-fg, #b5302f); width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
        </div>
        <h3 style="font-size: 18px; font-weight: 800; color: var(--ink-900, #15293a); margin-top: 0; margin-bottom: 8px; font-family: inherit;">Are you sure you want to logout?</h3>
        <p style="color: var(--ink-500, #5b7184); font-size: 14px; margin-top: 0; margin-bottom: 24px;">You will need to sign in again to access your classes and exams.</p>
        <div style="display: flex; gap: 12px; justify-content: center;">
            <button type="button" id="btn-logout-cancel" class="btn btn-outline" style="flex: 1; justify-content: center; height: 42px; font-weight: 600; cursor: pointer;">No, Stay</button>
            <button type="button" id="btn-logout-confirm" class="btn btn-danger" style="flex: 1; justify-content: center; height: 42px; font-weight: 600; background-color: var(--red-fg, #b5302f); color: white; border-color: var(--red-fg, #b5302f); cursor: pointer;">Yes, Logout</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const logoutForm = document.querySelector('form[action="{{ route('logout') }}"]');
        if (!logoutForm) return;

        const logoutBtn = logoutForm.querySelector('button[type="submit"]');
        const modal = document.getElementById('logout-confirm-modal');
        const btnCancel = document.getElementById('btn-logout-cancel');
        const btnConfirm = document.getElementById('btn-logout-confirm');
        const modalContent = modal.querySelector('.modal-content');

        // intercept logout button click
        logoutBtn.addEventListener('click', function (e) {
            e.preventDefault();
            
            // Show modal
            modal.style.display = 'flex';
            // Trigger reflow to run transition
            void modal.offsetWidth;
            
            modal.style.opacity = '1';
            modalContent.style.transform = 'scale(1)';
        });

        // Close/Cancel modal
        function closeModal() {
            modal.style.opacity = '0';
            modalContent.style.transform = 'scale(0.9)';
            setTimeout(() => {
                modal.style.display = 'none';
            }, 250); // Match transition duration
        }

        btnCancel.addEventListener('click', closeModal);

        // Close when clicking outside of modal content
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Confirm logout
        btnConfirm.addEventListener('click', function () {
            logoutForm.submit();
        });
    });
</script>
