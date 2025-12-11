@extends('layouts.admin')
@section('title', 'Barangay Officials')

@section('content')
<div class="container">
    <!-- Simple Header -->
    <div class="text-center my-4">
        <h1 class="display-6 fw-bold" style="color: #14b8a6;">Barangay Officials</h1>
        <p class="text-muted">Meet your current elected leaders</p>
    </div>

    <a href="{{ route('admin.brgyofficials.print') }}" target="_blank" class="btn btn-outline-primary btn-sm mb-3"><i class="fas fa-print accent-icon"></i> Print Brgy Officials</a>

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
                    @if($captain->description)
                    <div class="mt-2">
                        <h6 class="text-muted small mb-1">Description</h6>
                        <p class="small text-dark">{{ $captain->description }}</p>
                    </div>
                    @endif
                    <a href="{{ route('brgyofficials.show', $captain->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Profile</a>

                    {{-- Admin Controls --}}
                    @if(auth('admin')->check())
                        <div class="mt-2">
                            <a href="{{ route('admin.brgyofficials.edit', $captain) }}" class="btn btn-sm me-1" style="background-color: #14b8a6; color: white;">Edit</a>
                            <form action="{{ route('admin.brgyofficials.destroy', $captain) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Are you sure?')" class="btn btn-sm delete-btn">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @else
        <div class="col-12">
            <div class="card text-center border-0">
                <div class="card-body py-5">
                    <h5 class="text-muted">No Barangay Captain Available</h5>
                    <p class="text-muted">Check back later for updates.</p>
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
                        <img src="{{ asset('storage/'.$kagawad->photo) }}" class="rounded-md mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                        </div>
                    @endif
                    <h6 class="card-title" style="color: #14b8a6;">{{ $kagawad->fname }} {{ $kagawad->middle_initial ? $kagawad->middle_initial . ' ' : '' }}{{ $kagawad->lname }}</h6>
                    <p class="text-muted small">{{ $kagawad->position }}</p>
                    @if($kagawad->description)
                    <div class="mt-2">
                        <h6 class="text-muted small mb-1">Description</h6>
                        <p class="small text-dark">{{ $kagawad->description }}</p>
                    </div>
                    @endif
                    <a href="{{ route('brgyofficials.show', $kagawad->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Profile</a>

                    {{-- Admin Controls --}}
                    @if(auth('admin')->check())
                        <div class="mt-2">
                            <a href="{{ route('admin.brgyofficials.edit', $kagawad) }}" class="btn btn-sm me-1" style="background-color: #14b8a6; color: white;">Edit</a>
                            <form action="{{ route('admin.brgyofficials.destroy', $kagawad) }}" method="POST" class="d-inline">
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
                        <h5 class="text-muted">No Kagawads Available</h5>
                        <p class="text-muted">Check back later for updates.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Back to Home -->
    <div class="text-center mt-4">
        <a href="{{ route('admin.home') }}" class="btn btn-light">
            <i class="fas fa-home me-2"></i>Back to Home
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
