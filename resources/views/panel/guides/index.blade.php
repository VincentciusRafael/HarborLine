<x-layouts.panel :title="__('guides.index_title')">
    <div class="mx-auto max-w-2xl space-y-4">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('guides.index_title') }}</h1>

        <div class="divide-y divide-[var(--color-border-default)] rounded-[var(--radius-card)] bg-[var(--color-surface-raised)]">
            @foreach ($topics as $topic)
                <a href="{{ route('panel.guides.show', $topic) }}" class="block px-4 py-3 text-sm hover:bg-[var(--color-surface-muted)]">
                    {{ __('guides.topics.'.$topic.'.title') }}
                </a>
            @endforeach
        </div>
    </div>
</x-layouts.panel>
