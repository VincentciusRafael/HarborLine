<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InviteUserRequest;
use App\Models\Invitation;
use App\Models\Major;
use App\Models\User;
use App\Notifications\AccountInvited;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->withTrashed()
            ->with('roles')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('panel.users.index', ['users' => $users, 'majors' => Major::orderBy('name')->get()]);
    }

    /**
     * Creates the user row immediately (unusable random password) and emails an activation
     * link — matches spec 8.1 P4: CSV import "creates users and queues invitations", so a
     * single invite follows the same shape.
     */
    public function store(InviteUserRequest $request): RedirectResponse
    {
        [$user, $plainToken] = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => bin2hex(random_bytes(32)), // unusable until invitation is accepted
                'major' => $request->input('major'),
                'year_of_study' => $request->input('year_of_study'),
                'program_track' => $request->input('program_track'),
            ]);

            $user->assignRole($request->input('role'));

            $token = Invitation::issueFor($user, $request->user());

            return [$user, $token];
        });

        $user->notify(new AccountInvited($plainToken));

        return redirect()->route('panel.users.index')->with('status', trans('users.invite_sent', ['email' => $user->email]));
    }

    /**
     * Old link stops working the moment a new one is issued (spec 8.1 E6).
     */
    public function resend(Request $request, User $user): RedirectResponse
    {
        $this->authorizeSuperadmin($request);

        $plainToken = Invitation::resendFor($user, $request->user());
        $user->notify(new AccountInvited($plainToken));

        return redirect()->route('panel.users.index')->with('status', trans('users.invite_resent', ['email' => $user->email]));
    }

    /**
     * The last superadmin can never be deactivated (spec 8.1 E3), checked here regardless of
     * what the UI allows, since this is a backend invariant, not a UI nicety.
     */
    public function deactivate(Request $request, User $user): RedirectResponse
    {
        $this->authorizeSuperadmin($request);

        if ($this->isLastSuperadmin($user)) {
            return back()->withErrors(['user' => trans('users.cannot_remove_last_superadmin')]);
        }

        $user->forceFill(['deactivated_at' => now()])->save();

        return redirect()->route('panel.users.index')->with('status', trans('users.deactivated', ['name' => $user->name]));
    }

    public function reactivate(Request $request, User $user): RedirectResponse
    {
        $this->authorizeSuperadmin($request);

        $user->forceFill(['deactivated_at' => null])->save();

        return redirect()->route('panel.users.index')->with('status', trans('users.reactivated', ['name' => $user->name]));
    }

    private function authorizeSuperadmin(Request $request): void
    {
        abort_unless($request->user()->hasRole('superadmin'), 403);
    }

    private function isLastSuperadmin(User $user): bool
    {
        return $user->hasRole('superadmin')
            && User::role('superadmin')->whereNull('deactivated_at')->whereNull('deleted_at')->count() <= 1;
    }
}
