@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="card">
        <h1>Profile</h1>

        <p class="meta">
            <strong>Username:</strong> {{ $user->username }}<br>
            <strong>Role:</strong> {{ $user->role->name ?? 'No role' }}<br>
            <strong>Status:</strong> {{ $user->status }}
        </p>

        <hr>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" required>
            @error('username')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="current_password">Current password</label>
            <input id="current_password" type="password" name="current_password" autocomplete="current-password">
            @error('current_password')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">New password</label>
            <input id="password" type="password" name="password" autocomplete="new-password">
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">

            <button type="submit" class="primary">Save changes</button>
        </form>
    </div>
@endsection
