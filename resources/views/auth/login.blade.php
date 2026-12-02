@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="card">
        <h1>Sign in</h1>

        <form method="POST" action="{{ route('login') }}">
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

            <label class="checkbox">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Remember me
            </label>

            <button type="submit" class="primary">Sign in</button>
        </form>

        <p class="alt">No account yet? <a href="{{ route('register') }}">Register</a></p>
    </div>
@endsection
