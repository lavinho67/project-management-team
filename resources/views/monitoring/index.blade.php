@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-white mb-1">Monitoring Dashboard</h2>
            <p class="text-secondary mb-0">Pantau performa tim dan kesehatan proyek secara real-time.</p>
        </div>
        <div class="d-none d-md-block">
            <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill shadow-sm">
                <i class="fas fa-calendar-alt me-2"></i>{{ now()->format('d M Y') }}
            </span>
        </div>
    </div>

    <!-- Filter Section & Context (Premium Design) -->
    <div class="glass-card p-4 mb-5 border-0 shadow-sm d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
        @if(!$isSingleProjectUser)
        <form method="GET" action="{{ route('monitoring.index') }}" class="row g-3 align-items-end flex-grow-1 m-0">
            <div class="col-md-6 col-lg-5 px-0">
                <label class="form-label text-secondary small fw-bold mb-2">
                    <i class="fas fa-filter me-1 text-primary"></i> FILTER BY PROJECT
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-dark-soft border-0 text-secondary pe-0">
                        <i class="fas fa-filter me-2 text-primary"></i>
                    </span>
                    <select name="project_id" class="form-select bg-dark-soft border-0 text-white shadow-none ps-3" onchange="this.form.submit()" style="cursor: pointer;">
                        <option value="all" {{ $isAllProjects ? 'selected' : '' }}>
                            All Active Projects ({{ $allManagedProjects->count() }})
                        </option>
                        @foreach($allManagedProjects as $project)
                            <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                                {{ $project->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                @if(!$isAllProjects)
                    <a href="{{ route('monitoring.index') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 mb-1">
                        <i class="fas fa-times me-1"></i> Clear Filter
                    </a>
                @endif
            </div>
        </form>
        @else
        <div>
            <label class="form-label text-secondary small fw-bold mb-2">
                <i class="fas fa-project-diagram me-1 text-primary"></i> ACTIVE PROJECT
            </label>
            <h4 class="text-white fw-bold mb-0">{{ $activeProjectName }}</h4>
        </div>
        @endif
        
        <div class="text-md-end mt-3 mt-md-0">
            <!-- <span class="badge {{ $isAllProjects ? 'bg-primary-soft text-primary' : 'bg-success-soft text-success' }} px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.85rem;">
                <i class="fas {{ $isAllProjects ? 'fa-globe' : 'fa-crosshairs' }} me-2"></i> Mode: {{ $isAllProjects ? 'All Projects' : 'Single Project' }}
            </span> -->
        </div>
    </div>

    <!-- Quick Stats Section -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="stats-card glass-card h-100 p-4 border-start-primary">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stats-icon bg-primary-gradient shadow-primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="text-secondary small fw-bold">TOTAL MEMBERS</span>
                </div>
                <h2 class="display-6 fw-bold text-white mb-1">{{ $totalMembers }}</h2>
                <div class="small text-secondary text-truncate" title="{{ $activeProjectName }}"><i class="fas fa-hashtag me-1"></i>{{ $activeProjectName }}</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card glass-card h-100 p-4 border-start-success">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stats-icon bg-success-gradient shadow-success">
                        <i class="fas {{ $isAllProjects ? 'fa-project-diagram' : 'fa-tasks' }}"></i>
                    </div>
                    <span class="text-secondary small fw-bold">{{ $isAllProjects ? 'ACTIVE PROJECTS' : 'ACTIVE TASKS' }}</span>
                </div>
                <h2 class="display-6 fw-bold text-white mb-1">{{ $isAllProjects ? $totalProjects : $totalActiveTasks }}</h2>
                <div class="small text-secondary"><i class="fas fa-info-circle me-1"></i>{{ $isAllProjects ? 'Projects managed' : 'Tasks in progress' }}</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card glass-card h-100 p-4 border-start-danger">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stats-icon bg-danger-gradient shadow-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <span class="text-secondary small fw-bold">OVERDUE TASKS</span>
                </div>
                <h2 class="display-6 fw-bold text-white mb-1 text-glow-danger">{{ $totalOverdue }}</h2>
                <div class="small text-secondary text-truncate" title="{{ $activeProjectName }}"><i class="fas fa-hashtag me-1"></i>{{ $activeProjectName }}</div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card glass-card h-100 p-4 border-start-info">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="stats-icon bg-info-gradient shadow-info">
                        <i class="fas fa-check-double"></i>
                    </div>
                    <span class="text-secondary small fw-bold">COMPLETION RATE</span>
                </div>
                <div class="d-flex align-items-baseline mb-1">
                    <h2 class="display-6 fw-bold text-white mb-0">{{ $avgCompletionRate }}</h2>
                    <span class="text-info fs-4 ms-1">%</span>
                </div>
                <div class="mt-1 small text-secondary">
                    <i class="fas fa-bullseye text-success me-1"></i> <span class="text-white">{{ $avgOnTimeRate }}%</span> on-time <br/>
                    <i class="fas fa-hashtag me-1 mt-1"></i> <span class="text-truncate">{{ $activeProjectName }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Member Workload Section -->
    <div class="card glass-card border-0 mb-5 overflow-hidden shadow-lg">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <div class="d-flex align-items-center">
                <div class="bg-primary-gradient rounded p-2 me-3 shadow-sm">
                    <i class="fas fa-briefcase text-white"></i>
                </div>
                <h5 class="mb-0 fw-bold text-white">Member Workload</h5>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">MEMBER</th>
                            @if($isAllProjects)
                            <th class="text-center">PROJECT</th>
                            @endif
                            <th class="text-center">TOTAL</th>
                            <th class="text-center" title="On-time Completed">COMPLETED</th>
                            <th class="text-center" title="Completed Late">LATE REC.</th>
                            <th class="text-center">PROGRESS</th>
                            <th class="text-center">AWAITING APPROVAL</th>
                            <th class="text-center">PENDING</th>
                            <th class="text-center">OVERDUE</th>
                            <th class="pe-4" style="width: 200px;" title="Task selesai tepat waktu vs total task selesai">ON-TIME RATE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($memberWorkload as $data)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm me-3 bg-primary-soft text-primary shadow-sm fw-bold">
                                            {{ strtoupper(substr($data['member']->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-white">{{ $data['member']->name }}</div>
                                            <div class="small text-secondary fw-medium">{{ $data['member']->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                @if($isAllProjects)
                                <td class="text-center">
                                    <span class="badge bg-secondary-soft text-white px-2 border border-secondary">{{ $data['project_name'] ?? '-' }}</span>
                                </td>
                                @endif
                                <td class="text-center fw-semibold text-white">{{ $data['total'] }}</td>
                                <td class="text-center">
                                    <span class="badge bg-success-soft text-success px-2">{{ $data['completed_on_time'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-dark-soft text-white px-2 {{ $data['completed_late'] > 0 ? 'border border-secondary' : '' }}">{{ $data['completed_late'] }}</span>
                                </td>
                                <td class="text-center"><span class="badge bg-primary-soft text-primary px-2">{{ $data['in_progress'] }}</span></td>
                                <td class="text-center"><span class="badge bg-purple-soft text-purple px-2">{{ $data['review'] }}</span></td>
                                <td class="text-center"><span class="badge bg-warning-soft text-warning px-2">{{ $data['pending'] }}</span></td>
                                <td class="text-center"><span class="badge bg-danger-soft text-danger px-2 fw-bold {{ $data['overdue'] > 0 ? 'text-glow-danger' : '' }}">{{ $data['overdue'] }}</span></td>
                                <td class="pe-4">
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2 shadow-sm" style="height: 6px; background-color: rgba(255,255,255,0.05);">
                                            <div class="progress-bar bg-success-gradient" style="width: {{ $data['on_time_rate'] }}%"></div>
                                        </div>
                                        <span class="small fw-bold text-white">{{ $data['on_time_rate'] }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center py-5 text-secondary">Belum ada data member untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Project Health Section (Only Single Project or explicitly hidden if not needed) -->
    @if($isAllProjects)
    <div class="card glass-card border-0 overflow-hidden shadow-lg">
        <div class="card-header bg-transparent border-0 pt-4 px-4">
            <div class="d-flex align-items-center">
                <div class="bg-success-gradient rounded p-2 me-3 shadow-sm">
                    <i class="fas fa-heartbeat text-white"></i>
                </div>
                <h5 class="mb-0 fw-bold text-white">Project Health Overview</h5>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">PROJECT NAME</th>
                            <th class="text-center">TOTAL TASKS</th>
                            <th class="text-center">COMPLETED</th>
                            <th class="text-center">LATE REC.</th>
                            <th class="text-center">OVERDUE</th>
                            <th class="text-center">DUE TODAY</th>
                            <th class="text-center">DUE TOMORROW</th>
                            <th class="text-center" style="width: 120px;">ON-TIME RATE</th>
                            <th class="pe-4" style="width: 250px;">PROGRESS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projectHealth as $data)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-white mb-1">{{ $data['project']->nama }}</div>
                                    <div class="text-secondary small text-truncate fw-medium" style="max-width: 250px;">{{ $data['project']->deskripsi ?? 'No internal description' }}</div>
                                </td>
                                <td class="text-center text-white fw-medium">{{ $data['total'] }}</td>
                                <td class="text-center text-success fw-bold">{{ $data['completed'] - $data['completed_late'] }}</td>
                                <td class="text-center text-secondary fw-bold">{{ $data['completed_late'] }}</td>
                                <td class="text-center text-danger fw-bold">{{ $data['overdue'] }}</td>
                                <td class="text-center text-warning fw-bold">{{ $data['due_today'] }}</td>
                                <td class="text-center text-info fw-bold">{{ $data['due_tomorrow'] }}</td>
                                <td class="text-center">
                                    <span class="badge bg-success-soft text-success px-2">{{ $data['on_time_rate'] }}%</span>
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex flex-column">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="small text-secondary fw-medium">{{ $data['progress'] < 50 ? 'Alert' : ($data['progress'] < 100 ? 'On Track' : 'Done') }}</span>
                                            <span class="small fw-bold text-white">{{ $data['progress'] }}%</span>
                                        </div>
                                        <div class="progress shadow-sm" style="height: 8px;">
                                            <div class="progress-bar {{ $data['progress'] < 40 ? 'bg-danger-gradient' : ($data['progress'] < 80 ? 'bg-primary-gradient' : 'bg-success-gradient') }}" style="width: {{ $data['progress'] }}%"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center py-5 text-secondary">Belum ada proyek yang aktif untuk filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    /* Premium Glass Design System */
    :root {
        --glass-bg: rgba(30, 41, 59, 0.7);
        --glass-border: rgba(255, 255, 255, 0.08);
        --accent-primary: #38bdf8;
        --accent-success: #10b981;
        --accent-danger: #f43f5e;
        --accent-warning: #fbbf24;
        --accent-info: #22d3ee;
    }

    body {
        background-color: #0f172a; /* Deep Space Blue */
        color: #e2e8f0;
    }

    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
    }

    .bg-dark-soft {
        background-color: rgba(15, 23, 42, 0.6);
    }

    /* Form Styles */
    .form-select option {
        background-color: #1e293b;
        color: white;
    }

    /* Stats Cards Customization */
    .stats-card {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .stats-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.5);
        border-color: rgba(255, 255, 255, 0.15);
    }
    .border-start-primary { border-left: 5px solid var(--accent-primary) !important; }
    .border-start-success { border-left: 5px solid var(--accent-success) !important; }
    .border-start-danger { border-left: 5px solid var(--accent-danger) !important; }
    .border-start-info { border-left: 5px solid var(--accent-info) !important; }

    .stats-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: white;
    }

    /* Gradients */
    .bg-primary-gradient { background: linear-gradient(135deg, #0ea5e9 0%, #38bdf8 100%); }
    .bg-success-gradient { background: linear-gradient(135deg, #059669 0%, #10b981 100%); }
    .bg-danger-gradient { background: linear-gradient(135deg, #e11d48 0%, #f43f5e 100%); }
    .bg-info-gradient { background: linear-gradient(135deg, #0891b2 0%, #22d3ee 100%); }

    /* Shadow effects */
    .shadow-primary { box-shadow: 0 4px 14px 0 rgba(14, 165, 233, 0.4); }
    .shadow-success { box-shadow: 0 4px 14px 0 rgba(16, 185, 129, 0.4); }
    .shadow-danger { box-shadow: 0 4px 14px 0 rgba(244, 63, 94, 0.4); }
    .shadow-info { box-shadow: 0 4px 14px 0 rgba(34, 211, 238, 0.4); }

    /* Badges Soft Soft */
    .bg-primary-soft { background: rgba(56, 189, 248, 0.12); }
    .bg-success-soft { background: rgba(16, 185, 129, 0.12); }
    .bg-danger-soft { background: rgba(244, 63, 94, 0.12); }
    .bg-warning-soft { background: rgba(251, 191, 36, 0.12); }
    .bg-info-soft { background: rgba(34, 211, 238, 0.12); }

    /* Table Customization */
    .table-custom thead th {
        background: rgba(255, 255, 255, 0.04);
        color: #94a3b8;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        padding-top: 1.1rem;
        padding-bottom: 1.1rem;
        border: none;
        text-transform: uppercase;
    }
    .table-custom tbody td {
        padding: 1.25rem 0.75rem;
        border-color: rgba(255, 255, 255, 0.04);
        vertical-align: middle;
        background: transparent;
    }
    .table-custom tbody tr {
        transition: all 0.2s ease;
    }
    .table-custom tbody tr:hover {
        background: rgba(255, 255, 255, 0.03);
    }

    /* Avatar */
    .avatar-sm {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    /* Progress Customization */
    .progress {
        background-color: rgba(255, 255, 255, 0.08);
        border-radius: 100px;
        overflow: hidden;
    }

    .text-glow-danger {
        text-shadow: 0 0 10px rgba(244, 63, 94, 0.5);
    }
</style>
@endpush
