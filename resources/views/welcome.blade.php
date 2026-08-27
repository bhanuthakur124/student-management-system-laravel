<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>StudentMS - Student Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        /* NAVBAR */
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #2563eb;
        }

        .logo span {
            color: #0f172a;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-links a {
            text-decoration: none;
            color: #475569;
            font-size: 15px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #2563eb;
        }

        .login-btn {
            border: 1px solid #2563eb;
            padding: 10px 18px;
            border-radius: 8px;
            color: #2563eb !important;
        }

        .register-btn {
            background: #2563eb;
            color: white !important;
            padding: 11px 18px;
            border-radius: 8px;
        }

        .register-btn:hover {
            background: #1d4ed8;
        }

        /* HERO */
        .hero {
            min-height: 560px;
            display: flex;
            align-items: center;
            padding: 70px 7%;
            background:
                linear-gradient(135deg, #eff6ff 0%, #ffffff 55%, #eef2ff 100%);
        }

        .hero-content {
            max-width: 700px;
        }

        .badge {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 55px;
            line-height: 1.1;
            margin-bottom: 22px;
            color: #0f172a;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            color: #64748b;
            margin-bottom: 32px;
            max-width: 620px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .primary-btn,
        .secondary-btn {
            text-decoration: none;
            padding: 14px 24px;
            border-radius: 9px;
            font-weight: 700;
            display: inline-block;
        }

        .primary-btn {
            background: #2563eb;
            color: white;
        }

        .primary-btn:hover {
            background: #1d4ed8;
        }

        .secondary-btn {
            background: white;
            color: #2563eb;
            border: 1px solid #cbd5e1;
        }

        /* FEATURES */
        .section {
            padding: 75px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .section-heading h2 {
            font-size: 34px;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .section-heading p {
            color: #64748b;
            font-size: 16px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            transition: 0.25s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        }

        .icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eff6ff;
            border-radius: 12px;
            font-size: 27px;
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 21px;
            margin-bottom: 10px;
            color: #0f172a;
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.6;
        }

        /* STATS */
        .stats {
            background: #0f172a;
            color: white;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            text-align: center;
            padding: 55px 7%;
            gap: 20px;
        }

        .stat h3 {
            font-size: 32px;
            margin-bottom: 7px;
        }

        .stat p {
            color: #94a3b8;
        }

        /* ABOUT */
        .about {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about h2 {
            font-size: 36px;
            margin-bottom: 20px;
            color: #0f172a;
        }

        .about p {
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        .about-box {
            background: #eff6ff;
            border-radius: 18px;
            padding: 40px;
        }

        .about-box h3 {
            color: #1d4ed8;
            margin-bottom: 15px;
            font-size: 24px;
        }

        .about-box p {
            color: #475569;
        }

        /* FOOTER */
        footer {
            background: #020617;
            color: white;
            padding: 35px 7%;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .footer-logo {
            font-size: 22px;
            font-weight: 800;
        }

        .footer-text {
            color: #94a3b8;
            font-size: 14px;
            margin-top: 7px;
        }

        .footer-right {
            color: #94a3b8;
            font-size: 14px;
            text-align: right;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .features {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .about {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 42px;
            }
        }

        @media (max-width: 650px) {
            .navbar {
                padding: 15px 5%;
            }

            .nav-links a:not(.login-btn):not(.register-btn) {
                display: none;
            }

            .hero,
            .section {
                padding-left: 5%;
                padding-right: 5%;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .footer-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .footer-right {
                text-align: left;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">
            Student<span>MS</span>
        </div>

        <div class="nav-links">
            <a href="/">Home</a>
            <a href="#features">Features</a>
            <a href="#about">About</a>

            <a href="{{ route('login') }}" class="login-btn">
                Login
            </a>

            <a href="{{ route('register') }}" class="register-btn">
                Register
            </a>
        </div>

    </nav>


    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">

            <div class="badge">
                🎓 Smart Education Management
            </div>

            <h1>
                Manage Your
                <span>Students</span>
                Smarter.
            </h1>

            <p>
                StudentMS is a modern Student Management System
                designed to simplify student records, courses,
                attendance and academic management in one place.
            </p>

            <div class="hero-buttons">

                <a href="{{ route('login') }}" class="primary-btn">
                    Get Started →
                </a>

                <a href="#features" class="secondary-btn">
                    Explore Features
                </a>

            </div>

        </div>

    </section>


    <!-- FEATURES -->
    <section class="section" id="features">

        <div class="section-heading">

            <h2>Everything You Need</h2>

            <p>
                Powerful features for administrators, teachers and students.
            </p>

        </div>


        <div class="features">

            <div class="feature-card">

                <div class="icon">👨‍💼</div>

                <h3>Admin Management</h3>

                <p>
                    Manage students, courses and attendance
                    from a centralized administration dashboard.
                </p>

            </div>


            <div class="feature-card">

                <div class="icon">👨‍🏫</div>

                <h3>Teacher Portal</h3>

                <p>
                    Teachers can view their assigned courses,
                    students and attendance information.
                </p>

            </div>


            <div class="feature-card">

                <div class="icon">🎓</div>

                <h3>Student Portal</h3>

                <p>
                    Students can access their courses,
                    attendance and academic information.
                </p>

            </div>

        </div>

    </section>


    <!-- STATS -->
    <section class="stats">

        <div class="stat">
            <h3>3</h3>
            <p>User Roles</p>
        </div>

        <div class="stat">
            <h3>24/7</h3>
            <p>System Access</p>
        </div>

        <div class="stat">
            <h3>100%</h3>
            <p>Centralized Management</p>
        </div>

        <div class="stat">
            <h3>1</h3>
            <p>Complete Platform</p>
        </div>

    </section>


    <!-- ABOUT -->
    <section class="section" id="about">

        <div class="about">

            <div>

                <h2>
                    Built for Modern Education
                </h2>

                <p>
                    StudentMS provides a simple and organized
                    way to manage academic information.
                </p>

                <p>
                    From student registration and course management
                    to attendance tracking, everything is available
                    through a clean and easy-to-use interface.
                </p>

            </div>


            <div class="about-box">

                <h3>
                    🚀 StudentMS
                </h3>

                <p>
                    A complete Student Management System
                    built with Laravel to demonstrate real-world
                    role-based application development.
                </p>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer>

        <div class="footer-content">

            <div>

                <div class="footer-logo">
                    StudentMS
                </div>

                <div class="footer-text">
                    Student Management System
                </div>

            </div>


            <div class="footer-right">

                © 2026 StudentMS. All Rights Reserved.<br>

                Developed by <strong>Bhanupratap Singh</strong>

            </div>

        </div>

    </footer>

</body>
</html>

