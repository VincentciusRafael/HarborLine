<x-layouts.landing :title="__('legal.privacy_title')">
    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="mb-2 text-2xl font-bold" style="font-family: var(--font-heading)">{{ __('legal.privacy_title') }}</h1>

        <p class="mb-6 rounded-[var(--radius-control)] bg-[var(--color-brand-maroon-50)] p-3 text-sm text-[var(--color-brand-maroon-700)]">
            {{ __('legal.draft_notice') }}
        </p>

        <div class="space-y-4 text-sm leading-relaxed text-[var(--color-text-primary)]">
            @foreach (__('legal.privacy_intro') as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </div>
</x-layouts.landing>
