<x-layouts.panel :title="__('panel.nav_opportunities')">
    <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-6">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">
            {{ __('panel.dashboard_welcome', ['name' => auth()->user()->name]) }}
        </h1>
        <p class="mt-2 text-sm text-[var(--color-text-muted)]">
            {{ __('panel.dashboard_body') }}
        </p>
    </div>
</x-layouts.panel>
