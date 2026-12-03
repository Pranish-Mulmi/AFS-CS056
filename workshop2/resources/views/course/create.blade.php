<x-layouts.app title="Create Course">
    <h1>Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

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
