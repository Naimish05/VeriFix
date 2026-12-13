@php
    $user = Auth::user();
    $role = $user->role ?? 'reporter';
    $roleBadgeClass = match ($role) {
        'admin' => 'badge-soft-danger',
        'developer' => 'badge-soft-primary',
        default => 'bg-indigo-soft',
    };
@endphp

<aside :class="sidebarOpen ? 'd-flex' : 'd-none d-lg-flex'"
       class="bt-sidebar bt-sidebar-desktop position-fixed top-0 bottom-0 start-0 flex-column"
       style="z-index: 1040;">

    <!-- Brand Header -->
    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between" style="height: 64px;">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white shadow-sm" style="width: 34px; height: 34px; background: var(--bt-primary);">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </span>
            <span class="font-display fs-5 fw-bold text-dark">BugTrack</span>
        </a>

        <button type="button" @click="sidebarOpen = false" class="btn btn-sm btn-light border-0 d-lg-none">
            &times;
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-grow-1 p-3 overflow-auto">
        <div class="mb-4">
            <p class="px-3 mb-2 text-uppercase fw-semibold text-secondary" style="font-size: 11px; letter-spacing: 0.06em;">Workspace</p>
            <div class="d-flex flex-column gap-1">
                <a href="{{ route('dashboard') }}" class="bt-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('tickets.index') }}" class="bt-nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span>Tickets</span>
                </a>
            </div>
        </div>

        @if($user->isAdmin())
            <div>
                <p class="px-3 mb-2 text-uppercase fw-semibold text-secondary" style="font-size: 11px; letter-spacing: 0.06em;">Administration</p>
                <div class="d-flex flex-column gap-1">
                    <a href="{{ route('users.index') }}" class="bt-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Users</span>
                    </a>

                    <a href="{{ route('categories.index') }}" class="bt-nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Categories</span>
                    </a>
                </div>
            </div>
        @endif

        @if($user->isDeveloper())
            <div>
                <p class="px-3 mb-2 text-uppercase fw-semibold text-secondary" style="font-size: 11px; letter-spacing: 0.06em;">Developer Tools</p>
                <div class="d-flex flex-column gap-1">
                    <a href="{{ route('developer.assigned') }}" class="bt-nav-link {{ request()->routeIs('developer.assigned') ? 'active' : '' }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-6 9l2 2 4-4" />
                        </svg>
                        <span>Assigned to Me</span>
                    </a>

                    <a href="{{ route('developer.board') }}" class="bt-nav-link {{ request()->routeIs('developer.board') ? 'active' : '' }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                        </svg>
                        <span>Sprint Board</span>
                    </a>
                </div>
            </div>
        @endif

        @if($user->isReporter())
            <div>
                <p class="px-3 mb-2 text-uppercase fw-semibold text-secondary" style="font-size: 11px; letter-spacing: 0.06em;">My Support</p>
                <div class="d-flex flex-column gap-1">
                    <a href="{{ route('reporter.activity') }}" class="bt-nav-link {{ request()->routeIs('reporter.activity') ? 'active' : '' }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>My Activity</span>
                    </a>

                    <a href="{{ route('reporter.guide') }}" class="bt-nav-link {{ request()->routeIs('reporter.guide') ? 'active' : '' }}">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Bug Guide</span>
                    </a>
                </div>
            </div>
        @endif
    </nav>

    <!-- Bottom User Account Card -->
    <div class="p-3 border-top" style="background-color: #f2f3ff;">
        <div class="d-flex align-items-center gap-2 mb-2 px-1">
            <span class="rounded-circle text-white fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px; background: var(--bt-primary); font-size: 14px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>
            <div class="overflow-hidden flex-grow-1">
                <p class="mb-0 fw-semibold text-dark text-truncate" style="font-size: 13px;">{{ $user->name }}</p>
                <span class="badge rounded-pill {{ $roleBadgeClass }}" style="font-size: 10px;">
                    {{ ucfirst($role) }}
                </span>
            </div>
        </div>

        <div class="row g-2">
            <div class="col-6">
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-white bg-white border w-100 fw-semibold rounded-3" style="font-size: 12px;">
                    Profile
                </a>
            </div>
            <div class="col-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-white bg-white border text-danger w-100 fw-semibold rounded-3" style="font-size: 12px;">
                        Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
