<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AcceptInvitationRequest;
use App\Models\Invitation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function show(string $token): View
    {
        $invitation = Invitation::findValidByToken($token);

        return view('auth.invitation', ['invitation' => $invitation, 'token' => $token]);
    }

    /**
     * Re-validated and locked inside the transaction so a double-click can't create two
     * activations (spec 8.1 E6) — the first request wins, the second finds an already-accepted
     * invitation and gets the "expired or already used" message, same as any stale link.
     */
    public function accept(AcceptInvitationRequest $request, string $token): RedirectResponse
    {
        $user = DB::transaction(function () use ($token) {
            $invitation = Invitation::query()
                ->where('token_hash', hash('sha256', $token))
                ->whereNull('accepted_at')
                ->whereNull('revoked_at')
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->first();

            if (! $invitation) {
                return null;
            }

            $invitation->markAccepted();

            return $invitation->user;
        });

        if (! $user) {
            return redirect()
                ->route('invitation.show', $token)
                ->withErrors(['token' => trans('invitations.invalid_or_used')]);
        }

        $user->forceFill([
            'password' => Hash::make($request->string('password')),
            'terms_accepted_at' => now(),
            'terms_version' => config('platform.terms_version'),
        ])->save();

        Auth::login($user);

        return redirect()->route('panel.dashboard');
    }
}
