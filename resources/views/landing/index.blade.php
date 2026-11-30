<x-layouts.landing>
    <section class="mx-auto max-w-5xl px-4 py-16 text-center">
        <h1 class="text-3xl font-bold sm:text-4xl" style="font-family: var(--font-heading)">
            {{ __('landing.hero_title') }}
        </h1>
        <p class="mx-auto mt-4 max-w-2xl text-[var(--color-text-muted)]">
            {{ __('landing.hero_subtitle') }}
        </p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('login') }}" class="min-h-[var(--size-tap-target-primary)] rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-5 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]">
                {{ __('landing.cta_login') }}
            </a>
            <a href="mailto:{{ config('platform.legal.support_email') }}" class="min-h-[var(--size-tap-target-primary)] rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-5 py-2 font-medium hover:bg-[var(--color-surface-muted)]">
                {{ __('landing.cta_contact') }}
            </a>
        </div>
    </section>

    <section class="mx-auto max-w-5xl px-4 py-12">
        <h2 class="mb-6 text-center text-xl font-bold" style="font-family: var(--font-heading)">
            {{ __('landing.features_title') }}
        </h2>
        <div class="grid gap-6 sm:grid-cols-3">
            <div class="rounded-[var(--radius-card)] border border-[var(--color-border-default)] p-5">
                <h3 class="font-semibold" style="font-family: var(--font-heading)">{{ __('landing.feature_opportunities_title') }}</h3>
                <p class="mt-2 text-sm text-[var(--color-text-muted)]">{{ __('landing.feature_opportunities_body') }}</p>
            </div>
            <div class="rounded-[var(--radius-card)] border border-[var(--color-border-default)] p-5">
                <h3 class="font-semibold" style="font-family: var(--font-heading)">{{ __('landing.feature_resources_title') }}</h3>
                <p class="mt-2 text-sm text-[var(--color-text-muted)]">{{ __('landing.feature_resources_body') }}</p>
            </div>
            <div class="rounded-[var(--radius-card)] border border-[var(--color-border-default)] p-5">
                <h3 class="font-semibold" style="font-family: var(--font-heading)">{{ __('landing.feature_peers_title') }}</h3>
                <p class="mt-2 text-sm text-[var(--color-text-muted)]">{{ __('landing.feature_peers_body') }}</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-12">
        <h2 class="mb-6 text-xl font-bold" style="font-family: var(--font-heading)">{{ __('landing.faq_title') }}</h2>
        <div class="space-y-4">
            @foreach (__('landing.faq_items') as $item)
                <div class="rounded-[var(--radius-card)] border border-[var(--color-border-default)] p-4">
                    <p class="font-semibold">{{ $item['q'] }}</p>
                    <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ $item['a'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 py-12">
        <h2 class="mb-4 text-xl font-bold" style="font-family: var(--font-heading)">{{ __('landing.about_title') }}</h2>
        <p class="text-sm leading-relaxed text-[var(--color-text-muted)]">{{ __('landing.about_body') }}</p>
    </section>
</x-layouts.landing>
