<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
            <div>
                <h2 class="font-display h4 fw-bold mb-1">Account Settings</h2>
                <p class="small text-secondary mb-0">Manage your BugTrack profile, password, and account preferences.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-3 align-self-start align-self-sm-auto">
                &larr; Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="container-xl py-4 px-3 px-sm-4"
         x-data="{
             profileName: {{ Js::from($user->name) }},
             profileEmail: {{ Js::from($user->email) }},
             toast: { show: false, type: 'success', message: '' },
             showToast(type, message) {
                 this.toast = { show: true, type, message };
                 setTimeout(() => { this.toast.show = false; }, 4500);
             }
         }">
        <div class="d-flex flex-column gap-4" style="max-width: 960px; margin: 0 auto;">
            @php
                $userRole = $user->role ?? 'reporter';
                $roleBadgeClass = match ($userRole) {
                    'admin' => 'badge-soft-danger',
                    'developer' => 'badge-soft-primary',
                    default => 'bg-indigo-soft',
                };
            @endphp

            <!-- Account Overview Banner -->
            <div class="bt-card p-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 animate-enter">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 text-white font-display fs-4 fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 56px; height: 56px; background: var(--bt-primary);"
                         x-text="profileName ? profileName.charAt(0).toUpperCase() : '?'">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h3 class="font-display h5 fw-bold mb-0" x-text="profileName">{{ $user->name }}</h3>
                            <span class="badge rounded-pill {{ $roleBadgeClass }}">{{ ucfirst($userRole) }}</span>
                        </div>
                        <p class="small text-secondary mb-0 mt-1" x-text="profileEmail">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="small text-secondary text-sm-end">
                    <div class="fw-semibold text-dark">Member since</div>
                    <div>{{ $user->created_at?->format('M d, Y') }}</div>
                </div>
            </div>

            <!-- Profile & Password 2-Column Grid -->
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="bt-card p-4 h-100">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bt-card p-4 h-100">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bt-card p-4 border-danger border-opacity-50">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

        <!-- Viewport-Fixed Floating Toast Notification -->
        <template x-teleport="body">
            <template x-if="toast.show">
                <div class="position-fixed top-0 end-0 p-3 p-sm-4" style="z-index: 1080;">
                    <div class="bt-card shadow-lg px-4 py-3 d-flex align-items-center gap-3 animate-enter"
                         :class="toast.type === 'danger' ? 'border-danger' : 'border-success'"
                         style="min-width: 280px; max-width: 400px;">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0"
                              :class="toast.type === 'danger' ? 'bg-danger bg-opacity-10 text-danger' : 'bg-success bg-opacity-10 text-success'"
                              style="width: 32px; height: 32px;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="small fw-semibold text-dark flex-grow-1" x-text="toast.message"></span>
                        <button type="button" @click="toast.show = false" class="btn-close btn-sm"></button>
                    </div>
                </div>
            </template>
        </template>
    </div>
</x-app-layout>
