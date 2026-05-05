<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle(Post $post)
    {
        $user = Auth::user();

        $like = $post->likes()->where('user_id', $user->id)->first();

        if ($like) {
            $like->delete(); // Unlike
        } else {
            $post->likes()->create(['user_id' => $user->id]); // Like

            // Don't notify the user if they liked their own post
            if ($post->user_id !== $user->id) {
                Notification::create([
                    'user_id' => $post->user_id, // Notify the post owner
                    'type' => 'like',
                    'content' => $user->name . ' liked your post',
                    'is_read' => false,
                ]);
            }
        }

        return back();
    }
}
