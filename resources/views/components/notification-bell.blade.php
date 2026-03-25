<div class="dropdown d-inline-block">
    <button class="btn btn-link nav-link position-relative border-0 shadow-none text-secondary" id="notificationDropdown" data-bs-toggle="dropdown" style="background: transparent;">
        <i class="fas fa-satellite-dish fs-5" style="color: var(--text-primary);"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationCount" style="display: none; font-size: 0.65rem;">
            0
        </span>
    </button>
    <div class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="notificationDropdown" style="width: 320px; background-color: var(--bg-card); border: 1px solid var(--border-dim);">
        <div class="dropdown-header d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid var(--border-dim);">
            <span class="fw-bold" style="color: var(--text-primary);">Transmissions</span>
            <a href="{{ route('notifications.index') }}" class="small text-decoration-none" style="color: var(--accent-primary);">View All</a>
        </div>
        <div id="notificationDropdownList" style="max-height: 400px; overflow-y: auto;">
            <div class="text-center p-3 text-secondary">Interfacing...</div>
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
                
                if (count > 0) {
                    countBadge.style.display = 'inline-block';
                    countBadge.textContent = count;
                } else {
                    countBadge.style.display = 'none';
                }
            });

        fetch('/notifications/recent')
            .then(response => response.json())
            .then(data => {
                const list = document.getElementById('notificationDropdownList');
                
                if (data.notifications && data.notifications.length === 0) {
                    list.innerHTML = '<div class="text-center p-4 text-secondary"><i class="fas fa-check-circle mb-2 d-block"></i> No unread transmissions</div>';
                    return;
                }

                let html = '';
                data.notifications.forEach(notif => {
                    const bgColor = notif.is_read ? 'transparent' : 'rgba(56, 189, 248, 0.05)';
                    const borderLeft = notif.is_read ? '' : 'border-left: 2px solid var(--accent-primary);';
                    
                    const notifDate = new Date(notif.created_at);
                    const isToday = notifDate.toDateString() === new Date().toDateString();
                    const dateDisplay = isToday 
                        ? notifDate.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false })
                        : notifDate.toLocaleDateString('en-GB'); // dd/mm/yyyy

                    html += `
                        <a href="${notif.action_url || '#'}" class="dropdown-item py-2 px-3 text-wrap" style="background-color: ${bgColor}; ${borderLeft}; border-bottom: 1px solid var(--border-dim); transition: background 0.2s;">
                            <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                <span class="small fw-bold" style="color: var(--text-primary);">${notif.title}</span>
                                <small class="text-secondary opacity-75" style="font-size: 0.7rem;">${dateDisplay}</small>
                            </div>
                            <div class="small text-secondary lh-sm">${notif.message.substring(0, 60)}${notif.message.length > 60 ? '...' : ''}</div>
                        </a>
                    `;
                });
                list.innerHTML = html;
            });
    }

    // Load setiap 30 detik
    loadNotifications();
    setInterval(loadNotifications, 30000);
</script>
@endpush