@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mb-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-2">Reconfigure Project</h1>
            <p class="text-[#6b6860] font-light text-sm">Update core parameters for <span class="font-bold border-b border-[#E8E4DC] pb-0.5">{{ $project->nama }}</span></p>
        </div>
        <a href="{{ route('projects.show', $project) }}" class="border border-[#E8E4DC] text-[#1a1a18] bg-[#FAFAF8] text-[10px] uppercase tracking-widest font-bold px-6 py-2.5 rounded-sm hover:-translate-y-0.5 transition-transform text-center shadow-sm">← Back to Project</a>
    </div>

    <div class="bg-white border border-[#E8E4DC] rounded-sm shadow-sm overflow-hidden">
        <div class="p-6 md:p-8">
            <form action="{{ route('projects.update', $project) }}" method="post" id="editProjectForm">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Project Name</label>
                    <input type="text" name="nama" class="w-full bg-white border border-[#E8E4DC] text-sm text-[#1a1a18] px-4 py-2.5 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] transition @error('nama') border-red-500 @enderror" value="{{ old('nama', $project->nama) }}" required>
                    @error('nama')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Description</label>
                    <textarea name="deskripsi" rows="4" class="w-full bg-white border border-[#E8E4DC] text-sm text-[#1a1a18] px-4 py-2.5 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] transition resize-y @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi', $project->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-8">
                    <label class="block text-[10px] uppercase tracking-widest text-[#9a957e] font-bold mb-2">Status</label>
                    <select name="status" class="w-full bg-[#FAFAF8] border border-[#E8E4DC] text-sm text-[#1a1a18] px-4 py-2.5 rounded-sm focus:outline-none focus:border-[#1a1a18] focus:ring-1 focus:ring-[#1a1a18] transition appearance-none" required>
                        <option value="active" {{ $project->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ $project->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="archived" {{ $project->status == 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>
            </form>

            <div class="pt-6 border-t border-[#E8E4DC] flex flex-col md:flex-row justify-between items-center gap-4">
                @if ($project->created_by == Auth::id())
                    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="w-full md:w-auto">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full md:w-auto border border-red-200 text-red-600 bg-red-50 text-[10px] uppercase tracking-widest font-bold px-6 py-3 rounded-sm hover:-translate-y-0.5 transition-transform" onclick="confirmDelete(event, 'Seluruh data proyek dan tugas di dalamnya akan dihapus secara permanen!')">
                            <i class="fas fa-trash-alt mr-2"></i> Terminate Project
                        </button>
                    </form>
                @else
                    <div></div>
                @endif

                <div class="w-full md:w-auto flex justify-end">
                    <button type="button" onclick="document.getElementById('editProjectForm').submit()" class="w-full md:w-auto bg-[#1a1a18] text-[#FAFAF8] border border-[#1a1a18] text-[10px] uppercase tracking-widest font-bold px-8 py-3 rounded-sm shadow hover:-translate-y-0.5 transition-transform">
                        Update Project
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection