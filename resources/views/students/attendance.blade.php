@extends('layouts.app')

@section('title', 'My Attendance - StudentMS')

@section('content')

<style>
    .attendance-container {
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

    .attendance-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .attendance-table th,
    .attendance-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .attendance-table th {
        background: #f8fafc;
        color: #333;
    }

    .present {
        color: #16a34a;
        font-weight: bold;
    }

    .absent {
        color: #dc2626;
        font-weight: bold;
    }

    .no-attendance {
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
        .attendance-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>


<div class="attendance-container">

    <div class="page-header">

        <h1>📝 My Attendance</h1>

        <p>
            Attendance records of
            {{ $student->first_name }}
            {{ $student->last_name }}
        </p>

    </div>


    @if($attendances->count() > 0)

        <table class="attendance-table">

            <thead>
                <tr>
                    <th>Date</th>
                    <th>Course</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @foreach($attendances as $attendance)

                    <tr>

                        <td>
                            {{ $attendance->attendance_date
                                ? \Carbon\Carbon::parse($attendance->attendance_date)->format('d M Y')
                                : 'N/A'
                            }}
                        </td>

                        <td>
                            {{ $attendance->course->course_name ?? 'N/A' }}
                        </td>

                        <td>

                            @if(strtolower($attendance->status) === 'present')

                                <span class="present">
                                    Present
                                </span>

                            @else

                                <span class="absent">
                                    {{ ucfirst($attendance->status) }}
                                </span>

                            @endif

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <div class="no-attendance">

            <h2>📝 No Attendance Records</h2>

            <p>
                No attendance records are available yet.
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