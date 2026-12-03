
<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

@section('content')

<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">
    Create Course
</a>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fee</th>
            <th>Difficulty</th>
            <th>Active</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
    @forelse($courses as $course)
        <tr>
            <td>{{ $course->id }}</td>
            <td>{{ $course->name }}</td>
            <td>{{ $course->duration }} weeks</td>
            <td>{{ number_format($course->fee, 2) }}</td>
            <td>{{ $course->difficulty }}</td>
            <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
            <td>
                <a href="{{ route('courses.show', $course) }}">View</a>

                {{-- Only shown when the manage-course Gate allows it (owner or admin).
                     The Gate::authorize() calls in CourseController do the real protection. --}}
                @can('manage-course', $course)
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>

                    <x-delete-form :action="route('courses.destroy', $course)" />
                @endcan
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7">No courses found.</td>
        </tr>
    @endforelse
    </tbody>
</table>

@endsection
