@extends('layouts.guest')

@section('title', 'Candidat.Who? - Home')

@section('content')

<style>
    .recent-updates article {
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .recent-updates .post-img {
        height: 200px;
        overflow: hidden;
        border-radius: 8px 8px 0 0;
    }
    .recent-updates .post-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .recent-updates .title {
        margin: 15px 0 10px;
        font-size: 1.1rem;
        line-height: 1.4;
    }
    .recent-updates .title a {
        color: #333;
        text-decoration: none;
    }
    .recent-updates .title a:hover {
        color: #007bff;
    }
    .recent-updates .post-meta {
        margin-top: auto;
        padding-top: 10px;
    }
    .recent-updates .d-flex.align-items-center {
        align-items: center;
        gap: 10px;
    }
    .recent-updates .flex-shrink-0 {
        flex-shrink: 0;
        margin-right: 10px;
    }
    .recent-updates .post-author, .recent-updates .post-date {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
    }

    /* Custom modal styling to match website design */
    #feedbackModal .modal-content {
        background-color: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        padding: 2rem;
    }

    #feedbackModal .modal-header {
        border-bottom: none;
        padding-bottom: 0;
    }

    #feedbackModal .modal-body {
        padding: 1rem 0;
    }

    #feedbackModal .modal-footer {
        border-top: none;
        padding-top: 0;
        justify-content: center;
    }

    #feedbackModal h4 {
        color: #009961;
        font-weight: 600;
        font-size: 1.5rem;
    }

    #feedbackModal p {
        color: #444444;
        font-size: 1rem;
    }

     /* Custom cyan button */
    .btn-cyan {
        background: #00bcd4; /* Cyan color */
        color: white;
        border: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-cyan:hover {
        background: #00acc1; /* Slightly darker cyan on hover */
        transform: scale(1.05);
    }

    /* Officials Carousel Styles */
    .officials-carousel {
        position: relative;
        overflow: hidden;
        width: 100%;
    }

    .officials-track {
        display: flex;
        transition: transform 0.3s ease;
        width: max-content;
    }

    .official-slide {
        flex: 0 0 400px;
        margin-right: 20px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 20px;
        padding: 15px;
    }

    .official-slide:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    .official-photo {
        width: 100px;
        height: 140px;
        border-radius: 8px;
        object-fit: cover;
        border: 4px solid #ddd;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        transition: all 0.3s ease;
    }

    .official-photo.expanded {
        width: 120px;
        height: 120px;
        border-radius: 8px;
    }

    .official-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .official-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 10px;
        border-radius: 8px;
        text-align: center;
    }

    .official-name {
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 5px;
    }

    .official-position {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .official-details {
        flex: 1;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        display: none;
        max-height: 200px;
        overflow-y: auto;
    }

    .official-details.show {
        display: block;
    }

    .view-details-btn {
        background: #007bff;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        align-self: flex-start;
    }

    .view-details-btn:hover {
        background: #0056b3;
        transform: scale(1.05);
    }

    .detail-item {
        margin-bottom: 12px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .detail-label {
        font-weight: 600;
        color: #333;
        min-width: 80px;
        font-size: 0.9rem;
    }

    .detail-value {
        color: #666;
        font-size: 0.9rem;
        flex: 1;
    }

    .carousel-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255,255,255,0.9);
        border: none;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        z-index: 10;
    }

    .carousel-nav:hover {
        background: white;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        transform: translateY(-50%) scale(1.1);
    }

    .carousel-nav.prev {
        left: -22px;
    }

    .carousel-nav.next {
        right: -22px;
    }

    .carousel-nav i {
        font-size: 1.2rem;
        color: #333;
    }

    .carousel-container {
        position: relative;
        padding: 0 40px;
    }

    .no-officials {
        text-align: center;
        padding: 40px 20px;
        color: #666;
    }

    .no-officials i {
        font-size: 4rem;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .official-slide {
            flex: 0 0 280px;
            margin-right: 15px;
        }

        .carousel-nav.prev {
            left: -15px;
        }

        .carousel-nav.next {
            right: -15px;
        }

        .carousel-container {
            padding: 0 30px;
        }
    }

</style>

