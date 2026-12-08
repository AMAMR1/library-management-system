<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Library Management System') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="landing-body" x-data="appShell" x-init="init()">
    <main class="landing">
        <header class="landing-bar">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg>
                </span>
                <span>Library<span class="brand-accent">Pro</span></span>
            </a>
            <div class="cluster">
                <button type="button" class="icon-button" @click="toggleTheme()" :aria-label="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'">
                    <svg x-show="theme === 'light'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 3v2m0 14v2M5.6 5.6l1.4 1.4m10 10 1.4 1.4M3 12h2m14 0h2M5.6 18.4 7 17m10-10 1.4-1.4"/></svg>
                    <svg x-show="theme === 'dark'" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.5 15.5A8.5 8.5 0 0 1 8.5 3.5 8.5 8.5 0 1 0 20.5 15.5Z"/></svg>
                </button>
                @auth
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">Open dashboard</a>
                @else
                    @if (Route::has('login'))<a class="btn btn-secondary" href="{{ route('login') }}">Sign in</a>@endif
                    @if (Route::has('register'))<a class="btn btn-primary" href="{{ route('register') }}">Create account</a>@endif
                @endauth
            </div>
        </header>

        <section class="landing-hero">
            <p class="eyebrow">Library management, made clear</p>
            <h1>A calmer way to manage your library.</h1>
            <p class="lead">Keep your catalog, members, and circulation organized in one focused workspace.</p>
            <div class="shortcut-row">
                @auth
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">Go to dashboard</a>
                @else
                    @if (Route::has('login'))<a class="btn btn-primary" href="{{ route('login') }}">Sign in to your library</a>@endif
                @endauth
            </div>
        </section>

        <section class="landing-points" aria-label="Library workspace features">
            <article><h2>Know your collection</h2><p>Browse the catalog and see which titles are available or checked out.</p></article>
            <article><h2>Keep member records together</h2><p>Find member details and their current loans from one place.</p></article>
            <article><h2>Track every loan</h2><p>Review borrowing and return activity with a clear history.</p></article>
        </section>
    </main>
</body>
</html>
