@extends('layouts.user')
@section('title', 'Current SK Officials')

@section('content')
<div class="container">
    <!-- Simple Header -->
    <div class="text-center my-4">
        <h1 class="display-6 fw-bold" style="color: #14b8a6;">Current SK Officials</h1>
        <p class="text-muted">Meet our youth leaders</p>
    </div>

    <!-- SK Chairperson -->
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">SK Chairperson</h4>
    </div>
    @forelse($chairpersons as $chairperson)
    <div class="row justify-content-center mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 text-center border-0 shadow-lg">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        @if($chairperson->photo)
                            <img src="{{ asset('storage/'.$chairperson->photo) }}" class="rounded-md" style="width: 80px; height: 80px; object-fit: cover;">
                        @endif
                    </div>
                    <h5 class="card-title" style="color: #14b8a6;">{{ $chairperson->fname }} {{ $chairperson->middle_initial ? $chairperson->middle_initial . ' ' : '' }}{{ $chairperson->lname }}</h5>
                    <p class="text-muted">{{ $chairperson->position }}</p>
                    <a href="{{ route('currentsk.show', $chairperson->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Profile</a>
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

    <!-- SK Kagawad -->
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">SK Kagawad</h4>
    </div>

    <div class="row g-3 justify-content-center">
        @forelse($kagawads as $kagawad)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100 text-center border-0 shadow">
                <div class="card-body">
                    @if($kagawad->photo)
                        <img src="{{ asset('storage/'.$kagawad->photo) }}" class="rounded-md mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                        </div>
                    @endif
                    <h6 class="card-title" style="color: #14b8a6;">{{ $kagawad->fname }} {{ $kagawad->middle_initial ? $kagawad->middle_initial . ' ' : '' }}{{ $kagawad->lname }}</h6>
                    <p class="text-muted small">{{ $kagawad->position }}</p>
                    <a href="{{ route('currentsk.show', $kagawad->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Profile</a>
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

    <!-- Back to Home -->
    <div class="text-center mt-4">
        <a href="{{ route('user.home') }}" class="btn btn-light">
            <i class="fas fa-home me-2"></i>Back to Dashboard
        </a>
    </div>
</div>
@endsection