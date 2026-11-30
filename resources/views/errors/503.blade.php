<x-layouts.landing :title="__('errors.503_title')">
    <div class="mx-auto max-w-lg px-4 py-20 text-center">
        <h1 class="text-2xl font-bold" style="font-family: var(--font-heading)">{{ __('errors.503_title') }}</h1>
        <p class="mt-3 text-[var(--color-text-muted)]">
            {{ ($message ?? null) ?: __('errors.503_body') }}
        </p>
    </div>
</x-layouts.landing>
