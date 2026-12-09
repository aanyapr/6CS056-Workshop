<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    // Display courses belonging to the logged-in user.
    // Admins can see all courses.
    public function index(Request $request)
    {
        if ($request->user()->role === 'admin') {
            $courses = Course::all();
        } else {
            $courses = $request->user()->courses;
        }

        return view('course.list', ['courses' => $courses]);
    }

    // Search courses using Fetch API.
    public function search(Request $request)
    {
        // Get the search term.
        $search = $request->input('search', '');

        // Create the course query based on user role.
        if ($request->user()->role === 'admin') {
            $query = Course::query();
        } else {
            $query = $request->user()->courses();
        }

        // Search courses by name.
        $query->where('name', 'like', '%' . $search . '%');

        // Get matching courses.
        $courses = $query->latest()->get();

        // Return results as JSON.
        return response()->json($courses);
    }

    public function create()
    {
        return view('course.create');
    }

    // Create a course and automatically assign its owner.
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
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
                Rule::in(['Easy', 'Medium', 'Hard'])
            ],
            'is_active' => 'boolean',
        ];
    }
}
