<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>VeriFix — IT Support &amp; QA Bug Tracker</title>

        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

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
        activeNav: '',
        previewStatus: 'In Progress',
        previewPrevStatus: 'Open',
        init() {
            const sections = ['roles', 'features', 'workflow'];
            const onScroll = () => {
                const scrollPos = window.scrollY + 140;
                if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 60) {
                    this.activeNav = 'workflow';
                    return;
                }
                let current = '';
                for (const id of sections) {
                    const el = document.getElementById(id);
                    if (el && el.offsetTop <= scrollPos) {
                        current = id;
                    }
                }
                this.activeNav = current;
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        },
        toggleTheme() {
            this.darkMode = !this.darkMode;
            const theme = this.darkMode ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', theme);
            localStorage.setItem('bugtrack_theme', theme);
        },
        cyclePreviewStatus() {
            const order = ['Open', 'In Progress', 'Resolved'];
            this.previewPrevStatus = this.previewStatus;
            const nextIndex = (order.indexOf(this.previewStatus) + 1) % order.length;
            this.previewStatus = order[nextIndex];
        },
        setPreviewStatus(status) {
            if (this.previewStatus === status) return;
            this.previewPrevStatus = this.previewStatus;
            this.previewStatus = status;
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
            if (window.location.hash) {
                history.replaceState(null, '', window.location.pathname + window.location.search);
            }
        }
    }">
        <!-- Sticky Glassmorphic Navbar -->
        <nav class="navbar navbar-expand-md sticky-top bt-glass-nav">
            <div class="container-xl py-1">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold font-display" href="/">
                    <x-brand-logo size="36" />
                    <span>VeriFix</span>
                </a>

                <div class="d-none d-md-flex align-items-center gap-3">
                    <a href="#roles" @click.prevent="scrollToSection('roles')" class="nav-link px-2 py-1 rounded-2" :class="activeNav === 'roles' ? 'text-emerald fw-semibold' : 'text-secondary fw-medium'">Roles &amp; RBAC</a>
                    <a href="#features" @click.prevent="scrollToSection('features')" class="nav-link px-2 py-1 rounded-2" :class="activeNav === 'features' ? 'text-emerald fw-semibold' : 'text-secondary fw-medium'">Features</a>
                    <a href="#workflow" @click.prevent="scrollToSection('workflow')" class="nav-link px-2 py-1 rounded-2" :class="activeNav === 'workflow' ? 'text-emerald fw-semibold' : 'text-secondary fw-medium'">Workflow</a>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-light fw-semibold">Dashboard</a>
                        <a href="{{ route('tickets.index') }}" class="btn btn-sm btn-emerald rounded-3 px-3">Open Tickets</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-light fw-semibold">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-sm btn-emerald rounded-3 px-3">Get Started</a>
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
            <!-- Split Hero Section -->
            <section class="py-5 py-lg-6">
                <div class="container-xl py-lg-4">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6 animate-enter">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                <span class="badge rounded-pill bg-emerald-soft px-3 py-2 fw-semibold">
                                    IT Support &amp; QA Engineering Workspace
                                </span>
                                <span class="badge rounded-pill bg-accent-soft px-3 py-2 fw-semibold">
                                    57 Automated Tests
                                </span>
                            </div>
                            <h1 class="font-display fw-bold display-5 lh-sm mb-3">
                                Ship Cleaner Releases with <span class="text-emerald">Structured Bug Triage.</span>
                            </h1>
                            <p class="lead text-secondary fs-6 mb-4">
                                VeriFix gives Admins, Developers, and QA Reporters a unified, role-aware workspace to log defects, assign owners, track live status transitions, and verify fixes with full audit history.
                            </p>

                            <div class="d-flex flex-wrap gap-3 mb-4">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="btn btn-emerald btn-lg rounded-3 px-4 fs-6">
                                        Open Dashboard &rarr;
                                    </a>
                                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-lg rounded-3 px-4 fs-6">
                                        Browse Tickets
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="btn btn-emerald btn-lg rounded-3 px-4 fs-6">
                                        Start Tracking Free &rarr;
                                    </a>
                                    <a href="#workflow" @click.prevent="scrollToSection('workflow')" class="btn btn-outline-secondary btn-lg rounded-3 px-4 fs-6">
                                        See Workflow
                                    </a>
                                @endauth
                            </div>

                            <div class="d-flex flex-wrap gap-4 small text-secondary fw-medium">
                                <span><span class="text-emerald fw-bold">&#10003;</span> Role-Based Access Control</span>
                                <span><span class="text-emerald fw-bold">&#10003;</span> Auto Status &amp; Assignment History</span>
                                <span><span class="text-emerald fw-bold">&#10003;</span> 57 Automated Tests</span>
                            </div>
                        </div>

                        <!-- Interactive Bug Status Preview -->
                        <div class="col-lg-6 animate-enter-delay-2">
                            <div class="bt-card shadow overflow-hidden animate-float">
                                <div class="px-4 py-3 border-bottom bg-light d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="rounded-circle bg-danger d-inline-block" style="width: 10px; height: 10px;"></span>
                                        <span class="rounded-circle bg-warning d-inline-block" style="width: 10px; height: 10px;"></span>
                                        <span class="rounded-circle bg-success d-inline-block" style="width: 10px; height: 10px;"></span>
                                        <span class="ms-2 small fw-semibold text-secondary">VeriFix &middot; Live Workspace</span>
                                    </div>
                                    <span class="badge rounded-pill bg-emerald-soft">Live Demo</span>
                                </div>

                                <div class="p-4 d-flex flex-column gap-3">
                                    <div class="row g-2">
                                        <div class="col-3">
                                            <div class="p-2 rounded-3 bg-light border text-center">
                                                <div class="text-uppercase text-secondary fw-bold" style="font-size: 10px;">Total</div>
                                                <div class="font-display fw-bold fs-5">24</div>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="p-2 rounded-3 border text-center bt-preview-open">
                                                <div class="text-uppercase text-secondary fw-bold" style="font-size: 10px;">Open</div>
                                                <div class="font-display fw-bold fs-5 text-accent" x-text="previewStatus === 'Open' ? 9 : 8">8</div>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="p-2 rounded-3 border text-center bt-preview-active">
                                                <div class="text-uppercase text-secondary fw-bold" style="font-size: 10px;">Active</div>
                                                <div class="font-display fw-bold fs-5" style="color: #7e22ce;" x-text="previewStatus === 'In Progress' ? 6 : 5">6</div>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="p-2 rounded-3 border text-center bt-preview-resolved">
                                                <div class="text-uppercase text-secondary fw-bold" style="font-size: 10px;">Resolved</div>
                                                <div class="font-display fw-bold fs-5 text-emerald" x-text="previewStatus === 'Resolved' ? 11 : 10">10</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Interactive Status Switcher -->
                                    <div class="d-flex align-items-center justify-content-between gap-2 px-1">
                                        <span class="small text-secondary fw-medium">Try transitioning #104:</span>
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Interactive ticket status preview">
                                            <button type="button" @click="setPreviewStatus('Open')" class="btn" :class="previewStatus === 'Open' ? 'btn-emerald' : 'btn-outline-secondary'">Open</button>
                                            <button type="button" @click="setPreviewStatus('In Progress')" class="btn" :class="previewStatus === 'In Progress' ? 'btn-emerald' : 'btn-outline-secondary'">In Progress</button>
                                            <button type="button" @click="setPreviewStatus('Resolved')" class="btn" :class="previewStatus === 'Resolved' ? 'btn-emerald' : 'btn-outline-secondary'">Resolved</button>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column gap-2">
                                        <div class="p-3 rounded-3 border d-flex align-items-center justify-content-between gap-2 bt-preview-row-highlight" style="cursor: pointer;" @click="cyclePreviewStatus()" title="Click to advance status">
                                            <div class="text-truncate">
                                                <div class="fw-semibold small text-truncate">#104 &middot; Empty Password Login Validation</div>
                                                <div class="text-secondary" style="font-size: 12px;">Security &middot; Assigned to Dev User</div>
                                            </div>
                                            <div class="d-flex gap-1 flex-shrink-0">
                                                <span class="badge rounded-pill badge-soft-danger">High</span>
                                                <span class="badge rounded-pill"
                                                      :class="{
                                                          'badge-soft-primary': previewStatus === 'Open',
                                                          'badge-soft-purple': previewStatus === 'In Progress',
                                                          'badge-soft-success': previewStatus === 'Resolved'
                                                      }"
                                                      x-text="previewStatus">In Progress</span>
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
                                        <div class="text-secondary mt-1">
                                            Changed Status from &ldquo;<span class="fw-medium" x-text="previewPrevStatus">Open</span>&rdquo; to &ldquo;<span class="fw-semibold text-emerald" x-text="previewStatus">In Progress</span>&rdquo;.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Roles & RBAC Section -->
            <section id="roles" class="py-5 bg-white border-top border-bottom">
                <div class="container-xl py-3">
                    <div class="mb-4" style="max-width: 640px;">
                        <p class="text-uppercase fw-semibold text-emerald small mb-1">Role-Based Access Control</p>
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
                                <span class="badge rounded-pill bg-emerald-soft mb-3">Reporter</span>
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

            <!-- Capabilities Asymmetric Bento Grid -->
            <section id="features" class="py-5">
                <div class="container-xl py-3">
                    <div class="mb-4" style="max-width: 640px;">
                        <p class="text-uppercase fw-semibold text-emerald small mb-1">Capabilities</p>
                        <h2 class="font-display fw-bold h3">Designed for Real-World QA &amp; Engineering Workflows</h2>
                    </div>

                    <div class="row g-4">
                        <!-- Bento Row 1: Wide + Compact -->
                        <div class="col-lg-7">
                            <div class="bt-card p-4 h-100 card-hover d-flex flex-column justify-content-between">
                                <div>
                                    <span class="badge rounded-pill bg-emerald-soft mb-3">Real-Time Insights</span>
                                    <h3 class="font-display h5 fw-bold">Analytics Dashboard &amp; Live KPIs</h3>
                                    <p class="small text-secondary mb-3">Monitor resolution rate, open vs. active tickets, priority distributions, and category breakdowns at a glance without page reloads.</p>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge rounded-pill badge-soft-success">Resolution Rate</span>
                                    <span class="badge rounded-pill badge-soft-primary">Category Breakdown</span>
                                    <span class="badge rounded-pill badge-soft-purple">Live Activity Feed</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="bt-card p-4 h-100 card-hover">
                                <span class="badge rounded-pill bg-accent-soft mb-3">Instant Filtering</span>
                                <h3 class="font-display h5 fw-bold">Search &amp; Multi-Filter</h3>
                                <p class="small text-secondary mb-0">Search by ticket title and filter across Status, Priority, Category, and Assigned to Me with zero-refresh AJAX pagination.</p>
                            </div>
                        </div>

                        <!-- Bento Row 2: Three Balanced Cards -->
                        <div class="col-md-6 col-lg-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <h3 class="font-display h6 fw-bold">Quick-View Row Popup</h3>
                                <p class="small text-secondary mb-0 mt-2">Click any ticket row to inspect its full description, timeline, and comments in a clean blurred modal.</p>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <h3 class="font-display h6 fw-bold">Auto Audit &amp; Timeline</h3>
                                <p class="small text-secondary mb-0 mt-2">Every Status, Priority, and Assignee change is recorded automatically alongside QA retest comments.</p>
                            </div>
                        </div>

                        <div class="col-md-12 col-lg-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <h3 class="font-display h6 fw-bold">Dynamic Categories</h3>
                                <p class="small text-secondary mb-0 mt-2">Admins can add or remove categories like Software, Hardware, Network, UI/UX, Database, and Security.</p>
                            </div>
                        </div>

                        <!-- Bento Row 3: Full-width Quality & Theme Highlight -->
                        <div class="col-12">
                            <div class="bt-card p-4 card-hover d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <h3 class="font-display h6 fw-bold mb-0">Verified by 57 Automated PHPUnit Tests</h3>
                                        <span class="badge rounded-pill badge-soft-success">262 Assertions</span>
                                    </div>
                                    <p class="small text-secondary mb-0">Covered by 57 automated feature tests verifying RBAC permissions, field validation, filtering, comments, and security boundaries.</p>
                                </div>
                                <span class="badge rounded-pill bg-emerald-soft px-3 py-2 flex-shrink-0">Light &amp; Dark Theme Ready</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Dedicated Workflow Section -->
            <section id="workflow" class="py-5 my-5">
                <div class="container-xl">
                    <div class="mb-4 text-center mx-auto" style="max-width: 640px;">
                        <p class="text-uppercase fw-semibold text-emerald small mb-1">How It Works</p>
                        <h2 class="font-display fw-bold h3">Three Clear Steps from Bug Report to Resolution</h2>
                        <p class="text-secondary small mb-0">A predictable lifecycle keeps QA reporters, developers, and admins aligned from initial triage to final verification.</p>
                    </div>

                    <!-- 3-Step Visual Stepper -->
                    <div class="row g-4 mb-5">
                        <div class="col-md-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <span class="badge rounded-pill bg-accent-soft px-3 py-2 font-display fw-bold">01</span>
                                    <h3 class="font-display h6 fw-bold mb-0">Report &amp; Triage</h3>
                                </div>
                                <p class="small text-secondary mb-0">Reporters submit reproducible issues with Category and Priority. Admins review incoming tickets and set initial triage.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <span class="badge rounded-pill badge-soft-purple px-3 py-2 font-display fw-bold">02</span>
                                    <h3 class="font-display h6 fw-bold mb-0">Assign &amp; Fix</h3>
                                </div>
                                <p class="small text-secondary mb-0">Admins assign a developer, who moves the ticket to <span class="fw-semibold">In Progress</span> and posts implementation updates in the timeline.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bt-card p-4 h-100 card-hover">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <span class="badge rounded-pill badge-soft-success px-3 py-2 font-display fw-bold">03</span>
                                    <h3 class="font-display h6 fw-bold mb-0">Verify &amp; Resolve</h3>
                                </div>
                                <p class="small text-secondary mb-0">QA retests the fix, records verification comments, and closes the loop as <span class="fw-semibold text-emerald">Resolved</span>.</p>
                            </div>
                        </div>
                    </div>

                    <!-- High-Contrast CTA Card -->
                    <div class="bt-hero-gradient text-white rounded-4 p-4 p-sm-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4 shadow">
                        <div>
                            <p class="text-uppercase small fw-semibold text-white-50 mb-1">Simple Bug Lifecycle</p>
                            <h2 class="font-display h3 fw-bold mb-2">Open &rarr; In Progress &rarr; Resolved</h2>
                            <p class="small text-white-50 mb-0">Ready to log an issue, assign a developer, or verify a fix? Jump into the workspace now.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                            @auth
                                <a href="{{ route('tickets.index', ['create' => 1]) }}" class="btn btn-light text-emerald fw-semibold rounded-3 px-4">+ Create New Ticket</a>
                                <a href="{{ route('dashboard') }}" class="btn btn-outline-light fw-semibold rounded-3 px-4">Open Dashboard</a>
                            @else
                                <a href="{{ route('register') }}" class="btn btn-light text-emerald fw-semibold rounded-3 px-4">Create Account</a>
                                <a href="{{ route('login') }}" class="btn btn-outline-light fw-semibold rounded-3 px-4">Sign In</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Multi-Column Footer -->
        <footer class="border-top bg-white py-5 mt-auto">
            <div class="container-xl">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-5">
                        <div class="d-flex align-items-center gap-2 fw-bold font-display mb-2">
                            <x-brand-logo size="32" />
                            <span>VeriFix</span>
                        </div>
                        <p class="small text-secondary mb-0" style="max-width: 340px;">
                            IT Support &amp; QA Bug Tracker designed for structured triage, role-based permissions, and clean engineering handoffs.
                        </p>
                    </div>

                    <div class="col-6 col-lg-2">
                        <h4 class="font-display small fw-bold text-uppercase text-secondary mb-3">Sections</h4>
                        <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                            <li><a href="#roles" @click.prevent="scrollToSection('roles')" class="text-secondary text-decoration-none">Roles &amp; RBAC</a></li>
                            <li><a href="#features" @click.prevent="scrollToSection('features')" class="text-secondary text-decoration-none">Features</a></li>
                            <li><a href="#workflow" @click.prevent="scrollToSection('workflow')" class="text-secondary text-decoration-none">Workflow</a></li>
                        </ul>
                    </div>

                    <div class="col-6 col-lg-2">
                        <h4 class="font-display small fw-bold text-uppercase text-secondary mb-3">Workspace</h4>
                        <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                            @auth
                                <li><a href="{{ route('dashboard') }}" class="text-secondary text-decoration-none">Dashboard</a></li>
                                <li><a href="{{ route('tickets.index') }}" class="text-secondary text-decoration-none">Tickets</a></li>
                                <li><a href="{{ route('profile.edit') }}" class="text-secondary text-decoration-none">Profile</a></li>
                            @else
                                <li><a href="{{ route('login') }}" class="text-secondary text-decoration-none">Sign In</a></li>
                                @if (Route::has('register'))
                                    <li><a href="{{ route('register') }}" class="text-secondary text-decoration-none">Create Account</a></li>
                                @endif
                            @endauth
                        </ul>
                    </div>

                    <div class="col-lg-3">
                        <h4 class="font-display small fw-bold text-uppercase text-secondary mb-3">Quality &amp; Stack</h4>
                        <p class="small text-secondary mb-2">
                            Built with Laravel {{ Illuminate\Foundation\Application::VERSION }} &amp; Bootstrap 5.
                        </p>
                        <span class="badge rounded-pill badge-soft-success">57 Automated Tests Passing</span>
                    </div>
                </div>

                <div class="border-top mt-4 pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-secondary">
                    <span>&copy; {{ date('Y') }} VeriFix. All rights reserved.</span>
                    <span>Deep Teal &amp; Coral Theme &middot; Light &amp; Dark Mode</span>
                </div>
            </div>
        </footer>
    </body>
</html>