<header id="header" class="header d-flex align-items-center fixed-top">
  <div class="container position-relative d-flex align-items-center justify-content-between">
    <a href="{{ url('/') }}" class="logo d-flex align-items-center me-auto me-xl-0">
      <div id="img">
        <img src="{{ asset('assets/logo.png') }}" alt="Candidat.Who? Logo" style="width: 50px; height: 50px; object-fit: contain;">
      </div>
      <h1 class="sitename">Candidat.Who?</h1>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="#hero" class="active">Home</a></li>
        <li><a href="#officials">Officials</a></li>
        <li><a href="#running">Running Officials</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#binloc">Updates</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>
  </div>
</header>

<!-- Feedback Success Modal -->
<div id="feedbackModal" class="modal fade" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <h4 class="mb-3">✅ Review Sent!</h4>
        <p id="feedbackModalMessage" class="mb-4">Thank you for your feedback.</p>
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<main class="main">

  <!-- Hero Section -->
  <section id="hero" class="hero section dark-background">
      <img src="{{ asset('assets/img/binloc.png') }}" alt="" data-aos="fade-in">
      <div class="container d-flex flex-column align-items-center text-center">
        <h2 data-aos="fade-up" data-aos-delay="100">Welcome to Candidat.Who?</h2>
        <p data-aos="fade-up" data-aos-delay="200">Your comprehensive platform for managing and tracking election candidates and officials for Barangay Bonuan Binloc</p>
      </div>
  </section>

    <!-- Current Officials -->
  <section id="officials" class="officials section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Current Officials</h2>
        <p>Meet the current elected leaders of Barangay Bonuan Binloc</p>
      </div>
      <div class="container">
        <div class="row gy-5">
          <!-- Current Barangay Captain -->
          <div class="col-12" data-aos="fade-up" data-aos-delay="100">
            <h4 class="text-center mb-4">
              <i class="bi bi-person-badge me-2 text-primary"></i>Current Barangay Captain
            </h4>

            @php
              // Ensure $captains exists before filtering
              $captains = isset($captains) ? $captains->where('position', 'Barangay Captain') : collect();
            @endphp

            @if($captains->count() > 0)
              <div class="row justify-content-center mb-4">
                @foreach($captains as $official)
                  <div class="col-md-6 col-lg-4">
                    <div class="card h-100 text-center border-0 shadow-lg">
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                          @if($official->photo)
                            <img src="{{ asset('storage/'.$official->photo) }}" class="rounded-md" style="width: 80px; height: 80px; object-fit: cover;">
                          @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                              <i class="bi bi-person-fill text-light" style="font-size: 2rem;"></i>
                            </div>
                          @endif
                        </div>
                        <h5 class="card-title" style="color: #14b8a6;">
                          {{ $official->fname }} {{ $official->middle_initial ? $official->middle_initial . ' ' : '' }}{{ $official->lname }}
                        </h5>
                        <p class="text-muted">{{ $official->position }}</p>

                        @if($official->description)
                          <div class="mt-2">
                            <h6 class="text-muted small mb-1">Description</h6>
                            <p class="small text-dark">{{ $official->description }}</p>
                          </div>
                        @endif

                        <a href="{{ route('brgyofficials.show', $official->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Details</a>
                      </div>
                    </div>
                  </div>
                @endforeach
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
          </div>

          <!-- Current Barangay Kagawads -->
          <div class="col-12" data-aos="fade-up" data-aos-delay="200">
            <h4 class="text-center mb-4">
              <i class="bi bi-person-badge me-2 text-primary"></i>Current Barangay Kagawads
            </h4>

            @php
              // Prevent error if $kagawads is not defined
              $kagawads = isset($kagawads) ? $kagawads->where('position', 'Barangay Kagawad') : collect();
            @endphp

            @if($kagawads->count() > 0)
              <div class="row g-3 justify-content-center">
                @foreach($kagawads as $official)
                  <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card h-100 text-center border-0 shadow">
                      <div class="card-body">
                        @if($official->photo)
                          <img src="{{ asset('storage/'.$official->photo) }}" class="rounded-md mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                          <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-fill text-light" style="font-size: 1.5rem;"></i>
                          </div>
                        @endif

                        <h6 class="card-title" style="color: #14b8a6;">
                          {{ $official->fname }} {{ $official->middle_initial ? $official->middle_initial . ' ' : '' }}{{ $official->lname }}
                        </h6>
                        <p class="text-muted small mb-2">{{ $official->position }}</p>

                        @if($official->description)
                          <p class="small text-dark">{{ $official->description }}</p>
                        @endif

                        <a href="{{ route('brgyofficials.show', $official->id) }}" class="btn w-100 btn-sm" style="background-color: #14b8a6; color: white;">View Details</a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <div class="col-12">
                <div class="card text-center border-0">
                  <div class="card-body py-5">
                    <h5 class="text-muted">No Barangay Kagawads Available</h5>
                    <p class="text-muted">Check back later for updates.</p>
                  </div>
                </div>
              </div>
            @endif
          </div>

          <!-- Current SK Chairperson -->
          <div class="col-12" data-aos="fade-up" data-aos-delay="300">
            <h4 class="text-center mb-4">
              <i class="bi bi-person-badge me-2 text-success"></i>Current SK Chairperson
            </h4>
            @php
            $skChairpersons = isset($skChairpersons) ? $skChairpersons : collect();
            @endphp
            @if($skChairpersons->count() > 0)
              <div class="row justify-content-center mb-4">
                @foreach($skChairpersons as $sk)
                  <div class="col-md-6 col-lg-4">
                    <div class="card h-100 text-center border-0 shadow-lg">
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                          @if($sk->photo)
                            <img src="{{ asset('storage/'.$sk->photo) }}" class="rounded-md" style="width: 80px; height: 80px; object-fit: cover;">
                          @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                              <i class="bi bi-person-fill text-light" style="font-size: 2rem;"></i>
                            </div>
                          @endif
                        </div>
                        <h5 class="card-title" style="color: #14b8a6;">
                          {{ $sk->fname }} {{ $sk->middle_initial ? $sk->middle_initial . ' ' : '' }}{{ $sk->lname }}
                        </h5>
                        <p class="text-muted">{{ $sk->position }}</p>

                        @if($sk->description)
                          <div class="mt-2">
                            <h6 class="text-muted small mb-1">Description</h6>
                            <p class="small text-dark">{{ $sk->description }}</p>
                          </div>
                        @endif

                        <a href="{{ route('currentsk.show', $sk->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Details</a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <div class="col-12">
                <div class="card text-center border-0">
                  <div class="card-body py-5">
                    <h5 class="text-muted">No SK Chairperson Available</h5>
                    <p class="text-muted">Check back later for updates.</p>
                  </div>
                </div>
              </div>
            @endif
          </div>

          <!-- Current SK Kagawads -->
          <div class="col-12" data-aos="fade-up" data-aos-delay="400">
            <h4 class="text-center mb-4">
              <i class="bi bi-people-fill me-2 text-success"></i>Current SK Kagawads
            </h4>

            @php
              $skKagawads = isset($skKagawads) ? $skKagawads : collect();
            @endphp

            @if($skKagawads->count() > 0)
              <div class="row g-3 justify-content-center">
                @foreach($skKagawads as $sk)
                  <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card h-100 text-center border-0 shadow">
                      <div class="card-body">
                        @if($sk->photo)
                          <img src="{{ asset('storage/'.$sk->photo) }}" class="rounded-md mb-3 mx-auto" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                          <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-fill text-light" style="font-size: 1.5rem;"></i>
                          </div>
                        @endif
                        <h5 class="card-title" style="color: #14b8a6;">{{ $sk->fname }} {{ $sk->middle_initial ? $sk->middle_initial . ' ' : '' }}{{ $sk->lname }}</h5>
                        <p class="text-muted">{{ $sk->position }}</p>
                        @if($sk->description)
                          <div class="mt-2">
                            <h6 class="text-muted small mb-1">Description</h6>
                            <p class="small text-dark">{{ $sk->description }}</p>
                          </div>
                        @endif
                        <a href="{{ route('currentsk.show', $sk->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Details</a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <div class="col-12">
                <div class="card text-center border-0">
                  <div class="card-body py-5">
                    <h5 class="text-muted">No SK Kagawads Available</h5>
                    <p class="text-muted">Check back later for updates.</p>
                  </div>
                </div>
              </div>
            @endif
          </div>

          <!-- Running Officials -->
          <section id="running" class="officials section">
              <div class="container section-title" data-aos="fade-up">
                <h2>Running Officials</h2>
                <p>Meet the future elected leaders of Barangay Bonuan Binloc</p>
              </div>
              <div class="container">
                <div class="row gy-5">
          <!-- Running Barangay Captain -->
          <div class="col-12" data-aos="fade-up" data-aos-delay="100">
            <h4 class="text-center mb-4">
              <i class="bi bi-person-badge me-2 text-warning"></i>Running Barangay Captain
            </h4>

            @php
              $runningCaptains = isset($runningofficials)
                  ? $runningofficials->where('position', 'Barangay Captain')
                  : collect();
            @endphp

            @if($runningCaptains->count() > 0)
              <div class="row justify-content-center mb-4">
                @foreach($runningCaptains as $candidate)
                  <div class="col-md-6 col-lg-4">
                    <div class="card h-100 text-center border-0 shadow-lg">
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                          @if(!empty($candidate->photo))
                            <img src="{{ asset('storage/'.$candidate->photo) }}" class="rounded-md" style="width: 80px; height: 80px; object-fit: cover;">
                          @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                              <i class="bi bi-person-fill text-light" style="font-size: 2rem;"></i>
                            </div>
                          @endif
                        </div>
                        <h5 class="card-title" style="color: #14b8a6;">
                          {{ $candidate->fname }}
                          {{ $candidate->middle_initial ? $candidate->middle_initial . ' ' : '' }}
                          {{ $candidate->lname }}
                        </h5>
                        <p class="text-muted">{{ $candidate->position }}</p>
                        <a href="{{ route('runningofficials.show', $candidate->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Details</a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <div class="col-12">
                <div class="card text-center border-0">
                  <div class="card-body py-5">
                    <h5 class="text-muted">No Barangay Captain Candidates Available</h5>
                    <p class="text-muted">Check back later for election updates.</p>
                  </div>
                </div>
              </div>
            @endif
          </div>

          <!-- Running Barangay Kagawads -->
          <div class="col-12" data-aos="fade-up" data-aos-delay="200">
            <h4 class="text-center mb-4">
              <i class="bi bi-person-plus me-2 text-warning"></i>Running Barangay Kagawads
            </h4>

            @php
                // Safely handle if the variable is not passed
                $kagawads = isset($runningofficials)
                    ? $runningofficials->where('position', 'Barangay Kagawad')
                    : collect();
            @endphp

            @if($kagawads->count() > 0)
              <div class="row g-3 justify-content-center">
                @foreach($kagawads as $candidate)
                  <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card h-100 text-center border-0 shadow">
                      <div class="card-body">
                        @if(!empty($candidate->photo))
                          <img src="{{ asset('storage/'.$candidate->photo) }}" class="rounded-md mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                          <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-fill text-light" style="font-size: 1.5rem;"></i>
                          </div>
                        @endif
                        <h6 class="card-title" style="color: #14b8a6;">
                          {{ $candidate->fname }}
                          {{ $candidate->middle_initial ? $candidate->middle_initial . ' ' : '' }}
                          {{ $candidate->lname }}
                        </h6>
                        <p class="text-muted small">{{ $candidate->position }}</p>
                        <a href="{{ route('runningofficials.show', $candidate->id) }}" class="btn w-100" style="background-color: #14b8a6; color: white;">View Details</a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <div class="col-12">
                <div class="card text-center border-0">
                  <div class="card-body py-5">
                    <h5 class="text-muted">No Barangay Kagawad Candidates Available</h5>
                    <p class="text-muted">Check back later for election updates.</p>
                  </div>
                </div>
              </div>
            @endif
          </div>

          <!-- Running SK Chairperson -->
          <div class="col-12" data-aos="fade-up" data-aos-delay="300">
            <h4 class="text-center mb-4">
              <i class="bi bi-people me-2 text-info"></i>Running SK Chairperson
            </h4>

            @php
              // Ensure variable exists
              $runningSKOfficials = $runningSKOfficials ?? collect();
              $skChairpersons = $runningSKOfficials->where('position', 'SK Chairperson');
            @endphp

            @if($skChairpersons->count() > 0)
              <div class="row g-3 justify-content-center mb-4">
                @foreach($skChairpersons as $sk)
                  <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card h-100 text-center border-0 shadow-lg">
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 100px; height: 100px;">
                          @if(!empty($sk->photo))
                            <img src="{{ asset('storage/'.$sk->photo) }}" class="rounded-md" style="width: 80px; height: 80px; object-fit: cover;">
                          @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                              <i class="bi bi-person-fill text-light" style="font-size: 2rem;"></i>
                            </div>
                          @endif
                        </div>
                        <h5 class="card-title mb-1" style="color: #14b8a6;">
                          {{ $sk->fname ?? '' }}
                          {{ $sk->middle_initial ? $sk->middle_initial . ' ' : '' }}
                          {{ $sk->lname ?? '' }}
                        </h5>
                        <p class="text-muted mb-1">{{ $sk->position ?? '' }}</p>
                        <a href="{{ route('runningsk.show', $sk->id ?? 0) }}" class="btn w-100 mb-2" style="background-color: #14b8a6; color: white;">View Details</a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <div class="col-12">
                <div class="card text-center border-0">
                  <div class="card-body py-5">
                    <h5 class="text-muted">No SK Chairperson Candidates Available</h5>
                    <p class="text-muted">Check back later for election updates.</p>
                  </div>
                </div>
              </div>
            @endif
          </div>

          <!-- Running SK Kagawads -->
          <div class="col-12" data-aos="fade-up" data-aos-delay="400">
            <h4 class="text-center mb-4">
              <i class="bi bi-people me-2 text-info"></i>Running SK Kagawads
            </h4>

            @php
              $runningSKOfficials = $runningSKOfficials ?? collect();
              $skKagawads = $runningSKOfficials->where('position', 'SK Kagawad');
            @endphp

            @if($skKagawads->count() > 0)
              <div class="row g-3 justify-content-center">
                @foreach($skKagawads as $sk)
                  <div class="col-md-6 col-lg-4 mb-3">
                    <div class="card h-100 text-center border-0 shadow">
                      <div class="card-body">
                        <div class="mb-3">
                          @if(!empty($sk->photo))
                            <img src="{{ asset('storage/'.$sk->photo) }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                          @else
                            <div class="bg-secondary rounded-md d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px;">
                              <i class="bi bi-person-fill text-light" style="font-size: 1.5rem;"></i>
                            </div>
                          @endif
                        </div>
                        <h6 class="card-title mb-1" style="color: #14b8a6;">
                          {{ $sk->fname ?? '' }}
                          {{ $sk->middle_initial ? $sk->middle_initial . ' ' : '' }}
                          {{ $sk->lname ?? '' }}
                        </h6>
                        <p class="text-muted small mb-1">{{ $sk->position ?? '' }}</p>
                        <a href="{{ route('runningsk.show', $sk->id ?? 0) }}" class="btn w-100 mb-2" style="background-color: #14b8a6; color: white;">View Details</a>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @else
              <div class="col-12">
                <div class="card text-center border-0">
                  <div class="card-body py-5">
                    <h5 class="text-muted">No SK Kagawad Candidates Available</h5>
                    <p class="text-muted">Check back later for election updates.</p>
                  </div>
                </div>
              </div>
            @endif
          </div>

    <!-- Features Section -->
  <section id="features" class="features section">
      <div class="container">
        <div class="row gy-4">
          <div class="features-image col-lg-6 order-lg-2" data-aos="fade-up" data-aos-delay="100"><img src="{{ asset('assets/img/features-bg.jpg') }}" alt=""></div>
          <div class="col-lg-6 order-lg-1">
            <div class="features-item d-flex ps-0 ps-lg-3 pt-4 pt-lg-0" data-aos="fade-up" data-aos-delay="200">
              <div>
                <h4>Candidate Management</h4>
                <p>Track and manage all running candidates with detailed profiles and objectives.</p>
              </div>
            </div>
            <div class="features-item d-flex mt-5 ps-0 ps-lg-3" data-aos="fade-up" data-aos-delay="300">
              <div>
                 <h4>Official Records</h4>
                 <p>Access comprehensive records of current and past barangay officials.</p>
              </div>
            </div>
            <div class="features-item d-flex mt-5 ps-0 ps-lg-3" data-aos="fade-up" data-aos-delay="500">
              <div>
               <h4>SK Monitoring</h4>
                <p>Monitor Sangguniang Kabataan activities and member information.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
  </section>

  <!-- Feedback Statistics Section -->
  <section id="feedback-stats" class="feedback-stats section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Feedback Statistics</h2>
        <p>What our users are saying about Candidat.Who?</p>
      </div>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
            @if($feedbackStats['total_feedbacks'] > 0)
              <div class="stats-card text-center p-4 bg-light rounded">
                <h3 class="mb-3">Overall Feedback</h3>
                <div class="row">
                  <div class="col-md-4">
                    <div class="stat-item">
                      <h4 class="text-primary">{{ $feedbackStats['total_feedbacks'] }}</h4>
                      <p>Total Feedbacks</p>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="stat-item">
                      <h4 class="text-success">{{ $feedbackStats['average_rating'] }}/5</h4>
                      <p>Average Rating</p>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="stat-item">
                      <div class="rating-stars">
                        @for($i = 1; $i <= 5; $i++)
                          <i class="bi bi-star{{ $i <= round($feedbackStats['average_rating']) ? '-fill' : '' }} text-warning"></i>
                        @endfor
                      </div>
                      <p>Stars</p>
                    </div>
                  </div>
                </div>
                <div class="rating-distribution mt-4">
                  <h5>Rating Distribution</h5>
                  @foreach([5,4,3,2,1] as $rating)
                    <div class="d-flex align-items-center mb-2">
                      <span class="me-2">{{ $rating }} <i class="bi bi-star-fill text-warning"></i></span>
                      <div class="progress flex-grow-1" style="height: 10px;">
                        <div class="progress-bar bg-primary" style="width: {{ $feedbackStats['total_feedbacks'] > 0 ? ($feedbackStats['rating_distribution'][$rating] / $feedbackStats['total_feedbacks']) * 100 : 0 }}%"></div>
                      </div>
                      <span class="ms-2">{{ $feedbackStats['rating_distribution'][$rating] }}</span>
                    </div>
                  @endforeach
                </div>
              </div>
            @else
              <div class="no-feedback text-center p-4 bg-light rounded">
                <h4>No feedback yet.</h4>
                <p>No feedback available.</p>
              </div>
            @endif
          </div>
        </div>
      </div>
  </section>

  <!-- Recent Updates Section -->
  <section id="binloc" class="recent-updates section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Recent Updates</h2>
        <p>Stay informed with the latest election news and official announcements for Barangay Bonuan Binloc</p>
      </div>
      <div class="container">
        <div class="row gy-4">
          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <article>
              <div class="post-img">
                <img src="{{ asset('assets/img/features-bg.jpg') }}" alt="" class="img-fluid">
              </div>
              <p class="post-category">Election News</p>
              <h2 class="title">
                <a href="{{ route('brgyofficials.index') }}">Explore Current Barangay Officials</a>
              </h2>
              <div class="d-flex align-items-center">
                <i class="bi bi-person-check flex-shrink-0" style="font-size: 2rem; color: #14b8a6;"></i>
                <div class="post-meta">
                  <p class="post-author">Barangay Admin</p>
                  <p class="post-date"><time datetime="2025-09-15">Sep 15, 2025</time></p>
                </div>
              </div>
            </article>
          </div>

          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <article>
              <div class="post-img">
                <img src="{{ asset('assets/img/services.jpg') }}" alt="" class="img-fluid">
              </div>
              <p class="post-category">Candidates</p>
              <h2 class="title">
                <a href="{{ route('runningofficials.index') }}">View Running Officials for Election</a>
              </h2>
              <div class="d-flex align-items-center">
                <i class="bi bi-people flex-shrink-0" style="font-size: 2rem; color: #14b8a6;"></i>
                <div class="post-meta">
                  <p class="post-author">Election Committee</p>
                  <p class="post-date"><time datetime="2025-09-15">Sep 15, 2025</time></p>
                </div>
              </div>
            </article>
          </div>

          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <article>
              <div class="post-img">
                <img src="{{ asset('assets/img/hero-bg.jpg') }}" alt="" class="img-fluid">
              </div>
              <p class="post-category">Youth Leadership</p>
              <h2 class="title">
                <a href="{{ route('currentsk.index') }}">Sangguniang Kabataan Updates</a>
              </h2>
              <div class="d-flex align-items-center">
                <i class="bi bi-person-badge flex-shrink-0" style="font-size: 2rem; color: #14b8a6;"></i>
                <div class="post-meta">
                  <p class="post-author">SK Council</p>
                  <p class="post-date"><time datetime="2025-09-15">Sep 15, 2025</time></p>
                </div>
              </div>
            </article>
          </div>
        </div>
      </div>
  </section>

    <!-- About Section -->
  <section id="about" class="about section">
      <div class="container section-title" data-aos="fade-up">
        <h2>About</h2>
      </div>
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p>
              Our system, Candidat.Who?, was developed to provide the community with a modern and transparent way of viewing and learning about the officials of the barangay and SK. It aims to give both residents and leaders a reliable platform that promotes accessibility, accountability, and trust.
            </p>
          </div>
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <p>Candidat.Who? is a modern platform designed to provide transparency and accessibility in local governance. Our mission is to connect citizens with their elected officials and candidates through comprehensive information sharing. </p>
          </div>
        </div>
      </div>
  </section>

  <!-- Contact Section -->
  <section id="contact" class="contact section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact Us</h2>
        <p>Get in touch with the Barangay Bonuan Binloc Election Committee for any inquiries about Candidat.Who?</p>
      </div>

      <div class="container" data-aos="fade" data-aos-delay="100">
        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p>Barangay Bonuan Binloc<br>Dagupan City, Pangasinan</p>
              </div>
            </div>
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p>+63 945 860 9766</p>
              </div>
            </div>
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>imane13241@gmail.com</p>
              </div>
            </div>
          </div>

          <!-- Feedback Form -->
          <div class="col-lg-8">
            <form id="feedbackForm" action="{{ route('feedback.store') }}" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              @csrf
              <div class="row gy-4">
                <div class="col-md-12">
                    <input type="email" name="contact_email" class="form-control" placeholder="Your Email" required>
                </div>
                <div class="col-md-12">
                    <input type="text" class="form-control" name="subject" placeholder="Subject" required>
                </div>
                <div class="col-md-12">
                    <textarea name="message" class="form-control" rows="6" placeholder="Your Message" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rate Us?</label>
                    <select name="rating" class="form-select" required>
                        <option value="">Select rating</option>
                        <option value="5">★★★★★ (5)</option>
                        <option value="4">★★★★☆ (4)</option>
                        <option value="3">★★★☆☆ (3)</option>
                        <option value="2">★★☆☆☆ (2)</option>
                        <option value="1">★☆☆☆☆ (1)</option>
                    </select>
                </div>
                <div class="col-md-12 text-center">
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </div>
              </div>
            </form>
          </div>

        </div>
      </div>
  </section>

