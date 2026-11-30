@props(['name', 'label'])

@php
    $errorId = "{$name}-error";
    $hasError = $errors->has($name);
@endphp

<div>
    <label class="flex min-h-[var(--size-tap-target)] items-start gap-2 text-sm">
        <input
            type="checkbox"
            id="{{ $name }}"
            name="{{ $name }}"
            value="1"
            @checked(old($name))
            {{ $attributes }}
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
            class="mt-0.5 h-4 w-4 rounded border-[var(--color-border-default)]"
        >
        <span>{{ $label }}</span>
    </label>

    @if ($hasError)
        <p id="{{ $errorId }}" class="mt-1 text-sm text-[var(--color-status-danger)]">
            {{ $errors->first($name) }}
        </p>
    @endif
</div>
