<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Interest;
use App\Models\Major;
use App\Models\Opportunity;
use App\Support\OpportunityScorer;
use App\Support\SearchHelper;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

class OpportunityController extends Controller
{
    private const ALLOWED_CATEGORIES = ['scholarship', 'competition', 'event'];

    private const DEFAULT_PER_PAGE = 12;

    private const MAX_PER_PAGE = 50;

    public function index(Request $request): View
    {
        $validator = Validator::make($request->query(), [
            'category' => ['nullable', 'array'],
            'category.*' => ['string', 'in:'.implode(',', self::ALLOWED_CATEGORIES)],
            'major' => ['nullable', 'array'],
            'major.*' => ['string', 'max:255'],
            'interest' => ['nullable', 'array'],
            'interest.*' => ['integer', 'exists:interests,id'],
            'deadline_from' => ['nullable', 'date'],
            'deadline_to' => ['nullable', 'date', 'after_or_equal:deadline_from'],
            'q' => ['nullable', 'string', 'max:200'],
            'show_expired' => ['nullable', 'boolean'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1'],
        ]);

        // Malformed filters (unknown category, inverted date range, non-numeric interest id)
        // must show a clear error, not a blank page (spec 8.3 N2).
        if ($validator->fails()) {
            return view('panel.opportunities.index', [
                'opportunities' => new LengthAwarePaginator(collect(), 0, self::DEFAULT_PER_PAGE, 1),
                'filters' => $request->query(),
                'filterErrors' => $validator->errors(),
                'majors' => Major::orderBy('name')->get(),
                'interests' => Interest::orderBy('label_id')->get(),
                'categories' => self::ALLOWED_CATEGORIES,
            ]);
        }

        $filters = $validator->validated();
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = min(self::MAX_PER_PAGE, max(1, (int) ($filters['per_page'] ?? self::DEFAULT_PER_PAGE)));
        $showExpired = (bool) ($filters['show_expired'] ?? false);
        $now = Carbon::now('UTC');

        $query = Opportunity::query()
            ->where('status', 'published')
            ->with(['organizer', 'majors', 'interests', 'resources'])
            ->withCount('savedByUsers');

        if (! empty($filters['category'])) {
            $query->whereIn('category', $filters['category']);
        }

        if (! empty($filters['major'])) {
            $majors = $filters['major'];
            $query->where(function ($q) use ($majors) {
                $q->whereDoesntHave('majors')
                    ->orWhereHas('majors', fn ($m) => $m->whereIn('major', $majors));
            });
        }

        if (! empty($filters['interest'])) {
            $interestIds = $filters['interest'];
            $query->whereHas('interests', fn ($q) => $q->whereIn('interests.id', $interestIds));
        }

        if (! empty($filters['deadline_from'])) {
            $query->where('deadline_at', '>=', Carbon::parse($filters['deadline_from'], 'UTC')->startOfDay());
        }

        if (! empty($filters['deadline_to'])) {
            $query->where('deadline_at', '<=', Carbon::parse($filters['deadline_to'], 'UTC')->endOfDay());
        }

        SearchHelper::applyKeywordSearch($query, ['title', 'description'], $filters['q'] ?? null);

        $user = $request->user();
        $user->loadMissing('interests');
        $hasProfile = $user->major !== null || $user->interests->isNotEmpty();
        $scorer = new OpportunityScorer($now);

        // Visibility depends only on expiry: hidden unless "show expired" is on (spec §7).
        $items = $query->get()->filter(fn (Opportunity $o) => $showExpired || ! $scorer->isExpired($o));

        if ($hasProfile) {
            $scored = $items->map(fn (Opportunity $o) => [
                'opportunity' => $o,
                'score' => $scorer->score($user, $o, true) ?? 0,
                'reason' => $scorer->reason($user, $o),
            ])->sortByDesc('score')->values();

            // Stable secondary sort for equal scores, using the same deadline tie-break rule.
            $sorted = $scored->sort(function ($a, $b) use ($scorer) {
                $byScore = $b['score'] <=> $a['score'];

                return $byScore !== 0 ? $byScore : $scorer->compareForDeadlineSort($a['opportunity'], $b['opportunity']);
            })->values();
        } else {
            $sorted = $items->sort(fn ($a, $b) => $scorer->compareForDeadlineSort($a, $b))
                ->values()
                ->map(fn (Opportunity $o) => ['opportunity' => $o, 'score' => null, 'reason' => []]);
        }

        $total = $sorted->count();
        $pageItems = $sorted->slice(($page - 1) * $perPage, $perPage)->values();

        $paginator = new LengthAwarePaginator(
            $pageItems,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        $savedIds = $user->savedOpportunities()->pluck('opportunities.id')->all();

        return view('panel.opportunities.index', [
            'opportunities' => $paginator,
            'filters' => $filters,
            'filterErrors' => null,
            'majors' => Major::orderBy('name')->get(),
            'interests' => Interest::orderBy('label_id')->get(),
            'categories' => self::ALLOWED_CATEGORIES,
            'now' => $now,
            'savedIds' => $savedIds,
        ]);
    }

    public function show(Request $request, Opportunity $opportunity): View
    {
        $opportunity->load(['organizer', 'majors', 'interests', 'resources' => fn ($q) => $q->where('status', 'published')]);

        $user = $request->user();
        $isOwnerOrModerator = $user->hasRole('superadmin')
            || $user->hasPermissionTo('opportunities.moderate')
            || ($opportunity->organizer_id === $user->id);

        abort_unless($opportunity->status === 'published' || $isOwnerOrModerator, 404);

        $isSaved = $user->savedOpportunities()->where('opportunity_id', $opportunity->id)->exists();

        return view('panel.opportunities.show', [
            'opportunity' => $opportunity,
            'isSaved' => $isSaved,
            'now' => Carbon::now('UTC'),
        ]);
    }
}
