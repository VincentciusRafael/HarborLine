<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    <meta name="description" content="{{ $description ?? __('landing.meta_description') }}">
    <meta property="og:title" content="{{ $title ?? config('app.name') }}">
    <meta property="og:description" content="{{ $description ?? __('landing.meta_description') }}">
    <meta property="og:type" content="website">
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="bg-[var(--color-surface-base)] text-[var(--color-text-primary)] antialiased" style="font-family: var(--font-sans)">
    <header class="border-b border-[var(--color-border-default)]">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ url('/') }}" class="text-lg font-bold" style="font-family: var(--font-heading)">
                {{ platform_name() }}
            </a>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('login') }}" class="rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                    {{ __('landing.nav_login') }}
                </a>
            </nav>
        </div>
    </header>

    <main>
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
