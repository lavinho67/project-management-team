@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Projects</h2>
                <a href="{{ route('projects.create') }}" class="btn btn-primary">+ New Project</a>
            </div>
            <hr>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <ul class="nav nav-tabs mb-4 px-2 flex-nowrap overflow-x-auto overflow-y-hidden" id="projectTabs" style="white-space: nowrap;">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#active-tab">Active Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#archived-tab">Archived Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#completed-tab">Completed Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#owned-tab">Owned Projects</a>
                </li>
            </ul>

            <div class="tab-content">
                {{-- Tab Active Projects --}}
                <div class="tab-pane fade show active" id="active-tab">
                    <div class="row">
                        @forelse ($activeProjects as $project)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm border-info" style="border-width: 1px !important;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title mb-0 fw-bold">{{ $project->nama }}</h5>
                                        <span class="badge bg-success">ACTIVE</span>
                                    </div>
                                    <p class="text-secondary small mb-3" style="height: 40px; overflow: hidden;">{{ Str::limit($project->deskripsi, 80) }}</p>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-secondary">Overall Progress</small>
                                            <small class="fw-bold text-info">{{ $project->progress }}%</small>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ $project->progress }}%"></div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top" style="border-color: var(--border-dim) !important;">
                                        <small class="text-secondary">
                                            <i class="far fa-calendar-alt me-1"></i> {{ $project->deadline ? $project->deadline->format('d M') : 'No Date' }}
                                        </small>
                                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary px-3 text-uppercase">Open</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 py-5 text-center">
                            <i class="fas fa-satellite-dish fa-3x text-secondary mb-3 opacity-50"></i>
                            <p class="text-secondary">No active project streams detected.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                {{-- Tab Owned Projects --}}
                <div class="tab-pane fade" id="owned-tab">
                    <div class="row">
                        @forelse ($ownedProjects as $project)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm border-primary">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title mb-0 fw-bold">{{ $project->nama }}</h5>
                                        <span class="badge bg-info">OWNER</span>
                                    </div>
                                    <p class="text-secondary small mb-3" style="height: 40px; overflow: hidden;">{{ Str::limit($project->deskripsi, 80) }}</p>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-secondary">Commander Access</small>
                                            <small class="fw-bold">{{ $project->members->count() }} members</small>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar bg-info" style="width: 100%"></div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top" style="border-color: var(--border-dim) !important;">
                                        <span class="badge bg-{{ $project->status == 'active' ? 'success' : ($project->status == 'completed' ? 'primary' : 'secondary') }}">
                                            {{ strtoupper($project->status) }}
                                        </span>
                                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-primary px-3 text-uppercase">Control</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 py-5 text-center">
                            <p class="text-secondary">No tactical project ownership established.</p>
                        </div> 
                        @endforelse
                    </div>
                </div>

                {{-- Tab Completed --}}
                <div class="tab-pane fade" id="completed-tab">
                    <div class="row">
                        @forelse ($completedProjects as $project)
                        <div class="col-md-4 mb-4 opacity-75">
                            <div class="card h-100 shadow-sm border-success">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title mb-0 fw-bold">{{ $project->nama }}</h5>
                                        <span class="badge bg-primary">COMPLETED</span>
                                    </div>
                                    <p class="text-secondary small mb-3">{{ Str::limit($project->deskripsi, 80) }}</p>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-secondary">Mission Status</small>
                                            <small class="fw-bold text-success">100% SUCCESS</small>
                                        </div>
                                        <div class="progress">
                                            <div class="progress-bar bg-success" style="width: 100%"></div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top" style="border-color: var(--border-dim) !important;">
                                        <small class="text-secondary">Archive #{{ $project->id }}</small>
                                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-success px-3">REVIEW</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 py-5 text-center">
                            <i class="fas fa-check-double fa-3x text-secondary mb-3 opacity-25"></i>
                            <p class="text-secondary">No completed mission logs found.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                {{-- Tab Archived --}}
                <div class="tab-pane fade" id="archived-tab">
                    <div class="row">
                        @forelse ($archivedProjects as $project)
                        <div class="col-md-4 mb-4 grayscale">
                            <div class="card h-100 shadow-sm" style="opacity: 0.6;">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title mb-0 fw-bold">{{ $project->nama }}</h5>
                                        <span class="badge bg-secondary">ARCHIVED</span>
                                    </div>
                                    <p class="text-secondary small mb-3">{{ Str::limit($project->deskripsi, 80) }}</p>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top" style="border-color: var(--border-dim) !important;">
                                        <small class="text-secondary">Project Stored</small>
                                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-secondary px-3">VIEW</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 py-5 text-center">
                            <i class="fas fa-archive fa-3x text-secondary mb-3 opacity-25"></i>
                            <p class="text-secondary">No encrypted project storage found.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection