@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--border-dim) !important;">
                    <h5 class="mb-0 fw-bold">System Transmissions</h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-secondary" id="markAllRead">Acknowledge All</button>
                        <form action="{{ route('notifications.clear-all') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="confirmDelete(event, 'Bersihkan semua log transmisi yang sudah dibaca?')">Clear Read Logs</button>
                        </form>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if (session('info'))
                        <div class="alert alert-info">{{ session('info') }}</div>
                    @endif

                    <div class="list-group list-group-flush rounded border" id="notificationList" style="border-color: var(--border-dim) !important;">
                        @forelse ($notifications as $notification)
                            <div class="list-group-item list-group-item-action py-3 {{ $notification->is_read ? '' : 'unread-notification' }}" data-id="{{ $notification->id }}" style="{{ $notification->is_read ? '' : 'background-color: rgba(56, 189, 248, 0.05) !important; border-left: 3px solid var(--accent-primary) !important;' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center mb-1">
                                            @if($notification->type == 'invitation' && ($notification->data['status'] ?? '') == 'pending')
                                                <i class="fas fa-envelope text-primary me-2"></i>
                                            @elseif($notification->type == 'invitation' && ($notification->data['status'] ?? '') == 'accepted')
                                                <i class="fas fa-check-circle text-success me-2"></i>
                                            @elseif($notification->type == 'invitation' && ($notification->data['status'] ?? '') == 'declined')
                                                <i class="fas fa-times-circle text-danger me-2"></i>
                                            @else
                                                <i class="fas fa-bell text-secondary me-2"></i>
                                            @endif
                                            <h6 class="mb-0 fw-bold" style="{{ $notification->is_read ? 'color: var(--text-secondary);' : 'color: var(--text-primary);' }}">{{ $notification->title }}</h6>
                                        </div>
                                        <p class="mb-1 text-secondary small">{{ $notification->message }}</p>
                                        @if($notification->fromUser)
                                            <small class="text-secondary opacity-75">From: <span style="color: var(--accent-primary);">{{ $notification->fromUser->name }}</span></small> |
                                        @endif
                                        <small class="text-secondary opacity-75">
                                            @if($notification->created_at->isToday())
                                                {{ $notification->created_at->format('H:i') }}
                                            @else
                                                {{ $notification->created_at->format('d/m/Y') }}
                                            @endif
                                        </small>
                                    </div>
                                    <div class="ms-3 d-flex align-items-center gap-2">
                                        @if ($notification->type == 'invitation')
                                            @php
                                                $invitationStatus = $notification->data['status'] ?? 'pending';
                                            @endphp
                                            @if ($invitationStatus == 'pending')
                                                <a href="{{ route('notifications.accept', $notification->id) }}" class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-check me-1"></i> Accept
                                                </a>
                                                <a href="{{ route('notifications.decline', $notification->id) }}" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-times me-1"></i> Decline
                                                </a>
                                            @elseif ($invitationStatus == 'accepted')
                                                <span class="badge" style="background: rgba(74, 222, 128, 0.1); color: var(--accent-success); border: 1px solid rgba(74, 222, 128, 0.3);"><i class="fas fa-check-circle me-1"></i> Accepted</span>
                                            @elseif ($invitationStatus == 'declined')
                                                <span class="badge" style="background: rgba(248, 113, 113, 0.1); color: var(--accent-danger); border: 1px solid rgba(248, 113, 113, 0.3);"><i class="fas fa-times-circle me-1"></i> Declined</span>
                                            @endif
                                        @endif
                                        @if (!$notification->is_read)
                                            <button class="btn btn-sm btn-outline-secondary mark-read border-0" title="Acknowledge">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        @endif
                                        <button class="btn btn-sm btn-outline-danger delete-notification border-0" title="Purge Record">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center p-5">
                                <i class="fas fa-satellite-dish fa-3x text-secondary mb-3 opacity-50"></i>
                                <p class="text-secondary">No incoming transmissions.</p>
                            </div>
                        @endforelse
                    </div>
                    
                    <div class="mt-3">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
 
@push('scripts')
<script>
    document.querySelectorAll('.mark-read').forEach(btn => {
        btn.addEventListener('click', function() {
            const item = this.closest('.list-group-item');
            const id = item.dataset.id;
            
            fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    item.classList.remove('list-group-item-primary');
                    this.remove();
                }
            });
        });
    });

    document.querySelectorAll('.delete-notification').forEach(btn => {
        btn.addEventListener('click', function() {
            askConfirm('Hapus catatan transmisi ini dari memori tetap?').then(result => {
                if (!result.isConfirmed) return;
                
                const item = this.closest('.list-group-item');
                const id = item.dataset.id;
                
                fetch(`/notifications/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        item.remove();
                        if(document.querySelectorAll('.list-group-item').length === 0) {
                            location.reload();
                        }
                    }
                });
            });
        });
    });

    document.getElementById('markAllRead')?.addEventListener('click', function() {
        fetch('/notifications/read-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                location.reload();
            }
        });
    });
</script>
@endpush
@endsection