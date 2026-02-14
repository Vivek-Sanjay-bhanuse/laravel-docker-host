<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use App\Models\Notification;

class FeedbackController extends Controller
{

    // ---------------- GET ONLY STATUS TRUE ----------------
    public function approvedFeedback()
    {
        $feedbacks = Feedback::where('status', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $feedbacks
        ]);
    }


    // ---------------- CREATE ----------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'feedback' => 'required|string',
        ]);

        // Set default status = false
        $validated['status'] = false;

        $feedback = Feedback::create($validated);
        Notification::create([
            'heading' => 'New Feedback Submitted',
            'message' => $feedback->name . ' submitted feedback.',
            'type' => 'feedback',
        ]);
        return response()->json([
            'status' => true,
            'message' => 'Feedback added successfully',
            'data' => $feedback
        ], 201);
    }

    // ---------------- GET ALL ----------------
    public function index()
    {
        $feedbacks = Feedback::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $feedbacks
        ]);
    }


    // ---------------- DELETE ----------------
    public function destroy($id)
    {
        $feedback = Feedback::find($id);

        if (!$feedback) {
            return response()->json([
                'status' => false,
                'message' => 'Feedback not found'
            ], 404);
        }

        $feedback->delete();

        return response()->json([
            'status' => true,
            'message' => 'Feedback deleted successfully'
        ]);
    }

    // ---------------- UPDATE STATUS ----------------
    public function updateStatus(Request $request, $id)
    {
        $feedback = Feedback::find($id);

        if (!$feedback) {
            return response()->json([
                'status' => false,
                'message' => 'Feedback not found'
            ], 404);
        }

        $validated = $request->validate([
            'status' => 'required|boolean'
        ]);

        $feedback->status = $validated['status'];
        $feedback->save();

        return response()->json([
            'status' => true,
            'message' => 'Feedback status updated successfully',
            'data' => $feedback
        ]);
    }

}
