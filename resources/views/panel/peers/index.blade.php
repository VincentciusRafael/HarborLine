<x-layouts.panel :title="__('peers.title')">
    <div class="space-y-6">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('peers.title') }}</h1>

        @if ($needsProfile)
            <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-8 text-center">
                <p class="font-semibold">{{ __('peers.needs_profile_title') }}</p>
                <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ __('peers.needs_profile_body') }}</p>
                <a href="{{ route('panel.profile.edit') }}" class="mt-3 inline-block text-sm text-[var(--color-brand-navy-700)] hover:underline">
                    {{ __('peers.needs_profile_cta') }}
                </a>
            </div>
        @elseif ($peers->isEmpty())
            <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-8 text-center">
                <p class="font-semibold">{{ __('peers.empty_title') }}</p>
                <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ __('peers.empty_body') }}</p>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($peers as $peer)
                    <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-4">
                        <p class="font-semibold">{{ $peer['user']->name }}</p>
                        <p class="text-sm text-[var(--color-text-muted)]">{{ $peer['user']->major }}</p>
                        @if ($peer['user']->year_of_study)
                            <p class="text-xs text-[var(--color-text-muted)]">{{ __('peers.year_label', ['year' => $peer['user']->year_of_study]) }}</p>
                        @endif

                        <div class="mt-2 flex flex-wrap gap-1">
                            @if ($peer['same_major'])
                                <span class="rounded-full bg-[var(--color-brand-navy-50)] px-2 py-0.5 text-xs text-[var(--color-brand-navy-700)]">
                                    {{ __('peers.same_major') }}
                                </span>
                            @endif
                            @if ($peer['shared_count'] > 0)
                                <span class="rounded-full bg-[var(--color-brand-navy-50)] px-2 py-0.5 text-xs text-[var(--color-brand-navy-700)]">
                                    {{ __('peers.shared_interests', ['count' => $peer['shared_count']]) }}
                                </span>
                            @endif
                        </div>

                        <p class="mt-3 text-sm">
                            <span class="text-[var(--color-text-muted)]">{{ __('peers.contact_label') }}:</span>
                            {{ $peer['user']->contact_consent && $peer['user']->contact_method ? $peer['user']->contact_method : __('peers.no_contact') }}
                        </p>
                    </div>
                @endforeach
            </div>

            {{ $peers->links() }}
        @endif
    </div>
</x-layouts.panel>
