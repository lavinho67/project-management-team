@extends('layouts.app')

@section('content')
<div x-data="{ activeTab: 'active-tab' }" class="mb-10">
    
    <!-- Header Level -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 border-b border-[#E8E4DC] pb-6">
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-2">Projects</h1>
            <p class="text-[#6b6860] font-light text-sm">Manage and monitor all active workspaces.</p>
        </div>
        <a href="{{ route('projects.create') }}" class="bg-[#1a1a18] text-[#FAFAF8] px-5 py-2.5 text-[10px] uppercase tracking-widest font-bold rounded-sm hover:-translate-y-0.5 transition-transform flex items-center justify-center">
            <i class="fas fa-plus mr-2"></i> New Project
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-sm mb-6 flex items-center gap-3">
            <i class="fas fa-check-circle"></i>
            <span class="text-sm">{{ session('success') }}</span>
            <button type="button" class="ml-auto text-green-700 hover:text-green-900" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        </div>
    @endif

    <!-- Tabs Navigation -->
    <div class="flex gap-6 overflow-x-auto border-b border-[#E8E4DC] mb-8 pb-px">
        <button @click="activeTab = 'active-tab'" :class="activeTab === 'active-tab' ? 'border-[#1a1a18] text-[#1a1a18] font-bold' : 'border-transparent text-[#9a957e] hover:text-[#1a1a18]'" class="pb-3 border-b-2 text-[10px] uppercase tracking-widest transition whitespace-nowrap">
            Active Projects ({{ $activeProjects->count() }})
        </button>
        <button @click="activeTab = 'owned-tab'" :class="activeTab === 'owned-tab' ? 'border-[#1a1a18] text-[#1a1a18] font-bold' : 'border-transparent text-[#9a957e] hover:text-[#1a1a18]'" class="pb-3 border-b-2 text-[10px] uppercase tracking-widest transition whitespace-nowrap">
            Owned Projects ({{ $ownedProjects->count() }})
        </button>
        <button @click="activeTab = 'completed-tab'" :class="activeTab === 'completed-tab' ? 'border-[#1a1a18] text-[#1a1a18] font-bold' : 'border-transparent text-[#9a957e] hover:text-[#1a1a18]'" class="pb-3 border-b-2 text-[10px] uppercase tracking-widest transition whitespace-nowrap">
            Completed
        </button>
        <button @click="activeTab = 'archived-tab'" :class="activeTab === 'archived-tab' ? 'border-[#1a1a18] text-[#1a1a18] font-bold' : 'border-transparent text-[#9a957e] hover:text-[#1a1a18]'" class="pb-3 border-b-2 text-[10px] uppercase tracking-widest transition whitespace-nowrap">
            Archived
        </button>
    </div>

    <div class="tab-content">
        <!-- Tab: Active Projects -->
        <div x-show="activeTab === 'active-tab'" x-transition.opacity>
            @if($activeProjects->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($activeProjects as $project)
                    <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 flex flex-col h-full hover:shadow-[0_4px_20px_rgba(0,0,0,0.03)] transition duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <h5 class="text-lg font-serif font-semibold text-[#1a1a18] leading-tight">{{ $project->nama }}</h5>
                            <span class="bg-green-50 text-green-700 border border-green-200 px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest rounded-sm">Active</span>
                        </div>
                        
                        <p class="text-[#6b6860] text-sm mb-6 flex-1">{{ Str::limit($project->deskripsi, 80) }}</p>
                        
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[10px] uppercase tracking-widest text-[#9a957e]">Progress</span>
                                <span class="text-xs font-bold text-[#1a1a18]">{{ $project->progress }}%</span>
                            </div>
                            <div class="w-full h-1 bg-[#FAFAF8] border border-[#E8E4DC] rounded-full overflow-hidden">
                                <div class="h-full bg-[#1a1a18]" style="width: {{ $project->progress }}%"></div>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-[#E8E4DC]">
                            <div class="text-[10px] uppercase tracking-widest text-[#9a957e] flex items-center gap-1">
                                <i class="far fa-calendar-alt"></i> 
                                {{ $project->deadline ? $project->deadline->format('d M Y') : 'No Date' }}
                            </div>
                            <a href="{{ route('projects.show', $project) }}" class="text-[#1a1a18] border border-[#E8E4DC] hover:bg-[#FAFAF8] px-4 py-1.5 text-[10px] uppercase tracking-widest rounded-sm transition">
                                Open
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-[#E8E4DC] rounded-sm py-16 text-center">
                    <i class="fas fa-folder-open text-3xl text-[#E8E4DC] mb-4"></i>
                    <p class="text-[#6b6860] text-sm">No active project streams detected.</p>
                </div>
            @endif
        </div>

        <!-- Tab: Owned Projects -->
        <div x-show="activeTab === 'owned-tab'" x-transition.opacity x-cloak>
            @if($ownedProjects->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($ownedProjects as $project)
                    <div class="bg-white border text-[#1a1a18] border-blue-200 rounded-sm p-6 flex flex-col h-full hover:shadow-[0_4px_20px_rgba(0,0,0,0.03)] transition duration-300 shadow-[inset_0_4px_0_rgba(59,130,246,0.1)]">
                        <div class="flex justify-between items-start mb-4">
                            <h5 class="text-lg font-serif font-semibold text-[#1a1a18] leading-tight">{{ $project->nama }}</h5>
                            <span class="bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest rounded-sm">Owner</span>
                        </div>
                        
                        <p class="text-[#6b6860] text-sm mb-6 flex-1">{{ Str::limit($project->deskripsi, 80) }}</p>
                        
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[10px] uppercase tracking-widest text-[#9a957e]">Team Size</span>
                                <span class="text-xs font-bold text-[#1a1a18]"><i class="fas fa-users text-[#c8c4b8] mr-1"></i> {{ $project->members->count() }}</span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-[#E8E4DC]">
                            <div class="text-[10px] uppercase tracking-widest text-[#9a957e] flex items-center gap-1">
                                Status: <span class="font-bold text-[#1a1a18]">{{ strtoupper($project->status) }}</span>
                            </div>
                            <a href="{{ route('projects.show', $project) }}" class="bg-[#1a1a18] text-[#FAFAF8] px-4 py-1.5 text-[10px] uppercase tracking-widest rounded-sm transition">
                                Control
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-[#E8E4DC] rounded-sm py-16 text-center">
                    <i class="fas fa-crown text-3xl text-[#E8E4DC] mb-4"></i>
                    <p class="text-[#6b6860] text-sm">No tactical project ownership established.</p>
                </div>
            @endif
        </div>

        <!-- Tab: Completed Projects -->
        <div x-show="activeTab === 'completed-tab'" x-transition.opacity x-cloak>
            @if($completedProjects->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($completedProjects as $project)
                    <div class="bg-[#FAFAF8] border border-[#E8E4DC] rounded-sm p-6 flex flex-col h-full opacity-80 hover:opacity-100 transition duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <h5 class="text-lg font-serif font-semibold text-[#1a1a18] leading-tight">{{ $project->nama }}</h5>
                            <span class="bg-gray-100 text-[#6b6860] border border-[#E8E4DC] px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest rounded-sm">Completed</span>
                        </div>
                        
                        <p class="text-[#6b6860] text-sm mb-6 flex-1">{{ Str::limit($project->deskripsi, 80) }}</p>
                        
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[10px] uppercase tracking-widest text-green-600 font-bold">100% Success</span>
                            </div>
                            <div class="w-full h-1 bg-green-200 rounded-full overflow-hidden">
                                <div class="h-full bg-green-500" style="width: 100%"></div>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-[#E8E4DC]">
                            <div class="text-[10px] uppercase tracking-widest text-[#9a957e]">
                                Arch_#{{ $project->id }}
                            </div>
                            <a href="{{ route('projects.show', $project) }}" class="text-[#1a1a18] bg-white border border-[#E8E4DC] hover:bg-[#FAFAF8] px-4 py-1.5 text-[10px] uppercase tracking-widest rounded-sm transition">
                                Review
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-[#E8E4DC] rounded-sm py-16 text-center">
                    <i class="fas fa-check-double text-3xl text-[#E8E4DC] mb-4"></i>
                    <p class="text-[#6b6860] text-sm">No completed mission logs found.</p>
                </div>
            @endif
        </div>

        <!-- Tab: Archived Projects -->
        <div x-show="activeTab === 'archived-tab'" x-transition.opacity x-cloak>
            @if($archivedProjects->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($archivedProjects as $project)
                    <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 flex flex-col h-full grayscale opacity-60 hover:opacity-100 transition duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <h5 class="text-lg font-serif font-semibold text-[#1a1a18] leading-tight">{{ $project->nama }}</h5>
                            <span class="bg-[#FAFAF8] text-[#9a957e] border border-[#E8E4DC] px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest rounded-sm">Archived</span>
                        </div>
                        
                        <p class="text-[#6b6860] text-sm mb-6 flex-1">{{ Str::limit($project->deskripsi, 80) }}</p>
                        
                        <div class="flex justify-between items-center pt-4 border-t border-[#E8E4DC]">
                            <div class="text-[10px] uppercase tracking-widest text-[#9a957e]">Storage</div>
                            <a href="{{ route('projects.show', $project) }}" class="text-[#1a1a18] border border-[#E8E4DC] hover:bg-[#FAFAF8] px-4 py-1.5 text-[10px] uppercase tracking-widest rounded-sm transition">
                                View
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-[#E8E4DC] rounded-sm py-16 text-center">
                    <i class="fas fa-archive text-3xl text-[#E8E4DC] mb-4"></i>
                    <p class="text-[#6b6860] text-sm">No encrypted project storage found.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection