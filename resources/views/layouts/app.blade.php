<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BugTrack') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">

        <script>
            (function () {
                const saved = localStorage.getItem('bugtrack_theme');
                if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.setAttribute('data-bs-theme', 'dark');
                }
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-vh-100" x-data="{
        sidebarOpen: false,
        darkMode: document.documentElement.getAttribute('data-bs-theme') === 'dark',
        toggleTheme() {
            this.darkMode = !this.darkMode;
            const theme = this.darkMode ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('bugtrack_theme', theme);
        }
    }">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen"
             x-cloak
             x-transition.opacity
             @click="sidebarOpen = false"
             class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-lg-none"
             style="z-index: 1035;"></div>

        <!-- Left Sidebar Navigation -->
        @include('layouts.navigation')

        <!-- Main Shell -->
        <div class="bt-main-shell d-flex flex-column min-vh-100">
            <!-- Sticky Top Header Wrapper -->
            <div class="sticky-top" style="z-index: 1020;">
                <!-- Mobile Top Bar -->
                <div class="bg-white border-bottom d-flex align-items-center justify-content-between px-3 py-2 d-lg-none">
                    <button type="button" @click="sidebarOpen = true" class="btn btn-sm btn-light border-0">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white" style="width: 28px; height: 28px; background: var(--bt-primary);">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </span>
                        <span class="font-display fw-bold">BugTrack</span>
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" @click="toggleTheme()" class="btn btn-sm btn-outline-secondary rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;" :title="darkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'" aria-label="Toggle dark mode">
                            <svg x-show="!darkMode" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                            <svg x-show="darkMode" x-cloak width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </button>
                        <a href="{{ route('tickets.index', ['create' => 1]) }}" class="btn btn-sm btn-indigo rounded-3" title="New Ticket">+</a>
                    </div>
                </div>

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white bg-opacity-95 border-bottom" style="backdrop-filter: blur(8px);">
                        <div class="container-xl py-4 px-3 px-sm-4 d-flex align-items-center justify-content-between gap-3">
                            <div class="flex-grow-1">
                                {{ $header }}
                            </div>
                            <button type="button" @click="toggleTheme()" class="btn btn-outline-secondary btn-sm rounded-3 d-none d-lg-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;" :title="darkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'" aria-label="Toggle dark mode">
                                <svg x-show="!darkMode" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                                </svg>
                                <svg x-show="darkMode" x-cloak width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </button>
                        </div>
                    </header>
                @endisset
            </div>

            <!-- Page Content -->
            <main class="flex-grow-1 animate-enter">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
