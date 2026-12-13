<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">Ticket Categories</h2>
                <p class="small text-secondary mb-0">Add or manage categories available when creating and filtering tickets.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm rounded-3 align-self-start align-self-sm-auto">
                &larr; Back to Tickets
            </a>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4"
         x-data="{
             loading: false,
             search: {{ Js::from(request('search', '')) }},
             newCategory: {{ Js::from(old('name', '')) }},
             addError: '',
             toast: { show: false, type: 'success', message: '' },
             showToast(type, message) {
                 this.toast = { show: true, type, message };
                 setTimeout(() => { this.toast.show = false; }, 4500);
             },
             buildFilterUrl() {
                 const params = new URLSearchParams();
                 if (this.search.trim() !== '') params.set('search', this.search.trim());
                 const qs = params.toString();
                 return '{{ route('categories.index') }}' + (qs ? '?' + qs : '');
             },
             async fetchCategories() {
                 const url = this.buildFilterUrl();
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
             async submitAddCategory(event) {
                 const form = event.target;
                 this.addError = '';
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
                         this.newCategory = '';
                         this.showToast('success', data.message || 'Category Added Successfully!');
                         await this.fetchCategories();
                     } else {
                         this.addError = data.errors?.name?.[0] || data.message || 'Unable to add category.';
                     }
                 } finally {
                     this.loading = false;
                 }
             },
             async submitDeleteCategory(event, categoryName) {
                 if (!confirm(`Delete category ${categoryName}?`)) return;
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
                         this.showToast('success', data.message || 'Category Deleted Successfully!');
                         await this.fetchCategories();
                     } else {
                         this.showToast('danger', data.message || 'Unable to delete category.');
                     }
                 } finally {
                     this.loading = false;
                 }
             },
             resetFilters() {
                 this.search = '';
                 this.fetchCategories();
             }
         }">

        <div class="d-flex flex-column gap-4" style="max-width: 860px; margin: 0 auto;">

            <!-- Add Category Form (Zero Refresh) -->
            <div class="bt-card p-4">
                <h3 class="font-display h6 fw-bold mb-3">Add New Category</h3>
                <form action="{{ route('categories.store') }}" method="POST" @submit.prevent="submitAddCategory($event)" class="row g-2 align-items-start">
                    @csrf
                    <div class="col-sm-9">
                        <input type="text" name="name" x-model="newCategory" required maxlength="100"
                               placeholder="e.g., API / Integrations, Mobile App, DevOps"
                               :class="addError ? 'is-invalid' : ''"
                               class="form-control rounded-3 @error('name') is-invalid @enderror">
                        <div x-show="addError" x-cloak class="invalid-feedback d-block" x-text="addError"></div>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-sm-3">
                        <button type="submit" class="btn btn-indigo w-100 rounded-3">+ Add Category</button>
                    </div>
                </form>
            </div>

            <!-- Search Categories (Zero Refresh) -->
            <div class="bt-card p-4">
                <form method="GET" action="{{ route('categories.index') }}" @submit.prevent="fetchCategories()" class="row g-2 align-items-end">
                    <div class="col-sm-9">
                        <label for="cat_search" class="form-label text-uppercase text-secondary fw-semibold mb-1" style="font-size: 11px;">Search Categories</label>
                        <input id="cat_search" type="text" name="search" x-model="search" @input.debounce.250ms="fetchCategories()" placeholder="Filter categories by name..." class="form-control form-control-sm rounded-3">
                    </div>
                    <div class="col-sm-3 d-flex gap-2">
                        <button type="submit" class="btn btn-dark btn-sm rounded-3 flex-grow-1">Search</button>
                        <button type="button" @click="resetFilters()" class="btn btn-outline-secondary btn-sm rounded-3">Reset</button>
                    </div>
                </form>
            </div>

            <!-- Categories Table (AJAX Partial Container) -->
            <div x-ref="tableContainer" :class="loading ? 'opacity-50' : 'opacity-100'" class="bt-card overflow-hidden" style="transition: opacity 0.15s ease;">
                @include('categories.partials.table')
            </div>
        </div>
    </div>
</x-app-layout>
