<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AidDistribution;
use App\Models\Appointment;
use App\Models\HealthProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StatisticsController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $user = $request->user();
        $barangayId = $this->barangayId($user);

        $appointmentStats = [
            'pending' => Appointment::where('healthworker_id', $user->user_id)->where('status', 'pending')->count(),
            'confirmed' => Appointment::where('healthworker_id', $user->user_id)->where('status', 'confirmed')->count(),
            'completed' => Appointment::where('healthworker_id', $user->user_id)->where('status', 'completed')->count(),
            'cancelled' => Appointment::where('healthworker_id', $user->user_id)->where('status', 'cancelled')->count(),
        ];

        $monthlyAppointments = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyAppointments[] = [
                'label' => $month->format('M Y'),
                'count' => Appointment::where('healthworker_id', $user->user_id)
                    ->whereYear('scheduled_date', $month->year)
                    ->whereMonth('scheduled_date', $month->month)
                    ->count(),
            ];
        }

        $monthlyAid = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthlyAid[] = [
                'label' => $month->format('M Y'),
                'count' => AidDistribution::where('distributed_by', $user->user_id)
                    ->whereYear('date_distributed', $month->year)
                    ->whereMonth('date_distributed', $month->month)
                    ->count(),
            ];
        }

        $summary = [
            'health_profiles' => HealthProfile::where('barangay_id', $barangayId)->count(),
            'aid_total' => AidDistribution::where('distributed_by', $user->user_id)->count(),
            'appointments_total' => array_sum($appointmentStats),
        ];

        return view('healthworker.statistics.index', compact('appointmentStats', 'monthlyAppointments', 'monthlyAid', 'summary'));
    }
}
