<!-- <x-layouts.app title="Login">

    <h1>Login</h1>

    <form
        method="POST"
        action="{{ url('/login') }}"
    >
        @csrf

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

        <button type="submit">
            Login
        </button>

    </form>

</x-layouts.app> -->
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<h1>Login</h1>

<form
    method="POST"
    action="{{ url('/login') }}"
>

    @csrf

    <div class="mb-3">

        <label class="form-label">
            Email
        </label>

        <input
            type="email"
            name="email"
            class="form-control"
        >

    </div>

    <div class="mb-3">

        <label class="form-label">
            Password
        </label>

        <input
            type="password"
            name="password"
            class="form-control"
        >

    </div>

    <button
        type="submit"
        class="btn btn-primary"
    >
        Login
    </button>

</form>

@endsection