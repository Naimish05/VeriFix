<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">IT Support &amp; Bug Tracker</h2>
                <p class="small text-secondary mb-0">Monitor, triage, and resolve incoming engineering and IT support requests.</p>
            </div>
            <button type="button" x-data @click="$dispatch('open-create-ticket')" class="btn btn-indigo rounded-3 px-3 py-2 align-self-start align-self-sm-auto">
                + Create New Ticket
            </button>
        </div>
    </x-slot>

    @php
        $currentUser = Auth::user();
        $isDeveloper = $currentUser->isDeveloper();
        $isAdmin = $currentUser->isAdmin();
        $openCreateOnLoad = request()->boolean('create') || ($errors->any() && old('_form') === 'create');
        $openEditOnLoad = $errors->any() && old('_form') === 'edit';
    @endphp

    <div class="container-xl py-4 px-3 px-sm-4"
         x-data="{
             createOpen: {{ $openCreateOnLoad ? 'true' : 'false' }},
             detailOpen: false,
             editOpen: {{ $openEditOnLoad ? 'true' : 'false' }},
             loading: false,
             submitting: false,
             createErrors: {},
             editErrors: {},
             commentText: '',
             commentError: '',
             reopenBoxOpen: false,
             reopenReason: '',
             reopenError: '',
             stats: {{ Js::from($stats) }},
             filters: {
                 search: {{ Js::from(request('search', '')) }},
                 Status: {{ Js::from(request('Status', '')) }},
                 Priority: {{ Js::from(request('Priority', '')) }},
                 Category: {{ Js::from(request('Category', '')) }},
                 assigned_to_me: {{ request()->boolean('assigned_to_me') ? 'true' : 'false' }},
             },
             activeTicket: null,
             editTicket: {{ $openEditOnLoad ? Js::from([
                 'id' => old('_ticket_id'),
                 'Title' => old('Title'),
                 'Description' => old('Description'),
                 'Category' => old('Category'),
                 'Priority' => old('Priority'),
                 'Status' => old('Status'),
                 'assigned_to' => old('assigned_to'),
                 'updateUrl' => url('/tickets/' . old('_ticket_id')),
             ]) : 'null' }},
             buildFilterUrl() {
                 const params = new URLSearchParams();
                 if (this.filters.search.trim() !== '') params.set('search', this.filters.search.trim());
                 if (this.filters.Status !== '') params.set('Status', this.filters.Status);
                 if (this.filters.Priority !== '') params.set('Priority', this.filters.Priority);
                 if (this.filters.Category !== '') params.set('Category', this.filters.Category);
                 if (this.filters.assigned_to_me) params.set('assigned_to_me', '1');
                 const qs = params.toString();
                 return '{{ route('tickets.index') }}' + (qs ? '?' + qs : '');
             },
             async fetchTickets(customUrl = null) {
                 const url = customUrl || this.buildFilterUrl();
                 this.loading = true;
                 try {
                     window.history.replaceState({}, '', url);
                     const response = await fetch(url, {
                         headers: { 'X-Requested-With': 'XMLHttpRequest' }
                     });
                     if (response.ok) {
                         this.$refs.tableContainer.innerHTML = await response.text();
                     }
                 } finally {
                     this.loading = false;
                 }
             },
             async submitCreateTicket(event) {
                 const form = event.target;
                 this.createErrors = {};
                 this.submitting = true;
                 try {
                     const response = await fetch(form.action, {
                         method: 'POST',
                         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                         body: new FormData(form),
                     });
                     const data = await response.json();
                     if (response.ok) {
                         if (data.stats) this.stats = data.stats;
                         form.reset();
                         this.createOpen = false;
                         await this.fetchTickets();
                     } else if (response.status === 422 && data.errors) {
                         this.createErrors = data.errors;
                     }
                 } finally {
                     this.submitting = false;
                 }
             },
             async submitReopen(event) {
                 const form = event.target;
                 this.reopenError = '';
                 this.submitting = true;
                 try {
                     const response = await fetch(form.action, {
                         method: 'POST',
                         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                         body: new FormData(form),
                     });
                     const data = await response.json();
                     if (response.ok) {
                         if (data.stats) this.stats = data.stats;
                         this.activeTicket.Status = 'In Progress';
                         this.activeTicket.statusBadge = 'badge-soft-purple';
                         this.activeTicket.canReopen = false;
                         if (data.comment) this.activeTicket.comments.push(data.comment);
                         this.reopenReason = '';
                         this.reopenBoxOpen = false;
                         await this.fetchTickets();
                     } else {
                         this.reopenError = data.message || 'Unable to reopen ticket.';
                     }
                 } finally {
                     this.submitting = false;
                 }
             },
             async submitUpdateTicket(event) {
                 const form = event.target;
                 this.editErrors = {};
                 this.submitting = true;
                 try {
                     const response = await fetch(form.action, {
                         method: 'POST',
                         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                         body: new FormData(form),
                     });
                     const data = await response.json();
                     if (response.ok) {
                         if (data.stats) this.stats = data.stats;
                         this.editOpen = false;
                         await this.fetchTickets();
                     } else if (response.status === 422 && data.errors) {
                         this.editErrors = data.errors;
                     }
                 } finally {
                     this.submitting = false;
                 }
             },
             async submitReopen(event) {
                 const form = event.target;
                 this.reopenError = '';
                 this.submitting = true;
                 try {
                     const response = await fetch(form.action, {
                         method: 'POST',
                         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                         body: new FormData(form),
                     });
                     const data = await response.json();
                     if (response.ok) {
                         if (data.stats) this.stats = data.stats;
                         this.activeTicket.Status = 'In Progress';
                         this.activeTicket.statusBadge = 'badge-soft-purple';
                         this.activeTicket.canReopen = false;
                         if (data.comment) this.activeTicket.comments.push(data.comment);
                         this.reopenReason = '';
                         this.reopenBoxOpen = false;
                         await this.fetchTickets();
                     } else {
                         this.reopenError = data.message || 'Unable to reopen ticket.';
                     }
                 } finally {
                     this.submitting = false;
                 }
             },
             async submitDeleteTicket(event) {
                 if (!confirm('Are you sure you want to delete this ticket?')) return;
                 const form = event.target;
                 this.loading = true;
                 try {
                     const response = await fetch(form.action, {
                         method: 'POST',
                         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                         body: new FormData(form),
                     });
                     const data = await response.json();
                     if (response.ok) {
                         if (data.stats) this.stats = data.stats;
                         await this.fetchTickets();
                     }
                 } finally {
                     this.loading = false;
                 }
             },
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
                         this.activeTicket.comments.push(data.comment);
                         this.commentText = '';
                         await this.fetchTickets();
                     } else if (response.status === 422 && data.errors) {
                         this.commentError = data.errors.comment?.[0] || 'Unable to post comment.';
                     }
                 } finally {
                     this.submitting = false;
                 }
             },
             async submitReopen(event) {
                 const form = event.target;
                 this.reopenError = '';
                 this.submitting = true;
                 try {
                     const response = await fetch(form.action, {
                         method: 'POST',
                         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                         body: new FormData(form),
                     });
                     const data = await response.json();
                     if (response.ok) {
                         if (data.stats) this.stats = data.stats;
                         this.activeTicket.Status = 'In Progress';
                         this.activeTicket.statusBadge = 'badge-soft-purple';
                         this.activeTicket.canReopen = false;
                         if (data.comment) this.activeTicket.comments.push(data.comment);
                         this.reopenReason = '';
                         this.reopenBoxOpen = false;
                         await this.fetchTickets();
                     } else {
                         this.reopenError = data.message || 'Unable to reopen ticket.';
                     }
                 } finally {
                     this.submitting = false;
                 }
             },
             setStatusFilter(status) {
                 this.filters.Status = status;
                 this.fetchTickets();
             },
             resetFilters() {
                 this.filters.search = '';
                 this.filters.Status = '';
                 this.filters.Priority = '';
                 this.filters.Category = '';
                 this.filters.assigned_to_me = false;
                 this.fetchTickets();
             },
             handlePaginationClick(event) {
                 const link = event.target.closest('a');
                 if (link && link.href) {
                     this.fetchTickets(link.href);
                 }
             },
             openDetail(ticket) {
                 this.commentText = '';
                 this.commentError = '';
                 this.reopenBoxOpen = false;
                 this.reopenReason = '';
                 this.reopenError = '';
                 this.activeTicket = ticket;
                 this.detailOpen = true;
                 this.$nextTick(() => {
                     if (this.$refs.detailBody) {
                         this.$refs.detailBody.scrollTop = 0;
                     }
                 });
             },
             openEdit(ticket) {
                 this.editErrors = {};
                 this.detailOpen = false;
                 this.editTicket = { ...ticket };
                 this.editOpen = true;
             },
             closeAll() {
                 this.createOpen = false;
                 this.detailOpen = false;
                 this.editOpen = false;
             }
         }"
         @open-create-ticket.window="createErrors = {}; createOpen = true"
         @keydown.escape.window="closeAll()">

        <div class="d-flex flex-column gap-4">

            <!-- Clickable Bento KPI Cards (Zero Refresh) -->
            <div class="row g-3">
                <div class="col-sm-6 col-lg-3 animate-enter-delay-1">
                    <a href="{{ route('tickets.index') }}" @click.prevent="setStatusFilter('')"
                       :class="filters.Status === '' ? 'border-primary' : ''"
                       class="bt-card p-4 d-flex align-items-center justify-content-between text-decoration-none text-dark card-hover h-100">
                        <div>
                            <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Total Tickets</div>
                            <div class="font-display fs-2 fw-bold mt-1" x-text="stats.total">{{ $stats['total'] }}</div>
                        </div>
                        <div class="rounded-4 bg-light text-dark d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3 animate-enter-delay-2">
                    <a href="{{ route('tickets.index', ['Status' => 'Open']) }}" @click.prevent="setStatusFilter('Open')"
                       :class="filters.Status === 'Open' ? 'border-primary' : ''"
                       class="bt-card p-4 d-flex align-items-center justify-content-between text-decoration-none text-dark card-hover h-100">
                        <div>
                            <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Open</div>
                            <div class="font-display fs-2 fw-bold text-primary mt-1" x-text="stats.open">{{ $stats['open'] }}</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center text-primary" style="width: 48px; height: 48px; background: #eff6ff;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3 animate-enter-delay-3">
                    <a href="{{ route('tickets.index', ['Status' => 'In Progress']) }}" @click.prevent="setStatusFilter('In Progress')"
                       :class="filters.Status === 'In Progress' ? 'border-primary' : ''"
                       class="bt-card p-4 d-flex align-items-center justify-content-between text-decoration-none text-dark card-hover h-100">
                        <div>
                            <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">In Progress</div>
                            <div class="font-display fs-2 fw-bold mt-1" style="color: #7e22ce;" x-text="stats.in_progress">{{ $stats['in_progress'] }}</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #faf5ff; color: #7e22ce;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3 animate-enter-delay-4">
                    <a href="{{ route('tickets.index', ['Status' => 'Resolved']) }}" @click.prevent="setStatusFilter('Resolved')"
                       :class="filters.Status === 'Resolved' ? 'border-success' : ''"
                       class="bt-card p-4 d-flex align-items-center justify-content-between text-decoration-none text-dark card-hover h-100">
                        <div>
                            <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Resolved</div>
                            <div class="font-display fs-2 fw-bold text-success mt-1" x-text="stats.resolved">{{ $stats['resolved'] }}</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center text-success" style="width: 48px; height: 48px; background: #ecfdf5;">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Search & Filters (Zero Refresh) -->
            <div class="bt-card p-4">
                <form method="GET" action="{{ route('tickets.index') }}" @submit.prevent="fetchTickets()" class="row g-3 align-items-end">
                    <div class="col-md-4 col-lg-3">
                        <label for="search" class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 11px;">Search Title</label>
                        <input id="search" type="text" name="search" x-model="filters.search" @input.debounce.250ms="fetchTickets()" placeholder="Search tickets by title..." class="form-control form-control-sm rounded-3">
                    </div>

                    <div class="col-6 col-md-4 col-lg-2">
                        <label for="Status" class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 11px;">Status</label>
                        <select id="Status" name="Status" x-model="filters.Status" @change="fetchTickets()" class="form-select form-select-sm rounded-3">
                            <option value="">All Statuses</option>
                            <option value="Open">Open</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Resolved">Resolved</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-4 col-lg-2">
                        <label for="Priority" class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 11px;">Priority</label>
                        <select id="Priority" name="Priority" x-model="filters.Priority" @change="fetchTickets()" class="form-select form-select-sm rounded-3">
                            <option value="">All Priorities</option>
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-4 col-lg-2">
                        <label for="Category" class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 11px;">Category</label>
                        <select id="Category" name="Category" x-model="filters.Category" @change="fetchTickets()" class="form-select form-select-sm rounded-3">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 col-md-8 col-lg-3 d-flex align-items-center gap-2 flex-wrap">
                        @if(!$currentUser->isReporter())
                            <div class="form-check form-check-inline mb-0 me-1">
                                <input id="assigned_to_me" type="checkbox" name="assigned_to_me" value="1" x-model="filters.assigned_to_me" @change="fetchTickets()" class="form-check-input">
                                <label for="assigned_to_me" class="form-check-label small fw-semibold">Mine</label>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-dark btn-sm rounded-3 px-3">Filter</button>
                        <button type="button" @click="resetFilters()" class="btn btn-outline-secondary btn-sm rounded-3">Reset</button>
                    </div>
                </form>
            </div>

            <!-- Tickets Table (AJAX Partial Container) -->
            <div x-ref="tableContainer" :class="loading ? 'opacity-50' : 'opacity-100'" class="bt-card overflow-hidden" style="transition: opacity 0.15s ease;">
                @include('tickets.partials.table')
            </div>
        </div>

        <template x-teleport="body">
            <div>
                <!-- 1. CREATE TICKET POPUP MODAL -->
                <div x-show="createOpen" x-cloak x-transition.opacity @click="createOpen = false" class="bt-modal-backdrop">
            <div x-show="createOpen" x-transition @click.stop class="bt-card shadow-lg w-100 overflow-hidden d-flex flex-column" style="max-width: 640px; max-height: 90vh;">
                <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center flex-shrink-0" style="background-color: #f2f3ff;">
                    <div>
                        <h3 class="font-display h6 fw-bold mb-0">Create New Ticket</h3>
                        <p class="small text-secondary mb-0" style="font-size: 12px;">Report a new bug or IT support request.</p>
                    </div>
                    <button type="button" @click="createOpen = false" class="btn-close btn-sm"></button>
                </div>

                <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data" @submit.prevent="submitCreateTicket($event)" class="p-4 overflow-auto">
                    @csrf
                    <input type="hidden" name="_form" value="create">

                    <div class="mb-3">
                        <label for="create_Title" class="form-label small fw-semibold">Issue / Bug Title</label>
                        <input id="create_Title" type="text" name="Title" value="{{ old('_form') === 'create' ? old('Title') : '' }}" required
                               placeholder="e.g., Login page throws a 500 error" :class="createErrors.Title ? 'is-invalid' : ''" class="form-control rounded-3">
                        <div x-show="createErrors.Title" x-cloak class="text-danger small mt-1" x-text="createErrors.Title?.[0]"></div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="create_Category" class="form-label small fw-semibold">Category</label>
                            <select id="create_Category" name="Category" :class="createErrors.Category ? 'is-invalid' : ''" class="form-select rounded-3">
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ (old('_form') === 'create' ? old('Category') : '') == $category ? 'selected' : '' }}>
                                        {{ $category === 'Software' ? 'Software / Bug' : $category }}
                                    </option>
                                @endforeach
                            </select>
                            <div x-show="createErrors.Category" x-cloak class="text-danger small mt-1" x-text="createErrors.Category?.[0]"></div>
                        </div>

                        <div class="col-sm-6">
                            <label for="create_Priority" class="form-label small fw-semibold">Priority</label>
                            <select id="create_Priority" name="Priority" :class="createErrors.Priority ? 'is-invalid' : ''" class="form-select rounded-3">
                                <option value="Low" {{ (old('_form') === 'create' ? old('Priority') : '') == 'Low' ? 'selected' : '' }}>Low</option>
                                <option value="Medium" {{ (old('_form') === 'create' ? old('Priority', 'Medium') : 'Medium') == 'Medium' ? 'selected' : '' }}>Medium</option>
                                <option value="High" {{ (old('_form') === 'create' ? old('Priority') : '') == 'High' ? 'selected' : '' }}>High</option>
                            </select>
                            <div x-show="createErrors.Priority" x-cloak class="text-danger small mt-1" x-text="createErrors.Priority?.[0]"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="create_Description" class="form-label small fw-semibold">Description</label>
                        <textarea id="create_Description" name="Description" rows="3" required
                                  placeholder="Describe the issue in detail..." :class="createErrors.Description ? 'is-invalid' : ''" class="form-control rounded-3">{{ old('_form') === 'create' ? old('Description') : '' }}</textarea>
                        <div x-show="createErrors.Description" x-cloak class="text-danger small mt-1" x-text="createErrors.Description?.[0]"></div>
                    </div>

                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <div class="text-uppercase text-secondary fw-semibold mb-2" style="font-size: 11px;">Structured QA Details <span class="fw-normal text-lowercase">(optional)</span></div>

                        <div class="mb-2">
                            <label for="create_environment" class="form-label small fw-semibold mb-1">Environment (Browser / OS / Build)</label>
                            <input id="create_environment" type="text" name="environment" value="{{ old('_form') === 'create' ? old('environment') : '' }}"
                                   placeholder="e.g., Chrome 130 · Ubuntu 24.04 · Production" class="form-control form-control-sm rounded-3">
                        </div>

                        <div class="mb-2">
                            <label for="create_steps_to_reproduce" class="form-label small fw-semibold mb-1">Steps to Reproduce</label>
                            <textarea id="create_steps_to_reproduce" name="steps_to_reproduce" rows="2"
                                      placeholder="1. Open login page&#10;2. Submit empty form&#10;3. Observe 500 error" class="form-control form-control-sm rounded-3">{{ old('_form') === 'create' ? old('steps_to_reproduce') : '' }}</textarea>
                        </div>

                        <div class="row g-2">
                            <div class="col-sm-6">
                                <label for="create_expected_result" class="form-label small fw-semibold mb-1">Expected Result</label>
                                <textarea id="create_expected_result" name="expected_result" rows="2"
                                          placeholder="What should happen?" class="form-control form-control-sm rounded-3">{{ old('_form') === 'create' ? old('expected_result') : '' }}</textarea>
                            </div>
                            <div class="col-sm-6">
                                <label for="create_actual_result" class="form-label small fw-semibold mb-1">Actual Result</label>
                                <textarea id="create_actual_result" name="actual_result" rows="2"
                                          placeholder="What actually happened?" class="form-control form-control-sm rounded-3">{{ old('_form') === 'create' ? old('actual_result') : '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="create_attachment" class="form-label small fw-semibold">Screenshot / Attachment <span class="text-secondary fw-normal">(Optional)</span></label>
                        <input id="create_attachment" type="file" name="attachment" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.txt,.log,.zip"
                               :class="createErrors.attachment ? 'is-invalid' : ''" class="form-control form-control-sm rounded-3">
                        <div class="form-text" style="font-size: 11px;">Max 5MB &middot; PNG, JPG, WEBP, GIF, PDF, TXT, LOG, ZIP</div>
                        <div x-show="createErrors.attachment" x-cloak class="text-danger small mt-1" x-text="createErrors.attachment?.[0]"></div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <button type="button" @click="createOpen = false" class="btn btn-outline-secondary rounded-3">Cancel</button>
                        <button type="submit" :disabled="submitting" class="btn btn-indigo rounded-3 px-4">
                            <span x-show="!submitting">Save Ticket</span>
                            <span x-show="submitting" x-cloak>Saving...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 2. TICKET DETAIL & ACTIVITY TIMELINE POPUP MODAL -->
        <div x-show="detailOpen" x-cloak x-transition.opacity @click="detailOpen = false" class="bt-modal-backdrop">
            <div x-show="detailOpen" x-transition @click.stop class="bt-card shadow-lg w-100 overflow-hidden d-flex flex-column" style="max-width: 680px; max-height: 90vh;">
                <template x-if="activeTicket">
                    <div class="d-flex flex-column" style="max-height: 90vh;">
                        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-start gap-3" style="background-color: #f2f3ff;">
                            <div>
                                <div class="small text-secondary">
                                    <span class="font-monospace fw-semibold" x-text="'#' + activeTicket.id"></span>
                                    &middot;
                                    <span x-text="activeTicket.Category"></span>
                                </div>
                                <h3 class="font-display h5 fw-bold mb-0 mt-1" x-text="activeTicket.Title"></h3>
                            </div>
                            <button type="button" @click="detailOpen = false" class="btn-close btn-sm mt-1"></button>
                        </div>

                        <div x-ref="detailBody" class="p-4 overflow-auto flex-grow-1 d-flex flex-column gap-4">
                            <div class="row g-2 p-3 rounded-3 bg-light border m-0">
                                <div class="col-6 col-sm-3">
                                    <div class="text-uppercase text-secondary fw-semibold" style="font-size: 10px;">Priority</div>
                                    <span class="badge rounded-pill mt-1" :class="activeTicket.priorityBadge" x-text="activeTicket.Priority"></span>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="text-uppercase text-secondary fw-semibold" style="font-size: 10px;">Status</div>
                                    <span class="badge rounded-pill mt-1" :class="activeTicket.statusBadge" x-text="activeTicket.Status"></span>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="text-uppercase text-secondary fw-semibold" style="font-size: 10px;">Reporter</div>
                                    <div class="small fw-semibold mt-1" x-text="activeTicket.Reporter + ' (' + activeTicket.ReporterRole + ')'"></div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="text-uppercase text-secondary fw-semibold" style="font-size: 10px;">Assigned To</div>
                                    <div class="small fw-semibold mt-1" x-text="activeTicket.Assignee"></div>
                                </div>
                            </div>

                            <div>
                                <div class="text-uppercase text-secondary fw-semibold mb-2" style="font-size: 11px;">Description</div>
                                <div class="p-3 rounded-3 bg-light border small" style="white-space: pre-line;" x-text="activeTicket.Description"></div>
                            </div>

                            <template x-if="activeTicket.environment || activeTicket.steps_to_reproduce || activeTicket.expected_result || activeTicket.actual_result">
                                <div>
                                    <div class="text-uppercase text-secondary fw-semibold mb-2" style="font-size: 11px;">QA Reproduction &amp; Verification Details</div>
                                    <div class="p-3 rounded-3 bg-light border d-flex flex-column gap-3 small">
                                        <template x-if="activeTicket.environment">
                                            <div>
                                                <span class="text-uppercase text-secondary fw-semibold d-block mb-1" style="font-size: 10px;">Environment</span>
                                                <span class="badge rounded-pill badge-soft-secondary" x-text="activeTicket.environment"></span>
                                            </div>
                                        </template>
                                        <template x-if="activeTicket.steps_to_reproduce">
                                            <div>
                                                <span class="text-uppercase text-secondary fw-semibold d-block mb-1" style="font-size: 10px;">Steps to Reproduce</span>
                                                <div style="white-space: pre-line;" x-text="activeTicket.steps_to_reproduce"></div>
                                            </div>
                                        </template>
                                        <template x-if="activeTicket.expected_result || activeTicket.actual_result">
                                            <div class="row g-2">
                                                <template x-if="activeTicket.expected_result">
                                                    <div class="col-sm-6">
                                                        <span class="text-uppercase text-success fw-semibold d-block mb-1" style="font-size: 10px;">Expected Result</span>
                                                        <div class="p-2 rounded-3 border bg-white" style="white-space: pre-line;" x-text="activeTicket.expected_result"></div>
                                                    </div>
                                                </template>
                                                <template x-if="activeTicket.actual_result">
                                                    <div class="col-sm-6">
                                                        <span class="text-uppercase text-danger fw-semibold d-block mb-1" style="font-size: 10px;">Actual Result</span>
                                                        <div class="p-2 rounded-3 border bg-white" style="white-space: pre-line;" x-text="activeTicket.actual_result"></div>
                                                    </div>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <template x-if="activeTicket.attachmentUrl">
                                <div>
                                    <div class="text-uppercase text-secondary fw-semibold mb-2" style="font-size: 11px;">Attachment</div>
                                    <div class="p-3 rounded-3 bg-light border">
                                        <template x-if="activeTicket.isImageAttachment">
                                            <div>
                                                <a :href="activeTicket.attachmentUrl" target="_blank" rel="noopener noreferrer" class="d-inline-block">
                                                    <img :src="activeTicket.attachmentUrl" :alt="activeTicket.attachmentName || 'Ticket attachment'" class="img-fluid rounded-3 border" style="max-height: 220px; object-fit: contain;">
                                                </a>
                                                <div class="mt-2 d-flex align-items-center justify-content-between gap-2 small">
                                                    <span class="text-secondary text-truncate" x-text="activeTicket.attachmentName"></span>
                                                    <a :href="activeTicket.attachmentUrl" target="_blank" rel="noopener noreferrer" class="fw-semibold text-indigo text-decoration-none flex-shrink-0">Open Full Image &rarr;</a>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="!activeTicket.isImageAttachment">
                                            <div class="d-flex align-items-center justify-content-between gap-2 small">
                                                <span class="fw-medium text-truncate" x-text="activeTicket.attachmentName || 'Attachment'"></span>
                                                <a :href="activeTicket.attachmentUrl" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary rounded-3 flex-shrink-0">Download File</a>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Activity &amp; Retest Notes</span>
                                    <span class="small text-secondary" x-text="activeTicket.comments.length + ' notes'"></span>
                                </div>

                                <template x-if="activeTicket.comments.length > 0">
                                    <div class="bt-timeline d-flex flex-column gap-2 mb-3">
                                        <template x-for="item in activeTicket.comments" :key="item.id">
                                            <div class="bt-timeline-item">
                                                <span class="bt-timeline-dot"></span>
                                                <div class="p-2 px-3 rounded-3 bg-light border small">
                                                    <div class="d-flex justify-content-between gap-2 mb-1">
                                                        <span class="fw-semibold" x-text="item.author + ' · ' + item.role"></span>
                                                        <span class="text-secondary" style="font-size: 11px;" x-text="item.time"></span>
                                                    </div>
                                                    <div class="text-dark" style="white-space: pre-line;" x-text="item.comment"></div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="activeTicket.comments.length === 0">
                                    <p class="small text-secondary fst-italic mb-3">No activity notes yet.</p>
                                </template>

                                <form :action="activeTicket.commentUrl" method="POST" @submit.prevent="submitComment($event)">
                                    @csrf
                                    <textarea name="comment" x-model="commentText" rows="2" required placeholder="Add an update or QA retest note..." class="form-control form-control-sm rounded-3 mb-2"></textarea>
                                    <div x-show="commentError" x-cloak class="text-danger small mb-2" x-text="commentError"></div>
                                    <div class="d-flex justify-content-end">
                                        <button type="submit" :disabled="submitting" class="btn btn-dark btn-sm rounded-3 px-3">
                                            <span x-show="!submitting">Post Comment</span>
                                            <span x-show="submitting" x-cloak>Posting...</span>
                                        </button>
                                    </div>
                                </form>

                                <template x-if="activeTicket.canReopen">
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center justify-content-between gap-2">
                                            <span class="small text-secondary">Fix failed QA retest?</span>
                                            <button type="button" @click="reopenBoxOpen = !reopenBoxOpen" class="btn btn-outline-warning btn-sm rounded-3 px-3 fw-semibold">
                                                Reopen Ticket
                                            </button>
                                        </div>
                                        <form x-show="reopenBoxOpen" x-cloak :action="activeTicket.reopenUrl" method="POST" @submit.prevent="submitReopen($event)" class="mt-2 p-3 rounded-3 bg-light border">
                                            @csrf
                                            <label class="form-label small fw-semibold mb-1">Reopen Reason <span class="text-secondary fw-normal">(Optional)</span></label>
                                            <input type="text" name="reason" x-model="reopenReason" placeholder="e.g., Issue still reproduces on Safari mobile..." class="form-control form-control-sm rounded-3 mb-2">
                                            <div x-show="reopenError" x-cloak class="text-danger small mb-2" x-text="reopenError"></div>
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="button" @click="reopenBoxOpen = false" class="btn btn-outline-secondary btn-sm rounded-3">Cancel</button>
                                                <button type="submit" :disabled="submitting" class="btn btn-warning btn-sm rounded-3 fw-semibold">
                                                    <span x-show="!submitting">Confirm Reopen &rarr; In Progress</span>
                                                    <span x-show="submitting" x-cloak>Reopening...</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="px-4 py-3 border-top bg-light d-flex justify-content-between align-items-center gap-2">
                            <a :href="activeTicket.showUrl" class="small fw-semibold text-secondary text-decoration-none">Open Full Page &rarr;</a>
                            <div class="d-flex gap-2">
                                <button type="button" @click="detailOpen = false" class="btn btn-outline-secondary btn-sm rounded-3 px-3">Close</button>
                                <template x-if="activeTicket.canEdit">
                                    <button type="button" @click="openEdit(activeTicket)" class="btn btn-indigo btn-sm rounded-3 px-3" x-text="activeTicket.editLabel"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- 3. UPDATE TICKET POPUP MODAL -->
        <div x-show="editOpen" x-cloak x-transition.opacity @click="editOpen = false" class="bt-modal-backdrop">
            <div x-show="editOpen" x-transition @click.stop class="bt-card shadow-lg w-100 overflow-hidden d-flex flex-column" style="max-width: 640px; max-height: 90vh;">
                <template x-if="editTicket">
                    <div class="d-flex flex-column" style="max-height: 90vh;">
                        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center flex-shrink-0" style="background-color: #f2f3ff;">
                            <div>
                                <h3 class="font-display h6 fw-bold mb-0" x-text="'Update Ticket #' + editTicket.id"></h3>
                                <p class="small text-secondary mb-0" style="font-size: 12px;">Modify ticket details or update its current status.</p>
                            </div>
                            <button type="button" @click="editOpen = false" class="btn-close btn-sm"></button>
                        </div>

                        <form :action="editTicket.updateUrl" method="POST" enctype="multipart/form-data" @submit.prevent="submitUpdateTicket($event)" class="p-4 overflow-auto">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_form" value="edit">
                            <input type="hidden" name="_ticket_id" :value="editTicket.id">

                            @if($isDeveloper)
                                <div class="alert alert-info small rounded-3 py-2 px-3 mb-3">
                                    Developer mode: You can only update the ticket <strong>Status</strong>.
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="edit_Title" class="form-label small fw-semibold">Title</label>
                                <input id="edit_Title" type="text" name="Title" x-model="editTicket.Title" required @disabled($isDeveloper) :class="editErrors.Title ? 'is-invalid' : ''" class="form-control rounded-3">
                                <div x-show="editErrors.Title" x-cloak class="text-danger small mt-1" x-text="editErrors.Title?.[0]"></div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-4">
                                    <label for="edit_Category" class="form-label small fw-semibold">Category</label>
                                    <select id="edit_Category" name="Category" x-model="editTicket.Category" @disabled($isDeveloper) :class="editErrors.Category ? 'is-invalid' : ''" class="form-select rounded-3">
                                        @foreach($categories as $category)
                                            <option value="{{ $category }}">{{ $category === 'Software' ? 'Software / Bug' : $category }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-4">
                                    <label for="edit_Priority" class="form-label small fw-semibold">Priority</label>
                                    <select id="edit_Priority" name="Priority" x-model="editTicket.Priority" @disabled($isDeveloper) :class="editErrors.Priority ? 'is-invalid' : ''" class="form-select rounded-3">
                                        <option value="Low">Low</option>
                                        <option value="Medium">Medium</option>
                                        <option value="High">High</option>
                                    </select>
                                </div>

                                <div class="col-sm-4">
                                    <label for="edit_Status" class="form-label small fw-semibold">Status</label>
                                    <select id="edit_Status" name="Status" x-model="editTicket.Status" :class="editErrors.Status ? 'is-invalid' : ''" class="form-select rounded-3">
                                        <option value="Open">Open</option>
                                        <option value="In Progress">In Progress</option>
                                        <option value="Resolved">Resolved</option>
                                    </select>
                                </div>
                            </div>

                            @if($isAdmin)
                                <div class="mb-3">
                                    <label for="edit_assigned_to" class="form-label small fw-semibold">Assign To (Developer / Admin)</label>
                                    <select id="edit_assigned_to" name="assigned_to" x-model="editTicket.assigned_to" class="form-select rounded-3">
                                        <option value="">Unassigned</option>
                                        @foreach($developers as $dev)
                                            <option value="{{ $dev->id }}">{{ $dev->name }} ({{ ucfirst($dev->role) }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label for="edit_Description" class="form-label small fw-semibold">Description</label>
                                <textarea id="edit_Description" name="Description" rows="3" required @disabled($isDeveloper) x-model="editTicket.Description" :class="editErrors.Description ? 'is-invalid' : ''" class="form-control rounded-3"></textarea>
                                <div x-show="editErrors.Description" x-cloak class="text-danger small mt-1" x-text="editErrors.Description?.[0]"></div>
                            </div>

                            @if(!$isDeveloper)
                                <div class="p-3 rounded-3 bg-light border mb-3">
                                    <div class="text-uppercase text-secondary fw-semibold mb-2" style="font-size: 11px;">Structured QA Details <span class="fw-normal text-lowercase">(optional)</span></div>

                                    <div class="mb-2">
                                        <label for="edit_environment" class="form-label small fw-semibold mb-1">Environment (Browser / OS / Build)</label>
                                        <input id="edit_environment" type="text" name="environment" x-model="editTicket.environment"
                                               placeholder="e.g., Chrome 130 · Ubuntu 24.04 · Production" class="form-control form-control-sm rounded-3">
                                    </div>

                                    <div class="mb-2">
                                        <label for="edit_steps_to_reproduce" class="form-label small fw-semibold mb-1">Steps to Reproduce</label>
                                        <textarea id="edit_steps_to_reproduce" name="steps_to_reproduce" rows="2" x-model="editTicket.steps_to_reproduce"
                                                  placeholder="1. Open login page..." class="form-control form-control-sm rounded-3"></textarea>
                                    </div>

                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <label for="edit_expected_result" class="form-label small fw-semibold mb-1">Expected Result</label>
                                            <textarea id="edit_expected_result" name="expected_result" rows="2" x-model="editTicket.expected_result"
                                                      placeholder="What should happen?" class="form-control form-control-sm rounded-3"></textarea>
                                        </div>
                                        <div class="col-sm-6">
                                            <label for="edit_actual_result" class="form-label small fw-semibold mb-1">Actual Result</label>
                                            <textarea id="edit_actual_result" name="actual_result" rows="2" x-model="editTicket.actual_result"
                                                      placeholder="What actually happened?" class="form-control form-control-sm rounded-3"></textarea>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if(!$isDeveloper)
                                <div class="mb-4">
                                    <label for="edit_attachment" class="form-label small fw-semibold">Screenshot / Attachment</label>
                                    <template x-if="editTicket.attachmentUrl">
                                        <div class="p-2 px-3 rounded-3 bg-light border mb-2 d-flex align-items-center justify-content-between gap-2 small">
                                            <a :href="editTicket.attachmentUrl" target="_blank" rel="noopener noreferrer" class="text-indigo fw-medium text-decoration-none text-truncate" x-text="editTicket.attachmentName || 'Current Attachment'"></a>
                                            <label class="form-check-label d-inline-flex align-items-center gap-1 text-danger mb-0 flex-shrink-0" style="cursor: pointer; font-size: 12px;">
                                                <input type="checkbox" name="remove_attachment" value="1" class="form-check-input mt-0">
                                                Remove
                                            </label>
                                        </div>
                                    </template>
                                    <input id="edit_attachment" type="file" name="attachment" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.txt,.log,.zip"
                                           :class="editErrors.attachment ? 'is-invalid' : ''" class="form-control form-control-sm rounded-3">
                                    <div class="form-text" style="font-size: 11px;">Upload a new file to add or replace (Max 5MB).</div>
                                    <div x-show="editErrors.attachment" x-cloak class="text-danger small mt-1" x-text="editErrors.attachment?.[0]"></div>
                                </div>
                            @endif

                            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                                <button type="button" @click="editOpen = false" class="btn btn-outline-secondary rounded-3">Cancel</button>
                                <button type="submit" :disabled="submitting" class="btn btn-indigo rounded-3 px-4">
                                    <span x-show="!submitting">Update Ticket</span>
                                    <span x-show="submitting" x-cloak>Updating...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </template>
            </div>
        </div>
            </div>
        </template>
    </div>
</x-app-layout>
