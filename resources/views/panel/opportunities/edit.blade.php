<x-layouts.panel :title="__('opportunities_manage.edit_title')">
    <div class="mx-auto max-w-2xl space-y-4">
        <h1 class="text-lg font-bold" style="font-family: var(--font-heading)">{{ __('opportunities_manage.edit_title') }}</h1>

        @if ($opportunity->status === 'published')
            <div class="rounded-[var(--radius-control)] bg-[var(--color-brand-navy-50)] p-3 text-sm text-[var(--color-brand-navy-700)]">
                {{ __('opportunities_manage.edit_published_notice') }}
            </div>
        @endif

        <form method="POST" action="{{ route('panel.opportunities.update', $opportunity) }}" class="space-y-4 rounded-[var(--radius-card)] bg-[var(--color-surface-raised)] p-6">
            @csrf
            @method('PUT')
            @include('panel.opportunities._form', ['opportunity' => $opportunity, 'majors' => $majors, 'interests' => $interests])

            <button type="submit" class="min-h-[var(--size-tap-target-primary)] w-full rounded-[var(--radius-control)] bg-[var(--color-brand-navy-700)] px-4 py-2 font-medium text-white hover:bg-[var(--color-brand-navy-600)]">
                {{ __('opportunities_manage.submit_update') }}
            </button>
        </form>
    </div>
</x-layouts.panel>
