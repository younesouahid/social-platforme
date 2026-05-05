<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Middleware\AuthMiddleware;
use Illuminate\Support\Facades\Storage;



class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $posts = Post::with('user')->latest()->get(); // eager load user
        return view('home', compact('posts'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request, Post $post)
    {



        // Validate the request data
        $request->validate([
            'content' => 'required|string',
            'media_url' => 'nullable|file|max:10240', // max 10MB
        ]);

        $post->content = $request->input('content');
        $post->user_id = Auth::id();

        if ($request->hasFile('media_url')) {
            $post->media_url = $request->file('media_url')->store('media', 'public');
        }

        $post->save();

        return redirect()->route('home')->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Vérifie que l'utilisateur est bien le propriétaire du post
        if ($post->user_id !== Auth::id()) {
            abort(403); // Unauthorized
        }

        // Supprimer le média si existant
        if ($post->media_url) {
            Storage::delete('public/' . $post->media_url);
        }

        $post->delete();

        return back()->with('success', 'Post deleted successfully.');
    }
}
