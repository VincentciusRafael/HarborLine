@use('Illuminate\Support\Str')
<x-layouts.panel :title="__('moderation.title')">
    <div class="space-y-8">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('moderation.title') }}</h1>

        @if (session('status'))
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
                {{ session('status') }}
            </div>
        @endif

        @error('status')
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-maroon-50)] p-3 text-sm text-[var(--color-brand-maroon-700)]">
                {{ $message }}
            </div>
        @enderror

        <section>
            <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('moderation.opportunities_title') }}</h2>

            @if ($pendingOpportunities->isEmpty())
                <p class="text-sm text-[var(--color-text-muted)]">{{ __('moderation.opportunities_empty') }}</p>
            @else
                <div class="space-y-3">
                    @foreach ($pendingOpportunities as $opportunity)
                        <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-4">
                            <p class="font-semibold">{{ $opportunity->title }}</p>
                            <p class="text-xs text-[var(--color-text-muted)]">
                                {{ __('moderation.organizer_label', ['name' => $opportunity->organizer?->name ?? __('opportunities.detail_organizer_unavailable')]) }}
                            </p>
                            <p class="mt-2 text-sm text-[var(--color-text-muted)]">{{ Str::limit($opportunity->description, 150) }}</p>

                            <div class="mt-3 flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('panel.moderation.opportunities.approve', $opportunity) }}">
                                    @csrf
                                    <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] bg-[var(--color-status-success)] px-3 py-1 text-sm text-white">
                                        {{ __('moderation.approve') }}
                                    </button>
                                </form>

                                <details class="inline-block">
                                    <summary class="min-h-[var(--size-tap-target)] cursor-pointer rounded-[var(--radius-control)] border border-[var(--color-status-danger)] px-3 py-1 text-sm text-[var(--color-status-danger)]">
                                        {{ __('moderation.reject') }}
                                    </summary>
                                    <form method="POST" action="{{ route('panel.moderation.opportunities.reject', $opportunity) }}" class="mt-2 flex gap-2">
                                        @csrf
                                        <input type="text" name="reason" required placeholder="{{ __('moderation.reason_placeholder') }}" class="min-h-[var(--size-tap-target)] flex-1 rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-2 text-sm">
                                        <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] bg-[var(--color-status-danger)] px-3 text-sm text-white">
                                            {{ __('moderation.reject') }}
                                        </button>
                                    </form>
                                </details>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section>
            <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('moderation.resources_title') }}</h2>

            @if ($pendingResources->isEmpty())
                <p class="text-sm text-[var(--color-text-muted)]">{{ __('moderation.resources_empty') }}</p>
            @else
                <div class="space-y-3">
                    @foreach ($pendingResources as $resource)
                        <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-4">
                            <p class="font-semibold">{{ $resource->title }}</p>
                            <p class="text-xs text-[var(--color-text-muted)]">
                                {{ __('moderation.suggested_by', ['name' => $resource->addedBy?->name ?? '-']) }}
                            </p>
                            @if ($resource->url)
                                <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ $resource->url }}</p>
                            @elseif ($resource->body)
                                <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ Str::limit($resource->body, 150) }}</p>
                            @endif

                            <div class="mt-3 flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('panel.moderation.resources.approve', $resource) }}">
                                    @csrf
                                    <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] bg-[var(--color-status-success)] px-3 py-1 text-sm text-white">
                                        {{ __('moderation.approve') }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('panel.moderation.resources.reject', $resource) }}">
                                    @csrf
                                    <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] border border-[var(--color-status-danger)] px-3 py-1 text-sm text-[var(--color-status-danger)]">
                                        {{ __('moderation.reject') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.panel>
