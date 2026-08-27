@extends('layouts.app')

@section('title', 'Attendance - StudentMS')

@section('content')

<style>
    .attendance-wrapper {
        max-width: 1250px;
        margin: 0 auto;
    }

    /* Page Header */

    .attendance-header {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 24px;
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.20);
    }

    .attendance-header h1 {
        font-size: 30px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .attendance-header p {
        margin: 0;
        opacity: 0.9;
        font-size: 15px;
    }

    /* Main Card */

    .attendance-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    /* Card Header */

    .attendance-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e5e7eb;

        display: flex;
        justify-content: space-between;
        align-items: center;

        gap: 20px;
    }

    .attendance-card-header h5 {
        margin: 0 0 4px;
        font-weight: 700;
        color: #111827;
    }

    .attendance-card-header small {
        color: #64748b;
    }

    .attendance-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Count */

    .attendance-count {
        background: #eff6ff;
        color: #2563eb;

        padding: 7px 13px;

        border-radius: 20px;

        font-size: 13px;
        font-weight: 600;

        white-space: nowrap;
    }

    /* Mark Attendance Button */

    .mark-attendance-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;

        background: #2563eb;
        color: white;

        padding: 10px 16px;

        border-radius: 8px;

        text-decoration: none;

        font-size: 14px;
        font-weight: 600;

        transition: 0.2s ease;
    }

    .mark-attendance-btn:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-1px);
    }

    /* Table */

    .table-wrapper {
        overflow-x: auto;
    }

    .attendance-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .attendance-table thead {
        background: #f8fafc;
    }

    .attendance-table th {
        padding: 15px 18px;

        color: #64748b;

        font-size: 12px;
        font-weight: 700;

        text-transform: uppercase;
        letter-spacing: 0.4px;

        border-bottom: 1px solid #e5e7eb;

        white-space: nowrap;
    }

    .attendance-table td {
        padding: 17px 18px;

        border-bottom: 1px solid #f1f5f9;

        color: #374151;

        vertical-align: middle;
    }

    .attendance-table tbody tr {
        transition: 0.2s ease;
    }

    .attendance-table tbody tr:hover {
        background: #f8fafc;
    }

    /* Student */

    .student-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .student-avatar {
        width: 42px;
        height: 42px;

        border-radius: 50%;

        background: #dbeafe;
        color: #2563eb;

        display: flex;
        align-items: center;
        justify-content: center;

        font-weight: 700;
        font-size: 16px;

        flex-shrink: 0;
    }

    .student-name {
        font-weight: 600;
        color: #111827;
        margin-bottom: 3px;
    }

    .student-id {
        font-size: 12px;
        color: #94a3b8;
    }

    /* Course */

    .course-badge {
        display: inline-block;

        background: #f1f5f9;
        color: #475569;

        padding: 6px 10px;

        border-radius: 7px;

        font-size: 13px;
        font-weight: 600;
    }

    /* Status */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;

        padding: 6px 11px;

        border-radius: 20px;

        font-size: 12px;
        font-weight: 700;

        white-space: nowrap;
    }

    .status-present {
        background: #dcfce7;
        color: #15803d;
    }

    .status-absent {
        background: #fee2e2;
        color: #dc2626;
    }

    .status-late {
        background: #fef3c7;
        color: #b45309;
    }

    /* Actions */

    .action-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 7px;
    }

    .action-btn {
        width: 34px;
        height: 34px;

        border-radius: 7px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        text-decoration: none;

        border: 1px solid;

        background: white;

        cursor: pointer;

        transition: 0.2s ease;

        font-size: 16px;
    }

    .edit-btn {
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .edit-btn:hover {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .delete-btn {
        color: #dc2626;
        border-color: #fecaca;
    }

    .delete-btn:hover {
        background: #fef2f2;
    }

    /* Empty */

    .empty-state {
        padding: 70px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 70px;
        height: 70px;

        margin: 0 auto 18px;

        border-radius: 50%;

        background: #eff6ff;
        color: #2563eb;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 30px;
    }

    .empty-state h5 {
        font-weight: 700;
        color: #334155;
    }

    .empty-state p {
        color: #94a3b8;
        margin-bottom: 20px;
    }

    /* Mobile */

    @media (max-width: 768px) {

        .attendance-header {
            padding: 22px;
        }

        .attendance-header h1 {
            font-size: 25px;
        }

        .attendance-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .attendance-actions {
            width: 100%;
            justify-content: space-between;
        }

        .mark-attendance-btn {
            flex: 1;
            justify-content: center;
        }

    }
</style>

<div class="attendance-wrapper">

```
<!-- Page Header -->

<div class="attendance-header">

    <h1>
        Attendance
    </h1>

    <p>
        Manage and track student attendance records.
    </p>

</div>


<!-- Success Message -->

@if(session('success'))

    <div class="alert alert-success mb-4">
        {{ session('success') }}
    </div>

@endif


<!-- Attendance Card -->

<div class="attendance-card">

    <!-- Card Header -->

    <div class="attendance-card-header">

        <div>

            <h5>
                Attendance Records
            </h5>

            <small>
                All student attendance records
            </small>

        </div>


        <div class="attendance-actions">

            <div class="attendance-count">

                {{ $attendances->count() }} Records

            </div>


            <a
                href="{{ route('attendances.create') }}"
                class="mark-attendance-btn"
            >

                <span>+</span>

                Mark Attendance

            </a>

        </div>

    </div>


    <!-- Table -->

    @if($attendances->count() > 0)

        <div class="table-wrapper">

            <table class="attendance-table">

                <thead>

                    <tr>

                        <th>
                            #
                        </th>

                        <th>
                            Student
                        </th>

                        <th>
                            Course
                        </th>

                        <th>
                            Date
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Remarks
                        </th>

                        <th class="text-end">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($attendances as $attendance)

                        <tr>

                            <!-- ID -->

                            <td>

                                <strong>
                                    {{ $attendance->id }}
                                </strong>

                            </td>


                            <!-- Student -->

                            <td>

                                @if($attendance->student)

                                    <div class="student-info">

                                        <div class="student-avatar">

                                            {{ strtoupper(substr($attendance->student->first_name, 0, 1)) }}

                                        </div>


                                        <div>

                                            <div class="student-name">

                                                {{ $attendance->student->first_name }}
                                                {{ $attendance->student->last_name }}

                                            </div>

                                            <div class="student-id">

                                                ID:
                                                {{ $attendance->student->student_id }}

                                            </div>

                                        </div>

                                    </div>

                                @else

                                    <span class="text-muted">
                                        Student not found
                                    </span>

                                @endif

                            </td>


                            <!-- Course -->

                            <td>

                                @if($attendance->course)

                                    <span class="course-badge">

                                        {{ $attendance->course->course_name }}

                                    </span>

                                @else

                                    <span class="text-muted">
                                        -
                                    </span>

                                @endif

                            </td>


                            <!-- Date -->

                            <td>

                                @if($attendance->attendance_date)

                                    {{ $attendance->attendance_date->format('d M Y') }}

                                @else

                                    <span class="text-muted">
                                        -
                                    </span>

                                @endif

                            </td>


                            <!-- Status -->

                            <td>

                                @if($attendance->status === 'present')

                                    <span class="status-badge status-present">
                                        ● Present
                                    </span>

                                @elseif($attendance->status === 'absent')

                                    <span class="status-badge status-absent">
                                        ● Absent
                                    </span>

                                @elseif($attendance->status === 'late')

                                    <span class="status-badge status-late">
                                        ● Late
                                    </span>

                                @else

                                    <span class="status-badge status-late">

                                        {{ ucfirst($attendance->status) }}

                                    </span>

                                @endif

                            </td>


                            <!-- Remarks -->

                            <td>

                                @if($attendance->remarks)

                                    {{ $attendance->remarks }}

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            <!-- Actions -->

                            <td>

                                <div class="action-buttons">

                                    <!-- Edit -->

                                    <a
                                        href="{{ route('attendances.edit', $attendance) }}"
                                        class="action-btn edit-btn"
                                        title="Edit Attendance"
                                    >
                                        ✎
                                    </a>


                                    <!-- Delete -->

                                    <form
                                        action="{{ route('attendances.destroy', $attendance) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this attendance record?')"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete-btn"
                                            title="Delete Attendance"
                                        >
                                            ×
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <!-- Empty State -->

        <div class="empty-state">

            <div class="empty-icon">
                📋
            </div>

            <h5>
                No attendance records
            </h5>

            <p>
                Start by marking attendance for a student.
            </p>

            <a
                href="{{ route('attendances.create') }}"
                class="mark-attendance-btn"
            >
                + Mark Attendance
            </a>

        </div>

    @endif

</div>
```

</div>

@endsection
