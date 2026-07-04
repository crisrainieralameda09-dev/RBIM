<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentSlot;
use App\Models\JobPosting;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $appointments = Appointment::with(['user', 'healthworker'])
            ->when(true, fn ($q) => $this->scopedQuery($q, $request->user()))
            ->latest()
            ->paginate(20);

        $slots = AppointmentSlot::with('healthworker')
            ->when(true, fn ($q) => $this->scopedQuery($q, $request->user()))
            ->where('slot_date', '>=', now()->toDateString())
            ->orderBy('slot_date')
            ->get();

        return view('admin.appointments.index', compact('appointments', 'slots'));
    }

    public function storeSlot(Request $request)
    {
        $data = $request->validate([
            'healthworker_id' => 'required|exists:ac_users,user_id',
            'slot_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'max_bookings' => 'nullable|integer|min:1',
            'appointment_type' => 'nullable|string|max:50',
        ]);

        AppointmentSlot::create([
            ...$data,
            'barangay_id' => $this->barangayId($request->user()),
            'max_bookings' => $data['max_bookings'] ?? 1,
            'is_active' => true,
        ]);

        return back()->with('success', 'Appointment slot created.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $data = $request->validate(['status' => 'required|in:pending,confirmed,completed,cancelled,no_show']);
        $appointment->update($data);

        return back()->with('success', 'Appointment updated.');
    }
}
