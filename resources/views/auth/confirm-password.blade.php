<x-guest-layout>
    <div class="mb-4">
        <h2 class="font-display h4 fw-bold mb-1">Confirm your password</h2>
        <p class="small text-secondary mb-0">This is a protected action. Please verify your password to continue.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-4" x-data="{ show: false }">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <div class="input-group">
                <input id="password" x-bind:type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                       class="form-control rounded-start-3 @error('password') is-invalid @enderror">
                <button type="button" @click="show = !show" class="btn btn-outline-secondary rounded-end-3">
                    <span x-text="show ? 'Hide' : 'Show'" class="small"></span>
                </button>
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-indigo w-100 py-2 rounded-3">Confirm Password</button>
    </form>
</x-guest-layout>
