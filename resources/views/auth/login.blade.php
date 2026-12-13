<x-guest-layout>
    <div class="mb-4">
        <h2 class="font-display h4 fw-bold mb-1">Welcome back</h2>
        <p class="small text-secondary mb-0">Sign in to access your BugTrack workspace.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success small rounded-3 py-2 px-3">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="you@company.com" class="form-control rounded-3 @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3" x-data="{ show: false }">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label small fw-semibold mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small fw-semibold text-indigo text-decoration-none">Forgot password?</a>
                @endif
            </div>

            <div class="input-group">
                <input id="password" x-bind:type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                       placeholder="Enter your password" class="form-control rounded-start-3 @error('password') is-invalid @enderror">
                <button type="button" @click="show = !show" class="btn btn-outline-secondary rounded-end-3" :aria-label="show ? 'Hide password' : 'Show password'">
                    <svg x-show="!show" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg x-show="show" x-cloak width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    </svg>
                </button>
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
            <label for="remember_me" class="form-check-label small text-secondary">Keep me signed in</label>
        </div>

        <button type="submit" class="btn btn-indigo w-100 py-2 rounded-3">Sign In</button>
    </form>

    @if (Route::has('register'))
        <p class="text-center small text-secondary mt-4 mb-0">
            New to BugTrack?
            <a href="{{ route('register') }}" class="fw-semibold text-indigo text-decoration-none">Create an account</a>
        </p>
    @endif
</x-guest-layout>
