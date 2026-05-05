<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Friendship;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class FriendsController extends Controller
{
    public function index()
    {
        $users = User::all()->random(20);
        $friends = Friendship::with(['sender', 'receiver'])
            ->where('status', 'accepted')
            ->where(function ($query) {
                $query->where('sender_id', Auth::id())
                    ->orWhere('receiver_id', Auth::id());
            })
            ->get();
        $notifications = Notification::all();

        return view('friends.add', compact('friends', 'users', 'notifications'));
    }

    public function index2()
    {
        $friends = Friendship::where('receiver_id', Auth::id())
            ->where('status', 'pending')
            ->get();
        $requests = Friendship::with(['sender', 'receiver'])
            ->where('status', 'accepted')
            ->where(function ($query) {
                $query->where('sender_id', Auth::id())
                    ->orWhere('receiver_id', Auth::id());
            })
            ->get();
        $notifications2 = Notification::all();


        return view('friends.request', compact('friends', 'requests', 'notifications2'));
    }
}