</main>

<script>
// Carousel functionality
function moveCarousel(carouselId, direction) {
    const carousel = document.getElementById(carouselId);
    const track = carousel.querySelector('.officials-track');
    const slides = track.querySelectorAll('.official-slide');
    const slideWidth = slides[0].offsetWidth + 20; // 20px margin-right

    let currentTransform = track.style.transform;
    let currentTranslateX = 0;

    if (currentTransform) {
        currentTranslateX = parseInt(currentTransform.replace('translateX(', '').replace('px)', ''));
    }

    const maxTranslate = -(slides.length - 3) * slideWidth; // Show 3 slides at a time
    let newTranslateX = currentTranslateX + (direction * slideWidth);

    // Prevent going beyond bounds
    if (newTranslateX > 0) {
        newTranslateX = 0;
    } else if (newTranslateX < maxTranslate) {
        newTranslateX = maxTranslate;
    }

    track.style.transform = `translateX(${newTranslateX}px)`;
}

function toggleDetails(button) {
    const slide = button.closest('.official-slide');
    const details = slide.querySelector('.official-details');
    const photo = slide.querySelector('.official-photo');
    details.classList.toggle('show');
    button.textContent = details.classList.contains('show') ? 'Hide Details' : 'View Details';
    if (details.classList.contains('show')) {
        photo.classList.add('expanded');
    } else {
        photo.classList.remove('expanded');
    }
}

document.getElementById('feedbackForm').addEventListener('submit', function(event) {
    event.preventDefault();

    let form = this;
    let formData = new FormData(form);

    fetch(form.action, {
        method: form.method,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(res => {
        if (!res.ok) {
            return res.json().then(errData => {
                throw new Error(errData.message || 'Request failed');
            });
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            document.getElementById('feedbackModalMessage').textContent = data.message;
            let feedbackModal = new bootstrap.Modal(document.getElementById('feedbackModal'));
            feedbackModal.show();
            form.reset();
        } else {
            alert(data.message || 'An error occurred.');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Something went wrong: ' + err.message);
    });
});
</script>

@endsection
