<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    // ---------------- CREATE ----------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'author' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',  // unlimited content
            'status' => 'nullable|boolean',
        ]);

        $validated['status'] = $request->has('status') ? $request->status : true;

        $blog = Blog::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Blog created successfully',
            'data' => $blog
        ], 201);
    }

    // ---------------- GET ALL ----------------
    public function index(Request $request)
    {
        $status = $request->query('status');

        $blogs = Blog::when(!is_null($status), function ($query) use ($status) {
            return $query->where('status', intval($status));  // fixed
        })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $blogs
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $blog = Blog::find($id);

        if (!$blog) {
            return response()->json([
                'status' => false,
                'message' => 'Blog not found'
            ], 404);
        }

        $request->validate([
            'status' => 'required|boolean'
        ]);

        $blog->status = $request->status;
        $blog->save();

        return response()->json([
            'status' => true,
            'message' => 'Status updated successfully',
            'data' => $blog
        ]);
    }


    // ---------------- UPDATE ----------------
    public function update(Request $request, $id)
    {
        $blog = Blog::find($id);

        if (!$blog) {
            return response()->json([
                'status' => false,
                'message' => 'Blog not found'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'date' => 'sometimes|date',
            'author' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'content' => 'sometimes|string',
        ]);

        $blog->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Blog updated successfully',
            'data' => $blog
        ]);
    }

    // ---------------- DELETE ----------------
    public function destroy($id)
    {
        $blog = Blog::find($id);

        if (!$blog) {
            return response()->json([
                'status' => false,
                'message' => 'Blog not found'
            ], 404);
        }

        $blog->delete();

        return response()->json([
            'status' => true,
            'message' => 'Blog deleted successfully'
        ]);
    }
}
