@php
    $selectedMajors = old('majors', $opportunity?->majors->pluck('major')->all() ?? []);
    $selectedInterests = old('interests', $opportunity?->interests->pluck('id')->all() ?? []);
@endphp

<x-ui.field name="title" :label="__('opportunities_manage.field_title')" :value="$opportunity?->title" required maxlength="150" />

<div>
    <label for="description" class="mb-1 block text-sm font-medium">{{ __('opportunities_manage.field_description') }}</label>
    <textarea id="description" name="description" rows="5" maxlength="5000" required
        class="w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">{{ old('description', $opportunity?->description) }}</textarea>
    @error('description')
        <p class="mt-1 text-sm text-[var(--color-status-danger)]">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="category" class="mb-1 block text-sm font-medium">{{ __('opportunities_manage.field_category') }}</label>
    <select id="category" name="category" required class="min-h-[var(--size-tap-target)] w-full rounded-[var(--radius-control)] border border-[var(--color-border-default)] px-3 py-2 text-sm">
        @foreach (['scholarship', 'competition', 'event'] as $category)
            <option value="{{ $category }}" @selected(old('category', $opportunity?->category) === $category)>
                {{ __('opportunities.category_'.$category) }}
            </option>
        @endforeach
    </select>
    @error('category')
        <p class="mt-1 text-sm text-[var(--color-status-danger)]">{{ $message }}</p>
    @enderror
</div>

<x-ui.field
    name="deadline_at"
    :label="__('opportunities_manage.field_deadline')"
    type="datetime-local"
    :value="$opportunity?->deadline_at?->format('Y-m-d\TH:i')"
/>

<x-ui.field
    name="event_start_at"
    :label="__('opportunities_manage.field_event_start')"
    type="datetime-local"
    :value="$opportunity?->event_start_at?->format('Y-m-d\TH:i')"
/>

<x-ui.field name="location" :label="__('opportunities.detail_location')" :value="$opportunity?->location" />

<x-ui.field name="source_url" :label="__('opportunities_manage.field_source_url')" type="url" :value="$opportunity?->source_url" />

<div>
    <p class="mb-1 text-sm font-medium">{{ __('opportunities_manage.field_majors') }}</p>
    <p class="mb-2 text-xs text-[var(--color-text-muted)]">{{ __('opportunities_manage.field_majors_help') }}</p>
    <div class="max-h-40 overflow-y-auto rounded-[var(--radius-control)] border border-[var(--color-border-default)] p-3">
        @foreach ($majors as $major)
            <label class="flex items-center gap-2 py-0.5 text-sm">
                <input type="checkbox" name="majors[]" value="{{ $major->name }}" @checked(in_array($major->name, $selectedMajors))>
                {{ $major->name }}
            </label>
        @endforeach
    </div>
</div>

<div>
    <p class="mb-1 text-sm font-medium">{{ __('opportunities.filter_interest') }}</p>
    <div class="max-h-40 overflow-y-auto rounded-[var(--radius-control)] border border-[var(--color-border-default)] p-3">
        @foreach ($interests as $interest)
            <label class="flex items-center gap-2 py-0.5 text-sm">
                <input type="checkbox" name="interests[]" value="{{ $interest->id }}" @checked(in_array($interest->id, $selectedInterests))>
                {{ $interest->label() }}
            </label>
        @endforeach
    </div>
</div>
