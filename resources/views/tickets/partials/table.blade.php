@php
    $currentUser = Auth::user();
    $isDeveloper = $currentUser->isDeveloper();
@endphp

<div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
    <h3 class="font-display h6 fw-bold mb-0">Tickets</h3>
    <span class="small text-secondary">
        Showing <strong>{{ $tickets->count() }}</strong> of <strong>{{ $tickets->total() }}</strong> results
    </span>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead style="background-color: #f2f3ff;">
            <tr class="text-uppercase text-secondary" style="font-size: 11px;">
                <th class="px-4 py-3">#ID</th>
                <th class="py-3">Title</th>
                <th class="py-3">Category</th>
                <th class="py-3">Priority</th>
                <th class="py-3">Status</th>
                <th class="py-3">Reporter</th>
                <th class="py-3">Assigned To</th>
                <th class="px-4 py-3 text-end">Actions</th>
            </tr>
        </thead>
        <tbody class="small">
            @forelse($tickets as $ticket)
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
                    $canEdit = $currentUser->isAdmin()
                        || ($currentUser->isDeveloper() && $currentUser->id === $ticket->assigned_to)
                        || ($currentUser->isReporter() && $currentUser->id === $ticket->user_id);
                    $canDelete = $currentUser->isAdmin() || ($currentUser->isReporter() && $currentUser->id === $ticket->user_id);

                    $ticketPayload = [
                        'id' => $ticket->id,
                        'Title' => $ticket->Title,
                        'Description' => $ticket->Description,
                        'Category' => $ticket->Category,
                        'Priority' => $ticket->Priority,
                        'Status' => $ticket->Status,
                        'Reporter' => $ticket->user->name,
                        'ReporterRole' => ucfirst($ticket->user->role ?? 'reporter'),
                        'Assignee' => $ticket->assignee?->name ?? 'Unassigned',
                        'assigned_to' => $ticket->assigned_to ?? '',
                        'priorityBadge' => $priorityBadge,
                        'statusBadge' => $statusBadge,
                        'canEdit' => $canEdit,
                        'editLabel' => $isDeveloper ? 'Update Status' : 'Edit Ticket',
                        'updateUrl' => route('tickets.update', $ticket->id),
                        'commentUrl' => route('tickets.comments.store', $ticket->id),
                        'showUrl' => route('tickets.show', $ticket->id),
                        'comments' => $ticket->comments->map(fn ($c) => [
                            'id' => $c->id,
                            'author' => $c->user->name,
                            'role' => ucfirst($c->user->role ?? 'reporter'),
                            'comment' => $c->comment,
                            'time' => $c->created_at?->diffForHumans() ?? 'Just now',
                        ])->values()->all(),
                    ];
                @endphp
                <tr @click="openDetail({{ Js::from($ticketPayload) }})" style="cursor: pointer;">
                    <td class="px-4 py-3 font-monospace text-secondary">#{{ $ticket->id }}</td>
                    <td class="py-3 fw-semibold text-dark">{{ $ticket->Title }}</td>
                    <td class="py-3 text-secondary">{{ $ticket->Category }}</td>
                    <td class="py-3"><span class="badge rounded-pill {{ $priorityBadge }}">{{ $ticket->Priority }}</span></td>
                    <td class="py-3"><span class="badge rounded-pill {{ $statusBadge }}">{{ $ticket->Status }}</span></td>
                    <td class="py-3 text-secondary">{{ $ticket->user->name }}</td>
                    <td class="py-3">
                        @if($ticket->assignee)
                            <span class="fw-medium text-dark">{{ $ticket->assignee->name }}</span>
                        @else
                            <span class="text-secondary fst-italic" style="font-size: 12px;">Unassigned</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-end" @click.stop>
                        <div class="d-inline-flex align-items-center gap-2">
                            @if($canEdit)
                                <button type="button" @click="openEdit({{ Js::from($ticketPayload) }})" class="btn btn-link btn-sm p-0 text-indigo fw-semibold text-decoration-none">
                                    {{ $isDeveloper ? 'Update Status' : 'Edit' }}
                                </button>
                            @endif
                            @if($canDelete)
                                <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" @submit.prevent="submitDeleteTicket($event)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm p-0 text-danger fw-semibold text-decoration-none">Delete</button>
                                </form>
                            @endif
                            @if(!$canEdit && !$canDelete)
                                <span class="text-secondary" style="font-size: 12px;">View only</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="p-5 text-center">
                        <div class="fw-semibold text-dark">No matching tickets found</div>
                        <div class="small text-secondary mt-1">
                            @if(request()->hasAny(['search', 'Status', 'Priority', 'Category', 'assigned_to_me']))
                                Try adjusting your search or clearing the active filters.
                            @else
                                Get started by creating a new support or bug ticket.
                            @endif
                        </div>
                        @if(request()->hasAny(['search', 'Status', 'Priority', 'Category', 'assigned_to_me']))
                            <button type="button" @click="resetFilters()" class="btn btn-sm btn-light mt-3 fw-semibold">Reset Filters</button>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($tickets->hasPages())
    <div class="px-4 py-3 border-top bg-light" @click.prevent="handlePaginationClick($event)">
        {{ $tickets->links() }}
    </div>
@endif
