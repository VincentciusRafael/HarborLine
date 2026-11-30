<x-layouts.panel :title="__('opportunities.saved_title')">
    <div class="space-y-6">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('opportunities.saved_title') }}</h1>

        @if (session('status'))
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
                {{ session('status') }}
            </div>
        @endif

        @if ($opportunities->isEmpty())
            <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-8 text-center">
                <p class="font-semibold">{{ __('opportunities.saved_empty_title') }}</p>
                <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ __('opportunities.saved_empty_body') }}</p>
                <a href="{{ route('panel.opportunities.index') }}" class="mt-3 inline-block text-sm text-[var(--color-brand-navy-700)] hover:underline">
                    {{ __('opportunities.feed_title') }}
                </a>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($opportunities as $opportunity)
                    <div class="relative">
                        <x-ui.opportunity-card :opportunity="$opportunity" :now="$now" :is-saved="true" />
                        @if (in_array($opportunity->status, ['archived', 'rejected'], true))
                            <span class="absolute right-3 top-3 rounded-full bg-[var(--color-brand-maroon-50)] px-2 py-0.5 text-xs font-medium text-[var(--color-brand-maroon-700)]">
                                {{ __('opportunities.saved_status_unavailable') }}
                            </span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.panel>
