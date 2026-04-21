@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto mb-10">
    <div class="mb-6">
        <h4 class="text-xl font-serif font-bold text-[#1a1a18] mb-1">User Protocol Profile</h4>
        <p class="text-[#6b6860] text-sm">Manage your account settings and preferences.</p>
    </div>
    
    <div class="space-y-6">
        <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="bg-white border border-[#E8E4DC] rounded-sm p-6 shadow-sm">
            @include('profile.partials.update-password-form')
        </div>

        <div class="bg-[#FAFAF8] border border-[#E8E4DC] rounded-sm p-6 shadow-sm">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</div>
@endsection
