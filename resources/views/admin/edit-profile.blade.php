@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <!-- Back Button themed -->
    <a href="{{ route('admin.profile') }}" class="btn btn-outline-primary" style="border-color: #14b8a6; color: #14b8a6; margin-bottom: 10px;"   onmouseover="this.style.backgroundColor='#14b8a6'; this.style.color='#fff';" 
   onmouseout="this.style.backgroundColor=''; this.style.color='#14b8a6';">
        ← Back to Profile
    </a>

    <div class="card shadow-lg border-0">
        <!-- Card Header with theme color -->
        <div class="card-header text-white" style="background-color: #14b8a6;">
            Edit Profile
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Full Name -->
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $admin->name }}" required>
                </div>

                <!-- Profile Picture -->
                <div class="mb-3">
                    <label class="form-label">Profile Picture</label>
                    <input type="file" name="profile_picture" class="form-control">
                    @if($admin->profile_picture)
                        <img src="{{ asset('storage/' . $admin->profile_picture) }}" 
                             class="rounded mt-2" width="100" height="100">
                    @endif
                </div>

                <!-- Buttons -->
                <button type="submit" class="btn text-white" style="background-color: #14b8a6; border:none;">
                    Save Changes
                </button>
                <a href="{{ route('admin.profile') }}" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
