@extends('layouts.app')

@section('title', 'Edit Student - StudentMS')

@section('page-title', 'Edit Student')

@section('content')

<div class="mb-4">

    <a href="{{ route('students.show', $student) }}"
       class="text-decoration-none text-muted">

        <i class="bi bi-arrow-left me-1"></i>

        Back to Student

    </a>

</div>


<div class="card section-card">

    <!-- Header -->

    <div class="card-header bg-white p-4 border-bottom">

        <div class="d-flex align-items-center">

            <div
                class="bg-warning bg-opacity-10 text-warning rounded-3
                       d-flex align-items-center justify-content-center me-3"
                style="width:48px;height:48px;"
            >

                <i class="bi bi-pencil-square fs-5"></i>

            </div>


            <div>

                <h5 class="fw-bold mb-1">
                    Edit Student
                </h5>

                <p class="text-muted mb-0 small">

                    Update student information

                </p>

            </div>

        </div>

    </div>


    <div class="card-body p-4">


        <!-- Validation Errors -->

        @if($errors->any())

            <div class="alert alert-danger">

                <div class="fw-semibold mb-2">

                    <i class="bi bi-exclamation-triangle-fill me-1"></i>

                    Please fix the following errors:

                </div>


                <ul class="mb-0 ps-4">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            action="{{ route('students.update', $student) }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            <!-- Basic Information -->

            <div class="mb-4">

                <h6 class="fw-bold border-bottom pb-2 mb-4">

                    <i class="bi bi-person me-2 text-primary"></i>

                    Basic Information

                </h6>


                <div class="row g-4">


                    <!-- Student ID -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Student ID

                            <span class="text-danger">*</span>

                        </label>


                        <div class="input-group">

                            <span class="input-group-text bg-light">

                                <i class="bi bi-hash"></i>

                            </span>


                            <input
                                type="text"
                                name="student_id"
                                class="form-control @error('student_id') is-invalid @enderror"
                                value="{{ old('student_id', $student->student_id) }}"
                                placeholder="STU-2026-001"
                            >

                        </div>


                        @error('student_id')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>


                    <!-- Email -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Email

                            <span class="text-danger">*</span>

                        </label>


                        <div class="input-group">

                            <span class="input-group-text bg-light">

                                <i class="bi bi-envelope"></i>

                            </span>


                            <input
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $student->email) }}"
                                placeholder="student@example.com"
                            >

                        </div>


                        @error('email')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>


                    <!-- First Name -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            First Name

                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="text"
                            name="first_name"
                            class="form-control @error('first_name') is-invalid @enderror"
                            value="{{ old('first_name', $student->first_name) }}"
                            placeholder="Enter first name"
                        >


                        @error('first_name')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>


                    <!-- Last Name -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Last Name

                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="text"
                            name="last_name"
                            class="form-control @error('last_name') is-invalid @enderror"
                            value="{{ old('last_name', $student->last_name) }}"
                            placeholder="Enter last name"
                        >


                        @error('last_name')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>


                    <!-- Phone -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Phone

                        </label>


                        <div class="input-group">

                            <span class="input-group-text bg-light">

                                <i class="bi bi-telephone"></i>

                            </span>


                            <input
                                type="text"
                                name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $student->phone) }}"
                                placeholder="Enter phone number"
                            >

                        </div>


                        @error('phone')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>


                    <!-- Gender -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Gender

                        </label>


                        <select
                            name="gender"
                            class="form-select @error('gender') is-invalid @enderror"
                        >

                            <option value="">
                                Select Gender
                            </option>


                            <option
                                value="male"
                                {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}
                            >
                                Male
                            </option>


                            <option
                                value="female"
                                {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}
                            >
                                Female
                            </option>


                            <option
                                value="other"
                                {{ old('gender', $student->gender) == 'other' ? 'selected' : '' }}
                            >
                                Other
                            </option>

                        </select>


                        @error('gender')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            <!-- Academic Information -->

            <div class="mb-4">

                <h6 class="fw-bold border-bottom pb-2 mb-4">

                    <i class="bi bi-mortarboard me-2 text-primary"></i>

                    Academic Information

                </h6>


                <div class="row g-4">


                    <!-- DOB -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Date of Birth

                        </label>


                        <input
                            type="date"
                            name="date_of_birth"
                            class="form-control @error('date_of_birth') is-invalid @enderror"
                            value="{{ old('date_of_birth', optional($student->date_of_birth)->format('Y-m-d')) }}"
                        >


                        @error('date_of_birth')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>


                    <!-- Admission Date -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Admission Date

                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="date"
                            name="admission_date"
                            class="form-control @error('admission_date') is-invalid @enderror"
                            value="{{ old('admission_date', optional($student->admission_date)->format('Y-m-d')) }}"
                        >


                        @error('admission_date')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>


                    <!-- Course -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Course

                        </label>


                        <input
                            type="text"
                            name="course"
                            class="form-control @error('course') is-invalid @enderror"
                            value="{{ old('course', $student->course) }}"
                            placeholder="B.Tech CSE"
                        >


                        @error('course')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>


                    <!-- Status -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Status

                        </label>


                        <select
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                        >

                            <option
                                value="active"
                                {{ old('status', $student->status) == 'active' ? 'selected' : '' }}
                            >
                                Active
                            </option>


                            <option
                                value="inactive"
                                {{ old('status', $student->status) == 'inactive' ? 'selected' : '' }}
                            >
                                Inactive
                            </option>

                        </select>


                        @error('status')

                            <div class="text-danger small mt-1">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            <!-- Address Information -->

            <div class="mb-4">

                <h6 class="fw-bold border-bottom pb-2 mb-4">

                    <i class="bi bi-geo-alt me-2 text-primary"></i>

                    Address Information

                </h6>


                <div class="row g-4">


                    <!-- City -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            City

                        </label>


                        <input
                            type="text"
                            name="city"
                            class="form-control"
                            value="{{ old('city', $student->city) }}"
                            placeholder="Enter city"
                        >

                    </div>


                    <!-- State -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            State

                        </label>


                        <input
                            type="text"
                            name="state"
                            class="form-control"
                            value="{{ old('state', $student->state) }}"
                            placeholder="Enter state"
                        >

                    </div>


                    <!-- Pincode -->

                    <div class="col-md-4">

                        <label class="form-label fw-semibold">

                            Pincode

                        </label>


                        <input
                            type="text"
                            name="pincode"
                            class="form-control"
                            value="{{ old('pincode', $student->pincode) }}"
                            placeholder="201301"
                        >

                    </div>


                    <!-- Address -->

                    <div class="col-12">

                        <label class="form-label fw-semibold">

                            Address

                        </label>


                        <textarea
                            name="address"
                            rows="3"
                            class="form-control"
                            placeholder="Enter complete address"
                        >{{ old('address', $student->address) }}</textarea>

                    </div>

                </div>

            </div>


            <!-- Buttons -->

            <div class="border-top pt-4 d-flex justify-content-end gap-2">


                <a
                    href="{{ route('students.show', $student) }}"
                    class="btn btn-light border px-4"
                >

                    <i class="bi bi-x-lg me-1"></i>

                    Cancel

                </a>


                <button
                    type="submit"
                    class="btn btn-primary px-4"
                >

                    <i class="bi bi-check-lg me-1"></i>

                    Update Student

                </button>

            </div>

        </form>

    </div>

</div>

@endsection