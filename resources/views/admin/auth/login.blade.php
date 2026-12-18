<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b7285">
    <script>
        (function () {
            var theme = localStorage.getItem('admin-theme');
            var language = localStorage.getItem('admin-language');
            document.documentElement.dataset.theme = theme === 'dark' ? 'dark' : 'light';
            document.documentElement.lang = language === 'km' ? 'km' : 'en';
        }());
    </script>
    <title>Sign in | E-Store Admin</title>
    <style>{!! file_get_contents(resource_path('views/admin/auth/styles.css')) !!}</style>
    <style>{!! file_get_contents(resource_path('views/layouts/admin-theme.css')) !!}</style>
</head>

<body>
    <main class="login-shell">
        <div class="admin-preference-controls login-preferences" aria-label="Display preferences">
            <button class="admin-preference-theme" id="themeToggle" type="button" data-ui-control>
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
                </svg>
                <span class="admin-preference-theme-label">Switch to dark mode</span>
            </button>
            <label class="admin-preference-language">
                <span>Language</span>
                <select id="languageSelect" data-ui-control aria-label="Language">
                    <option value="en">English</option>
                    <option value="km">ខ្មែរ</option>
                </select>
            </label>
        </div>
        <a class="brand" href="{{ route('login') }}" aria-label="E-Store Admin sign in">
            <span class="brand-mark">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 10v10h18V10M2 4h20l-2 6H4L2 4Z" />
                    <path d="M9 20v-6h6v6M4 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0" />
                </svg>
            </span>
            <span class="brand-name">e<span>store</span></span>
        </a>
        <section class="card" aria-labelledby="login-title">
            <div class="eyebrow">Store workspace</div>
            <h1 id="login-title">Welcome back</h1>
            <p class="intro">Sign in to manage your store and continue where you left off.</p>

            @if ($loginEmails->isNotEmpty())
                <section class="login-account-list" aria-label="Available account emails">
                    <h2>Account emails</h2>
                    <ul>
                        @foreach ($loginEmails as $loginEmail)
                            <li>{{ $loginEmail }}</li>
                        @endforeach
                    </ul>
                </section>
            @endif

            @if ($errors->any())
            <div class="alert" role="alert">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 8v5M12 16h.01" />
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-fields">
                    <div>
                        <label class="field-label" for="email">Email address</label>
                        <div class="input-wrap">
                            <input id="email" name="email" type="email" value="{{ old('email') }}"
                                autocomplete="username" inputmode="email" placeholder="you@store.com" required autofocus
                                aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                aria-describedby="email-error">
                        </div>
                        @error('email')
                        <p class="field-error" id="email-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="field-label" for="password">Password</label>
                        <div class="input-wrap">
                            <input class="password-input" id="password" name="password" type="password"
                                autocomplete="current-password" placeholder="Enter your password" required
                                aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                                aria-describedby="password-error">
                            <button class="toggle-password" id="togglePassword" type="button" aria-label="Show password"
                                aria-pressed="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                        <p class="field-error" id="password-error">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="form-options">
                        <label class="remember-label" for="remember">
                            <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                            Remember me
                        </label>
                    </div>
                    <button class="submit-button" type="submit">
                        Sign in
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </button>
                </div>
            </form>

            <p class="security-note">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                Your account is protected with secure sign-in.
            </p>
        </section>
        <p class="footer">E-Store Admin · Authorized store team members only</p>
    </main>
    <script>{!! file_get_contents(resource_path('views/admin/auth/scripts.js')) !!}</script>
    <script>{!! file_get_contents(resource_path('views/layouts/admin-ui.js')) !!}</script>
</body>

</html>