<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Models\Notification;

class ContactUsController extends Controller
{
    // ---------------- CREATE ----------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
            'status' => 'sometimes|in:pending,replied'
        ]);

        // If status is not sent, default = pending
        if (!isset($validated['status'])) {
            $validated['status'] = 'pending';
        }

        $contact = ContactUs::create($validated);
        Notification::create([
            'heading' => 'New Contact Message',
            'message' => $contact->name . ' sent a message.',
            'type' => 'contact',
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Message submitted successfully',
            'data' => $contact
        ], 201);
    }

    // ---------------- GET ALL (POST METHOD) ----------------
    public function index()
    {
        $data = ContactUs::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }




    // ---------------- DELETE ----------------
    public function destroy($id)
    {
        $contact = ContactUs::find($id);

        if (!$contact) {
            return response()->json([
                'status' => false,
                'message' => 'Message not found'
            ], 404);
        }

        $contact->delete();

        return response()->json([
            'status' => true,
            'message' => 'Message deleted successfully'
        ]);
    }

    // ---------------- UPDATE STATUS ----------------
    public function updateStatus(Request $request, $id)
    {
        $contact = ContactUs::find($id);

        if (!$contact) {
            return response()->json([
                'status' => false,
                'message' => 'Message not found'
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,replied'
        ]);

        $contact->status = $validated['status'];
        $contact->save();

        return response()->json([
            'status' => true,
            'message' => 'Status updated successfully',
            'data' => $contact
        ]);
    }

}
