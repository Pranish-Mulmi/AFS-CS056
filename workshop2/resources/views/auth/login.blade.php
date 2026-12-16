@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="mx-auto w-full max-w-md">

    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

        <h1 class="mb-6 text-center text-2xl font-semibold text-gray-900">Login</h1>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <x-form-input name="email" label="Email" type="email" />
            <x-form-input name="password" label="Password" type="password" />

            <button type="submit" class="mt-2 inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 ">Log In</button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Register here</a>
        </p>

    </div>

</div>

@endsection