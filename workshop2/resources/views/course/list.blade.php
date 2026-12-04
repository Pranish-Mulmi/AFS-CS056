@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">
    Create Course
</a>

<div class="form-group mb-3">
    <label for="course-search">Search Courses</label>

    <input
        type="search"
        id="course-search"
        class="form-control"
        placeholder="Search by course name..."
    >
</div>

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

    <tbody id="course-results">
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

<script>
const searchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');

let searchTimeout;          // debounce timer
let courseController = null; // AbortController of the request currently in flight

// Stops text such as "<script>" from being treated as HTML
function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

async function searchCourses(search) {
    // Cancel the previous request, then create a new controller for this one
    if (courseController) {
        courseController.abort();
    }
    courseController = new AbortController();

    // Build the query string: ?search=...
    const params = new URLSearchParams({ search });

    try {
        const response = await fetch(`{{ route('courses.search') }}?${params}`, {
            headers: { 'Accept': 'application/json' },
            signal: courseController.signal,
        });

        // fetch() does not throw on 4xx/5xx, so check the status ourselves
        if (!response.ok) {
            throw new Error(`Server responded with status ${response.status}`);
        }

        const courses = await response.json();

        // Update the table
        courseResults.innerHTML = courses.length === 0
            ? '<tr><td colspan="7">No courses found.</td></tr>'
            : courses.map(buildTableRow).join('');
    } catch (error) {
        // A cancelled request is expected, not an error
        if (error.name === 'AbortError') {
            return;
        }

        courseResults.innerHTML =
            '<tr><td colspan="7" class="text-danger">Could not load courses. Please try again.</td></tr>';
    }
}

// Debounced: wait 300ms after the user stops typing before sending a request
searchInput.addEventListener('input', function () {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(() => {
        searchCourses(this.value.trim());
    }, 300);
});

function buildTableRow(course) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const fee = Number(course.fee).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });

    return `
        <tr>
            <td>${course.id}</td>
            <td>${escapeHtml(course.name)}</td>
            <td>${course.duration} weeks</td>
            <td>${fee}</td>
            <td>${escapeHtml(course.difficulty)}</td>
            <td>${course.is_active ? 'Yes' : 'No'}</td>
            <td>
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>
                <form action="/courses/${course.id}" method="POST" style="display:inline;"
                      onsubmit="return confirm('Are you sure you want to delete this record?')">
                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    `;
}
</script>

@endsection
