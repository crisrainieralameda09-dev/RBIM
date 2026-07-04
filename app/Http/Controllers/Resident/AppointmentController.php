<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Appointment;
use App\Models\AppointmentSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $barangayId = $user->barangay_id;

        $appointments = Appointment::with(['healthworker', 'slot'])
            ->where('user_id', $user->user_id)
            ->latest()
            ->paginate(15);

        $slots = AppointmentSlot::with('healthworker')
            ->where('barangay_id', $barangayId)
            ->where('is_active', true)
            ->where('slot_date', '>=', now()->toDateString())
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get()
            ->filter(function ($slot) {
                return $slot->appointments()->whereNotIn('status', ['cancelled', 'no_show'])->count() < $slot->max_bookings;
            });

        return view('resident.appointments.index', compact('appointments', 'slots'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'slot_id' => 'required|exists:appointment_slots,slot_id',
            'appointment_type' => 'required|string|max:50',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        $slot = AppointmentSlot::where('slot_id', $data['slot_id'])
            ->where('barangay_id', $user->barangay_id)
            ->where('is_active', true)
            ->where('slot_date', '>=', now()->toDateString())
            ->firstOrFail();

        $bookings = $slot->appointments()->whereNotIn('status', ['cancelled', 'no_show'])->count();
        if ($bookings >= $slot->max_bookings) {
            return back()->withErrors(['slot_id' => 'This slot is no longer available.']);
        }

        $conflict = Appointment::where('user_id', $user->user_id)
            ->whereDate('scheduled_date', $slot->slot_date)
            ->whereNotIn('status', ['cancelled', 'no_show'])
            ->exists();

        if ($conflict) {
            return back()->withErrors(['slot_id' => 'You already have an appointment on '.$slot->slot_date->format('M d, Y').'.']);
        }

        $reference = 'APT-'.now()->format('Y').'-'.strtoupper(Str::random(6));

        Appointment::create([
            'barangay_id' => $user->barangay_id,
            'user_id' => $user->user_id,
            'slot_id' => $slot->slot_id,
            'healthworker_id' => $slot->healthworker_id,
            'appointment_type' => $data['appointment_type'],
            'scheduled_date' => $slot->slot_date,
            'scheduled_time' => $slot->start_time,
            'status' => 'pending',
            'reference_number' => $reference,
            'contact_number' => $data['contact_number'] ?? $user->phone_number,
            'email' => $data['email'] ?? $user->email,
            'notes' => $data['notes'] ?? null,
        ]);

        AppNotification::create([
            'user_id' => $slot->healthworker_id,
            'barangay_id' => $user->barangay_id,
            'type' => 'appointment_request',
            'title' => 'New Appointment Request',
            'message' => "New appointment request from {$user->name} on ".$slot->slot_date->format('M d, Y'),
            'link' => route('healthworker.appointments.index'),
        ]);

        return back()->with('success', "Appointment booked! Reference: {$reference}");
    }
}
