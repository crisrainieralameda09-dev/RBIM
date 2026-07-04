<?php

namespace App\Http\Controllers\Admin;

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

        return view('admin.announcements.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|string|max:50',
            'target_audience' => 'required|string|max:50',
            'expires_at' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
        ]);

        $user = $request->user();
        $path = $request->hasFile('image') ? $request->file('image')->store('announcements', 'public') : null;

        Announcement::create([
            'barangay_id' => $this->barangayId($user),
            'posted_by' => $user->user_id,
            'title' => $data['title'],
            'content' => $data['content'],
            'category' => $data['category'],
            'target_audience' => $data['target_audience'],
            'expires_at' => $data['expires_at'] ?? null,
            'image_path' => $path,
            'posted_at' => now(),
        ]);

        return back()->with('success', 'Announcement published.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Announcement removed.');
    }
}
