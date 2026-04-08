<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationsController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $unread = $user->unreadNotifications;

        $read = $user->readNotifications()
            ->latest('read_at')
            ->paginate(20);

        return view('notifications.index', compact('unread', 'read'));
    }

    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->find($id);

        abort_if(! $notification, 403);

        $notification->markAsRead();

        if ($request->filled('redirect_to')) {
            return redirect()->to($request->string('redirect_to')->toString());
        }

        return back();
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Toutes les notifications ont été lues.');
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->find($id);

        abort_if(! $notification, 403);

        $notification->delete();

        return back();
    }

    public function destroyAll(Request $request): RedirectResponse
    {
        $request->user()->readNotifications()->delete();

        return back()->with('success', 'Notifications supprimées.');
    }
}
