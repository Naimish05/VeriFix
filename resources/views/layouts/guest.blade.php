<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BugTrack') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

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
        darkMode: document.documentElement.getAttribute('data-bs-theme') === 'dark',
        toggleTheme() {
            this.darkMode = !this.darkMode;
            const theme = this.darkMode ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('bugtrack_theme', theme);
        }
    }">
        <div class="container-fluid p-0 min-vh-100">
            <div class="row g-0 min-vh-100">
                <!-- Left Brand Panel -->
                <div class="d-none d-lg-flex col-lg-5 bt-hero-gradient text-white p-5 flex-column justify-content-between">
                    <div>
                        <a href="/" class="d-inline-flex align-items-center gap-2 text-decoration-none text-white">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white bg-opacity-10 border border-white border-opacity-25" style="width: 40px; height: 40px;">
                                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </span>
                            <span class="font-display fs-5 fw-bold">BugTrack</span>
                        </a>
                    </div>

                    <div class="my-auto animate-enter">
                        <span class="badge rounded-pill bg-white bg-opacity-10 border border-white border-opacity-25 px-3 py-2 mb-3">
                            IT Support &amp; QA Workspace
                        </span>
                        <h1 class="font-display display-6 fw-bold mb-3">
                            Track, triage, and resolve bugs with clarity.
                        </h1>
                        <p class="text-white-50 mb-4" style="max-width: 420px;">
                            Built for Reporters, Developers, and Admins to collaborate from initial bug report through QA retest.
                        </p>

                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-3 bg-white bg-opacity-10 p-2">&#10003;</span>
                                <div>
                                    <div class="fw-semibold small">Role-Based Access Control</div>
                                    <div class="text-white-50" style="font-size: 12px;">Dedicated permissions for Admins, Developers, and Reporters.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-3 bg-white bg-opacity-10 p-2">&#10003;</span>
                                <div>
                                    <div class="fw-semibold small">Live Analytics &amp; Triage</div>
                                    <div class="text-white-50" style="font-size: 12px;">Clickable KPI cards, priority breakdowns, and instant filters.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge rounded-3 bg-white bg-opacity-10 p-2">&#10003;</span>
                                <div>
                                    <div class="fw-semibold small">Automatic Activity History</div>
                                    <div class="text-white-50" style="font-size: 12px;">Every status, priority, and assignee change is logged automatically.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-white-50 small">
                        BugTrack Workspace &middot; Issue &amp; QA Tracking
                    </div>
                </div>

                <!-- Right Form Panel -->
                <div class="col-12 col-lg-7 d-flex flex-column justify-content-center align-items-center p-4 p-sm-5 position-relative">
                    <button type="button" @click="toggleTheme()" class="btn btn-outline-secondary btn-sm rounded-3 position-absolute top-0 end-0 m-3 m-sm-4 d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" :title="darkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'" aria-label="Toggle dark mode">
                        <svg x-show="!darkMode" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="darkMode" x-cloak width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>
                    <a href="/" class="d-flex d-lg-none align-items-center gap-2 text-decoration-none text-dark mb-4">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm" style="width: 36px; height: 36px; background: var(--bt-primary);">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </span>
                        <span class="font-display fs-5 fw-bold">BugTrack</span>
                    </a>

                    <div class="bt-card p-4 p-sm-5 w-100 animate-enter-delay-1" style="max-width: 440px;">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
