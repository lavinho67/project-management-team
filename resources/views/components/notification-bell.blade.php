<div x-data="{ open: false }" class="relative inline-block text-left">
    <button @click="open = !open" @click.away="open = false" class="relative text-[#6b6860] hover:text-[#1a1a18] transition focus:outline-none flex items-center justify-center w-8 h-8">
        <i class="fas fa-bell text-lg"></i>
        <span id="notificationCount" class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[8px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-red-500 rounded-full" style="display: none;">
            0
        </span>
    </button>
    
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute right-0 mt-2 w-80 bg-white border border-[#E8E4DC] rounded-sm shadow-lg z-50 overflow-hidden" 
         x-cloak>
        <div class="px-4 py-3 border-b border-[#E8E4DC] flex justify-between items-center bg-[#FAFAF8]">
            <span class="text-[10px] uppercase tracking-widest font-bold text-[#1a1a18]">Transmissions</span>
            <a href="{{ route('notifications.index') }}" class="text-[10px] uppercase tracking-widest text-blue-600 hover:text-blue-800">View All</a>
        </div>
        <div id="notificationDropdownList" class="max-h-80 overflow-y-auto">
            <div class="text-center p-4 text-[#6b6860] text-sm"><i class="fas fa-circle-notch fa-spin mr-2 text-[#E8E4DC]"></i> Interfacing...</div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function loadNotifications() {
        fetch('/notifications/unread')
            .then(response => response.json())
            .then(data => {
                const count = data.count;
                const countBadge = document.getElementById('notificationCount');
                
                if (countBadge) {
                    if (count > 0) {
                        countBadge.style.display = 'inline-flex';
                        countBadge.textContent = count;
                    } else {
                        countBadge.style.display = 'none';
                    }
                }
            })
            .catch(err => console.error("Error loading unread:", err));

        fetch('/notifications/recent')
            .then(response => response.json())
            .then(data => {
                const list = document.getElementById('notificationDropdownList');
                if (!list) return;

                if (data.notifications && data.notifications.length === 0) {
                    list.innerHTML = '<div class="text-center p-6 text-[#9a957e] text-sm"><i class="fas fa-check-circle mb-2 block text-2xl"></i> No unread transmissions</div>';
                    return;
                }

                let html = '';
                data.notifications.forEach(notif => {
                    const bgColor = notif.is_read ? 'bg-white' : 'bg-blue-50';
                    const borderLeft = notif.is_read ? 'border-transparent' : 'border-blue-500';
                    const titleColor = notif.is_read ? 'text-[#6b6860]' : 'text-blue-700';
                    
                    const notifDate = new Date(notif.created_at);
                    const isToday = notifDate.toDateString() === new Date().toDateString();
                    const dateDisplay = isToday 
                        ? notifDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false })
                        : notifDate.toLocaleDateString('en-GB');

                    html += `
                        <a href="${notif.action_url || '#'}" class="block p-4 border-b border-[#E8E4DC] border-l-2 ${borderLeft} ${bgColor} hover:bg-[#FAFAF8] transition">
                            <div class="flex justify-between items-start mb-1">
                                <span class="text-xs font-bold ${titleColor}">${notif.title}</span>
                                <span class="text-[10px] text-[#9a957e] uppercase tracking-widest">${dateDisplay}</span>
                            </div>
                            <div class="text-[11px] text-[#6b6860] leading-tight">${notif.message.substring(0, 60)}${notif.message.length > 60 ? '...' : ''}</div>
                        </a>
                    `;
                });
                list.innerHTML = html;
            })
            .catch(err => console.error("Error loading recent:", err));
    }

    document.addEventListener('DOMContentLoaded', () => {
        loadNotifications();
        setInterval(loadNotifications, 30000);
    });
</script>
@endpush