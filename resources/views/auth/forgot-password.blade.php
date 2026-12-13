<x-guest-layout>
    <div class="mb-4">
        <h2 class="font-display h4 fw-bold mb-1">Reset your password</h2>
        <p class="small text-secondary mb-0">Enter your email address and we will send you a password reset link.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success small rounded-3 py-2 px-3">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label small fw-semibold">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="you@company.com" class="form-control rounded-3 @error('email') is-invalid @enderror">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-indigo w-100 py-2 rounded-3">Send Reset Link</button>
    </form>

    <p class="text-center small text-secondary mt-4 mb-0">
        Remembered your password?
        <a href="{{ route('login') }}" class="fw-semibold text-indigo text-decoration-none">Back to Sign In</a>
    </p>
</x-guest-layout>
