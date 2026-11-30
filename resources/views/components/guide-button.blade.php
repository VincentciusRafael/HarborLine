{{-- Floating help button (Section 13) — links to the guide topic list for the current user's role. --}}
@if (\App\Models\PlatformSetting::current()->guides_floating_button_enabled && auth()->check())
    <a
        href="{{ route('panel.guides.index') }}"
        aria-label="{{ __('guides.open_button') }}"
        class="fixed bottom-5 right-5 z-40 flex h-[var(--size-tap-target-primary)] w-[var(--size-tap-target-primary)] items-center justify-center rounded-full bg-[var(--color-brand-navy-700)] text-white shadow-lg hover:bg-[var(--color-brand-navy-600)]"
    >
        <span aria-hidden="true">?</span>
    </a>
@endif
