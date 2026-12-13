<x-guest-layout>
    <div class="mb-4">
        <h2 class="font-display h4 fw-bold mb-1">Choose a new password</h2>
        <p class="small text-secondary mb-0">Set a strong new password for your BugTrack account.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                   class="form-control rounded-3 @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3" x-data="{ show: false }">
            <label for="password" class="form-label small fw-semibold">New Password</label>
            <div class="input-group">
                <input id="password" x-bind:type="show ? 'text' : 'password'" name="password" required autocomplete="new-password"
                       class="form-control rounded-start-3 @error('password') is-invalid @enderror">
                <button type="button" @click="show = !show" class="btn btn-outline-secondary rounded-end-3">
                    <span x-text="show ? 'Hide' : 'Show'" class="small"></span>
                </button>
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4" x-data="{ show: false }">
            <label for="password_confirmation" class="form-label small fw-semibold">Confirm Password</label>
            <div class="input-group">
                <input id="password_confirmation" x-bind:type="show ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                       class="form-control rounded-start-3">
                <button type="button" @click="show = !show" class="btn btn-outline-secondary rounded-end-3">
                    <span x-text="show ? 'Hide' : 'Show'" class="small"></span>
                </button>
            </div>
            @error('password_confirmation')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-indigo w-100 py-2 rounded-3">Reset Password</button>
    </form>
</x-guest-layout>
