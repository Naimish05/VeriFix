<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">Bug Reporting Guide</h2>
                <p class="small text-secondary mb-0">Best practices for writing clear bug reports so developers can fix them faster.</p>
            </div>
            <a href="{{ route('tickets.index', ['create' => 1]) }}" class="btn btn-indigo btn-sm rounded-3 px-3 align-self-start align-self-sm-auto">
                + Report a Bug Now
            </a>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4">
        <div class="d-flex flex-column gap-4" style="max-width: 960px; margin: 0 auto;">
            <div class="row g-4">
                <div class="col-md-4 animate-enter-delay-1">
                    <div class="bt-card p-4 h-100">
                        <span class="badge rounded-pill badge-soft-danger mb-2">High Priority</span>
                        <h3 class="font-display h6 fw-bold">Critical / Blocker</h3>
                        <p class="small text-secondary mb-0">App crashes, 500 errors, login failures, data loss, or security vulnerabilities blocking work.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-enter-delay-2">
                    <div class="bt-card p-4 h-100">
                        <span class="badge rounded-pill badge-soft-warning mb-2">Medium Priority</span>
                        <h3 class="font-display h6 fw-bold">Functional Issue</h3>
                        <p class="small text-secondary mb-0">A feature behaves incorrectly or a filter fails, but a temporary workaround exists.</p>
                    </div>
                </div>
                <div class="col-md-4 animate-enter-delay-3">
                    <div class="bt-card p-4 h-100">
                        <span class="badge rounded-pill badge-soft-secondary mb-2">Low Priority</span>
                        <h3 class="font-display h6 fw-bold">Cosmetic / Minor</h3>
                        <p class="small text-secondary mb-0">UI alignment tweaks, typos, or non-urgent enhancement requests.</p>
                    </div>
                </div>
            </div>

            <div class="bt-card p-4">
                <h3 class="font-display h6 fw-bold mb-3">What to Include in Your Description</h3>
                <div class="row g-3 small">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-semibold text-dark mb-1">1. Steps to Reproduce</div>
                            <div class="text-secondary">List the exact clicks or inputs needed to trigger the bug (e.g., "1. Go to Login, 2. Leave password empty, 3. Click Sign In").</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="fw-semibold text-dark mb-1">2. Expected vs. Actual Result</div>
                            <div class="text-secondary">Clearly state what should have happened versus what actually appeared on screen (including any error code).</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bt-card p-4">
                <h3 class="font-display h6 fw-bold mb-3">Available Ticket Categories</h3>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($categories as $category)
                        <span class="badge rounded-pill bg-indigo-soft px-3 py-2">{{ $category }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
