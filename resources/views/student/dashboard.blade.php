@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<!-- Hero Section with Progress -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-1">Welcome, {{ $user->name }}!</h1>
                <p class="mb-0 opacity-75">
                    <i class="bi bi-mortarboard me-1"></i>{{ $user->course }} - {{ $user->year_level }}
                    <span class="mx-2">|</span>
                    <i class="bi bi-card-text me-1"></i>{{ $user->student_id }}
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                @if($stats['is_cleared'])
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                        <i class="bi bi-award-fill me-1"></i>CLEARED
                    </span>
                @else
                    <span class="badge bg-light text-dark fs-6 px-3 py-2">
                        <i class="bi bi-hourglass-split me-1"></i>In Progress
                    </span>
                @endif
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="mt-4">
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">Community Service Progress</span>
                <span class="fw-bold">{{ number_format($stats['verified_hours'], 1) }} / {{ $stats['required_hours'] }} Hours</span>
            </div>
            <div class="progress progress-spup" style="height: 25px; border-radius: 15px;">
                <div class="progress-bar" 
                     role="progressbar" 
                     style="width: {{ $stats['progress_percentage'] }}%;" 
                     aria-valuenow="{{ $stats['progress_percentage'] }}" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                    <span class="fw-bold">{{ $stats['progress_percentage'] }}%</span>
                </div>
            </div>
            @if($stats['pending_hours'] > 0)
                <small class="text-light opacity-75 mt-1 d-block">
                    <i class="bi bi-clock me-1"></i>{{ number_format($stats['pending_hours'], 1) }} hours pending verification
                </small>
            @endif
        </div>
    </div>
</div>

<div class="container pb-5">
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-check-circle text-success fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-0">{{ $stats['verified_count'] }}</h3>
                    <small class="text-muted">Verified Records</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-clock text-warning fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-warning mb-0">{{ $stats['pending_count'] }}</h3>
                    <small class="text-muted">Pending Review</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-x-circle text-danger fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-danger mb-0">{{ $stats['rejected_count'] }}</h3>
                    <small class="text-muted">Rejected</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-clock-history text-info fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-info mb-0">{{ number_format($stats['verified_hours'], 1) }}</h3>
                    <small class="text-muted">Verified Hours</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Service History -->
    <div class="card shadow-sm">
        <div class="card-header-spup card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-journal-text me-2"></i>My Service History
            </h5>
            <span class="badge bg-light text-dark">{{ $stats['total_records'] }} Records</span>
        </div>
        <div class="card-body p-0">
            @if($serviceRecords->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Activity</th>
                                <th>Location</th>
                                <th class="text-center">Hours</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Proof</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($serviceRecords as $record)
                                <tr>
                                    <td>
                                        <span class="fw-medium">{{ $record->service_date->format('M d, Y') }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $record->activity_name }}</strong>
                                        @if($record->description)
                                            <br><small class="text-muted">{{ Str::limit($record->description, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $record->location ?? '-' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ number_format($record->hours_rendered, 1) }} hrs</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-{{ $record->status }}">
                                            <i class="bi bi-{{ $record->status_icon }} me-1"></i>
                                            {{ ucfirst($record->status) }}
                                        </span>
                                        @if($record->isRejected() && $record->rejection_reason)
                                            <br>
                                            <small class="text-danger" title="{{ $record->rejection_reason }}">
                                                <i class="bi bi-info-circle"></i> {{ Str::limit($record->rejection_reason, 30) }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($record->proof_image)
                                            <a href="{{ $record->proof_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-image"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    {{ $serviceRecords->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-journal-x text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3 text-muted">No Service Records Yet</h5>
                    <p class="text-muted">Start logging your community service activities!</p>
                    <a href="{{ route('student.service.create') }}" class="btn btn-spup">
                        <i class="bi bi-plus-circle me-2"></i>Log Your First Service
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="fab-container">
    <a href="{{ route('student.service.create') }}" class="btn btn-spup-gold fab" title="Log New Service">
        <i class="bi bi-plus-lg"></i>
    </a>
</div>
@endsection
