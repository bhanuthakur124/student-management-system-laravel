<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Course - StudentMS</title>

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

        .page-header h1 {
            font-size: 27px;
        }

        .subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-top: 6px;
        }

        /* Card */

        .card {
            background: white;
            border-radius: 14px;
            padding: 30px;
            max-width: 950px;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
        }

        /* Form */

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }

        label span {
            color: #dc2626;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: white;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.10);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        /* Buttons */

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 28px;
            padding-top: 22px;
            border-top: 1px solid #eee;
        }

        .btn {
            border: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            display: inline-block;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #d1d5db;
        }

        /* Responsive */

        @media (max-width: 700px) {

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

            .grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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

            <h2>Edit Course</h2>

            <div class="admin">
                👤 Admin
            </div>

        </header>


        <!-- Content -->

        <section class="content">

            <div class="page-header">

                <div>

                    <h1>
                        Edit Course
                    </h1>

                    <div class="subtitle">
                        Update the course information below.
                    </div>

                </div>

            </div>


            <div class="card">

                <form
                    action="{{ route('courses.update', $course) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')


                    <div class="grid">

                        <!-- Course Code -->

                        <div class="form-group">

                            <label>
                                Course Code <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="course_code"
                                value="{{ old('course_code', $course->course_code) }}"
                                placeholder="e.g. CSE101"
                            >

                            @error('course_code')
                                <span class="error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Course Name -->

                        <div class="form-group">

                            <label>
                                Course Name <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="course_name"
                                value="{{ old('course_name', $course->course_name) }}"
                                placeholder="e.g. B.Tech Computer Science"
                            >

                            @error('course_name')
                                <span class="error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Duration -->

                        <div class="form-group">

                            <label>
                                Duration (Years)
                            </label>

                            <input
                                type="number"
                                name="duration_years"
                                value="{{ old('duration_years', $course->duration_years) }}"
                                min="1"
                                max="10"
                                placeholder="e.g. 4"
                            >

                            @error('duration_years')
                                <span class="error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Fees -->

                        <div class="form-group">

                            <label>
                                Course Fees
                            </label>

                            <input
                                type="number"
                                name="fees"
                                value="{{ old('fees', $course->fees) }}"
                                min="0"
                                step="0.01"
                                placeholder="e.g. 120000"
                            >

                            @error('fees')
                                <span class="error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Status -->

                        <div class="form-group">

                            <label>
                                Status
                            </label>

                            <select name="status">

                                <option
                                    value="active"
                                    {{ old('status', $course->status) == 'active' ? 'selected' : '' }}
                                >
                                    Active
                                </option>

                                <option
                                    value="inactive"
                                    {{ old('status', $course->status) == 'inactive' ? 'selected' : '' }}
                                >
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <span class="error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Description -->

                        <div class="form-group full">

                            <label>
                                Description
                            </label>

                            <textarea
                                name="description"
                                placeholder="Enter course description..."
                            >{{ old('description', $course->description) }}</textarea>

                            @error('description')
                                <span class="error">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>

                    </div>


                    <!-- Buttons -->

                    <div class="buttons">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            💾 Update Course
                        </button>

                        <a
                            href="{{ route('courses.show', $course) }}"
                            class="btn btn-secondary"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>