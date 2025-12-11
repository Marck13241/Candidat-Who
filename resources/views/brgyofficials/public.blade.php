@extends('layouts.guest')
@section('title', 'Barangay Officials')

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
        <h1 class="display-6 fw-bold" style="color:#14b8a6;">Barangay Officials</h1>
        <p class="text-muted">Meet your current elected leaders</p>
    </div>

    <!-- Barangay Captain -->
    @if($captain)
    <div class="row justify-content-center mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 text-center border-0 shadow-lg feature-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        @if($captain->photo)
                            <img src="{{ asset('storage/'.$captain->photo) }}" class="rounded-md shadow" style="width: 90px; height: 90px; object-fit: cover;">
                        @endif
                    </div>
                    <h5 class="card-title fw-semibold">{{ $captain->fname }} {{ $captain->middle_initial ? $captain->middle_initial . ' ' : '' }}{{ $captain->lname }}</h5>
                    <p class="text-muted mb-3">{{ $captain->position }}</p>
                    <a href="{{ route('brgyofficials.show', $captain->id) }}" class="btn btn-custom w-100">View Profile</a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Barangay Kagawads -->
    <div class="text-center mb-4">
        <h4 class="fw-bold" style="color:#14b8a6;">Barangay Kagawads</h4>
    </div>

    <div class="row g-3 justify-content-center">
        @forelse($kagawads as $kagawad)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100 text-center border-0 shadow feature-card">
                <div class="card-body">
                    @if($kagawad->photo)
                        <img src="{{ asset('storage/'.$kagawad->photo) }}" class="rounded-md shadow-sm mb-3" style="width: 70px; height: 70px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <i class="fas fa-user text-white"></i>
                        </div>
                    @endif
                    <h6 class="card-title fw-semibold">{{ $kagawad->fname }} {{ $kagawad->middle_initial ? $kagawad->middle_initial . ' ' : '' }}{{ $kagawad->lname }}</h6>
                    <p class="text-muted small mb-3">{{ $kagawad->position }}</p>
                    <a href="{{ route('brgyofficials.show', $kagawad->id) }}" class="btn btn-custom w-100">View Profile</a>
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

/* Navbar brand */
.navbar-brand {
    font-weight: bold;
    font-size: 1.5rem;
    color: #14b8a6 !important;
}

.navbar-brand:hover {
    color: #14b8a6 !important;
}
</style>
