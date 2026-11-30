<x-layouts.panel :title="__('users.title')">
    <div class="space-y-6">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('users.title') }}</h1>

        @if (session('status'))
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
                {{ session('status') }}
            </div>
        @endif

        @error('user')
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-maroon-50)] p-3 text-sm text-[var(--color-brand-maroon-700)]">
                {{ $message }}
            </div>
        @enderror

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-5">
                <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('users.invite_title') }}</h2>
                <form method="POST" action="{{ route('panel.users.store') }}" class="space-y-3">
                    @csrf
                    <x-ui.field name="name" :label="__('validation.attributes.name')" required />
                    <x-ui.field name="email" :label="__('validation.attributes.email')" type="email" required />
                    <div>
                        <label for="major" class="mb-1 block text-sm font-medium">{{ __('validation.attributes.major') }}</label>
                        <select id="major" name="major" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
                            <option value="">-</option>
                            @foreach ($majors as $major)
                                <option value="{{ $major->name }}" @selected(old('major') === $major->name)>{{ $major->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-ui.field name="year_of_study" :label="__('validation.attributes.year_of_study')" type="number" min="1" max="4" />

                    <div>
                        <label for="program_track" class="mb-1 block text-sm font-medium">{{ __('validation.attributes.program_track') }}</label>
                        <select id="program_track" name="program_track" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
                            <option value="">-</option>
                            <option value="regular" @selected(old('program_track') === 'regular')>regular</option>
                            <option value="xcel_3_1" @selected(old('program_track') === 'xcel_3_1')>xcel_3_1</option>
                        </select>
                    </div>

                    <div>
                        <label for="role" class="mb-1 block text-sm font-medium">{{ __('users.table_role') }}</label>
                        <select id="role" name="role" class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
                            <option value="member" @selected(old('role') === 'member')>member</option>
                            <option value="organizer" @selected(old('role') === 'organizer')>organizer</option>
                            <option value="moderator" @selected(old('role') === 'moderator')>moderator</option>
                        </select>
                    </div>

                    <button type="submit" class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]">
                        {{ __('users.invite_submit') }}
                    </button>
                </form>
            </div>

            <div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-5">
                <h2 class="mb-3 font-semibold" style="font-family: var(--font-heading)">{{ __('users.import_title') }}</h2>
                <p class="mb-3 text-sm text-[var(--color-text-muted)]">{{ __('users.import_help') }}</p>
                <form method="POST" action="{{ route('panel.users.imports.store') }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="file" name="file" accept=".csv,text/csv" required class="block w-full text-sm">
                    @error('file')
                        <p class="text-sm text-[var(--color-status-danger)]">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] border border-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-[var(--color-brand-navy-700)] hover:bg-[var(--color-brand-navy-50)]">
                        {{ __('users.import_submit') }}
                    </button>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto rounded-[var(--radius-card)] bg-[var(--color-surface-raised)]">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[var(--color-border-default)] text-[var(--color-text-muted)]">
                    <tr>
                        <th class="px-4 py-3">{{ __('users.table_name') }}</th>
                        <th class="px-4 py-3">{{ __('users.table_email') }}</th>
                        <th class="px-4 py-3">{{ __('users.table_role') }}</th>
                        <th class="px-4 py-3">{{ __('users.table_status') }}</th>
                        <th class="px-4 py-3">{{ __('users.table_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b border-[var(--color-border-default)]">
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->roles->pluck('name')->join(', ') }}</td>
                            <td class="px-4 py-3">
                                {{ $user->trashed()
                                    ? __('users.status_deleted')
                                    : ($user->deactivated_at ? __('users.status_deactivated') : __('users.status_active')) }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('panel.users.resend', $user) }}">
                                        @csrf
                                        <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-1 text-xs hover:bg-[var(--color-surface-muted)]">
                                            {{ __('users.action_resend') }}
                                        </button>
                                    </form>

                                    @if ($user->deactivated_at)
                                        <form method="POST" action="{{ route('panel.users.reactivate', $user) }}">
                                            @csrf
                                            <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-1 text-xs hover:bg-[var(--color-surface-muted)]">
                                                {{ __('users.action_reactivate') }}
                                            </button>
                                        </form>
                                    @else
                                        <form
                                            method="POST"
                                            action="{{ route('panel.users.deactivate', $user) }}"
                                            data-confirm="destructive"
                                            data-confirm-title="{{ __('users.action_deactivate') }}"
                                            data-confirm-text="{{ $user->name }}"
                                            data-confirm-button="{{ __('users.action_deactivate') }}"
                                        >
                                            @csrf
                                            <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] border border-[var(--color-status-danger)] px-3 py-1 text-xs text-[var(--color-status-danger)] hover:bg-[var(--color-brand-maroon-50)]">
                                                {{ __('users.action_deactivate') }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</x-layouts.panel>
