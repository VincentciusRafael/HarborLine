<x-layouts.panel :title="__('profile.title')">
    <div class="mx-auto max-w-2xl space-y-6">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('profile.title') }}</h1>

        @if (session('status'))
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
                {{ session('status') }}
            </div>
        @endif

        <p class="text-sm text-[var(--color-text-muted)]">{{ __('profile.empty_profile_note') }}</p>

        <form method="POST" action="{{ route('panel.profile.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <section class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-5">
                <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('profile.section_academic') }}</h2>
                <div class="space-y-3">
                    <div>
                        <label for="major" class="mb-1 block text-sm font-medium">{{ __('validation.attributes.major') }}</label>
                        <select id="major" name="major" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
                            <option value="">-</option>
                            @foreach ($majors as $major)
                                <option value="{{ $major->name }}" @selected(old('major', $user->major) === $major->name)>{{ $major->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <x-ui.field name="year_of_study" :label="__('validation.attributes.year_of_study')" type="number" min="1" max="4" :value="$user->year_of_study" />

                    <div>
                        <label for="program_track" class="mb-1 block text-sm font-medium">{{ __('validation.attributes.program_track') }}</label>
                        <select id="program_track" name="program_track" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
                            <option value="">-</option>
                            <option value="regular" @selected(old('program_track', $user->program_track) === 'regular')>regular</option>
                            <option value="xcel_3_1" @selected(old('program_track', $user->program_track) === 'xcel_3_1')>xcel_3_1</option>
                        </select>
                    </div>
                </div>
            </section>

            <section class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-5">
                <h2 class="mb-1 font-semibold" style="font-family: var(--font-heading)">{{ __('profile.section_interests') }}</h2>
                <p class="mb-3 text-sm text-[var(--color-text-muted)]">{{ __('profile.interests_help') }}</p>

                @error('interests')
                    <p class="mb-2 text-sm text-[var(--color-status-danger)]">{{ $message }}</p>
                @enderror

                <div class="flex flex-wrap gap-2">
                    @php($selected = old('interests', $user->interests->pluck('id')->all()))
                    @foreach ($interests as $interest)
                        <label class="flex min-h-[var(--size-tap-target)] items-center gap-2 rounded-full border border-[var(--color-border-default)] px-3 py-1 text-sm">
                            <input type="checkbox" name="interests[]" value="{{ $interest->id }}" @checked(in_array($interest->id, $selected))>
                            {{ $interest->label() }}
                        </label>
                    @endforeach
                </div>
            </section>

            <section class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-5">
                <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('profile.section_peer') }}</h2>

                <label class="mb-3 flex min-h-[var(--size-tap-target)] items-start gap-2 text-sm">
                    <input type="checkbox" name="peer_visible" value="1" class="mt-0.5 h-4 w-4" @checked(old('peer_visible', $user->peer_visible))>
                    <span>{{ __('profile.peer_visible_label') }}</span>
                </label>

                <label class="mb-3 flex min-h-[var(--size-tap-target)] items-start gap-2 text-sm">
                    <input type="checkbox" name="contact_consent" value="1" class="mt-0.5 h-4 w-4" @checked(old('contact_consent', $user->contact_consent))>
                    <span>{{ __('profile.contact_consent_label') }}</span>
                </label>

                <x-ui.field name="contact_method" :label="__('profile.contact_method_label')" :value="$user->contact_method" maxlength="200" />
            </section>

            <button type="submit" class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]">
                {{ __('profile.save') }}
            </button>
        </form>
    </div>
</x-layouts.panel>
