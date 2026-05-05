@extends('layouts.app5')

@section('content')
<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body text-center p-5">

          <img src="{{ $user->profile_picture }}" 
               alt="{{ $user->name }}'s profile picture" 
               class="rounded-circle mb-3" 
               style="width: 120px; height: 120px; object-fit: cover;">

          <h2 class="card-title mb-1">{{ $user->name }}</h2>
          <p class="text-muted mb-2">{{ $user->email }}</p>

          @if ($user->bio)
            <p class="card-text mt-3">{{ $user->bio }}</p>
          @else
            <p class="text-muted fst-italic">No bio available.</p>
          @endif

          <!-- Remove Friend Button (trigger modal) -->
          @if(Auth::id() != $user->id)
          <button type="button" class="btn btn-outline-danger mt-3" data-bs-toggle="modal" data-bs-target="#confirmRemoveModal">
            ❌ Remove Friend
          </button>
          @endif
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Remove Friend Confirmation Modal -->
<div class="modal fade" id="confirmRemoveModal" tabindex="-1" aria-labelledby="confirmRemoveModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" action="{{ route('friends.delete', $user->id) }}">
        @csrf
        @method('DELETE')

        <div class="modal-header">
          <h5 class="modal-title" id="confirmRemoveModalLabel">Remove Friend</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          Are you sure you want to remove <strong>{{ $user->name }}</strong> from your friends list?
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Yes, Remove</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection