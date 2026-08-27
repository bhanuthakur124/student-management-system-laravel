<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Attendance</title>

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

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #374151;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error {
            display: block;
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            margin-top: 25px;
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 11px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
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

        <h1>Edit Attendance</h1>

        <form action="{{ route('attendances.update', $attendance) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label>Student *</label>

                <select name="student_id">

                    <option value="">Select Student</option>

                    @foreach($students as $student)

                        <option value="{{ $student->id }}"
                            {{ old('student_id', $attendance->student_id) == $student->id ? 'selected' : '' }}>

                            {{ $student->student_id }} -
                            {{ $student->first_name }}
                            {{ $student->last_name }}

                        </option>

                    @endforeach

                </select>

                @error('student_id')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>


            <div class="form-group">

                <label>Course *</label>

                <select name="course_id">

                    <option value="">Select Course</option>

                    @foreach($courses as $course)

                        <option value="{{ $course->id }}"
                            {{ old('course_id', $attendance->course_id) == $course->id ? 'selected' : '' }}>

                            {{ $course->course_code }} -
                            {{ $course->course_name }}

                        </option>

                    @endforeach

                </select>

                @error('course_id')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>


            <div class="form-group">

                <label>Attendance Date *</label>

                <input
                    type="date"
                    name="attendance_date"
                    value="{{ old('attendance_date', $attendance->attendance_date->format('Y-m-d')) }}"
                >

                @error('attendance_date')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>


            <div class="form-group">

                <label>Status *</label>

                <select name="status">

                    <option value="present"
                        {{ old('status', $attendance->status) == 'present' ? 'selected' : '' }}>
                        Present
                    </option>

                    <option value="absent"
                        {{ old('status', $attendance->status) == 'absent' ? 'selected' : '' }}>
                        Absent
                    </option>

                </select>

                @error('status')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>


            <div class="form-group">

                <label>Remarks</label>

                <textarea name="remarks"
                          placeholder="Enter remarks if required">{{ old('remarks', $attendance->remarks) }}</textarea>

                @error('remarks')
                    <span class="error">{{ $message }}</span>
                @enderror

            </div>


            <div class="buttons">

                <button type="submit" class="btn btn-primary">
                    Update Attendance
                </button>

                <a href="{{ route('attendances.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>