@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto mt-4">
    <!-- Header -->
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('projects.index') }}" class="w-10 h-10 rounded-full flex items-center justify-center bg-white border border-[#E8E4DC] text-[#6b6860] hover:text-[#1a1a18] hover:bg-[#FAFAF8] transition">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-3xl font-serif font-bold text-[#1a1a18] mb-1">New Project</h1>
            <p class="text-[#6b6860] font-light text-sm">Define the core parameters for your upcoming initiative.</p>
        </div>
    </div>

    <!-- Form Card -->
    <div class="bg-white border border-[#E8E4DC] rounded p-8 mb-6">
        <form method="POST" action="{{ route('projects.store') }}">
            @csrf

            <!-- Section: Project Details -->
            <div class="mb-8">
                <h3 class="text-sm font-semibold text-[#1a1a18] border-b border-[#E8E4DC] pb-3 mb-6">Project Details</h3>
                
                <div class="mb-6">
                    <label class="block uppercase tracking-widest text-[10px] text-[#9a957e] mb-2">Project Name <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" 
                        class="w-full bg-[#FAFAF8] border border-[#E8E4DC] rounded-sm px-4 py-2.5 text-sm text-[#1a1a18] focus:outline-none focus:ring-1 focus:ring-[#1a1a18] @error('nama') border-red-300 ring-1 ring-red-300 @enderror" 
                        value="{{ old('nama') }}" required placeholder="e.g., Q3 Marketing Campaign">
                    @error('nama')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block uppercase tracking-widest text-[10px] text-[#9a957e] mb-2">Description</label>
                    <textarea name="deskripsi" rows="4" 
                        class="w-full bg-[#FAFAF8] border border-[#E8E4DC] rounded-sm px-4 py-3 text-sm text-[#1a1a18] focus:outline-none focus:ring-1 focus:ring-[#1a1a18] @error('deskripsi') border-red-300 ring-1 ring-red-300 @enderror" 
                        placeholder="Briefly describe the goals and scope of this project...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>


            <!-- Form Actions -->
            <div class="flex justify-end gap-3 pt-6 border-t border-[#E8E4DC]">
                <a href="{{ route('projects.index') }}" class="border border-[#c8c4b8] uppercase tracking-widest text-xs px-6 py-2.5 rounded-sm text-[#1a1a18] hover:bg-[#FAFAF8] transition text-center">
                    Cancel
                </a>
                <button type="submit" class="bg-[#1a1a18] text-[#FAFAF8] uppercase tracking-widest text-xs px-6 py-2.5 rounded-sm hover:-translate-y-0.5 transition-transform text-center">
                    Create Project
                </button>
            </div>
        </form>
    </div>

    <!-- Info Alert Box -->
    <div class="bg-[#FAFAF8] border border-[#E8E4DC] rounded p-4 flex items-start gap-3">
        <i class="fas fa-info-circle text-[#6b6860] mt-0.5"></i>
        <p class="text-sm text-[#6b6860]">
            Projects created here will automatically sync to your team's master board. You can adjust settings later from the project menu.
        </p>
    </div>
</div>
@endsection