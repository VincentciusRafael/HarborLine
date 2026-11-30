<x-layouts.panel :title="__('opportunities.feed_title')">
    <div class="space-y-6">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('opportunities.feed_title') }}</h1>

        @if (session('status'))
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
                {{ session('status') }}
            </div>
        @endif

        @if ($filterErrors)
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-maroon-50)] p-3 text-sm text-[var(--color-brand-maroon-700)]">
                {{ __('opportunities.filter_invalid') }}
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($filterErrors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('panel.opportunities.index') }}" class="filter-bar rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-4">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <p class="mb-1 text-sm font-medium">{{ __('opportunities.filter_category') }}</p>
                    @foreach ($categories as $category)
                        <label class="flex items-center gap-2 py-0.5 text-sm">
                            <input type="checkbox" name="category[]" value="{{ $category }}" @checked(in_array($category, (array) ($filters['category'] ?? [])))>
                            {{ __('opportunities.category_'.$category) }}
                        </label>
                    @endforeach
                </div>

                <div>
                    <p class="mb-1 text-sm font-medium">{{ __('opportunities.filter_major') }}</p>
                    <div class="max-h-32 overflow-y-auto">
                        @foreach ($majors as $major)
                            <label class="flex items-center gap-2 py-0.5 text-sm">
                                <input type="checkbox" name="major[]" value="{{ $major->name }}" @checked(in_array($major->name, (array) ($filters['major'] ?? [])))>
                                {{ $major->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <p class="mb-1 text-sm font-medium">{{ __('opportunities.filter_interest') }}</p>
                    <div class="max-h-32 overflow-y-auto">
                        @foreach ($interests as $interest)
                            <label class="flex items-center gap-2 py-0.5 text-sm">
                                <input type="checkbox" name="interest[]" value="{{ $interest->id }}" @checked(in_array($interest->id, (array) ($filters['interest'] ?? [])))>
                                {{ $interest->label() }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-2">
                    <div>
                        <label class="mb-1 block text-sm font-medium">{{ __('opportunities.filter_deadline_from') }}</label>
                        <input type="date" name="deadline_from" value="{{ $filters['deadline_from'] ?? '' }}" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-2 py-1 text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium">{{ __('opportunities.filter_deadline_to') }}</label>
                        <input type="date" name="deadline_to" value="{{ $filters['deadline_to'] ?? '' }}" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-2 py-1 text-sm">
                    </div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-end gap-3">
                <div class="flex-1">
                    <label class="mb-1 block text-sm font-medium">{{ __('opportunities.filter_keyword') }}</label>
                    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="show_expired" value="1" @checked(! empty($filters['show_expired']))>
                    {{ __('opportunities.filter_show_expired') }}
                </label>

                <button type="submit" class="min-h-[var(--size-tap-target-primary)] rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 text-sm font-medium text-white hover:bg-[var(--color-brand-navy-600)]">
                    {{ __('opportunities.filter_submit') }}
                </button>
                <a href="{{ route('panel.opportunities.index') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-4 py-2 text-sm hover:bg-[var(--color-surface-muted)]">
                    {{ __('opportunities.filter_clear') }}
                </a>
            </div>
        </form>

        @if ($opportunities->isEmpty())
            @php($hasAnyFilter = ! empty(array_filter((array) $filters, fn ($v) => $v !== null && $v !== '' && $v !== [])))
            <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-8 text-center">
                @if ($hasAnyFilter || $filterErrors)
                    <p class="font-semibold">{{ __('opportunities.empty_no_results_title') }}</p>
                    <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ __('opportunities.empty_no_results_body') }}</p>
                    <a href="{{ route('panel.opportunities.index') }}" class="mt-3 inline-block text-sm text-[var(--color-brand-navy-700)] hover:underline">
                        {{ __('opportunities.filter_clear') }}
                    </a>
                @else
                    <p class="font-semibold">{{ __('opportunities.empty_no_data_title') }}</p>
                    <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ __('opportunities.empty_no_data_body') }}</p>
                @endif
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($opportunities as $item)
                    <x-ui.opportunity-card
                        :opportunity="$item['opportunity']"
                        :reason="$item['reason']"
                        :now="$now ?? null"
                        :is-saved="in_array($item['opportunity']->id, $savedIds ?? [])"
                    />
                @endforeach
            </div>

            {{ $opportunities->links() }}
        @endif
    </div>
</x-layouts.panel>
