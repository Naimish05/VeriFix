<section x-data="{ confirmOpen: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }"
         @keydown.escape.window="confirmOpen = false"
         class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
    <div>
        <h3 class="font-display h6 fw-bold text-danger mb-1">Delete Account</h3>
        <p class="small text-secondary mb-0" style="max-width: 580px;">
            Permanently remove your BugTrack account and all tickets or comments associated with it. This action cannot be undone.
        </p>
    </div>

    <button type="button" @click="confirmOpen = true" class="btn btn-danger rounded-3 px-4 flex-shrink-0 align-self-start align-self-sm-auto">
        Delete Account
    </button>

    <!-- Confirmation Modal -->
    <div x-show="confirmOpen"
         x-cloak
         x-transition.opacity
         @click="confirmOpen = false"
         class="bt-modal-backdrop">
        <div x-show="confirmOpen"
             x-transition
             @click.stop
             class="bt-card shadow-lg w-100 overflow-hidden" style="max-width: 460px;">
            <form method="post" action="{{ route('profile.destroy') }}" class="p-4">
                @csrf
                @method('delete')

                <h4 class="font-display h6 fw-bold mb-1">Confirm Account Deletion</h4>
                <p class="small text-secondary mb-3">
                    Enter your current password to permanently delete your account and all associated data.
                </p>

                <div class="mb-4">
                    <label for="delete_account_password" class="visually-hidden">Password</label>
                    <input id="delete_account_password" name="password" type="password" placeholder="Enter your password"
                           class="form-control rounded-3">
                    @if ($errors->userDeletion->has('password'))
                        <div class="text-danger small mt-1">{{ $errors->userDeletion->first('password') }}</div>
                    @endif
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" @click="confirmOpen = false" class="btn btn-outline-secondary rounded-3">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-3">Yes, Delete Account</button>
                </div>
            </form>
        </div>
    </div>
</section>
