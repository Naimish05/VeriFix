<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">Developer Sprint Board</h2>
                <p class="small text-secondary mb-0">Kanban view across Open, In Progress, and Resolved tickets with one-click status moves.</p>
            </div>
            <a href="{{ route('developer.assigned') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3 align-self-start align-self-sm-auto">
                Assigned Queue &rarr;
            </a>
        </div>
    </x-slot>

    @php
        $serializedColumns = [];
        foreach ($columns as $status => $items) {
            $serializedColumns[$status] = $items->map(fn ($t) => [
                'id' => $t->id,
                'Title' => $t->Title,
                'Category' => $t->Category,
                'Priority' => $t->Priority,
                'Status' => $t->Status,
                'Reporter' => $t->user->name,
                'Assignee' => $t->assignee?->name ?? 'Unassigned',
                'canUpdate' => $t->assigned_to === Auth::id(),
                'updateUrl' => route('tickets.update', $t->id),
                'showUrl' => route('tickets.show', $t->id),
            ])->values()->all();
        }
    @endphp

    <div class="container-xl py-4 px-3 px-sm-4"
         x-data="{
             loading: false,
             columns: {{ Js::from($serializedColumns) }},
             priorityBadge(priority) {
                 if (priority === 'High') return 'badge-soft-danger';
                 if (priority === 'Medium') return 'badge-soft-warning';
                 return 'badge-soft-secondary';
             },
             async moveTicket(ticket, fromStatus, toStatus) {
                 this.loading = true;
                 try {
                     const body = new FormData();
                     body.append('_token', '{{ csrf_token() }}');
                     body.append('_method', 'PUT');
                     body.append('Status', toStatus);

                     const response = await fetch(ticket.updateUrl, {
                         method: 'POST',
                         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                         body,
                     });
                     if (response.ok) {
                         this.columns[fromStatus] = this.columns[fromStatus].filter(t => t.id !== ticket.id);
                         ticket.Status = toStatus;
                         this.columns[toStatus].unshift(ticket);
                     }
                 } finally {
                     this.loading = false;
                 }
             }
         }">

        <div class="row g-4" :class="loading ? 'opacity-75' : 'opacity-100'">
            <!-- OPEN COLUMN -->
            <div class="col-lg-4">
                <div class="bt-card p-3 h-100" style="background-color: #f8fafc;">
                    <div class="d-flex justify-content-between align-items-center px-2 pb-3 mb-3 border-bottom">
                        <span class="fw-bold small text-primary">Open</span>
                        <span class="badge rounded-pill badge-soft-primary" x-text="columns['Open'].length"></span>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <template x-for="ticket in columns['Open']" :key="ticket.id">
                            <div class="bt-card p-3 card-hover">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="font-monospace text-secondary" style="font-size: 11px;" x-text="'#' + ticket.id + ' · ' + ticket.Category"></span>
                                    <span class="badge rounded-pill" :class="priorityBadge(ticket.Priority)" x-text="ticket.Priority"></span>
                                </div>
                                <a :href="ticket.showUrl" class="fw-semibold small text-dark text-decoration-none d-block mb-2" x-text="ticket.Title"></a>
                                <div class="text-secondary mb-3" style="font-size: 12px;" x-text="'Assignee: ' + ticket.Assignee"></div>
                                <template x-if="ticket.canUpdate">
                                    <div class="d-flex gap-2">
                                        <button type="button" @click="moveTicket(ticket, 'Open', 'In Progress')" class="btn btn-sm btn-indigo flex-grow-1">Start Work</button>
                                        <button type="button" @click="moveTicket(ticket, 'Open', 'Resolved')" class="btn btn-sm btn-outline-success">Resolve</button>
                                    </div>
                                </template>
                                <template x-if="!ticket.canUpdate">
                                    <div class="text-secondary fst-italic" style="font-size: 11px;">View only (not assigned to you)</div>
                                </template>
                            </div>
                        </template>
                        <template x-if="columns['Open'].length === 0">
                            <p class="small text-secondary text-center fst-italic py-4 mb-0">No open tickets</p>
                        </template>
                    </div>
                </div>
            </div>

            <!-- IN PROGRESS COLUMN -->
            <div class="col-lg-4">
                <div class="bt-card p-3 h-100" style="background-color: #f8fafc;">
                    <div class="d-flex justify-content-between align-items-center px-2 pb-3 mb-3 border-bottom">
                        <span class="fw-bold small" style="color: #7e22ce;">In Progress</span>
                        <span class="badge rounded-pill badge-soft-purple" x-text="columns['In Progress'].length"></span>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <template x-for="ticket in columns['In Progress']" :key="ticket.id">
                            <div class="bt-card p-3 card-hover">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="font-monospace text-secondary" style="font-size: 11px;" x-text="'#' + ticket.id + ' · ' + ticket.Category"></span>
                                    <span class="badge rounded-pill" :class="priorityBadge(ticket.Priority)" x-text="ticket.Priority"></span>
                                </div>
                                <a :href="ticket.showUrl" class="fw-semibold small text-dark text-decoration-none d-block mb-2" x-text="ticket.Title"></a>
                                <div class="text-secondary mb-3" style="font-size: 12px;" x-text="'Assignee: ' + ticket.Assignee"></div>
                                <template x-if="ticket.canUpdate">
                                    <div class="d-flex gap-2">
                                        <button type="button" @click="moveTicket(ticket, 'In Progress', 'Resolved')" class="btn btn-sm btn-success flex-grow-1">Mark Resolved</button>
                                        <button type="button" @click="moveTicket(ticket, 'In Progress', 'Open')" class="btn btn-sm btn-outline-secondary">Reopen</button>
                                    </div>
                                </template>
                                <template x-if="!ticket.canUpdate">
                                    <div class="text-secondary fst-italic" style="font-size: 11px;">View only (not assigned to you)</div>
                                </template>
                            </div>
                        </template>
                        <template x-if="columns['In Progress'].length === 0">
                            <p class="small text-secondary text-center fst-italic py-4 mb-0">No active tickets</p>
                        </template>
                    </div>
                </div>
            </div>

            <!-- RESOLVED COLUMN -->
            <div class="col-lg-4">
                <div class="bt-card p-3 h-100" style="background-color: #f8fafc;">
                    <div class="d-flex justify-content-between align-items-center px-2 pb-3 mb-3 border-bottom">
                        <span class="fw-bold small text-success">Resolved</span>
                        <span class="badge rounded-pill badge-soft-success" x-text="columns['Resolved'].length"></span>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <template x-for="ticket in columns['Resolved']" :key="ticket.id">
                            <div class="bt-card p-3 card-hover">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="font-monospace text-secondary" style="font-size: 11px;" x-text="'#' + ticket.id + ' · ' + ticket.Category"></span>
                                    <span class="badge rounded-pill" :class="priorityBadge(ticket.Priority)" x-text="ticket.Priority"></span>
                                </div>
                                <a :href="ticket.showUrl" class="fw-semibold small text-dark text-decoration-none d-block mb-2" x-text="ticket.Title"></a>
                                <div class="text-secondary mb-3" style="font-size: 12px;" x-text="'Assignee: ' + ticket.Assignee"></div>
                                <template x-if="ticket.canUpdate">
                                    <div class="d-flex gap-2">
                                        <button type="button" @click="moveTicket(ticket, 'Resolved', 'In Progress')" class="btn btn-sm btn-outline-secondary flex-grow-1">Move Back to In Progress</button>
                                    </div>
                                </template>
                                <template x-if="!ticket.canUpdate">
                                    <div class="text-secondary fst-italic" style="font-size: 11px;">View only (not assigned to you)</div>
                                </template>
                            </div>
                        </template>
                        <template x-if="columns['Resolved'].length === 0">
                            <p class="small text-secondary text-center fst-italic py-4 mb-0">No resolved tickets</p>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
