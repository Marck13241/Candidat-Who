@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <!-- ✅ Animated Back Button -->
    <a href="{{ route('admin.home') }}" class="btn btn-outline-primary" style="border-color: #14b8a6; color: #14b8a6; margin-bottom: 10px;"   onmouseover="this.style.backgroundColor='#14b8a6'; this.style.color='#fff';" 
   onmouseout="this.style.backgroundColor=''; this.style.color='#14b8a6';">
        Back
    </a>

    <div class="card shadow-lg border-0">
        <div class="card-body text-center">
            <img src="{{ $admin->profile_picture ? asset('storage/' . $admin->profile_picture) : 'https://via.placeholder.com/150' }}"
                 class="mb-3"
                 style="border-radius: 50%; width: 150px; height: 150px; object-fit: cover;"
                 alt="Profile Picture">

            <h3>{{ $admin->name }}</h3>
            <p class="text-muted">Administrator</p>

            <div class="d-flex justify-content-center">
                <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">Edit Profile</a>
            </div>  
        </div>
    </div>
</div>
@endsection
