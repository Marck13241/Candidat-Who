@extends('layouts.admin')
@section('title', 'Reports')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="text-center my-4">
        <h1 class="display-6 fw-bold" style="color: #14b8a6;">Reports</h1>
        <p class="text-muted">Historical records of replaced barangay officials</p>
    </div>

    <!-- Former Barangay Officials -->
    <div class="mb-5">
        <h4 style="color: #14b8a6;">Former Barangay Officials</h4>
        <div class="row g-3 justify-content-center">
            @forelse($formerOfficials as $official)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card h-100 text-center border-0 shadow">
                    <div class="card-body">
                        @if($official->photo)
                            <img src="{{ asset('storage/'.$official->photo) }}" class="rounded-md mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;"></div>
                        @endif
                        <h6 class="card-title" style="color: #14b8a6;">{{ $official->fname }} {{ $official->middle_initial ? $official->middle_initial . ' ' : '' }}{{ $official->lname }}</h6>
                        <p class="text-muted small">{{ $official->position }}</p>
                        <p class="text-muted small">Archived on: {{ $official->updated_at->format('M d, Y') }}</p>
                        <a href="{{ route('brgyofficials.show', $official->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Details</a>
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12">
                    <div class="card text-center border-0">
                        <div class="card-body py-5">
                            <h5 class="text-muted">No Former Barangay Officials</h5>
                            <p class="text-muted">No archived records available.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Former Current SK Officials -->
    <div class="mb-5">
        <h4 style="color: #14b8a6;">Former SK Officials</h4>
        <div class="row g-3 justify-content-center">
            @forelse($formerCurrentSKs as $sk)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card h-100 text-center border-0 shadow">
                    <div class="card-body">
                        @if($sk->photo)
                            <img src="{{ asset('storage/'.$sk->photo) }}" class="rounded-md mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;"></div>
                        @endif
                        <h6 class="card-title" style="color: #14b8a6;">{{ $sk->fname }} {{ $sk->middle_initial ? $sk->middle_initial . ' ' : '' }}{{ $sk->lname }}</h6>
                        <p class="text-muted small">{{ $sk->position }}</p>
                        <p class="text-muted small">Archived on: {{ $sk->updated_at->format('M d, Y') }}</p>
                        <a href="{{ route('admin.currentsk.show', $sk->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Details</a>
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12">
                    <div class="card text-center border-0">
                        <div class="card-body py-5">
                            <h5 class="text-muted">No Former Current SK Officials</h5>
                            <p class="text-muted">No archived records available.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Former Running Officials -->
    <div class="mb-5">
        <h4 style="color: #14b8a6;">Former Running Barangay Candidates</h4>
        <div class="row g-3 justify-content-center">
            @forelse($formerRunningOfficials as $running)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card h-100 text-center border-0 shadow">
                    <div class="card-body">
                        @if($running->photo)
                            <img src="{{ asset('storage/'.$running->photo) }}" class="rounded-md mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;"></div>
                        @endif
                        <h6 class="card-title" style="color: #14b8a6;">{{ $running->fname }} {{ $running->middle_initial ? $running->middle_initial . ' ' : '' }}{{ $running->lname }}</h6>
                        <p class="text-muted small">{{ $running->position }}</p>
                        <p class="text-muted small">Archived on: {{ $running->updated_at->format('M d, Y') }}</p>
                        <a href="{{ route('admin.runningofficials.show', $running->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Details</a>
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12">
                    <div class="card text-center border-0">
                        <div class="card-body py-5">
                            <h5 class="text-muted">No Former Running Officials</h5>
                            <p class="text-muted">No archived records available.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Former Running SK Officials -->
    <div class="mb-5">
        <h4 style="color: #14b8a6;">Former Running SK Candidates</h4>
        <div class="row g-3 justify-content-center">
            @forelse($formerRunningSKs as $sk)
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card h-100 text-center border-0 shadow">
                    <div class="card-body">
                        @if($sk->photo)
                            <img src="{{ asset('storage/'.$sk->photo) }}" class="rounded-md mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;"></div>
                        @endif
                        <h6 class="card-title" style="color: #14b8a6;">{{ $sk->fname }} {{ $sk->middle_initial ? $sk->middle_initial . ' ' : '' }}{{ $sk->lname }}</h6>
                        <p class="text-muted small">{{ $sk->position }}</p>
                        <p class="text-muted small">Archived on: {{ $sk->updated_at->format('M d, Y') }}</p>
                        <a href="{{ route('admin.runningsk.show', $sk->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Details</a>
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12">
                    <div class="card text-center border-0">
                        <div class="card-body py-5">
                            <h5 class="text-muted">No Former Running SK Officials</h5>
                            <p class="text-muted">No archived records available.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Back to Home -->
    <div class="text-center mt-4">
        <a href="{{ route('admin.home') }}" class="btn btn-light">
            <i class="fas fa-home me-2"></i>Back to Home
        </a>
    </div>
</div>
@endsection
