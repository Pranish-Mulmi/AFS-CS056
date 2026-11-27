@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<h1>Edit Course</h1>

<form
    action="{{ route('courses.update', $course) }}"
    method="POST"
>

    @csrf

    @method('PUT')

    @include('course._form')

    <button
        type="submit"
        class="btn btn-primary"
    >
        Update Course
    </button>

    <a
        href="{{ route('courses.show', $course) }}"
        class="btn btn-secondary"
    >
        Cancel
    </a>

</form>

@endsection