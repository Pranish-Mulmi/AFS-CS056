@extends('layouts.app')

@section('title', 'Login')

@section('content')

<h1>Login</h1>

<form method="POST" action="{{ route('login.submit') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control">
        @error('email')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control">
        @error('password')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Log In</button>
</form>

<p class="mt-3">
    Don't have an account?
    <a href="{{ route('register') }}">Register here</a>
</p>

@endsection
