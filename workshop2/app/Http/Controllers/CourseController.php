<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function search(Request $request)
    {
        // 1. Extract the search parameter
        $search = trim((string) $request->query('search', ''));

        // 2. Normal users only search their own courses, admins search all courses
        $user = $request->user();
        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        // 3. Name contains the search term
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // 4. Return the matching courses as JSON
        return response()->json($query->latest()->get());
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->rules()
        );

        $course = $request
            ->user()
            ->courses()
            ->create($validated);

        return redirect()
            ->route('courses.index')
            ->with(
                'success',
                "Course {$course->name} created successfully!"
            );
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update(
            $request->validate(
                $this->rules()
            )
        );

        return redirect()
            ->route('courses.show', $course)
            ->with(
                'success',
                'Course updated successfully!'
            );
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with(
                'success',
                'Course deleted successfully!'
            );
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => [
                'required',
                Rule::in([
                    'Easy',
                    'Medium',
                    'Hard',
                ]),
            ],
            'is_active' => 'boolean',
        ];
    }
}