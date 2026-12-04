@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Students</h1>

<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">
    Create Student
</a>

<div class="mb-3">
    <input
        type="search"
        id="student-search"
        class="form-control"
        placeholder="Search students..."
    >
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="student-table-body">
        {{-- Students will be loaded using Fetch API --}}
    </tbody>
</table>

<div id="student-pagination" class="d-flex align-items-center gap-3">
    <button type="button" id="student-previous" class="btn btn-secondary btn-sm" disabled>
        Previous
    </button>

    <span id="student-page">Page 1</span>

    <button type="button" id="student-next" class="btn btn-secondary btn-sm">
        Next
    </button>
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
            '<tr><td colspan="5" class="text-danger">Could not load students. Please try again.</td></tr>';
    }
}

function renderStudents(data) {
    const tbody = document.querySelector('#student-table-body');

    if (data.students.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5">No students found.</td></tr>';
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    let studentTableRows = '';

    data.students.forEach(student => {
        studentTableRows += `
            <tr>
                <td>${student.id}</td>
                <td>${escapeHtml(student.name)}</td>
                <td>${escapeHtml(student.email)}</td>
                <td>${escapeHtml(student.phone)}</td>
                <td>
                    <a href="/students/${student.id}">View</a>
                    <a href="/students/${student.id}/edit">Edit</a>
                    <form action="/students/${student.id}" method="POST" style="display:inline;"
                          onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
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
