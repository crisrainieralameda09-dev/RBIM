<?php

namespace App\Http\Controllers\HealthWorker;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = Announcement::with(['author', 'barangay']);
        $this->scopedQuery($query, $request->user());
        $announcements = $query->latest('posted_at')->paginate(15);

        return view('healthworker.announcements.index', compact('announcements'));
    }
}
