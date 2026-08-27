<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display all students.
     */
    public function index(Request $request)
    {
        $query = Student::query();

        // Search by student ID, name or email
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('student_id', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");

            });
        }

        // Filter by status
        if ($request->filled('status')) {

            $query->where('status', $request->status);

        }

        // Latest students with pagination
        $students = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('students.index', compact('students'));
    }


    /**
     * Show create student form.
     */
    public function create()
    {
        return view('students.create');
    }


    /**
     * Store new student.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'student_id' =>
                'required|string|max:50|unique:students,student_id',

            'first_name' =>
                'required|string|max:100',

            'last_name' =>
                'required|string|max:100',

            'email' =>
                'required|email|max:255|unique:students,email',

            'phone' =>
                'nullable|string|max:15',

            'gender' =>
                'nullable|in:male,female,other',

            'date_of_birth' =>
                'nullable|date',

            'admission_date' =>
                'required|date',

            'course' =>
                'nullable|string|max:100',

            'address' =>
                'nullable|string',

            'city' =>
                'nullable|string|max:100',

            'state' =>
                'nullable|string|max:100',

            'pincode' =>
                'nullable|string|max:10',

            'status' =>
                'nullable|in:active,inactive',

        ]);

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student added successfully.');
    }


    /**
     * Display a student.
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }


    /**
     * Show edit form.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }


    /**
     * Update student.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([

            'student_id' =>
                'required|string|max:50|unique:students,student_id,' . $student->id,

            'first_name' =>
                'required|string|max:100',

            'last_name' =>
                'required|string|max:100',

            'email' =>
                'required|email|max:255|unique:students,email,' . $student->id,

            'phone' =>
                'nullable|string|max:15',

            'gender' =>
                'nullable|in:male,female,other',

            'date_of_birth' =>
                'nullable|date',

            'admission_date' =>
                'required|date',

            'course' =>
                'nullable|string|max:100',

            'address' =>
                'nullable|string',

            'city' =>
                'nullable|string|max:100',

            'state' =>
                'nullable|string|max:100',

            'pincode' =>
                'nullable|string|max:10',

            'status' =>
                'nullable|in:active,inactive',

        ]);

        $student->update($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully.');
    }


    /**
     * Delete student.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}