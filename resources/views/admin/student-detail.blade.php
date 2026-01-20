@extends('layouts.app')

@section('title', 'Student Detail - ' . $user->name)

@section('content')
<div class="container-fluid py-4">
    <a href="{{ route('admin.students') }}" class="btn btn-outline-secondary mb-3">
        <i class="bi bi-arrow-left me-2"></i>Back to Students
    </a>

    <div class="row">
        <!-- Student Info Card -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-header-spup card-header text-center py-4">
                    <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-person-fill text-success fs-1"></i>
                    </div>
                    <h4 class="mb-1">{{ $user->name }}</h4>
                    <p class="mb-0 opacity-75">{{ $user->student_id }}</p>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Course:</span>
                            <strong>{{ $user->course }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Year Level:</span>
                            <strong>{{ $user->year_level }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Email:</span>
                            <strong>{{ $user->email }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Registered:</span>
                            <strong>{{ $user->created_at->format('M d, Y') }}</strong>
                        </li>
                    </ul>

                    <hr>

                    <!-- Progress Section -->
                    <h6 class="text-muted mb-3">Service Hours Progress</h6>
                    <div class="text-center mb-3">
                        <h2 class="fw-bold mb-0">{{ number_format($user->verified_hours, 1) }} <small class="text-muted fs-6">/ {{ $user->required_hours }} hrs</small></h2>
                    </div>
                    <div class="progress mb-3" style="height: 15px; border-radius: 10px;">
                        <div class="progress-bar bg-success" style="width: {{ $user->progress_percentage }}%">
                            {{ $user->progress_percentage }}%
                        </div>
                    </div>

                    <div class="text-center">
                        @if($user->is_cleared)
                            <span class="badge bg-success fs-6 px-3 py-2">
                                <i class="bi bi-award-fill me-1"></i>CLEARED
                            </span>
                        @else
                            <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                <i class="bi bi-hourglass-split me-1"></i>{{ $user->required_hours - $user->verified_hours }} hours remaining
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Stats Card -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Summary</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <h4 class="text-success mb-0">{{ $user->serviceRecords()->verified()->count() }}</h4>
                            <small class="text-muted">Verified</small>
                        </div>
                        <div class="col-4">
                            <h4 class="text-warning mb-0">{{ $user->serviceRecords()->pending()->count() }}</h4>
                            <small class="text-muted">Pending</small>
                        </div>
                        <div class="col-4">
                            <h4 class="text-danger mb-0">{{ $user->serviceRecords()->rejected()->count() }}</h4>
                            <small class="text-muted">Rejected</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Records -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-journal-text me-2"></i>Service History
                    </h5>
                    <span class="badge bg-secondary">{{ $serviceRecords->total() }} Records</span>
                </div>
                <div class="card-body p-0">
                    @if($serviceRecords->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Activity</th>
                                        <th class="text-center">Hours</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Proof</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($serviceRecords as $record)
                                        <tr>
                                            <td>{{ $record->service_date->format('M d, Y') }}</td>
                                            <td>
                                                <strong>{{ $record->activity_name }}</strong>
                                                @if($record->location)
                                                    <br><small class="text-muted">{{ $record->location }}</small>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary">{{ number_format($record->hours_rendered, 1) }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-{{ $record->status }}">
                                                    {{ ucfirst($record->status) }}
                                                </span>
                                                @if($record->verifier)
                                                    <br><small class="text-muted">by {{ $record->verifier->name }}</small>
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
                        @if($serviceRecords->hasPages())
                            <div class="card-footer">
                                {{ $serviceRecords->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-journal-x text-muted" style="font-size: 3rem;"></i>
                            <h5 class="mt-3 text-muted">No Service Records</h5>
                            <p class="text-muted">This student hasn't submitted any service records yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
