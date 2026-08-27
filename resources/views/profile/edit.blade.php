@extends('layouts.app')

@section('title', 'My Profile - StudentMS')

@section('content')

<style>
    .profile-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .profile-header {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .profile-header h1 {
        margin: 0 0 8px;
        font-size: 28px;
        color: #222;
    }

    .profile-header p {
        margin: 0;
        color: #666;
    }

    .profile-card {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .profile-row {
        display: grid;
        grid-template-columns: 180px 1fr;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .profile-row:last-child {
        border-bottom: none;
    }

    .label {
        font-weight: bold;
        color: #555;
    }

    .value {
        color: #222;
    }

    .back-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 18px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        border-radius: 6px;
    }

    @media (max-width: 600px) {
        .profile-row {
            grid-template-columns: 1fr;
            gap: 5px;
        }
    }
</style>

<div class="profile-container">

    <div class="profile-header">
        <h1>👤 My Profile</h1>

        <p>
            Your student profile information
        </p>
    </div>

    <div class="profile-card">

        <div class="profile-row">
            <div class="label">Name</div>
            <div class="value">
                {{ $user->name }}
            </div>
        </div>

        <div class="profile-row">
            <div class="label">Email</div>
            <div class="value">
                {{ $user->email }}
            </div>
        </div>

        <div class="profile-row">
            <div class="label">Role</div>
            <div class="value">
                {{ ucfirst($user->role) }}
            </div>
        </div>

        @if($user->student)

            <div class="profile-row">
                <div class="label">Student ID</div>
                <div class="value">
                    {{ $user->student->student_id }}
                </div>
            </div>

            <div class="profile-row">
                <div class="label">Full Name</div>
                <div class="value">
                    {{ $user->student->first_name }}
                    {{ $user->student->last_name }}
                </div>
            </div>

            <div class="profile-row">
                <div class="label">Phone</div>
                <div class="value">
                    {{ $user->student->phone ?? 'N/A' }}
                </div>
            </div>

            <div class="profile-row">
                <div class="label">Gender</div>
                <div class="value">
                    {{ $user->student->gender ? ucfirst($user->student->gender) : 'N/A' }}
                </div>
            </div>

            <div class="profile-row">
                <div class="label">Course</div>
                <div class="value">
                    {{ $user->student->course ?? 'N/A' }}
                </div>
            </div>

            <div class="profile-row">
                <div class="label">Admission Date</div>
                <div class="value">
                    {{ $user->student->admission_date?->format('d M Y') ?? 'N/A' }}
                </div>
            </div>

            <div class="profile-row">
                <div class="label">City</div>
                <div class="value">
                    {{ $user->student->city ?? 'N/A' }}
                </div>
            </div>

            <div class="profile-row">
                <div class="label">State</div>
                <div class="value">
                    {{ $user->student->state ?? 'N/A' }}
                </div>
            </div>

        @endif

    </div>

    <a href="{{ route('student.dashboard') }}" class="back-btn">
        ← Back to Dashboard
    </a>

</div>

@endsection