<x-layouts.panel :title="__('settings.title')">
    <div class="mx-auto max-w-2xl space-y-6">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('settings.title') }}</h1>

        @if (session('status'))
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
                {{ session('status') }}
            </div>
        @endif

        @error('llm')
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-maroon-50)] p-3 text-sm text-[var(--color-brand-maroon-700)]">
                {{ $message }}
            </div>
        @enderror

        <form method="POST" action="{{ route('panel.settings.update') }}" class="space-y-6 rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-6">
            @csrf
            @method('PUT')

            <section>
                <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('settings.section_branding') }}</h2>
                <x-ui.field name="platform_name" :label="__('settings.field_platform_name')" :value="$settings->platform_name" maxlength="100" />
                <p class="mt-1 text-xs text-[var(--color-text-muted)]">{{ __('settings.field_platform_name_help') }}</p>
            </section>

            <section>
                <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('settings.section_guides') }}</h2>
                <label class="flex min-h-[var(--size-tap-target)] items-center gap-2 text-sm">
                    <input type="checkbox" name="guides_floating_button_enabled" value="1" @checked(old('guides_floating_button_enabled', $settings->guides_floating_button_enabled))>
                    {{ __('settings.field_guides_enabled') }}
                </label>
            </section>

            <section>
                <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('settings.section_language') }}</h2>

                <div class="mb-3">
                    <label class="mb-1 block text-sm font-medium">{{ __('settings.field_default_locale') }}</label>
                    <select name="default_locale" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
                        <option value="">-</option>
                        <option value="id" @selected(old('default_locale', $settings->default_locale) === 'id')>Bahasa Indonesia</option>
                        <option value="en" @selected(old('default_locale', $settings->default_locale) === 'en')>English</option>
                    </select>
                </div>

                <x-ui.field name="default_timezone" :label="__('settings.field_default_timezone')" :value="$settings->default_timezone ?? config('platform.display_timezone')" />
            </section>

            <section>
                <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('settings.section_security') }}</h2>
                <x-ui.field name="password_min_length" :label="__('settings.field_password_min_length')" type="number" min="8" max="128" :value="$settings->password_min_length" />
            </section>

            <section>
                <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('settings.section_maintenance') }}</h2>
                <label class="mb-2 flex min-h-[var(--size-tap-target)] items-center gap-2 text-sm">
                    <input type="checkbox" name="maintenance_mode" value="1" @checked(old('maintenance_mode', $settings->maintenance_mode))>
                    {{ __('settings.field_maintenance_mode') }}
                </label>
                <p class="mb-3 text-xs text-[var(--color-text-muted)]">{{ __('settings.field_maintenance_mode_help') }}</p>
                <x-ui.field name="maintenance_message" :label="__('settings.field_maintenance_message')" :value="$settings->maintenance_message" maxlength="255" />
            </section>

            <button type="submit" class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]">
                {{ __('settings.save') }}
            </button>
        </form>

        <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-6">
            <h2 class="mb-1 font-semibold" style="font-family: var(--font-heading)">{{ __('settings.section_llm') }}</h2>
            <p class="mb-4 text-xs text-[var(--color-text-muted)]">{{ __('settings.llm_notice') }}</p>

            <form method="POST" action="{{ route('panel.settings.llm.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-ui.field name="provider" :label="__('settings.field_llm_provider')" :value="$llm->provider" />

                <div>
                    <label class="mb-1 block text-sm font-medium">{{ __('settings.field_llm_mode') }}</label>
                    <select name="mode" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
                        <option value="cloud" @selected(old('mode', $llm->mode) === 'cloud')>{{ __('settings.llm_mode_cloud') }}</option>
                        <option value="local" @selected(old('mode', $llm->mode) === 'local')>{{ __('settings.llm_mode_local') }}</option>
                    </select>
                </div>

                @if ($llm->maskedApiKey())
                    <p class="text-xs text-[var(--color-text-muted)]">{{ __('settings.field_llm_api_key_current', ['masked' => $llm->maskedApiKey()]) }}</p>
                @endif

                <x-ui.field name="api_key" :label="__('settings.field_llm_api_key')" type="password" />
                <p class="text-xs text-[var(--color-text-muted)]">{{ __('settings.field_llm_api_key_help') }}</p>

                <x-ui.field name="base_url" :label="__('settings.field_llm_base_url')" type="url" :value="$llm->base_url" />
                <x-ui.field name="model_name" :label="__('settings.field_llm_model_name')" :value="$llm->model_name" />

                <label class="flex min-h-[var(--size-tap-target)] items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $llm->is_active))>
                    {{ __('settings.field_llm_is_active') }}
                </label>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 text-sm font-medium text-white hover:bg-[var(--color-brand-navy-600)]">
                        {{ __('settings.save_llm') }}
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('panel.settings.llm.test') }}" class="mt-3">
                @csrf
                <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-4 py-2 text-sm hover:bg-[var(--color-surface-muted)]">
                    {{ __('settings.test_connection') }}
                </button>
            </form>
        </div>
    </div>
</x-layouts.panel>
