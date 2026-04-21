@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mb-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-2">Allocate New Task</h1>
            <p class="text-[#6b6860] font-light text-sm">Initiate operation protocols for <span class="font-bold border-b border-[#E8E4DC] pb-0.5">{{ $project->nama }}</span></p>
        </div>
        <a href="{{ route('projects.show', $project) }}" class="border border-[#E8E4DC] text-[#1a1a18] bg-[#FAFAF8] text-[10px] uppercase tracking-widest font-bold px-6 py-2.5 rounded-sm hover:-translate-y-0.5 transition-transform text-center shadow-sm">← Back to Project</a>
    </div>

    <div class="bg-white border border-[#E8E4DC] rounded-sm shadow-sm overflow-hidden">
        <div class="p-6 md:p-8">
            <form action="{{ route('tasks.store') }}" method="post">
                @csrf
                <input type="hidden" name="project_id" value="{{ $project->id }}">

                <div class="mb-6">
                    <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Active Project</label>
                    <input type="text" class="w-full bg-[#FAFAF8] border border-[#E8E4DC] text-sm text-[#6b6860] px-4 py-2.5 rounded-sm focus:outline-none cursor-not-allowed" value="{{ $project->nama }}" readonly>
                </div>

                <div class="mb-6">
                    <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Task Designation</label>
                    <input type="text" name="judul" class="w-full bg-white border border-[#E8E4DC] text-sm text-[#1a1a18] px-4 py-2.5 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] transition @error('judul') border-red-500 @enderror" value="{{ old('judul') }}" required placeholder="e.g. Implement Navigation Protocol">
                    @error('judul')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Specifications</label>
                    <textarea name="deskripsi" rows="4" class="w-full bg-white border border-[#E8E4DC] text-sm text-[#1a1a18] px-4 py-2.5 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] transition resize-y @error('deskripsi') border-red-500 @enderror" placeholder="Task parameters and execution details...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col md:flex-row gap-6 mb-6">
                    <div class="flex-1 min-w-0">
                        <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Assign Operatives</label>
                        <div x-data="{ 
                                open: false, 
                                selected: {{ json_encode(old('assignee_ids', [])) }}.map(Number),
                                users: {{ json_encode($members->map(function($m) { return ['id' => $m->id, 'name' => $m->name]; })->toArray()) }},
                                toggle(id) {
                                    if(this.selected.includes(id)) {
                                        this.selected = this.selected.filter(i => i !== id);
                                    } else {
                                        this.selected.push(id);
                                    }
                                }
                            }" class="relative" @click.outside="open = false">
                            
                            <select name="assignee_ids[]" multiple class="hidden">
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}" :selected="selected.includes({{ $member->id }})">{{ $member->name }}</option>
                                @endforeach
                            </select>

                            <div @click="open = !open" class="w-full bg-white border border-[#E8E4DC] text-sm text-[#1a1a18] px-4 py-2 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] flex justify-between items-center text-left transition cursor-pointer min-h-[42px]">
                                <div class="flex-1">
                                    <!-- Jika Kosong -->
                                    <span x-show="selected.length === 0" class="text-[#9a957e]" x-cloak>Select operatives...</span>
                                    
                                    <!-- Jika Tepat 1 user -->
                                    <span x-show="selected.length === 1" class="font-semibold text-[#1a1a18] truncate block w-full" x-text="users.find(u => u.id === selected[0])?.name || 'Operative'" x-cloak></span>

                                    <!-- Jika > 1 user -->
                                    <div x-show="selected.length > 1" class="flex flex-wrap gap-1.5 py-0.5" x-cloak>
                                        <template x-for="id in selected" :key="id">
                                            <span class="inline-flex items-center gap-1.5 px-2 py-1 bg-[#FAFAF8] border border-[#E8E4DC] rounded-sm text-[10px] font-semibold text-[#1a1a18] uppercase tracking-widest leading-tight">
                                                <span x-text="users.find(u => u.id === id)?.name || 'Unknown'" class="max-w-[100px] truncate"></span>
                                                <i class="fas fa-times text-[#c8c4b8] hover:text-[#c78b8b] cursor-pointer ml-1" @click.stop="toggle(id)"></i>
                                            </span>
                                        </template>
                                    </div>
                                </div>
                                <i class="fas fa-chevron-down text-[#c8c4b8] text-[10px] ml-2 flex-shrink-0"></i>
                            </div>

                            <div x-show="open" x-transition.opacity x-cloak class="absolute z-10 top-full mt-1 left-0 bg-white border border-[#E8E4DC] rounded-sm shadow-xl max-h-60 overflow-y-auto w-full md:w-[120%]">
                                @foreach($members as $member)
                                    <div @click.stop="toggle({{ $member->id }})" class="px-4 py-3 hover:bg-[#FAFAF8] cursor-pointer flex items-center gap-3 border-b border-[#E8E4DC] last:border-0 transition select-none group">
                                        <div class="w-4 h-4 rounded-sm border flex items-center justify-center transition flex-shrink-0" :class="selected.includes({{ $member->id }}) ? 'bg-[#1a1a18] border-[#1a1a18]' : 'bg-white border-[#c8c4b8] group-hover:border-[#1a1a18]'">
                                            <i x-show="selected.includes({{ $member->id }})" class="fas fa-check text-white text-[8px]" x-cloak></i>
                                        </div>
                                        <div class="flex items-center gap-3 flex-1 min-w-0">
                                            <div class="w-8 h-8 rounded-sm border border-[#E8E4DC] bg-white flex items-center justify-center text-[#1a1a18] text-[10px] font-bold shadow-sm flex-shrink-0">
                                                {{ strtoupper(substr($member->name, 0, 1)) }}
                                            </div>
                                            <div class="truncate">
                                                <span class="block text-sm font-medium text-[#1a1a18] leading-tight truncate">{{ $member->name }}</span>
                                                <span class="block text-[9px] text-[#9a957e] uppercase tracking-widest mt-0.5 truncate">{{ $member->email ?? 'Operative' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="md:w-1/3 flex-shrink-0">
                        <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Priority Level</label>
                        <select name="priority" class="w-full bg-[#FAFAF8] border border-[#E8E4DC] text-sm text-[#1a1a18] px-4 py-2.5 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] transition appearance-none" required>
                            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low Priority</option>
                            <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium Priority</option>
                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High Priority</option>
                        </select>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Deadline</label>
                    <input type="date" name="deadline" class="w-full bg-white border border-[#E8E4DC] text-sm text-[#1a1a18] px-4 py-2.5 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] transition @error('deadline') border-red-500 @enderror" value="{{ old('deadline') }}" min="{{ date('Y-m-d') }}">
                    @error('deadline')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-6 border-t border-[#E8E4DC] flex justify-end">
                    <button type="submit" class="bg-[#1a1a18] text-[#FAFAF8] border border-[#1a1a18] text-[10px] uppercase tracking-widest font-bold px-8 py-3 rounded-sm shadow hover:-translate-y-0.5 transition-transform">
                        Initialize Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection