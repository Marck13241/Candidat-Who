@extends('layouts.user')
@section('title', 'Welcome to Candidat.Who?')

@section('content')
<div class="container">
    <!-- Welcome Section -->
    <div class="welcome-section text-center">
        <h1 class="display-6 display-md-5 fw-bold">Welcome, {{ auth('web')->user()->name ?? 'User' }}!</h1>
        <p class="lead">Explore your barangay's leaders and share your feedback</p>
    </div>

    <!-- Search Bar -->
    <div class="row justify-content-center mb-5 search-section">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('search') }}" method="GET">
                        <div class="input-group input-group-lg">
                            <input type="text"
                                   name="query"
                                   class="form-control"
                                   placeholder="Search for officials, candidates, or leaders..."
                                   value="{{ request('query') }}"
                                   required>
                            <button type="submit" class="btn btn-primary" style="background-color: #14b8a6; border-color: #14b8a6;">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16" class="text-white">
                                  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="text-center mt-2">
                            <small>Search by name, position, or location</small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Main Categories -->
    <div class="row g-3 g-md-4 justify-content-center categories-section">
        <div class="col-12 col-sm-6 col-md-6 col-lg-3">
            <div class="dashboard-card h-100 text-center rounded-0">
                <div class="card-body">
                    <i class="fas fa-user-tie fa-2x mb-3" style="color: #14b8a6;"></i>
                    <h5 class="card-title">Barangay Officials</h5>
                    <p class="card-text">Current elected leaders</p>
                    <a href="{{ route('brgyofficials.index') }}" class="btn btn-outline-primary w-100">View Officials</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="dashboard-card h-100 text-center rounded-0">
                <div class="card-body">
                    <i class="fas fa-user-plus fa-2x mb-3" style="color: #14b8a6;"></i>
                    <h5 class="card-title">Running Candidates</h5>
                    <p class="card-text">People running for office</p>
                    <a href="{{ route('runningofficials.index') }}" class="btn btn-outline-primary w-100">View Candidates</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="dashboard-card h-100 text-center rounded-0">
                <div class="card-body">
                    <i class="fas fa-users-cog fa-2x mb-3" style="color: #14b8a6;"></i>
                    <h5 class="card-title">Current SK</h5>
                    <p class="card-text">Youth leaders</p>
                    <a href="{{ route('currentsk.index') }}" class="btn btn-outline-primary w-100">View SK Leaders</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="dashboard-card h-100 text-center rounded-0">
                <div class="card-body">
                    <i class="fas fa-user-friends fa-2x mb-3" style="color: #14b8a6;"></i>
                    <h5 class="card-title">Running SK</h5>
                    <p class="card-text">Youth candidates</p>
                    <a href="{{ route('runningsk.index') }}" class="btn btn-outline-primary w-100">View SK Candidates</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Projects Section -->
    @if($recentProjects->count() > 0)
    <div class="row justify-content-center mt-5 recent-projects-section">
        <div class="col-12">
            <h3 class="text-center mb-4">Recent Community Projects</h3>
        </div>
        <div class="col-12">
            <div class="swiper projects-carousel">
                <div class="swiper-wrapper">
                    @foreach($recentProjects as $project)
                    <div class="swiper-slide">
                        <div class="card h-100 project-card mx-auto" style="max-width: 350px;">
                            @if($project->images && count($project->images) > 0)
                                @if(count($project->images) <= 4)
                                    <div class="row g-1">
                                        @foreach($project->images as $image)
                                            <div class="col-{{ 12 / count($project->images) }}">
                                                <img src="{{ asset('storage/' . $image['path']) }}" class="img-fluid" alt="Project Image" style="height: 200px; object-fit: cover;">
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="swiper project-images-carousel">
                                        <div class="swiper-wrapper">
                                            @foreach($project->images as $image)
                                                <div class="swiper-slide">
                                                    <img src="{{ asset('storage/' . $image['path']) }}" class="img-fluid" alt="Project Image" style="height: 200px; object-fit: cover;">
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="swiper-pagination"></div>
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                @endif
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $project->title }}</h5>
                                <p class="card-text text-muted">By {{ $project->candidate->full_name ?? 'Unknown' }}</p>
                                <button class="mt-2 btn btn-{{ $project->status == 'current' ? 'success' : ($project->status == 'upcoming' ? 'warning' : 'secondary') }} btn-sm" style="background-color: #14b8a6;" disabled>{{ ucfirst($project->status) }}</button>
                                <a href="{{ route('user.projects.show', $project) }}" class="btn btn-outline-primary btn-sm mt-2">View Details</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </div>
    @endif

    <!-- Feedback and Projects Section -->
    <div class="row justify-content-center mt-5 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card h-100 text-center rounded-0">
                <div class="card-body">
                    <i class="fas fa-comments fa-2x mb-3" style="color: #14b8a6;"></i>
                    <h5 class="card-title">Share Feedback</h5>
                    <p class="card-text">Help improve our platform</p>
                    <a href="{{ route('feedback.create') }}" class="btn btn-outline-primary w-100">Give Feedback</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="dashboard-card h-100 text-center rounded-0">
                <div class="card-body">
                    <i class="fas fa-folder fa-2x mb-3" style="color: #14b8a6;"></i>
                    <h5 class="card-title">Projects</h5>
                    <p class="card-text">Manage your community projects</p>
                    <a href="{{ route('user.projects.index') }}" class="btn btn-outline-primary w-100">View Projects</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Community Stats -->
    <div class="row mt-5 justify-content-center stats-section">
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title mb-3">Community Overview</h5>
                    <div class="row">
                        <div class="col-6">
                            <div class="h3 mb-1">{{ \App\Models\Official::count() + \App\Models\RunningOfficial::count() + \App\Models\CurrentSk::count() + \App\Models\RunningSk::count() }}</div>
                            <small>Total Leaders</small>
                        </div>
                        <div class="col-6">
                            <div class="h3 mb-1">{{ \App\Models\Feedback::count() }}</div>
                            <small>Community Feedback</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple Footer Link -->
    <div class="text-center mt-5">
        <p class="text-muted">
            Want to learn more about our platform?
            <a href="{{ route('objectives.show') }}" class="text-decoration-none">Learn More</a>
        </p>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Projects Carousel
    const projectsCarousel = new Swiper('.projects-carousel', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            576: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
            992: {
                slidesPerView: 4,
                spaceBetween: 30,
            }
        },
        effect: 'slide',
        speed: 600,
    });

    // Initialize Project Images Carousel for projects with more than 4 images
    const projectImageCarousels = document.querySelectorAll('.project-images-carousel');
    projectImageCarousels.forEach(function(carousel) {
        new Swiper(carousel, {
            slidesPerView: 1,
            spaceBetween: 10,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            effect: 'slide',
            speed: 600,
        });
    });
});
</script>
@endpush
@endsection
