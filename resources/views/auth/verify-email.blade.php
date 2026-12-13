<x-guest-layout>
    <div class="mb-4">
        <h2 class="font-display h4 fw-bold mb-1">Verify your email</h2>
        <p class="small text-secondary mb-0">Please verify your email address by clicking the link we sent to your inbox.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small rounded-3 py-2 px-3">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 pt-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-indigo rounded-3 w-100">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary rounded-3 w-100">Log Out</button>
        </form>
    </div>
</x-guest-layout>
