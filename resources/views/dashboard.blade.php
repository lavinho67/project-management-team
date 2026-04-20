@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Dashboard</h2>
            <hr>
            
            <div class="row mt-4">
                <div class="col-md">
                    <div class="card mb-3 border-info">
                        <div class="card-body">
                            <h6 class="text-secondary small text-uppercase fw-bold">Total Projects</h6>
                            <h2 class="mb-0 fw-bold">{{ $totalProjects }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="card mb-3 border-secondary">
                        <div class="card-body">
                            <h6 class="text-secondary small text-uppercase fw-bold">Pending Tasks</h6>
                            <h2 class="mb-0 fw-bold">{{ $pendingTasks }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="card mb-3 border-primary">
                        <div class="card-body">
                            <h6 class="text-secondary small text-uppercase fw-bold">In Progress</h6>
                            <h2 class="mb-0 fw-bold">{{ $progressTasks }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="card mb-3 border-success">
                        <div class="card-body">
                            <h6 class="text-secondary small text-uppercase fw-bold">Completed</h6>
                            <h2 class="mb-0 fw-bold text-success">{{ $completedTasks }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md">
                    <div class="card mb-3 border-danger">
                        <div class="card-body">
                            <h6 class="text-secondary small text-uppercase fw-bold text-danger">Overdue Tasks</h6>
                            <h2 class="mb-0 fw-bold text-danger" style="text-shadow: 0 0 10px rgba(244, 63, 94, 0.4);">{{ $overdueTasks }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            
            
            {{-- Tasks Awaiting Approval (Manager Only) --}}
            @if ($isManager && $awaitingApprovalTasks->count() > 0)
            <div class="card mt-4 shadow-sm border-0" style="background-color: transparent;">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background-color: var(--bg-card); border-bottom: 1px solid rgba(139, 92, 246, 0.3) !important; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem; border: 1px solid rgba(139, 92, 246, 0.3);">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-clipboard-check me-2 text-purple"></i>Tasks Awaiting Approval</h5>
                    <span class="badge bg-purple px-3 py-2">{{ $awaitingApprovalTasks->count() }} PENDING</span>
                </div>
                <div class="card-body p-0" style="background-color: var(--bg-card); border: 1px solid rgba(139, 92, 246, 0.3); border-top: none; border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem;">
                    <div class="table-responsive">
                        <table class="table mb-0 table-borderless text-nowrap" style="color: var(--text-primary); width: 100%;">
                            <thead style="background-color: rgba(255, 255, 255, 0.02); border-bottom: 1px solid var(--border-dim);">
                                <tr>
                                    <th class="ps-4 py-3 text-secondary small text-uppercase fw-bold text-nowrap" style="background: transparent;">Task</th>
                                    <th class="py-3 text-secondary small text-uppercase fw-bold text-nowrap" style="background: transparent;">Project</th>
                                    <th class="py-3 text-secondary small text-uppercase fw-bold text-nowrap" style="background: transparent;">Assignee</th>
                                    <th class="py-3 text-secondary small text-uppercase fw-bold text-nowrap" style="background: transparent;">Deadline</th>
                                    <th class="pe-4 py-3 text-secondary small text-uppercase fw-bold text-nowrap text-end" style="background: transparent;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($awaitingApprovalTasks as $task)
                                <tr style="border-bottom: 1px solid var(--border-dim); transition: background 0.2s;">
                                    <td class="ps-4 py-3 fw-semibold" style="background: transparent; color: var(--text-primary);">{{ $task->judul }}</td>
                                    <td class="py-3" style="background: transparent; color: var(--text-secondary);">{{ $task->project->nama }}</td>
                                    <td class="py-3" style="background: transparent; color: var(--text-secondary);">{{ $task->assignees->pluck('name')->implode(', ') ?: '-' }}</td>
                                    <td class="py-3" style="background: transparent; color: var(--text-secondary);">{{ $task->deadline ? $task->deadline->format('d/m/Y') : '-' }}</td>
                                    <td class="pe-4 py-3 text-end" style="background: transparent;">
                                        <div class="d-flex justify-content-end gap-2">
                                            <form action="{{ route('tasks.update-status', $task) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <input type="hidden" name="keterangan" value="Approved by manager">
                                                <button type="submit" class="btn btn-sm btn-success px-3" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('tasks.update-status', $task) }}" method="POST" class="d-inline">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="progress">
                                                <input type="hidden" name="keterangan" value="Sent back for revision">
                                                <button type="submit" class="btn btn-sm btn-outline-warning px-3" title="Send Back">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>
                                            <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <div class="card mt-4 shadow-sm border-0" style="background-color: transparent;">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background-color: var(--bg-card); border-bottom: 1px solid var(--border-dim) !important; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem; border: 1px solid var(--border-dim);">
                    <h5 class="mb-0 fw-bold">My Active Tasks</h5>
                    <span class="badge" style="background: rgba(56, 189, 248, 0.1); color: var(--accent-primary); border: 1px solid rgba(56, 189, 248, 0.3);">REAL-TIME DATA</span>
                </div>
                <div class="card-body p-0" style="background-color: var(--bg-card); border: 1px solid var(--border-dim); border-top: none; border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem;">
                    <div class="table-responsive">
                        <table class="table mb-0 table-borderless text-nowrap" style="color: var(--text-primary); width: 100%;">
                            <thead style="background-color: rgba(255, 255, 255, 0.02); border-bottom: 1px solid var(--border-dim);">
                                <tr>
                                    <th class="ps-4 py-3 text-secondary small text-uppercase fw-bold text-nowrap" style="background: transparent;">Task</th>
                                    <th class="py-3 text-secondary small text-uppercase fw-bold text-nowrap" style="background: transparent;">Project</th>
                                    <th class="py-3 text-secondary small text-uppercase fw-bold text-nowrap" style="background: transparent;">Deadline</th>
                                    <th class="py-3 text-secondary small text-uppercase fw-bold text-nowrap" style="background: transparent;">Status</th>
                                    <th class="pe-4 py-3 text-secondary small text-uppercase fw-bold text-nowrap text-end" style="background: transparent;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($activeTasks as $task)
                                <tr style="border-bottom: 1px solid var(--border-dim); transition: background 0.2s;">
                                    <td class="ps-4 py-3 fw-semibold" style="background: transparent; color: var(--text-primary); word-wrap: break-word;">{{ $task->judul }}</td>
                                    <td class="py-3" style="background: transparent; color: var(--text-secondary); word-wrap: break-word;">{{ $task->project->nama }}</td>
                                    <td class="py-3" style="background: transparent; color: var(--text-secondary);">{{ $task->deadline ? $task->deadline->format('d/m/Y') : '-' }}</td>
                                    <td class="py-3" style="background: transparent;">
                                        @php
                                            $dispStat = $task->display_status;
                                            $badge = \App\Models\Task::getStatusBadge($dispStat);
                                            $label = strtoupper(\App\Models\Task::getStatusLabel($dispStat));
                                        @endphp
                                        <span class="badge bg-{{ $badge }}">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="pe-4 py-3 text-end" style="background: transparent;">
                                        <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-secondary" style="background: transparent;">No active tasks at the moment.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection