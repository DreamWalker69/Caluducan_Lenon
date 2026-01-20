@extends('layouts.app')

@section('title', 'All Records')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">
                <i class="bi bi-journal-text text-secondary me-2"></i>All Service Records
            </h2>
            <p class="text-muted mb-0">View and filter all service records</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <!-- Filters -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.all-records') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Search Student</label>
                    <input type="text" name="search" class="form-control" placeholder="Name or Student ID" value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="all">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-spup me-2">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('admin.all-records') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Activity</th>
                            <th>Date</th>
                            <th class="text-center">Hours</th>
                            <th class="text-center">Status</th>
                            <th>Verified By</th>
                            <th class="text-center">Proof</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $record)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.student.detail', $record->user) }}" class="text-decoration-none">
                                        <strong>{{ $record->user->name }}</strong>
                                    </a>
                                    <br>
                                    <small class="text-muted">{{ $record->user->student_id }}</small>
                                </td>
                                <td>{{ Str::limit($record->activity_name, 40) }}</td>
                                <td>{{ $record->service_date->format('M d, Y') }}</td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ number_format($record->hours_rendered, 1) }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $record->status }}">
                                        {{ ucfirst($record->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($record->verifier)
                                        {{ $record->verifier->name }}
                                        <br>
                                        <small class="text-muted">{{ $record->verified_at?->format('M d, Y') }}</small>
                                    @else
                                        <span class="text-muted">-</span>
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
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-journal-x text-muted" style="font-size: 3rem;"></i>
                                    <h5 class="mt-3 text-muted">No Records Found</h5>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($records->hasPages())
            <div class="card-footer">
                {{ $records->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
