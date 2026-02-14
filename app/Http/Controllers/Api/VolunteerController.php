<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Volunteer;
use App\Models\Notification;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    // ---------------- CREATE ----------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'gender' => 'required|string',
            'experience' => 'nullable|string',
            'availability' => 'required|string',
            'join_date' => 'required|date',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|unique:volunteers,email',
            'skills' => 'required|string',
            'document' => 'nullable|image|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $volunteer = Volunteer::create($validated);
        Notification::create([
            'heading' => 'New Volunteer Registered',
            'message' => $volunteer->name . ' has joined as a volunteer.',
            'type' => 'volunteer',
        ]);
        // Save image
        if ($request->hasFile('document')) {

            $image = $request->file('document');
            $filename = time() . '_' . $image->getClientOriginalName();

            // Store to public/uploads/volunteers
            $image->move(public_path('uploads/volunteers'), $filename);

            // Save PATH only
            $volunteer->image = 'uploads/volunteers/' . $filename;
            $volunteer->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Volunteer registered successfully',
            'data' => $volunteer
        ], 201);
    }

    // ---------------- GET ALL ----------------
    public function index()
    {
        $volunteers = Volunteer::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $volunteers
        ]);
    }

    // ---------------- UPDATE ----------------
    public function update(Request $request, $id)
    {
        $volunteer = Volunteer::find($id);

        if (!$volunteer) {
            return response()->json([
                'status' => false,
                'message' => 'Volunteer not found'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'age' => 'sometimes|integer',
            'gender' => 'sometimes|string',
            'experience' => 'nullable|string',
            'availability' => 'sometimes|string',
            'join_date' => 'sometimes|date',
            'mobile' => 'sometimes|string|max:20',
            'email' => 'sometimes|email|unique:volunteers,email,' . $id,
            'skills' => 'sometimes|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $volunteer->update($validated);

        // Handle new image upload
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();

            $image->move(public_path('uploads/volunteers'), $filename);

            $volunteer->image = 'uploads/volunteers/' . $filename;
            $volunteer->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Volunteer updated successfully',
            'data' => $volunteer
        ]);
    }

    // ---------------- DELETE ----------------
    public function destroy($id)
    {
        $volunteer = Volunteer::find($id);

        if (!$volunteer) {
            return response()->json([
                'status' => false,
                'message' => 'Volunteer not found'
            ], 404);
        }

        $volunteer->delete();

        return response()->json([
            'status' => true,
            'message' => 'Volunteer deleted successfully'
        ]);
    }

    // ---------------- COUNT ----------------
    public function count()
    {
        return response()->json([
            'status' => true,
            'total_volunteers' => Volunteer::count()
        ]);
    }
}
