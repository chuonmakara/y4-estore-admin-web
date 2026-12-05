@if (request()->routeIs('dashboard'))
    <div class="toast" id="toast" role="status" aria-live="polite"><svg class="icon">
            <use href="#icon-check"></use>
        </svg><span id="toastMessage"></span></div>
@else
    <footer class="admin-footer">
        <span>&copy; {{ now()->year }} E-Store Admin</span>
        <span>Authorized store team members only</span>
    </footer>
    <div class="admin-toast" id="toast" role="status" aria-live="polite">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="m5 12 4 4L19 6" />
        </svg>
        <span id="toastMessage"></span>
    </div>
@endif
