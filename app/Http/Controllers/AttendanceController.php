<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with(['student', 'course'])
            ->latest('attendance_date')
            ->latest()
            ->paginate(10);

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $students = Student::orderBy('first_name')->get();

        $courses = Course::where('status', 'active')
            ->orderBy('course_name')
            ->get();

        return view(
            'attendances.create',
            compact('students', 'courses')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:present,absent',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $exists = Attendance::where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->where('attendance_date', $validated['attendance_date'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'attendance_date' =>
                        'Attendance already exists for this student, course and date.'
                ]);
        }

        Attendance::create($validated);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance marked successfully.');
    }

    public function show(Attendance $attendance)
    {
        $attendance->load(['student', 'course']);

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $students = Student::orderBy('first_name')->get();

        $courses = Course::where('status', 'active')
            ->orderBy('course_name')
            ->get();

        return view(
            'attendances.edit',
            compact('attendance', 'students', 'courses')
        );
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'attendance_date' => 'required|date',
            'status' => 'required|in:present,absent',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $exists = Attendance::where('student_id', $validated['student_id'])
            ->where('course_id', $validated['course_id'])
            ->where('attendance_date', $validated['attendance_date'])
            ->where('id', '!=', $attendance->id)
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'attendance_date' =>
                        'Attendance already exists for this student, course and date.'
                ]);
        }

        $attendance->update($validated);

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance updated successfully.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance deleted successfully.');
    }
}