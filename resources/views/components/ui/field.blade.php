@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
])

@php
    $errorId = "{$name}-error";
    $hasError = $errors->has($name);
@endphp

<div>
    <label for="{{ $name }}" class="mb-1 block text-sm font-medium text-[var(--color-text-primary)]">
        {{ $label }}
    </label>

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        {{ $attributes->except(['name', 'label', 'type', 'value']) }}
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $errorId }}" @endif
        class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border px-3 py-2 text-sm focus:outline-none focus:ring-2
            {{ $hasError
                ? 'border-[var(--color-status-danger)] focus:ring-[var(--color-status-danger)]'
                : 'border-[var(--color-border-default)] focus:ring-[var(--color-brand-navy-400)]' }}"
    >

    @if ($hasError)
        <p id="{{ $errorId }}" class="mt-1 text-sm text-[var(--color-status-danger)]">
            {{ $errors->first($name) }}
        </p>
    @endif
</div>
