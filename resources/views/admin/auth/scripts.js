(function () {
    'use strict';

    var password = document.getElementById('password');
    var toggle = document.getElementById('togglePassword');

    if (!password || !toggle) {
        return;
    }

    toggle.addEventListener('click', function () {
        var showPassword = password.type === 'password';
        password.type = showPassword ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
        toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
    });
}());
