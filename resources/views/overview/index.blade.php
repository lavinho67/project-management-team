@extends('layouts.app')

@section('content')
<div class="mb-10">
    <!-- Header Level -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-2">Overview</h1>
            <!-- <p class="text-[#6b6860] font-light text-sm">Real-time overview of platform health and active workloads.</p> -->
        </div>
        
        <!-- Filter Form replaces the dummy Export button from design -->
        @if(!$isSingleProjectUser)
        <form method="GET" action="{{ route('overview.index') }}" class="flex items-center gap-3">
            <div class="relative">
                <i class="fas fa-filter absolute left-3 top-1/2 transform -translate-y-1/2 text-[#9a957e] text-xs pointer-events-none"></i>
                <select name="project_id" class="appearance-none bg-white border border-[#E8E4DC] rounded-sm pl-8 pr-8 py-2 text-xs text-[#1a1a18] focus:outline-none focus:ring-1 focus:ring-[#1a1a18] cursor-pointer shadow-sm w-full md:w-64" onchange="this.form.submit()">
                    <option value="all" {{ $isAllProjects ? 'selected' : '' }}>
                        All Active Projects ({{ $allManagedProjects->count() }})
                    </option>
                    @foreach($allManagedProjects as $project)
                        <option value="{{ $project->id }}" {{ $selectedProjectId == $project->id ? 'selected' : '' }}>
                            {{ Str::limit($project->nama, 25) }}
                        </option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-1/2 transform -translate-y-1/2 text-[#9a957e] text-[10px] pointer-events-none"></i>
            </div>
            @if(!$isAllProjects)
                <a href="{{ route('overview.index') }}" class="text-[10px] uppercase tracking-widest text-red-600 hover:-translate-y-0.5 transition" title="Clear Filter">
                    <i class="fas fa-times"></i> Clear
                </a>
            @endif
        </form>
        @else
        <div class="text-right">
            <div class="text-[10px] uppercase tracking-widest text-[#9a957e] mb-1">Active Project</div>
            <div class="font-medium text-[#1a1a18]">{{ $activeProjectName }}</div>
        </div>
        @endif
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-12">
        <div class="bg-white border border-[#E8E4DC] rounded p-6">
            <div class="flex justify-between items-center mb-6">
                <h6 class="text-[10px] tracking-widest uppercase text-[#9a957e]">Total Members</h6>
                <div class="text-[#E8E4DC]"><i class="fas fa-users text-xl"></i></div>
            </div>
            <div class="text-4xl font-sans font-light text-[#1a1a18] mb-2">{{ $totalMembers }}</div>
            <div class="text-xs text-[#6b6860] truncate"><i class="fas fa-hashtag text-[10px] mr-1"></i>{{ $activeProjectName }}</div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded p-6">
            <div class="flex justify-between items-center mb-6">
                <h6 class="text-[10px] tracking-widest uppercase text-[#9a957e]">{{ $isAllProjects ? 'Active Projects' : 'Active Tasks' }}</h6>
                <div class="text-[#E8E4DC]"><i class="fas fa-rocket text-xl"></i></div>
            </div>
            <div class="text-4xl font-sans font-light text-[#1a1a18] mb-2">{{ $isAllProjects ? $totalProjects : $totalActiveTasks }}</div>
            <div class="text-xs text-[#6b6860]"><i class="fas fa-info-circle text-[10px] mr-1"></i>{{ $isAllProjects ? 'Projects managed' : 'Tasks in progress' }}</div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded p-6">
            <div class="flex justify-between items-center mb-6">
                <h6 class="text-[10px] tracking-widest uppercase text-[#9a957e]">Overdue Tasks</h6>
                <div class="text-red-200"><i class="fas fa-exclamation-triangle text-xl"></i></div>
            </div>
            <div class="text-4xl font-sans font-light {{ $totalOverdue > 0 ? 'text-red-600' : 'text-[#1a1a18]' }} mb-2">{{ $totalOverdue }}</div>
            <div class="text-[10px] tracking-widest uppercase font-semibold {{ $totalOverdue > 0 ? 'text-red-600 bg-red-50 border border-red-200' : 'bg-[#FAFAF8] text-[#9a957e]' }} inline-block px-2 py-0.5 rounded-sm">
                {{ $totalOverdue > 0 ? 'Alert' : 'Clear' }}
            </div>
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded p-6">
            <div class="flex justify-between items-center mb-6">
                <h6 class="text-[10px] tracking-widest uppercase text-[#9a957e]">Completion Rate</h6>
                <div class="text-[#E8E4DC]"><i class="fas fa-check-double text-xl"></i></div>
            </div>
            <div class="text-4xl font-sans font-light text-[#1a1a18] mb-2 flex items-baseline gap-1">
                {{ $avgCompletionRate }}<span class="text-lg text-[#6b6860]">%</span>
            </div>
            <div class="text-xs text-[#6b6860]"><i class="fas fa-bullseye text-[10px] text-green-500 mr-1"></i> {{ $avgOnTimeRate }}% on-time metric</div>
        </div>
    </div>

    <!-- Member Workload Section -->
    <div class="mb-12">
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-lg font-serif font-bold text-[#1a1a18]">Member Workload</h2>
            <!-- <a href="#" class="text-xs text-blue-600 hover:underline">View All</a> -->
        </div>
        
        @php
            // Grouping data in Blade level as instructed
            $groupedWorkload = collect($memberWorkload)->groupBy('project_name');
        @endphp

        <div class="space-y-6">
            @forelse ($groupedWorkload as $projectName => $workloads)
            <div class="bg-white border border-[#E8E4DC] rounded p-6 shadow-sm">
                <h3 class="text-xl font-serif font-bold text-[#1a1a18] mb-4">{{ $projectName ?: 'Unknown Project' }}</h3>
                
                <div class="border border-[#E8E4DC] rounded-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#FAFAF8] border-b border-[#E8E4DC]">
                                    <th class="py-4 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Member</th>
                                    <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Active Tasks</th>
                                    <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold" title="On-time">Completed</th>
                                    <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold text-red-500" title="Completed Late">Late</th>
                                    <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Review</th>
                                    <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Progress</th>
                                    <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Pending</th>
                                    <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold text-red-500">Overdue</th>
                                    <th class="py-4 px-6 text-right text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">On-time %</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($workloads as $data)
                                    <tr class="border-b border-[#E8E4DC] last:border-0 hover:bg-[#FAFAF8] transition">
                                        <td class="py-3 px-6 shrink-0">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full bg-[#1a1a18] text-[#FAFAF8] border border-[#1a1a18] flex items-center justify-center text-xs font-bold shadow-sm">
                                                    {{ strtoupper(substr($data['member']->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-[#1a1a18]">{{ $data['member']->name }}</div>
                                                    <div class="text-xs text-[#6b6860] hidden md:block">{{ $data['member']->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 text-center text-sm font-semibold text-[#1a1a18]">{{ $data['active_tasks'] }}</td>
                                        <td class="py-3 text-center">
                                            <span class="text-xs {{ $data['completed_on_time'] > 0 ? 'bg-green-50 text-green-700 border-green-200' : 'bg-[#FAFAF8] text-[#9a957e] border-[#E8E4DC]' }} border px-2 py-0.5 rounded-sm">{{ $data['completed_on_time'] }}</span>
                                        </td>
                                        <td class="py-3 text-center">
                                            <span class="text-xs {{ $data['completed_late'] > 0 ? 'bg-red-50 text-red-700 border-red-200' : 'bg-[#FAFAF8] text-[#9a957e] border-[#E8E4DC]' }} border px-2 py-0.5 rounded-sm">{{ $data['completed_late'] }}</span>
                                        </td>
                                        <td class="py-3 text-center text-sm text-[#6b6860]">{{ $data['pending'] }}</td>
                                        <td class="py-3 text-center text-sm text-[#6b6860]">{{ $data['in_progress'] }}</td>
                                        <td class="py-3 text-center text-sm text-[#6b6860]">{{ $data['review'] }}</td> 
                                        <td class="py-3 text-center">
                                            <span class="text-xs {{ $data['overdue'] > 0 ? 'bg-red-50 text-red-600 border-red-200 font-bold' : 'bg-[#FAFAF8] text-[#9a957e] border-[#E8E4DC]' }} border px-2 py-0.5 rounded-sm">{{ $data['overdue'] }}</span>
                                        </td>
                                        <td class="py-3 px-6 text-right">
                                            @php
                                                // Generate color based on on-time rate
                                                $rateColor = 'bg-green-500';
                                                if($data['on_time_rate'] < 50) $rateColor = 'bg-red-500';
                                                elseif($data['on_time_rate'] < 80) $rateColor = 'bg-yellow-500';
                                            @endphp
                                            <div class="flex items-center justify-end gap-2">
                                                <span class="text-xs font-semibold text-[#1a1a18] min-w-[32px] text-right">{{ $data['on_time_rate'] }}%</span>
                                                <div class="w-12 h-1.5 bg-[#E8E4DC] rounded-full overflow-hidden">
                                                    <div class="h-full {{ $rateColor }}" style="width: {{ $data['on_time_rate'] }}%"></div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-[#FAFAF8] border border-[#E8E4DC] text-center p-8 text-[#6b6860] text-sm rounded-sm">
                No member data available for this filter.
            </div>
            @endforelse
        </div>
    </div>

    <!-- Project Health Section (Only for All Projects overview) -->
    @if($isAllProjects)
    <div>
        <div class="flex justify-between items-end mb-4">
            <h2 class="text-lg font-serif font-bold text-[#1a1a18]">Project Health</h2>
            <button class="border border-[#c8c4b8] uppercase tracking-widest text-[10px] px-4 py-1.5 rounded-sm hover:bg-[#FAFAF8] transition text-[#1a1a18]">Detailed Report</button>
        </div>
        
        <div class="bg-white border border-[#E8E4DC] rounded overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAFAF8] border-b border-[#E8E4DC]">
                            <th class="py-4 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Project Name</th>
                            <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">Total Tasks</th>
                            <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold text-green-600">Completed</th>
                            <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold text-blue-600">Active Tasks</th>
                            <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold text-red-500">Overdue</th>
                            <th class="py-4 text-center text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold">On-Time %</th>
                            <th class="py-4 px-6 text-[10px] uppercase tracking-widest text-[#9a957e] font-semibold min-w-[200px]">Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projectHealth as $data)
                            <tr class="border-b border-[#E8E4DC] last:border-0 hover:bg-[#FAFAF8] transition">
                                <td class="py-4 px-6">
                                    <div class="text-sm font-medium text-[#1a1a18]">{{ $data['project']->nama }}</div>
                                    <div class="text-xs text-[#6b6860] max-w-[200px] truncate">{{ $data['project']->deskripsi ?? 'No description' }}</div>
                                </td>
                                <td class="py-4 text-center text-sm text-[#1a1a18]">{{ $data['total'] }}</td>
                                <td class="py-4 text-center text-sm font-semibold text-green-600">{{ $data['completed'] }}</td>
                                <td class="py-4 text-center text-sm font-semibold text-blue-600">{{ $data['active_tasks'] }}</td>
                                <td class="py-4 text-center text-sm font-semibold {{ $data['overdue'] > 0 ? 'text-red-600' : 'text-[#6b6860]' }}">{{ $data['overdue'] }}</td>
                                <td class="py-4 text-center">
                                    <span class="text-xs border px-2 py-0.5 rounded-sm {{ $data['on_time_rate'] >= 80 ? 'bg-green-50 text-green-700 border-green-200' : ($data['on_time_rate'] >= 50 ? 'bg-yellow-50 text-yellow-700 border-yellow-200' : 'bg-red-50 text-red-700 border-red-200') }}">
                                        {{ $data['on_time_rate'] }}%
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex flex-col gap-1">
                                        <div class="flex justify-between items-center text-xs">
                                            @php
                                                $statusText = 'Done';
                                                if($data['progress'] < 50) $statusText = 'At Risk';
                                                elseif($data['progress'] < 100) $statusText = 'On Track';
                                                
                                                $barColor = 'bg-[#1a1a18]';
                                                if($data['progress'] < 50) $barColor = 'bg-yellow-500';
                                            @endphp
                                            <span class="text-[#6b6860] font-medium">{{ $statusText }}</span>
                                            <span class="font-semibold text-[#1a1a18]">{{ $data['progress'] }}%</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-[#E8E4DC] rounded-full overflow-hidden">
                                            <div class="h-full {{ $barColor }}" style="width: {{ $data['progress'] }}%"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="py-8 text-center text-[#6b6860] text-sm">No active projects available for this filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection