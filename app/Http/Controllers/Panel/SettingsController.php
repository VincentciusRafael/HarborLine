<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\UpdateLlmSettingsRequest;
use App\Http\Requests\Panel\UpdatePlatformSettingsRequest;
use App\Models\LlmSetting;
use App\Models\PlatformSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('panel.settings.edit', [
            'settings' => PlatformSetting::current(),
            'llm' => LlmSetting::current(),
        ]);
    }

    public function update(UpdatePlatformSettingsRequest $request): RedirectResponse
    {
        $settings = PlatformSetting::current();
        $settings->update($request->validated());

        activity()->performedOn($settings)->log('settings.updated');

        return redirect()->route('panel.settings.edit')->with('status', trans('settings.updated'));
    }

    public function updateLlm(UpdateLlmSettingsRequest $request): RedirectResponse
    {
        $llm = LlmSetting::current();
        $data = $request->validated();

        // Blank api_key field means "leave the stored key unchanged" — it's never pre-filled
        // in the form (standard §3.3: never show the full key again), so empty is ambiguous
        // with "I want to clear it." Treat it as "keep as-is."
        if (($data['api_key'] ?? '') === '') {
            unset($data['api_key']);
        }

        $llm->update($data);

        activity()->performedOn($llm)->log('llm_settings.updated');

        return redirect()->route('panel.settings.edit')->with('status', trans('settings.llm_updated'));
    }

    /**
     * Local mode: reachability check against base_url with a short timeout, never hangs the
     * request (standard §3.3). Cloud mode: no real provider is wired to this app (docs/DECISIONS.md),
     * so this only confirms the fields needed to call one are present — it cannot verify a real
     * API key without picking and depending on a specific provider SDK.
     */
    public function testLlmConnection(Request $request): RedirectResponse
    {
        $llm = LlmSetting::current();

        if ($llm->mode === 'local') {
            if (! $llm->base_url) {
                return back()->withErrors(['llm' => trans('settings.llm_test_missing_base_url')]);
            }

            try {
                $response = \Illuminate\Support\Facades\Http::timeout(3)->get($llm->base_url);
                $ok = $response->successful() || $response->status() < 500;
            } catch (\Throwable) {
                $ok = false;
            }

            return $ok
                ? back()->with('status', trans('settings.llm_test_ok'))
                : back()->withErrors(['llm' => trans('settings.llm_test_unreachable')]);
        }

        if (! $llm->api_key || ! $llm->model_name) {
            return back()->withErrors(['llm' => trans('settings.llm_test_missing_fields')]);
        }

        return back()->with('status', trans('settings.llm_test_fields_present'));
    }
}
