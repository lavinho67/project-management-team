@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8"> 
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Undangan Bergabung Project</h5>
                </div>

                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-envelope-open-text fa-4x text-primary"></i>
                    </div>
                    
                    <h4>Anda diundang untuk bergabung!</h4>

                    <div class="alert alert-info mt-4">
                        <p class="mb-1"><strong>Project:</strong> {{ $invitation->project->nama }}</p>
                        <p class="mb-1"><strong>Dari:</strong> {{ $invitation->sender->name }}</p>
                        <p class="mb-1"><strong>Role:</strong> {{ ucfirst($invitation->role) }}</p>
                        <p class="mb-1"><strong>Berlaku sampai:</strong> {{ $invitation->expires_at->format('d M Y H:i') }}</p>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('invitations.accept', $invitation->token) }}" class="btn btn-success btn-lg px-4">Terima Undangan</a>
                        <a href="{{ route('invitations.decline', $invitation->token) }}" class="btn btn-danger btn-lg px-4">Tolak</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection