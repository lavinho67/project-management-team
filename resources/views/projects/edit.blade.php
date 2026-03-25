@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--border-dim) !important;">
                    <h5 class="mb-0 fw-bold">Reconfigure Project</h5>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('projects.update', $project) }}" method="post" id="editProjectForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label font-semibold">Project Name</label>
                            <input type="text" name="nama" class="form-control form-control-premium @error('nama') is-invalid @enderror" value="{{ old('nama', $project->nama) }}" required>
                            @error('nama')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Description</label>
                            <textarea name="deskripsi" rows="4" class="form-control form-control-premium @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $project->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Deadline</label>
                            <input type="date" name="deadline" class="form-control form-control-premium @error('deadline') is-invalid @enderror" value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}">
                            @error('deadline')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Status</label>
                            <select name="status" class="form-select form-control-premium">
                                <option value="active" {{ $project->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="archived" {{ $project->status == 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>
                    </form>

                    <div class="mt-5 pt-4 border-top d-flex justify-content-between align-items-center" style="border-color: var(--border-dim) !important;">
                        @if ($project->created_by == Auth::id())
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger px-4" onclick="confirmDelete(event, 'Seluruh data proyek dan tugas di dalamnya akan dihapus secara permanen!')">
                                    <i class="fas fa-trash-alt me-2"></i> Terminate
                                </button>
                            </form>
                        @else
                            <div></div>
                        @endif

                        <div>
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-outline-secondary px-4 me-3">Cancel</a>
                            <button type="button" onclick="document.getElementById('editProjectForm').submit()" class="btn btn-primary px-4">Update Project</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection