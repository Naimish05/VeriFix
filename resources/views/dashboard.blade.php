<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">Dashboard Overview</h2>
                <p class="small text-secondary mb-0">
                    @if(Auth::user()->isReporter())
                        Your personal bug tracker command center.
                    @else
                        Real-time engineering triage, resolution metrics, and activity.
                    @endif
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 fw-semibold">All Tickets</a>
                <a href="{{ route('tickets.index', ['create' => 1]) }}" class="btn btn-indigo btn-sm rounded-3 px-3">+ Report Bug</a>
            </div>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4">
        <div class="d-flex flex-column gap-4">

            <!-- Hero Command Banner -->
            <div class="bt-hero-gradient text-white rounded-4 p-4 p-sm-5 shadow animate-enter">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="badge rounded-pill bg-white bg-opacity-10 border border-white border-opacity-25 px-3 py-2 mb-3">
                            {{ ucfirst(Auth::user()->role ?? 'reporter') }} Workspace
                        </span>
                        <h3 class="font-display h3 fw-bold mb-2">Welcome back, {{ Auth::user()->name }}</h3>
                        <p class="small text-white-50 mb-0" style="max-width: 540px;">
                            @if($highPriorityOpen > 0)
                                You have <strong class="text-white">{{ $highPriorityOpen }}</strong> unresolved high-priority {{ Str::plural('ticket', $highPriorityOpen) }}@if(!Auth::user()->isReporter() && $unassignedCount > 0) and <strong class="text-white">{{ $unassignedCount }}</strong> unassigned {{ Str::plural('issue', $unassignedCount) }}@endif needing attention.
                            @else
                                Everything looks clean — zero unresolved high-priority bugs right now.
                            @endif
                        </p>
                    </div>

                    <div class="col-lg-5">
                        <div class="row g-2 g-sm-3">
                            <div class="col-4">
                                <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-15">
                                    <div class="text-uppercase text-white-50 fw-semibold" style="font-size: 10px;">Resolution</div>
                                    <div class="font-display fs-4 fw-bold mt-1">{{ $resolutionRate }}%</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-15">
                                    <div class="text-uppercase text-white-50 fw-semibold" style="font-size: 10px;">High Active</div>
                                    <div class="font-display fs-4 fw-bold mt-1">{{ $highPriorityOpen }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-15">
                                    <div class="text-uppercase text-white-50 fw-semibold" style="font-size: 10px;">Unassigned</div>
                                    <div class="font-display fs-4 fw-bold mt-1">{{ $unassignedCount }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4 Display-Only Bento KPI Cards -->
            <div class="row g-3">
                <div class="col-sm-6 col-lg-3 animate-enter-delay-1">
                    <div class="bt-card p-4 d-flex align-items-center justify-content-between text-dark h-100">
                        <div>
                            <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Total Tickets</div>
                            <div class="font-display fs-2 fw-bold mt-1">{{ $stats['total'] }}</div>
                            <div class="small text-secondary mt-1">All logged issues</div>
                        </div>
                        <div class="rounded-4 bg-light text-dark d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3 animate-enter-delay-2">
                    <div class="bt-card p-4 d-flex align-items-center justify-content-between text-dark h-100">
                        <div>
                            <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Open</div>
                            <div class="font-display fs-2 fw-bold text-primary mt-1">{{ $stats['open'] }}</div>
                            <div class="small text-secondary mt-1">Awaiting triage</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center text-primary" style="width: 48px; height: 48px; background: #eff6ff;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3 animate-enter-delay-3">
                    <div class="bt-card p-4 d-flex align-items-center justify-content-between text-dark h-100">
                        <div>
                            <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">In Progress</div>
                            <div class="font-display fs-2 fw-bold mt-1" style="color: #7e22ce;">{{ $stats['in_progress'] }}</div>
                            <div class="small text-secondary mt-1">Active fixes</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #faf5ff; color: #7e22ce;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-lg-3 animate-enter-delay-4">
                    <div class="bt-card p-4 d-flex align-items-center justify-content-between text-dark h-100">
                        <div>
                            <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Resolved</div>
                            <div class="font-display fs-2 fw-bold text-success mt-1">{{ $stats['resolved'] }}</div>
                            <div class="small text-secondary mt-1">Verified &amp; closed</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center text-success" style="width: 48px; height: 48px; background: #ecfdf5;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics Grid -->
            @php
                $totalTickets = max($stats['total'], 1);
                $openPct = round(($stats['open'] / $totalTickets) * 100);
                $inProgressPct = round(($stats['in_progress'] / $totalTickets) * 100);
                $resolvedPct = max(0, 100 - $openPct - $inProgressPct);
                if ($stats['total'] === 0) {
                    $openPct = $inProgressPct = $resolvedPct = 0;
                }
            @endphp

            <div class="row g-4">
                <!-- Status Distribution Ring -->
                <div class="col-lg-5">
                    <div class="bt-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="font-display h6 fw-bold mb-1">Status Distribution</h3>
                            <p class="small text-secondary mb-0">Live breakdown across bug lifecycle stages</p>
                        </div>

                        <div class="my-4 d-flex justify-content-center">
                            <div class="position-relative" style="width: 176px; height: 176px;">
                                <svg class="w-100 h-100" style="transform: rotate(-90deg);" viewBox="0 0 36 36">
                                    <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#f1f5f9" stroke-width="3.6"></circle>
                                    @if($stats['total'] > 0)
                                        <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#10b981" stroke-width="3.6"
                                                stroke-dasharray="{{ $resolvedPct }} {{ 100 - $resolvedPct }}" stroke-dashoffset="0"></circle>
                                        <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#9333ea" stroke-width="3.6"
                                                stroke-dasharray="{{ $inProgressPct }} {{ 100 - $inProgressPct }}" stroke-dashoffset="-{{ $resolvedPct }}"></circle>
                                        <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#2563eb" stroke-width="3.6"
                                                stroke-dasharray="{{ $openPct }} {{ 100 - $openPct }}" stroke-dashoffset="-{{ $resolvedPct + $inProgressPct }}"></circle>
                                    @endif
                                </svg>
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                                    <span class="font-display fs-2 fw-bold">{{ $resolutionRate }}%</span>
                                    <span class="text-uppercase text-secondary fw-semibold" style="font-size: 10px;">Resolved</span>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-3 d-flex flex-column gap-2 small">
                            <a href="{{ route('tickets.index', ['Status' => 'Open']) }}" class="d-flex justify-content-between text-decoration-none text-dark">
                                <span><span class="d-inline-block rounded-circle bg-primary me-2" style="width: 8px; height: 8px;"></span>Open</span>
                                <span class="text-secondary"><strong>{{ $stats['open'] }}</strong> ({{ $openPct }}%)</span>
                            </a>
                            <a href="{{ route('tickets.index', ['Status' => 'In Progress']) }}" class="d-flex justify-content-between text-decoration-none text-dark">
                                <span><span class="d-inline-block rounded-circle me-2" style="width: 8px; height: 8px; background: #9333ea;"></span>In Progress</span>
                                <span class="text-secondary"><strong>{{ $stats['in_progress'] }}</strong> ({{ $inProgressPct }}%)</span>
                            </a>
                            <a href="{{ route('tickets.index', ['Status' => 'Resolved']) }}" class="d-flex justify-content-between text-decoration-none text-dark">
                                <span><span class="d-inline-block rounded-circle bg-success me-2" style="width: 8px; height: 8px;"></span>Resolved</span>
                                <span class="text-secondary"><strong>{{ $stats['resolved'] }}</strong> ({{ $resolvedPct }}%)</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Priority & Category Matrix -->
                <div class="col-lg-7">
                    <div class="bt-card p-4 h-100">
                        <h3 class="font-display h6 fw-bold mb-1">Priority &amp; Category Matrix</h3>
                        <p class="small text-secondary mb-4">Click any bar to jump directly to filtered tickets</p>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <p class="text-uppercase text-secondary fw-semibold mb-3" style="font-size: 11px;">By Priority</p>
                                <div class="d-flex flex-column gap-3">
                                    @foreach($priorityBreakdown as $item)
                                        @php
                                            $barBg = match ($item['label']) {
                                                'High' => 'bg-danger',
                                                'Medium' => 'bg-warning',
                                                default => 'bg-secondary',
                                            };
                                        @endphp
                                        <a href="{{ route('tickets.index', ['Priority' => $item['label']]) }}" class="text-decoration-none text-dark">
                                            <div class="d-flex justify-content-between small mb-1">
                                                <span class="fw-semibold">{{ $item['label'] }}</span>
                                                <span class="text-secondary"><strong>{{ $item['count'] }}</strong> ({{ $item['percent'] }}%)</span>
                                            </div>
                                            <div class="progress rounded-pill" style="height: 8px;">
                                                <div class="progress-bar {{ $barBg }} animate-bar" style="width: {{ $item['percent'] }}%"></div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-md-6">
                                <p class="text-uppercase text-secondary fw-semibold mb-3" style="font-size: 11px;">By Category</p>
                                @if($categoryBreakdown->isNotEmpty())
                                    <div class="d-flex flex-column gap-3">
                                        @foreach($categoryBreakdown->take(5) as $cat)
                                            <a href="{{ route('tickets.index', ['Category' => $cat['label']]) }}" class="text-decoration-none text-dark">
                                                <div class="d-flex justify-content-between small mb-1">
                                                    <span class="fw-semibold">{{ $cat['label'] }}</span>
                                                    <span class="text-secondary"><strong>{{ $cat['count'] }}</strong> ({{ $cat['percent'] }}%)</span>
                                                </div>
                                                <div class="progress rounded-pill" style="height: 8px;">
                                                    <div class="progress-bar animate-bar" style="width: {{ $cat['percent'] }}%; background-color: var(--bt-primary);"></div>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="small text-secondary fst-italic">No categories recorded yet.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Workspace Feed -->
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="bt-card overflow-hidden h-100">
                        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="font-display h6 fw-bold mb-0">Recent Tickets</h3>
                                <p class="small text-secondary mb-0">Latest reported issues and their current assignees</p>
                            </div>
                            <a href="{{ route('tickets.index') }}" class="small fw-semibold text-indigo text-decoration-none">View all &rarr;</a>
                        </div>

                        <div class="list-group list-group-flush">
                            @forelse($recentTickets as $ticket)
                                @php
                                    $priorityBadge = match ($ticket->Priority) {
                                        'High' => 'badge-soft-danger',
                                        'Medium' => 'badge-soft-warning',
                                        default => 'badge-soft-secondary',
                                    };
                                    $statusBadge = match ($ticket->Status) {
                                        'Resolved' => 'badge-soft-success',
                                        'In Progress' => 'badge-soft-purple',
                                        default => 'badge-soft-primary',
                                    };
                                @endphp
                                <a href="{{ route('tickets.show', $ticket->id) }}" class="list-group-item list-group-item-action px-4 py-3 d-flex justify-content-between align-items-center gap-3">
                                    <div class="text-truncate">
                                        <div class="fw-semibold small text-dark text-truncate">
                                            <span class="text-secondary font-monospace me-1">#{{ $ticket->id }}</span>
                                            {{ $ticket->Title }}
                                        </div>
                                        <div class="text-secondary" style="font-size: 12px;">
                                            {{ $ticket->Category }} &middot; Reporter: {{ $ticket->user->name }} &middot; Assignee: {{ $ticket->assignee?->name ?? 'Unassigned' }}
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 flex-shrink-0">
                                        <span class="badge rounded-pill {{ $priorityBadge }}">{{ $ticket->Priority }}</span>
                                        <span class="badge rounded-pill {{ $statusBadge }}">{{ $ticket->Status }}</span>
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center small text-secondary">
                                    No tickets found. <a href="{{ route('tickets.index', ['create' => 1]) }}" class="text-indigo fw-semibold">Create your first ticket</a>.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="bt-card p-4 h-100">
                        <div class="border-bottom pb-3 mb-3">
                            <h3 class="font-display h6 fw-bold mb-0">Live Activity</h3>
                            <p class="small text-secondary mb-0">Status changes, assignments &amp; QA notes</p>
                        </div>

                        @if($recentComments->isNotEmpty())
                            <div class="bt-timeline d-flex flex-column gap-3">
                                @foreach($recentComments as $comment)
                                    <div class="bt-timeline-item small">
                                        <span class="bt-timeline-dot"></span>
                                        <div class="d-flex justify-content-between gap-2">
                                            <span class="fw-semibold">{{ $comment->user->name }}</span>
                                            <span class="text-secondary" style="font-size: 11px;">{{ $comment->created_at->diffForHumans() }}</span>
                                        </div>
                                        @if($comment->ticket)
                                            <a href="{{ route('tickets.show', $comment->ticket->id) }}" class="text-indigo fw-medium text-decoration-none d-block text-truncate">
                                                #{{ $comment->ticket->id }} &middot; {{ $comment->ticket->Title }}
                                            </a>
                                        @endif
                                        <p class="text-secondary mb-0 mt-1">{{ Str::limit($comment->comment, 100) }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="small text-secondary fst-italic mb-0">No activity updates yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
