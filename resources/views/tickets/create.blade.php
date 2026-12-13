<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">Create New Ticket</h2>
                <p class="small text-secondary mb-0">Report a new bug or IT support request.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">&larr; Back to Tickets</a>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4">
        <div class="bt-card p-4 p-sm-5" style="max-width: 720px; margin: 0 auto;">
            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="Title" class="form-label small fw-semibold">Issue / Bug Title</label>
                    <input id="Title" type="text" name="Title" value="{{ old('Title') }}" required
                           placeholder="e.g., Login page throws a 500 error" class="form-control rounded-3 @error('Title') is-invalid @enderror">
                    @error('Title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-6">
                        <label for="Category" class="form-label small fw-semibold">Category</label>
                        <select id="Category" name="Category" class="form-select rounded-3 @error('Category') is-invalid @enderror">
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ old('Category') == $category ? 'selected' : '' }}>{{ $category === 'Software' ? 'Software / Bug' : $category }}</option>
                            @endforeach
                        </select>
                        @error('Category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-sm-6">
                        <label for="Priority" class="form-label small fw-semibold">Priority</label>
                        <select id="Priority" name="Priority" class="form-select rounded-3 @error('Priority') is-invalid @enderror">
                            <option value="Low" {{ old('Priority') == 'Low' ? 'selected' : '' }}>Low</option>
                            <option value="Medium" {{ old('Priority', 'Medium') == 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="High" {{ old('Priority') == 'High' ? 'selected' : '' }}>High</option>
                        </select>
                        @error('Priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="Description" class="form-label small fw-semibold">Description</label>
                    <textarea id="Description" name="Description" rows="5" required
                              placeholder="Describe the issue in detail..." class="form-control rounded-3 @error('Description') is-invalid @enderror">{{ old('Description') }}</textarea>
                    @error('Description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
                    <button type="submit" class="btn btn-indigo rounded-3 px-4">Save Ticket</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
