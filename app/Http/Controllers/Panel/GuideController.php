<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function index(Request $request): View
    {
        return view('panel.guides.index', ['topics' => $this->visibleTopics($request)]);
    }

    public function show(Request $request, string $key): View
    {
        $topics = $this->visibleTopics($request);

        abort_unless(in_array($key, $topics, true), 404);

        return view('panel.guides.show', ['key' => $key]);
    }

    /**
     * @return string[]
     */
    private function visibleTopics(Request $request): array
    {
        $user = $request->user();

        return array_keys(array_filter(
            config('guides.topics', []),
            function (array $topic) use ($user) {
                if ($topic['roles'] === null) {
                    return true;
                }

                return $user->hasAnyRole($topic['roles']);
            }
        ));
    }
}
