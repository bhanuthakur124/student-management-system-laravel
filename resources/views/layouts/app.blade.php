<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

```
<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    @yield('title', 'StudentMS')
</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<style>

    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        background: #f5f7fb;
        color: #1f2937;
        font-family: Arial, Helvetica, sans-serif;
    }

    /* NAVBAR */

    .student-navbar {
        background: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .nav-container {
        max-width: 1250px;
        margin: auto;
        padding: 0 24px;

        min-height: 70px;

        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .brand {
        text-decoration: none;
        color: #2563eb;

        font-size: 22px;
        font-weight: 800;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-links a {
        text-decoration: none;
        color: #475569;

        padding: 9px 13px;
        border-radius: 8px;

        font-size: 14px;
        font-weight: 600;

        transition: 0.2s;
    }

    .nav-links a:hover {
        background: #eff6ff;
        color: #2563eb;
    }

    .nav-user {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-left: 15px;
    }

    .user-name {
        font-size: 14px;
        font-weight: 600;
        color: #334155;
    }

    .logout-btn {
        border: none;
        background: #fee2e2;
        color: #dc2626;

        padding: 8px 12px;
        border-radius: 7px;

        font-size: 13px;
        font-weight: 600;

        cursor: pointer;
    }

    .logout-btn:hover {
        background: #fecaca;
    }

    /* MAIN */

    .main-container {
        max-width: 1250px;
        margin: auto;
        padding: 30px 24px 50px;
    }

    /* MOBILE */

    @media (max-width: 900px) {

        .nav-container {
            flex-wrap: wrap;
            padding: 15px 20px;
            gap: 12px;
        }

        .nav-links {
            width: 100%;
            overflow-x: auto;
            padding-bottom: 3px;
        }

        .nav-user {
            margin-left: auto;
        }

    }

    @media (max-width: 600px) {

        .main-container {
            padding: 20px 15px 40px;
        }

        .user-name {
            display: none;
        }

    }

</style>
```

</head>

<body>

```
<!-- NAVIGATION -->

<nav class="student-navbar">

    <div class="nav-container">


        <!-- BRAND -->

        <a
            href="{{ route('dashboard') }}"
            class="brand"
        >
            🎓 StudentMS
        </a>


        <!-- LINKS -->

        <div class="nav-links">

            <a href="{{ route('dashboard') }}">
                📊 Dashboard
            </a>

            <a href="{{ route('students.index') }}">
                👨‍🎓 Students
            </a>

            <a href="{{ route('courses.index') }}">
                📚 Courses
            </a>

            <a href="{{ route('attendances.index') }}">
                📝 Attendance
            </a>

        </div>


        <!-- USER -->

        @auth

            <div class="nav-user">

                <span class="user-name">
                    👤 {{ auth()->user()->name }}
                </span>


                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >

                    @csrf

                    <button
                        type="submit"
                        class="logout-btn"
                    >
                        Logout
                    </button>

                </form>

            </div>

        @endauth


    </div>

</nav>


<!-- PAGE CONTENT -->

<main class="main-container">

    @yield('content')

</main>
```

</body>

</html>
