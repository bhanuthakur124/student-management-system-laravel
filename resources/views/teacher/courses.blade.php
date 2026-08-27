@extends('layouts.app')

@section('title', 'My Courses - StudentMS')

@section('content')

<div style="max-width:1200px;margin:0 auto;">

    <div style="margin-bottom:25px;">
        <h1 style="font-size:28px;font-weight:bold;">
            📚 My Courses
        </h1>

        <p style="color:#666;">
            Courses assigned to you.
        </p>
    </div>

    @if($courses->count() > 0)

        <div style="
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
        ">

            @foreach($courses as $course)

                <div style="
                    background:white;
                    padding:25px;
                    border-radius:12px;
                    box-shadow:0 2px 10px rgba(0,0,0,0.08);
                ">

                    <h2 style="
                        font-size:21px;
                        font-weight:bold;
                        margin-bottom:10px;
                    ">
                        {{ $course->course_name }}
                    </h2>

                    <p style="color:#666;margin-bottom:8px;">
                        <strong>Code:</strong>
                        {{ $course->course_code }}
                    </p>

                    <p style="color:#666;margin-bottom:8px;">
                        <strong>Duration:</strong>
                        {{ $course->duration_years }} Years
                    </p>

                    <p style="color:#666;margin-bottom:8px;">
                        <strong>Students:</strong>
                        {{ $course->students_count }}
                    </p>

                    <p style="margin-top:15px;">
                        <span style="
                            background:#dcfce7;
                            color:#166534;
                            padding:5px 10px;
                            border-radius:6px;
                        ">
                            {{ ucfirst($course->status) }}
                        </span>
                    </p>

                </div>

            @endforeach

        </div>

    @else

        <div style="
            background:white;
            padding:30px;
            border-radius:12px;
            text-align:center;
        ">
            <p style="color:#666;">
                No courses have been assigned to you yet.
            </p>
        </div>

    @endif

</div>

@endsection