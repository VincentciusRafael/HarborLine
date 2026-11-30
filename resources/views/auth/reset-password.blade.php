<x-layouts.auth :title="__('auth_pages.reset_title')">
    <h1 class="mb-6 text-xl font-bold" style="font-family: var(--font-heading)">
        {{ __('auth_pages.reset_title') }}
    </h1>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <x-ui.field name="email" :label="__('auth_pages.email_label')" type="email" :value="request('email')" required autofocus />

        <x-ui.field name="password" :label="__('auth_pages.password_label')" type="password" required />

        <x-ui.field name="password_confirmation" :label="__('auth_pages.password_confirm_label')" type="password" required />

        <button
            type="submit"
            class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]"
        >
            {{ __('auth_pages.reset_submit') }}
        </button>
    </form>
</x-layouts.auth>
