@extends('layouts.user')
@section('title', 'Barangay Officials')

@section('content')
<div class="container">
    <!-- Simple Header -->
    <div class="text-center my-4">
        <h1 class="display-6 fw-bold" style="color: #14b8a6;">Barangay Officials</h1>
        <p class="text-muted">Meet your current elected leaders</p>
    </div>

    <!-- Barangay Captain -->
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">Barangay Captain</h4>
    </div>
    @if($captain)
    <div class="row justify-content-center mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 text-center border-0 shadow-lg">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        @if($captain->photo)
                            <img src="{{ asset('storage/'.$captain->photo) }}" class="rounded-md" style="width: 80px; height: 80px; object-fit: cover;">
                        @endif
                    </div>
                    <h5 class="card-title" style="color: #14b8a6;">{{ $captain->fname }} {{ $captain->middle_initial ? $captain->middle_initial . ' ' : '' }}{{ $captain->lname }}</h5>
                    <p class="text-muted">{{ $captain->position }}</p>
                    <a href="{{ route('brgyofficials.show', $captain->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Profile</a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Barangay Kagawads -->
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">Barangay Kagawads</h4>
    </div>

    <div class="row g-3 justify-content-center">
        @forelse($kagawads as $kagawad)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100 text-center border-0 shadow">
                <div class="card-body">
                    @if($kagawad->photo)
                        <img src="{{ asset('storage/'.$kagawad->photo) }}" class="rounded-md" style="width: 60px; height: 60px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    @endif
                    <h6 class="card-title" style="color: #14b8a6;">{{ $kagawad->fname }} {{ $kagawad->middle_initial ? $kagawad->middle_initial . ' ' : '' }}{{ $kagawad->lname }}</h6>
                    <p class="text-muted small">{{ $kagawad->position }}</p>
                    <a href="{{ route('brgyofficials.show', $kagawad->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Profile</a>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12">
                <div class="card text-center border-0">
                    <div class="card-body py-5">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Kagawads Available</h5>
                        <p class="text-muted">Check back later for updates.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Back to Home -->
    <div class="text-center mt-4">
        <a href="{{ route('user.home') }}" class="btn btn-light">
            <i class="fas fa-home me-2"></i>Back to Dashboard
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
.btn-custom {
    background-color: #14b8a6;
    color: #ffffff;
    padding: 10px 25px;
    border-radius: 25px;
    border: none;
    transition: all 0.3s;
}
.btn-custom:hover {
    background-color: #0f8f82;
    color: #ffffff;
    transform: scale(1.05);
}
.btn-custom-outline {
    border: 1px solid #14b8a6;
    color: #14b8a6;
    background-color: transparent;
    padding: 10px 25px;
    border-radius: 25px;
    transition: all 0.3s;
}
.btn-custom-outline:hover {
    background-color: #14b8a6;
    color: #ffffff;
}
h1, h4, h5, h6 {
    color: #14b8a6;
}
.fas {
    color: #14b8a6;
}
</style>
@endpush
