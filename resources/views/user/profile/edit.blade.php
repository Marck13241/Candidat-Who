@extends('layouts.user')

@section('title', 'Edit Profile')

@push('styles')
<style>
    /* Accent color styles */
    .accent-color {
        color: #14b8a6 !important;
    }

    /* Solid accent button */
    .btn-accent {
        background-color: #14b8a6 !important;
        border: 1px solid #14b8a6 !important;
        color: #fff !important; /* white text for contrast */
        transition: all 0.3s ease;
        border-radius: 6px;
    }
    .btn-accent:hover {
        background-color: #119185 !important;
        border-color: #119185 !important;
        color: #fff !important;
        transform: translateY(-2px);
    }

    /* Outline accent button */
    .btn-outline-accent {
        background-color: transparent !important;
        border: 2px solid #14b8a6 !important;
        color: #14b8a6 !important;
        transition: all 0.3s ease;
        border-radius: 6px;
    }
    .btn-outline-accent:hover {
        background-color: #14b8a6 !important;
        color: #fff !important;
        transform: translateY(-2px);
    }
</style>
@endpush

@section('content')
<div class="container">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="fw-bold accent-color">Edit Profile</h1>
        <p class="text-muted">Update your account information</p>
    </div>

    <!-- Profile Edit Form -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Profile Picture -->
                        <div class="mb-4 text-center">
                            <div class="mb-3">
                                <img src="{{ $user->profile_picture
                                        ? asset('storage/' . $user->profile_picture)
                                        : 'data:image/svg+xml;base64,' . base64_encode('<svg width="100" height="100" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="50" fill="#6c757d"/><circle cx="50" cy="40" r="16" fill="#ffffff"/><path d="M20 85c0-18.3 14.7-33 33-33s33 14.7 33 33" fill="#ffffff"/></svg>') }}"
                                     alt="Current Profile Picture"
                                     class="rounded-circle border border-3"
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                            <div class="mb-3">
                                <label for="profile_picture" class="form-label">Change Profile Picture</label>
                                <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/*">
                                <div class="form-text">Accepted formats: JPEG, PNG, JPG, GIF. Max size: 2MB</div>
                            </div>
                        </div>

                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('user.home') }}" class="btn btn-outline-accent">Cancel</a>
                            <button type="submit" class="btn btn-outline-primary" style="border-color: #14b8a6; color: #14b8a6;"   onmouseover="this.style.backgroundColor='#14b8a6'; this.style.color='#fff';" 
   onmouseout="this.style.backgroundColor=''; this.style.color='#14b8a6';">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
