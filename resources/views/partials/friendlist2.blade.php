<h5>Friends</h5>
<div class="card">
  <ul class="list-group list-group-flush">
    @foreach($requests as $request)
      @php
        // Determine the other user in the requestship
        $user = $request->sender_id == Auth::id() ? $request->receiver : $request->sender;
      @endphp

      <li class="list-group-item d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
          <!-- Wrap image and name in a profile link -->
          <a href="{{ route('profile.show', $user->id) }}" class="d-flex align-items-center text-decoration-none text-dark">
            <img src="{{ $user->profile_picture }}" alt="Profile" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
            <span>{{ $user->name }}</span>
          </a>
        </div>

        <!-- Message button -->
        <a href="{{ route('messages.chat', $user->id) }}" class="btn btn-sm btn-outline-primary">
          ✉️ Message
        </a>
      </li>
    @endforeach
  </ul>
</div>