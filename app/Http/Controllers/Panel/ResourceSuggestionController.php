<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\SuggestResourceRequest;
use App\Models\Opportunity;
use App\Models\Resource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class ResourceSuggestionController extends Controller
{
    public function store(SuggestResourceRequest $request, Opportunity $opportunity): RedirectResponse
    {
        abort_unless($opportunity->status === 'published', 404);

        $data = $request->validated();

        if ($data['type'] === 'link') {
            $duplicate = $opportunity->resources()
                ->where('url', $data['url'])
                ->whereIn('resources.status', ['pending', 'published'])
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages(['url' => trans('resources_suggest.duplicate_url')]);
            }
        }

        $resource = Resource::create([
            ...$data,
            'status' => 'pending',
            'added_by_id' => $request->user()->id,
        ]);

        $opportunity->resources()->attach($resource);

        return back()->with('status', trans('resources_suggest.submitted'));
    }
}
