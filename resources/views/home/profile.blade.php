@extends('layouts.app5')

@section('content')
<div class="container">
    <h2>Manage My Profile</h2>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success mt-3">
            Profile updated successfully!
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-4">
        @csrf
        @method('patch')

        {{-- Name --}}
        <div class="form-group">
            <label>Name</label>
            <input class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        {{-- Email --}}
        <div class="form-group mt-2">
            <label>Email</label>
            <input type="email" class="form-control" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        {{-- Birth Date --}}
        <div class="form-group mt-2">
            <label>Birth Date</label>
            <input type="date" class="form-control" name="birth_date" value="{{ old('birth_date', $user->birth_date) }}">
        </div>

        {{-- Bio --}}
        <div class="form-group mt-2">
            <label>Bio</label>
            <textarea name="bio" class="form-control">{{ old('bio', $user->bio) }}</textarea>
        </div>

        {{-- Profile Picture --}}
        <div class="form-group mt-2">
            <label>Profile Picture</label><br>
            @if ($user->profile_picture)
                <img src="{{ asset($user->profile_picture) }}" alt="Profile Picture" class="mb-2 rounded" style="width: 100px; height: 100px; object-fit: cover;">
            @endif
            <input type="file" name="profile_picture" class="form-control-file">
        </div>

        <button class="btn btn-primary mt-3">Save Changes</button>
    </form>
</div>
@endsection