@extends('layouts.app')

@section('title', 'Create Course')

@section('content')

<h1>Create Course</h1>

<form
    action="{{ route('courses.store') }}"
    method="POST"
>

    @csrf

    @include('course._form')

    <button
        type="submit"
        class="btn btn-success"
    >
        Create Course
    </button>

    <a
        href="{{ route('courses.index') }}"
        class="btn btn-secondary"
    >
        Cancel
    </a>

</form>

@endsection