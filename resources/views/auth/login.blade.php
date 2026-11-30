<x-layouts.auth :title="__('auth_pages.login_title')">
    <h1 class="mb-6 text-xl font-bold" style="font-family: var(--font-heading)">
        {{ __('auth_pages.login_title') }}
    </h1>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <x-ui.field name="email" :label="__('auth_pages.email_label')" type="email" :value="old('email')" required autofocus />

        <x-ui.field name="password" :label="__('auth_pages.password_label')" type="password" required />

        <button
            type="submit"
            class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]"
        >
            {{ __('auth_pages.login_submit') }}
        </button>
    </form>

    <div class="mt-4 text-center text-sm">
        <a href="{{ route('password.request') }}" class="text-[var(--color-brand-navy-700)] hover:underline">
            {{ __('auth_pages.forgot_password') }}
        </a>
    </div>
</x-layouts.auth>
