@extends('layouts.app5')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="container mt-5 d-flex justify-content-center">
    <div class="w-100" style="max-width: 600px;">
        <h2 class="mb-4 text-center">Edit Profile</h2>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success">
                Profile updated successfully!
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Profile Information</h5>
                <small class="text-muted">Update your account's profile information.</small>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('patch')

                    {{-- Name --}}
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name"
                               value="{{ old('name', $user->name) }}" required autofocus>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="form-group mt-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email" id="email"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Birth Date --}}
                    <div class="form-group mt-3">
                        <label for="birth_date">Birth Date</label>
                        <input type="date" class="form-control" name="birth_date" id="birth_date"
                               value="{{ old('birth_date', $user->birth_date) }}">
                        @error('birth_date')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Bio --}}
                    <div class="form-group mt-3">
                        <label for="bio">Bio</label>
                        <textarea class="form-control" name="bio" id="bio" rows="3">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Profile Picture --}}
                    <div class="form-group mt-3">
                        <label for="profile_picture">Profile Picture</label><br>
                        @if ($user->profile_picture)
                            <img src="{{ asset($user->profile_picture) }}" class="img-thumbnail mb-2" style="width: 100px; height: 100px; object-fit: cover;">
                        @endif
                        <input type="file" class="form-control-file" name="profile_picture" id="profile_picture">
                        @error('profile_picture')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Divider --}}
                    <hr class="my-4">

                    {{-- Change Password Section --}}
                    <h5>Change Password <small class="text-muted">(optional)</small></h5>

                    {{-- Current Password --}}
                    <div class="form-group mt-3">
                        <label for="current_password">Current Password</label>
                        <input type="password" class="form-control" name="current_password" id="current_password" placeholder="Enter current password">
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- New Password --}}
                    <div class="form-group mt-3">
                        <label for="password">New Password</label>
                        <input type="password" class="form-control" name="password" id="password" placeholder="Enter new password">
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Confirm New Password --}}
                    <div class="form-group mt-3">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" placeholder="Confirm new password">
                    </div>

                    {{-- Submit --}}
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection