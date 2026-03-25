@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Undangan Diterima</h5>
                </div>

                <div class="card-body text-center">
                    <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
                    <h4>Undangan telah diterima!</h4>
                    <p>Anda sudah menjadi member project <strong>{{ $invitation->project->nama }}</strong>.</p>
                    <a href="{{ route('projects.show', $invitation->project) }}" class="btn btn-primary mt-3">Lihat Project</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection