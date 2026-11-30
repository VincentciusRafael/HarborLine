<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class PeerDiscoveryController extends Controller
{
    private const CAP = 20;

    private const PER_PAGE = 10;

    public function index(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('interests');

        $hasProfile = $user->major !== null || $user->interests->isNotEmpty();

        if (! $hasProfile) {
            return view('panel.peers.index', [
                'peers' => new LengthAwarePaginator(collect(), 0, self::PER_PAGE, 1),
                'needsProfile' => true,
            ]);
        }

        $myInterestIds = $user->interests->pluck('id');

        $candidates = User::query()
            ->whereKeyNot($user->id)
            ->where('peer_visible', true)
            ->whereNull('deactivated_at')
            ->with('interests')
            ->where(function ($q) use ($user, $myInterestIds) {
                if ($user->major !== null) {
                    $q->where('major', $user->major);
                }

                if ($myInterestIds->isNotEmpty()) {
                    $q->orWhereHas('interests', fn ($i) => $i->whereIn('interests.id', $myInterestIds));
                }
            })
            ->get();

        $ranked = $candidates
            ->map(function (User $candidate) use ($user, $myInterestIds) {
                $sharedCount = $myInterestIds->intersect($candidate->interests->pluck('id'))->count();
                $sameMajor = $user->major !== null && strcasecmp((string) $candidate->major, (string) $user->major) === 0;

                return ['user' => $candidate, 'shared_count' => $sharedCount, 'same_major' => $sameMajor];
            })
            ->sort(function ($a, $b) {
                $byShared = $b['shared_count'] <=> $a['shared_count'];

                return $byShared !== 0 ? $byShared : ($b['same_major'] <=> $a['same_major']);
            })
            ->values()
            ->take(self::CAP);

        $page = max(1, (int) $request->query('page', 1));
        $items = $ranked->slice(($page - 1) * self::PER_PAGE, self::PER_PAGE)->values();

        $paginator = new LengthAwarePaginator(
            $items,
            $ranked->count(),
            self::PER_PAGE,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        return view('panel.peers.index', [
            'peers' => $paginator,
            'needsProfile' => false,
        ]);
    }
}
