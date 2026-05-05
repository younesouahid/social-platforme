<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="min-vh-100 d-flex align-items-center justify-content-center px-3">
    <div class="card shadow-lg w-100" style="max-width: 600px;">
      <div class="card-body p-4">

        <!-- Logo -->
        <div class="text-center mb-3">
          <img src="{{ asset('storage/media/logo.png') }}" alt="Logo" style="height: 60px;">
          <h2 class="mt-2 fw-bold">Create Your Account</h2>
        </div>

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="row g-3">
          @csrf

          <!-- Name -->
          <div class="col-12">
            <label for="name" class="form-label">Name</label>
            <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
            @error('name')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <!-- Email -->
          <div class="col-12">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            @error('email')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <!-- Birth Date -->
          <div class="col-12">
            <label for="birth_date" class="form-label">Birth Date</label>
            <input id="birth_date" type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}" required>
            @error('birth_date')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <!-- Profile Picture -->
          <div class="col-12">
            <label for="profile_picture" class="form-label">Profile Picture</label>
            <input id="profile_picture" type="file" name="profile_picture" class="form-control">
            @error('profile_picture')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <!-- Bio -->
          <div class="col-12">
            <label for="bio" class="form-label">Bio</label>
            <textarea id="bio" name="bio" rows="3" class="form-control">{{ old('bio') }}</textarea>
            @error('bio')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <!-- Password -->
          <div class="col-12">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password" class="form-control" required>
            @error('password')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <!-- Confirm Password -->
          <div class="col-12">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
            @error('password_confirmation')
              <div class="text-danger small">{{ $message }}</div>
            @enderror
          </div>

          <!-- Submit -->
          <div class="col-12 d-flex justify-content-between align-items-center mt-3">
            <a href="{{ route('login') }}" class="text-decoration-none text-muted small">Already registered?</a>
            <button type="submit" class="btn btn-primary px-4">Register</button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>