<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\AidDistribution;
use Illuminate\Http\Request;

class AidReceivedController extends Controller
{
    public function index(Request $request)
    {
        $records = AidDistribution::with(['distributor', 'barangay'])
            ->where('user_id', $request->user()->user_id)
            ->latest('date_distributed')
            ->paginate(20);

        return view('resident.aid-received.index', compact('records'));
    }
}
