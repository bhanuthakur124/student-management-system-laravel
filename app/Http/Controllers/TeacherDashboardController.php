<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    /**
     * Teacher Dashboard
     */
    public function dashboard()
    {
        $teacher = Auth::user();

        $coursesCount = Course::whereHas('teachers', function ($query) use ($teacher) {
            $query->where('users.id', $teacher->id);
        })->count();

        $studentsCount = Student::whereHas('courses.teachers', function ($query) use ($teacher) {
            $query->where('users.id', $teacher->id);
        })->count();

        $attendanceCount = Attendance::whereHas('course.teachers', function ($query) use ($teacher) {
            $query->where('users.id', $teacher->id);
        })->count();

        return view('teacher-dashboard', compact(
            'teacher',
            'coursesCount',
            'studentsCount',
            'attendanceCount'
        ));
    }


    /**
     * Teacher's Courses
     */
    public function courses()
    {
        $teacher = Auth::user();

        $courses = Course::whereHas('teachers', function ($query) use ($teacher) {
            $query->where('users.id', $teacher->id);
        })
        ->withCount('students')
        ->where('status', 'active')
        ->get();

        return view('teacher.courses', compact(
            'teacher',
            'courses'
        ));
    }


    /**
     * Teacher's Students
     */
    public function students()
    {
        $teacher = Auth::user();

        $students = Student::whereHas('courses.teachers', function ($query) use ($teacher) {
            $query->where('users.id', $teacher->id);
        })
        ->with('courses')
        ->orderBy('first_name')
        ->get();

        return view('teacher.students', compact(
            'teacher',
            'students'
        ));
    }


    /**
     * Teacher's Attendance
     */
    public function attendance()
    {
        $teacher = Auth::user();

        $attendances = Attendance::whereHas('course.teachers', function ($query) use ($teacher) {
            $query->where('users.id', $teacher->id);
        })
        ->with(['student', 'course'])
        ->latest('attendance_date')
        ->get();

        return view('teacher.attendance', compact(
            'teacher',
            'attendances'
        ));
    }
}