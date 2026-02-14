<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Initiative;
use Illuminate\Http\Request;

class InitiativeController extends Controller
{
    // ---------------- CREATE ----------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $initiative = Initiative::create($validated);

        // Image upload
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();

            // Save image to public/uploads/initiatives/
            $image->move(public_path('uploads/initiatives'), $filename);

            // Save only relative path in DB
            $initiative->image = 'uploads/initiatives/' . $filename;
            $initiative->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Initiative created successfully',
            'data' => $initiative
        ], 201);
    }

    // ---------------- GET ALL ----------------
    public function index()
    {
        $data = Initiative::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }


    // ---------------- UPDATE ----------------
    public function update(Request $request, $id)
    {
        $initiative = Initiative::find($id);

        if (!$initiative) {
            return response()->json([
                'status' => false,
                'message' => 'Initiative not found'
            ], 404);
        }

        $validated = $request->validate([
            'title_name' => 'sometimes|string|max:255',
            'category' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $initiative->update($validated);

        // Replace old image if new uploaded
        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();

            $image->move(public_path('uploads/initiatives'), $filename);

            $initiative->image = 'uploads/initiatives/' . $filename;
            $initiative->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Initiative updated successfully',
            'data' => $initiative
        ]);
    }

    // ---------------- DELETE ----------------
    public function destroy($id)
    {
        $initiative = Initiative::find($id);

        if (!$initiative) {
            return response()->json([
                'status' => false,
                'message' => 'Initiative not found'
            ], 404);
        }

        $initiative->delete();

        return response()->json([
            'status' => true,
            'message' => 'Initiative deleted successfully'
        ]);
    }

}
