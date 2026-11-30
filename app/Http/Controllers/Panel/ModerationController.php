<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\Resource;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    public function index(): View
    {
        return view('panel.moderation.index', [
            'pendingOpportunities' => Opportunity::where('status', 'pending')->with('organizer')->orderBy('created_at')->get(),
            'pendingResources' => Resource::where('status', 'pending')->with(['addedBy', 'opportunities'])->orderBy('created_at')->get(),
        ]);
    }

    /**
     * Idempotent: approving an already-published opportunity is a no-op success, not an error
     * (spec 8.7 E4). Approving a rejected/archived one requires an edit first (conflict).
     */
    public function approveOpportunity(Opportunity $opportunity): RedirectResponse
    {
        if ($opportunity->status === 'published') {
            return back()->with('status', trans('moderation.already_published'));
        }

        if ($opportunity->status !== 'pending') {
            return back()->withErrors(['status' => trans('moderation.conflict_requires_edit')]);
        }

        // Conditional update guards against a concurrent reject winning the race (spec 8.7 E5):
        // if another request already flipped the status away from `pending`, this affects 0 rows.
        $affected = Opportunity::where('id', $opportunity->id)->where('status', 'pending')->update(['status' => 'published']);

        if ($affected === 0) {
            return back()->withErrors(['status' => trans('moderation.conflict')]);
        }

        activity()->performedOn($opportunity)->log('opportunity.approved');

        return back()->with('status', trans('moderation.approved'));
    }

    public function rejectOpportunity(Request $request, Opportunity $opportunity): RedirectResponse
    {
        $validated = $request->validate(['reason' => ['required', 'string', 'max:500']]);

        if ($opportunity->status !== 'pending') {
            return back()->withErrors(['status' => trans('moderation.conflict')]);
        }

        $affected = Opportunity::where('id', $opportunity->id)->where('status', 'pending')->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['reason'],
        ]);

        if ($affected === 0) {
            return back()->withErrors(['status' => trans('moderation.conflict')]);
        }

        activity()->performedOn($opportunity)->withProperties(['reason' => $validated['reason']])->log('opportunity.rejected');

        return back()->with('status', trans('moderation.rejected'));
    }

    public function approveResource(Resource $resource): RedirectResponse
    {
        if ($resource->status === 'published') {
            return back()->with('status', trans('moderation.already_published'));
        }

        $affected = Resource::where('id', $resource->id)->where('status', 'pending')->update(['status' => 'published']);

        if ($affected === 0) {
            return back()->withErrors(['status' => trans('moderation.conflict')]);
        }

        activity()->performedOn($resource)->log('resource.approved');

        return back()->with('status', trans('moderation.approved'));
    }

    public function rejectResource(Resource $resource): RedirectResponse
    {
        $affected = Resource::where('id', $resource->id)->where('status', 'pending')->update(['status' => 'removed']);

        if ($affected === 0) {
            return back()->withErrors(['status' => trans('moderation.conflict')]);
        }

        activity()->performedOn($resource)->log('resource.rejected');

        return back()->with('status', trans('moderation.rejected'));
    }

    /**
     * "Remove" sets status (keeps the row and its history, spec 8.8 E2) rather than hard-deleting
     * — the resource stays hidden from every opportunity it was linked to via the status filter
     * already applied wherever resources are displayed.
     */
    public function destroyResource(Resource $resource): RedirectResponse
    {
        $resource->update(['status' => 'removed']);

        activity()->performedOn($resource)->log('resource.removed');

        return back()->with('status', trans('moderation.removed'));
    }
}
