@extends('layouts.app')

@section('content')
<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm border-0" style="background: transparent;">
                <h4 class="mb-4 fw-bold">User Protocol Profile</h4>
                
                <div class="card mb-4 shadow-sm" style="border-color: var(--border-dim) !important;">
                    <div class="card-body p-4">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="card mb-4 shadow-sm" style="border-color: var(--border-dim) !important;">
                    <div class="card-body p-4">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="card mb-4 shadow-sm border-danger" style="background-color: rgba(248, 113, 113, 0.05) !important;">
                    <div class="card-body p-4">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
