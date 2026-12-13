<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <span class="font-monospace small fw-semibold text-secondary">#{{ $ticket->id }}</span>
                    <h2 class="font-display h4 fw-bold mb-0">{{ $ticket->Title }}</h2>
                </div>
                <p class="small text-secondary mb-0 mt-1">Ticket details &amp; activity timeline</p>
            </div>
            <div class="d-flex gap-2">
                @php
                    $currentUser = Auth::user();
                    $canEdit = $currentUser->isAdmin()
                        || ($currentUser->isDeveloper() && $currentUser->id === $ticket->assigned_to)
                        || ($currentUser->isReporter() && $currentUser->id === $ticket->user_id);
                @endphp
                @if($canEdit)
                    <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-indigo btn-sm rounded-3 px-3">
                        {{ $currentUser->isDeveloper() ? 'Update Status' : 'Edit Ticket' }}
                    </a>
                @endif
                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 px-3">
                    &larr; Back to Tickets
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4">
        <div class="d-flex flex-column gap-4" style="max-width: 960px; margin: 0 auto;">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition class="alert alert-success d-flex align-items-center justify-content-between rounded-3 mb-0">
                    <span class="small fw-medium">{{ session('success') }}</span>
                    <button type="button" @click="show = false" class="btn-close btn-sm"></button>
                </div>
            @endif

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
                $creatorRole = $ticket->user->role ?? 'reporter';
                $creatorRoleBadge = match ($creatorRole) {
                    'admin' => 'badge-soft-danger',
                    'developer' => 'badge-soft-primary',
                    default => 'bg-indigo-soft',
                };
            @endphp

            <!-- Metadata & Description -->
            <div class="bt-card overflow-hidden">
                <div class="p-4 border-bottom row g-3 m-0" style="background-color: #f2f3ff;">
                    <div class="col-6 col-md-3">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Creator</div>
                        <div class="mt-1 d-flex align-items-center gap-1 flex-wrap">
                            <span class="small fw-semibold">{{ $ticket->user->name }}</span>
                            <span class="badge rounded-pill {{ $creatorRoleBadge }}" style="font-size: 10px;">{{ ucfirst($creatorRole) }}</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Assigned To</div>
                        <div class="mt-1 small fw-medium {{ $ticket->assignee ? 'text-dark' : 'text-secondary fst-italic' }}">
                            {{ $ticket->assignee?->name ?? 'Unassigned' }}
                        </div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Category</div>
                        <div class="mt-1 small fw-medium">{{ $ticket->Category }}</div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Priority</div>
                        <div class="mt-1"><span class="badge rounded-pill {{ $priorityBadge }}">{{ $ticket->Priority }}</span></div>
                    </div>
                    <div class="col-4 col-md-2">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Status</div>
                        <div class="mt-1"><span class="badge rounded-pill {{ $statusBadge }}">{{ $ticket->Status }}</span></div>
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="text-uppercase text-secondary fw-semibold mb-2" style="font-size: 11px;">Description</h3>
                    <div class="small text-dark" style="white-space: pre-line; line-height: 1.65;">{{ $ticket->Description }}</div>
                </div>
            </div>

            <!-- Activity Comments Timeline -->
            <div class="bt-card p-4"
                 x-data="{
                     comments: {{ Js::from($ticket->comments->map(fn ($c) => [
                         'id' => $c->id,
                         'author' => $c->user->name,
                         'role' => ucfirst($c->user->role ?? 'reporter'),
                         'comment' => $c->comment,
                         'time' => $c->created_at?->diffForHumans() ?? 'Just now',
                     ])->values()->all()) }},
                     commentText: '',
                     commentError: '',
                     submitting: false,
                     async submitComment(event) {
                         const form = event.target;
                         this.commentError = '';
                         this.submitting = true;
                         try {
                             const response = await fetch(form.action, {
                                 method: 'POST',
                                 headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                                 body: new FormData(form),
                             });
                             const data = await response.json();
                             if (response.ok && data.comment) {
                                 this.comments.push(data.comment);
                                 this.commentText = '';
                             } else if (response.status === 422 && data.errors) {
                                 this.commentError = data.errors.comment?.[0] || 'Unable to post comment.';
                             }
                         } finally {
                             this.submitting = false;
                         }
                     }
                 }">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                    <h3 class="font-display h6 fw-bold mb-0">Activity &amp; Retest Notes</h3>
                    <span class="small text-secondary" x-text="comments.length + ' ' + (comments.length === 1 ? 'comment' : 'comments')"></span>
                </div>

                <template x-if="comments.length > 0">
                    <div class="bt-timeline d-flex flex-column gap-3 mb-4">
                        <template x-for="item in comments" :key="item.id">
                            <div class="bt-timeline-item">
                                <span class="bt-timeline-dot"></span>
                                <div class="p-3 rounded-3 bg-light border">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="small fw-semibold" x-text="item.author"></span>
                                            <span class="badge rounded-pill bg-indigo-soft" style="font-size: 10px;" x-text="item.role"></span>
                                        </div>
                                        <span class="text-secondary" style="font-size: 11px;" x-text="item.time"></span>
                                    </div>
                                    <p class="small text-dark mb-0" style="white-space: pre-line;" x-text="item.comment"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
                <template x-if="comments.length === 0">
                    <p class="small text-secondary fst-italic mb-4">No activity notes yet. Add an update or retest note below.</p>
                </template>

                <form action="{{ route('tickets.comments.store', $ticket->id) }}" method="POST" @submit.prevent="submitComment($event)" class="border-top pt-3">
                    @csrf
                    <div class="mb-3">
                        <label for="comment" class="form-label small fw-semibold">Add Update / Retest Note</label>
                        <textarea id="comment" name="comment" x-model="commentText" rows="3" required
                                  :class="commentError ? 'is-invalid' : ''"
                                  class="form-control rounded-3"
                                  placeholder="Write a status update, fix note, or QA retest result..."></textarea>
                        <div x-show="commentError" x-cloak class="text-danger small mt-1" x-text="commentError"></div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" :disabled="submitting" class="btn btn-indigo rounded-3 px-4">
                            <span x-show="!submitting">Post Comment</span>
                            <span x-show="submitting" x-cloak>Posting...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
