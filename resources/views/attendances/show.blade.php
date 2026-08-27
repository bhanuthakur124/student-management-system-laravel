<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Details</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.08);
        }

        h1 {
            margin-bottom: 25px;
            color: #222;
        }

        .row {
            display: grid;
            grid-template-columns: 180px 1fr;
            padding: 14px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            font-weight: bold;
            color: #374151;
        }

        .value {
            color: #555;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .present {
            background: #dcfce7;
            color: #166534;
        }

        .absent {
            background: #fee2e2;
            color: #991b1b;
        }

        .buttons {
            margin-top: 25px;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 11px 18px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Attendance Details</h1>

        <div class="row">
            <div class="label">ID</div>
            <div class="value">{{ $attendance->id }}</div>
        </div>

        <div class="row">
            <div class="label">Student</div>
            <div class="value">
                {{ $attendance->student->first_name }}
                {{ $attendance->student->last_name }}
            </div>
        </div>

        <div class="row">
            <div class="label">Student ID</div>
            <div class="value">
                {{ $attendance->student->student_id }}
            </div>
        </div>

        <div class="row">
            <div class="label">Course</div>
            <div class="value">
                {{ $attendance->course->course_name }}
                ({{ $attendance->course->course_code }})
            </div>
        </div>

        <div class="row">
            <div class="label">Date</div>
            <div class="value">
                {{ $attendance->attendance_date->format('d M Y') }}
            </div>
        </div>

        <div class="row">
            <div class="label">Status</div>
            <div class="value">
                <span class="status {{ $attendance->status }}">
                    {{ ucfirst($attendance->status) }}
                </span>
            </div>
        </div>

        <div class="row">
            <div class="label">Remarks</div>
            <div class="value">
                {{ $attendance->remarks ?: '-' }}
            </div>
        </div>

        <div class="buttons">

            <a href="{{ route('attendances.edit', $attendance) }}"
               class="btn btn-primary">
                Edit
            </a>

            <a href="{{ route('attendances.index') }}"
               class="btn btn-secondary">
                Back
            </a>

        </div>

    </div>

</div>

</body>
</html>