@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--border-dim) !important;">
                    <h5 class="mb-0 fw-bold">Initialize Project</h5>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('projects.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="" class="form-label font-semibold">Project Name</label>
                            <input type="text" name="nama" class="form-control form-control-premium @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required placeholder="e.g. Operation Phoenix">
                            @error('nama')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Description</label>
                            <textarea name="deskripsi" rows="4" class="form-control form-control-premium @error('deskripsi') is-invalid @enderror" placeholder="Project parameters and objectives...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Deadline</label>
                            <input type="date" name="deadline" class="form-control form-control-premium @error('deadline') is-invalid @enderror" value="{{ old('deadline') }}" min="{{ date('Y-m-d') }}">
                            @error('deadline')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end align-items-center mt-5 pt-3 border-top" style="border-color: var(--border-dim) !important;">
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary px-4 me-3">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">Create Project</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>    
@endsection