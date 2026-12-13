<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">Registered Users</h2>
                <p class="small text-secondary mb-0">View all team accounts, roles, and email addresses.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 align-self-start align-self-sm-auto">
                &larr; Back to Tickets
            </a>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4"
         x-data="{
             loading: false,
             toast: { show: false, type: 'success', message: '' },
             stats: {{ Js::from($stats) }},
             filters: {
                 search: {{ Js::from(request('search', '')) }},
                 role: {{ Js::from(request('role', '')) }},
             },
             showToast(type, message) {
                 this.toast = { show: true, type, message };
                 setTimeout(() => { this.toast.show = false; }, 4500);
             },
             buildFilterUrl() {
                 const params = new URLSearchParams();
                 if (this.filters.search.trim() !== '') params.set('search', this.filters.search.trim());
                 if (this.filters.role !== '') params.set('role', this.filters.role);
                 const qs = params.toString();
                 return '{{ route('users.index') }}' + (qs ? '?' + qs : '');
             },
             async fetchUsers(customUrl = null) {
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
             async submitRoleUpdate(event) {
                 const form = event.target;
                 this.loading = true;
                 try {
                     const response = await fetch(form.action, {
                         method: 'POST',
                         headers: {
                             'X-Requested-With': 'XMLHttpRequest',
                             'Accept': 'application/json',
                         },
                         body: new FormData(form),
                     });
                     const data = await response.json();
                     if (response.ok) {
                         if (data.stats) this.stats = data.stats;
                         this.showToast('success', data.message || 'Role updated.');
                         await this.fetchUsers();
                     } else {
                         this.showToast('danger', data.message || 'Unable to update role.');
                     }
                 } finally {
                     this.loading = false;
                 }
             },
             setRoleFilter(role) {
                 this.filters.role = role;
                 this.fetchUsers();
             },
             resetFilters() {
                 this.filters.search = '';
                 this.filters.role = '';
                 this.fetchUsers();
             },
             handlePaginationClick(event) {
                 const link = event.target.closest('a');
                 if (link && link.href) {
                     this.fetchUsers(link.href);
                 }
             }
         }">

        <div class="d-flex flex-column gap-4">

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition class="alert alert-danger d-flex justify-content-between align-items-center rounded-3 mb-0">
                    <span class="small fw-medium">{{ session('error') }}</span>
                    <button type="button" @click="show = false" class="btn-close btn-sm"></button>
                </div>
            @endif

            <!-- Clickable Bento Summary Cards (Zero Refresh) -->
            <div class="row g-3">
                <div class="col-sm-6 col-lg-3 animate-enter-delay-1">
                    <a href="{{ route('users.index') }}" @click.prevent="setRoleFilter('')"
                       :class="filters.role === '' ? 'border-primary' : ''"
                       class="bt-card p-4 d-block text-decoration-none text-dark card-hover h-100">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Total Users</div>
                        <div class="font-display fs-2 fw-bold mt-1" x-text="stats.total">{{ $stats['total'] }}</div>
                    </a>
                </div>
                <div class="col-sm-6 col-lg-3 animate-enter-delay-2">
                    <a href="{{ route('users.index', ['role' => 'admin']) }}" @click.prevent="setRoleFilter('admin')"
                       :class="filters.role === 'admin' ? 'border-danger' : ''"
                       class="bt-card p-4 d-block text-decoration-none text-dark card-hover h-100">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Admins</div>
                        <div class="font-display fs-2 fw-bold text-danger mt-1" x-text="stats.admins">{{ $stats['admins'] }}</div>
                    </a>
                </div>
                <div class="col-sm-6 col-lg-3 animate-enter-delay-3">
                    <a href="{{ route('users.index', ['role' => 'developer']) }}" @click.prevent="setRoleFilter('developer')"
                       :class="filters.role === 'developer' ? 'border-primary' : ''"
                       class="bt-card p-4 d-block text-decoration-none text-dark card-hover h-100">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Developers</div>
                        <div class="font-display fs-2 fw-bold text-primary mt-1" x-text="stats.developers">{{ $stats['developers'] }}</div>
                    </a>
                </div>
                <div class="col-sm-6 col-lg-3 animate-enter-delay-4">
                    <a href="{{ route('users.index', ['role' => 'reporter']) }}" @click.prevent="setRoleFilter('reporter')"
                       :class="filters.role === 'reporter' ? 'border-primary' : ''"
                       class="bt-card p-4 d-block text-decoration-none text-dark card-hover h-100">
                        <div class="text-uppercase text-secondary fw-semibold" style="font-size: 11px;">Reporters</div>
                        <div class="font-display fs-2 fw-bold text-indigo mt-1" x-text="stats.reporters">{{ $stats['reporters'] }}</div>
                    </a>
                </div>
            </div>

            <!-- Search & Role Filter (Zero Refresh) -->
            <div class="bt-card p-4">
                <form method="GET" action="{{ route('users.index') }}" @submit.prevent="fetchUsers()" class="row g-3 align-items-end">
                    <div class="col-md-6">
                        <label for="search" class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 11px;">Search Name or Email</label>
                        <input id="search" type="text" name="search" x-model="filters.search" @input.debounce.250ms="fetchUsers()" placeholder="Search by name or email..." class="form-control form-control-sm rounded-3">
                    </div>

                    <div class="col-md-3">
                        <label for="role" class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 11px;">Role</label>
                        <select id="role" name="role" x-model="filters.role" @change="fetchUsers()" class="form-select form-select-sm rounded-3">
                            <option value="">All Roles</option>
                            <option value="admin">Admin</option>
                            <option value="developer">Developer</option>
                            <option value="reporter">Reporter</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-dark btn-sm rounded-3 flex-grow-1">Filter</button>
                        <button type="button" @click="resetFilters()" class="btn btn-outline-secondary btn-sm rounded-3">Reset</button>
                    </div>
                </form>
            </div>

            <!-- Users Table (AJAX Partial Container) -->
            <div x-ref="tableContainer" :class="loading ? 'opacity-50' : 'opacity-100'" class="bt-card overflow-hidden" style="transition: opacity 0.15s ease;">
                @include('users.partials.table')
            </div>
        </div>
    </div>
</x-app-layout>