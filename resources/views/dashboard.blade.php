@extends('layouts.app')

@section('content')
<div>
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-2">Dashboard Overview</h1>
            <p class="text-[#6b6860] font-light">Here's what's happening with your projects today.</p>
        </div>
        <div>
            <a href="{{ route('projects.create') }}" class="inline-block bg-[#1a1a18] text-[#FAFAF8] uppercase tracking-widest text-[10px] px-6 py-2.5 rounded-sm hover:-translate-y-0.5 transition-transform">
                <i class="fas fa-plus mr-2"></i> New Project
            </a>
        </div>
    </div>

    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
        <div class="bg-white border border-[#E8E4DC] rounded p-6">
            <div class="flex justify-between items-center mb-6">
                <h6 class="text-[10px] tracking-widest uppercase text-[#9a957e]">Total Projects</h6>
                <div class="w-8 h-8 rounded-full bg-[#FAFAF8] border border-[#E8E4DC] flex items-center justify-center text-[#1a1a18]">
                    <i class="fas fa-folder text-xs"></i>
                </div>
            </div>
            <div class="text-4xl font-sans font-light text-[#1a1a18]">{{ $totalProjects }}</div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded p-6">
            <div class="flex justify-between items-center mb-6">
                <h6 class="text-[10px] tracking-widest uppercase text-[#9a957e]">Pending Tasks</h6>
                <div class="w-8 h-8 rounded-full bg-yellow-50 border border-yellow-100 flex items-center justify-center text-yellow-600">
                    <i class="fas fa-clipboard-list text-xs"></i>
                </div>
            </div>
            <div class="text-4xl font-sans font-light text-[#1a1a18]">{{ $pendingTasks }}</div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded p-6">
            <div class="flex justify-between items-center mb-6">
                <h6 class="text-[10px] tracking-widest uppercase text-[#9a957e]">In Progress</h6>
                <div class="w-8 h-8 rounded-full bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600">
                    <i class="fas fa-arrow-trend-up text-xs"></i>
                </div>
            </div>
            <div class="text-4xl font-sans font-light text-[#1a1a18]">{{ $progressTasks }}</div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded p-6">
            <div class="flex justify-between items-center mb-6">
                <h6 class="text-[10px] tracking-widest uppercase text-[#9a957e]">Completed</h6>
                <div class="w-8 h-8 rounded-full bg-green-50 border border-green-100 flex items-center justify-center text-green-600">
                    <i class="fas fa-check-double text-xs"></i>
                </div>
            </div>
            <div class="text-4xl font-sans font-light text-[#1a1a18]">{{ $completedTasks }}</div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded p-6">
            <div class="flex justify-between items-center mb-6">
                <h6 class="text-[10px] tracking-widest uppercase text-red-400">Overdue</h6>
                <div class="w-8 h-8 rounded-full bg-red-50 border border-red-100 flex items-center justify-center text-red-600">
                    <i class="fas fa-exclamation-triangle text-xs"></i>
                </div>
            </div>
            <div class="text-4xl font-sans font-light {{ $overdueTasks > 0 ? 'text-red-600' : 'text-[#1a1a18]' }}">{{ $overdueTasks }}</div>
        </div>
    </div>

    {{-- Tasks Awaiting Approval (Manager Only) --}}
    @if ($isManager && $awaitingApprovalTasks->count() > 0)
    <div class="mb-10">
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-xl font-serif font-bold text-[#1a1a18]">Awaiting Approval</h2>
            <span class="text-[10px] tracking-widest uppercase text-purple-600 border border-purple-200 bg-purple-50 px-3 py-1 mr-2 rounded-sm">{{ $awaitingApprovalTasks->count() }} Pending</span>
        </div>
        
        <div class="bg-white border border-[#E8E4DC] rounded overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E8E4DC] bg-[#FAFAF8]">
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Task Name</th>
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Project</th>
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Assignee</th>
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Due Date</th>
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($awaitingApprovalTasks as $task)
                        <tr class="border-b border-[#E8E4DC] last:border-0 hover:bg-[#FAFAF8] transition">
                            <td class="py-4 px-6 text-sm text-[#1a1a18] font-medium flex items-center gap-3">
                                <div class="w-4 h-4 rounded-full border border-purple-300 bg-purple-50 flex-shrink-0"></div>
                                {{ $task->judul }}
                            </td>
                            <td class="py-4 px-6 text-sm text-[#6b6860]">
                                <span class="bg-[#FAFAF8] border border-[#E8E4DC] px-2 py-1 rounded text-xs">{{ $task->project->nama }}</span>
                            </td>
                            <td class="py-4 px-6 text-sm text-[#6b6860]">{{ $task->assignees->pluck('name')->implode(', ') ?: '-' }}</td>
                            <td class="py-4 px-6 text-sm text-[#6b6860]">{{ $task->deadline ? $task->deadline->format('M d, Y') : '-' }}</td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <form action="{{ route('tasks.update-status', $task) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <input type="hidden" name="keterangan" value="Approved by manager">
                                        <button type="submit" class="text-green-600 hover:text-green-800 p-1" title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('tasks.update-status', $task) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="progress">
                                        <input type="hidden" name="keterangan" value="Sent back for revision">
                                        <button type="submit" class="text-yellow-600 hover:text-yellow-800 p-1" title="Send Back">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('tasks.show', $task) }}" class="text-[#6b6860] hover:text-[#1a1a18] p-1 ml-2">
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

    <!-- Active Tasks -->
    <div>
        <!-- <div class="flex justify-between items-end mb-4">
            <h2 class="text-xl font-serif font-bold text-[#1a1a18]">My Active Tasks</h2>
            <a href="{{ route('tasks.index') ?? '#' }}" class="text-sm text-blue-600 hover:underline">View All <i class="fas fa-arrow-right text-xs ml-1"></i></a>
        </div> -->
        
        <div class="bg-white border border-[#E8E4DC] rounded overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#E8E4DC] bg-[#FAFAF8]">
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Task Name</th>
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Project</th>
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Status</th>
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Due Date</th>
                            <th class="py-3 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeTasks as $task)
                        <tr class="border-b border-[#E8E4DC] last:border-0 hover:bg-[#FAFAF8] transition">
                            <td class="py-4 px-6 text-sm text-[#1a1a18] font-medium flex items-center gap-3">
                                <div class="w-4 h-4 rounded-full border border-[#E8E4DC] bg-white flex-shrink-0"></div>
                                {{ $task->judul }}
                            </td>
                            <td class="py-4 px-6 text-sm text-[#6b6860]">
                                <span class="bg-[#FAFAF8] border border-[#E8E4DC] px-2 py-1 rounded text-xs">{{ $task->project->nama }}</span>
                            </td>
                            <td class="py-4 px-6 text-sm">
                                @php
                                    $status = $task->status;
                                    $isOverdue = $task->isOverdue();
                                    $isLate = $task->isCompletedLate();
                                    
                                    $label = strtoupper(\App\Models\Task::getStatusLabel($status));
                                    
                                    $tagClass = 'bg-[#FAFAF8] text-[#6b6860] border-[#E8E4DC]'; 
                                    if ($status === 'pending') $tagClass = 'bg-yellow-50 text-yellow-700 border-yellow-200';
                                    if ($status === 'progress') $tagClass = 'bg-blue-50 text-blue-700 border-blue-200';
                                    if ($status === 'review') $tagClass = 'bg-purple-50 text-purple-700 border-purple-200';
                                    if ($status === 'completed') $tagClass = 'bg-green-50 text-green-700 border-green-200';
                                @endphp
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="border px-2 py-1 rounded-sm text-[10px] tracking-widest uppercase {{ $tagClass }}">
                                        {{ $label }}
                                    </span>
                                    
                                    @if($isOverdue)
                                        <span class="bg-red-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-sm tracking-tighter animate-pulse">
                                            OVERDUE
                                        </span>
                                    @endif

                                    @if($isLate)
                                        <span class="border border-red-200 bg-red-50 text-red-600 text-[9px] font-bold px-2 py-0.5 rounded-sm tracking-tighter">
                                            LATE
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6 text-sm text-[#6b6860]">{{ $task->deadline ? $task->deadline->format('M d, Y') : '-' }}</td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('tasks.show', $task) }}" class="text-[#6b6860] hover:text-[#1a1a18] p-2">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center text-[#6b6860]">
                                <i class="fas fa-check-circle text-3xl mb-3 text-[#E8E4DC]"></i>
                                <p class="text-sm">You have no active tasks currently.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection