<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /** The bell's source of truth: recent rows plus the unread total. */
    public function index()
    {
        $items = AdminNotification::query()
            ->latest('id')
            ->limit(30)
            ->get();

        return response()->json([
            'unread' => AdminNotification::unreadCount(),
            'items' => $items->map(fn (AdminNotification $n) => $n->toPayload())->values(),
        ]);
    }

    /** Follow a notification: mark it read, then land on the thing it points at. */
    public function open(AdminNotification $notification)
    {
        $notification->markRead();

        return redirect()->to($notification->url ?: route('admin.dashboard'));
    }

    public function read(AdminNotification $notification)
    {
        $notification->markRead();

        return response()->json([
            'ok' => true,
            'unread' => AdminNotification::unreadCount(),
        ]);
    }

    public function readAll()
    {
        AdminNotification::query()->unread()->update(['read_at' => now()]);

        return response()->json([
            'ok' => true,
            'message' => 'All notifications marked as read.',
            'unread' => 0,
        ]);
    }

    public function destroy(AdminNotification $notification)
    {
        $notification->delete();

        return response()->json([
            'ok' => true,
            'unread' => AdminNotification::unreadCount(),
        ]);
    }
}
