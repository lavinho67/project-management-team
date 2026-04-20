@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--border-dim) !important;">
                    <h5 class="mb-0 fw-bold">{{ $task->judul }}</h5>
                    <div>
                        @if ($canEdit)
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary px-3 me-2">Edit</a>
                        @endif
                        <a href="{{ route('projects.show', $task->project) }}" class="btn btn-sm btn-outline-secondary px-3">Back to project</a>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Project</h6>
                            <p class="mb-3">{{ $task->project->nama }}</p>
                            
                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Assigned Operatives</h6>
                            <p class="mb-3"> 
                                @if($task->assignees->count() > 0)
                                    @foreach($task->assignees as $assignee)
                                        <span class="badge" style="background: rgba(56, 189, 248, 0.1); color: var(--accent-primary); border: 1px solid rgba(56, 189, 248, 0.3);">{{ $assignee->name }}</span>
                                    @endforeach
                                @else
                                    <span class="text-secondary italic">Unassigned</span>
                                @endif
                            </p>

                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Initiated By</h6>
                            <p class="mb-0">{{ $task->creator->name }}</p>
                        </div>
                        <div class="col-md-6 border-start ps-md-4" style="border-color: var(--border-dim) !important;">
                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Priority Level</h6>
                            <p class="mb-3">
                                <span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">
                                {{ strtoupper($task->priority) }}
                                </span>
                            </p>
                            
                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Current Status</h6>
                            <p class="mb-3">
                                @php
                                    $dispStat = $task->display_status;
                                    $badge = \App\Models\Task::getStatusBadge($dispStat);
                                    $label = strtoupper(\App\Models\Task::getStatusLabel($dispStat, $isManager));
                                @endphp
                                <span class="badge bg-{{ $badge }}">
                                    {{ $label }}
                                </span>
                            </p>

                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Deadline Date</h6>
                            @php
                                $deadlineColor = 'text-secondary';
                                if ($task->isOverdue() || $task->isDeadlineToday()) $deadlineColor = 'text-danger fw-bold';
                                elseif ($task->isDeadlineTomorrow()) $deadlineColor = 'text-warning fw-bold';
                            @endphp
                            <p class="mb-0 {{ $deadlineColor }}">
                                <i class="far fa-calendar-alt me-1"></i> {{ $task->deadline ? $task->deadline->format('d M Y') : '-' }}
                                @if($task->isCompletedLate())
                                    <span class="badge bg-dark-soft text-light border ms-1" title="Late details"><i class="fas fa-clock text-danger me-1"></i>Late {{ $task->late_days }}d</span>
                                @elseif($task->isOverdue())
                                    <span class="badge bg-danger ms-1 text-glow-danger"><i class="fas fa-exclamation-circle"></i></span>
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($task->completed_at)
                    <div class="row mb-4 pt-3 border-top" style="border-color: var(--border-dim) !important;">
                        <div class="col-12">
                            <h6 class="text-secondary small text-uppercase fw-bold mb-2">Completion Timestamp</h6>
                            <p class="mb-0 text-success fw-bold">
                                <i class="fas fa-check-double me-1"></i> {{ $task->completed_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>
                    @endif

                    <div class="mb-4 pt-3 border-top" style="border-color: var(--border-dim) !important;">
                        <h6 class="text-secondary small text-uppercase fw-bold mb-2">Specifications</h6>
                        <div class="p-3 rounded" style="background-color: rgba(255,255,255,0.02); border: 1px solid var(--border-dim);">
                            <p class="mb-0">{{ $task->deskripsi ?? 'No parameters defined.' }}</p>
                        </div>
                    </div>

                    {{-- Subtasks / Checklists --}}
                    <div class="mb-4 pt-3 border-top" style="border-color: var(--border-dim) !important;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="text-secondary small text-uppercase fw-bold mb-0">Checklist / Subtasks</h6>
                            @if ($canEdit)
                            <span class="badge bg-secondary" style="cursor: pointer;" data-bs-toggle="collapse" data-bs-target="#addSubtaskForm">
                                <i class="fas fa-plus"></i> Add Item
                            </span>
                            @endif
                        </div>

                        {{-- Progress Bar --}}
                        @php
                            $subtasksTotal = $task->subtasks->count();
                            $subtasksCompleted = $task->subtasks->where('is_completed', true)->count();
                            $subtasksProgress = $subtasksTotal > 0 ? ($subtasksCompleted / $subtasksTotal) * 100 : 0;
                        @endphp
                        @if ($subtasksTotal > 0)
                        <div class="d-flex align-items-center mb-3">
                            <div class="progress flex-grow-1" style="height: 6px; background-color: var(--bg-main); border: 1px solid var(--border-dim);">
                                <div class="progress-bar bg-{{ $subtasksProgress == 100 ? 'success' : 'info' }}" style="width: {{ $subtasksProgress }}%; transition: width 0.4s;"></div>
                            </div>
                            <small class="ms-2 text-secondary">{{ round($subtasksProgress) }}%</small>
                        </div>
                        @endif

                        <div class="collapse mb-3" id="addSubtaskForm">
                            <form action="{{ route('tasks.add-subtask', $task) }}" method="POST" id="form-add-subtask">
                                @csrf
                                <div class="input-group input-group-sm">
                                    <input type="text" name="title" class="form-control form-control-premium border-end-0" placeholder="New checklist item..." required>
                                    <button class="btn btn-outline-primary fw-bold" type="submit">Save</button>
                                </div>
                            </form>
                        </div>

                        <div class="list-group" id="subtasksList">
                            @forelse ($task->subtasks as $sub)
                                <div class="list-group-item d-flex justify-content-between align-items-center p-2 rounded mb-2 shadow-sm subtask-item" style="background-color: var(--bg-card); border: 1px solid var(--border-dim);" data-id="{{ $sub->id }}">
                                    <div class="form-check mb-0 d-flex align-items-center">
                                        <input class="form-check-input subtask-checkbox me-2" type="checkbox" style="background-color: var(--bg-main); border-color: var(--border-dim);" {{ $sub->is_completed ? 'checked' : '' }} 
                                            @if (!$canEdit) disabled @endif>
                                        <label class="form-check-label {{ $sub->is_completed ? 'text-decoration-line-through text-secondary' : 'fw-semibold' }}" style="color: var(--text-primary); cursor: pointer; transition: 0.3s;">
                                            {{ $sub->title }}
                                        </label>
                                    </div>
                                    @if ($canEdit)
                                        <button class="btn btn-sm btn-link text-danger p-0 subtask-delete-btn"><i class="fas fa-times"></i></button>
                                    @endif
                                </div>
                            @empty
                                <div class="text-secondary small italic text-center py-2" style="background-color: rgba(255,255,255,0.02); border: 1px dashed var(--border-dim); border-radius: 0.5rem;">No subtasks appended.</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Awaiting Approval Banner --}}
                    @if ($task->status === 'review')
                    <div class="card mb-4 shadow-sm" style="border: 1px solid rgba(139, 92, 246, 0.4) !important;">
                        <div class="card-body p-4">
                            @if ($isManager)
                                {{-- Manager: Approve / Send Back --}}
                                <div class="text-center">
                                    <div class="mb-3">
                                        <span class="badge bg-purple px-3 py-2" style="font-size: 0.8rem;">
                                            <i class="fas fa-clipboard-check me-1"></i> AWAITING YOUR APPROVAL
                                        </span>
                                    </div>
                                    <p class="text-secondary small mb-3">Review pekerjaan dan tentukan apakah task ini siap diselesaikan.</p>
                                    <div class="d-flex justify-content-center gap-3">
                                        <form action="{{ route('tasks.update-status', $task) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <input type="hidden" name="keterangan" value="Approved by manager">
                                            <button type="submit" class="btn btn-success px-4">
                                                <i class="fas fa-check-double me-2"></i>Approve & Complete
                                            </button>
                                        </form>
                                        <form action="{{ route('tasks.update-status', $task) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="progress">
                                            <input type="hidden" name="keterangan" value="Sent back for revision by manager">
                                            <button type="submit" class="btn btn-outline-warning px-4">
                                                <i class="fas fa-undo me-2"></i>Send Back to Progress
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                {{-- Member: Info banner --}}
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <span class="badge bg-purple-soft text-purple p-2" style="font-size: 1.2rem;"><i class="fas fa-hourglass-half"></i></span>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-purple mb-1">Awaiting Approval</h6>
                                        <p class="text-secondary small mb-0">Task ini sedang menunggu review dan approval dari manager.</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- Status Update Form --}}
                    @if ($canEdit && $task->status !== 'completed')
                    <div class="card mb-4 shadow-sm border-info" style="border: 1px solid rgba(56, 189, 248, 0.3) !important;">
                        <div class="card-header py-3" style="background-color: rgba(56, 189, 248, 0.05); border-bottom: 1px solid rgba(56, 189, 248, 0.2);">
                            <h6 class="mb-0 fw-bold text-info">Update Protocol Status</h6>
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('tasks.update-status', $task) }}" method="POST" id="statusForm">
                                @csrf
                                @method('PATCH')
                                <div class="row align-items-center">
                                    <div class="col-md-4 mb-3 mb-md-0">
                                        <select name="status" class="form-select form-control-premium">
                                            <option value="{{ $task->status }}" selected>{{ \App\Models\Task::getStatusLabel($task->status, false) }} (current)</option>
                                            @php
                                                $nextStatus = \App\Models\Task::getNextStatus($task->status);
                                            @endphp
                                            @if ($nextStatus && ($nextStatus !== 'completed' || $isManager))
                                                <option value="{{ $nextStatus }}">→ {{ \App\Models\Task::getStatusLabel($nextStatus, false) }}</option>
                                            @endif
                                            @if ($isManager)
                                                {{-- Manager can also send back to any previous status --}}
                                                @foreach (\App\Models\Task::STATUS_FLOW as $s)
                                                    @if (\App\Models\Task::getStatusIndex($s) < \App\Models\Task::getStatusIndex($task->status))
                                                        <option value="{{ $s }}">← {{ \App\Models\Task::getStatusLabel($s, false) }}</option>
                                                    @endif
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <input type="text" name="keterangan" class="form-control form-control-premium" placeholder="Execution notes (optional)">
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <button type="submit" class="btn btn-primary w-100">Commit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif

                    <div class="card mb-4 shadow-sm">
                        <div class="card-header py-3" style="border-bottom: 1px solid var(--border-dim) !important;">
                            <h6 class="mb-0 fw-bold">Communication Log</h6>
                        </div>
                        <div class="card-body p-4">
                            <div class="comments-list mb-4 pe-2" style="max-height: 350px; overflow-y: auto;">
                                @forelse ($task->comments as $comment)
                                    <div class="mb-3 p-3 rounded shadow-sm" style="background-color: var(--bg-main); border: 1px solid var(--border-dim);">
                                        <div class="d-flex justify-content-between mb-2">
                                            <strong style="color: var(--accent-primary);">{{ $comment->user->name }}</strong>
                                            <small class="text-secondary">{{ $comment->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-0">{{ $comment->komentar }}</p>
                                    </div>
                                @empty
                                    <div class="text-center py-4">
                                        <i class="far fa-comments fa-2x text-secondary mb-2"></i>
                                        <p class="text-secondary mb-0">No comms established.</p>
                                    </div>
                                @endforelse
                            </div>

                            <form action="{{ route('tasks.add-comment', $task) }}" method="POST" id="commentForm">
                                @csrf
                                <div class="input-group">
                                    <input type="text" name="komentar" class="form-control form-control-premium border-end-0" placeholder="Transmit message..." required>
                                    <button type="submit" class="btn btn-primary">Send</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Attachments</h6>
                            @if ($canEdit)
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">+ Upload</button>       
                            @endif
                        </div>
                        <div class="card-body">
                            @forelse ($task->attachments as $attachment)
                                <div class="d-flex justify-content-between align-items-center mb-3 p-3 border rounded shadow-sm" style="border-color: var(--border-dim) !important;">
                                    <div class="d-flex align-items-center">
                                        @if(str_starts_with($attachment->file_type, 'image/'))
                                            <div class="me-3">
                                                <img src="{{ asset('storage/'.$attachment->file_path) }}" 
                                                     alt="{{ $attachment->file_name }}"
                                                     class="img-thumbnail cursor-pointer"
                                                     style="width: 50px; height: 50px; object-fit: cover; border-color: var(--border-dim);"
                                                     data-bs-toggle="modal" 
                                                     data-bs-target="#imageModal{{ $attachment->id }}">
                                            </div>
                                        @else
                                            <div class="me-3 p-2 rounded bg-dark border" style="border-color: var(--border-dim) !important;">
                                                <i class="fas fa-file-alt fa-lg text-secondary"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <a href="{{ asset('storage/'.$attachment->file_path) }}" target="_blank" class="text-decoration-none fw-bold text-primary">
                                                {{ $attachment->file_name }}
                                            </a>
                                            <br>
                                            <small class="text-secondary">({{ round($attachment->file_size / 1024, 2) }} KB)</small>
                                        </div>
                                    </div>
                                    <small class="text-secondary">{{ $attachment->created_at->format('d/M/Y') }}</small>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="fas fa-paperclip fa-2x text-secondary mb-2"></i>
                                    <p class="text-secondary mb-0">No attachments found.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-header py-3" style="border-bottom: 1px solid var(--border-dim) !important;">
                    <h6 class="mb-0 fw-bold">Telemetry History</h6>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    @forelse ($task->statusUpdates as $update)
                        <div class="mb-3 p-3 border-bottom" style="border-color: var(--border-dim) !important;">
                            <small class="text-secondary d-block mb-2">{{ $update->created_at->format('d/m/Y H:i') }}</small>
                            <div class="mb-2">
                                <span class="badge bg-{{ \App\Models\Task::getStatusBadge($update->dari_status) }}">{{ \App\Models\Task::getStatusLabel($update->dari_status, $isManager) }}</span>
                                <i class="fas fa-chevron-right text-secondary mx-2 small"></i>
                                <span class="badge bg-{{ \App\Models\Task::getStatusBadge($update->ke_status) }}">{{ \App\Models\Task::getStatusLabel($update->ke_status, $isManager) }}</span>
                            </div>
                            @if ($update->keterangan)
                                <p class="small text-primary mb-1">{{ $update->keterangan }}</p>
                            @endif
                            <small class="text-secondary italic">Authored by {{ $update->user->name }}</small>
                        </div>
                    @empty
                        <p class="text-center text-secondary py-3">No activity logs recorded.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Image Preview Modals (outside card to prevent flickering) --}}
