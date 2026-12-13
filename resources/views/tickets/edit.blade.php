<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">Update Ticket #{{ $ticket->id }}</h2>
                <p class="small text-secondary mb-0">Modify ticket details or update its current status.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">&larr; Back to Tickets</a>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4">
        <div class="bt-card p-4 p-sm-5" style="max-width: 720px; margin: 0 auto;">
            @php $isDeveloper = Auth::user()->isDeveloper(); @endphp

            @if($isDeveloper)
                <div class="alert alert-info small rounded-3 py-2 px-3 mb-4">
                    Developer mode: You can only update the ticket <strong>Status</strong>.
                </div>
            @endif

            <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="Title" class="form-label small fw-semibold">Title</label>
                    <input id="Title" type="text" name="Title" value="{{ old('Title', $ticket->Title) }}" required @disabled($isDeveloper)
                           class="form-control rounded-3 @error('Title') is-invalid @enderror">
                    @error('Title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-sm-4">
                        <label for="Category" class="form-label small fw-semibold">Category</label>
                        <select id="Category" name="Category" @disabled($isDeveloper) class="form-select rounded-3 @error('Category') is-invalid @enderror">
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ old('Category', $ticket->Category) == $category ? 'selected' : '' }}>{{ $category === 'Software' ? 'Software / Bug' : $category }}</option>
                            @endforeach
                        </select>
                        @error('Category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-sm-4">
                        <label for="Priority" class="form-label small fw-semibold">Priority</label>
                        <select id="Priority" name="Priority" @disabled($isDeveloper) class="form-select rounded-3 @error('Priority') is-invalid @enderror">
                            <option value="Low" {{ old('Priority', $ticket->Priority) == 'Low' ? 'selected' : '' }}>Low</option>
                            <option value="Medium" {{ old('Priority', $ticket->Priority) == 'Medium' ? 'selected' : '' }}>Medium</option>
                            <option value="High" {{ old('Priority', $ticket->Priority) == 'High' ? 'selected' : '' }}>High</option>
                        </select>
                        @error('Priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-sm-4">
                        <label for="Status" class="form-label small fw-semibold">Status</label>
                        <select id="Status" name="Status" class="form-select rounded-3 @error('Status') is-invalid @enderror">
                            <option value="Open" {{ old('Status', $ticket->Status) == 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="In Progress" {{ old('Status', $ticket->Status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Resolved" {{ old('Status', $ticket->Status) == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                        @error('Status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                @if(Auth::user()->isAdmin())
                    <div class="mb-3">
                        <label for="assigned_to" class="form-label small fw-semibold">Assign To (Developer / Admin)</label>
                        <select id="assigned_to" name="assigned_to" class="form-select rounded-3 @error('assigned_to') is-invalid @enderror">
                            <option value="">Unassigned</option>
                            @foreach($developers as $dev)
                                <option value="{{ $dev->id }}" {{ old('assigned_to', $ticket->assigned_to) == $dev->id ? 'selected' : '' }}>
                                    {{ $dev->name }} ({{ ucfirst($dev->role) }})
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                @endif

                <div class="mb-4">
                    <label for="Description" class="form-label small fw-semibold">Description</label>
                    <textarea id="Description" name="Description" rows="5" required @disabled($isDeveloper)
                              class="form-control rounded-3 @error('Description') is-invalid @enderror">{{ old('Description', $ticket->Description) }}</textarea>
                    @error('Description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
                    <button type="submit" class="btn btn-indigo rounded-3 px-4">Update Ticket</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
