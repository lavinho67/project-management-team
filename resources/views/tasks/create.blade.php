@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--border-dim) !important;">
                    <h5 class="mb-0 fw-bold">Allocate New Task</h5>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('tasks.store') }}" method="post">
                        @csrf
                        <input type="hidden" name="project_id" value="{{ $project->id }}">

                        <div class="mb-4">
                            <label class="form-label font-semibold">Active Project</label>
                            <input type="text" class="form-control form-control-premium text-secondary" value="{{ $project->nama }}" readonly style="background-color: var(--bg-main) !important; border-color: var(--border-dim) !important;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Task Designation</label>
                            <input type="text" name="judul" class="form-control form-control-premium @error('judul') is-invalid @enderror" value="{{ old('judul') }}" required placeholder="e.g. Implement Navigation Protocol">
                            @error('judul')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Specifications</label>
                            <textarea name="deskripsi" rows="4" class="form-control form-control-premium @error('deskripsi') is-invalid @enderror" placeholder="Task parameters and execution details...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label font-semibold">Assign Operatives</label>
                                <select name="assignee_ids[]" id="assignee_ids" class="form-control select2" multiple data-placeholder="Select team members...">
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}" {{ (is_array(old('assignee_ids')) && in_array($member->id, old('assignee_ids'))) ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-secondary mt-1 d-block">Multiple selections permitted.</small>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label font-semibold">Priority Level</label>
                                <select name="priority" class="form-select form-control-premium" required>
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Deadline</label>
                            <input type="date" name="deadline" class="form-control form-control-premium @error('deadline') is-invalid @enderror" value="{{ old('deadline') }}" min="{{ date('Y-m-d') }}">
                            @error('deadline')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end align-items-center mt-5 pt-3 border-top" style="border-color: var(--border-dim) !important;">
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-outline-secondary px-4 me-3">Cancel</a>
                            <button type="submit" class="btn btn-primary px-4">Initialize Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
    });
</script>
@endpush
@endsection