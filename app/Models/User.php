<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'birth_date',
        'profile_picture',
        'bio',
        'role',
        'email_verified_at',
        'remember_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // RELATIONS

    // Posts écrits par l'utilisateur
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Commentaires écrits par l'utilisateur
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Likes faits par l'utilisateur
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // Messages envoyés par l'utilisateur
    public function messagesSent()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // Messages reçus par l'utilisateur
    public function messagesReceived()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    // Notifications de l'utilisateur
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Demandes d'amitié envoyées par l'utilisateur
    public function sentFriendRequests()
    {
        return $this->hasMany(Friendship::class, 'sender_id');
    }

    // Demandes d'amitié reçues par l'utilisateur
    public function receivedFriendRequests()
    {
        return $this->hasMany(Friendship::class, 'receiver_id');
    }

    // Liste des amis (relations acceptées)
    public function friends()
    {
        return $this->belongsToMany(
            User::class,
            'friendships',
            'sender_id',
            'receiver_id'
        )->wherePivot('status', 'accepted')
            ->withTimestamps();
    }
}
