(function () {
    'use strict';

    var toast = document.getElementById('toast');
    var toastMessage = document.getElementById('toastMessage');
    var toastTimer;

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

    var logoutDialog = document.getElementById('logoutDialog');
    var cancelLogout = document.getElementById('cancelLogout');
    var confirmLogout = document.getElementById('confirmLogout');
    var logoutForm = null;

    document.querySelectorAll('[data-confirm-logout]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            logoutForm = form;

            if (logoutDialog && typeof logoutDialog.showModal === 'function') {
                logoutDialog.showModal();
            } else if (window.confirm(window.AdminUi
                ? window.AdminUi.t('Are you sure you want to sign out?')
                : 'Are you sure you want to sign out?')) {
                form.submit();
            }
        });
    });

    if (logoutDialog && cancelLogout && confirmLogout) {
        cancelLogout.addEventListener('click', function () {
            logoutDialog.close();
            logoutForm = null;
        });

        confirmLogout.addEventListener('click', function () {
            if (logoutForm) {
                logoutDialog.close();
                logoutForm.submit();
            }
        });

        logoutDialog.addEventListener('click', function (event) {
            if (event.target === logoutDialog) {
                logoutDialog.close();
                logoutForm = null;
            }
        });
    }

    var sidebar = document.getElementById('sidebar');
    var backdrop = document.getElementById('sidebarBackdrop');
    var menuToggle = document.getElementById('menuToggle');

    if (sidebar && backdrop && menuToggle) {
        function setMenuOpen(isOpen) {
            sidebar.classList.toggle('is-open', isOpen);
            backdrop.classList.toggle('is-open', isOpen);
            menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
        }

        menuToggle.addEventListener('click', function () {
            setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
        });

        backdrop.addEventListener('click', function () {
            setMenuOpen(false);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setMenuOpen(false);
                if (toast) {
                    toast.classList.remove('visible');
                }
            }
        });
    }
}());
