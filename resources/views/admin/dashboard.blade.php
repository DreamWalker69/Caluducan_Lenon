@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">
                <i class="bi bi-speedometer2 text-success me-2"></i>CES Admin Dashboard
            </h2>
            <p class="text-muted">Community Extension Services Management</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Pending Review</h6>
                            <h2 class="fw-bold text-warning mb-0">{{ $stats['pending_count'] }}</h2>
                        </div>
                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                            <i class="bi bi-hourglass-split text-warning fs-3"></i>
                        </div>
                    </div>
                    @if($stats['pending_count'] > 0)
                        <a href="{{ route('admin.verification-queue') }}" class="stretched-link"></a>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Verified Today</h6>
                            <h2 class="fw-bold text-success mb-0">{{ $stats['verified_today'] }}</h2>
                        </div>
                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                            <i class="bi bi-check-circle text-success fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Students</h6>
                            <h2 class="fw-bold text-primary mb-0">{{ $stats['total_students'] }}</h2>
                        </div>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-people text-primary fs-3"></i>
                        </div>
                    </div>
                    <a href="{{ route('admin.students') }}" class="stretched-link"></a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card stat-card shadow-sm border-start border-info border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Cleared Students</h6>
                            <h2 class="fw-bold text-info mb-0">{{ $stats['cleared_students'] }}</h2>
                        </div>
                        <div class="rounded-circle bg-info bg-opacity-10 p-3">
                            <i class="bi bi-award text-info fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Pending Verification Queue -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header-spup card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-list-check me-2"></i>Pending Verification Queue
                    </h5>
                    @if($stats['pending_count'] > 0)
                        <span class="badge bg-warning text-dark">{{ $stats['pending_count'] }} Awaiting</span>
                    @endif
                </div>
                <div class="card-body p-0">
                    @if($pendingRecords->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Student</th>
                                        <th>Activity</th>
                                        <th>Date</th>
                                        <th class="text-center">Hours</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingRecords as $record)
                                        <tr>
                                            <td>
                                                <strong>{{ $record->user->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $record->user->student_id }} | {{ $record->user->course }}</small>
                                            </td>
                                            <td>{{ Str::limit($record->activity_name, 30) }}</td>
                                            <td>{{ $record->service_date->format('M d, Y') }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary">{{ number_format($record->hours_rendered, 1) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.record.show', $record) }}" class="btn btn-sm btn-spup">
                                                    <i class="bi bi-eye me-1"></i>Review
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($pendingRecords->hasPages())
                            <div class="card-footer">
                                {{ $pendingRecords->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                            <h5 class="mt-3 text-success">All Caught Up!</h5>
                            <p class="text-muted">No pending service records to review.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header-spup card-header">
                    <h5 class="mb-0">
                        <i class="bi bi-lightning me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('admin.verification-queue') }}" class="btn btn-outline-warning btn-lg">
                            <i class="bi bi-list-check me-2"></i>Verification Queue
                            @if($stats['pending_count'] > 0)
                                <span class="badge bg-warning text-dark ms-2">{{ $stats['pending_count'] }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.students') }}" class="btn btn-outline-primary btn-lg">
                            <i class="bi bi-people me-2"></i>Manage Students
                        </a>
                        <a href="{{ route('admin.all-records') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-journal-text me-2"></i>All Records
                        </a>
                        <a href="{{ route('admin.reports') }}" class="btn btn-spup btn-lg">
                            <i class="bi bi-file-earmark-pdf me-2"></i>Generate Reports
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>System Information
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="bi bi-calendar3 text-muted me-2"></i>
                            <small>Date: {{ now()->format('F d, Y') }}</small>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-clock text-muted me-2"></i>
                            <small>Time: {{ now()->format('h:i A') }}</small>
                        </li>
                        <li>
                            <i class="bi bi-person-badge text-muted me-2"></i>
                            <small>Logged in as: {{ auth()->user()->name }}</small>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
