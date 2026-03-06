<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\UpdateAlertPreferencesRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ProfileController
{
    public function show(Request $request): View
    {
        return view('profile.show', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());
        return back()->with('success', __('messages.profile_updated'));
    }

    public function alertPreferences(Request $request): View
    {
        return view('profile.alerts', [
            'user' => $request->user(),
            'dimensions' => config('ai.dimensions', []),
        ]);
    }

    public function updateAlertPreferences(UpdateAlertPreferencesRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());
        return back()->with('success', __('messages.alert_preferences_updated'));
    }
}
