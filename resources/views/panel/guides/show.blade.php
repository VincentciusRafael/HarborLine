<x-layouts.panel :title="__('guides.topics.'.$key.'.title')">
    <div class="mx-auto max-w-2xl space-y-4">
        <a href="{{ route('panel.guides.index') }}" class="text-sm text-[var(--color-brand-navy-700)] hover:underline">
            &larr; {{ __('guides.index_title') }}
        </a>

        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('guides.topics.'.$key.'.title') }}</h1>

        <div class="space-y-3 rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-6 text-sm leading-relaxed">
            @foreach (__('guides.topics.'.$key.'.body') as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>
    </div>
</x-layouts.panel>
