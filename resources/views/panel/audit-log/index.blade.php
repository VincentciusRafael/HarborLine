<x-layouts.panel :title="__('audit_log.title')">
    <div class="space-y-6">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('audit_log.title') }}</h1>

        @if ($activities->isEmpty())
            <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-8 text-center">
                <p class="font-semibold">{{ __('audit_log.empty_title') }}</p>
                <p class="mt-1 text-sm text-[var(--color-text-muted)]">{{ __('audit_log.empty_body') }}</p>
            </div>
        @else
            <div class="overflow-x-auto rounded-[var(--radius-card)] bg-[var(--color-surface-raised)]">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--color-border-default)] text-[var(--color-text-muted)]">
                        <tr>
                            <th class="px-4 py-3">{{ __('audit_log.column_time') }}</th>
                            <th class="px-4 py-3">{{ __('audit_log.column_action') }}</th>
                            <th class="px-4 py-3">{{ __('audit_log.column_actor') }}</th>
                            <th class="px-4 py-3">{{ __('audit_log.column_subject') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $activity)
                            <tr class="border-b border-[var(--color-border-default)]">
                                <td class="px-4 py-3">{{ display_time($activity->created_at) }}</td>
                                <td class="px-4 py-3">{{ $activity->description }}</td>
                                <td class="px-4 py-3">{{ $activity->causer?->name ?? __('audit_log.actor_system') }}</td>
                                <td class="px-4 py-3">{{ class_basename($activity->subject_type ?? '').' #'.$activity->subject_id }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $activities->links() }}
        @endif
    </div>
</x-layouts.panel>
