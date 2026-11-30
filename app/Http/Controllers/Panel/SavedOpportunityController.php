<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SavedOpportunityController extends Controller
{
    public function index(Request $request): View
    {
        $opportunities = $request->user()->savedOpportunities()
            ->with(['organizer', 'majors', 'interests'])
            ->get()
            ->sortBy(fn (Opportunity $o) => $o->deadline_at ?? Carbon::maxValue())
            ->values();

        return view('panel.saved.index', [
            'opportunities' => $opportunities,
            'now' => Carbon::now('UTC'),
        ]);
    }

    /**
     * Saving twice is idempotent — one row, no error (spec 8.5 E1).
     */
    public function store(Request $request, Opportunity $opportunity): RedirectResponse
    {
        abort_if($opportunity->status !== 'published', 404);

        $request->user()->savedOpportunities()->syncWithoutDetaching([$opportunity->id]);

        return back()->with('status', trans('opportunities.saved_confirmation', ['title' => $opportunity->title]));
    }

    /**
     * Unsaving something not saved is not an error (spec 8.5 E1).
     */
    public function destroy(Request $request, Opportunity $opportunity): RedirectResponse
    {
        $request->user()->savedOpportunities()->detach($opportunity->id);

        return back()->with('status', trans('opportunities.unsaved_confirmation', ['title' => $opportunity->title]));
    }
}
