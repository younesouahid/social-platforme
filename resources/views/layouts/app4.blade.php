<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Laravel Site</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }

    body {
      display: flex;
      flex-direction: column;
    }

    .main-wrapper {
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
      top: 55px; /* Same as navbar height /
      z-index: 100; / Make sure it appears above cards */
      background-color: white;
      padding-top: 10px;
    }
    
  </style>
</head>
<body >

  @include('partials.nav')

  <div class="main-wrapper">
    <div class="container-fluid p-0 m-0">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6 p-3">
      @yield('content')
    </div>
  </div>
</div>
  </div>

  @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  window.onload = function () {
    const chatBox = document.querySelector('.chat-box');
    if (chatBox) {
      chatBox.scrollTop = chatBox.scrollHeight;
    }
  };
</script>

</body>
</html>