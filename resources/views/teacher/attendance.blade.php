@extends('layouts.app')

@section('title', 'Attendance - StudentMS')

@section('content')

<div style="max-width:1200px;margin:0 auto;">

    <div style="margin-bottom:25px;">
        <h1 style="font-size:28px;font-weight:bold;">
            📝 Attendance
        </h1>

        <p style="color:#666;">
            Attendance records for your courses.
        </p>
    </div>

    @if($attendances->count() > 0)

        <div style="
            background:white;
            border-radius:12px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
            overflow:hidden;
        ">

            <table style="
                width:100%;
                border-collapse:collapse;
            ">

                <thead>

                    <tr style="background:#f3f4f6;">

                        <th style="padding:15px;text-align:left;">
                            Date
                        </th>

                        <th style="padding:15px;text-align:left;">
                            Student
                        </th>

                        <th style="padding:15px;text-align:left;">
                            Course
                        </th>

                        <th style="padding:15px;text-align:left;">
                            Status
                        </th>

                        <th style="padding:15px;text-align:left;">
                            Remarks
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($attendances as $attendance)

                        <tr style="border-top:1px solid #eee;">

                            <td style="padding:15px;">
                                {{ $attendance->attendance_date?->format('d M Y') }}
                            </td>

                            <td style="padding:15px;font-weight:600;">

                                {{ $attendance->student?->first_name }}
                                {{ $attendance->student?->last_name }}

                            </td>

                            <td style="padding:15px;">

                                {{ $attendance->course?->course_name }}

                            </td>

                            <td style="padding:15px;">

                                @if($attendance->status === 'present')

                                    <span style="
                                        background:#dcfce7;
                                        color:#166534;
                                        padding:5px 10px;
                                        border-radius:6px;
                                    ">
                                        Present
                                    </span>

                                @elseif($attendance->status === 'absent')

                                    <span style="
                                        background:#fee2e2;
                                        color:#991b1b;
                                        padding:5px 10px;
                                        border-radius:6px;
                                    ">
                                        Absent
                                    </span>

                                @else

                                    {{ ucfirst($attendance->status) }}

                                @endif

                            </td>

                            <td style="padding:15px;">
                                {{ $attendance->remarks ?? '-' }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div style="
            background:white;
            padding:30px;
            border-radius:12px;
            text-align:center;
        ">

            <p style="color:#666;">
                No attendance records found for your courses.
            </p>

        </div>

    @endif

</div>

@endsection