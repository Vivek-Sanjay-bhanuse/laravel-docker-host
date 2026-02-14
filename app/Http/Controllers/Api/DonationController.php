<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use App\Models\Notification;

class DonationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|email",
            "phone" => "nullable|string|max:20",
            "amount" => "required|numeric|min:1",
            "receipt" => "nullable|image|mimes:jpg,jpeg,png,webp|max:2048",
        ]);

        // Auto date
        $validated["date"] = now()->toDateString();

        // Create donation (without receipt path first)
        $donation = Donation::create([
            "name" => $validated["name"],
            "email" => $validated["email"],
            "phone" => $validated["phone"] ?? null,
            "amount" => $validated["amount"],
            "date" => $validated["date"],
        ]);

        // Upload receipt image (optional)
        if ($request->hasFile("receipt")) {
            $image = $request->file("receipt");
            $filename = time() . "_" . $image->getClientOriginalName();
            $image->move(public_path("uploads/donations"), $filename);

            $donation->receipt_path = "uploads/donations/" . $filename;
            $donation->save();
        }

        Notification::create([
            'heading' => 'New Donation Received',
            'message' => $donation->name . ' donated ₹' . $donation->amount,
            'type' => 'donation',
        ]);

        return response()->json([
            "status" => true,
            "message" => "Donation recorded successfully",
            "data" => $donation
        ], 201);
    }

    public function index()
    {
        return response()->json([
            "status" => true,
            "data" => Donation::orderBy("created_at", "desc")->get()
        ]);
    }
}
