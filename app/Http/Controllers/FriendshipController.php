<?php

namespace App\Http\Controllers;

use App\Models\Friendship;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FriendshipController extends Controller
{
    public function sendRequest($receiver_id)
    {
        $exists = Friendship::where(function ($q) use ($receiver_id) {
            $q->where('sender_id', Auth::id())
                ->where('receiver_id', $receiver_id);
        })->orWhere(function ($q) use ($receiver_id) {
            $q->where('sender_id', $receiver_id)
                ->where('receiver_id', Auth::id());
        })->exists();

        if ($exists) {
            return back()->with('error', 'Friend request already sent or you are already friends.');
        }

        // Create the friend request
        Friendship::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $receiver_id,
            'status' => 'pending',
        ]);


        Notification::create([
            'user_id' => $receiver_id,
            'type' => 'friend_request',
            'content' => Auth::user()->name . ' sent you a friend request.',
            'is_read' => false,
        ]);

        return back()->with('success', 'Friend request sent!');
    }

    public function accept($id)
    {
        $friendship = Friendship::findOrFail($id);

        if ($friendship->receiver_id === Auth::id()) {
            $friendship->status = 'accepted';
            $friendship->save();

            // Notify the sender that their request was accepted
            Notification::create([
                'user_id' => $friendship->sender_id, // Notify the sender
                'type' => 'friend_accept',
                'content' => Auth::user()->name . ' accepted your friend request.',
                'is_read' => false,
            ]);
        }

        return back();
    }

    public function reject($id)
    {
        $friendship = Friendship::findOrFail($id);
        if ($friendship->receiver_id === Auth::id()) {
            $friendship->status = 'refused';
            $friendship->save();
        }
        return back();
    }

    public function remove($id)
    {
        $friendship = Friendship::where(function ($query) use ($id) {
            $query->where('sender_id', Auth::id())->where('receiver_id', $id);
        })->orWhere(function ($query) use ($id) {
            $query->where('sender_id', $id)->where('receiver_id', Auth::id());
        })->first();

        if ($friendship) {
            $friendship->delete();
            return redirect()->route('home')->with('success', 'Friend removed.');
        }

        return redirect()->route('home')->with('error', 'Friendship not found.');
    }
}
