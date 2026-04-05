<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(): JsonResponse
    {
        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->take(30)
            ->get();

        return response()->json([
            'status' => 200,
            'notifications' => $notifications,
        ]);
    }

    public function unread(): JsonResponse
    {
        $notifications = Auth::user()
            ->unreadNotifications()
            ->latest()
            ->take(15)
            ->get();

        return response()->json([
            'status' => 200,
            'count'  => $notifications->count(),
            'notifications' => $notifications,
        ]);
    }

    public function markAsRead($id): JsonResponse
    {
        $notification = Auth::user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return response()->json([
            'status'  => 200,
            'message' => 'Notification marquée comme lue',
        ]);
    }

    public function markAllAsRead(): JsonResponse
    {
        Auth::user()
            ->unreadNotifications()
            ->update(['is_read' => true]);

        return response()->json([
            'status'  => 200,
            'message' => 'Toutes les notifications marquées comme lues',
        ]);
    }
}