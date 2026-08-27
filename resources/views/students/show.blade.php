<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6f9;
            padding: 30px;
            color: #1f2937;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 28px;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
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

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #2563eb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: bold;
        }

        .profile h2 {
            margin-bottom: 6px;
        }

        .student-id {
            color: #6b7280;
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e5e7eb;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .info-item {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
        }

        .label {
            display: block;
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .value {
            font-weight: 600;
        }

        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="topbar">
        <h1>Student Details</h1>

        <div class="actions">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                Back
            </a>
        </div>
    </div>

    <div class="card">

        <div class="profile">

            <div class="avatar">
                {{ strtoupper(substr($student->first_name, 0, 1)) }}
            </div>

            <div>
                <h2>
                    {{ $student->first_name }}
                    {{ $student->last_name }}
                </h2>

                <div class="student-id">
                    Student ID: {{ $student->student_id }}
                </div>
            </div>

        </div>

        <h3 class="section-title">Personal Information</h3>

        <div class="info-grid">

            <div class="info-item">
                <span class="label">First Name</span>
                <span class="value">{{ $student->first_name }}</span>
            </div>

            <div class="info-item">
                <span class="label">Last Name</span>
                <span class="value">{{ $student->last_name }}</span>
            </div>

            <div class="info-item">
                <span class="label">Email</span>
                <span class="value">{{ $student->email }}</span>
            </div>

            <div class="info-item">
                <span class="label">Phone</span>
                <span class="value">{{ $student->phone ?? '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">Gender</span>
                <span class="value">
                    {{ $student->gender ? ucfirst($student->gender) : '-' }}
                </span>
            </div>

            <div class="info-item">
                <span class="label">Date of Birth</span>
                <span class="value">
                    {{ $student->date_of_birth?->format('d M Y') ?? '-' }}
                </span>
            </div>

        </div>

    </div>

    <div class="card">

        <h3 class="section-title">Academic Information</h3>

        <div class="info-grid">

            <div class="info-item">
                <span class="label">Course</span>
                <span class="value">{{ $student->course ?? '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">Admission Date</span>
                <span class="value">
                    {{ $student->admission_date?->format('d M Y') ?? '-' }}
                </span>
            </div>

            <div class="info-item">
                <span class="label">Status</span>
                <span class="value">
                    <span class="status {{ $student->status }}">
                        {{ ucfirst($student->status) }}
                    </span>
                </span>
            </div>

        </div>

    </div>

    <div class="card">

        <h3 class="section-title">Address</h3>

        <div class="info-grid">

            <div class="info-item">
                <span class="label">Address</span>
                <span class="value">{{ $student->address ?? '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">City</span>
                <span class="value">{{ $student->city ?? '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">State</span>
                <span class="value">{{ $student->state ?? '-' }}</span>
            </div>

            <div class="info-item">
                <span class="label">Pincode</span>
                <span class="value">{{ $student->pincode ?? '-' }}</span>
            </div>

        </div>

    </div>

</div>

</body>
</html>