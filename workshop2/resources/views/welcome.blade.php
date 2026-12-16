@extends('layouts.app')

@section('title', 'Welcome')

@section('content')

<div class="rounded-lg border border-gray-200 bg-white p-6 text-center shadow-sm sm:p-10">

    <h1 class="text-3xl font-bold text-gray-900">Training Institute</h1>
    <p class="mt-2 text-gray-600">Manage courses and students.</p>

    <div class="mt-6 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:items-center">
        @guest
            <a href="{{ route('login') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Log In</a>
            <a href="{{ route('register') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 sm:w-auto">Register</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Courses</a>
            <a href="{{ route('students.index') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 sm:w-auto">Students</a>
        @endauth
    </div>

</div>

@endsection