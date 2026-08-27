<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Course Details - StudentMS</title>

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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 27px;
        }

        .subtitle {
            color: #6b7280;
            margin-top: 6px;
            font-size: 14px;
        }

        .buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
            max-width: 950px;
        }

        .course-top {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
            margin-bottom: 25px;
        }

        .course-icon {
            width: 70px;
            height: 70px;
            border-radius: 14px;
            background: #eff6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .course-name {
            font-size: 24px;
            font-weight: bold;
        }

        .course-code {
            color: #2563eb;
            margin-top: 5px;
            font-size: 14px;
            font-weight: 600;
        }

        .status {
            display: inline-block;
            margin-top: 8px;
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

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail {
            background: #f8fafc;
            padding: 18px;
            border-radius: 10px;
        }

        .detail-label {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 600;
        }

        .description-box {
            margin-top: 20px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 10px;
        }

        .description-box p {
            margin-top: 8px;
            color: #4b5563;
            line-height: 1.6;
        }

        @media (max-width: 650px) {

            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .content {
                padding: 15px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="layout">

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


    <main class="main">

        <header class="navbar">

            <h2>Course Details</h2>

            <div class="admin">
                👤 Admin
            </div>

        </header>


        <section class="content">

            <div class="header">

                <div>
                    <h1>Course Details</h1>

                    <div class="subtitle">
                        View complete information about this course.
                    </div>
                </div>

                <div class="buttons">

                    <a
                        href="{{ route('courses.index') }}"
                        class="btn btn-secondary"
                    >
                        ← Back
                    </a>

                    <a
                        href="{{ route('courses.edit', $course) }}"
                        class="btn btn-primary"
                    >
                        ✏️ Edit Course
                    </a>

                </div>

            </div>


            <div class="card">

                <div class="course-top">

                    <div class="course-icon">
                        📚
                    </div>

                    <div>

                        <div class="course-name">
                            {{ $course->course_name }}
                        </div>

                        <div class="course-code">
                            {{ $course->course_code }}
                        </div>

                        <span class="status {{ $course->status }}">
                            {{ ucfirst($course->status) }}
                        </span>

                    </div>

                </div>


                <div class="details">

                    <div class="detail">

                        <div class="detail-label">
                            Course Code
                        </div>

                        <div class="detail-value">
                            {{ $course->course_code }}
                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Course Name
                        </div>

                        <div class="detail-value">
                            {{ $course->course_name }}
                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Duration
                        </div>

                        <div class="detail-value">

                            {{ $course->duration_years
                                ? $course->duration_years . ' Years'
                                : '-' }}

                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Course Fees
                        </div>

                        <div class="detail-value">

                            {{ $course->fees
                                ? '₹ ' . number_format($course->fees, 2)
                                : '-' }}

                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Status
                        </div>

                        <div class="detail-value">
                            {{ ucfirst($course->status) }}
                        </div>

                    </div>


                    <div class="detail">

                        <div class="detail-label">
                            Created
                        </div>

                        <div class="detail-value">

                            {{ $course->created_at
                                ? $course->created_at->format('d M Y')
                                : '-' }}

                        </div>

                    </div>

                </div>


                <div class="description-box">

                    <div class="detail-label">
                        Description
                    </div>

                    <p>
                        {{ $course->description ?: 'No description available.' }}
                    </p>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>