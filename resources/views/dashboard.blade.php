@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Dashboard</h2>
            <hr>
            
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card mb-3 border-info">
                        <div class="card-body">
                            <h6 class="text-secondary small text-uppercase fw-bold">Total Projects</h6>
                            <h2 class="mb-0 fw-bold">{{ $totalProjects }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card mb-3 border-warning">
                        <div class="card-body">
                            <h6 class="text-secondary small text-uppercase fw-bold">Pending Tasks</h6>
                            <h2 class="mb-0 fw-bold">{{ $pendingTasks }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card mb-3 border-primary">
                        <div class="card-body">
                            <h6 class="text-secondary small text-uppercase fw-bold">In Progress</h6>
                            <h2 class="mb-0 fw-bold">{{ $progressTasks }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card mb-3 border-success">
                        <div class="card-body">
                            <h6 class="text-secondary small text-uppercase fw-bold">Completed</h6>
                            <h2 class="mb-0 fw-bold text-success">{{ $completedTasks }}</h2>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4 shadow-sm border-0" style="background-color: transparent;">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background-color: var(--bg-card); border-bottom: 1px solid var(--border-dim) !important; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem; border: 1px solid var(--border-dim);">
                    <h5 class="mb-0 fw-bold">My Active Tasks</h5>
                    <span class="badge" style="background: rgba(56, 189, 248, 0.1); color: var(--accent-primary); border: 1px solid rgba(56, 189, 248, 0.3);">REAL-TIME DATA</span>
                </div>
                <div class="card-body p-0" style="background-color: var(--bg-card); border: 1px solid var(--border-dim); border-top: none; border-bottom-left-radius: 0.5rem; border-bottom-right-radius: 0.5rem;">
                    <div class="table-responsive">
                        <table class="table mb-0 table-borderless" style="color: var(--text-primary); width: 100%; table-layout: fixed;">
                            <thead style="background-color: rgba(255, 255, 255, 0.02); border-bottom: 1px solid var(--border-dim);">
                                <tr>
                                    <th class="ps-4 py-3 text-secondary small text-uppercase fw-bold" style="background: transparent; width: 22%;">Task</th>
                                    <th class="py-3 text-secondary small text-uppercase fw-bold" style="background: transparent; width: 22%;">Project</th>
                                    <th class="py-3 text-secondary small text-uppercase fw-bold" style="background: transparent; width: 22%;">Deadline</th>
                                    <th class="py-3 text-secondary small text-uppercase fw-bold" style="background: transparent; width: 22%;">Status</th>
                                    <th class="pe-4 py-3 text-secondary small text-uppercase fw-bold text-end" style="background: transparent; width: 12%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($myTasks as $task)
                                <tr style="border-bottom: 1px solid var(--border-dim); transition: background 0.2s;">
                                    <td class="ps-4 py-3 fw-semibold" style="background: transparent; color: var(--text-primary); word-wrap: break-word;">{{ $task->judul }}</td>
                                    <td class="py-3" style="background: transparent; color: var(--text-secondary); word-wrap: break-word;">{{ $task->project->nama }}</td>
                                    <td class="py-3" style="background: transparent; color: var(--text-secondary);">{{ $task->deadline ? $task->deadline->format('d/m/Y') : '-' }}</td>
                                    <td class="py-3" style="background: transparent;">
                                        <span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'progress' ? 'info' : ($task->status == 'review' ? 'warning' : 'secondary')) }}">
                                            {{ strtoupper($task->status) }}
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