<section x-data="{
    saving: false,
    errors: {},
    async submitProfile(event) {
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
                if (data.user) {
                    profileName = data.user.name;
                    profileEmail = data.user.email;
                }
                showToast('success', data.message || 'Profile updated successfully.');
            } else if (response.status === 422 && data.errors) {
                this.errors = data.errors;
            } else {
                showToast('danger', data.message || 'Unable to update profile.');
            }
        } finally {
            this.saving = false;
        }
    }
}">
    <header class="border-bottom pb-3 mb-4">
        <h3 class="font-display h6 fw-bold mb-1">Profile Details</h3>
        <p class="small text-secondary mb-0">Update your display name and email address.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" @submit.prevent="submitProfile($event)">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label small fw-semibold">Full Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                   :class="errors.name ? 'is-invalid' : ''"
                   class="form-control rounded-3 @error('name') is-invalid @enderror">
            <div x-show="errors.name" x-cloak class="invalid-feedback d-block" x-text="errors.name?.[0]"></div>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email Address</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                   :class="errors.email ? 'is-invalid' : ''"
                   class="form-control rounded-3 @error('email') is-invalid @enderror">
            <div x-show="errors.email" x-cloak class="invalid-feedback d-block" x-text="errors.email?.[0]"></div>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning small rounded-3 mt-2 mb-0 py-2 px-3">
                    Your email address is unverified.
                    <button form="send-verification" class="btn btn-link btn-sm p-0 fw-semibold align-baseline">
                        Resend verification email
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <div class="text-success fw-semibold mt-1">
                            A new verification link has been sent to your email address.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 pt-2">
            <button type="submit" :disabled="saving" class="btn btn-indigo rounded-3 px-4">
                <span x-show="!saving">Save Changes</span>
                <span x-show="saving" x-cloak>Saving...</span>
            </button>
        </div>
    </form>
</section>
