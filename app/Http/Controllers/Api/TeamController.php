<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    // ---------------- CREATE TEAM ----------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'speciality' => 'required|string|max:255',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $team = Team::create([
            'name'       => $validated['name'],
            'speciality' => $validated['speciality'],
        ]);

        // Save Image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/team'), $filename);

            $team->image = 'uploads/team/'.$filename;
            $team->save();
        }

        return response()->json([
            'status'  => true,
            'message' => 'Team member added successfully',
            'data'    => $team
        ], 201);
    }

    // ---------------- GET ALL TEAM MEMBERS ----------------
    public function index()
    {
        $teams = Team::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $teams
        ]);
    }

    // ---------------- UPDATE TEAM ----------------
    public function update(Request $request)
    {
        $id = $request->get("id");
        $team = Team::find($id);

        if (!$team) {
            return response()->json([
                'status'  => false,
                'message' => 'Team member not found'
            ], 404);
        }

        $validated = $request->validate([
            'name'       => 'sometimes|string|max:255',
            'speciality' => 'sometimes|string|max:255',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $team->update($validated);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'_'.$file->getClientOriginalName();

            $file->move(public_path('uploads/team'), $filename);

            $team->image = 'uploads/team/'.$filename;
            $team->save();
        }

        return response()->json([
            'status'  => true,
            'message' => 'Team updated successfully',
            'data'    => $team
        ]);
    }

    // ---------------- DELETE TEAM ----------------
    public function destroy($id)
    {
        $team = Team::find($id);

        if (!$team) {
            return response()->json([
                'status'  => false,
                'message' => 'Team member not found'
            ], 404);
        }

        $team->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Team member deleted successfully'
        ]);
    }


}
