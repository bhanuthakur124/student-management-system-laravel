@extends('layouts.app')

@section('title', 'My Courses - StudentMS')

@section('content')

<style>
    .courses-container {
        max-width: 1200px;
        margin: 0 auto;
    }

    .page-header {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-bottom: 25px;
    }

    .page-header h1 {
        margin: 0 0 8px;
        font-size: 28px;
        color: #222;
    }

    .page-header p {
        margin: 0;
        color: #666;
    }

    .course-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .course-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .course-card h2 {
        margin: 0 0 12px;
        color: #16a34a;
    }

    .course-card p {
        margin: 8px 0;
        color: #555;
    }

    .course-code {
        font-weight: bold;
        color: #2563eb;
    }

    .no-courses {
        background: white;
        padding: 30px;
        border-radius: 12px;
        text-align: center;
        color: #666;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .back-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 18px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        border-radius: 6px;
    }

    @media (max-width: 768px) {
        .course-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="courses-container">

    <div class="page-header">

        <h1>📚 My Courses</h1>

        <p>
            Courses enrolled by {{ $student->first_name }} {{ $student->last_name }}
        </p>

    </div>


    @if($courses->count() > 0)

        <div class="course-grid">

            @foreach($courses as $course)

                <div class="course-card">

                    <h2>
                        {{ $course->course_name }}
                    </h2>

                    <p>
                        <span class="course-code">Course Code:</span>
                        {{ $course->course_code }}
                    </p>

                    <p>
                        <strong>Duration:</strong>
                        {{ $course->duration_years ?? 'N/A' }} Years
                    </p>

                    <p>
                        <strong>Fees:</strong>
                        ₹{{ number_format($course->fees, 2) }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ ucfirst($course->status) }}
                    </p>

                </div>

            @endforeach

        </div>

    @else

        <div class="no-courses">
            <h2>📚 No Courses Found</h2>

            <p>
                You are not enrolled in any active course yet.
            </p>
        </div>

    @endif


    <a
        href="{{ route('student.dashboard') }}"
        class="back-btn"
    >
        ← Back to Dashboard
    </a>

</div>

@endsection