<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/panel.css', 'resources/js/panel.js'])
</head>
<body class="min-h-screen bg-[var(--color-surface-muted)] text-[var(--color-text-primary)] antialiased" style="font-family: var(--font-sans)">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <aside class="border-b border-[var(--color-border-default)] bg-[var(--color-surface-raised)] lg:w-64 lg:border-b-0 lg:border-r">
            <div class="flex items-center justify-between px-4 py-4 lg:py-5">
                <a href="{{ url('/panel') }}" class="text-base font-bold" style="font-family: var(--font-heading)">
                    {{ platform_name() }}
                </a>
            </div>

            <nav class="flex flex-col gap-1 px-2 pb-4 text-sm">
                @auth
                    @can('opportunities.view')
                        <a href="{{ url('/panel/opportunities') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                            {{ __('panel.nav_opportunities') }}
                        </a>
                    @endcan

                    <a href="{{ url('/panel/saved') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                        {{ __('panel.nav_saved') }}
                    </a>

                    @can('opportunities.manage')
                        <a href="{{ url('/panel/opportunities/mine') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                            {{ __('panel.nav_my_opportunities') }}
                        </a>
                    @endcan

                    @can('opportunities.moderate')
                        <a href="{{ url('/panel/moderation') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                            {{ __('panel.nav_moderation') }}
                        </a>
                    @endcan

                    @can('peers.view')
                        <a href="{{ url('/panel/peers') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                            {{ __('panel.nav_peers') }}
                        </a>
                    @endcan

                    @hasrole('superadmin')
                        <div class="my-2 border-t border-[var(--color-border-default)]"></div>
                        <a href="{{ url('/panel/users') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                            {{ __('panel.nav_users') }}
                        </a>
                        <a href="{{ url('/panel/settings') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                            {{ __('panel.nav_settings') }}
                        </a>
                        <a href="{{ url('/panel/audit-log') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                            {{ __('panel.nav_audit_log') }}
                        </a>
                    @endhasrole

                    <div class="my-2 border-t border-[var(--color-border-default)]"></div>
                    <a href="{{ url('/panel/profile') }}" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] px-3 py-2 hover:bg-[var(--color-surface-muted)]">
                        {{ __('panel.nav_profile') }}
                    </a>
                @endauth
            </nav>
        </aside>

        <div class="flex flex-1 flex-col">
            <main class="flex-1 px-4 py-6 lg:px-8">
                {{ $slot }}
            </main>

            <x-footer />
        </div>
    </div>

    <x-guide-button />
</body>
</html>
