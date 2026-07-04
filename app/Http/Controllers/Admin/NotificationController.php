<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $query = AppNotification::with('user');
        $this->scopedQuery($query, $request->user());
        $notifications = $query->latest()->paginate(25);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:ac_users,user_id',
            'title' => 'nullable|string|max:255',
            'message' => 'required|string',
            'type' => 'nullable|string|max:50',
            'link' => 'nullable|string|max:255',
        ]);

        AppNotification::create([
            ...$data,
            'barangay_id' => $this->barangayId($request->user()),
            'type' => $data['type'] ?? 'info',
        ]);

        return back()->with('success', 'Notification sent.');
    }
}
