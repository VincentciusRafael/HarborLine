<x-layouts.auth :title="__('invitations.accept_title')">
    <h1 class="mb-4 text-xl font-bold" style="font-family: var(--font-heading)">
        {{ __('invitations.accept_title') }}
    </h1>

    @if (! $invitation)
        <p class="text-sm text-[var(--color-status-danger)]">
            {{ __('invitations.invalid_or_used') }}
        </p>
    @else
        <p class="mb-1 text-sm font-medium">{{ __('invitations.welcome', ['name' => $invitation->user->name]) }}</p>
        <p class="mb-4 text-sm text-[var(--color-text-muted)]">{{ __('invitations.instructions') }}</p>

        @if ($errors->has('token'))
            <p class="mb-4 text-sm text-[var(--color-status-danger)]">{{ $errors->first('token') }}</p>
        @endif

        <form method="POST" action="{{ route('invitation.accept', $token) }}" class="space-y-4">
            @csrf

            <x-ui.field name="password" :label="__('auth_pages.password_label')" type="password" required />
            <x-ui.field name="password_confirmation" :label="__('auth_pages.password_confirm_label')" type="password" required />

            <div>
                <label class="flex min-h-[var(--size-tap-target)] items-start gap-2 text-sm">
                    <input type="checkbox" name="terms" value="1" class="mt-0.5 h-4 w-4 rounded border-[var(--color-border-default)]" @checked(old('terms'))>
                    <span>
                        {{ __('invitations.terms_checkbox_prefix') }}
                        <a href="{{ route('legal.terms') }}" target="_blank" class="text-[var(--color-brand-navy-700)] hover:underline">{{ __('footer.terms') }}</a>
                        {{ __('invitations.terms_checkbox_and') }}
                        <a href="{{ route('legal.privacy') }}" target="_blank" class="text-[var(--color-brand-navy-700)] hover:underline">{{ __('footer.privacy') }}</a>.
                    </span>
                </label>
                @error('terms')
                    <p class="mt-1 text-sm text-[var(--color-status-danger)]">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]"
            >
                {{ __('invitations.submit') }}
            </button>
        </form>
    @endif
</x-layouts.auth>
