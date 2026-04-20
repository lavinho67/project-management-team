@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">📋 Notifikasi Deadline Task</h1>
            <p class="text-gray-600 mt-1">Kelola semua notifikasi deadline task Anda di sini</p>
        </div>
        
        @if($notifications->total() > 0 && $unreadCount > 0)
            <form action="{{ route('notifications.mark-all-deadline-read') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition font-semibold">
                    ✓ Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    <!-- Info Badge -->
    @if($unreadCount > 0)
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4 flex items-center gap-3">
            <span class="inline-block w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
            <p class="text-red-800">
                <strong>{{ $unreadCount }}</strong> notifikasi belum dibaca yang memerlukan perhatian Anda
            </p>
        </div>
    @endif

    <!-- Empty State -->
    @if($notifications->isEmpty())
        <div class="bg-gray-100 border border-gray-300 rounded-lg p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
            </svg>
            <p class="text-gray-600 text-lg font-semibold">Tidak ada notifikasi deadline</p>
            <p class="text-gray-500 mt-2">Anda tidak memiliki task dengan deadline yang akan datang</p>
        </div>
    @else
        <!-- Notifications List -->
        <div class="space-y-4">
            @forelse($notifications as $notification)
                @php
                    $data = $notification->data;
                    $isH0 = $notification->type === 'task_deadline_h0';
                    $isRead = $notification->is_read;
                    
                    // Styling berdasarkan status
                    $bgClass = $isRead ? 'bg-gray-50 border-gray-200' : 'bg-white border-red-300 shadow-md';
                    $badgeClass = $isH0 ? 'bg-red-100 text-red-800 border border-red-300' : 'bg-orange-100 text-orange-800 border border-orange-300';
                    $borderColor = $isH0 ? 'border-l-red-500' : 'border-l-orange-500';
                @endphp
                
                <div class="border-l-4 {{ $borderColor }} rounded-lg shadow-sm hover:shadow-md transition {{ $bgClass }} p-5">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <!-- Badge Section -->
                            <div class="flex items-center gap-3 mb-3">
                                <!-- Status Badge: H-0 atau H-1 -->
                                <span class="inline-block px-3 py-1 text-xs font-bold {{ $badgeClass }} rounded-full">
                                    @if($isH0)
                                        🔴 HARI INI
                                    @else
                                        🟠 BESOK
                                    @endif
                                </span>
                                
                                <!-- Unread Indicator -->
                                @if(!$isRead)
                                    <div class="flex items-center gap-1">
                                        <span class="inline-block w-3 h-3 bg-red-500 rounded-full animate-pulse"></span>
                                        <span class="text-xs font-semibold text-red-600">BELUM DIBACA</span>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-500">Dibaca</span>
                                @endif
                            </div>

                            <!-- Task Title -->
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                📌 {{ $data['task_title'] ?? $notification->title }}
                            </h3>

                            <!-- Notification Message -->
                            <p class="text-gray-700 mb-4 leading-relaxed">
                                {{ $notification->message }}
                            </p>

                            <!-- Additional Information -->
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm mb-4 bg-gray-50 p-3 rounded border border-gray-200">
                                <!-- Deadline Info -->
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">📅</span>
                                    <div>
                                        <p class="text-gray-600 text-xs">Deadline</p>
                                        <p class="font-semibold text-gray-900">
                                            {{ \Carbon\Carbon::parse($data['deadline'])->format('d M Y') }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Project Info -->
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">📌</span>
                                    <div>
                                        <p class="text-gray-600 text-xs">Project</p>
                                        <p class="font-semibold text-gray-900 truncate">
                                            {{ $data['project_name'] ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Priority Info -->
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">⭐</span>
                                    <div>
                                        <p class="text-gray-600 text-xs">Priority</p>
                                        <span class="inline-block px-2 py-1 rounded text-xs font-semibold
                                            @if($data['priority'] === 'high')
                                                bg-red-100 text-red-800
                                            @elseif($data['priority'] === 'medium')
                                                bg-yellow-100 text-yellow-800
                                            @else
                                                bg-blue-100 text-blue-800
                                            @endif">
                                            {{ ucfirst($data['priority'] ?? 'N/A') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Time Until Deadline -->
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">⏱️</span>
                                    <div>
                                        <p class="text-gray-600 text-xs">Sisa Waktu</p>
                                        <p class="font-semibold text-gray-900">
                                            @if($isH0)
                                                <span class="text-red-600">Hari ini! ⚠️</span>
                                            @else
                                                <span class="text-orange-600">Besok</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col gap-2 ml-4">
                            <!-- View Task Button -->
                            <a href="{{ $notification->action_url }}" 
                               class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-blue-500 hover:bg-blue-600 text-white transition font-semibold" 
                               title="Lihat Task Detail"
                               target="_blank">
                                👁️
                            </a>

                            <!-- Mark as Read/Unread Button -->
                            <form action="{{ route('notifications.toggle-read', $notification->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                        class="w-10 h-10 rounded-lg text-white transition font-semibold
                                        @if($isRead)
                                            bg-gray-400 hover:bg-gray-500
                                        @else
                                            bg-green-500 hover:bg-green-600
                                        @endif" 
                                        title="{{ $isRead ? 'Tandai Belum Dibaca' : 'Tandai Dibaca' }}">
                                    {{ $isRead ? '✗' : '✓' }}
                                </button>
                            </form>

                            <!-- Delete Button -->
                            <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus notifikasi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-10 h-10 rounded-lg bg-red-500 hover:bg-red-600 text-white transition font-semibold" 
                                        title="Hapus Notifikasi">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Divider dengan waktu notifikasi -->
                    <div class="mt-3 pt-3 border-t border-gray-200 flex justify-between items-center">
                        <p class="text-xs text-gray-500">
                            📨 {{ $notification->created_at->diffForHumans() }}
                        </p>
                        @if(!$isRead)
                            <span class="inline-block px-2 py-1 bg-red-50 text-red-700 text-xs font-semibold rounded">
                                Perlu Tindakan
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center py-8">Tidak ada notifikasi untuk ditampilkan</p>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $notifications->links() }}
        </div>
    @endif

    <!-- Helper Info Box -->
    <div class="mt-12 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="font-semibold text-blue-900 mb-2">💡 Panduan Notifikasi Deadline</h3>
        <ul class="text-sm text-blue-800 space-y-1 ml-4">
            <li>🔴 <strong>HARI INI (H-0):</strong> Task harus diselesaikan hari ini - prioritas tertinggi</li>
            <li>🟠 <strong>BESOK (H-1):</strong> Task deadline besok - segera mulai pengerjaan</li>
            <li>✓ <strong>Tandai Dibaca:</strong> Tandai notifikasi sudah diperhatikan</li>
            <li>👁️ <strong>Lihat Task:</strong> Buka halaman detail task untuk informasi lengkap</li>
        </ul>
    </div>
</div>

<!-- Custom Styles -->
<style>
    /* Styling untuk notifikasi merah */
    .notification-urgent {
        background: linear-gradient(135deg, #fee 0%, #fdd 100%);
        border-left: 4px solid #dc2626;
    }

    .notification-high {
        background: linear-gradient(135deg, #fef3 0%, #feed 100%);
        border-left: 4px solid #f97316;
    }

    /* Animate pulse untuk badge */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: .5;
        }
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    /* Smooth transition untuk hover */
    .transition {
        transition: all 0.3s ease;
    }
</style>
@endsection
