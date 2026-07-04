<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\HealthProfile;
use App\Models\PregnancyValidation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $user = $request->user();
        $barangayId = $this->barangayId($user);

        $appointmentsQuery = Appointment::where('healthworker_id', $user->user_id);
        $pregnancyQuery = PregnancyValidation::where('barangay_id', $barangayId);
        $profilesQuery = HealthProfile::query();
        $this->scopedQuery($profilesQuery, $user);

        $stats = [
            'appointments_pending' => (clone $appointmentsQuery)->where('status', 'pending')->count(),
            'appointments_confirmed' => (clone $appointmentsQuery)->where('status', 'confirmed')->count(),
            'appointments_today' => (clone $appointmentsQuery)->whereDate('scheduled_date', today())->count(),
            'pregnancy_pending' => (clone $pregnancyQuery)->where('status', 'pending')->count(),
            'health_profiles' => (clone $profilesQuery)->count(),
        ];

        $recentAppointments = (clone $appointmentsQuery)
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        $pendingPregnancy = (clone $pregnancyQuery)
            ->with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('healthworker.dashboard', compact('user', 'stats', 'recentAppointments', 'pendingPregnancy'));
    }
}
