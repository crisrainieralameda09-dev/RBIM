<?php

namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\BarangayChatMessage;
use Illuminate\Http\Request;

class MessengerController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $barangayId = $user->barangay_id;

        $messages = BarangayChatMessage::with('sender')
            ->where('barangay_id', $barangayId)
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->user_id)
                    ->orWhere('recipient_id', $user->user_id)
                    ->orWhereNull('recipient_id');
            })
            ->latest()
            ->paginate(30);

        return view('resident.messenger.index', compact('messages', 'barangayId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $user = $request->user();

        BarangayChatMessage::create([
            'barangay_id' => $user->barangay_id,
            'sender_id' => $user->user_id,
            'recipient_id' => null,
            'sender_role' => 'resident',
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Message sent to barangay office.');
    }
}
