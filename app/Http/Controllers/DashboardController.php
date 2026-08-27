<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        // Student Statistics
        $totalStudents = Student::count();

        $activeStudents = Student::where('status', 'active')->count();

        $inactiveStudents = Student::where('status', 'inactive')->count();


        // Course Statistics
        $totalCourses = Course::count();


        // Attendance Statistics
        $presentAttendance = Attendance::where('status', 'present')->count();

        $absentAttendance = Attendance::where('status', 'absent')->count();


        // Recently Added Students
        $recentStudents = Student::latest()
            ->take(5)
            ->get();


        return view('dashboard', compact(
            'totalStudents',
            'activeStudents',
            'inactiveStudents',
            'totalCourses',
            'presentAttendance',
            'absentAttendance',
            'recentStudents'
        ));
    }
}