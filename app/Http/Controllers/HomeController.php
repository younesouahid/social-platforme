<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use App\Models\Friendship;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        $friends = Friendship::with(['sender', 'receiver'])
            ->where('status', 'accepted')
            ->where(function ($query) {
                $query->where('sender_id', Auth::id())
                    ->orWhere('receiver_id', Auth::id());
            })
            ->get();
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->get();


        return view('home.index', compact('posts', 'friends', 'notifications'));
    }
}
