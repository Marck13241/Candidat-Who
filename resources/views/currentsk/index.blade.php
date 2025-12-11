@extends('layouts.admin')
@section('title', 'Current SK Officials')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="text-center my-4">
        <h1 class="display-6 fw-bold" style="color: #14b8a6;">Current SK Officials</h1>
        <p class="text-muted">Meet your current elected leaders</p>
    </div>

    <a href="{{ route('admin.currentsk.print') }}" target="_blank" class="btn btn-outline-primary btn-sm mb-3"><i class="fas fa-print accent-icon"></i> Print Current SK</a>

    {{-- SK Chairperson Section --}}
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">SK Chairperson</h4>
    </div>

    <div class="row g-3 justify-content-center mb-4">
        @forelse($chairpersons as $chairperson)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100 text-center border-0 shadow-lg">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        @if($chairperson->photo)
                            <img src="{{ asset('storage/'.$chairperson->photo) }}" class="rounded-md" style="width: 80px; height: 80px; object-fit: cover;">
                        @endif
                    </div>
                    <h5 class="card-title" style="color: #14b8a6;">{{ $chairperson->fname }} {{ $chairperson->middle_initial ? $chairperson->middle_initial . ' ' : '' }} {{ $chairperson->lname }}</h5>
                    <p class="text-muted">{{ $chairperson->position }}</p>
                    
                    <a href="{{ route('admin.currentsk.show', $chairperson->id) }}" class="btn w-100 mb-2" style="background-color: #14b8a6; color: white;">View Profile</a>

                    {{-- Admin Controls --}}
                    @if(auth('admin')->check())
                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            <a href="{{ route('admin.currentsk.edit', $chairperson->id) }}" class="btn btn-sm me-1" style="background-color: #14b8a6; color: white;">Edit</a>


                            <form action="{{ route('admin.currentsk.destroy', $chairperson->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Are you sure?')" class="btn btn-sm delete-btn">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
            <div class="col-12">
                <div class="card text-center border-0">
                    <div class="card-body py-5">
                        <h5 class="text-muted">No SK Chairperson Available</h5>
                        <p class="text-muted">Check back later for election updates.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- SK Kagawads Section --}}
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">SK Kagawads</h4>
    </div>

    <div class="row g-3 justify-content-center">
        @forelse($kagawads as $kagawad)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100 text-center border-0 shadow">
                <div class="card-body">
                    <img src="{{ $kagawad->photo ? asset('storage/' . $kagawad->photo) : asset('images/default-profile.png') }}"
                         class="rounded-md mb-3 mx-auto"
                         style="width: 60px; height: 60px; object-fit: cover;"
                         alt="{{ $kagawad->fname }}">

                    <h6 class="card-title" style="color: #14b8a6;">{{ $kagawad->fname }} {{ $kagawad->middle_initial ? $kagawad->middle_initial . ' ' : '' }}{{ $kagawad->lname }}</h6>
                    <p class="text-muted small">{{ $kagawad->position }}</p>

                    @if($kagawad->description)
                    <div class="mt-2">
                        <h6 class="text-muted small mb-1">Description</h6>
                        <p class="small text-dark">{{ $kagawad->description }}</p>
                    </div>
                    @endif

                    <a href="{{ route('admin.currentsk.show', $kagawad->id) }}" class="btn w-100 mb-2" style="background-color: #14b8a6; color: white;">View Profile</a>

                    {{-- Admin Controls --}}
                    @if(auth('admin')->check())
                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            <a href="{{ route('admin.currentsk.edit', $kagawad->id) }}" class="btn btn-sm" style="background-color: #14b8a6; color: white;">Edit</a>
                            <form action="{{ route('admin.currentsk.destroy', $kagawad->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-sm delete-btn">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card text-center border-0">
                <div class="card-body py-5">
                    <h5 class="text-muted">No SK Members Available</h5>
                    <p class="text-muted">Check back later for updates.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Back to Home --}}
    <div class="text-center mt-4">
        <a href="{{ route('admin.home') }}" class="btn btn-light">
            <i class="bi bi-house me-2"></i>Back to Home
        </a>
    </div>
</div>
@if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
        });
    </script>
@endif

@if(session('error'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </script>
@endif

<style>
    /* Delete buttons */
    .delete-btn {
        background-color: #dc2626;
        color: white;
        border: none;
    }
    .delete-btn:hover {
        background-color: #b91c1c;
    }
</style>
@endsection
