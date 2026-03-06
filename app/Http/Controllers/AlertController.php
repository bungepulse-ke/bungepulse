<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class AlertController
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $alerts = $user->alerts()
            ->latest('alerts.created_at')
            ->paginate(20)
            ->withQueryString();

        $unreadCount = $user->alerts()
            ->wherePivot('is_read', false)
            ->count();

        return view('alerts.index', [
            'alerts' => $alerts,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function markRead(Request $request, int $alertId): RedirectResponse
    {
        $request->user()->alerts()->updateExistingPivot($alertId, [
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back()->with('success', __('messages.alert_marked_read'));
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->alerts()
            ->wherePivot('is_read', false)
            ->each(function ($alert) use ($request) {
                $request->user()->alerts()->updateExistingPivot($alert->id, [
                    'is_read' => true,
                    'read_at' => now(),
                ]);
            });

        return back()->with('success', __('messages.all_alerts_marked_read'));
    }
}
