@extends('layouts.app')

@section('title', 'Generate Reports')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
            </a>

            <div class="card shadow-sm">
                <div class="card-header-spup card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Generate End-of-Semester Report
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.reports.generate') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-bold">Report Type</label>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-check card p-3 h-100">
                                        <input class="form-check-input" type="radio" name="report_type" id="cleared" value="cleared" checked>
                                        <label class="form-check-label" for="cleared">
                                            <i class="bi bi-award text-success fs-4 d-block mb-2"></i>
                                            <strong>Cleared Students</strong>
                                            <br>
                                            <small class="text-muted">Students who completed required hours</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check card p-3 h-100">
                                        <input class="form-check-input" type="radio" name="report_type" id="all" value="all">
                                        <label class="form-check-label" for="all">
                                            <i class="bi bi-people text-primary fs-4 d-block mb-2"></i>
                                            <strong>All Students</strong>
                                            <br>
                                            <small class="text-muted">Complete list with progress</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check card p-3 h-100">
                                        <input class="form-check-input" type="radio" name="report_type" id="pending" value="pending">
                                        <label class="form-check-label" for="pending">
                                            <i class="bi bi-hourglass-split text-warning fs-4 d-block mb-2"></i>
                                            <strong>In Progress</strong>
                                            <br>
                                            <small class="text-muted">Students with incomplete hours</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="course" class="form-label fw-bold">Filter by Course</label>
                            <select class="form-select" name="course" id="course">
                                <option value="">All Courses</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course }}">{{ $course }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Leave empty to include all courses</small>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            The report will be generated as a PDF file and downloaded automatically.
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-spup btn-lg">
                                <i class="bi bi-download me-2"></i>Generate & Download PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
