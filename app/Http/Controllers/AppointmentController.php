<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Notification;
class AppointmentController extends Controller
{
    //
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email',
            'contact_no' => 'required|string|max:15',
            'alternate_contact_no' => 'nullable|string|max:15',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|string',
            'concerns' => 'nullable|string',
            'appointment_date' => 'required|date',
            'time_slot' => 'required|string',
        ]);

        $appointment = Appointment::create($validated);

        Notification::create([
            'heading' => 'New Appointment Booked',
            'message' => $appointment->first_name . ' ' . $appointment->last_name .
                ' booked an appointment on ' . $appointment->appointment_date .
                ' at ' . $appointment->time_slot,
            'type' => 'appointment',
            'is_read' => false
        ]);


        return response()->json([
            'status' => true,
            'message' => 'Appointment booked successfully.',
            'data' => $appointment
        ], 201);
    }


    public function index()
    {
        $appointments = Appointment::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data' => $appointments
        ]);
    }


}
