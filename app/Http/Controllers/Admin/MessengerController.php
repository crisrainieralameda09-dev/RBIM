<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ScopesToBarangay;
use App\Http\Controllers\Controller;
use App\Models\BarangayChatMessage;
use Illuminate\Http\Request;

class MessengerController extends Controller
{
    use ScopesToBarangay;

    public function index(Request $request)
    {
        $barangayId = $this->barangayId($request->user());

        $messages = BarangayChatMessage::with('sender')
            ->where('barangay_id', $barangayId)
            ->latest()
            ->paginate(30);

        return view('admin.messenger.index', compact('messages', 'barangayId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
            'recipient_id' => 'nullable|exists:ac_users,user_id',
        ]);

        $user = $request->user();
        BarangayChatMessage::create([
            'barangay_id' => $this->barangayId($user),
            'sender_id' => $user->user_id,
            'recipient_id' => $data['recipient_id'] ?? null,
            'sender_role' => 'admin',
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Message sent.');
    }

    public function markRead(Request $request)
    {
        BarangayChatMessage::where('barangay_id', $this->barangayId($request->user()))
            ->where('sender_role', 'resident')
            ->update(['is_read' => true]);

        return back()->with('success', 'Messages marked as read.');
    }
}
