@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="bi bi-people text-primary me-2"></i>Student Management
            </h2>
            <p class="text-muted mb-0">View and manage all registered students</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <div class="row align-items-center">
                <div class="col">
                    <strong>{{ $students->total() }}</strong> students registered
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Year</th>
                            <th class="text-center">Progress</th>
                            <th class="text-center">Records</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td>
                                    <strong>{{ $student->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $student->student_id }}</small>
                                </td>
                                <td>{{ $student->course }}</td>
                                <td>{{ $student->year_level }}</td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="progress flex-grow-1 me-2" style="width: 100px; height: 8px;">
                                            <div class="progress-bar bg-success" style="width: {{ $student->progress_percentage }}%"></div>
                                        </div>
                                        <small>{{ number_format($student->verified_hours, 1) }}/{{ $student->required_hours }}</small>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $student->total_records }}</span>
                                </td>
                                <td class="text-center">
                                    @if($student->is_cleared)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i>Cleared
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-hourglass-split me-1"></i>In Progress
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.student.detail', $student) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @if($students->hasPages())
            <div class="card-footer">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
