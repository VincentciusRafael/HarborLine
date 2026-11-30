<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/auth.css', 'resources/js/auth.js'])
</head>
<body class="flex min-h-screen flex-col bg-[var(--color-surface-muted)] text-[var(--color-text-primary)] antialiased" style="font-family: var(--font-sans)">
    <div class="flex flex-1 items-center justify-center px-4 py-10">
        <div class="w-full max-w-md">
            <div class="mb-6 text-center">
                <a href="{{ url('/') }}" class="text-xl font-bold" style="font-family: var(--font-heading)">
                    {{ platform_name() }}
                </a>
            </div>

            <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-6 shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </div>

    <x-footer />
</body>
</html>
