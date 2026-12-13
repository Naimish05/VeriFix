<div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
    <h3 class="font-display h6 fw-bold mb-0">All Users</h3>
    <span class="small text-secondary">Showing <strong>{{ $users->count() }}</strong> of <strong>{{ $users->total() }}</strong> users</span>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead style="background-color: #f2f3ff;">
            <tr class="text-uppercase text-secondary" style="font-size: 11px;">
                <th class="px-4 py-3">#ID</th>
                <th class="py-3">Name</th>
                <th class="py-3">Email</th>
                <th class="py-3">Role</th>
                <th class="py-3">Tickets</th>
                <th class="py-3">Joined</th>
                <th class="px-4 py-3 text-end">Change Role</th>
            </tr>
        </thead>
        <tbody class="small">
            @forelse($users as $user)
                @php
                    $userRole = $user->role ?? 'reporter';
                    $badgeClass = match ($userRole) {
                        'admin' => 'badge-soft-danger',
                        'developer' => 'badge-soft-primary',
                        default => 'bg-indigo-soft',
                    };
                @endphp
                <tr>
                    <td class="px-4 py-3 font-monospace text-secondary">#{{ $user->id }}</td>
                    <td class="py-3 fw-semibold text-dark">{{ $user->name }}</td>
                    <td class="py-3 text-secondary">{{ $user->email }}</td>
                    <td class="py-3"><span class="badge rounded-pill {{ $badgeClass }}">{{ ucfirst($userRole) }}</span></td>
                    <td class="py-3 text-secondary">{{ $user->tickets_count }}</td>
                    <td class="py-3 text-secondary">{{ $user->created_at?->format('M d, Y') }}</td>
                    <td class="px-4 py-3 text-end">
                        @if($user->id === Auth::id())
                            <span class="text-secondary fst-italic" style="font-size: 12px;">Current account</span>
                        @else
                            <form action="{{ route('users.role.update', $user->id) }}" method="POST" @submit.prevent="submitRoleUpdate($event)" class="d-inline-flex align-items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="form-select form-select-sm rounded-3" style="width: auto;">
                                    <option value="admin" {{ $userRole === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="developer" {{ $userRole === 'developer' ? 'selected' : '' }}>Developer</option>
                                    <option value="reporter" {{ $userRole === 'reporter' ? 'selected' : '' }}>Reporter</option>
                                </select>
                                <button type="submit" class="btn btn-indigo btn-sm rounded-3 px-3">Update</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-4 text-center text-secondary">
                        <div>No users match your search or role filter.</div>
                        @if(request()->hasAny(['search', 'role']))
                            <button type="button" @click="resetFilters()" class="btn btn-sm btn-light mt-2 fw-semibold">Reset Filters</button>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($users->hasPages())
    <div class="px-4 py-3 border-top bg-light" @click.prevent="handlePaginationClick($event)">
        {{ $users->links() }}
    </div>
@endif
