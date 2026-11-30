@props(['opportunity', 'reason' => [], 'isSaved' => false, 'now' => null, 'showSaveButton' => true])

@php
    $now ??= \Illuminate\Support\Carbon::now('UTC');
    $isExpired = $opportunity->deadline_at !== null && $opportunity->deadline_at->lte($now);

    if ($opportunity->deadline_at === null) {
        $deadlineLabel = __('opportunities.deadline_none');
    } elseif ($isExpired) {
        $deadlineLabel = __('opportunities.deadline_ended');
    } elseif (\App\Support\DisplayTime::isTodayInZone($opportunity->deadline_at)) {
        $deadlineLabel = __('opportunities.deadline_today').' — '.display_time($opportunity->deadline_at, 'H:i');
    } else {
        $deadlineLabel = display_time($opportunity->deadline_at, 'd M Y H:i');
    }

    $reasonParts = [];
    if (! empty($reason['major_match'])) {
        $reasonParts[] = __('opportunities.reason_major_match');
    } elseif (! empty($reason['open_to_all_majors'])) {
        $reasonParts[] = __('opportunities.reason_open_to_all_majors');
    }
    if (! empty($reason['shared_interest_count'])) {
        $reasonParts[] = __('opportunities.reason_shared_interests', ['count' => $reason['shared_interest_count']]);
    }
    if (! empty($reason['urgency_days'])) {
        $reasonParts[] = __('opportunities.reason_urgent');
    }
@endphp

<div class="rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-4 {{ $isExpired ? 'opacity-70' : '' }}">
    <div class="mb-2 flex items-center justify-between gap-2">
        <span class="rounded-full bg-[var(--color-brand-navy-50)] px-2 py-0.5 text-xs font-medium text-[var(--color-brand-navy-700)]">
            {{ __('opportunities.category_'.$opportunity->category) }}
        </span>
        <span class="text-xs text-[var(--color-text-muted)]">{{ $deadlineLabel }}</span>
    </div>

    <a href="{{ route('panel.opportunities.show', $opportunity) }}" class="font-semibold hover:underline" style="font-family: var(--font-heading)">
        {{ $opportunity->title }}
    </a>

    @if ($reasonParts !== [])
        <p class="mt-1 text-xs text-[var(--color-status-info)]">{{ implode(', ', $reasonParts) }}</p>
    @endif

    <p class="mt-2 line-clamp-2 text-sm text-[var(--color-text-muted)]">{{ $opportunity->description }}</p>

    @if ($showSaveButton)
        <form method="POST" action="{{ route($isSaved ? 'panel.saved.destroy' : 'panel.saved.store', $opportunity) }}" class="mt-3">
            @csrf
            @if ($isSaved) @method('DELETE') @else @method('PUT') @endif
            <button type="submit" class="min-h-[var(--size-tap-target)] rounded-[var(--radius-control)] border border-[var(--color-brand-navy-700)] px-3 py-1 text-sm text-[var(--color-brand-navy-700)] hover:bg-[var(--color-brand-navy-50)]">
                {{ $isSaved ? __('opportunities.unsave') : __('opportunities.save') }}
            </button>
        </form>
    @endif
</div>
