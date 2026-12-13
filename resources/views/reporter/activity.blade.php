<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">My Activity</h2>
                <p class="small text-secondary mb-0">Live timeline of developer updates, status changes, and comments on your tickets.</p>
            </div>
            <a href="{{ route('tickets.index', ['create' => 1]) }}" class="btn btn-indigo btn-sm rounded-3 px-3 align-self-start align-self-sm-auto">
                + Report New Bug
            </a>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4">
        <div class="d-flex flex-column gap-4" style="max-width: 920px; margin: 0 auto;">
            <div class="row g-3">
                <div class="col-sm-6 animate-enter-delay-1">
                    <div class="bt-card p-4">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">My Reported Tickets</div>
                        <div class="font-display fs-2 fw-bold mt-1">{{ $myTicketCount }}</div>
                    </div>
                </div>
                <div class="col-sm-6 animate-enter-delay-2">
                    <div class="bt-card p-4">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Resolved Fixes</div>
                        <div class="font-display fs-2 fw-bold text-success mt-1">{{ $resolvedCount }}</div>
                    </div>
                </div>
            </div>

            <div class="bt-card p-4">
                <div class="border-bottom pb-3 mb-4 d-flex justify-content-between align-items-center">
                    <h3 class="font-display h6 fw-bold mb-0">Ticket Updates Timeline</h3>
                    <span class="small text-secondary">{{ $activities->total() }} updates</span>
                </div>

                @if($activities->isNotEmpty())
                    <div class="bt-timeline d-flex flex-column gap-3">
                        @foreach($activities as $item)
                            @php
                                $authorRole = $item->user->role ?? 'reporter';
                                $roleBadge = match ($authorRole) {
                                    'admin' => 'badge-soft-danger',
                                    'developer' => 'badge-soft-primary',
                                    default => 'bg-indigo-soft',
                                };
                            @endphp
                            <div class="bt-timeline-item">
                                <span class="bt-timeline-dot"></span>
                                <div class="p-3 rounded-3 bg-light border">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="small fw-semibold">{{ $item->user->name }}</span>
                                            <span class="badge rounded-pill {{ $roleBadge }}" style="font-size: 10px;">{{ ucfirst($authorRole) }}</span>
                                        </div>
                                        <span class="text-secondary" style="font-size: 11px;">{{ $item->created_at->diffForHumans() }}</span>
                                    </div>
                                    @if($item->ticket)
                                        <a href="{{ route('tickets.show', $item->ticket->id) }}" class="small fw-semibold text-indigo text-decoration-none d-inline-block mb-1">
                                            #{{ $item->ticket->id }} &middot; {{ $item->ticket->Title }} ({{ $item->ticket->Status }})
                                        </a>
                                    @endif
                                    <p class="small text-dark mb-0" style="white-space: pre-line;">{{ $item->comment }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($activities->hasPages())
                        <div class="mt-4 pt-3 border-top">
                            {{ $activities->links() }}
                        </div>
                    @endif
                @else
                    <p class="small text-secondary fst-italic mb-0">No updates on your tickets yet. Once a developer or admin updates a ticket, it will appear here.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
