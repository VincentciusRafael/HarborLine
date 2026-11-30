<?php

if (! function_exists('app_version')) {
    function app_version(): string
    {
        return config('platform.version');
    }
}

if (! function_exists('display_timezone')) {
    function display_timezone(): string
    {
        return auth()->user()?->timezone
            ?? \App\Models\PlatformSetting::current()->default_timezone
            ?? config('platform.display_timezone');
    }
}

if (! function_exists('password_min_length')) {
    function password_min_length(): int
    {
        return \App\Models\PlatformSetting::current()->password_min_length ?? 8;
    }
}

if (! function_exists('platform_name')) {
    function platform_name(): string
    {
        return \App\Models\PlatformSetting::current()->platform_name ?? config('app.name');
    }
}

if (! function_exists('display_time')) {
    function display_time(\Carbon\CarbonInterface $utc, string $format = 'd M Y H:i'): string
    {
        return \App\Support\DisplayTime::format($utc, $format, display_timezone());
    }
}
