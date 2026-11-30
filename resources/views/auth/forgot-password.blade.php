<x-layouts.auth :title="__('auth_pages.forgot_title')">
    <h1 class="mb-4 text-xl font-bold" style="font-family: var(--font-heading)">
        {{ __('auth_pages.forgot_title') }}
    </h1>

    <p class="mb-4 text-sm text-[var(--color-text-muted)]">
        {{ __('auth_pages.forgot_body') }}
    </p>

    @if (session('status'))
        <div class="mb-4 rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <x-ui.field name="email" :label="__('auth_pages.email_label')" type="email" required autofocus />

        <button
            type="submit"
            class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]"
        >
            {{ __('auth_pages.forgot_submit') }}
        </button>
    </form>
</x-layouts.auth>
