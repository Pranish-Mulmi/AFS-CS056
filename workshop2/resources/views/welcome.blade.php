@extends('layouts.app')

@section('title', 'Welcome')

@section('content')

<h1>Training Institute</h1>
<p>Manage courses and students.</p>

@guest
    <a href="{{ route('login') }}" class="btn btn-primary">Log In</a>
    <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
@endguest

@auth
    <a href="{{ route('courses.index') }}" class="btn btn-primary">Courses</a>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Students</a>
@endauth

@endsection
