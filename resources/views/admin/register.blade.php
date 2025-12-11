@extends('layouts.guest')

@section('title', 'Admin Register')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #c6e8d3ff !important;
        min-height: 100vh;
        color: #333;
    }

    .card {
        background: #ffffff !important;
        color: #333 !important;
        border: 1px solid #14b8a6 !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-radius: 12px;
    }

    .card-header {
        background: #f9f9f9 !important;
        border-bottom: 1px solid #14b8a6 !important;
        color: #333 !important;
        font-weight: 600;
    }

    .btn-primary,
    .btn-success {
        background: linear-gradient(135deg, #14b8a6 0%, #0f766e 100%) !important;
        border: none !important;
        color: white !important;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }
    .btn-primary:hover,
    .btn-success:hover {
        filter: brightness(1.1);
        transform: scale(1.05);
    }

    a {
        color: #14b8a6;
        text-decoration: none;
    }
    a:hover {
        color: #0f766e;
        text-decoration: underline;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        margin-top: 50px;
        margin-left: 2%;
        border: 2px solid #14b8a6;
        color: #14b8a6;
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 8px;
        transition: all 0.3s ease-in-out;
    }
    .btn-back:hover {
        background: #14b8a6;
        color: #fff;
        transform: translateX(-3px);
        box-shadow: 0 3px 8px rgba(20,184,166,0.4);
    }
</style>

<div class="mb-3">
    <a href="{{ route('admin.login') }}" class="btn-back">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
            class="bi bi-arrow-left" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M15 8a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 0 1-.708.708l-4-4a.5.5 0 0
                    1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 7.5H14.5A.5.5 0 0 1 15 8z"/>
        </svg>
        Back
    </a>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header text-center">
                    <h4>Admin Registration</h4>
                </div>
                <div class="card-body">
                    {{-- ✅ Success & Error Alerts --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.register.submit') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                        </div>

                        {{-- ✅ Upload ID --}}
                        <div class="mb-3">
                            <label for="id_document" class="form-label">Valid ID Document <span class="text-danger">*</span></label>
                            <input type="file" name="id_document" class="form-control" accept="image/*,.pdf" required>
                            <div class="form-text">Upload a clear photo of your government ID (Driver's License, National ID, Passport, etc.). Max size: 5MB</div>
                        </div>

                        {{-- ✅ Capture Selfie with ID (Live Camera Version) --}}
                        <div class="mb-3 text-center">
                            <label for="selfie_with_id" class="form-label">Take Selfie with ID <span class="text-danger">*</span></label>
                            <div>
                                <button type="button" class="btn btn-success mb-2" id="openCameraBtn">Open Camera</button>
                            </div>
                            <video id="cameraStream" autoplay playsinline style="display:none; width:100%; border-radius:10px;"></video>
                            <canvas id="snapshotCanvas" style="display:none;"></canvas>
                            <img id="selfiePreview" src="#" alt="Selfie Preview" style="display:none; max-width:100%; border-radius:10px; border:1px solid #ccc; margin-top:10px;">
                            <input type="hidden" name="selfie_with_id" id="selfieInput">
                            <div class="form-text">
                                Take a selfie holding your ID (face and ID must be clearly visible). Max size: 5MB.
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <small><i class="fas fa-exclamation-triangle me-1"></i> Admin registrations require verification by a Super Admin. Your account will be pending until approved.</small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Submit Admin Registration</button>
                        </div>
                    </form>

                    <hr>
                    <div class="text-center">
                        <a href="{{ route('admin.login') }}">Already have an account? Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ Auto-hide success message --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const successAlert = document.getElementById("success-alert");
        if(successAlert){
            setTimeout(() => {
                successAlert.classList.remove("show");
                successAlert.classList.add("fade");
            }, 5000);
        }
    });
</script>

{{-- ✅ Camera JS --}}
<script>
    const openCameraBtn = document.getElementById('openCameraBtn');
    const video = document.getElementById('cameraStream');
    const canvas = document.getElementById('snapshotCanvas');
    const selfieInput = document.getElementById('selfieInput');
    const preview = document.getElementById('selfiePreview');
    let stream;

    openCameraBtn.addEventListener('click', async () => {
        if (openCameraBtn.textContent === "Capture Photo") {
            capturePhoto();
            return;
        }

        try {
            stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false });
            video.srcObject = stream;
            video.style.display = 'block';
            openCameraBtn.textContent = "Capture Photo";
            openCameraBtn.classList.remove('btn-success');
            openCameraBtn.classList.add('btn-primary');
        } catch (error) {
            alert('Unable to access camera. Please allow camera permission or use a compatible device.');
            console.error(error);
        }
    });

    function capturePhoto() {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const context = canvas.getContext('2d');
        context.drawImage(video, 0, 0, canvas.width, canvas.height);

        const imageData = canvas.toDataURL('image/png');
        preview.src = imageData;
        preview.style.display = 'block';
        selfieInput.value = imageData;

        if (stream) {
            stream.getTracks().forEach(track => track.stop());
        }
        video.style.display = 'none';

        openCameraBtn.textContent = "Retake Photo";
        openCameraBtn.classList.remove('btn-primary');
        openCameraBtn.classList.add('btn-success');
        openCameraBtn.onclick = () => location.reload();
    }
</script>
@endsection
