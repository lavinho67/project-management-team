@extends('layouts.app')

@section('content')
<div x-data="{ 
    activeTab: localStorage.getItem('activeProjectTab-{{ $project->id }}') || 'list-view',
    inviteModalOpen: false,
    switchTab(tab) {
        this.activeTab = tab;
        localStorage.setItem('activeProjectTab-{{ $project->id }}', tab);
        if(tab === 'analytics-view') {
            setTimeout(() => { if(window.taskChart) window.taskChart.update(); }, 100);
        }
    }
}">
    <!-- Top Actions Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-2">{{ $project->nama }}</h1>
            <p class="text-[#6b6860] font-light">{{ $project->deskripsi ?? 'No description provided.' }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('projects.index') }}" class="border border-[#c8c4b8] uppercase tracking-widest text-[10px] px-6 py-2.5 rounded-sm text-[#1a1a18] hover:bg-[#FAFAF8] transition">Back</a>
            @if ($project->created_by == Auth::id())
                <a href="{{ route('projects.edit', $project) }}" class="bg-[#FAFAF8] border border-[#E8E4DC] text-[#1a1a18] text-[10px] uppercase tracking-widest px-6 py-2.5 rounded-sm hover:-translate-y-0.5 transition-transform"><i class="fas fa-edit mr-2"></i> Edit</a>
            @endif
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Left Column: Main Content -->
        <div class="flex-1 min-w-0">
            <!-- Tabs Navigation -->
            <div class="flex items-center justify-between border-b border-[#E8E4DC] mb-6">
                <nav class="flex gap-6 -mb-px">
                    <button @click="switchTab('list-view')" :class="activeTab === 'list-view' ? 'border-[#1a1a18] text-[#1a1a18] font-semibold' : 'border-transparent text-[#6b6860] hover:text-[#1a1a18]'" class="pb-3 border-b-2 text-sm transition">List View</button>
                    <button @click="switchTab('kanban-board')" :class="activeTab === 'kanban-board' ? 'border-[#1a1a18] text-[#1a1a18] font-semibold' : 'border-transparent text-[#6b6860] hover:text-[#1a1a18]'" class="pb-3 border-b-2 text-sm transition">Kanban Board</button>
                    <button @click="switchTab('analytics-view')" :class="activeTab === 'analytics-view' ? 'border-[#1a1a18] text-[#1a1a18] font-semibold' : 'border-transparent text-[#6b6860] hover:text-[#1a1a18]'" class="pb-3 border-b-2 text-sm transition">Analytics</button>
                </nav>
                @if ($isManager)
                    <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="bg-[#1a1a18] text-[#FAFAF8] uppercase tracking-widest text-[10px] px-4 py-2 rounded-sm hover:-translate-y-0.5 transition-transform mb-2">
                        <i class="fas fa-plus mr-1"></i> Add Task
                    </a>
                @endif
            </div>

            <!-- Tab: List View -->
            <div x-show="activeTab === 'list-view'" x-transition.opacity>
                @if ($project->tasks->count() > 0)
                    <div id="sortable-tasks" class="bg-white border border-[#E8E4DC] rounded-sm divide-y divide-[#E8E4DC]">
                        @foreach ($project->tasks->sortBy('order_column') as $task)
                            <div class="p-4 flex items-center justify-between hover:bg-[#FAFAF8] transition group" data-id="{{ $task->id }}">
                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="cursor-move drag-handle text-[#E8E4DC] group-hover:text-[#9a957e] transition">
                                        <i class="fas fa-grip-vertical"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <h6 class="text-sm font-medium text-[#1a1a18] truncate pr-4">{{ $task->judul }}</h6>
                                        <div class="text-[10px] text-[#6b6860] uppercase tracking-widest mt-1 flex items-center gap-3">
                                            <span><i class="fas fa-user text-[#E8E4DC] mr-1"></i> {{ $task->assignee_names ?: 'Unassigned' }}</span>
                                            
                                            @php
                                                $prioColor = $task->priority == 'high' ? 'text-red-500' : ($task->priority == 'medium' ? 'text-yellow-500' : 'text-blue-500');
                                                $statusClass = 'border-[#E8E4DC] text-[#6b6860]';
                                                if($task->status == 'pending') $statusClass = 'border-yellow-200 text-yellow-700 bg-yellow-50';
                                                if($task->status == 'progress') $statusClass = 'border-blue-200 text-blue-700 bg-blue-50';
                                                if($task->status == 'review') $statusClass = 'border-purple-200 text-purple-700 bg-purple-50';
                                                if($task->status == 'completed') $statusClass = 'border-green-200 text-green-700 bg-green-50';
                                            @endphp
                                            <span class="{{ $prioColor }}"><i class="fas fa-flag mr-1"></i> {{ $task->priority }}</span>
                                            <span class="status-badge-live border px-1.5 py-0.5 rounded-sm {{ $statusClass }}">{{ strtoupper(\App\Models\Task::getStatusLabel($task->status)) }}</span>
                                            
                                            @if($task->isOverdue())
                                                <span class="text-red-500 font-bold bg-red-50 px-1 py-0.5 rounded-sm border border-red-200"><i class="fas fa-exclamation-triangle"></i> LATE</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('tasks.show', $task) }}" class="text-[#9a957e] hover:text-[#1a1a18] p-2 flex-shrink-0">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white border border-[#E8E4DC] rounded-sm p-12 text-center">
                        <i class="fas fa-tasks text-3xl text-[#E8E4DC] mb-3"></i>
                        <p class="text-[#6b6860] text-sm">No tasks established yet.</p>
                    </div>
                @endif
            </div>

            <!-- Tab: Kanban Board -->
            <div x-show="activeTab === 'kanban-board'" x-transition.opacity x-cloak>
                <div class="flex gap-6 overflow-x-auto pb-4 kanban-container">
                    @php
                        $statuses = [
                            'pending' => ['label' => 'Pending', 'border' => 'border-t-gray-400'],
                            'progress' => ['label' => 'In Progress', 'border' => 'border-t-blue-400'],
                            'review' => ['label' => 'Review', 'border' => 'border-t-purple-400'],
                            'completed' => ['label' => 'Completed', 'border' => 'border-t-green-400'],
                        ];
                    @endphp
                    @foreach($statuses as $status => $meta)
                    <div class="w-72 flex-shrink-0 bg-[#FAFAF8] rounded-sm flex flex-col border border-[#E8E4DC]">
                        <div class="p-3 border-b border-[#E8E4DC] bg-white border-t-2 {{ $meta['border'] }} flex justify-between items-center rounded-t-sm">
                            <h6 class="text-[10px] uppercase tracking-widest text-[#1a1a18] font-bold">{{ $meta['label'] }}</h6>
                            <span class="bg-[#FAFAF8] border border-[#E8E4DC] text-[#6b6860] text-[10px] px-2 py-0.5 rounded-sm badge-count">{{ $project->tasks->where('status', $status)->count() }}</span>
                        </div>
                        <div class="p-3 kanban-column flex-1 min-h-[200px]" data-status="{{ $status }}">
                            @foreach($project->tasks->where('status', $status)->sortBy('order_column') as $task)
                                @php
                                    $canDrag = $isManager || $task->isAssignedTo(Auth::user());
                                    $isTaskOverdue = $task->isOverdue();
                                @endphp
                                <div class="bg-white border {{ $isTaskOverdue ? 'border-red-300 shadow-[0_0_8px_rgba(239,68,68,0.2)]' : 'border-[#E8E4DC]' }} p-3 mb-3 rounded-sm kanban-item {{ $canDrag ? 'draggable cursor-move' : 'not-draggable cursor-not-allowed opacity-75' }}" data-id="{{ $task->id }}">
                                    <div class="flex justify-between items-start mb-1">
                                        <a href="{{ route('tasks.show', $task) }}" class="text-sm font-medium text-[#1a1a18] hover:underline pr-2 leading-tight">{{ \Str::limit($task->judul, 35) }}</a>
                                        @if($task->priority == 'high') <i class="fas fa-flag text-red-500 text-[10px]" title="High Priority"></i> @endif
                                    </div>
                                    <div class="text-[10px] text-[#9a957e] mb-2 truncate">
                                        <i class="fas fa-user mr-1 text-[9px] opacity-70"></i> {{ $task->assignee_names ?: 'Unassigned' }}
                                    </div>
                                    <div class="flex items-center justify-between mt-4">
                                        <div class="text-[10px] text-[#6b6860] {{ $isTaskOverdue ? 'text-red-500 font-bold' : '' }}">
                                            <i class="far fa-calendar-alt mr-1"></i> {{ $task->deadline ? $task->deadline->format('M d') : '-' }}
                                        </div>
                                        <div class="flex -space-x-2 mr-1">
                                            @foreach($task->assignees->take(3) as $assignee)
                                                <div class="w-6 h-6 rounded-full bg-[#1a1a18] border border-white text-white flex items-center justify-center text-[8px] font-bold z-10" title="{{ $assignee->name }}">
                                                    {{ strtoupper(substr($assignee->name, 0, 1)) }}
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Tab: Analytics -->
            <div x-show="activeTab === 'analytics-view'" x-transition.opacity x-cloak>
                <div class="bg-white border border-[#E8E4DC] p-6 rounded-sm">
                    @if ($project->tasks->count() > 0)
                        <div class="flex flex-col md:flex-row gap-8">
                            <div class="w-full md:w-5/12 flex items-center justify-center">
                                <div class="w-full max-w-[300px] h-[300px]">
                                    <canvas id="taskAnalyticsChart"></canvas>
                                </div>
                            </div>
                            <div class="w-full md:w-7/12">
                                <h6 class="text-[10px] uppercase tracking-widest text-[#9a957e] mb-4">Task Breakdown List</h6>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach($statuses as $status => $meta)
                                    <div class="border border-[#E8E4DC] rounded-sm bg-[#FAFAF8] p-3 flex flex-col h-48">
                                        <div class="flex justify-between items-center mb-3">
                                            <span class="text-[10px] uppercase tracking-widest text-[#1a1a18] font-bold">{{ $meta['label'] }}</span>
                                            <span class="badge border border-[#c8c4b8] px-2 py-0.5 rounded-sm text-[10px]" id="analytics-count-{{ $status }}">{{ $project->tasks->where('status', $status)->count() }}</span>
                                        </div>
                                        <div class="flex-1 overflow-y-auto pr-1" id="analytics-list-{{ $status }}">
                                            @forelse($project->tasks->where('status', $status) as $task)
                                                <div class="analytics-task-item bg-white border border-[#E8E4DC] p-2 mb-2 rounded-sm flex justify-between items-center group" data-id="{{ $task->id }}">
                                                    <span class="text-xs text-[#1a1a18] truncate pr-2 {{ $task->isOverdue() ? 'text-red-600' : '' }}">{{ $task->judul }}</span>
                                                    <a href="{{ route('tasks.show', $task) }}" class="text-[#E8E4DC] group-hover:text-[#1a1a18] transition"><i class="fas fa-chevron-right text-[10px]"></i></a>
                                                </div>
                                            @empty
                                                <div class="text-[#9a957e] text-xs py-2 no-tasks-msg">No tasks</div>
                                            @endforelse
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center justify-center py-20 bg-[#FAFAF8] border border-dashed border-[#E8E4DC] rounded-sm">
                            <div class="text-center">
                                <i class="fas fa-chart-pie text-3xl text-[#E8E4DC] mb-3"></i>
                                <p class="text-[#6b6860] text-sm font-medium">No active tasks detected for analytics.</p>
                                <p class="text-[#9a957e] text-[10px] uppercase tracking-widest mt-1">Data will populate once tasks are established.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Sidebar Data & Structure -->
        <div class="w-full lg:w-80 flex-shrink-0 flex flex-col gap-6">
            


            <!-- Team Roster -->
            <div class="bg-white border border-[#E8E4DC] p-0 rounded-sm overflow-hidden">
                <div class="p-4 border-b border-[#E8E4DC] bg-[#FAFAF8] flex justify-between items-center">
                    <h3 class="text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-0">Team Roster</h3>
                    @if($isManager)
                        <button @click="inviteModalOpen = true" class="text-[10px] font-bold text-[#1a1a18] hover:underline uppercase tracking-widest">
                            <i class="fas fa-plus"></i> Invite
                        </button>
                    @endif
                </div>
                <div class="p-0 divide-y divide-[#E8E4DC]">
                    @forelse($project->members as $member)
                        <div class="p-4 flex justify-between items-center hover:bg-[#FAFAF8] transition">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full border border-[#E8E4DC] bg-white flex items-center justify-center text-[#1a1a18] text-[10px] font-bold shadow-sm">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-[#1a1a18]">{{ $member->name }}</div>
                                    @if($project->created_by == $member->id)
                                        <div class="text-[9px] uppercase tracking-widest text-[#9a957e]">Creator</div>
                                    @else
                                        <div class="text-[9px] uppercase tracking-widest text-blue-600">{{ $member->pivot->role }}</div>
                                    @endif
                                </div>
                            </div>
                            @if($isManager && $project->created_by != $member->id)
                                <form action="{{ route('projects.remove-member', [$project, $member]) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-[#c8c4b8] hover:text-red-500 transition" onclick="confirmDelete(event, 'Remove this member?')"><i class="fas fa-times"></i></button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="p-4 text-center text-xs text-[#9a957e]">No active connections.</div>
                    @endforelse
                </div>
            </div>

            <!-- Pending Invitations -->
            @php
                $pendingInvitations = \App\Models\Notification::where('project_id', $project->id)
                    ->where('type', 'invitation')
                    ->whereJsonContains('data->status', 'pending')
                    ->with('user')
                    ->get();
            @endphp
            @if($pendingInvitations->count() > 0)
            <div class="bg-yellow-50 border border-yellow-200 p-0 rounded-sm overflow-hidden">
                <div class="p-3 border-b border-yellow-200">
                    <h3 class="text-[10px] uppercase tracking-widest text-yellow-700 font-bold mb-0">Pending Transmissions</h3>
                </div>
                <div class="divide-y divide-yellow-200">
                    @foreach($pendingInvitations as $invitation)
                        <div class="p-3 flex justify-between items-center text-xs">
                            <span class="text-yellow-800">{{ $invitation->user->email }}</span>
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>

    <!-- Alpine Modal for Invites -->
    @if($isManager)
    <div x-show="inviteModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Backdrop -->
        <div x-show="inviteModalOpen" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="inviteModalOpen = false"></div>

        <!-- Modal Panel -->
        <div x-show="inviteModalOpen" x-transition.scale.origin.bottom class="relative bg-[#FAFAF8] border border-[#E8E4DC] transform transition-all sm:max-w-md sm:w-full rounded shadow-xl overflow-hidden">
            <form action="{{ route('projects.invite', $project) }}" method="POST">
                @csrf
                <div class="bg-white px-6 py-4 border-b border-[#E8E4DC] flex justify-between items-center">
                    <h3 class="text-sm font-bold text-[#1a1a18] uppercase tracking-widest" id="modal-title">Invite New Member</h3>
                    <button type="button" @click="inviteModalOpen = false" class="text-[#9a957e] hover:text-[#1a1a18]">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="px-6 py-6 divide-y divide-[#E8E4DC]">
                    <div class="mb-4">
                        <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] mb-2">Member Email</label>
                        <input type="email" name="email" class="w-full bg-white border border-[#E8E4DC] text-sm px-3 py-2 rounded-sm focus:outline-none focus:ring-1 focus:ring-[#1a1a18]" required placeholder="user@example.com">
                    </div>
                    <div class="pt-4">
                        <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] mb-2">Project Role</label>
                        <select name="role" class="w-full bg-white border border-[#E8E4DC] text-sm px-3 py-2 rounded-sm focus:outline-none focus:ring-1 focus:ring-[#1a1a18]" required>
                            <option value="member">Member</option>
                            <option value="manager">Manager</option>
                        </select>
                    </div>
                </div>
                <div class="bg-white px-6 py-4 border-t border-[#E8E4DC] flex justify-end gap-3">
                    <button type="button" @click="inviteModalOpen = false" class="border border-[#E8E4DC] bg-[#FAFAF8] text-[#1a1a18] px-4 py-2 rounded-sm text-xs uppercase tracking-widest hover:bg-white transition">Cancel</button>
                    <button type="submit" class="bg-[#1a1a18] text-[#FAFAF8] px-4 py-2 rounded-sm text-xs uppercase tracking-widest hover:-translate-y-0.5 transition">Send Invite</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>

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

    function updateProgressBarColor() {
        const bar = document.getElementById('project-progress-bar');
        if (!bar) return;
        const width = parseFloat(bar.style.width);
        // Clean editorial style just uses black, but if we wanted logic we could add it here
    }

    // Listen for Real-time Task Updates
    window.Echo.private(`project.${projectId}`)
        .listen('TaskStatusUpdated', (e) => {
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
                const statusBadge = listItem.querySelector('.status-badge-live');
                if (statusBadge) {
                    const statusLabels = {
                        'pending': 'PENDING',
                        'progress': 'IN PROGRESS',
                        'review': 'REVIEW',
                        'completed': 'COMPLETED'
                    };
                    statusBadge.textContent = statusLabels[e.task.status] || e.task.status.toUpperCase();
                    
                    const statusColors = {
                        'pending': 'border-yellow-200 text-yellow-700 bg-yellow-50',
                        'progress': 'border-blue-200 text-blue-700 bg-blue-50',
                        'review': 'border-purple-200 text-purple-700 bg-purple-50',
                        'completed': 'border-green-200 text-green-700 bg-green-50'
                    };
                    statusBadge.className = 'status-badge-live border px-1.5 py-0.5 rounded-sm ' + (statusColors[e.task.status] || 'border-[#E8E4DC] text-[#6b6860]');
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
             const list = document.getElementById('sortable-tasks');
             if (list) {
                 e.tasks.sort((a,b) => a.order_column - b.order_column).forEach(item => {
                     const el = list.querySelector(`[data-id="${item.id}"]`);
                     if (el) list.appendChild(el);
                 });
             }
        });

    function updateAnalyticsLists(task) {
        const existingItem = document.querySelector(`.analytics-task-item[data-id="${task.id}"]`);
        if (existingItem) {
            const oldList = existingItem.parentElement;
            existingItem.remove();
            checkEmptyMsg(oldList);
            updateAnalyticsBadge(oldList.id.replace('analytics-list-', ''));
        }

        const newItem = document.createElement('div');
        newItem.className = 'analytics-task-item bg-white border border-[#E8E4DC] p-2 mb-2 rounded-sm flex justify-between items-center group';
        newItem.dataset.id = task.id;
        newItem.innerHTML = `
            <span class="text-xs text-[#1a1a18] truncate pr-2">${task.judul}</span>
            <a href="/tasks/${task.id}" class="text-[#E8E4DC] group-hover:text-[#1a1a18] transition"><i class="fas fa-chevron-right text-[10px]"></i></a>
        `;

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
                msg.className = 'text-[#9a957e] text-xs py-2 no-tasks-msg';
                msg.textContent = 'No tasks';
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
            const badge = column.parentElement.querySelector('.badge-count');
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
            draggable: '.draggable',
            ghostClass: 'opacity-50',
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
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(response => {
                        if (!response.ok) {
                            evt.from.insertBefore(itemEl, evt.from.children[evt.oldIndex] || null);
                            updateKanbanBadgeCounts();
                            return response.json().then(data => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Update Failed',
                                    text: data.message || 'Action restricted.',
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
                                judul: itemEl.querySelector('a').textContent,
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
                reorderTasks(taskList, '> div[data-id]');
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
                            '#e5e7eb', // gray-200 pending
                            '#93c5fd', // blue-300 progress
                            '#d8b4fe', // purple-300 review
                            '#86efac'  // green-300 completed
                        ],
                        borderWidth: 0,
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
                                color: '#6b6860',
                                padding: 20,
                                font: {
                                    family: "'Inter', sans-serif",
                                    size: 10
                                },
                                usePointStyle: true,
                                boxWidth: 6
                            }
                        }
                    },
                    cutout: '75%'
                }
            });
        }
    });

</script>
@endpush
@endsection