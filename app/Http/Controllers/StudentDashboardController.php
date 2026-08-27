<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function dashboard()
    {
        $student = Auth::user()->student;

        if (!$student) {
            abort(404, 'Student profile not found.');
        }

        return view('student-dashboard', compact('student'));
    }

    public function courses()
    {
        $student = Auth::user()->student;

        if (!$student) {
            abort(404, 'Student profile not found.');
        }

        $courses = $student->courses()
            ->where('status', 'active')
            ->get();

        return view('students.courses', compact('student', 'courses'));
    }

    public function attendance()
    {
        $student = Auth::user()->student;

        if (!$student) {
            abort(404, 'Student profile not found.');
        }

        $attendances = $student->attendances()
            ->with('course')
            ->latest('attendance_date')
            ->get();

        return view('students.attendance', compact('student', 'attendances'));
    }
}