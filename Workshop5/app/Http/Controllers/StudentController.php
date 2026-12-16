<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // 3.1 Display only the Student page
    public function index()
    {
        return view('student.list');
    }

    // 3.3 Retrieve, search and paginate students
    public function data(Request $request)
    {
        // Get the search term
        $search = $request->input('search', '');

        // Get the requested page
        $currentPage = max(1, (int) $request->input('page', 1));

        // Set students per page
        $perPage = 5;

        // Create the Student query
        $query = Student::query();

        // Apply search condition
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Calculate total students and last page
        $totalStudents = $query->count();

        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Keep the requested page within the valid range
        $currentPage = min($currentPage, $lastPage);

        // Retrieve students using skip() and take()
        $students = $query
            ->orderBy('id')
            ->skip(($currentPage - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Return students and pagination information as JSON
        return response()->json([
            'students' => $students,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
        ]);
    }

    // Display student creation page
    public function create()
    {
        return view('student.create');
    }

    // Store a new student
    public function store(Request $request)
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Display a single student
    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    // Display student edit page
    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    // Update an existing student
    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Student validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
