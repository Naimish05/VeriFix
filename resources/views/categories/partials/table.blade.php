<div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
    <h3 class="font-display h6 fw-bold mb-0">All Categories</h3>
    <span class="small text-secondary">{{ $categories->count() }} total</span>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead style="background-color: #f2f3ff;">
            <tr class="text-uppercase text-secondary" style="font-size: 11px;">
                <th class="px-4 py-3">#ID</th>
                <th class="py-3">Category Name</th>
                <th class="py-3">Tickets</th>
                <th class="px-4 py-3 text-end">Actions</th>
            </tr>
        </thead>
        <tbody class="small">
            @forelse($categories as $category)
                <tr>
                    <td class="px-4 py-3 font-monospace text-secondary">#{{ $category->id }}</td>
                    <td class="py-3 fw-semibold text-dark">{{ $category->name }}</td>
                    <td class="py-3 text-secondary">{{ $category->tickets_count }}</td>
                    <td class="px-4 py-3 text-end">
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" @submit.prevent="submitDeleteCategory($event, {{ Js::from($category->name) }})">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-link btn-sm p-0 text-danger fw-semibold text-decoration-none">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-secondary">
                        <div>No categories found.</div>
                        @if(request()->filled('search'))
                            <button type="button" @click="resetFilters()" class="btn btn-sm btn-light mt-2 fw-semibold">Reset Search</button>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
