<x-layouts.landing :title="__('errors.500_title')">
    <div class="mx-auto max-w-lg px-4 py-20 text-center">
        <h1 class="text-2xl font-bold" style="font-family: var(--font-heading)">{{ __('errors.500_title') }}</h1>
        <p class="mt-3 text-[var(--color-text-muted)]">{{ __('errors.500_body') }}</p>
        <a href="{{ url('/') }}" class="mt-6 inline-block text-sm text-[var(--color-brand-navy-700)] hover:underline">
            {{ __('errors.back_to_home') }}
        </a>
    </div>
</x-layouts.landing>
