@extends('layouts.app')

@section('title', 'Student Dashboard - StudentMS')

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
        color: #16a34a;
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

    .profile h2 {
        color: #2563eb;
    }

    .courses h2 {
        color: #16a34a;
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
            <span class="role">
                Student
            </span>
        </p>

    </div>


    <div class="cards">

        {{-- My Profile --}}
        <a
            href="{{ route('profile.edit') }}"
            class="card profile"
        >
            <h2>👤 My Profile</h2>

            <p>
                View and update your profile information.
            </p>
        </a>


        {{-- My Courses --}}
        <a
            href="{{ route('student.courses') }}"
            class="card courses"
        >
            <h2>📚 My Courses</h2>

            <p>
                View your enrolled courses.
            </p>
        </a>


        {{-- My Attendance --}}
        <a
            href="{{ route('student.attendance') }}"
            class="card attendance"
        >
            <h2>📝 My Attendance</h2>

            <p>
                Check your attendance records.
            </p>
        </a>

    </div>

</div>

@endsection