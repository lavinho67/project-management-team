@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Undangan Kadaluarsa</h5>
                </div>

                <div class="card-body text-center">
                    <i class="fas fa-hourglass-end fa-5x text-danger mb-3"></i>
                    <h4>Undangan sudah tidak berlaku</h4>
                    <p>Undangan untuk project <strong>{{ $invitation->project->nama }}</strong> telah kadaluarsa.</p>
                    <p>Silahkan hubungi pengirim untuk undangan baru.</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">Ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection