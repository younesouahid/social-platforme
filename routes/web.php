<?php

use App\Models\Friendship;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\FriendsController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/addfriends', [FriendsController::class, 'index'])->name('friends');

    Route::get('/requestfriends', [FriendsController::class, 'index2'])->name('friendsrequest');

    Route::get('/messages/{user}', [MessageController::class, 'chat'])->name('messages.chat');

    Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');
});

Route::post('/posts/{post}/like', [LikeController::class, 'toggle'])->middleware('auth')->name('posts.like');
Route::post('/comments', [\App\Http\Controllers\CommentController::class, 'store'])->name('comments.store');
Route::post('/friends/send-request/{receiver_id}', [FriendshipController::class, 'sendRequest'])->name('friends.send');
Route::post('/friendships/{id}/accept', [FriendshipController::class, 'accept'])->name('friendships.accept');
Route::post('/friendships/{id}/reject', [FriendshipController::class, 'reject'])->name('friendships.reject');
Route::post('/messages/send', [MessageController::class, 'send'])->name('messages.send');
Route::post('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
Route::delete('/friends/{id}', [FriendshipController::class, 'remove'])->name('friends.delete');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post('/posts', [PostController::class, 'store'])
    ->middleware(AuthMiddleware::class)
    ->name('post.store');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
