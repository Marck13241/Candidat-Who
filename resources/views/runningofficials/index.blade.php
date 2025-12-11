@extends('layouts.admin')
@section('title', 'Running Barangay Officials')

@section('content')
<div class="container">
    <!-- Page Header -->
    <div class="text-center my-4">
        <h1 class="display-6 fw-bold" style="color: #14b8a6;">Running Barangay Officials</h1>
        <p class="text-muted">Manage candidates running for Barangay positions</p>
    </div>
    <a href="{{ route('admin.runningofficials.print') }}" target="_blank" class="btn btn-outline-primary btn-sm mb-3"><i class="fas fa-print accent-icon"></i> Print Running Officials</a>

    <a href="{{ route('admin.runningofficials.create') }}" class="btn btn-primary mb-3">Add Running Official</a>



    <!-- Barangay Captain Candidates -->
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">Barangay Captain Candidates</h4>
    </div>

    <div class="row g-3 justify-content-center mb-4">
        @forelse($captains as $captain)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100 text-center border-0 shadow-lg">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                        @if($captain->photo)
                            <img src="{{ asset('storage/'.$captain->photo) }}" class="rounded-md" style="width: 80px; height: 80px; object-fit: cover;">
                        @endif
                    </div>
                    <h5 class="card-title" style="color: #14b8a6;">{{ $captain->fname }} {{ $captain->middle_initial ? $captain->middle_initial . ' ' : '' }}{{ $captain->lname }}</h5>
                    <p class="text-muted">{{ $captain->position }}</p>

                    <a href="{{ route('admin.runningofficials.show', $captain->id) }}" class="btn w-100 mb-2" style="background-color: #14b8a6; color: white;">View Profile</a>

                    @if(auth('admin')->check())
                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            <!-- Edit Button -->
                            <a href="{{ route('admin.runningofficials.edit', $captain) }}" 
                               class="btn btn-sm" 
                               style="background-color: #14b8a6; color: white; border-radius: 5px;">
                                Edit
                            </a>

                            <!-- Mark as Winner Button -->
                            <form action="{{ route('admin.runningofficials.mark-winner', $captain) }}" method="POST" class="d-inline">
                                @csrf
                                <button onclick="return confirm('Mark this official as election winner? They will be promoted to current officials.')" 
                                        class="btn btn-sm btn-success" 
                                        style="background-color: #198754 !important; color: white; border-radius: 5px;">
                                    Mark as Winner
                                </button>
                            </form>

                            <!-- Delete Button -->
                            <form action="{{ route('admin.runningofficials.destroy', $captain) }}" method="POST" class="d-inline">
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
                        <h5 class="text-muted">No Barangay Captain Candidates Available</h5>
                        <p class="text-muted">Check back later for election updates.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Barangay Kagawad Candidates -->
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">Barangay Kagawad Candidates</h4>
    </div>

    <div class="row g-3 justify-content-center">
        @forelse($kagawads as $kagawad)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100 text-center border-0 shadow">
                <div class="card-body">
                    @if($kagawad->photo)
                        <img src="{{ asset('storage/'.$kagawad->photo) }}" class="rounded mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;"></div>
                    @endif
                    <h6 class="card-title">
                        {{ $kagawad->fname }}
                        {{ $kagawad->middle_initial ? $kagawad->middle_initial . ' ' : '' }}
                        {{ $kagawad->lname }}
                    </h6>
                    <p class="text-muted small">{{ $kagawad->position }}</p>

                    <a href="{{ route('admin.runningofficials.show', $kagawad->id) }}" class="btn w-100 mb-2" style="background-color: #14b8a6; color: white;">View Profile</a>

                    @if(auth('admin')->check())
                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            <!-- Edit Button -->
                            <a href="{{ route('admin.runningofficials.edit', $kagawad) }}" 
                               class="btn btn-sm" 
                               style="background-color: #14b8a6; color: white; border-radius: 5px;">
                                Edit
                            </a>

                            <!-- Mark as Winner Button -->
                            <form action="{{ route('admin.runningofficials.mark-winner', $kagawad) }}" method="POST" class="d-inline">
                                @csrf
                               <button onclick="return confirm('Mark this official as election winner? They will be promoted to current officials.')" 
                                    class="btn btn-sm btn-success" 
                                    style="background-color: #198754 !important; color: white !important; border-radius: 5px;">
                                    Mark as Winner
                                </button>
                            </form>

                            <!-- Delete Button -->
                            <form action="{{ route('admin.runningofficials.destroy', $kagawad) }}" method="POST" class="d-inline">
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
                        <h5 class="text-muted">No Barangay Kagawad Candidates Available</h5>
                        <p class="text-muted">Check back later for election updates.</p>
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
@endif

<style>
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
