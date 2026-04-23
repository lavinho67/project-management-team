@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mb-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-2">System Transmissions</h1>
            <p class="text-[#6b6860] font-light text-sm">Review your cross-project updates and invitations.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button id="markAllRead" class="bg-white border border-[#E8E4DC] text-[#1a1a18] text-[10px] uppercase tracking-widest font-bold px-4 py-2.5 rounded-sm hover:bg-[#FAFAF8] transition shadow-sm">
                Acknowledge All
            </button>
            <form action="{{ route('notifications.clear-all') }}" method="POST" class="m-0">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-white border border-[#c78b8b] text-[#c78b8b] text-[10px] uppercase tracking-widest font-bold px-4 py-2.5 rounded-sm hover:bg-[#fcf3f3] transition shadow-sm" onclick="confirmDelete(event, 'Bersihkan semua log transmisi yang sudah dibaca?')">
                    Clear Read Logs
                </button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-[#FAFAF8] border border-[#a3b89e] text-[#a3b89e] text-sm px-4 py-3 rounded-sm mb-6 flex items-center gap-2"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="bg-[#fcf3f3] border border-[#c78b8b] text-[#c78b8b] text-sm px-4 py-3 rounded-sm mb-6 flex items-center gap-2"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    @if (session('info'))
        <div class="bg-[#FAFAF8] border border-[#d6ceb5] text-[#8e8771] text-sm px-4 py-3 rounded-sm mb-6 flex items-center gap-2"><i class="fas fa-info-circle"></i> {{ session('info') }}</div>
    @endif

    <div class="bg-white border border-[#E8E4DC] rounded-sm flex flex-col" id="notificationList">
        @forelse ($notifications as $notification)
            <div class="notification-item group border-b border-[#E8E4DC] p-5 last:border-0 transition-colors {{ $notification->is_read ? '' : 'bg-[#FAFAF8]' }}" data-id="{{ $notification->id }}">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="flex items-start gap-4 flex-grow">
                        <!-- Icon Badge -->
                        <div class="notif-icon w-10 h-10 rounded-full border border-[#E8E4DC] shrink-0 flex items-center justify-center {{ $notification->is_read ? 'bg-white text-[#c8c4b8]' : 'bg-[#1a1a18] text-[#FAFAF8]' }}">
                            @if($notification->type == 'invitation' && ($notification->data['status'] ?? '') == 'pending')
                                <i class="fas fa-envelope text-sm"></i>
                            @elseif($notification->type == 'invitation' && ($notification->data['status'] ?? '') == 'accepted')
                                <i class="fas fa-check text-sm"></i>
                            @elseif($notification->type == 'invitation' && ($notification->data['status'] ?? '') == 'declined')
                                <i class="fas fa-times text-sm"></i>
                            @else
                                <i class="fas fa-bell text-sm"></i>
                            @endif
                        </div>
                        
                        <!-- Content -->
                        <div class="flex-grow pt-0.5">
                            <div class="flex items-center gap-2 mb-1">
                                <h6 class="notif-title {{ $notification->is_read ? 'font-medium text-[#6b6860]' : 'font-bold text-[#1a1a18]' }} text-sm m-0">
                                    {{ $notification->title }}
                                </h6>
                            </div>
                            <p class="text-[#6b6860] text-sm mb-3">
                                {{ $notification->message }}
                            </p>
                            
                            <div class="flex flex-wrap items-center gap-3 text-[11px] text-[#9a957e] tracking-wide uppercase">
                                @if($notification->fromUser)
                                    <span>Dari: <strong class="text-[#1a1a18] font-bold">{{ $notification->fromUser->name }}</strong></span>
                                    <span class="text-[#E8E4DC]">|</span>
                                @endif
                                <span class="font-semibold">
                                    @if($notification->created_at->isToday())
                                        HARI INI &bull; {{ $notification->created_at->format('H:i') }}
                                    @else
                                        {{ $notification->created_at->format('d M Y') }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                
                    <!-- Actions -->
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 shrink-0 sm:pt-0 pt-2 border-t sm:border-t-0 border-[#E8E4DC] sm:mt-0 mt-2">
                        @if ($notification->type == 'invitation')
                            @php
                                $invitationStatus = $notification->data['status'] ?? 'pending';
                            @endphp
                            @if ($invitationStatus == 'pending')
                                <div class="flex gap-2 mr-2">
                                    <a href="{{ route('notifications.accept', $notification->id) }}" class="bg-white border border-[#a3b89e] text-[#a3b89e] hover:bg-[#f6f9f6] hover:text-[#7f947a] text-[10px] uppercase tracking-widest font-bold px-3 py-1.5 rounded-sm transition">
                                        <i class="fas fa-check mr-1"></i> Accept
                                    </a>
                                    <a href="{{ route('notifications.decline', $notification->id) }}" class="bg-white border border-[#c78b8b] text-[#c78b8b] hover:bg-[#fcf3f3] hover:text-[#b07878] text-[10px] uppercase tracking-widest font-bold px-3 py-1.5 rounded-sm transition">
                                        <i class="fas fa-times mr-1"></i> Decline
                                    </a>
                                </div>
                            @elseif ($invitationStatus == 'accepted')
                                <span class="bg-[#FAFAF8] text-[#a3b89e] border border-[#E8E4DC] text-[10px] uppercase tracking-widest font-bold px-3 py-1.5 rounded-sm inline-block mr-2"><i class="fas fa-check mr-1"></i> Accepted</span>
                            @elseif ($invitationStatus == 'declined')
                                <span class="bg-[#FAFAF8] text-[#c78b8b] border border-[#E8E4DC] text-[10px] uppercase tracking-widest font-bold px-3 py-1.5 rounded-sm inline-block mr-2"><i class="fas fa-times mr-1"></i> Declined</span>
                            @endif
                        @endif
                        
                        <div class="flex items-center sm:pl-3 sm:border-l border-[#E8E4DC]">
                            @if (!$notification->is_read)
                                <button class="mark-read text-[#9a957e] hover:text-[#1a1a18] p-2 transition bg-transparent hover:bg-[#E8E4DC] rounded-full mr-1" title="Acknowledge">
                                    <i class="fas fa-eye text-xs"></i>
                                </button>
                            @endif
                            <button class="delete-notification text-[#9a957e] hover:text-[#c78b8b] p-2 transition bg-transparent hover:bg-[#fcf3f3] rounded-full" title="Purge Record">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center p-16 flex flex-col items-center justify-center">
                <i class="fas fa-inbox text-4xl text-[#c8c4b8] mb-4"></i>
                <h5 class="text-[#1a1a18] font-serif font-bold text-lg mb-2">Transmisi Sistem Kosong</h5>
                <p class="text-[#6b6860] text-sm">Anda telah meninjau semua pesan dan pembaruan tugas Anda.</p>
            </div>
        @endforelse
    </div>
    
    @if ($notifications->hasPages())
    <div class="mt-8">
        {{ $notifications->links() }}
    </div>
    @endif
</div>

@push('scripts')
<script>
    document.querySelectorAll('.mark-read').forEach(btn => {
        btn.addEventListener('click', function() {
            const item = this.closest('.notification-item');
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
                    item.classList.remove('bg-[#FAFAF8]');
                    
                    const title = item.querySelector('.notif-title');
                    if(title) {
                        title.classList.remove('font-bold', 'text-[#1a1a18]');
                        title.classList.add('font-medium', 'text-[#6b6860]');
                    }
                    
                    const iconBox = item.querySelector('.notif-icon');
                    if(iconBox) {
                        iconBox.classList.remove('bg-[#1a1a18]', 'text-[#FAFAF8]');
                        iconBox.classList.add('bg-white', 'text-[#c8c4b8]');
                    }
                    
                    this.remove();
                }
            });
        });
    });

    document.querySelectorAll('.delete-notification').forEach(btn => {
        btn.addEventListener('click', function() {
            askConfirm('Hapus catatan transmisi ini dari memori permanen?').then(result => {
                if (!result.isConfirmed) return;
                
                const item = this.closest('.notification-item');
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
                        item.classList.add('opacity-0', 'scale-95');
                        setTimeout(() => {
                            item.remove();
                            if(document.querySelectorAll('.notification-item').length === 0) {
                                location.reload();
                            }
                        }, 200);
                    }
                });
            });
        });
    });

    document.getElementById('markAllRead')?.addEventListener('click', function() {
        document.getElementById('markAllRead').innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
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