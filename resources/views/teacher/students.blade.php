@extends('layouts.app')

@section('title', 'My Students - StudentMS')

@section('content')

<div style="max-width:1200px;margin:0 auto;">

    <div style="margin-bottom:25px;">
        <h1 style="font-size:28px;font-weight:bold;">
            👨‍🎓 My Students
        </h1>

        <p style="color:#666;">
            Students enrolled in your courses.
        </p>
    </div>

    @if($students->count() > 0)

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
                            Student ID
                        </th>

                        <th style="padding:15px;text-align:left;">
                            Name
                        </th>

                        <th style="padding:15px;text-align:left;">
                            Email
                        </th>

                        <th style="padding:15px;text-align:left;">
                            Phone
                        </th>

                        <th style="padding:15px;text-align:left;">
                            Status
                        </th>

                    </tr>
                </thead>

                <tbody>

                    @foreach($students as $student)

                        <tr style="border-top:1px solid #eee;">

                            <td style="padding:15px;">
                                {{ $student->student_id }}
                            </td>

                            <td style="padding:15px;font-weight:600;">
                                {{ $student->first_name }}
                                {{ $student->last_name }}
                            </td>

                            <td style="padding:15px;">
                                {{ $student->email }}
                            </td>

                            <td style="padding:15px;">
                                {{ $student->phone }}
                            </td>

                            <td style="padding:15px;">
                                {{ ucfirst($student->status) }}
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
                No students are assigned to your courses yet.
            </p>
        </div>

    @endif

</div>

@endsection