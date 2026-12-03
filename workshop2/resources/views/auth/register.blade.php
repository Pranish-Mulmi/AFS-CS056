@extends('layouts.app')

@section('title', 'Register')

@section('content')

<h1>Register</h1>

{{-- No role field: the role is always set by the application, never by the browser --}}
<form method="POST" action="{{ route('register.submit') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label" for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control">
        @error('name')
            <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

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

    <div class="mb-3">
        <label class="form-label" for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Register</button>
</form>

<p class="mt-3">
    Already have an account?
    <a href="{{ route('login') }}">Login here</a>
</p>

@endsection
