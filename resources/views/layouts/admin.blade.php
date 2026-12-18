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
    <title>@yield('page-title', 'Dashboard') | E-Store Admin</title>
    @if (request()->routeIs('dashboard'))
        <style>{!! file_get_contents(resource_path('views/admin/dashboard/styles.css')) !!}</style>
    @else
        <style>{!! file_get_contents(resource_path('views/layouts/admin.css')) !!}</style>
    @endif
    <style>{!! file_get_contents(resource_path('views/layouts/search.css')) !!}</style>
    @stack('styles')
    <style>{!! file_get_contents(resource_path('views/layouts/admin-theme.css')) !!}</style>
</head>

<body class="{{ request()->routeIs('dashboard') ? '' : 'admin-body' }}">
    @yield('icon-sprite')
    <div class="{{ request()->routeIs('dashboard') ? 'app-shell' : 'admin-layout' }}">
        <x-admin.sidebar />
        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
        <main class="main">
            <x-admin.header />
            <div class="content">
                @yield('content')
            </div>
            @unless (request()->routeIs('dashboard'))
                <x-admin.footer />
            @endunless
        </main>
    </div>
    @if (request()->routeIs('dashboard'))
        <x-admin.footer />
    @else
        <script>{!! file_get_contents(resource_path('views/layouts/admin.js')) !!}</script>
    @endif
    <script>{!! file_get_contents(resource_path('views/layouts/search.js')) !!}</script>
    <script>{!! file_get_contents(resource_path('views/layouts/admin-ui.js')) !!}</script>
    @stack('scripts')
</body>

</html>