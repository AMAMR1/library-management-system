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
<body x-data="appShell" x-init="init()" @keydown.escape.window="closeSidebar()">
    @php
        $routeTitles = [
            'dashboard' => ['Dashboard', 'Collection overview'],
            'books.index' => ['Books', 'Search and manage the catalog'],
            'books.create' => ['Add book', 'Create a catalog record'],
            'books.edit' => ['Edit book', 'Update catalog details'],
            'books.show' => ['Book details', 'Borrow or return this title'],
            'members.index' => ['Members', 'People registered with the library'],
            'members.create' => ['Add member', 'Register a new member'],
            'members.edit' => ['Edit member', 'Update member details'],
            'members.show' => ['Member details', 'Profile and current books'],
            'borrowings.history' => ['Borrowing history', 'Loans and returns'],
            'profile.edit' => ['Profile', 'Account settings'],
        ];
        $currentTitle = $routeTitles[Route::currentRouteName()] ?? ['Library', 'Library Management System'];
    @endphp

    <a class="skip-link" href="#main-content">Skip to content</a>

    <div class="app-shell">
        @include('layouts.navigation')

        <div class="app-main">
            <header class="app-topbar">
                <div class="topbar-start">
                    <button
                        type="button"
                        class="icon-button nav-toggle"
                        @click="sidebarOpen = !sidebarOpen"
                        aria-label="Open navigation"
                        aria-controls="app-sidebar"
                        :aria-expanded="sidebarOpen.toString()"
                    >
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </button>

                    <div>
                        <h1 class="topbar-title">{{ $currentTitle[0] }}</h1>
                        <p class="topbar-subtitle">{{ $currentTitle[1] }}</p>
                    </div>
                </div>

                <div class="topbar-end">
                    <button
                        type="button"
                        class="icon-button"
                        @click="toggleTheme()"
                        :aria-label="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
                        :title="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
                    >
                        <svg x-show="theme === 'light'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 3v2m0 14v2M5.6 5.6l1.4 1.4m10 10 1.4 1.4M3 12h2m14 0h2M5.6 18.4 7 17m10-10 1.4-1.4"/>
                        </svg>
                        <svg x-show="theme === 'dark'" x-cloak viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M20.5 15.5A8.5 8.5 0 0 1 8.5 3.5 8.5 8.5 0 1 0 20.5 15.5Z"/>
                        </svg>
                    </button>

                    @auth
                        <a href="{{ route('profile.edit') }}" class="user-chip">
                            <span class="user-meta">
                                <span class="user-name">{{ Auth::user()->name }}</span>
                                <span class="user-role">{{ Auth::user()->is_admin ? 'Administrator' : 'Library user' }}</span>
                            </span>
                            <span class="avatar" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </a>
                    @endauth
                </div>
            </header>

            <main id="main-content" class="app-content">
                @isset($header)
                    <div class="page-toolbar">{{ $header }}</div>
                @endisset

                @isset($slot)
                    {{ $slot }}
                @endisset

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
