@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="card">
        <h1>Create account</h1>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus>
            @error('username')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>

            <button type="submit" class="primary">Register</button>
        </form>

        <p class="alt">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
    </div>
@endsection
