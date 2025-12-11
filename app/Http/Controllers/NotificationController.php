<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Get notifications for the authenticated user/admin.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);

        // Check if user is authenticated as admin or regular user
        if (Auth::guard('admin')->check()) {
            $notifications = Auth::guard('admin')->user()->notifications()
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
        } elseif (Auth::guard('web')->check()) {
            $notifications = Auth::guard('web')->user()->notifications()
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json($notifications);
    }

    /**
     * Get unread notifications count.
     */
    public function getUnreadCount()
    {
        if (Auth::guard('admin')->check()) {
            $count = Auth::guard('admin')->user()->getUnreadNotificationsCount();
        } elseif (Auth::guard('web')->check()) {
            $count = Auth::guard('web')->user()->getUnreadNotificationsCount();
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json(['count' => $count]);
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);

        // Check if the notification belongs to the authenticated user/admin
        if (Auth::guard('admin')->check()) {
            if ($notification->admin_id !== Auth::guard('admin')->id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        } elseif (Auth::guard('web')->check()) {
            if ($notification->user_id !== Auth::guard('web')->id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->user()->notifications()->unread()->update(['read_at' => now()]);
        } elseif (Auth::guard('web')->check()) {
            Auth::guard('web')->user()->notifications()->unread()->update(['read_at' => now()]);
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Get recent notifications for dropdown display.
     */
    public function getRecent()
    {
        if (Auth::guard('admin')->check()) {
            $notifications = Auth::guard('admin')->user()->notifications()
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } elseif (Auth::guard('web')->check()) {
            $notifications = Auth::guard('web')->user()->notifications()
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json($notifications);
    }
}
