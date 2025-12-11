@extends('layouts.guest')

@section('title', 'Welcome to the Candidat.Who?')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #c6e8d3ff !important;
        min-height: 100vh;
        color: #333;
    }

    /* Flat card with border */
    .card {
        background: #ffffff !important;
        color: #333 !important; 
        border: 1px solid #14b8a6 !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        border-radius: 12px;
    }

    /* Card header flat with border */
    .card-header {
        background: #f9f9f9 !important;
        color: #333 !important;
        border-bottom: 1px solid #14b8a6 !important;
        font-weight: 600;
    }

    /* Primary button */
    .btn-primary {
        background: #14b8a6 !important;
        border: none !important;
        color: white !important;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        transition: all 0.2s ease-in-out;
    }
    .btn-primary:hover {
        filter: brightness(1.1);
        transform: scale(1.05);
    }

    /* Back button */
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        border: 2px solid #14b8a6;
        margin-top: 50px;
        margin-left: 2%;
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

    /* Adjust SVG color */
    .btn-back svg {
        fill: currentColor;
    }

    /* Register link */
    .register-link {
        color: #14b8a6;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease-in-out;
    }
    .register-link:hover {
        text-decoration: underline;
        color: #0f766e; /* darker teal on hover */
    }
</style>

<div class="mb-3">
    <a href="{{ url('/') }}" class="btn-back">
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
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header text-center rounded-top">
                    <h4 class="mb-0">Welcome to Candidat.Who?</h4>
                </div>
                <div class="card-body p-4">
                    <p class="text-center">Welcome! Please log in to access Candidat.Who?.</p>
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('user.login.submit') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input 
                                type="email" 
                                id="email"
                                name="email" 
                                class="form-control" 
                                placeholder="Enter your email" 
                                value="{{ old('email') }}" 
                                required
                            >
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input 
                                type="password" 
                                id="password"
                                name="password" 
                                class="form-control" 
                                placeholder="Enter your password" 
                                required
                            >
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Login
                            </button>
                        </div>
                    </form>
                    <hr>
                    <div class="text-center">
                        <a href="{{ route('user.register') }}" class="register-link">
                            Don't have an account? Register here
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
