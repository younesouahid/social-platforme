<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Friendship extends Model
{
    protected $fillable = ['sender_id', 'receiver_id', 'status'];
    // Utilisateur qui a envoyé la demande
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Utilisateur qui reçoit la demande
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
