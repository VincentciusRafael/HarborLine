<x-layouts.panel :title="__('panel.consent_title')">
    <div class="mx-auto max-w-xl rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-6">
        <h1 class="mb-3 text-lg font-bold" style="font-family: var(--font-heading)">
            {{ __('panel.consent_title') }}
        </h1>

        <p class="mb-4 text-sm text-[var(--color-text-muted)]">
            {{ __('panel.consent_body') }}
        </p>

        <div class="mb-4 flex flex-wrap gap-4 text-sm">
            <a href="{{ route('legal.terms') }}" class="text-[var(--color-brand-navy-700)] hover:underline">{{ __('footer.terms') }}</a>
            <a href="{{ route('legal.privacy') }}" class="text-[var(--color-brand-navy-700)] hover:underline">{{ __('footer.privacy') }}</a>
        </div>

        <form method="POST" action="{{ route('consent.accept') }}" class="space-y-4">
            @csrf

            <x-ui.checkbox name="terms" :label="__('panel.consent_checkbox')" />

            <button
                type="submit"
                class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]"
            >
                {{ __('panel.consent_submit') }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-4 py-2 text-sm hover:bg-[var(--color-surface-muted)]">
                {{ __('auth_pages.logout_submit') }}
            </button>
        </form>
    </div>
</x-layouts.panel>
