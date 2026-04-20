@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--border-dim) !important;">
                    <h5 class="mb-0 fw-bold">{{ $project->nama }}</h5>
                    <div>
                        @if ($project->created_by == Auth::id())
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary px-3 me-2">Edit</a>
                        @endif
                        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-secondary px-3">Back</a>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-12 mb-3">
                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Description</h6>
                            <p class="mb-0">{{ $project->deskripsi ?? '-' }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Deadline</h6>
                            <p class="mb-0"><i class="far fa-calendar-alt me-1 text-secondary"></i> {{ $project->deadline ? $project->deadline->format('d/m/Y') : '-' }}</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Status</h6>
                            <span class="badge bg-{{ $project->status == 'active' ? 'success' : 'secondary' }}">
                                {{ strtoupper($project->status) }}
                            </span>
                        </div>
                        <div class="col-md-4">
                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Progress (<span id="project-progress-text">{{ $project->progress }}</span>%)</h6>
                            <div class="progress mt-2">
                                <div id="project-progress-bar" class="progress-bar" style="width: {{ $project->progress }}%"></div>
                            </div>
                        </div>
                    </div>

                    <hr style="border-color: var(--border-dim);">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Project Board</h5>
                        @if ($isManager)
                            <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary">+ Add Task</a>
                        @endif
                    </div>

                    <ul class="nav nav-tabs mb-4 px-2" id="projectTabs" style="border-bottom: 1px solid var(--border-dim);">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#list-view">List View</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#kanban-board">Kanban Board</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#analytics-view">Analytics</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        {{-- Tab List View --}}
                        <div class="tab-pane fade show active" id="list-view">
                            @if ($project->tasks->count() > 0)
                                <div class="list-group" id="sortable-tasks">
                                    @foreach ($project->tasks->sortBy('order_column') as $task)
                                        <div class="list-group-item mb-2 shadow-sm rounded border" data-id="{{ $task->id }}" style="background-color: var(--bg-card); border-color: var(--border-dim) !important;">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3 cursor-move drag-handle" style="cursor: move;">
                                                        <i class="fas fa-grip-vertical text-secondary"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold" style="color: var(--text-primary);">{{ $task->judul }}</h6>
                                                        <small class="text-secondary">
                                                            Assigned: <span style="color: var(--accent-primary);">{{ $task->assignee_names ?: 'Unassigned' }}</span> | 
                                                            Priority:
                                                            <span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">{{ strtoupper($task->priority) }}</span>
                                                            Status:
                                                            @php
                                                                $statusBadge = \App\Models\Task::getStatusBadge($task->status);
                                                                $statusLabel = \App\Models\Task::getStatusLabel($task->status);
                                                            @endphp
                                                            <span class="badge bg-{{ $statusBadge }}">{{ strtoupper($statusLabel) }}</span>
                                                            @if($task->isOverdue())
                                                                <span class="badge bg-danger text-glow-danger ms-1">🚨 OVERDUE</span>
                                                            @endif
                                                        </small>
                                                    </div>
                                                </div>
                                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary px-3">View</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-tasks fa-3x text-secondary mb-3 opacity-50"></i>
                                    <p class="text-secondary">No task vectors established.</p>
                                </div>
                            @endif
                        </div>

                        {{-- Tab Kanban --}}
                        <div class="tab-pane fade" id="kanban-board">
                            <div class="row kanban-container flex-nowrap pb-3" style="overflow-x: auto;">
                                @php
                                    $statuses = [
                                        'pending' => ['label' => 'Pending', 'color' => 'secondary', 'hex' => '#6c757d'],
                                        'progress' => ['label' => 'In Progress', 'color' => 'info', 'hex' => '#0dcaf0'],
                                        'review' => ['label' => ' In Review', 'color' => 'purple', 'hex' => '#8b5cf6'],
                                        'completed' => ['label' => 'Completed', 'color' => 'success', 'hex' => '#198754'],
                                    ];
                                @endphp
                                @foreach($statuses as $status => $meta)
                                <div class="col-12 col-md-4 col-xl-3" style="min-width: 280px;">
                                    <div class="card bg-transparent border-0 shadow-none h-100">
                                        <div class="card-header border-bottom-0 py-3 d-flex justify-content-between align-items-center rounded-top" style="background-color: var(--bg-card); border-top: 3px solid var(--bs-{{ $meta['color'] }}) !important;">
                                            <h6 class="mb-0 fw-bold" style="color: var(--text-primary);">{{ strtoupper($meta['label']) }}</h6>
                                            <span class="badge bg-{{ $meta['color'] }}">{{ $project->tasks->where('status', $status)->count() }}</span>
                                        </div>
                                        <div class="card-body p-2 kanban-column rounded-bottom" data-status="{{ $status }}" style="background-color: rgba(255, 255, 255, 0.02); min-height: 150px; border: 1px dashed var(--border-dim);">
                                            @foreach($project->tasks->where('status', $status)->sortBy('order_column') as $task)
                                            @php
                                                $canDrag = $isManager || $task->isAssignedTo(Auth::user());
                                                $isTaskOverdue = $task->isOverdue();
                                            @endphp
                                            <div class="card mb-3 shadow-sm kanban-item {{ $canDrag ? 'draggable' : 'not-draggable' }}" data-id="{{ $task->id }}" style="background-color: var(--bg-card); border: 2px solid {{ $isTaskOverdue ? 'var(--accent-danger)' : 'var(--border-dim)' }}; cursor: {{ $canDrag ? 'grab' : 'not-allowed' }}; opacity: {{ $canDrag ? '1' : '0.6' }};">
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                                        <h6 class="mb-0 fw-bold fs-6"><a href="{{ route('tasks.show', $task) }}" class="text-decoration-none" style="color: var(--accent-primary);">{{ Str::limit($task->judul, 25) }}</a></h6>
                                                        <div>
                                                            <span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}" style="font-size: 0.6rem;">{{ strtoupper($task->priority) }}</span>
                                                        </div>
                                                    </div>
                                                    <small class="text-secondary d-block mb-3" style="font-size: 0.75rem;">{{ Str::limit($task->deskripsi, 60, '...') }}</small>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small class="{{ $isTaskOverdue ? 'text-danger fw-bold text-glow-danger' : 'text-secondary' }}" style="font-size: 0.7rem;">
                                                            <i class="far fa-calendar-alt"></i> {{ $task->deadline ? $task->deadline->format('d/m') : '-' }}
                                                            @if($isTaskOverdue)
                                                                <span class="ms-1 px-1 rounded bg-danger text-white border border-danger">LATE</span>
                                                            @endif
                                                        </small>
                                                        <div class="d-flex align-items-center" style="margin-left: -5px;">
                                                            @if($task->assignees->count() > 0)
                                                                @foreach($task->assignees->take(3) as $assignee)
                                                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                                                                         style="width: 24px; height: 24px; font-size: 0.65rem; background: var(--bg-card); color: var(--accent-primary); border: 1px solid var(--accent-primary); margin-left: -8px; position: relative; z-index: {{ 10 - $loop->index }};" 
                                                                         title="{{ $assignee->name }}">
                                                                        {{ strtoupper(substr($assignee->name, 0, 1)) }}
                                                                    </div>
                                                                @endforeach
                                                                @if($task->assignees->count() > 3)
                                                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                                                                         style="width: 24px; height: 24px; font-size: 0.6rem; background: rgba(56, 189, 248, 0.1); color: var(--accent-primary); border: 1px dashed var(--accent-primary); margin-left: -8px; position: relative; z-index: 1;">
                                                                        +{{ $task->assignees->count() - 3 }}
                                                                    </div>
                                                                @endif
                                                            @else
                                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 24px; height: 24px; font-size: 0.65rem; background: rgba(255, 255, 255, 0.05); color: var(--text-secondary); border: 1px dashed var(--border-dim);" title="Unassigned">
                                                                    ?
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Tab Analytics --}}
                        <div class="tab-pane fade" id="analytics-view">
                            <div class="row py-4">
                                <div class="col-md-5 text-center d-flex flex-column justify-content-center">
                                    <h6 class="text-secondary small text-uppercase fw-bold mb-4">Task Completion Metrics</h6>
                                    <div style="height: 280px; display: flex; justify-content: center;">
                                        <canvas id="taskAnalyticsChart"></canvas>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <h6 class="text-secondary small text-uppercase fw-bold mb-4">Status Breakdown</h6>
                                    <div class="row g-3" id="analytics-status-lists">
                                        @foreach($statuses as $status => $meta)
                                        <div class="col-md-6">
                                            <div class="p-3 rounded" style="background-color: rgba(255, 255, 255, 0.02); border: 1px solid var(--border-dim); height: 100%;">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <span class="small fw-bold text-uppercase" style="color: var(--bs-{{ $meta['color'] }});">{{ $meta['label'] }}</span>
                                                    <span class="badge bg-{{ $meta['color'] }}" id="analytics-count-{{ $status }}">{{ $project->tasks->where('status', $status)->count() }}</span>
                                                </div>
                                                <div class="analytics-task-list" id="analytics-list-{{ $status }}" style="max-height: 180px; overflow-y: auto;">
                                                    @foreach($project->tasks->where('status', $status) as $task)
                                                        <div class="small mb-2 py-2 px-3 rounded d-flex justify-content-between align-items-center analytics-task-item" data-id="{{ $task->id }}" style="background-color: var(--bg-card); border: 1px solid {{ $task->isOverdue() ? 'var(--accent-danger)' : 'var(--border-dim)' }};">
                                                            <div class="text-truncate me-2">
                                                                {{ $task->judul }} 
                                                                @if($task->isOverdue())
                                                                    <i class="fas fa-exclamation-circle text-danger ms-1" style="font-size: 0.75rem;" title="Overdue"></i>
                                                                @endif
                                                            </div>
                                                            <a href="{{ route('tasks.show', $task) }}" class="text-secondary"><i class="fas fa-external-link-alt" style="font-size: 0.7rem;"></i></a>
                                                        </div>
                                                    @endforeach
                                                    @if($project->tasks->where('status', $status)->count() == 0)
                                                        <div class="text-center py-3 text-secondary small opacity-50 no-tasks-msg">Empty</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Team Members Section --}}
        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Team Roster</h6>
                    @if($isManager)
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#inviteModal">
                            <i class="fas fa-user-plus me-1"></i> Invite
                        </button>
                    @endif
                </div>
                <div class="list-group list-group-flush rounded-bottom">
                    @forelse($project->members as $member)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" 
                                     style="width: 35px; height: 35px; background: rgba(56, 189, 248, 0.1); color: var(--accent-primary); border: 1px solid var(--accent-primary);">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ $member->name }}</h6>
                                    @if($project->created_by == $member->id)
                                        <span class="badge bg-primary">Creator</span>
                                    @else
                                        <span class="badge bg-{{ $member->pivot->role == 'manager' ? 'success' : 'secondary' }}">{{ strtoupper($member->pivot->role) }}</span>
                                    @endif
                                </div>
                            </div>
                            @if($isManager && $project->created_by != $member->id)
                                <form action="{{ route('projects.remove-member', [$project, $member]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0" onclick="confirmDelete(event, 'Hapus akses anggota tim ini?')"><i class="fas fa-times"></i></button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="list-group-item text-center py-4 text-secondary">
                            No active network connections.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Pending Invitations --}}
            @php
                $pendingInvitations = \App\Models\Notification::where('project_id', $project->id)
                    ->where('type', 'invitation')
                    ->whereJsonContains('data->status', 'pending')
                    ->with('user')
                    ->get();
            @endphp
            @if($pendingInvitations->count() > 0)
            <div class="card mb-4 border-warning shadow-sm">
                <div class="card-header border-bottom-0">
                    <h6 class="mb-0 fw-bold text-warning">Pending Transmissions</h6>
                </div>
                <div class="list-group list-group-flush rounded-bottom">
                    @foreach($pendingInvitations as $invitation)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-envelope-open-text ms-2 me-3 text-warning"></i>
                                <div>
                                    <h6 class="mb-1">{{ $invitation->user->name }}</h6>
                                    <small class="text-secondary">{{ $invitation->user->email }}</small>
                                </div>
                            </div>
                            <span class="badge bg-warning text-dark">PENDING</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Invite --}}
