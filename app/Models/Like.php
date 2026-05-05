<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $fillable = [
        'user_id',
        'post_id',
    ];

    // L'utilisateur qui a aimé le post
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Le post concerné
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
