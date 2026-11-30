<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\UpdateProfileRequest;
use App\Models\Interest;
use App\Models\Major;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('panel.profile.edit', [
            'user' => Auth::user(),
            'interests' => Interest::orderBy('label_id')->get(),
            'majors' => Major::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->safe()->only([
            'major', 'year_of_study', 'program_track', 'peer_visible', 'contact_consent', 'contact_method',
        ]))->save();

        $user->interests()->sync($request->safe()->only(['interests'])['interests'] ?? []);

        return redirect()->route('panel.profile.edit')->with('status', trans('profile.updated'));
    }
}
