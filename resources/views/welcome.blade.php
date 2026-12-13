<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>BugTrack — IT Support &amp; QA Bug Tracker</title>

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
    <body class="d-flex flex-column min-vh-100" x-data="{
        darkMode: document.documentElement.getAttribute('data-bs-theme') === 'dark',
        focusedSection: '',
        activeNav: '',
        highlightTimer: null,
        toggleTheme() {
            this.darkMode = !this.darkMode;
            const theme = this.darkMode ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('bugtrack_theme', theme);
        },
        scrollToSection(id) {
            const el = document.getElementById(id);
            if (!el) return;
            this.activeNav = id;
            if (id === 'workflow') {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                const nav = document.querySelector('nav.sticky-top');
                const offset = (nav ? nav.offsetHeight : 64) + 16;
                const top = el.getBoundingClientRect().top + window.scrollY - offset;
                window.scrollTo({ top, behavior: 'smooth' });
            }
            if (this.highlightTimer) {
                clearTimeout(this.highlightTimer);
            }
            this.focusedSection = '';
            requestAnimationFrame(() => {
                this.focusedSection = id;
                this.highlightTimer = setTimeout(() => {
                    if (this.focusedSection === id) {
                        this.focusedSection = '';
                    }
                }, 1200);
            });
            if (window.location.hash) {
                history.replaceState(null, '', window.location.pathname + window.location.search);
            }
        }
    }">
        <!-- Sticky Top Navbar -->
        <nav class="navbar navbar-expand-md bg-white border-bottom sticky-top">
            <div class="container-xl py-1">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold font-display" href="/">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm" style="width: 36px; height: 36px; background: var(--bt-primary);">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </span>
                    <span>BugTrack</span>
                </a>

                <div class="d-none d-md-flex align-items-center gap-3">
                    <a href="#features" @click.prevent="scrollToSection('features')" class="nav-link px-2 py-1 rounded-2" :class="[activeNav === 'features' ? 'text-indigo fw-semibold' : 'text-secondary fw-medium', focusedSection === 'features' ? 'bt-nav-flash' : '']">Features</a>
                    <a href="#roles" @click.prevent="scrollToSection('roles')" class="nav-link px-2 py-1 rounded-2" :class="[activeNav === 'roles' ? 'text-indigo fw-semibold' : 'text-secondary fw-medium', focusedSection === 'roles' ? 'bt-nav-flash' : '']">Roles &amp; RBAC</a>
                    <a href="#workflow" @click.prevent="scrollToSection('workflow')" class="nav-link px-2 py-1 rounded-2" :class="[activeNav === 'workflow' ? 'text-indigo fw-semibold' : 'text-secondary fw-medium', focusedSection === 'workflow' ? 'bt-nav-flash' : '']">Workflow</a>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light fw-semibold">Dashboard</a>
                        <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-indigo rounded-3 px-3">Open Tickets</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-light fw-semibold">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-sm btn-indigo rounded-3 px-3">Get Started</a>
                        @endif
                    @endauth
                    <button type="button" @click="toggleTheme()" class="btn btn-outline-secondary btn-sm rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;" :title="darkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'" aria-label="Toggle dark mode">
                        <svg x-show="!darkMode" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="darkMode" x-cloak width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1">
            <!-- Hero Section -->
            <section class="py-5 my-lg-4">
                <div class="container-xl">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6 animate-enter">
                            <span class="badge rounded-pill bg-indigo-soft px-3 py-2 mb-3 fw-semibold">
                                Built for QA, Developers &amp; IT Support
                            </span>
                            <h1 class="font-display display-5 fw-bold mb-3" style="line-height: 1.12;">
                                Ship Cleaner Software. Track Every Bug From Report to Retest.
                            </h1>
                            <p class="lead fs-6 text-secondary mb-4" style="max-width: 520px;">
                                BugTrack brings structured issue reporting, role-based triage, developer assignments, and automatic activity history into one fast Laravel workspace.
                            </p>

                            <div class="d-flex flex-wrap gap-2 mb-4">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="btn btn-indigo btn-lg rounded-3 px-4 fs-6">
                                        Go to Dashboard &rarr;
                                    </a>
                                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-lg rounded-3 px-4 fs-6">
                                        View Ticket Board
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="btn btn-indigo btn-lg rounded-3 px-4 fs-6">
                                        Start Tracking Bugs &rarr;
                                    </a>
                                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg rounded-3 px-4 fs-6">
                                        Sign In
                                    </a>
                                @endauth
                            </div>

                            <div class="d-flex flex-wrap gap-4 small text-secondary fw-medium">
                                <span><span class="text-success fw-bold">&#10003;</span> Role-Based Access Control</span>
                                <span><span class="text-success fw-bold">&#10003;</span> Auto Status &amp; Assignment History</span>
                                <span><span class="text-success fw-bold">&#10003;</span> 49 Automated Tests</span>
                            </div>
                        </div>

                        <!-- SaaS Workspace Preview -->
                        <div class="col-lg-6 animate-enter-delay-2">
                            <div class="bt-card shadow overflow-hidden animate-float">
                                <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between" style="background-color: #f2f3ff;">
                                    <div class="d-flex gap-1">
                                        <span class="rounded-circle bg-danger d-inline-block" style="width: 10px; height: 10px;"></span>
                                        <span class="rounded-circle bg-warning d-inline-block" style="width: 10px; height: 10px;"></span>
                                        <span class="rounded-circle bg-success d-inline-block" style="width: 10px; height: 10px;"></span>
                                    </div>
                                    <span class="small fw-semibold text-secondary">BugTrack &middot; Live Workspace</span>
                                    <span class="badge rounded-pill bg-indigo-soft">v2.0</span>
                                </div>

                                <div class="p-4">
                                    <div class="row g-2 mb-4">
                                        <div class="col-3">
                                            <div class="p-2 border rounded-3 bg-light">
                                                <div class="text-uppercase text-secondary fw-semibold" style="font-size: 10px;">Total</div>
                                                <div class="fs-5 fw-bold">24</div>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="p-2 border rounded-3 bt-preview-open">
                                                <div class="text-uppercase text-secondary fw-semibold" style="font-size: 10px;">Open</div>
                                                <div class="fs-5 fw-bold text-primary">8</div>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="p-2 border rounded-3 bt-preview-active">
                                                <div class="text-uppercase text-secondary fw-semibold" style="font-size: 10px;">Active</div>
                                                <div class="fs-5 fw-bold" style="color: #9333ea;">6</div>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="p-2 border rounded-3 bt-preview-resolved">
                                                <div class="text-uppercase text-secondary fw-semibold" style="font-size: 10px;">Resolved</div>
                                                <div class="fs-5 fw-bold text-success">10</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column gap-2 mb-3">
                                        <div class="p-3 rounded-3 border d-flex align-items-center justify-content-between gap-2 bt-preview-row-highlight">
                                            <div class="text-truncate">
                                                <div class="fw-semibold small text-truncate">#104 &middot; Empty Password Login Validation</div>
                                                <div class="text-secondary" style="font-size: 12px;">Security &middot; Assigned to Dev User</div>
                                            </div>
                                            <div class="d-flex gap-1 flex-shrink-0">
                                                <span class="badge rounded-pill badge-soft-danger">High</span>
                                                <span class="badge rounded-pill badge-soft-purple">In Progress</span>
                                            </div>
                                        </div>

                                        <div class="p-3 rounded-3 border bg-white d-flex align-items-center justify-content-between gap-2">
                                            <div class="text-truncate">
                                                <div class="fw-semibold small text-truncate">#103 &middot; Login Button Unresponsive on Mobile</div>
                                                <div class="text-secondary" style="font-size: 12px;">UI/UX &middot; Reported by QA Reporter</div>
                                            </div>
                                            <div class="d-flex gap-1 flex-shrink-0">
                                                <span class="badge rounded-pill badge-soft-warning">Medium</span>
                                                <span class="badge rounded-pill badge-soft-primary">Open</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="p-3 rounded-3 bg-light border small">
                                        <span class="fw-semibold">Dev User</span> <span class="text-secondary">logged an automatic update:</span>
                                        <div class="text-secondary mt-1">Changed Status from &ldquo;Open&rdquo; to &ldquo;In Progress&rdquo;.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Roles & RBAC Section -->
            <section id="roles" class="py-5 bg-white border-top border-bottom">
                <div class="container-xl py-3" :class="{ 'bt-section-highlight': focusedSection === 'roles' }">
                    <div class="mb-4" style="max-width: 640px;">
                        <p class="text-uppercase fw-semibold text-indigo small mb-1">Role-Based Access Control</p>
                        <h2 class="font-display fw-bold h3">Every Team Member Sees Exactly What They Need</h2>
                        <p class="text-secondary small mb-0">Strict server-side authorization keeps bug triage clean, secure, and accountable across all three roles.</p>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-4 animate-enter-delay-1">
                            <div class="p-4 rounded-4 border bg-light bg-opacity-50 h-100 card-hover">
                                <span class="badge rounded-pill badge-soft-danger mb-3">Admin</span>
                                <h3 class="font-display h5 fw-bold">Full Workspace Control</h3>
                                <ul class="list-unstyled small text-secondary mb-0 d-flex flex-column gap-2 mt-3">
                                    <li>&bull; View, edit, assign, and delete any ticket</li>
                                    <li>&bull; Assign developers to incoming issues</li>
                                    <li>&bull; Manage users, roles, and dynamic categories</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-4 animate-enter-delay-2">
                            <div class="p-4 rounded-4 border bg-light bg-opacity-50 h-100 card-hover">
                                <span class="badge rounded-pill badge-soft-primary mb-3">Developer</span>
                                <h3 class="font-display h5 fw-bold">Focused Triage &amp; Fixes</h3>
                                <ul class="list-unstyled small text-secondary mb-0 d-flex flex-column gap-2 mt-3">
                                    <li>&bull; View all tickets &amp; filter &ldquo;Assigned to Me&rdquo;</li>
                                    <li>&bull; Update ticket Status (Open &rarr; In Progress &rarr; Resolved)</li>
                                    <li>&bull; Post fix notes without altering original reports</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-4 animate-enter-delay-3">
                            <div class="p-4 rounded-4 border bg-light bg-opacity-50 h-100 card-hover">
                                <span class="badge rounded-pill bg-indigo-soft mb-3">Reporter</span>
                                <h3 class="font-display h5 fw-bold">Isolated Bug Reporting</h3>
                                <ul class="list-unstyled small text-secondary mb-0 d-flex flex-column gap-2 mt-3">
                                    <li>&bull; Create bugs with Category &amp; Priority</li>
                                    <li>&bull; View, edit, and delete only their own tickets</li>
                                    <li>&bull; Add QA retest notes on their reported issues</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Grid -->
            <section id="features" class="py-5">
                <div class="container-xl py-3" :class="{ 'bt-section-highlight': focusedSection === 'features' }">
                    <div class="mb-4">
                        <p class="text-uppercase fw-semibold text-indigo small mb-1">Capabilities</p>
                        <h2 class="font-display fw-bold h3">Designed for Real-World QA &amp; Engineering Workflows</h2>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-6 col-lg-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <h3 class="font-display h6 fw-bold">Analytics Dashboard</h3>
                                <p class="small text-secondary mb-0 mt-2">Clickable KPI summary cards, Priority and Category breakdowns, and a live recent activity feed.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <h3 class="font-display h6 fw-bold">Search &amp; Multi-Filter</h3>
                                <p class="small text-secondary mb-0 mt-2">Search by ticket title and filter across Status, Priority, Category, and Assigned to Me with pagination.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <h3 class="font-display h6 fw-bold">Quick-View Row Popup</h3>
                                <p class="small text-secondary mb-0 mt-2">Click any ticket row to inspect its full description, timeline, and comments in a clean modal.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <h3 class="font-display h6 fw-bold">Auto Audit &amp; Timeline</h3>
                                <p class="small text-secondary mb-0 mt-2">Every Status, Priority, and Assignee change is recorded automatically alongside QA retest comments.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <h3 class="font-display h6 fw-bold">Dynamic Categories</h3>
                                <p class="small text-secondary mb-0 mt-2">Admins can add or remove categories like Software, Hardware, Network, UI/UX, Database, and Security.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <h3 class="font-display h6 fw-bold">Verified by PHPUnit</h3>
                                <p class="small text-secondary mb-0 mt-2">Covered by 49 automated feature tests verifying RBAC rules, validation, filtering, and security.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Workflow CTA Banner -->
            <section id="workflow" class="pt-4 pb-5 mb-5">
                <div class="container-xl">
                    <div class="bt-hero-gradient text-white rounded-4 p-4 p-sm-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4 shadow" :class="{ 'bt-section-highlight': focusedSection === 'workflow' }">
                        <div>
                            <p class="text-uppercase small fw-semibold text-white-50 mb-1">Simple Bug Lifecycle</p>
                            <h2 class="font-display h3 fw-bold mb-2">Open &rarr; In Progress &rarr; Resolved</h2>
                            <p class="small text-white-50 mb-0">Ready to log an issue, assign a developer, or verify a fix? Jump into the workspace now.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                            @auth
                                <a href="{{ route('tickets.index', ['create' => 1]) }}" class="btn btn-light text-indigo fw-semibold rounded-3 px-4">+ Create New Ticket</a>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-light fw-semibold rounded-3 px-4">Open Dashboard</a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-light text-indigo fw-semibold rounded-3 px-4">Create Account</a>
                                <a href="{{ route('login') }}" class="btn btn-outline-light fw-semibold rounded-3 px-4">Sign In</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-top bg-white py-4 text-center small text-secondary">
            BugTrack &middot; IT Support &amp; QA Bug Tracker &middot; Built with Laravel {{ Illuminate\Foundation\Application::VERSION }} &amp; Bootstrap 5
        </footer>
    </body>
</html>
