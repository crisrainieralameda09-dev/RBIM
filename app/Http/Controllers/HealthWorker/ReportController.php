<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AidDistribution;
use App\Models\Appointment;
use App\Models\HealthProfile;
use App\Models\PregnancyValidation;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $user = $request->user();
        $barangayId = $this->barangayId($user);

        $stats = [
            'appointments_total' => Appointment::where('healthworker_id', $user->user_id)->count(),
            'appointments_completed' => Appointment::where('healthworker_id', $user->user_id)->where('status', 'completed')->count(),
            'aid_distributed' => AidDistribution::where('distributed_by', $user->user_id)->count(),
            'health_profiles' => HealthProfile::where('barangay_id', $barangayId)->count(),
            'pregnancy_validated' => PregnancyValidation::where('barangay_id', $barangayId)->where('status', 'approved')->count(),
        ];

        return view('healthworker.reports.index', compact('stats'));
    }
}
