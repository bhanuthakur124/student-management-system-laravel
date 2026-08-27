@extends('layouts.app')

@section('title', 'Settings - StudentMS')

@section('page-title', 'Settings')

@section('content')

<div class="row">

    <!-- Settings Card -->
    <div class="col-lg-8">

        <div class="card section-card">

            <div class="card-body p-4">

                <div class="mb-4">

                    <h4 class="fw-bold mb-1">
                        Application Settings
                    </h4>

                    <p class="text-muted mb-0">
                        Manage your Student Management System settings.
                    </p>

                </div>


                <!-- Application Information -->

                <div class="mb-4">

                    <h6 class="fw-bold">
                        Application Information
                    </h6>

                    <hr>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Application Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="StudentMS"
                                readonly
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Version
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="1.0.0"
                                readonly
                            >

                        </div>

                    </div>

                </div>


                <!-- Administrator -->

                <div class="mb-4">

                    <h6 class="fw-bold">
                        Administrator
                    </h6>

                    <hr>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="Admin"
                                readonly
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Role
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="Administrator"
                                readonly
                            >

                        </div>

                    </div>

                </div>


                <!-- System Information -->

                <div>

                    <h6 class="fw-bold">
                        System Information
                    </h6>

                    <hr>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Framework
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="Laravel 12"
                                readonly
                            >

                        </div>


                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Database
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="MySQL"
                                readonly
                            >

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- About StudentMS -->

    <div class="col-lg-4 mt-4 mt-lg-0">

        <div class="card section-card">

            <div class="card-body p-4 text-center">

                <div
                    class="stat-icon
                    bg-primary bg-opacity-10
                    text-primary
                    mx-auto mb-3"
                >

                    <i class="bi bi-gear-fill"></i>

                </div>


                <h5 class="fw-bold">
                    StudentMS
                </h5>

                <p class="text-muted">
                    Student Management System
                </p>


                <hr>


                <div class="text-start">

                    <p class="mb-2">

                        <i class="bi bi-check-circle text-success me-2"></i>

                        Student Management

                    </p>


                    <p class="mb-2">

                        <i class="bi bi-check-circle text-success me-2"></i>

                        Course Management

                    </p>


                    <p class="mb-2">

                        <i class="bi bi-check-circle text-success me-2"></i>

                        Attendance Management

                    </p>


                    <p class="mb-0">

                        <i class="bi bi-check-circle text-success me-2"></i>

                        Dashboard & Reports

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection