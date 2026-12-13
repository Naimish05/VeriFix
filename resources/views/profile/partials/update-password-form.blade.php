<section x-data="{
    saving: false,
    errors: {},
    async submitPassword(event) {
        const form = event.target;
        this.errors = {};
        this.saving = true;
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
                form.reset();
                showToast('success', data.message || 'Password updated successfully.');
            } else if (response.status === 422 && data.errors) {
                this.errors = data.errors;
            } else {
                showToast('danger', data.message || 'Unable to update password.');
            }
        } finally {
            this.saving = false;
        }
    }
}">
    <header class="border-bottom pb-3 mb-4">
        <h3 class="font-display h6 fw-bold mb-1">Security &amp; Password</h3>
        <p class="small text-secondary mb-0">Use a strong, unique password to keep your account protected.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" @submit.prevent="submitPassword($event)">
        @csrf
        @method('put')

        <div class="mb-3" x-data="{ show: false }">
            <label for="update_password_current_password" class="form-label small fw-semibold">Current Password</label>
            <div class="input-group">
                <input id="update_password_current_password" name="current_password" x-bind:type="show ? 'text' : 'password'" autocomplete="current-password"
                       :class="errors.current_password ? 'is-invalid' : ''"
                       class="form-control rounded-start-3">
                <button type="button" @click="show = !show" class="btn btn-outline-secondary rounded-end-3">
                    <span x-text="show ? 'Hide' : 'Show'" class="small"></span>
                </button>
            </div>
            <div x-show="errors.current_password" x-cloak class="text-danger small mt-1" x-text="errors.current_password?.[0]"></div>
            @if ($errors->updatePassword->has('current_password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div class="mb-3" x-data="{ show: false }">
            <label for="update_password_password" class="form-label small fw-semibold">New Password</label>
            <div class="input-group">
                <input id="update_password_password" name="password" x-bind:type="show ? 'text' : 'password'" autocomplete="new-password"
                       :class="errors.password ? 'is-invalid' : ''"
                       class="form-control rounded-start-3">
                <button type="button" @click="show = !show" class="btn btn-outline-secondary rounded-end-3">
                    <span x-text="show ? 'Hide' : 'Show'" class="small"></span>
                </button>
            </div>
            <div x-show="errors.password" x-cloak class="text-danger small mt-1" x-text="errors.password?.[0]"></div>
            @if ($errors->updatePassword->has('password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div class="mb-3" x-data="{ show: false }">
            <label for="update_password_password_confirmation" class="form-label small fw-semibold">Confirm New Password</label>
            <div class="input-group">
                <input id="update_password_password_confirmation" name="password_confirmation" x-bind:type="show ? 'text' : 'password'" autocomplete="new-password"
                       :class="errors.password_confirmation ? 'is-invalid' : ''"
                       class="form-control rounded-start-3">
                <button type="button" @click="show = !show" class="btn btn-outline-secondary rounded-end-3">
                    <span x-text="show ? 'Hide' : 'Show'" class="small"></span>
                </button>
            </div>
            <div x-show="errors.password_confirmation" x-cloak class="text-danger small mt-1" x-text="errors.password_confirmation?.[0]"></div>
            @if ($errors->updatePassword->has('password_confirmation'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 pt-2">
            <button type="submit" :disabled="saving" class="btn btn-indigo rounded-3 px-4">
                <span x-show="!saving">Update Password</span>
                <span x-show="saving" x-cloak>Updating...</span>
            </button>
        </div>
    </form>
</section>
