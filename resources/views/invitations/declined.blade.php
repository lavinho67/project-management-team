@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">Undangan Ditolak</h5>
                </div>

                <div class="card-body text-center">
                    <i class="fas fa-times-circle fa-5x text-warning mb-3"></i>
                    <h4>Undangan telah ditolak</h4>
                    <p>Anda menolak undangan untuk bergabung dengan project <strong>{{ $invitation->project->nama }}</strong>.</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">Ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection