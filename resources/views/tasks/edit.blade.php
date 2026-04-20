@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--border-dim) !important;">
                    <h5 class="mb-0 fw-bold">Reconfigure Task</h5>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('tasks.update', $task) }}" id="editTaskForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label font-semibold">Active Project</label>
                            <input type="text" class="form-control form-control-premium text-secondary" value="{{ $project->nama }}" readonly style="background-color: var(--bg-main) !important; border-color: var(--border-dim) !important;">
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Task Designation</label>
                            <input type="text" name="judul" class="form-control form-control-premium @error('judul') is-invalid @enderror" value="{{ old('judul', $task->judul) }}" required>
                            @error('judul')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label font-semibold">Specifications</label>
                            <textarea name="deskripsi" rows="4" class="form-control form-control-premium @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $task->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label font-semibold">Assigned Operatives</label>
                                @php
                                    $currentAssigneeIds = $task->assignees->pluck('id')->toArray();
                                @endphp
                                <select name="assignee_ids[]" id="assignee_ids" class="form-control select2" multiple data-placeholder="Select team members...">
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}" {{ (is_array(old('assignee_ids', $currentAssigneeIds)) && in_array($member->id, old('assignee_ids', $currentAssigneeIds))) ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-secondary mt-1 d-block">Multiple selections permitted.</small>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label font-semibold">Priority Level</label>
                                <select name="priority" class="form-select form-control-premium" required>
                                    <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label font-semibold">Deadline</label>
                                <input type="date" name="deadline" class="form-control form-control-premium @error('deadline') is-invalid @enderror" value="{{ old('deadline', $task->deadline?->format('Y-m-d')) }}">
                                @error('deadline')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label font-semibold">Status</label>
                                <select name="status" class="form-select form-control-premium" required>
                                    <option value="{{ $task->status }}" selected>{{ \App\Models\Task::getStatusLabel($task->status, false) }} (current)</option>
                                    @php
                                        $nextStatus = \App\Models\Task::getNextStatus($task->status);
                                    @endphp
                                    @if ($nextStatus && ($nextStatus !== 'completed' || $isManager))
                                        <option value="{{ $nextStatus }}">→ {{ \App\Models\Task::getStatusLabel($nextStatus, false) }}</option>
                                    @endif
                                    @if ($isManager)
                                        @foreach (\App\Models\Task::STATUS_FLOW as $s)
                                            @if (\App\Models\Task::getStatusIndex($s) < \App\Models\Task::getStatusIndex($task->status))
                                                <option value="{{ $s }}">← {{ \App\Models\Task::getStatusLabel($s, false) }}</option>
                                            @endif
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </form>

                    <div class="mt-4 pt-4 border-top d-flex justify-content-between align-items-center" style="border-color: var(--border-dim) !important;">
                        @if ($task->project->members()->where('user_id', Auth::id())->first()?->pivot->role == 'manager')
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger px-3" onclick="confirmDelete(event, 'Tugas ini akan dihapus secara permanen dari sistem!')">
                                    <i class="fas fa-trash-alt me-2"></i> Terminate Task
                                </button>
                            </form>
                        @else
                            <div></div>
                        @endif

                        <div>
                            <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-secondary px-4 me-3">Cancel</a>
                            <button type="button" onclick="document.getElementById('editTaskForm').submit()" class="btn btn-primary px-4">Update Task</button>
                        </div>
                    </div>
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