<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\PregnancyValidation;
use App\Models\ResidentProfile;
use Illuminate\Http\Request;

class PregnancyValidationController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = PregnancyValidation::with(['user', 'barangay']);
        $this->scopedQuery($query, $request->user());

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $validations = $query->latest()->paginate(20);

        $barangayId = $this->barangayId($request->user());
        $stats = [
            'pending' => PregnancyValidation::where('barangay_id', $barangayId)->where('status', 'pending')->count(),
            'approved' => PregnancyValidation::where('barangay_id', $barangayId)->where('status', 'approved')->count(),
            'rejected' => PregnancyValidation::where('barangay_id', $barangayId)->where('status', 'rejected')->count(),
        ];

        return view('healthworker.pregnancy-validations.index', compact('validations', 'stats'));
    }

    public function update(Request $request, PregnancyValidation $pregnancyValidation)
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string',
        ]);

        $pregnancyValidation->update([
            'status' => $data['status'],
            'notes' => $data['notes'] ?? $pregnancyValidation->notes,
            'validated_by' => $request->user()->user_id,
        ]);

        if ($data['status'] === 'approved' && $pregnancyValidation->user_id) {
            ResidentProfile::updateOrCreate(
                ['user_id' => $pregnancyValidation->user_id],
                [
                    'barangay_id' => $pregnancyValidation->barangay_id,
                    'is_pregnant' => true,
                    'last_menstrual_period' => $pregnancyValidation->last_menstrual_period,
                    'pregnancy_due_date' => $pregnancyValidation->expected_due_date,
                ]
            );
        }

        return back()->with('success', 'Pregnancy validation '.$data['status'].'.');
    }
}
