<x-layouts.panel :title="__('opportunities_manage.mine_title')">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('opportunities_manage.mine_title') }}</h1>
            <a href="{{ route('panel.opportunities.create') }}" class="min-h-[var(--size-tap-target-primary)] rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 text-sm font-medium text-white hover:bg-[var(--color-brand-navy-600)]">
                {{ __('opportunities_manage.create_title') }}
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
                {{ session('status') }}
            </div>
        @endif

        @if ($opportunities->isEmpty())
            <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-8 text-center">
                <p class="font-semibold">{{ __('opportunities_manage.mine_empty_title') }}</p>
                <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ __('opportunities_manage.mine_empty_body') }}</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-[var(--radius-card)] bg-[var(--color-surface-raised)]">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--color-border-default)] text-[var(--color-text-muted)]">
                        <tr>
                            <th class="px-4 py-3">{{ __('opportunities_manage.field_title') }}</th>
                            <th class="px-4 py-3">{{ __('users.table_status') }}</th>
                            <th class="px-4 py-3">{{ __('opportunities.filter_category') }}</th>
                            <th class="px-4 py-3">{{ __('users.table_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($opportunities as $opportunity)
                            <tr class="border-b border-[var(--color-border-default)]">
                                <td class="px-4 py-3">{{ $opportunity->title }}</td>
                                <td class="px-4 py-3">{{ __('opportunities_manage.status_'.$opportunity->status) }}</td>
                                <td class="px-4 py-3">{{ __('opportunities.category_'.$opportunity->category) }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('panel.opportunities.edit', $opportunity) }}" class="text-[var(--color-brand-navy-700)] hover:underline">
                                        {{ __('opportunities_manage.action_edit') }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $opportunities->links() }}
        @endif
    </div>
</x-layouts.panel>
