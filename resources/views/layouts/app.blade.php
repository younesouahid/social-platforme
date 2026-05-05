<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Laravel Site</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css">
  <style>
    body {
      margin: 0;
      padding: 0;
    }

    /* Flex layout for sticky footer */
    html, body {
      height: 100%;
    }

    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    main {
      flex: 1;
    }

    .sticky-sidebar {
      position: sticky;
      top: 72px;
      max-height: 100vh;
      overflow-y: auto;
    }

    .sticky-create {
      position: sticky;
      top: 55px; /* Same as navbar height */
      z-index: 100; /* Make sure it appears above cards */
      background-color: white;
      padding-top: 10px;
    }
    
  </style>
</head>
<body>

  {{-- Navbar --}}
  @include('partials.nav')

  {{-- Main content area --}}
  <main>
    <div class="container-fluid p-0 m-0">
      <div class="row gx-0">
        <!-- Friend List -->
        <div class="col-md-3 p-3 bg-light">
          <div class="sticky-sidebar">
            @include('partials.friendlist')
          </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-6 p-3">
          @yield('content')  {{-- This is where each page’s content goes --}}
        </div>

        <!-- Notifications -->
        <div class="col-md-3 p-3 bg-light">
          <div class="sticky-sidebar">
            @include('partials.notifications')
          </div>
        </div>
      </div>
    </div>
  </main>

  {{-- Footer --}}
  @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
  
</body>
</html>