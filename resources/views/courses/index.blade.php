<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Courses - StudentMS</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #1f2937;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */

        .sidebar {
            width: 240px;
            background: #111827;
            color: white;
            padding: 25px 15px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
            padding: 0 15px;
            margin-bottom: 35px;
        }

        .menu a {
            display: block;
            color: #d1d5db;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        .menu a:hover,
        .menu a.active {
            background: #2563eb;
            color: white;
        }

        /* Main */

        .main {
            margin-left: 240px;
            width: calc(100% - 240px);
        }

        .navbar {
            height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 30px;
        }

        .navbar h2 {
            font-size: 20px;
        }

        .admin {
            color: #4b5563;
        }

        .content {
            padding: 30px;
        }

        /* Header */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-title h1 {
            font-size: 27px;
            margin-bottom: 6px;
        }

        .page-title p {
            color: #6b7280;
            font-size: 14px;
        }

        /* Button */

        .btn {
            display: inline-block;
            border: none;
            text-decoration: none;
            cursor: pointer;

            padding: 10px 17px;

            border-radius: 8px;

            font-size: 14px;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        /* Success */

        .success {
            background: #dcfce7;
            color: #166534;

            padding: 13px 16px;

            border-radius: 8px;

            margin-bottom: 20px;

            border: 1px solid #bbf7d0;
        }

        /* Table */

        .table-card {
            background: white;

            border-radius: 14px;

            box-shadow: 0 4px 18px rgba(0,0,0,.06);

            overflow: hidden;
        }

        .table-header {
            padding: 20px 22px;

            border-bottom: 1px solid #eee;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            font-size: 17px;
        }

        .course-count {
            color: #6b7280;
            font-size: 13px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 16px 20px;

            text-align: left;

            border-bottom: 1px solid #f0f0f0;
        }

        th {
            background: #f8fafc;

            color: #6b7280;

            font-size: 12px;

            text-transform: uppercase;

            letter-spacing: .5px;
        }

        td {
            font-size: 14px;
        }

        tr:hover {
            background: #fafcff;
        }

        /* Course Code */

        .course-code {
            font-weight: bold;
            color: #2563eb;
        }

        .course-name {
            font-weight: 600;
        }

        .description {
            color: #6b7280;
            max-width: 300px;
        }

        /* Status */

        .status {
            display: inline-block;

            padding: 5px 11px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: 600;
        }

        .active {
            background: #dcfce7;
            color: #166534;
        }

        .inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Actions */

        .actions {
            display: flex;
            gap: 7px;
        }

        .btn-small {
            padding: 7px 11px;

            border-radius: 6px;

            font-size: 12px;

            text-decoration: none;

            font-weight: 600;
        }

        .btn-view {
            background: #eff6ff;
            color: #2563eb;
        }

        .btn-edit {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;

            border: none;

            cursor: pointer;
        }

        /* Empty */

        .empty {
            text-align: center;

            padding: 60px 20px;

            color: #6b7280;
        }

        .empty-icon {
            font-size: 45px;

            margin-bottom: 15px;
        }

        /* Pagination */

        .pagination {
            padding: 20px;
        }

        /* Responsive */

        @media (max-width: 800px) {

            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                width: calc(100% - 200px);
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 650px) {

            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .page-header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- Sidebar -->

    <aside class="sidebar">

        <div class="logo">
            🎓 StudentMS
        </div>

        <nav class="menu">

            <a href="{{ route('dashboard') }}">
                📊 Dashboard
            </a>

            <a href="{{ route('students.index') }}">
                👨‍🎓 Students
            </a>

            <a href="{{ route('courses.index') }}" class="active">
                📚 Courses
            </a>

            <a href="#">
                📝 Attendance
            </a>

            <a href="#">
                ⚙️ Settings
            </a>

        </nav>

    </aside>


    <!-- Main -->

    <main class="main">

        <!-- Navbar -->

        <header class="navbar">

            <h2>Courses</h2>

            <div class="admin">
                👤 Admin
            </div>

        </header>


        <!-- Content -->

        <section class="content">

            <!-- Page Header -->

            <div class="page-header">

                <div class="page-title">

                    <h1>Courses</h1>

                    <p>
                        Manage all courses offered by the institution.
                    </p>

                </div>

                <a
                    href="{{ route('courses.create') }}"
                    class="btn btn-primary"
                >
                    + Add Course
                </a>

            </div>


            <!-- Success Message -->

            @if(session('success'))

                <div class="success">
                    ✅ {{ session('success') }}
                </div>

            @endif


            <!-- Table Card -->

            <div class="table-card">

                <div class="table-header">

                    <h3>All Courses</h3>

                    <span class="course-count">
                        {{ $courses->total() }} Courses
                    </span>

                </div>


                <div class="table-container">

                    <table>

                        <thead>

                            <tr>

                                <th>Code</th>

                                <th>Course Name</th>

                                <th>Description</th>

                                <th>Duration</th>

                                <th>Fees</th>

                                <th>Status</th>

                                <th>Actions</th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($courses as $course)

                                <tr>

                                    <td>
                                        <span class="course-code">
                                            {{ $course->course_code }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="course-name">
                                            {{ $course->course_name }}
                                        </span>
                                    </td>

                                    <td>

                                        <span class="description">

                                            {{ $course->description
                                                ? Str::limit($course->description, 45)
                                                : '-' }}

                                        </span>

                                    </td>

                                    <td>
                                        {{ $course->duration_years
                                            ? $course->duration_years . ' Years'
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $course->fees
                                            ? '₹ ' . number_format($course->fees, 2)
                                            : '-' }}
                                    </td>

                                    <td>

                                        <span class="status {{ $course->status }}">

                                            {{ ucfirst($course->status) }}

                                        </span>

                                    </td>

                                    <td>

                                        <div class="actions">

                                            <a
                                                href="{{ route('courses.show', $course) }}"
                                                class="btn-small btn-view"
                                            >
                                                View
                                            </a>

                                            <a
                                                href="{{ route('courses.edit', $course) }}"
                                                class="btn-small btn-edit"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                action="{{ route('courses.destroy', $course) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this course?')"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn-small btn-delete"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7">

                                        <div class="empty">

                                            <div class="empty-icon">
                                                📚
                                            </div>

                                            <h3>
                                                No courses found
                                            </h3>

                                            <p>
                                                Start by adding your first course.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- Pagination -->

                @if($courses->hasPages())

                    <div class="pagination">
                        {{ $courses->links() }}
                    </div>

                @endif

            </div>

        </section>

    </main>

</div>

</body>
</html>