@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')

@section('content')
  <h1 class="mb-4">Add Friends</h1>

  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @foreach ($users as $user)
      @if ($user->id != Auth::id())
        <div class="col">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <div class="d-flex align-items-center gap-3">
                <img src="{{  $user->profile_picture }}" alt="Profile" class="rounded-circle" width="60" height="60">
                <div>
                  <h5 class="card-title mb-1">{{ $user->name }}</h5>
<p class="card-text small text-muted">{{ \Illuminate\Support\Str::limit($user->bio, 30) }}</p>                </div>
              </div>
            </div>
            <div class="card-footer text-end bg-white border-top-0">
              <form action="{{ route('friends.send', $user->id) }}" method="POST">
                   @csrf
                   <button type="submit" class="btn btn-outline-primary btn-sm">➕ Add Friend</button>
               </form>
            </div>
          </div>
        </div>
      @endif
    @endforeach
  </div>
@endsection