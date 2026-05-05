<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'content',
        'user_id',
        'media_url',
    ];
    // L'utilisateur qui a créé le post
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Les commentaires associés au post
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Les likes/dislikes associés au post
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function isLikedBy($user)
    {
        return $this->likes()->where('user_id', $user->id)->exists();
    }
}
