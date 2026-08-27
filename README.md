# 🎓 Student Management System

A role-based Student Management System built with Laravel that helps manage students, teachers, courses, and attendance through a simple and user-friendly web interface.

## 🚀 Features

- User authentication
- Role-based dashboard
- Admin dashboard
- Teacher dashboard
- Student management
- Add, edit, view and delete students
- Course management
- Student attendance management
- Teacher-specific student and course views
- Responsive user interface
- MySQL database integration

## 👥 User Roles

### Admin
- Manage students
- Manage teachers
- Manage courses
- View system information
- Access admin dashboard

### Teacher
- View assigned courses
- View students
- Manage attendance
- Access teacher dashboard

### Student
- View student information
- View courses
- View attendance information

## 🛠️ Technologies Used

- Laravel
- PHP
- MySQL
- Blade
- HTML
- CSS
- JavaScript
- Tailwind CSS
- Vite

## 📂 Project Structure

```text
app/
├── Http/
├── Models/

database/
├── migrations/
└── seeders/

resources/
├── views/
│   ├── students/
│   ├── teacher/
│   ├── dashboard.blade.php
│   └── teacher-dashboard.blade.php
└── css/

routes/
├── web.php
├── auth.php
└── console.php
