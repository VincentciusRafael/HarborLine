<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsentController extends Controller
{
    public function show(): View
    {
        return view('panel.consent');
    }

    public function accept(Request $request): RedirectResponse
    {
        $request->validate(['terms' => ['accepted']], [], ['terms' => trans('validation.attributes.terms')]);

        $request->user()->forceFill([
            'terms_accepted_at' => now(),
            'terms_version' => config('platform.terms_version'),
        ])->save();

        return redirect()->route('panel.dashboard');
    }
}
