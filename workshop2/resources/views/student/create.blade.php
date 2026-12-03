@extends('layouts.app')

@section('title', 'Create Student')

@section('content')

<h1>Create Student</h1>

<form
    action="{{ route('students.store') }}"
    method="POST"
>

    @csrf

    @include('student._form')

    <button
        type="submit"
        class="btn btn-success"
    >
        Create Student
    </button>

    <a
        href="{{ route('students.index') }}"
        class="btn btn-secondary"
    >
        Cancel
    </a>

</form>

@endsection
