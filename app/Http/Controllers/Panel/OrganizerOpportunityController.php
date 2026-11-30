<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\StoreOpportunityRequest;
use App\Http\Requests\Panel\UpdateOpportunityRequest;
use App\Models\Interest;
use App\Models\Major;
use App\Models\Opportunity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrganizerOpportunityController extends Controller
{
    /**
     * Fields that, if changed on an already-published opportunity, send it back to moderation
     * (spec 8.7 P3) — title/deadline/source_url are the fields a moderator actually vetted.
     */
    private const FIELDS_THAT_REQUIRE_RE_MODERATION = ['title', 'deadline_at', 'source_url'];

    public function index(Request $request): View
    {
        $opportunities = $request->user()->opportunities()
            ->withCount('savedByUsers')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('panel.opportunities.mine', ['opportunities' => $opportunities]);
    }

    public function create(): View
    {
        return view('panel.opportunities.create', [
            'majors' => Major::orderBy('name')->get(),
            'interests' => Interest::orderBy('label_id')->get(),
        ]);
    }

    public function store(StoreOpportunityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();

        $duplicate = Opportunity::query()
            ->where('organizer_id', $user->id)
            ->where('title', $data['title'])
            ->where('deadline_at', $data['deadline_at'] ?? null)
            ->first();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'title' => trans('opportunities_manage.duplicate_error', [
                    'url' => route('panel.opportunities.show', $duplicate),
                ]),
            ]);
        }

        $opportunity = Opportunity::create([
            ...$data,
            'organizer_id' => $user->id,
            'status' => 'pending',
        ]);

        $this->syncMajorsAndInterests($opportunity, $data);

        return redirect()->route('panel.opportunities.mine.index')
            ->with('status', trans('opportunities_manage.created'));
    }

    public function edit(Opportunity $opportunity): View
    {
        $this->authorize('update', $opportunity);

        $opportunity->load(['majors', 'interests']);

        return view('panel.opportunities.edit', [
            'opportunity' => $opportunity,
            'majors' => Major::orderBy('name')->get(),
            'interests' => Interest::orderBy('label_id')->get(),
        ]);
    }

    public function update(UpdateOpportunityRequest $request, Opportunity $opportunity): RedirectResponse
    {
        $data = $request->validated();
        $originalValues = $opportunity->only(self::FIELDS_THAT_REQUIRE_RE_MODERATION);

        $opportunity->fill($data);

        $needsReModeration = $opportunity->status === 'published' && collect(self::FIELDS_THAT_REQUIRE_RE_MODERATION)
            ->contains(fn ($field) => $this->normalizeForComparison($originalValues[$field])
                !== $this->normalizeForComparison($opportunity->{$field}));

        if ($needsReModeration) {
            $opportunity->status = 'pending';
        }

        $opportunity->save();
        $this->syncMajorsAndInterests($opportunity, $data);

        return redirect()->route('panel.opportunities.mine.index')
            ->with('status', trans('opportunities_manage.updated'));
    }

    /**
     * `<input type="datetime-local">` only carries minute precision, so re-submitting an
     * unchanged deadline through the edit form truncates its seconds — comparing at minute
     * granularity avoids that false positive sending an untouched opportunity back to moderation.
     */
    private function normalizeForComparison(mixed $value): ?string
    {
        if ($value instanceof \Carbon\CarbonInterface) {
            return $value->format('Y-m-d H:i');
        }

        return $value === null ? null : (string) $value;
    }

    private function syncMajorsAndInterests(Opportunity $opportunity, array $data): void
    {
        $opportunity->majors()->delete();

        foreach ($data['majors'] ?? [] as $major) {
            $opportunity->majors()->create(['major' => $major]);
        }

        $opportunity->interests()->sync($data['interests'] ?? []);
    }
}
