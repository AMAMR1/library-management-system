
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="appTheme()" x-init="init()" :data-theme="theme">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Library Management System') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        function appTheme() {
            return {
                theme: localStorage.getItem('library-theme') || 'light',

                init() {
                    this.applyTheme();
                },

                toggleTheme() {
                    this.theme = this.theme === 'light' ? 'dark' : 'light';
                    localStorage.setItem('library-theme', this.theme);
                    this.applyTheme();
                },

                applyTheme() {
                    document.documentElement.setAttribute('data-theme', this.theme);
                }
            }
        }
    </script>
</head>

<body>
    <div class="app-shell" x-data="{ sidebarOpen: false }">

        @include('layouts.navigation')

        <div class="app-main">

            <header class="app-topbar">
                <div class="flex-between" style="width: 100%;">

                    <div style="display:flex; align-items:center; gap:14px;">
                        <button
                            type="button"
                            class="icon-button"
                            @click="sidebarOpen = !sidebarOpen"
                            aria-label="Toggle navigation"
                            aria-controls="app-sidebar"
                        >
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        <div>
                            <div style="font-weight:700; color:var(--text-primary);">
                                @yield('page-title', 'Library Dashboard')
                            </div>
                            <div class="text-muted" style="font-size:12px;">
                                Library Management System
                            </div>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; gap:10px;">

                        <button
                            type="button"
                            class="icon-button"
                            @click="toggleTheme()"
                            aria-label="Toggle color theme"
                            title="Toggle light/dark mode"
                        >
                            <svg x-show="theme === 'light'" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 3v2m0 14v2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42M3 12h2m14 0h2M5.64 18.36l1.42-1.42m9.88-9.88 1.42-1.42"/>
                                <circle cx="12" cy="12" r="4"/>
                            </svg>

                            <svg x-show="theme === 'dark'" x-cloak width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20.5 15.5A8.5 8.5 0 0 1 8.5 3.5 8.5 8.5 0 1 0 20.5 15.5Z"/>
                            </svg>
                        </button>

                        @auth
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="text-align:right;" class="user-name">
                                    <div style="font-size:13px; font-weight:650; color:var(--text-primary);">
                                        {{ Auth::user()->name }}
                                    </div>
                                    <div style="font-size:11px; color:var(--text-secondary);">
                                        {{ Auth::user()->is_admin ? 'Administrator' : 'Library User' }}
                                    </div>
                                </div>

                                <div style="width:36px; height:36px; border-radius:50%; background:var(--primary-soft); color:var(--primary); display:grid; place-items:center; font-weight:700;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            </div>
                        @endauth

                    </div>
                </div>
            </header>

            @isset($header)
                <div class="app-content" style="padding-bottom:0;">
                    {{ $header }}
                </div>
            @endisset

            <main class="app-content">
                @yield('content')
            </main>

        </div>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }

        @media (max-width: 480px) {
            .user-name {
                display: none;
            }
        }
    </style>
</body>
</html>
