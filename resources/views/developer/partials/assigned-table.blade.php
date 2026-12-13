<div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
    <h3 class="font-display h6 fw-bold mb-0">My Assigned Queue</h3>
    <span class="small text-secondary">{{ $tickets->count() }} {{ Str::plural('ticket', $tickets->count()) }}</span>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead style="background-color: #f2f3ff;">
            <tr class="text-uppercase text-secondary" style="font-size: 11px;">
                <th class="px-4 py-3">#ID</th>
                <th class="py-3">Title</th>
                <th class="py-3">Category</th>
                <th class="py-3">Priority</th>
                <th class="py-3">Reporter</th>
                <th class="py-3">Quick Status Update</th>
                <th class="px-4 py-3 text-end">Details</th>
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
                @endphp
                <tr>
                    <td class="px-4 py-3 font-monospace text-secondary">#{{ $ticket->id }}</td>
                    <td class="py-3 fw-semibold text-dark">{{ $ticket->Title }}</td>
                    <td class="py-3 text-secondary">{{ $ticket->Category }}</td>
                    <td class="py-3"><span class="badge rounded-pill {{ $priorityBadge }}">{{ $ticket->Priority }}</span></td>
                    <td class="py-3 text-secondary">{{ $ticket->user->name }}</td>
                    <td class="py-3">
                        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST" @change="submitQuickStatus($event)">
                            @csrf
                            @method('PUT')
                            <select name="Status" class="form-select form-select-sm" style="width: auto;">
                                <option value="Open" {{ $ticket->Status === 'Open' ? 'selected' : '' }}>Open</option>
                                <option value="In Progress" {{ $ticket->Status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Resolved" {{ $ticket->Status === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-end">
                        <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-sm btn-outline-secondary">Open &rarr;</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-5 text-center text-secondary">
                        <div class="fw-semibold text-dark">No tickets assigned to you</div>
                        <div class="small mt-1">Tickets assigned by an Admin will appear here for quick triage.</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
