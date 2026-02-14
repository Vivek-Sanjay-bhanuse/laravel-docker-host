<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class GalleryController extends Controller
{
    // STORE (POST)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'    => 'required|string|max:255',
            'name'     => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        // create without image first
        $gallery = Gallery::create([
            'title'    => $data['title'],
            'name'     => $data['name'],
            'category' => $data['category'] ?? null,
        ]);

        // handle image upload to public/uploads/gallery
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $ext  = $file->getClientOriginalExtension();
            $safeName = time() . '_' . Str::random(8) . '.' . $ext;
            $dest = public_path('uploads/gallery');

            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }

            $file->move($dest, $safeName);

            // store relative path only
            $gallery->image = 'uploads/gallery/' . $safeName;
            $gallery->save();
        }

        return response()->json(['status' => true, 'message' => 'Gallery saved', 'data' => $gallery], 201);
    }

    // GET ALL (POST) - returns latest first
    public function get(Request $request)
    {
        $galleries = Gallery::latest()->get(); // newest first
        return response()->json(['status' => true, 'data' => $galleries]);
    }



    // UPDATE (POST) - route uses POST, id in URL
    public function update(Request $request)
    {
        $id = $request->get("id");
        $gallery = Gallery::find($id);
        if (!$gallery) {
            return response()->json(['status' => false, 'message' => 'Gallery not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'    => 'sometimes|string|max:255',
            'name'     => 'sometimes|string|max:255',
            'category' => 'nullable|string|max:255',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();

        // update text fields
        $gallery->update([
            'title'    => $data['title'] ?? $gallery->title,
            'name'     => $data['name'] ?? $gallery->name,
            'category' => array_key_exists('category', $data) ? $data['category'] : $gallery->category,
        ]);

        // replace image if provided
        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($gallery->image && file_exists(public_path($gallery->image))) {
                @unlink(public_path($gallery->image));
            }

            $file = $request->file('image');
            $ext  = $file->getClientOriginalExtension();
            $safeName = time() . '_' . Str::random(8) . '.' . $ext;
            $dest = public_path('uploads/gallery');

            if (!file_exists($dest)) {
                mkdir($dest, 0755, true);
            }

            $file->move($dest, $safeName);

            $gallery->image = 'uploads/gallery/' . $safeName;
            $gallery->save();
        }

        return response()->json(['status' => true, 'message' => 'Gallery updated', 'data' => $gallery]);
    }

    // DELETE (POST) - route uses POST, id in URL
    public function destroy($id)
    {
        $gallery = Gallery::find($id);
        if (!$gallery) {
            return response()->json(['status' => false, 'message' => 'Gallery not found'], 404);
        }

        if ($gallery->image && file_exists(public_path($gallery->image))) {
            @unlink(public_path($gallery->image));
        }

        $gallery->delete();

        return response()->json(['status' => true, 'message' => 'Gallery deleted']);
    }


}
