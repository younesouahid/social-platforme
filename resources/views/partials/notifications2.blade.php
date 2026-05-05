<h5>Notifications</h5>
<div class="card">
  <ul class="list-group list-group-flush">
    @forelse($notifications2 as $notification)
      @if(Auth::id() == $notification->user->id)
      <li class="list-group-item d-flex justify-content-between align-items-center">
        {{ $notification->content }}
        @if(!$notification->is_read)
          <span class="badge bg-primary">New</span>
        @endif
      </li>
      @endif
    @empty
      <li class="list-group-item">You have no notifications.</li>
    @endforelse
  </ul>
</div>