@foreach ($task->attachments as $attachment)
    @if(str_starts_with($attachment->file_type, 'image/'))
    <div class="modal fade" id="imageModal{{ $attachment->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $attachment->file_name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-0">
                    <img src="{{ asset('storage/'.$attachment->file_path) }}" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <a href="{{ asset('storage/'.$attachment->file_path) }}" download class="btn btn-primary">Download</a>
                </div>
            </div>
        </div>
    </div>
    @endif
@endforeach

<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('tasks.add-attachment', $task) }}" method="POST" enctype="multipart/form-data">
                @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Upload File</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Choose File</label>
                        <input type="file" name="file" id="fileInput" class="form-control" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip,.rar" required>
                        <small class="text-muted">Max 10MB</small>
                    </div>
                    
                    <div class="mb-3 text-center d-none" id="imagePreviewContainer">
                        <p class="text-muted mb-2">Image Preview:</p>
                        <img id="imagePreview" src="" alt="Preview" class="img-fluid rounded border" style="max-height: 250px; object-fit: contain;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('statusForm')?.addEventListener('submit', function(e){
        e.preventDefault();
        let form = this;
        let formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success){
                location.reload();
            }
        });
    });

    document.getElementById('commentForm')?.addEventListener('submit', function(e){
        e.preventDefault();
        let form = this;
        let formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success){
                location.reload();
            }
        });
    });

    // File Upload Preview
    document.getElementById('fileInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const previewContainer = document.getElementById('imagePreviewContainer');
        const previewImage = document.getElementById('imagePreview');
        
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(event) {
                previewImage.src = event.target.result;
                previewContainer.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('d-none');
            previewImage.src = '';
        }
    });

    // Subtasks Scripts
    document.getElementById('form-add-subtask')?.addEventListener('submit', function(e) {
        e.preventDefault();
        let form = this;
        let formData = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(response => response.json())
        .then(data => { if(data.success) location.reload(); });
    });

    document.querySelectorAll('.subtask-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            let container = this.closest('.subtask-item');
            let subtaskId = container.dataset.id;
            let isCompleted = this.checked ? 1 : 0;
            
            let formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('_method', 'PATCH');
            formData.append('is_completed', isCompleted);

            fetch(`/subtasks/${subtaskId}/toggle`, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                }
            });
        });
    });

    document.querySelectorAll('.subtask-delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if(!confirm('Deactivate subtask?')) return;
            let subtaskId = this.closest('.subtask-item').dataset.id;
            
            let formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('_method', 'DELETE');

            fetch(`/subtasks/${subtaskId}`, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => { if(data.success) location.reload(); });
        });
    });

    // Reset preview on modal close
    document.getElementById('uploadModal')?.addEventListener('hidden.bs.modal', function () {
        document.getElementById('fileInput').value = '';
        document.getElementById('imagePreviewContainer').classList.add('d-none');
        document.getElementById('imagePreview').src = '';
    });
</script>
@endpush
@endsection