@extends('layouts.app3')
@php use Illuminate\Support\Str; @endphp

@section('content')
  <h1 class="mb-4">Friend Requests</h1>

  @forelse ($friends as $friend)
    @php
      $user = \App\Models\User::find($friend->sender_id);
    @endphp

    <div class="card mb-3 shadow-sm">
      <div class="card-body d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
          <img src="{{ $user->profile_picture }}" alt="Profile" class="rounded-circle" width="50" height="50">
          <div>
            <h5 class="mb-0">{{ $user->name }}</h5>
            <small class="text-muted">{{ Str::limit($user->bio, 50) }}</small>
          </div>
        </div>
        <div>
          <!-- Accept Form -->
          <form action="{{ route('friendships.accept', $friend->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success btn-sm">Accept</button>
          </form>

          <!-- Reject Form -->
          <form action="{{ route('friendships.reject', $friend->id) }}" method="POST" class="d-inline ms-2">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
          </form>
        </div>
      </div>
    </div>
  @empty
    <div class="alert alert-info">You have no friend requests.</div>
  @endforelse
@endsection