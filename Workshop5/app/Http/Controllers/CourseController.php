<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        return view('course.list', ['courses' => Course::all()]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        $course = $request->user()->courses()->create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        return view('course.detail', ['course' => $course]);
    }

    public function edit(Request $request, Course $course)
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Request $request, Course $course)
    {
        abort_unless($course->user_id === $request->user()->id, 403);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    // Course Search Method
        public function search(Request $request)
    {
    // Extract the search parameter
        $search = $request->input('search', '');

    // Get courses belonging to the logged-in user
        $courses = $request->user()->courses();

    // Search courses by name
        $courses->where('name', 'like', '%' . $search . '%');

    // Return matching courses as JSON
        return response()->json($courses->latest()->get());
}
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}
