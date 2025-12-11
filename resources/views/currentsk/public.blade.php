@extends('layouts.guest')
@section('title', 'Current SK Officials')

@section('content')
<div class="container">
    <!-- Back to Home -->
    <div class="text-center mt-4">
        @if(auth('web')->check())
            <a href="{{ route('user.home') }}" class="btn btn-custom">
                <i class="fas fa-home me-2"></i>Back to Dashboard
            </a>
        @else
            <a href="{{ route('landing') }}" class="btn btn-custom">
                <i class="fas fa-home me-2"></i>Back to Home
            </a>
        @endif
    </div>
    <!-- Simple Header -->
    <div class="text-center my-4">
        <h1 class="display-6 fw-bold" style="color:#14b8a6;">Current SK Officials</h1>
        <p class="text-muted">Meet our youth leaders</p>
    </div>

    <!-- SK Chairperson -->
    @forelse($chairpersons as $chairperson)
    <div class="row justify-content-center mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 text-center border-0 shadow-lg feature-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        @if($chairperson->photo)
                            <img src="{{ asset('storage/'.$chairperson->photo) }}" class="rounded-circle shadow" style="width: 90px; height: 90px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 90px; height: 90px;"></div>
                        @endif
                    </div>
                    <h5 class="card-title fw-semibold">{{ $chairperson->fname }} {{ $chairperson->middle_initial ? $chairperson->middle_initial . ' ' : '' }}{{ $chairperson->lname }}</h5>
                    <p class="text-muted mb-3">{{ $chairperson->position }}</p>
                    <a href="{{ route('currentsk.show', $chairperson->id) }}" class="btn btn-custom w-100">View Profile</a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="row justify-content-center mb-4">
        <div class="col-12 text-center">
            <p class="text-muted">No SK Chairperson currently available.</p>
        </div>
    </div>
    @endforelse

    <!-- SK Members -->
    <div class="text-center mb-4">
        <h4 class="fw-bold" style="color:#14b8a6;">SK Members</h4>
    </div>

    <div class="row g-3 justify-content-center">
        @forelse($kagawads as $kagawad)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100 text-center border-0 shadow feature-card">
                <div class="card-body">
                    @if($kagawad->photo)
                        <img src="{{ asset('storage/'.$kagawad->photo) }}" class="rounded-circle shadow-sm mb-3" style="width: 70px; height: 70px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;"></div>
                    @endif
                    <h6 class="card-title fw-semibold">{{ $kagawad->fname }} {{ $kagawad->middle_initial ? $kagawad->middle_initial . ' ' : '' }}{{ $kagawad->lname }}</h6>
                    <p class="text-muted small mb-3">{{ $kagawad->position }}</p>
                    <a href="{{ route('currentsk.show', $kagawad->id) }}" class="btn btn-custom w-100">View Profile</a>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12">
                <div class="card text-center border-0">
                    <div class="card-body py-5">
                        <h5 class="text-muted">No SK Kagawads Available</h5>
                        <p class="text-muted">Check back later for updates.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection

<style>
body {
    background-color: #ffffff !important;
    min-height: 100vh;
    color: #333;
    font-family: 'Inter', sans-serif;
}

/* Feature cards */
.feature-card {
    background: rgba(20, 184, 166, 0.05);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 25px;
    transition: all 0.3s ease;
    border: 1px solid rgba(20, 184, 166, 0.2);
}

.feature-card:hover {
    transform: translateY(-5px);
    background: rgba(20, 184, 166, 0.08);
    box-shadow: 0 8px 20px rgba(20, 184, 166, 0.15);
}

/* Fixed color button */
.btn-custom {
    background-color: #14b8a6 !important;
    color: #fff !important;
    padding: 12px 30px;
    border-radius: 25px;
    transition: transform 0.2s ease;
    border: none;
    text-decoration: none;
    font-weight: 500;
    display: inline-block;
}

.btn-custom:hover {
    background-color: #14b8a6 !important;
    color: #fff !important;
    transform: scale(1.05);
}

/* Navbar brand color */
.navbar-brand {
    font-weight: bold;
    font-size: 1.5rem;
    color: #14b8a6 !important;
}

.navbar-brand:hover {
    color: #14b8a6 !important;
}
</style>
