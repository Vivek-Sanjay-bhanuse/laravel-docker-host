<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Volunteer;
use App\Models\Gallery;
use App\Models\Donation;
use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function overview()
    {
        $todayEvents = Event::whereDate('date', Carbon::today())->get();

        foreach ($todayEvents as $event) {

            // Prevent duplicate reminder notifications for the same event today
            $exists = Notification::where('type', 'event_reminder')
                ->where('heading', 'Event Reminder')
                ->whereDate('created_at', Carbon::today())
                ->where('message', "Today: {$event->title}\nAt: {$event->location}")
                ->exists();

            if (!$exists) {
                Notification::create([
                    'heading' => 'Event Reminder',
                    'message' => "Today: {$event->title}\nAt: {$event->location}",
                    'type' => 'event_reminder',
                    'is_read' => false,
                ]);
            }
        }



        // ===========================
        // MAIN STATS
        // ===========================
        $totalDonations = Donation::sum('amount');
        $activeVolunteers = Volunteer::count();
        $upcomingEvents = Event::count();
        $galleryItems = Gallery::count();

        // ===========================
        // RECENT EVENTS
        // ===========================
        $recentEvents = Event::orderBy('date', 'asc')
            ->take(3)
            ->get(['title', 'location as value', 'date']);

        // Format date nicely
        $recentEvents = $recentEvents->map(function ($item) {
            return [
                "title" => $item->title,
                "value" => $item->value,
                "time" => date("M d, Y", strtotime($item->date)),
            ];
        });

        // ===========================
        // RECENT VOLUNTEERS
        // ===========================
        $recentVolunteers = Volunteer::orderBy('created_at', 'desc')
            ->take(3)
            ->get(['name', 'skills', 'gender', 'created_at']);

        $recentVolunteers = $recentVolunteers->map(function ($item) {
            return [
                "title" => $item->name,
                "gender" => $item->gender,
                "time" => $item->created_at->diffForHumans(),
            ];
        });

        $recentDonations = Donation::orderBy('created_at', 'desc')
            ->take(3)
            ->get(['name as title', 'amount', 'created_at'])
            ->map(function ($item) {
                return [
                    "title" => $item->title,
                    "value" => "₹" . number_format($item->amount, 2),
                    "time" => $item->created_at->diffForHumans(),
                ];
            });
        // ===========================
        // GRAPH DATA (STATIC)
        // ===========================
        // $donationGraph = [
        //     ["label" => "Jan", "value" => 12000],
        //     ["label" => "Feb", "value" => 19000],
        //     ["label" => "Mar", "value" => 15000],
        //     ["label" => "Apr", "value" => 25000],
        //     ["label" => "May", "value" => 22000],
        //     ["label" => "Jun", "value" => 30000],
        // ];

        // $volunteerGraph = [
        //     ["label" => "Jan", "value" => 45],
        //     ["label" => "Feb", "value" => 52],
        //     ["label" => "Mar", "value" => 48],
        //     ["label" => "Apr", "value" => 65],
        //     ["label" => "May", "value" => 70],
        //     ["label" => "Jun", "value" => 85],
        // ];

        return response()->json([
            "status" => true,

            "main_stats" => [
                "total_donations" => $totalDonations,
                "active_volunteers" => $activeVolunteers,
                "upcoming_events" => $upcomingEvents,
                "gallery_items" => $galleryItems,
            ],

            "recent_events" => $recentEvents,
            "recent_volunteers" => $recentVolunteers,
            "recent_donations" => $recentDonations,

            // "graphs" => [
            //     "donations" => $donationGraph,
            //     "volunteers" => $volunteerGraph,
            // ]
        ]);
    }
}
