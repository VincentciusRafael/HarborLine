<x-layouts.panel :title="$opportunity->title">
    @php
        $isExpired = $opportunity->deadline_at !== null && $opportunity->deadline_at->lte($now);
        $safeSourceUrl = $opportunity->source_url && preg_match('#^https?://#i', $opportunity->source_url)
            ? $opportunity->source_url
            : null;
    @endphp

    <div class="mx-auto max-w-3xl space-y-6">
        @if (session('status'))
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
                {{ session('status') }}
            </div>
        @endif

        @if ($isExpired)
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-maroon-50)] p-3 text-sm text-[var(--color-brand-maroon-700)]">
                {{ __('opportunities.deadline_ended') }}
            </div>
        @endif

        <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-6">
            <span class="rounded-full bg-[var(--color-brand-navy-50)] px-2 py-0.5 text-xs font-medium text-[var(--color-brand-navy-700)]">
                {{ __('opportunities.category_'.$opportunity->category) }}
            </span>

            <h1 class="mt-3 text-xl font-bold" style="font-family: var(--font-heading)">{{ $opportunity->title }}</h1>

            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-[var(--color-text-muted)]">{{ __('opportunities.detail_deadline') }}</dt>
                    <dd>
                        @if ($opportunity->deadline_at === null)
                            {{ __('opportunities.deadline_none') }}
                        @else
                            {{ display_time($opportunity->deadline_at, 'd M Y H:i') }}
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-[var(--color-text-muted)]">{{ __('opportunities.detail_organizer') }}</dt>
                    <dd>{{ $opportunity->organizer?->name ?? __('opportunities.detail_organizer_unavailable') }}</dd>
                </div>

                @if ($opportunity->location)
                    <div>
                        <dt class="text-[var(--color-text-muted)]">{{ __('opportunities.detail_location') }}</dt>
                        <dd>{{ $opportunity->location }}</dd>
                    </div>
                @endif

                @if ($opportunity->event_start_at)
                    <div>
                        <dt class="text-[var(--color-text-muted)]">{{ __('opportunities.detail_event_start') }}</dt>
                        <dd>{{ display_time($opportunity->event_start_at, 'd M Y H:i') }}</dd>
                    </div>
                @endif
            </dl>

            <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-[var(--color-text-primary)]">
                {{ $opportunity->description }}
            </p>

            @if ($safeSourceUrl)
                <a href="{{ $safeSourceUrl }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-block text-sm text-[var(--color-brand-navy-700)] hover:underline">
                    {{ __('opportunities.detail_source') }} ↗
                </a>
            @endif

            <form method="POST" action="{{ route($isSaved ? 'panel.saved.destroy' : 'panel.saved.store', $opportunity) }}" class="mt-4">
                @csrf
                @if ($isSaved) @method('DELETE') @else @method('PUT') @endif
                <button type="submit" class="min-h-[var(--size-tap-target-primary)] rounded-[var(--radius-control)] border border-[var(--color-brand-navy-700)] px-4 py-2 text-sm font-medium text-[var(--color-brand-navy-700)] hover:bg-[var(--color-brand-navy-50)]">
                    {{ $isSaved ? __('opportunities.unsave') : __('opportunities.save') }}
                </button>
            </form>
        </div>

        <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-6">
            <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('opportunities.detail_resources_title') }}</h2>

            @if ($opportunity->resources->isEmpty())
                <p class="text-sm text-[var(--color-text-muted)]">{{ __('opportunities.detail_no_resources') }}</p>
            @endif

            @can('resources.suggest')
                <details class="mt-4">
                    <summary class="cursor-pointer text-sm font-medium text-[var(--color-brand-navy-700)]">
                        {{ __('opportunities.detail_suggest_resource') }}
                    </summary>

                    <form method="POST" action="{{ route('panel.resources.suggest', $opportunity) }}" class="mt-3 space-y-3">
                        @csrf
                        <x-ui.field name="title" :label="__('resources_suggest.field_title')" required maxlength="150" />

                        <div>
                            <label class="mb-1 block text-sm font-medium">{{ __('resources_suggest.field_type') }}</label>
                            <select name="type" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
                                <option value="link">{{ __('resources_suggest.type_link') }}</option>
                                <option value="note">{{ __('resources_suggest.type_note') }}</option>
                            </select>
                        </div>

                        <x-ui.field name="url" :label="__('resources_suggest.field_url')" type="url" />

                        <div>
                            <label class="mb-1 block text-sm font-medium">{{ __('resources_suggest.field_body') }}</label>
                            <textarea name="body" rows="3" class="w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm"></textarea>
                        </div>

                        <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 text-sm font-medium text-white hover:bg-[var(--color-brand-navy-600)]">
                            {{ __('resources_suggest.submit') }}
                        </button>
                    </form>
                </details>
            @endcan

            @if ($opportunity->resources->isNotEmpty())
                <ul class="space-y-3">
                    @foreach ($opportunity->resources as $resource)
                        <li class="rounded-[var(--radius-control)] border border-[var(--color-border-default)] p-3">
                            <p class="font-medium">{{ $resource->title }}</p>
                            @if ($resource->type === 'link' && $resource->url && preg_match('#^https?://#i', $resource->url))
                                <a href="{{ $resource->url }}" target="_blank" rel="noopener noreferrer" class="text-sm text-[var(--color-brand-navy-700)] hover:underline">
                                    {{ $resource->url }}
                                </a>
                            @elseif ($resource->body)
                                <p class="text-sm text-[var(--color-text-muted)]">{{ $resource->body }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-layouts.panel>
