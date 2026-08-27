@extends('layouts.app')

@section('title', 'Students - StudentMS')

@section('content')

<style>
    .students-wrapper {
        max-width: 1250px;
        margin: 0 auto;
    }

    /* Header */

    .students-header {
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 24px;
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.20);
    }

    .students-header h1 {
        margin: 0 0 8px;
        font-size: 30px;
        font-weight: 700;
    }

    .students-header p {
        margin: 0;
        opacity: 0.9;
    }

    /* Main Card */

    .students-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    /* Card Header */

    .students-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e5e7eb;

        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .students-card-header h5 {
        margin: 0 0 4px;
        font-weight: 700;
        color: #111827;
    }

    .students-card-header small {
        color: #64748b;
    }

    .student-count {
        background: #eff6ff;
        color: #2563eb;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }

    /* Add Button */

    .add-student-btn {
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

        transition: 0.2s;
    }

    .add-student-btn:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-1px);
    }

    /* Search */

    .search-section {
        padding: 20px 24px;
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
    }

    .search-form {
        display: flex;
        gap: 12px;
    }

    .search-input {
        flex: 1;
        padding: 11px 14px;

        border: 1px solid #d1d5db;
        border-radius: 8px;

        outline: none;
        font-size: 14px;
    }

    .search-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.10);
    }

    .status-select {
        width: 160px;

        padding: 11px 12px;

        border: 1px solid #d1d5db;
        border-radius: 8px;

        background: white;
        outline: none;
    }

    .search-btn {
        border: none;
        background: #2563eb;
        color: white;

        padding: 10px 18px;
        border-radius: 8px;

        font-weight: 600;
        cursor: pointer;
    }

    .reset-btn {
        display: inline-flex;
        align-items: center;

        padding: 10px 14px;

        border: 1px solid #d1d5db;
        border-radius: 8px;

        color: #475569;
        background: white;

        text-decoration: none;
    }

    /* Table */

    .table-wrapper {
        overflow-x: auto;
    }

    .students-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 950px;
    }

    .students-table thead {
        background: #f8fafc;
    }

    .students-table th {
        padding: 15px 18px;

        text-align: left;

        color: #64748b;
        font-size: 12px;
        font-weight: 700;

        text-transform: uppercase;
        letter-spacing: .4px;

        border-bottom: 1px solid #e5e7eb;
    }

    .students-table td {
        padding: 16px 18px;

        border-bottom: 1px solid #f1f5f9;

        color: #374151;
        vertical-align: middle;
    }

    .students-table tbody tr {
        transition: .2s;
    }

    .students-table tbody tr:hover {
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
    }

    .student-id {
        color: #94a3b8;
        font-size: 12px;
        margin-top: 3px;
    }

    /* Course */

    .course-badge {
        display: inline-block;

        padding: 6px 10px;

        border-radius: 7px;

        background: #f1f5f9;
        color: #475569;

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
    }

    .active-status {
        background: #dcfce7;
        color: #15803d;
    }

    .inactive-status {
        background: #fee2e2;
        color: #dc2626;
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

        display: inline-flex;
        align-items: center;
        justify-content: center;

        border-radius: 7px;

        text-decoration: none;

        border: 1px solid;

        background: white;

        cursor: pointer;

        font-size: 15px;
    }

    .view-btn {
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .view-btn:hover {
        background: #eff6ff;
    }

    .edit-btn {
        color: #7c3aed;
        border-color: #ddd6fe;
    }

    .edit-btn:hover {
        background: #f5f3ff;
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
        text-align: center;
        padding: 70px 20px;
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
        color: #334155;
        font-weight: 700;
    }

    .empty-state p {
        color: #94a3b8;
    }

    /* Mobile */

    @media (max-width: 768px) {

        .students-card-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .search-form {
            flex-direction: column;
        }

        .status-select {
            width: 100%;
        }

        .search-btn,
        .reset-btn {
            justify-content: center;
        }
    }
</style>

<div class="students-wrapper">

```
<!-- Header -->

<div class="students-header">

    <h1>
        Students
    </h1>

    <p>
        Manage all registered students in the institution.
    </p>

</div>


<!-- Success -->

@if(session('success'))

    <div
        style="
            background:#dcfce7;
            color:#166534;
            padding:14px 18px;
            border-radius:10px;
            margin-bottom:20px;
            border:1px solid #bbf7d0;
        "
    >
        ✓ {{ session('success') }}
    </div>

@endif


<!-- Main Card -->

<div class="students-card">

    <!-- Card Header -->

    <div class="students-card-header">

        <div>

            <h5>
                Student List
            </h5>

            <small>
                View and manage all students
            </small>

        </div>


        <div style="display:flex;align-items:center;gap:12px;">

            <span class="student-count">
                {{ $students->total() }} Students
            </span>

            <a
                href="{{ route('students.create') }}"
                class="add-student-btn"
            >
                + Add Student
            </a>

        </div>

    </div>


    <!-- Search -->

    <div class="search-section">

        <form
            action="{{ route('students.index') }}"
            method="GET"
            class="search-form"
        >

            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Search by name, email or student ID..."
                value="{{ request('search') }}"
            >


            <select
                name="status"
                class="status-select"
            >

                <option value="">
                    All Status
                </option>

                <option
                    value="active"
                    {{ request('status') == 'active' ? 'selected' : '' }}
                >
                    Active
                </option>

                <option
                    value="inactive"
                    {{ request('status') == 'inactive' ? 'selected' : '' }}
                >
                    Inactive
                </option>

            </select>


            <button
                type="submit"
                class="search-btn"
            >
                Search
            </button>


            @if(request('search') || request('status'))

                <a
                    href="{{ route('students.index') }}"
                    class="reset-btn"
                >
                    Reset
                </a>

            @endif

        </form>

    </div>


    <!-- Table -->

    @if($students->count() > 0)

        <div class="table-wrapper">

            <table class="students-table">

                <thead>

                    <tr>

                        <th>
                            Student
                        </th>

                        <th>
                            Email
                        </th>

                        <th>
                            Phone
                        </th>

                        <th>
                            Course
                        </th>

                        <th>
                            Status
                        </th>

                        <th style="text-align:right;">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($students as $student)

                        <tr>

                            <!-- Student -->

                            <td>

                                <div class="student-info">

                                    <div class="student-avatar">

                                        {{ strtoupper(substr($student->first_name, 0, 1)) }}

                                    </div>


                                    <div>

                                        <div class="student-name">

                                            {{ $student->first_name }}
                                            {{ $student->last_name }}

                                        </div>

                                        <div class="student-id">

                                            ID:
                                            {{ $student->student_id }}

                                        </div>

                                    </div>

                                </div>

                            </td>


                            <!-- Email -->

                            <td>

                                {{ $student->email }}

                            </td>


                            <!-- Phone -->

                            <td>

                                {{ $student->phone ?? '-' }}

                            </td>


                            <!-- Course -->

                            <td>

                                @if($student->course)

                                    <span class="course-badge">

                                        {{ $student->course }}

                                    </span>

                                @else

                                    <span style="color:#94a3b8;">
                                        -
                                    </span>

                                @endif

                            </td>


                            <!-- Status -->

                            <td>

                                @if($student->status === 'active')

                                    <span class="status-badge active-status">
                                        ● Active
                                    </span>

                                @else

                                    <span class="status-badge inactive-status">
                                        ● Inactive
                                    </span>

                                @endif

                            </td>


                            <!-- Actions -->

                            <td>

                                <div class="action-buttons">

                                    <!-- View -->

                                    <a
                                        href="{{ route('students.show', $student) }}"
                                        class="action-btn view-btn"
                                        title="View Student"
                                    >
                                        👁
                                    </a>


                                    <!-- Edit -->

                                    <a
                                        href="{{ route('students.edit', $student) }}"
                                        class="action-btn edit-btn"
                                        title="Edit Student"
                                    >
                                        ✎
                                    </a>


                                    <!-- Delete -->

                                    <form
                                        action="{{ route('students.destroy', $student) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this student?')"
                                        style="display:inline;"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete-btn"
                                            title="Delete Student"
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


        <!-- Pagination -->

        @if($students->hasPages())

            <div
                style="
                    padding:20px 24px;
                    border-top:1px solid #e5e7eb;
                "
            >

                {{ $students->links() }}

            </div>

        @endif


    @else

        <!-- Empty -->

        <div class="empty-state">

            <div class="empty-icon">
                👨‍🎓
            </div>

            <h5>
                No Students Found
            </h5>

            <p>
                There are no students matching your search.
            </p>

            <a
                href="{{ route('students.create') }}"
                class="add-student-btn"
            >
                + Add Student
            </a>

        </div>

    @endif

</div>
```

</div>

@endsection