@if($isManager)
<div class="modal fade" id="inviteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
                <form action="{{ route('projects.invite', $project) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Undang Member Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="user@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="member">Member</option>
                            <option value="manager">Manager</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Kirim Undangan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/pusher-js@7.0.3/dist/web/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.11.3/dist/echo.iife.js"></script>

<script>
    // Initialize Echo
    window.Pusher = Pusher;
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: '{{ config('broadcasting.connections.pusher.key') }}',
        cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
        wsHost: '127.0.0.1',
        wsPort: 6001,
        forceTLS: false,
        disableStats: true,
        enabledTransports: ['ws'],
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }
    });

    const projectId = '{{ $project->id }}';

    // Listen for Real-time Task Updates
    window.Echo.private(`project.${projectId}`)
        .listen('TaskStatusUpdated', (e) => {
            console.log('Task Status Updated:', e.task);
            
            // 1. Move Card in Kanban
            const card = document.querySelector(`.kanban-item[data-id="${e.task.id}"]`);
            if (card) {
                const newColumn = document.querySelector(`.kanban-column[data-status="${e.task.status}"]`);
                if (newColumn && card.parentElement !== newColumn) {
                    newColumn.appendChild(card);
                    updateKanbanBadgeCounts();
                    updateAnalyticsChart();
                }
            }

            // 2. Update Status Card in List View
            const listItem = document.querySelector(`#sortable-tasks div[data-id="${e.task.id}"]`);
            if (listItem) {
                const statusBadge = listItem.querySelector('span.badge:last-child');
                if (statusBadge) {
                    statusBadge.textContent = e.task.status.toUpperCase();
                    // Update badge color
                    const statusColors = {
                        'completed': 'bg-success',
                        'progress': 'bg-info',
                        'review': 'bg-purple',
                        'pending': 'bg-secondary'
                    };
                    statusBadge.className = 'badge ' + (statusColors[e.task.status] || 'bg-secondary');
                }
            }

            // 3. Update Project Progress
            if (e.project_progress !== undefined) {
                updateProjectProgress(e.project_progress);
            }

            // 4. Update Analytics Lists
            updateAnalyticsLists(e.task);
        })
        .listen('TaskReordered', (e) => {
             console.log('Tasks Reordered:', e.tasks);
             // Reorder in List View if present
             const list = document.getElementById('sortable-tasks');
             if (list) {
                 e.tasks.sort((a,b) => a.order_column - b.order_column).forEach(item => {
                     const el = list.querySelector(`[data-id="${item.id}"]`);
                     if (el) list.appendChild(el);
                 });
             }
        });

    function updateAnalyticsLists(task) {
        // Find the task item in any analytics list
        const existingItem = document.querySelector(`.analytics-task-item[data-id="${task.id}"]`);
        
        // Remove it if it exists
        if (existingItem) {
            const oldList = existingItem.parentElement;
            existingItem.remove();
            checkEmptyMsg(oldList);
            updateAnalyticsBadge(oldList.id.replace('analytics-list-', ''));
        }

        // Create new item
        const newItem = document.createElement('div');
        newItem.className = 'small mb-2 py-2 px-3 rounded d-flex justify-content-between align-items-center analytics-task-item';
        newItem.dataset.id = task.id;
        newItem.style.backgroundColor = 'var(--bg-card)';
        newItem.style.border = '1px solid var(--border-dim)';
        newItem.innerHTML = `
            <span class="text-truncate me-2">${task.judul}</span>
            <a href="/tasks/${task.id}" class="text-secondary"><i class="fas fa-external-link-alt" style="font-size: 0.7rem;"></i></a>
        `;

        // Add to new list
        const newList = document.getElementById(`analytics-list-${task.status}`);
        if (newList) {
            const emptyMsg = newList.querySelector('.no-tasks-msg');
            if (emptyMsg) emptyMsg.remove();
            newList.appendChild(newItem);
            updateAnalyticsBadge(task.status);
        }
    }

    function checkEmptyMsg(list) {
        if (list.querySelectorAll('.analytics-task-item').length === 0) {
            if (!list.querySelector('.no-tasks-msg')) {
                const msg = document.createElement('div');
                msg.className = 'text-center py-3 text-secondary small opacity-50 no-tasks-msg';
                msg.textContent = 'Empty';
                list.appendChild(msg);
            }
        }
    }

    function updateAnalyticsBadge(status) {
        const list = document.getElementById(`analytics-list-${status}`);
        const badge = document.getElementById(`analytics-count-${status}`);
        if (list && badge) {
            badge.textContent = list.querySelectorAll('.analytics-task-item').length;
        }
    }

    function updateProjectProgress(progress) {
        const progressBar = document.getElementById('project-progress-bar');
        const progressText = document.getElementById('project-progress-text');
        
        if (progressBar) progressBar.style.width = progress + '%';
        if (progressText) progressText.textContent = progress;
    }

    function updateKanbanBadgeCounts() {
        document.querySelectorAll('.kanban-column').forEach(column => {
            const count = column.querySelectorAll('.kanban-item').length;
            const badge = column.closest('.card').querySelector('.card-header .badge');
            if (badge) badge.textContent = count;
        });
    }

    function updateAnalyticsChart() {
        if (!window.taskChart) return;
        const statuses = ['pending', 'progress', 'review', 'completed'];
        const newData = statuses.map(status => {
            const col = document.querySelector(`.kanban-column[data-status="${status}"]`);
            return col ? col.querySelectorAll('.kanban-item').length : 0;
        });
        window.taskChart.data.datasets[0].data = newData;
        window.taskChart.update();
    }

    // Kanban Sorting & Drag-Drop
    document.querySelectorAll('.kanban-column').forEach(column => {
        new Sortable(column, {
            group: 'shared',
            animation: 150,
            draggable: '.draggable', // Only items with .draggable class can be dragged
            ghostClass: 'bg-light',
            onEnd: function(evt) {
                const itemEl = evt.item;
                const newStatus = evt.to.getAttribute('data-status');
                const taskId = itemEl.getAttribute('data-id');

                if (evt.from !== evt.to) {
                    let formData = new FormData();
                    formData.append('_token', '{{ csrf_token() }}');
                    formData.append('_method', 'PATCH');
                    formData.append('status', newStatus);

                    fetch(`/tasks/${taskId}/status`, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            // Rollback: move card back to original column
                            evt.from.insertBefore(itemEl, evt.from.children[evt.oldIndex] || null);
                            updateKanbanBadgeCounts();
                            return response.json().then(data => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Status Ditolak',
                                    text: data.message || 'Gagal mengubah status task.',
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 4000
                                });
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data && data.success) {
                            reorderTasks(evt.to, '.kanban-item');
                            updateKanbanBadgeCounts();
                            updateAnalyticsChart();
                            
                            updateAnalyticsLists({
                                id: taskId,
                                judul: itemEl.querySelector('h6 a').textContent,
                                status: newStatus
                            });

                            if (data.project_progress !== undefined) {
                                updateProjectProgress(data.project_progress);
                            }
                        }
                    });
                } else {
                    reorderTasks(evt.to, '.kanban-item');
                }
            }
        });
    });

    // List View Sorting
    const taskList = document.getElementById('sortable-tasks');
    if (taskList) {
        new Sortable(taskList, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function() {
                reorderTasks(taskList, '.list-group-item');
            }
        });
    }

    function reorderTasks(container, itemSelector) {
        let tasks = [];
        container.querySelectorAll(itemSelector).forEach((el, index) => {
            tasks.push({
                id: el.dataset.id,
                order_column: index + 1
            });
        });

        fetch('{{ route("tasks.reorder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ tasks: tasks })
        });
    }

    // Task Analytics Chart
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('taskAnalyticsChart');
        if (ctx) {
            window.taskChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'In Progress', 'In Review', 'Completed'],
                    datasets: [{
                        data: [
                            {{ collect($project->tasks)->where('status', 'pending')->count() }},
                            {{ collect($project->tasks)->where('status', 'progress')->count() }},
                            {{ collect($project->tasks)->where('status', 'review')->count() }},
                            {{ collect($project->tasks)->where('status', 'completed')->count() }}
                        ],
                        backgroundColor: [
                            '#6c757d', // secondary
                            '#0dcaf0', // info
                            '#8b5cf6', // purple
                            '#198754'  // success
                        ],
                        borderColor: '#1a1d24',
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#a0aec0',
                                padding: 20
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed !== null) {
                                        label += context.parsed;
                                    }
                                    return label;
                                },
                                afterBody: function(context) {
                                    const statusMap = ['pending', 'progress', 'review', 'completed'];
                                    const status = statusMap[context[0].dataIndex];
                                    const list = document.getElementById(`analytics-list-${status}`);
                                    if (list) {
                                        const tasks = Array.from(list.querySelectorAll('.analytics-task-item span'))
                                            .map(el => '• ' + el.textContent);
                                        if (tasks.length > 0) {
                                            return '\nTasks:\n' + tasks.join('\n');
                                        }
                                    }
                                    return '';
                                }
                            }
                        }
                    }
                }
            });
        }
    });

    // Remember Active Tab
    const triggerTabList = document.querySelectorAll('#projectTabs a')
    triggerTabList.forEach(triggerEl => {
        const tabTrigger = new bootstrap.Tab(triggerEl)
        triggerEl.addEventListener('click', event => {
            event.preventDefault()
            tabTrigger.show()
            localStorage.setItem('activeProjectTab', triggerEl.getAttribute('href'))
        })
    })

    const activeTab = localStorage.getItem('activeProjectTab');
    if (activeTab) {
        const tab = document.querySelector(`#projectTabs a[href="${activeTab}"]`);
        if (tab) {
            new bootstrap.Tab(tab).show();
        }
    }
</script>
@endpush
@endsection