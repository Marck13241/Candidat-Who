@extends('layouts.admin')
@section('title', 'Running SK Officials')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="text-center my-4">
        <h1 class="display-6 fw-bold" style="color: #14b8a6;">Running SK Officials</h1>
        <p class="text-muted">Manage youth candidates running for SK office</p>
    </div>
        <a href="{{ route('admin.runningsk.print') }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="fas fa-print accent-icon"></i> Print Running SK</a>

        <a href="{{ route('admin.runningsk.create') }}" class="btn btn-primary">Add Running SK</a>

    <!-- SK Chairperson Candidates -->
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">SK Chairperson Candidates</h4>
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
                    <h5 class="card-title mb-1" style="color: #14b8a6;">
                        {{ $chairperson->fname }} 
                        {{ $chairperson->middle_initial ? $chairperson->middle_initial . ' ' : '' }} 
                        {{ $chairperson->lname }}
                    </h5>
                    <p class="text-muted mb-1">{{ $chairperson->position }}</p>
                    
                    <a href="{{ route('admin.runningsk.show', $chairperson->id) }}" class="btn w-100 mb-2" style="background-color: #14b8a6; color: white;">View Profile</a>

                    {{-- Admin Controls --}}
                    @if(auth('admin')->check())
                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            <a href="{{ route('admin.runningsk.edit', $chairperson->id) }}" class="btn btn-sm me-1" style="background-color: #14b8a6; color: white;">Edit</a>

                            <form action="{{ route('admin.runningsk.mark-winner', $chairperson->id) }}" method="POST" class="d-inline me-1">
                                @csrf
                                <button onclick="return confirm('Mark this SK official as election winner? They will be promoted to current SK officials.')" class="btn btn-sm btn-success">Mark as Winner</button>
                            </form>

                            <form action="{{ route('admin.runningsk.destroy', $chairperson->id) }}" method="POST" class="d-inline">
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
                        <h5 class="text-muted">No SK Chairperson Candidates Available</h5>
                        <p class="text-muted">Check back later for election updates.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- SK Member Candidates -->
    <div class="text-center mb-4">
        <h4 style="color: #14b8a6;">SK Member Candidates</h4>
    </div>

    <div class="row g-3 justify-content-center">
        @forelse($members as $member)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="card h-100 text-center border-0 shadow">
                <div class="card-body">
                    <div class="mb-3">
                        @if($member->photo)
                            <img src="{{ asset('storage/'.$member->photo) }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px;"></div>
                        @endif
                    </div>
                    <h6 class="card-title mb-1" style="color: #14b8a6;">
                        {{ $member->fname }} 
                        {{ $member->middle_initial ? $member->middle_initial . ' ' : '' }} 
                        {{ $member->lname }}
                    </h6>
                    <p class="text-muted small mb-1">{{ $member->position }}</p>

                    <a href="{{ route('admin.runningsk.show', $member->id) }}" class="btn w-100 mb-2" style="background-color: #14b8a6; color: white;">View Profile</a>

                    {{-- Admin Controls --}}
                    @if(auth('admin')->check())
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                            <a href="{{ route('admin.runningsk.edit', $member->id) }}" class="btn btn-sm me-1" style="background-color: #14b8a6; color: white;">Edit</a>

                            <form action="{{ route('admin.runningsk.mark-winner', $member->id) }}" method="POST" class="d-inline me-1">
                                @csrf
                                <button onclick="return confirm('Mark this SK official as election winner? They will be promoted to current SK officials.')" class="btn btn-sm btn-success">Mark as Winner</button>
                            </form>

                            <form action="{{ route('admin.runningsk.destroy', $member->id) }}" method="POST" class="d-inline">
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
                        <h5 class="text-muted">No SK Member Candidates Available</h5>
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
