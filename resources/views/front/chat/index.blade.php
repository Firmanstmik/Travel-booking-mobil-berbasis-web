@extends('layouts.app')

@section('title', 'My Chats')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 d-md-block bg-dark sidebar">
            <div class="position-sticky pt-3">
                <div class="text-center mb-4">
                    <i class="fas fa-user-circle fa-3x text-white mb-2"></i>
                    <h6 class="text-white">{{ auth()->user()->name }}</h6>
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white active" href="{{ route('chat.index') }}">
                            <i class="fas fa-comments me-2"></i>All Chats
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('homepage') }}">
                            <i class="fas fa-home me-2"></i>Home
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">My Chats</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <span class="badge bg-primary me-2">{{ $bookings->count() }} Active Conversations</span>
                </div>
            </div>

            @if($bookings->count() > 0)
                <div class="row">
                    @foreach($bookings as $booking)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card h-100 chat-card" onclick="openChat({{ $booking->id }})">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-circle bg-primary text-white">
                                            {{ substr($booking->driver->name ?? 'D', 0, 1) }}
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">{{ $booking->driver->name ?? 'Driver' }}</h6>
                                        <small class="text-muted">Driver</small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if($booking->chats->count() > 0)
                                            <span class="badge bg-{{ $booking->chats->where('receiver_id', auth()->id())->where('receiver_type', 'user')->where('is_read', false)->count() > 0 ? 'danger' : 'secondary' }}">
                                                {{ $booking->chats->where('receiver_id', auth()->id())->where('receiver_type', 'user')->where('is_read', false)->count() }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mb-2">
                                    <strong>{{ $booking->car->full_name ?? 'Vehicle' }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $booking->formatted_pickup_date }}</small>
                                </div>
                                
                                @if($booking->chats->count() > 0)
                                    <div class="last-message">
                                        <small class="text-muted">
                                            {{ Str::limit($booking->chats->first()->message, 50) }}
                                        </small>
                                        <br>
                                        <small class="text-muted">
                                            {{ $booking->chats->first()->created_at->diffForHumans() }}
                                        </small>
                                    </div>
                                @else
                                    <div class="text-muted">
                                        <small>No messages yet</small>
                                    </div>
                                @endif
                                
                                <div class="mt-2">
                                    <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'in_progress' ? 'warning' : 'secondary') }}">
                                        {{ $booking->status_label }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No Active Conversations</h4>
                    <p class="text-muted">Your chat conversations will appear here after you make a booking and payment.</p>
                    <a href="{{ route('homepage') }}" class="btn btn-primary">
                        <i class="fas fa-home me-1"></i>Browse Tours & Cars
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.chat-card {
    cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}

.chat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.last-message {
    background-color: #f8f9fa;
    padding: 8px;
    border-radius: 4px;
    border-left: 3px solid #007bff;
}
</style>

<script>
function openChat(bookingId) {
    window.location.href = `/chat/${bookingId}`;
}
</script>
@endsection
