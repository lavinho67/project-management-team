@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto mb-10">
    <!-- Top Actions Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-2">{{ $task->judul }}</h1>
            <p class="text-[#6b6860] font-light text-sm">Designation within <span class="font-bold border-b border-[#E8E4DC] pb-0.5">{{ $task->project->nama }}</span></p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('projects.show', $task->project) }}" class="border border-[#c8c4b8] uppercase tracking-widest text-[10px] px-6 py-2.5 rounded-sm text-[#1a1a18] hover:bg-[#FAFAF8] transition shadow-sm">Project Hub</a>
            @if ($canEdit)
                <a href="{{ route('tasks.edit', $task) }}" class="bg-[#FAFAF8] border border-[#E8E4DC] text-[#1a1a18] text-[10px] uppercase tracking-widest px-6 py-2.5 rounded-sm shadow-sm hover:-translate-y-0.5 transition-transform font-bold"><i class="fas fa-sliders-h mr-2"></i> Configure</a>
            @endif
        </div>
    </div>

    <!-- Main Grid -->
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Column -->
        <div class="flex-1 min-w-0 space-y-6">
            
            <!-- Metadata Breakdown -->
            <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <span class="block text-[10px] text-[#9a957e] uppercase tracking-widest mb-1 font-bold">Status</span>
                        @php
                            $status = $task->status;
                            $statusColors = [
                                'pending' => 'border-yellow-200 text-yellow-700 bg-yellow-50',
                                'progress' => 'border-blue-200 text-blue-700 bg-blue-50',
                                'review' => 'border-purple-200 text-purple-700 bg-purple-50',
                                'completed' => 'border-green-200 text-green-700 bg-green-50'
                            ];
                            $statusClass = $statusColors[$status] ?? 'border-[#E8E4DC] text-[#6b6860]';
                            $label = strtoupper(\App\Models\Task::getStatusLabel($status, $isManager));
                        @endphp
                        <div class="flex items-center gap-2">
                            <span class="border px-2 py-0.5 rounded-sm text-[10px] font-bold tracking-widest {{ $statusClass }} inline-block">{{ $label }}</span>
                            
                            @if($task->isOverdue())
                                <span class="bg-red-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-sm tracking-tighter animate-pulse">OVERDUE</span>
                            @endif

                            @if($task->isCompletedLate())
                                <span class="border border-red-200 bg-red-50 text-red-600 text-[9px] font-bold px-2 py-0.5 rounded-sm tracking-tighter">LATE</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <span class="block text-[10px] text-[#9a957e] uppercase tracking-widest mb-1 font-bold">Priority</span>
                        @php
                            $prioColor = $task->priority == 'high' ? 'text-red-600' : ($task->priority == 'medium' ? 'text-yellow-600' : 'text-blue-600');
                        @endphp
                        <span class="text-xs font-bold {{ $prioColor }} uppercase tracking-widest"><i class="fas fa-flag mr-1"></i> {{ $task->priority }}</span>
                    </div>

                    <div>
                        <span class="block text-[10px] text-[#9a957e] uppercase tracking-widest mb-1 font-bold">Deadline</span>
                        @php
                            $deadlineColor = 'text-[#1a1a18]';
                            if ($task->isOverdue() || $task->isDeadlineToday()) $deadlineColor = 'text-red-600 font-bold';
                            elseif ($task->isDeadlineTomorrow()) $deadlineColor = 'text-yellow-600 font-bold';
                        @endphp
                        <div class="text-sm {{ $deadlineColor }} flex items-center">
                            <i class="far fa-calendar-alt text-[#c8c4b8] mr-2"></i> {{ $task->deadline ? $task->deadline->format('M d, Y') : 'Indefinite' }}
                            @if($task->isCompletedLate())
                                <span class="ml-2 text-[9px] bg-red-50 text-red-600 border border-red-200 px-1 py-0.5 rounded-sm font-bold uppercase">Late {{ $task->late_days }}d</span>
                            @elseif($task->isOverdue())
                                <span class="ml-2 text-[9px] bg-red-50 text-red-600 border border-red-200 px-1 py-0.5 rounded-sm font-bold uppercase animate-pulse">LATE</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <span class="block text-[10px] text-[#9a957e] uppercase tracking-widest mb-1 font-bold">Initiated By</span>
                        <div class="text-sm text-[#1a1a18] font-semibold">{{ $task->creator->name }}</div>
                    </div>
                </div>

                {{-- Completion Time --}}
                @if($task->completed_at)
                <div class="mt-6 pt-4 border-t border-[#E8E4DC]">
                    <span class="block text-[10px] text-[#9a957e] uppercase tracking-widest mb-1 font-bold">Completion Timestamp</span>
                    <p class="text-sm text-green-700 font-bold">
                        <i class="fas fa-check-double mr-1"></i> {{ $task->completed_at->format('M d, Y - H:i') }}
                    </p>
                </div>
                @endif
                
                <div class="mt-6 pt-4 border-t border-[#E8E4DC]">
                    <span class="block text-[10px] text-[#9a957e] uppercase tracking-widest mb-2 font-bold flex justify-between items-center">
                        Assigned Operatives
                    </span>
                    <div class="flex flex-wrap gap-2">
                        @if($task->assignees->count() > 0)
                            @foreach($task->assignees as $assignee)
                                <div class="flex items-center gap-2 bg-[#FAFAF8] border border-[#E8E4DC] px-2 py-1 rounded-sm shadow-sm">
                                    <div class="w-5 h-5 rounded border border-[#E8E4DC] bg-white flex items-center justify-center text-[#1a1a18] text-[9px] font-bold">
                                        {{ strtoupper(substr($assignee->name, 0, 1)) }}
                                    </div>
                                    <span class="text-xs text-[#1a1a18] font-medium pr-1">{{ $assignee->name }}</span>
                                </div>
                            @endforeach
                        @else
                            <span class="text-xs text-[#9a957e] italic mt-1">Unassigned</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Specifications -->
            <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm">
                <h3 class="text-[10px] uppercase tracking-widest text-[#9a957e] mb-4 font-bold border-b border-[#E8E4DC] pb-2">Specifications</h3>
                <div class="prose prose-sm max-w-none text-[#1a1a18] font-light leading-relaxed whitespace-pre-wrap">{{ $task->deskripsi ?? 'No parameters defined.' }}</div>
            </div>

            <!-- Checklist / Subtasks -->
            <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm">
                <div class="flex justify-between items-center border-b border-[#E8E4DC] pb-2 mb-4">
                    <h3 class="text-[10px] uppercase tracking-widest text-[#9a957e] font-bold">Protocol Checklist</h3>
                    @if ($canEdit)
                        <button class="text-[10px] text-[#1a1a18] font-bold uppercase tracking-widest hover:underline" onclick="document.getElementById('addSubtaskPanel').classList.toggle('hidden')">
                            <i class="fas fa-plus"></i> Add Node
                        </button>
                    @endif
                </div>

                @php
                    $subtasksTotal = $task->subtasks->count();
                    $subtasksCompleted = $task->subtasks->where('is_completed', true)->count();
                    $subtasksProgress = $subtasksTotal > 0 ? ($subtasksCompleted / $subtasksTotal) * 100 : 0;
                @endphp

                @if ($subtasksTotal > 0)
                <div class="flex items-center gap-4 mb-6 pt-2">
                    <div class="w-full h-1.5 bg-[#E8E4DC] rounded-full overflow-hidden">
                        <div class="h-full bg-[{{ $subtasksProgress == 100 ? '#10b981' : '#1a1a18' }}] transition-all duration-500" style="width: {{ $subtasksProgress }}%"></div>
                    </div>
                    <span class="text-[10px] font-bold text-[#6b6860] min-w-[30px] text-right">{{ round($subtasksProgress) }}%</span>
                </div>
                @endif

                <div id="addSubtaskPanel" class="hidden mb-6 bg-[#FAFAF8] p-4 border border-[#E8E4DC] rounded-sm">
                    <form action="{{ route('tasks.add-subtask', $task) }}" method="POST" id="form-add-subtask">
                        @csrf
                        <div class="flex gap-2">
                            <input type="text" name="title" class="flex-1 bg-white border border-[#E8E4DC] text-sm px-3 py-1.5 rounded-sm focus:outline-none focus:ring-1 focus:ring-[#1a1a18]" placeholder="Enter subtask details..." required>
                            <button type="submit" class="bg-[#1a1a18] text-white px-4 py-1.5 rounded-sm text-xs font-bold uppercase tracking-widest">Append</button>
                        </div>
                    </form>
                </div>

                <div class="space-y-2">
                    @forelse ($task->subtasks as $sub)
                        <div class="flex items-center justify-between p-3 rounded-sm border border-[#E8E4DC] hover:border-[#c8c4b8] bg-[#FAFAF8] hover:bg-white transition subtask-item group" data-id="{{ $sub->id }}">
                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                <input type="checkbox" class="w-4 h-4 rounded-sm border-[#E8E4DC] text-[#1a1a18] focus:ring-[#1a1a18] cursor-pointer subtask-checkbox" {{ $sub->is_completed ? 'checked' : '' }} @if (!$canEdit) disabled @endif>
                                <span class="text-sm truncate {{ $sub->is_completed ? 'line-through text-[#9a957e]' : 'text-[#1a1a18] font-medium' }} transition-all">{{ $sub->title }}</span>
                            </div>
                            @if ($canEdit)
                                <button class="text-[#E8E4DC] group-hover:text-red-500 transition px-2 subtask-delete-btn"><i class="fas fa-times text-sm"></i></button>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-6 border border-dashed border-[#E8E4DC] rounded-sm bg-[#FAFAF8]">
                            <p class="text-[10px] text-[#9a957e] uppercase tracking-widest font-bold">No nodes appended</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Attachments -->
            <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm">
                <div class="flex justify-between items-center border-b border-[#E8E4DC] pb-2 mb-4">
                    <h3 class="text-[10px] uppercase tracking-widest text-[#9a957e] font-bold">Enclosed Media</h3>
                    @if ($canEdit)
                        <button class="text-[10px] text-[#1a1a18] font-bold uppercase tracking-widest hover:underline" onclick="document.getElementById('uploadModal').classList.remove('hidden')">
                            <i class="fas fa-plus"></i> Upload
                        </button>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 mb-2 gap-4">
                    @forelse ($task->attachments as $attachment)
                        <div class="p-3 border border-[#E8E4DC] rounded-sm bg-[#FAFAF8] flex justify-between items-center hover:bg-white hover:border-[#c8c4b8] transition">
                            <div class="flex items-center gap-3 overflow-hidden">
                                @if(str_starts_with($attachment->file_type, 'image/'))
                                    <div class="w-10 h-10 rounded border border-[#E8E4DC] overflow-hidden flex-shrink-0 cursor-pointer shadow-sm" onclick="openImageModal('{{ asset('storage/'.$attachment->file_path) }}', '{{ $attachment->file_name }}')">
                                        <img src="{{ asset('storage/'.$attachment->file_path) }}" class="w-full h-full object-cover">
                                    </div>
                                @else
                                    <div class="w-10 h-10 rounded border border-[#E8E4DC] bg-white flex items-center justify-center flex-shrink-0 shadow-sm text-[#6b6860]">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <a href="{{ asset('storage/'.$attachment->file_path) }}" target="_blank" class="block text-xs font-bold text-[#1a1a18] truncate hover:underline">{{ $attachment->file_name }}</a>
                                    <p class="text-[9px] text-[#6b6860] uppercase tracking-widest mt-0.5">{{ round($attachment->file_size / 1024, 2) }} KB • {{ $attachment->created_at->format('M d') }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-6 border border-dashed border-[#E8E4DC] rounded-sm bg-[#FAFAF8]">
                            <p class="text-[10px] text-[#9a957e] uppercase tracking-widest font-bold">No media enclosed</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Communication Log -->
            <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm mb-10">
                <h3 class="text-[10px] uppercase tracking-widest text-[#9a957e] mb-4 font-bold border-b border-[#E8E4DC] pb-2">Communication Log</h3>
                
                <div class="space-y-4 mb-6 max-h-[400px] overflow-y-auto pr-2">
                    @forelse ($task->comments as $comment)
                        <div class="p-4 rounded-sm border border-[#E8E4DC] {{ Auth::id() == $comment->user_id ? 'bg-[#FAFAF8] ml-8' : 'bg-white mr-8' }}">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xs font-bold text-[#1a1a18]">{{ $comment->user->name }}</span>
                                <span class="text-[9px] text-[#6b6860] uppercase tracking-widest">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-[#1a1a18] font-light">{{ $comment->komentar }}</p>
                        </div>
                    @empty
                        <div class="text-center py-6 text-[10px] text-[#9a957e] uppercase tracking-widest font-bold">No comms established.</div>
                    @endforelse
                </div>

                <form action="{{ route('tasks.add-comment', $task) }}" method="POST" id="commentForm">
                    @csrf
                    <div class="flex gap-2">
                        <input type="text" name="komentar" class="flex-1 bg-white border border-[#E8E4DC] text-sm px-4 py-2 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18]" placeholder="Transmit message..." required>
                        <button type="submit" class="bg-[#1a1a18] text-[#FAFAF8] px-6 py-2 rounded-sm text-[10px] font-bold uppercase tracking-widest hover:-translate-y-0.5 transition-transform">Transmit</button>
                    </div>
                </form>
            </div>

        </div>

        <!-- Sidebar Column -->
        <div class="w-full lg:w-80 flex-shrink-0 flex flex-col gap-6">

            <!-- Execution Controls (Forms) -->
            @if ($task->status === 'review')
                <div class="bg-purple-50 border border-purple-200 rounded-sm p-6">
                    @if ($isManager)
                        <h3 class="text-[10px] uppercase tracking-widest text-purple-800 mb-2 font-bold flex items-center"><i class="fas fa-clipboard-check mr-2"></i> Manager Review</h3>
                        <p class="text-xs text-purple-700 mb-6">Review task completion and proceed to final approval or request revisions.</p>
                        
                        <div class="flex flex-col gap-3">
                            <form action="{{ route('tasks.update-status', $task) }}" method="POST" class="m-0">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="completed">
                                <input type="hidden" name="keterangan" value="Approved by manager">
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white border border-green-700 rounded-sm py-2 px-4 shadow-sm text-xs font-bold uppercase tracking-widest transition">
                                    Approve & Complete
                                </button>
                            </form>
                            <form action="{{ route('tasks.update-status', $task) }}" method="POST" class="m-0">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="progress">
                                <input type="hidden" name="keterangan" value="Sent back for revision by manager">
                                <button type="submit" class="w-full bg-white text-purple-800 border border-purple-300 rounded-sm py-2 px-4 shadow-sm text-xs font-bold uppercase tracking-widest transition hover:bg-purple-100">
                                    Return to Progress
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-start gap-3">
                            <i class="fas fa-hourglass-half text-purple-600 mt-0.5"></i>
                            <div>
                                <h6 class="text-xs font-bold text-purple-800 mb-1 leading-none uppercase tracking-widest">Awaiting Approval</h6>
                                <p class="text-[11px] text-purple-700 mb-0">Pending manager verification.</p>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            @if ($canEdit && $task->status !== 'completed')
                <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm border-t-2 border-t-blue-500">
                    <h3 class="text-[10px] uppercase tracking-widest text-[#9a957e] mb-4 font-bold border-b border-[#E8E4DC] pb-2">Status Control</h3>
                    
                    <form action="{{ route('tasks.update-status', $task) }}" method="POST" id="statusForm">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-4">
                            <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-1">Target Status</label>
                            <select name="status" class="w-full bg-[#FAFAF8] border border-[#E8E4DC] text-sm text-[#1a1a18] px-3 py-2 rounded-sm focus:outline-none focus:ring-1 focus:ring-[#1a1a18]">
                                <option value="{{ $task->status }}" selected>{{ \App\Models\Task::getStatusLabel($task->status, false) }} (Current)</option>
                                @php
                                    $nextStatus = \App\Models\Task::getNextStatus($task->status);
                                @endphp
                                @if ($nextStatus && ($nextStatus !== 'completed' || $isManager))
                                    <option value="{{ $nextStatus }}">Advance → {{ \App\Models\Task::getStatusLabel($nextStatus, false) }}</option>
                                @endif
                                @if ($isManager)
                                    @foreach (\App\Models\Task::STATUS_FLOW as $s)
                                        @if (\App\Models\Task::getStatusIndex($s) < \App\Models\Task::getStatusIndex($task->status))
                                            <option value="{{ $s }}">Revert ← {{ \App\Models\Task::getStatusLabel($s, false) }}</option>
                                        @endif
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-1">Execution Notes (Optional)</label>
                            <input type="text" name="keterangan" class="w-full bg-white border border-[#E8E4DC] text-sm px-3 py-2 rounded-sm focus:outline-none focus:ring-1 focus:ring-[#1a1a18]" placeholder="Enter reason...">
                        </div>
                        
                        <button type="submit" class="w-full bg-[#1a1a18] text-[#FAFAF8] px-4 py-2 rounded-sm text-[10px] font-bold uppercase tracking-widest hover:-translate-y-0.5 transition-transform shadow-sm">Execute Update</button>
                    </form>
                </div>
            @endif

            <!-- Telemetry History -->
            <div class="bg-white border border-[#E8E4DC] rounded-sm p-0 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E8E4DC] bg-[#FAFAF8]">
                    <h3 class="text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-0">Telemetry History</h3>
                </div>
                
                <div class="divide-y divide-[#E8E4DC] max-h-[400px] overflow-y-auto">
                    @forelse ($task->statusUpdates as $update)
                        <div class="p-4 hover:bg-[#FAFAF8] transition">
                            <span class="block text-[9px] text-[#9a957e] uppercase tracking-widest mb-2">{{ $update->created_at->format('M d, H:i') }}</span>
                            <div class="mb-2 flex items-center gap-2">
                                <span class="bg-[#FAFAF8] border border-[#E8E4DC] text-[9px] font-bold px-1.5 py-0.5 rounded-sm tracking-widest">{{ strtoupper(\App\Models\Task::getStatusLabel($update->dari_status, false)) }}</span>
                                <i class="fas fa-chevron-right text-[#E8E4DC] text-[8px]"></i>
                                <span class="bg-[#1a1a18] text-[#FAFAF8] text-[9px] font-bold px-1.5 py-0.5 rounded-sm tracking-widest">{{ strtoupper(\App\Models\Task::getStatusLabel($update->ke_status, false)) }}</span>
                            </div>
                            @if ($update->keterangan)
                                <p class="text-xs text-[#1a1a18] italic mb-1">"{{ $update->keterangan }}"</p>
                            @endif
                            <p class="text-[9px] text-[#6b6860] uppercase tracking-widest">Authored by <span class="font-bold">{{ $update->user->name }}</span></p>
                        </div>
                    @empty
                        <div class="p-6 text-center text-[10px] text-[#9a957e] uppercase tracking-widest font-bold">No activity logs recorded.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Global Modals --}}

<!-- Upload Modal -->
<div id="uploadModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" onclick="document.getElementById('uploadModal').classList.add('hidden')"></div>
    <div class="relative bg-[#FAFAF8] border border-[#E8E4DC] transform transition-all sm:max-w-md w-full rounded shadow-xl overflow-hidden">
        <form action="{{ route('tasks.add-attachment', $task) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="bg-white px-6 py-4 border-b border-[#E8E4DC] flex justify-between items-center">
                <h3 class="text-sm font-bold text-[#1a1a18] uppercase tracking-widest">Upload Protocol Data</h3>
                <button type="button" class="text-[#9a957e] hover:text-[#1a1a18]" onclick="document.getElementById('uploadModal').classList.add('hidden')"><i class="fas fa-times"></i></button>
            </div>
            <div class="p-6">
                <div class="mb-4">
                    <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Select File</label>
                    <input type="file" name="file" id="fileInput" class="w-full bg-white border border-[#E8E4DC] text-sm px-3 py-2 rounded-sm focus:outline-none" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.txt,.zip,.rar" required>
                    <p class="text-[9px] text-[#6b6860] uppercase tracking-widest mt-2">Max limit: 10MB</p>
                </div>
                
                <div id="imagePreviewContainer" class="hidden text-center">
                    <p class="text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Visual Assessment</p>
                    <img id="imagePreview" src="" class="max-h-[250px] object-contain mx-auto border border-[#E8E4DC] rounded-sm bg-white p-1">
                </div>
            </div>
            <div class="bg-white px-6 py-4 border-t border-[#E8E4DC] flex justify-end gap-3">
                <button type="button" class="border border-[#E8E4DC] bg-[#FAFAF8] text-[#1a1a18] px-4 py-2 rounded-sm text-xs font-bold uppercase tracking-widest hover:bg-white transition" onclick="document.getElementById('uploadModal').classList.add('hidden')">Cancel</button>
                <button type="submit" class="bg-[#1a1a18] text-[#FAFAF8] px-4 py-2 rounded-sm text-xs font-bold uppercase tracking-widest shadow hover:-translate-y-0.5 transition-transform">Transmit</button>
            </div>
        </form>
    </div>
</div>

<!-- Image Viewing Modal -->
<div id="imageViewerModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
    <div class="fixed inset-0 bg-black bg-opacity-80 transition-opacity" onclick="closeImageModal()"></div>
    <div class="relative bg-transparent transform transition-all max-w-4xl w-full flex flex-col pt-10 px-4">
        <button class="absolute top-0 right-4 text-white hover:text-gray-300 text-3xl" onclick="closeImageModal()"><i class="fas fa-times"></i></button>
        <div class="bg-white border border-[#E8E4DC] rounded-sm shadow-2xl p-2 mb-4 mx-auto max-h-[80vh] overflow-hidden">
            <img id="modalFullImage" src="" class="max-w-full max-h-[calc(80vh-1rem)] object-contain rounded-sm block">
        </div>
        <div class="text-center">
            <h5 id="modalImageLabel" class="text-white font-bold mb-3 uppercase tracking-widest text-xs"></h5>
            <a id="modalImageDownload" href="#" download class="bg-[#1a1a18] border border-gray-600 text-[#FAFAF8] px-6 py-2 rounded-sm text-xs font-bold uppercase tracking-widest shadow hover:bg-black transition-colors inline-block"><i class="fas fa-download mr-2"></i> Download Asset</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openImageModal(src, label) {
        document.getElementById('modalFullImage').src = src;
        document.getElementById('modalImageLabel').textContent = label;
        document.getElementById('modalImageDownload').href = src;
        document.getElementById('imageViewerModal').classList.remove('hidden');
    }

    function closeImageModal() {
        document.getElementById('imageViewerModal').classList.add('hidden');
        document.getElementById('modalFullImage').src = '';
    }

    // AJAX form submissions
    ['statusForm', 'commentForm'].forEach(function(formId) {
        document.getElementById(formId)?.addEventListener('submit', function(e){
            e.preventDefault();
            let form = this;
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => { if(data.success) location.reload(); });
        });
    });

    // File Preview
    document.getElementById('fileInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const container = document.getElementById('imagePreviewContainer');
        const img = document.getElementById('imagePreview');
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => { img.src = e.target.result; container.classList.remove('hidden'); };
            reader.readAsDataURL(file);
        } else {
            container.classList.add('hidden');
            img.src = '';
        }
    });

    // Subtasks CRUD
    document.getElementById('form-add-subtask')?.addEventListener('submit', function(e) {
        e.preventDefault();
        fetch(this.action, {
            method: 'POST',
            body: new FormData(this),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(r => r.json()).then(data => { if(data.success) location.reload(); });
    });

    document.querySelectorAll('.subtask-checkbox').forEach(cb => {
        cb.addEventListener('change', function() {
            let subtaskId = this.closest('.subtask-item').dataset.id;
            let fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('_method', 'PATCH');
            fd.append('is_completed', this.checked ? 1 : 0);
            fetch(`/subtasks/${subtaskId}/toggle`, {
                method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(r => r.json()).then(d => { if(d.success) location.reload(); });
        });
    });

    document.querySelectorAll('.subtask-delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if(!confirm('Deactivate subtask?')) return;
            let subtaskId = this.closest('.subtask-item').dataset.id;
            let fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('_method', 'DELETE');
            fetch(`/subtasks/${subtaskId}`, {
                method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' }
            }).then(r => r.json()).then(d => { if(d.success) location.reload(); });
        });
    });
</script>
@endpush
@endsection