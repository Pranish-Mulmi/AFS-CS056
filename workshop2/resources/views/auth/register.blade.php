<!-- <x-layouts.app title="Register">

    <h1>Register</h1>

    <form
        method="POST"
        action="{{ url('/register') }}"
    >
        @csrf

        <div>
            <label>Name</label>

            <input
                type="text"
                name="name"
            >
        </div>

        <div>
            <label>Email</label>

            <input
                type="email"
                name="email"
            >
        </div>

        <div>
            <label>Password</label>

            <input
                type="password"
                name="password"
            >
        </div>

        <div>
            <label>Confirm Password</label>

            <input
                type="password"
                name="password_confirmation"
            >
        </div>

        <button type="submit">
            Register
        </button>

    </form>

</x-layouts.app> -->
@extends('layouts.app')

@section('title', 'Register')

@section('content')

<h1>Register</h1>

<form method="POST" action="/register">

    @csrf

    <div class="mb-3">
        <label>Name</label>
        <input
            type="text"
            name="name"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input
            type="email"
            name="email"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input
            type="password"
            name="password"
            class="form-control"
        >
    </div>

    <div class="mb-3">
        <label>Confirm Password</label>
        <input
            type="password"
            name="password_confirmation"
            class="form-control"
        >
    </div>

    <button class="btn btn-primary">
        Register
    </button>

</form>

@endsection