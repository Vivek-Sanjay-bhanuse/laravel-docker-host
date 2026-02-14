<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // GET LATEST 50 Notifications
    public function latest()
    {
        $data = Notification::orderBy('created_at', 'desc')
            ->take(50)
            ->get()
            ->map(function ($item) {
                return [
                    "id" => $item->id,
                    "heading" => $item->heading,
                    "message" => $item->message,
                    "type" => $item->type,
                    "is_read" => $item->is_read,
                    "time" => $item->created_at->diffForHumans()
                ];
            });

        return response()->json([
            "status" => true,
            "data" => $data
        ]);
    }

    // MARK ONE NOTIFICATION AS READ
    public function markRead($id)
    {
        $notification = Notification::find($id);

        if (!$notification) {
            return response()->json([
                "status" => false,
                "message" => "Notification not found"
            ], 404);
        }

        $notification->is_read = true;
        $notification->save();

        return response()->json([
            "status" => true,
            "message" => "Notification marked as read"
        ]);
    }

    // MARK ALL AS READ
    public function markAllRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);

        return response()->json([
            "status" => true,
            "message" => "All notifications marked as read"
        ]);
    }
}
