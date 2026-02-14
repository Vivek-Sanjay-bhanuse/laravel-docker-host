<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // ------------------------ STORE ------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'description' => 'required|string|max:255'
        ]);

        // Create event without image first
        $event = Event::create([
            'title' => $validated['title'],
            'date' => $validated['date'],
            'location' => $validated['location'],
            'description' => $validated['description']
        ]);

        // Image Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();

            // Save to public/uploads/events
            $image->move(public_path('uploads/events'), $filename);

            // Save ONLY relative path
            $event->image = 'uploads/events/' . $filename;
            $event->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Event created successfully',
            'data' => $event
        ], 201);
    }

    // ------------------------ GET ALL EVENTS ------------------------
    public function index()
    {
        $events = Event::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $events
        ]);
    }



    // ------------------------ UPDATE ------------------------
    public function update(Request $request)
    {
        $id = $request->get("id");
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'status' => false,
                'message' => 'Event not found'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'date' => 'sometimes|date',
            'location' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:255',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        // Update text fields
        $event->update($validated);

        // Image Upload (replace old image)
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();

            $image->move(public_path('uploads/events'), $filename);

            // Save ONLY uploads/...
            $event->image = 'uploads/events/' . $filename;
            $event->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Event updated successfully',
            'data' => $event
        ]);
    }

    // ------------------------ DELETE ------------------------
    public function destroy($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'status' => false,
                'message' => 'Event not found'
            ], 404);
        }

        $event->delete();

        return response()->json([
            'status' => true,
            'message' => 'Event deleted successfully'
        ]);
    }

    // ------------------------ COUNT ------------------------
    public function count()
    {
        return response()->json([
            'status' => true,
            'total_events' => Event::count()
        ]);
    }
}
