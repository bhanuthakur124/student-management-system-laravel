@extends('layouts.app')

@section('title', 'Teacher Dashboard - StudentMS')

@section('content')

<style>
    .dashboard {
        max-width: 1200px;
        margin: 0 auto;
    }

    .welcome-box {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-bottom: 25px;
    }

    .welcome-box h1 {
        margin: 0 0 10px;
        font-size: 28px;
        color: #222;
    }

    .welcome-box p {
        color: #666;
        margin: 6px 0;
    }

    .role {
        color: #9333ea;
        font-weight: bold;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        text-decoration: none;
        transition: 0.2s;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.12);
    }

    .card h2 {
        margin: 0 0 10px;
        font-size: 22px;
    }

    .card p {
        margin: 0;
        color: #666;
    }

    .courses h2 {
        color: #16a34a;
    }

    .students h2 {
        color: #2563eb;
    }

    .attendance h2 {
        color: #9333ea;
    }

    @media (max-width: 768px) {
        .cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard">

    <div class="welcome-box">

        <h1>
            Welcome, {{ auth()->user()->name }} 👋
        </h1>

        <p>
            Student Management System
        </p>

        <p>
            Logged in as:
            <span class="role">Teacher</span>
        </p>

    </div>

    <div class="cards">

        {{-- My Courses --}}
        <a
            href="{{ route('teacher.courses') }}"
            class="card courses"
        >
            <h2>📚 My Courses</h2>

            <p>
                View your assigned courses.
            </p>
        </a>

        {{-- My Students --}}
        <a
            href="{{ route('teacher.students') }}"
            class="card students"
        >
            <h2>👨‍🎓 My Students</h2>

            <p>
                View students assigned to your courses.
            </p>
        </a>

        {{-- Attendance --}}
        <a
            href="{{ route('teacher.attendance') }}"
            class="card attendance"
        >
            <h2>📝 Attendance</h2>

            <p>
                View and manage student attendance.
            </p>
        </a>

    </div>

</div>

@endsection