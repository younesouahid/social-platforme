<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use App\Models\Friendship;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Show chat with a specific friend.
     */
    public function chat(User $user)
    {
        $messages = Message::where(function ($q) use ($user) {
            $q->where('sender_id', Auth::id())
                ->where('receiver_id', $user->id);
        })
            ->orWhere(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                    ->where('receiver_id', Auth::id());
            })
            ->orderBy('created_at')
            ->get();

        $friends = Friendship::with(['sender', 'receiver'])
            ->where('status', 'accepted')
            ->where(function ($query) {
                $query->where('sender_id', Auth::id())
                    ->orWhere('receiver_id', Auth::id());
            })
            ->get();

        return view('messages.chat', compact('user', 'messages', 'friends'));
    }

    /**
     * Send a new message and notify the receiver.
     */
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string|max:1000',
        ]);

        $sender = Auth::user();

        Message::create([
            'sender_id' => $sender->id,
            'receiver_id' => $request->receiver_id,
            'content' => $request->content,
        ]);

        // Don't notify yourself
        if ($request->receiver_id != $sender->id) {
            Notification::create([
                'user_id' => $request->receiver_id, // Receiver gets the notification
                'type' => 'message',
                'content' => $sender->name . ' sent you a message',
                'is_read' => false,
            ]);
        }

        return redirect()->route('messages.chat', $request->receiver_id);
    }
}
