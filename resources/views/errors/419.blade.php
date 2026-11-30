<x-layouts.landing :title="__('errors.419_title')">
    <div class="mx-auto max-w-lg px-4 py-20 text-center">
        <h1 class="text-2xl font-bold" style="font-family: var(--font-heading)">{{ __('errors.419_title') }}</h1>
        <p class="mt-3 text-[var(--color-text-muted)]">{{ __('errors.419_body') }}</p>
        <a href="{{ route('login') }}" class="mt-6 inline-block text-sm text-[var(--color-brand-navy-700)] hover:underline">
            {{ __('errors.back_to_login') }}
        </a>
    </div>
</x-layouts.landing>
