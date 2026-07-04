<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $user = $request->user();

        $query = Appointment::with(['user', 'slot'])
            ->where('healthworker_id', $user->user_id);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $appointments = $query->latest()->paginate(20);

        return view('healthworker.appointments.index', compact('appointments'));
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->healthworker_id === $request->user()->user_id, 403);

        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled,no_show',
        ]);

        $appointment->update($data);

        return back()->with('success', 'Appointment status updated.');
    }
}
