@extends('layouts.app')

@section('title', 'Students')

@section('content')

<div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
        <p class="mt-1 text-sm text-gray-500">Browse, search and manage the students enrolled at the institute.</p>
    </div>

    <a href="{{ route('students.create') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
        Create Student
    </a>
</div>

<div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

    <div class="border-b border-gray-200 p-4">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>

        <input
            type="search"
            id="student-search"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
            placeholder="Search students..."
        >
    </div>

    <div class="overflow-x-auto">
    <table class="w-full min-w-[640px] text-left text-sm">
        <thead class="bg-gray-100 text-gray-600">
            <tr class="border-b border-gray-200">
                <th class="px-4 py-3 font-semibold whitespace-nowrap">ID</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Name</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Email</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Phone</th>
                <th class="px-4 py-3 font-semibold whitespace-nowrap">Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>
    </div>

    <div id="student-pagination" class="flex items-center gap-3 border-t border-gray-200 px-4 py-3">
        <button type="button" id="student-previous" disabled
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
            Previous
        </button>

        <span id="student-page" class="text-sm text-gray-600">Page 1</span>

        <button type="button" id="student-next"
                class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50">
            Next
        </button>
    </div>

</div>

<script>
// Pagination state
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;   // AbortController of the request in flight
let studentSearchTimeout;       // debounce timer

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

async function loadStudents(page = 1) {
    // Abort the previous request, then create a new controller
    if (studentController) {
        studentController.abort();
    }
    studentController = new AbortController();

    // Current search value
    const search = document.querySelector('#student-search').value.trim();

    // URL: /students/data?search=...&page=...
    const params = new URLSearchParams({ search, page });
    const url = `{{ route('students.data') }}?${params}`;

    try {
        const response = await fetch(url, {
            headers: { 'Accept': 'application/json' },
            signal: studentController.signal,
        });

        // fetch() does not throw on 4xx/5xx, so check the status ourselves
        if (!response.ok) {
            throw new Error(`Server responded with status ${response.status}`);
        }

        const data = await response.json();

        // Render the rows
        renderStudents(data);

        // Update the pagination state and controls
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        // A cancelled request is expected, not an error
        if (error.name === 'AbortError') {
            return;
        }

        document.querySelector('#student-table-body').innerHTML =
            '<tr><td colspan="5" class="px-4 py-6 text-center text-red-600">Could not load students. Please try again.</td></tr>';
    }
}

function renderStudents(data) {
    const tbody = document.querySelector('#student-table-body');

    if (data.students.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    let studentTableRows = '';

    data.students.forEach(student => {
        studentTableRows += `
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-4 py-3 whitespace-nowrap">${student.id}</td>
                <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">${escapeHtml(student.name)}</td>
                <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    <div class="flex items-center gap-3">
                        <a href="/students/${student.id}" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">View</a>
                        <a href="/students/${student.id}/edit" class="font-medium text-blue-600 hover:text-blue-700 hover:underline">Edit</a>
                        <form action="/students/${student.id}" method="POST" class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = studentTableRows;
}

function updateStudentPagination(currentStudentPage, lastStudentPage) {
    const previousButton = document.querySelector('#student-previous');
    const nextButton = document.querySelector('#student-next');
    const pageLabel = document.querySelector('#student-page');

    // Disable Previous on the first page
    previousButton.disabled = currentStudentPage === 1;

    // Disable Next on the last page
    nextButton.disabled = currentStudentPage === lastStudentPage;

    // Display the current page
    pageLabel.textContent = `Page ${currentStudentPage}`;
}

// Load the first page when the page opens
document.addEventListener('DOMContentLoaded', function () {
    loadStudents(1);
});

// Next button
document.querySelector('#student-next').addEventListener('click', function () {
    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }
});

// Previous button
document.querySelector('#student-previous').addEventListener('click', function () {
    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }
});

// Debounced search: always starts again from page 1
document.querySelector('#student-search').addEventListener('input', function () {
    clearTimeout(studentSearchTimeout);

    studentSearchTimeout = setTimeout(() => {
        loadStudents(1);
    }, 300);
});
</script>

@endsection