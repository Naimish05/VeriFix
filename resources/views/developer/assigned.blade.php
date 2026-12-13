<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">Assigned to Me</h2>
                <p class="small text-secondary mb-0">Your personal developer queue with instant status updates.</p>
            </div>
            <a href="{{ route('developer.board') }}" class="btn btn-indigo btn-sm rounded-3 px-3 align-self-start align-self-sm-auto">
                Open Sprint Board &rarr;
            </a>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4"
         x-data="{
             loading: false,
             statusFilter: {{ Js::from(request('Status', '')) }},
             stats: {{ Js::from($stats) }},
             buildUrl() {
                 return '{{ route('developer.assigned') }}' + (this.statusFilter ? '?Status=' + encodeURIComponent(this.statusFilter) : '');
             },
             async fetchAssigned() {
                 const url = this.buildUrl();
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
             setFilter(status) {
                 this.statusFilter = status;
                 this.fetchAssigned();
             },
             async submitQuickStatus(event) {
                 const form = event.target.closest('form');
                 this.loading = true;
                 try {
                     const response = await fetch(form.action, {
                         method: 'POST',
                         headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                         body: new FormData(form),
                     });
                     if (response.ok) {
                         await this.fetchAssigned();
                         // Refresh counts by reloading stats from board/assigned counts
                         const pageRes = await fetch('{{ route('developer.assigned') }}', { headers: { 'Accept': 'text/html' } });
                         if (pageRes.ok) {
                             const doc = new DOMParser().parseFromString(await pageRes.text(), 'text/html');
                             const statsAttr = doc.querySelector('[data-dev-stats]')?.getAttribute('data-dev-stats');
                             if (statsAttr) this.stats = JSON.parse(statsAttr);
                         }
                     }
                 } finally {
                     this.loading = false;
                 }
             }
         }">

        <div class="d-flex flex-column gap-4" data-dev-stats="{{ json_encode($stats) }}">
            <!-- Clickable Status Filter Cards (Zero Refresh) -->
            <div class="row g-3">
                <div class="col-sm-6 col-lg-3 animate-enter-delay-1">
                    <a href="{{ route('developer.assigned') }}" @click.prevent="setFilter('')"
                       :class="statusFilter === '' ? 'border-primary' : ''"
                       class="bt-card p-4 d-block text-decoration-none text-dark card-hover h-100">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">All Assigned</div>
                        <div class="font-display fs-2 fw-bold mt-1" x-text="stats.total">{{ $stats['total'] }}</div>
                    </a>
                </div>
                <div class="col-sm-6 col-lg-3 animate-enter-delay-2">
                    <a href="{{ route('developer.assigned', ['Status' => 'Open']) }}" @click.prevent="setFilter('Open')"
                       :class="statusFilter === 'Open' ? 'border-primary' : ''"
                       class="bt-card p-4 d-block text-decoration-none text-dark card-hover h-100">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Open</div>
                        <div class="font-display fs-2 fw-bold text-primary mt-1" x-text="stats.open">{{ $stats['open'] }}</div>
                    </a>
                </div>
                <div class="col-sm-6 col-lg-3 animate-enter-delay-3">
                    <a href="{{ route('developer.assigned', ['Status' => 'In Progress']) }}" @click.prevent="setFilter('In Progress')"
                       :class="statusFilter === 'In Progress' ? 'border-primary' : ''"
                       class="bt-card p-4 d-block text-decoration-none text-dark card-hover h-100">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">In Progress</div>
                        <div class="font-display fs-2 fw-bold mt-1" style="color: #7e22ce;" x-text="stats.in_progress">{{ $stats['in_progress'] }}</div>
                    </a>
                </div>
                <div class="col-sm-6 col-lg-3 animate-enter-delay-4">
                    <a href="{{ route('developer.assigned', ['Status' => 'Resolved']) }}" @click.prevent="setFilter('Resolved')"
                       :class="statusFilter === 'Resolved' ? 'border-success' : ''"
                       class="bt-card p-4 d-block text-decoration-none text-dark card-hover h-100">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Resolved</div>
                        <div class="font-display fs-2 fw-bold text-success mt-1" x-text="stats.resolved">{{ $stats['resolved'] }}</div>
                    </a>
                </div>
            </div>

            <div x-ref="tableContainer" :class="loading ? 'opacity-50' : 'opacity-100'" class="bt-card overflow-hidden" style="transition: opacity 0.15s ease;">
                @include('developer.partials.assigned-table')
            </div>
        </div>
    </div>
</x-app-layout>
