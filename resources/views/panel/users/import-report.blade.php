<x-layouts.panel :title="__('users.import_report_title', ['filename' => $import->original_filename])">
    <div class="space-y-4">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">
            {{ __('users.import_report_title', ['filename' => $import->original_filename]) }}
        </h1>

        <p class="text-sm">
            @if ($import->status === 'done')
                {{ __('users.import_summary', ['success' => $import->success_count, 'failure' => $import->failure_count, 'total' => $import->total_rows]) }}
            @else
                {{ __('users.import_status_'.$import->status) }}
            @endif
        </p>

        @if ($import->rows->isNotEmpty())
            <div class="overflow-x-auto rounded-[var(--radius-card)] bg-[var(--color-surface-raised)]">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--color-border-default)] text-[var(--color-text-muted)]">
                        <tr>
                            <th class="px-4 py-3">{{ __('users.import_row_number') }}</th>
                            <th class="px-4 py-3">{{ __('users.import_row_email') }}</th>
                            <th class="px-4 py-3">{{ __('users.import_row_status') }}</th>
                            <th class="px-4 py-3">{{ __('users.import_row_message') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($import->rows->sortBy('row_number') as $row)
                            <tr class="border-b border-[var(--color-border-default)]">
                                <td class="px-4 py-3">{{ $row->row_number }}</td>
                                <td class="px-4 py-3">{{ $row->email }}</td>
                                <td class="px-4 py-3">
                                    {{ $row->status === 'ok' ? __('users.import_row_ok') : __('users.import_row_error') }}
                                </td>
                                <td class="px-4 py-3">
                                    {{ $row->message ? __('users.error_'.$row->message) : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-layouts.panel>
