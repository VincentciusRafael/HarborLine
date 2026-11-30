<footer class="border-t border-[var(--color-border-default)] bg-[var(--color-surface-muted)] text-sm text-[var(--color-text-muted)]">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-6 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
            <a href="{{ route('legal.terms') }}" class="hover:text-[var(--color-text-primary)]">{{ __('footer.terms') }}</a>
            <a href="{{ route('legal.privacy') }}" class="hover:text-[var(--color-text-primary)]">{{ __('footer.privacy') }}</a>
            <a href="{{ route('legal.sla') }}" class="hover:text-[var(--color-text-primary)]">{{ __('footer.sla') }}</a>
        </div>
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
            <span>{{ __('footer.version', ['version' => app_version()]) }}</span>
            <span aria-hidden="true">&middot;</span>
            @if (config('platform.aliria_credit_url'))
                <a href="{{ config('platform.aliria_credit_url') }}" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--color-text-primary)]">
                    {{ __('footer.aliria_credit') }}
                </a>
            @else
                <span>{{ __('footer.aliria_credit') }}</span>
            @endif
        </div>
    </div>
</footer>
