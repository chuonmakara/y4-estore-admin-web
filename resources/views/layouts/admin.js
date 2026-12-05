(function () {
    'use strict';

    var sidebar = document.getElementById('sidebar');
    var backdrop = document.getElementById('sidebarBackdrop');
    var menuToggle = document.getElementById('menuToggle');
    var toast = document.getElementById('toast');
    var toastMessage = document.getElementById('toastMessage');
    var toastTimer;

    function setMenuOpen(isOpen) {
        if (!sidebar || !backdrop || !menuToggle) {
            return;
        }

        sidebar.classList.toggle('is-open', isOpen);
        backdrop.classList.toggle('is-open', isOpen);
        menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
    }

    if (menuToggle) {
        menuToggle.addEventListener('click', function () {
            setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            setMenuOpen(false);
        });
    }

    function showToast(message) {
        if (!toast || !toastMessage) {
            return;
        }

        toastMessage.textContent = message;
        toast.classList.add('visible');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(function () {
            toast.classList.remove('visible');
        }, 2600);
    }

    document.querySelectorAll('[data-toast]').forEach(function (button) {
        button.addEventListener('click', function () {
            showToast(button.getAttribute('data-toast'));
        });
    });

    document.querySelectorAll('[data-confirm-logout]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm('Are you sure you want to sign out?')) {
                event.preventDefault();
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setMenuOpen(false);
            if (toast) {
                toast.classList.remove('visible');
            }
        }
    });
}());
