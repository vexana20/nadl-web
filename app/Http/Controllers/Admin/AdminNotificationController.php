<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    public function index()
    {
        $notifications = AdminNotification::latest()->paginate(20);
        return view('admin.notifications.index', compact('notifications'));
    }

    public function getRecent()
    {
        $notifications = AdminNotification::unread()->recent(10)->get();
        $unreadCount = AdminNotification::unread()->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markAsRead(AdminNotification $notification)
    {
        $notification->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        AdminNotification::unread()->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function destroy(AdminNotification $notification)
    {
        $notification->delete();

        return redirect()->back()->with('success', 'Notifikasi berhasil dihapus!');
    }

    public function clearAll()
    {
        AdminNotification::truncate();

        return redirect()->back()->with('success', 'Semua notifikasi berhasil dihapus!');
    }
}
