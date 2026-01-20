@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="bi bi-bell text-success me-2"></i>Notifications
            </h2>
            <p class="text-muted mb-0">Stay updated on your service record status</p>
        </div>
        @if($notifications->where('is_read', false)->count() > 0)
            <form action="{{ route('student.notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-success">
                    <i class="bi bi-check-all me-2"></i>Mark All as Read
                </button>
            </form>
        @endif
    </div>

    @if($notifications->count() > 0)
        <div class="card shadow-sm">
            <div class="list-group list-group-flush">
                @foreach($notifications as $notification)
                    <div class="list-group-item {{ !$notification->is_read ? 'bg-light' : '' }}">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0 me-3">
                                <span class="badge bg-{{ $notification->type_color }} p-2 rounded-circle">
                                    <i class="bi bi-{{ $notification->type_icon }}"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <h6 class="mb-1 {{ !$notification->is_read ? 'fw-bold' : '' }}">
                                        {{ $notification->title }}
                                    </h6>
                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 text-muted">{{ $notification->message }}</p>
                                @if(!$notification->is_read)
                                    <form action="{{ route('student.notifications.mark-read', $notification->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-link p-0 text-success">
                                            <i class="bi bi-check me-1"></i>Mark as read
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if($notifications->hasPages())
                <div class="card-footer">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    @else
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-bell-slash text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3 text-muted">No Notifications</h5>
                <p class="text-muted">You're all caught up! Check back later for updates.</p>
            </div>
        </div>
    @endif
</div>
@endsection
