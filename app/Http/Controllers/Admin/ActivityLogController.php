<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = ActivityLog::query()->latest();
        $this->scopedQuery($query, $request->user(), 'barangay_id');
        $logs = $query->paginate(30);

        return view('admin.activity-logs.index', compact('logs'));
    }
}
