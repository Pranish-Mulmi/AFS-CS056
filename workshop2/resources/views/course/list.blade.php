@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
        <p class="mt-1 text-sm text-gray-500">Browse, search and manage the courses offered by the institute.</p>
    </div>

    <a href="{{ route('courses.create') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
        Create Course
    </a>
</div>

<div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

    <div class="border-b border-gray-200 p-4">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>

        <input
            type="search"
            id="course-search"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            placeholder="Search by course name..."
        >
    </div>

    <div class="overflow-x-auto">
    <table class="w-full min-w-[720px] text-left text-sm">
        <thead class="bg-gray-100 text-gray-600">
            <tr class="border-b border-gray-200">
                <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Duration</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Fee</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Difficulty</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Active</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
            </tr>
        </thead>

    <tbody id="course-results">
    @forelse($courses as $course)
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-3 whitespace-nowrap">{{ $course->id }}</td>
            <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">{{ $course->name }}</td>
            <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }} weeks</td>
            <td class="px-4 py-3 whitespace-nowrap">{{ number_format($course->fee, 2) }}</td>
            <td class="px-4 py-3 whitespace-nowrap">{{ $course->difficulty }}</td>
            <td class="px-4 py-3 whitespace-nowrap">{{ $course->is_active ? 'Yes' : 'No' }}</td>
            <td class="px-4 py-3 whitespace-nowrap">
                <div class="flex items-center gap-3">
                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">View</a>

                    @can('manage-course', $course)
                        <a href="{{ route('courses.edit', $course) }}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Edit</a>

                        <x-delete-form :action="route('courses.destroy', $course)" />
                    @endcan
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
        </tr>
    @endforelse
    </tbody>
    </table>
    </div>

</div>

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
            ? '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>'
            : courses.map(buildTableRow).join('');
    } catch (error) {
        // A cancelled request is expected, not an error
        if (error.name === 'AbortError') {
            return;
        }

        courseResults.innerHTML =
            '<tr><td colspan="7" class="px-4 py-6 text-center text-red-600">Could not load courses. Please try again.</td></tr>';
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
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-3 whitespace-nowrap">${course.id}</td>
            <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">${escapeHtml(course.name)}</td>
            <td class="px-4 py-3 whitespace-nowrap">${course.duration} weeks</td>
            <td class="px-4 py-3 whitespace-nowrap">${fee}</td>
            <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
            <td class="px-4 py-3 whitespace-nowrap">${course.is_active ? 'Yes' : 'No'}</td>
            <td class="px-4 py-3 whitespace-nowrap">
                <div class="flex items-center gap-3">
                    <a href="/courses/${course.id}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">View</a>
                    <a href="/courses/${course.id}/edit" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    `;
}
</script>

@endsection