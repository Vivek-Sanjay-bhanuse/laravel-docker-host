<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    // ---------------- CREATE ----------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'date'    => 'required|date',
            'author'  => 'required|string|max:255',
            'content' => 'required|string|max:2000',  // 200 words approx
            'image'   => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Create without image first
        $news = News::create([
            'title'   => $validated['title'],
            'date'    => $validated['date'],
            'author'  => $validated['author'],
            'content' => $validated['content'],
        ]);

        // Image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time().'_'.$image->getClientOriginalName();

            $image->move(public_path('uploads/news'), $filename);

            $news->image = 'uploads/news/'.$filename;
            $news->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'News created successfully',
            'data' => $news
        ], 201);
    }

    // ---------------- GET ALL ----------------
    public function index()
    {
        $news = News::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $news
        ]);
    }

    // ---------------- UPDATE ----------------
    public function update(Request $request, $id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'status' => false,
                'message' => 'News not found'
            ], 404);
        }

        $validated = $request->validate([
            'title'   => 'sometimes|string|max:255',
            'date'    => 'sometimes|date',
            'author'  => 'sometimes|string|max:255',
            'content' => 'sometimes|string|max:2000',
            'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $news->update($validated);

        if ($request->hasFile('image')) {

            $image = $request->file('image');
            $filename = time().'_'.$image->getClientOriginalName();

            $image->move(public_path('uploads/news'), $filename);

            $news->image = 'uploads/news/'.$filename;
            $news->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'News updated successfully',
            'data' => $news
        ]);
    }

    // ---------------- DELETE ----------------
    public function destroy($id)
    {
        $news = News::find($id);

        if (!$news) {
            return response()->json([
                'status' => false,
                'message' => 'News not found'
            ], 404);
        }

        $news->delete();

        return response()->json([
            'status' => true,
            'message' => 'News deleted successfully'
        ]);
    }
}
