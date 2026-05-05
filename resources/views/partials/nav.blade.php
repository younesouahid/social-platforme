<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top px-3">
  <div class="container-fluid">

    {{-- Brand --}}
    <a class="navbar-brand" href="{{ route('home') }}">
      <img src="{{ asset('storage/media/logo.png') }}" alt="Logo" style="height: 40px;">
    </a>

    {{-- Toggler --}}
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    {{-- Navbar Links --}}
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <!-- Home -->
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">Home</a>
        </li>

        <!-- My Information -->
        <li class="nav-item">
          <a class="nav-link" href="{{ route('profile.show', Auth::id()) }}">My Information</a>
        </li>

        <!-- Friends Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="friendsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Friends
          </a>
          <ul class="dropdown-menu" aria-labelledby="friendsDropdown">
            <li><a class="dropdown-item" href="{{ route('friends') }}">Add Friends</a></li>
            <li><a class="dropdown-item" href="{{ route('friendsrequest') }}">Requested Friends</a></li>
          </ul>
        </li>
      </ul>

      {{-- Right side: avatar dropdown --}}
      @auth
      <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
           id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="{{ Auth::user()->profile_picture ? asset(Auth::user()->profile_picture) : asset('images/default-avatar.png') }}"
               alt="Profile"
               class="rounded-circle"
               style="width: 40px; height: 40px; object-fit: cover;">
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
          <li>
            <a class="dropdown-item" href="{{ route('profile.edit') }}">Edit Profile</a>
          </li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item text-danger">Log Out</button>
            </form>
          </li>
        </ul>
      </div>
      @endauth

      @guest
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="#">Login</a>
        </li>
      </ul>
      @endguest
    </div>
  </div>
</nav>