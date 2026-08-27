```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance</title>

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
            max-width: 850px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            color: #222;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            margin-bottom: 7px;
            font-weight: bold;
            color: #374151;
        }

        input,
        select,
        textarea {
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

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="header">
            <h1>Mark Attendance</h1>

            <a href="{{ route('attendances.index') }}"
               class="btn btn-secondary">
                Back
            </a>
        </div>

        <form action="{{ route('attendances.store') }}" method="POST">

            @csrf

            <div class="grid">

                <div class="form-group">
                    <label>Student *</label>

                    <select name="student_id">
                        <option value="">Select Student</option>

                        @foreach($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id') == $student->id ? 'selected' : '' }}>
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
                                {{ old('course_id') == $course->id ? 'selected' : '' }}>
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
                        value="{{ old('attendance_date', date('Y-m-d')) }}"
                    >

                    @error('attendance_date')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>


                <div class="form-group">
                    <label>Status *</label>

                    <select name="status">

                        <option value="present"
                            {{ old('status', 'present') == 'present' ? 'selected' : '' }}>
                            Present
                        </option>

                        <option value="absent"
                            {{ old('status') == 'absent' ? 'selected' : '' }}>
                            Absent
                        </option>

                    </select>

                    @error('status')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>


                <div class="form-group full">
                    <label>Remarks</label>

                    <textarea
                        name="remarks"
                        placeholder="Enter remarks (optional)"
                    >{{ old('remarks') }}</textarea>

                    @error('remarks')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

            </div>


            <div class="buttons">

                <button type="submit" class="btn btn-primary">
                    Save Attendance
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
```
