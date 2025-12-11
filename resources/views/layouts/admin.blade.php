<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>@yield('title', 'Admin Panel - Candidat.Who?')</title>
   <!-- CSRF Token for JS -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="Admin Panel for Candidat.Who? - Election Management System">
  <meta name="keywords" content="admin, election, candidates, officials, barangay">

  <!-- Favicons -->
  <link href="{{ asset('assets/img/favicon.jpg') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Chart.js for data visualization -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Main CSS File -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #14b8a6 0%, #0d9488 100%);
            --secondary-gradient: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            --text-color: #1e293b;
            --body-bg: var(--secondary-gradient);
            --header-bg: rgba(255, 255, 255, 0.98);
            --header-text: #1e293b;
            --header-link: #1e293b;
            --header-link-hover: #0d9488;
            --btn-primary-bg: var(--primary-gradient);
            --btn-primary-color: white;
            --btn-primary-shadow: 0 4px 14px rgba(20, 184, 166, 0.3);
            --btn-primary-hover-shadow: 0 6px 20px rgba(20, 184, 166, 0.4);
            --btn-outline-color: #14b8a6;
            --welcome-bg: linear-gradient(135deg, rgba(20, 184, 166, 0.1) 0%, rgba(13, 148, 136, 0.05) 100%);
            --card-bg: white;
            --card-shadow: 0 8px 25px rgba(0,0,0,0.1);
            --card-hover-shadow: 0 20px 40px rgba(20, 184, 166, 0.15);
            --icon-bg: var(--primary-gradient);
            --icon-shadow: 0 4px 15px rgba(20, 184, 166, 0.3);
            --stats-bg: linear-gradient(135deg, white 0%, #f8fafc 100%);
            --stats-shadow: 0 8px 30px rgba(0,0,0,0.08);
            --footer-bg: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            --footer-text: white;
            --font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --border-radius: 12px;
            --transition: all 0.3s ease;
            --transform-hover: translateY(-10px);
            --transform-btn-hover: translateY(-2px);
            --transform-icon-hover: scale(1.1);
        }
            /* Bootstrap Icons Styling */
        .header .navmenu .bi {
            color: var(--header-link);
            transition: var(--transition);
        }

        .header .navmenu a:hover .bi,
        .header .navmenu .dropdown-toggle:hover .bi {
            color: var(--header-link-hover);
        }

        .header .navmenu a.active .bi {
            color: var(--header-link-hover);
        }

        /* Dropdown menu icons */
        .dropdown-menu .dropdown-item .bi {
            color: var(--text-color);
            transition: var(--transition);
        }

        .dropdown-menu .dropdown-item:hover .bi {
            color: var(--header-link-hover);
        }

        /* Mobile navigation toggle icon */
        .mobile-nav-toggle.bi {
            color: var(--header-link);
            font-size: 1.5rem;
            transition: var(--transition);
        }

        .mobile-nav-toggle.bi:hover {
            color: var(--header-link-hover);
        }

        /* Scroll to top button icon */
        .scroll-top .bi {
            color: white;
            font-size: 1.2rem;
        }

        /* Profile dropdown specific styling */
        .dropdown-toggle .bi-chevron-down {
            font-size: 0.8rem;
            margin-left: 0.5rem;
        }

        /* Icon spacing consistency */
        .navmenu .bi {
            font-size: 1rem;
        }

        .dropdown-menu .bi {
            font-size: 0.9rem;
        }

        /* Navbar fixes for position and spacing */
        .header {
            min-height: 70px;
        }
        .logo h1.sitename {
            font-size: 1.3rem;
            margin-left: 0.25rem;
            font-weight: 700;
        }
        .navmenu ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            flex-wrap: wrap;
        }
        .navmenu ul li {
            margin-right: 0.5rem;
        }
        .navmenu ul li a {
            padding: 0.25rem 0.5rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            border-radius: var(--border-radius);
            transition: var(--transition);
            white-space: nowrap;
            font-size: 0.85rem;
        }
        .navmenu ul li a:hover {
            background-color: rgba(20, 184, 166, 0.1);
        }
        .header-right {
            gap: 0.5rem;
        }
        .notification-badge {
            top: -5px;
            right: -5px;
            font-size: 0.6rem;
            min-width: 18px;
            height: 18px;
            line-height: 18px;
            padding: 0 4px;
            border: 2px solid white;
            box-shadow: 0 0 0 1px rgba(220, 53, 69, 0.5);
        }

        @media (max-width: 991px) {
            .navmenu ul li {
                margin-right: 0.375rem;
            }
            .header-right {
                gap: 0.5rem;
            }
            .logo h1.sitename {
                font-size: 1.25rem;
            }
        }

        @media (max-width: 768px) {
            .navmenu ul {
                flex-wrap: nowrap;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 5px;
            }
            .navmenu ul li {
                margin-right: 0.25rem;
                flex-shrink: 0;
            }
            .navmenu ul li a {
                padding: 0.25rem 0.5rem;
                font-size: 0.9rem;
                white-space: nowrap;
            }
            .header-right {
                gap: 0.375rem;
            }
            .logo h1.sitename {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .navmenu ul li {
                margin-right: 0.125rem;
            }
            .navmenu ul li a {
                padding: 0.2rem 0.25rem;
                font-size: 0.85rem;
            }
            .header-right {
                gap: 0.25rem;
            }
            .logo h1.sitename {
                font-size: 0.9rem;
            }
            .header-right img {
                width: 25px;
                height: 25px;
            }
            .header .container {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
        }

        /* Notification Bell Styling */

        .notification-dropdown {
            width: 320px;
            max-height: 400px;
            overflow-y: auto;
        }

        .notification-item {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #f0f0f0;
            transition: background-color 0.2s ease;
        }

        .notification-item:hover {
            background-color: #f8f9fa;
        }

        .notification-item.unread {
            background-color: rgba(20, 184, 166, 0.05);
            border-left: 3px solid #14b8a6;
        }

        .notification-item .notification-title {
            font-weight: 600;
            font-size: 0.9rem;
            color: #1e293b;
            margin-bottom: 0.25rem;
        }

        .notification-item .notification-message {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 0.25rem;
        }

        .notification-item .notification-time {
            font-size: 0.7rem;
            color: #94a3b8;
        }

        .notification-item.unread .notification-title {
            font-weight: 700;
        }

        .dropdown-header h6 {
            color: #1e293b;
            font-weight: 600;
        }

        .dropdown-footer a {
            color: #14b8a6;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .dropdown-footer a:hover {
            color: #0d9488;
            text-decoration: none;
        }

        /* Header spacing improvements */
        .header-right {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-right .dropdown {
            margin-left: 0.75rem;
        }

        .header-right .dropdown:first-child {
            margin-left: 0;
        }
    </style>
        <style>
        /* Make sure the correct body class is used */
        body.admin-page {
            background: var(--body-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: var(--text-color);
            font-family: var(--font-family);
            padding-top: 90px;
        }

        /* Make main grow and push footer down */
        main.main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Header styles */
        .header {
            background-color: var(--header-bg) !important;
            backdrop-filter: blur(10px);
            color: var(--header-text) !important;
            z-index: 1030 !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            transition: none !important;
            transform: scale(1);
            backface-visibility: hidden;
        }

        /* Dropdown menu layout */
        .navmenu .dropdown {
            position: relative;
        }

        /* Show dropdown when parent has .show */
        .navmenu .dropdown.show .dropdown-menu {
            display: block; /* let Bootstrap JS handle toggling */
            opacity: 1;
            visibility: visible;
        }

        .navmenu .dropdown-menu a {
            display: block;
            padding: 10px 16px;
            color: var(--text-color);
            text-decoration: none;
            transition: color 0.3s ease, background-color 0.3s ease;
        }

        .navmenu .dropdown-menu a:hover {
            color: var(--header-link-hover);
            background-color: rgba(0, 0, 0, 0.05);
        }

        .header .sitename {
            color: var(--header-text) !important;
            font-weight: 600;
        }
        .header a {
            color: var(--header-link) !important;
        }
        .header a:hover {
            color: var(--header-link-hover) !important;
        }

        /* Gradient buttons for consistency */
        .btn-primary {
            background: var(--btn-primary-bg) !important;
            border: none !important;
            color: var(--btn-primary-color) !important;
            box-shadow: var(--btn-primary-shadow);
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: var(--transition);
        }
        .btn-primary:hover {
            filter: brightness(1.05);
            transform: var(--transform-btn-hover);
            box-shadow: var(--btn-primary-hover-shadow);
        }
        .btn-outline-primary {
            border-color: var(--btn-outline-color);
            color: var(--btn-outline-color);
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: var(--transition);
        }
        .btn-outline-primary:hover {
            background: var(--btn-primary-bg);
            color: white;
            transform: var(--transform-btn-hover);
            box-shadow: var(--btn-primary-shadow);
        }

        /* Welcome Section */
        .welcome-section {
            background: var(--welcome-bg);
            padding: 3rem 0;
            border-radius: 20px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(20, 184, 166, 0.1);
        }
        .welcome-section h1 {
            color: #0f172a;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .welcome-section .lead {
            color: #475569;
            font-size: 1.25rem;
            font-weight: 400;
        }

        /* Search Section */
        .search-section .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }
        .search-section .form-control {
            border: none;
            border-radius: var(--border-radius) 0 0 var(--border-radius);
            padding: 1rem 1.5rem;
            font-size: 1rem;
            background: #f1f5f9;
            border-right: 1px solid #e2e8f0;
        }
        .search-section .form-control:focus {
            background: white;
            box-shadow: 0 0 0 0.2rem rgba(20, 184, 166, 0.25);
        }
        .search-section .btn {
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            padding: 1rem 1.5rem;
            font-size: 1rem;
        }
        .search-section small {
            color: #64748b;
        }

        /* Categories Section */
        .categories-section {
            margin: 3rem 0;
        }
        .dashboard-card {
            border: none;
            border-radius: 20px;
            box-shadow: var(--stats-shadow);
            transition: var(--transition);
            overflow: hidden;
            background: var(--card-bg);
            height: 100%;
        }
        .dashboard-card:hover {
            transform: var(--transform-hover);
            box-shadow: var(--card-hover-shadow);
            border: 1px solid #14b8a6;
        }
        .dashboard-card .card-body {
            padding: 2rem;
            text-align: center;
        }
        .dashboard-card .icon-circle {
            background: var(--icon-bg);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--icon-shadow);
            transition: transform 0.3s ease;
        }
        .dashboard-card:hover .icon-circle {
            transform: var(--transform-icon-hover);
        }
        .dashboard-card .icon-circle i {
            color: white;
            font-size: 1.5rem;
        }
        .dashboard-card h5 {
            color: #0f172a;
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
        }
        .dashboard-card .card-text {
            color: #64748b;
            font-size: 0.9rem;
        }

        /* Stats Section */
        .stats-section {
            margin: 3rem 0;
        }
        .stats-section .card {
            border: none;
            border-radius: 20px;
            box-shadow: var(--stats-shadow);
            background: var(--stats-bg);
            overflow: hidden;
        }
        .stats-section .card-body {
            padding: 2.5rem;
            text-align: center;
        }
        .stats-section h5 {
            color: #0f172a;
            font-weight: 600;
            font-size: 1.5rem;
            margin-bottom: 2rem;
        }
        .stats-section .h3 {
            color: #14b8a6;
            font-weight: 700;
            font-size: 3rem;
            margin-bottom: 0.25rem;
        }
        .stats-section small {
            color: #64748b;
            font-size: 1rem;
        }

        /* Footer */
        .footer.dark-background {
            background: var(--footer-bg);
            color: var(--footer-text);
        }

        /* Mobile Footer Fixed */
        @media (max-width: 768px) {
            .footer {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 1030;
                margin-top: 0;
            }
            body.admin-page {
                padding-bottom: 4rem;
            }
        }
        /* Bootstrap Icons Styling */
        .header .navmenu .bi {
            color: var(--header-link);
            transition: var(--transition);
        }

        .header .navmenu a:hover .bi,
        .header .navmenu .dropdown-toggle:hover .bi {
            color: var(--header-link-hover);
        }

        .header .navmenu a.active .bi {
            color: var(--header-link-hover);
        }

        /* Dropdown menu icons */
        .dropdown-menu .dropdown-item .bi {
            color: var(--text-color);
            transition: var(--transition);
        }

        .dropdown-menu .dropdown-item:hover .bi {
            color: var(--header-link-hover);
        }

        /* Mobile navigation toggle icon */
        .mobile-nav-toggle.bi {
            color: var(--header-link);
            font-size: 1.5rem;
            transition: var(--transition);
        }

        .mobile-nav-toggle.bi:hover {
            color: var(--header-link-hover);
        }

        /* Scroll to top button icon */
        .scroll-top .bi {
            color: white;
            font-size: 1.2rem;
        }

        /* Profile dropdown specific styling */
        .dropdown-toggle .bi-chevron-down {
            font-size: 0.8rem;
            margin-left: 0.5rem;
        }

        /* Icon spacing consistency */
        .navmenu .bi {
            font-size: 1rem;
        }

        .dropdown-menu .bi {
            font-size: 0.9rem;
        }
        .mobile-nav-active {
            left: 0;
        }

        /* --------------------------------------------- */
        /* MOBILE NAVIGATION DRAWER (REQUIRED TO WORK)   */
        /* --------------------------------------------- */

        .navmenu {
            position: relative;
        }

        /* Hide menu on mobile initially */
        @media (max-width: 1200px) {
            /* FIX: Reset dropdown menu positioning in mobile drawer */
            #navmenu .dropdown-menu {
                position: static !important;
                padding-left: 20px;
                box-shadow: none !important;
                background: transparent !important;
            }

            /* When active (JS adds .mobile-active) */
            #navmenu .dropdown.mobile-active > .dropdown-menu {
                display: block !important;
                opacity: 1 !important;
                visibility: visible !important;
                height: auto !important;
            }

            #navmenu {
                position: fixed;
                top: 0;
                right: -600px;
                width: 260px;
                height: 100vh;
                background: white;
                box-shadow: 2px 0 15px rgba(0,0,0,0.1);
                padding: 80px 20px 20px;
                transition: all 0.3s ease;
                overflow-y: auto !important;
                z-index: 9999;
                display: block !important;
            }

            #navmenu.navmenu-active {
                right: 0;
            }

            #navmenu ul {
                flex-direction: column !important;
                gap: 10px;
            }

            /* Mobile close button (X) */
            .mobile-nav-toggle {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 10000;
                cursor: pointer;
            }

            /* Overlay */
            .mobile-nav-overly {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.35);
                display: none;
                z-index: 9990;
            }

            .mobile-nav-overly.active {
                display: block;
            }

            /* Ensure dropdown menus are visible when active */
            .dropdown.mobile-active .dropdown-menu {
                display: block !important;
                opacity: 1 !important;
                visibility: visible !important;
            }
        }
    </style>
</head>
<body class="admin-page">

  <header id="header" class="header d-flex align-items-center">
    <div class="container-fluid d-flex align-items-center justify-content-between">

      <a href="{{ route('admin.home') }}" class="logo d-flex align-items-center me-auto me-xl-0">
        <img src="{{ asset('assets/logo.png') }}" alt="Logo" style="height: 40px;" class="me-2">
        <h1 class="sitename">Candidat.Who?</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('admin.home') }}" class="{{ request()->routeIs('admin.home') ? 'active' : '' }}"><i class="bi bi-house me-1"></i>Home</a></li>

          <li class="dropdown">
            <a href="#">
                <span><i class="bi bi-people me-1"></i>Officials</span>
                <i class="bi bi-chevron-down toggle-dropdown"></i>
            </a>
            <ul class="dropdown-menu">
                <li><a href="{{ route('admin.brgyofficials.index') }}"><i class="bi bi-person-badge me-2"></i>Barangay Officials</a></li>
                <li><a href="{{ route('admin.runningofficials.index') }}"><i class="bi bi-person-plus me-2"></i>Running Officials</a></li>
                <li><a href="{{ route('admin.currentsk.index') }}"><i class="bi bi-people-fill me-2"></i>Current SK Officials</a></li>
                <li><a href="{{ route('admin.runningsk.index') }}"><i class="bi bi-people me-2"></i>Running SK Officials</a></li>
            </ul>
        </li>

          <li><a href="{{ route('admin.candidates.index') }}" class="{{ request()->routeIs('admin.candidates.index') ? 'active' : '' }}"><i class="bi bi-search me-1"></i>Search Candidates</a></li>
          <li><a href="{{ route('admin.feedback.index') }}" class="{{ request()->routeIs('admin.feedback.index') ? 'active' : '' }}"><i class="bi bi-chat-dots me-1"></i>Candidate Feedback</a></li>
          <li><a href="{{ route('admin.general-feedback.index') }}" class="{{ request()->routeIs('admin.general-feedback.index') ? 'active' : '' }}"><i class="bi bi-chat-square-text me-1"></i>General Feedback</a></li>
          <li><a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.index') ? 'active' : '' }}"><i class="bi bi-folder me-1"></i>Projects</a></li>

          <!-- Mobile menu items -->
          <li class="dropdown d-xl-none">
            <a href="#"><i class="bi bi-person me-1"></i>{{ auth('admin')->user()->name ?? 'Admin' }} <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="{{ route('admin.profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Edit Profile</a></li>
              <li><a href="{{ route('admin.verifications.users') }}"><i class="bi bi-person-check me-2"></i>User Verifications</a></li>
              <li><a href="{{ route('admin.verifications.admins') }}"><i class="bi bi-shield-check me-2"></i>Admin Verifications</a></li>
              @if(auth('admin')->user()->isSuperAdmin())
                <li><a href="{{ route('admin.credential-proofs.index') }}"><i class="bi bi-file-earmark-check me-2"></i>Credential Proofs</a></li>
              @endif
              <li>
                <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                  @csrf
                  <button type="submit" class="dropdown-item" style="border: none; background: none; padding: 0.25rem 1.5rem; width: 100%; text-align: left;">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                  </button>
                </form>
              </li>
            </ul>
          </li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
      <div class="mobile-nav-overly"></div>

      <!-- Right side header items with proper spacing -->
      <div class="header-right">

        <!-- Notification Dropdown -->
        <div class="dropdown position-relative">
          <a href="#" id="notificationDropdown" class="dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-bell-fill" style="font-size: 1.2rem; color: #14b8a6;"></i>
          </a>
          <span id="notificationBadge" class="notification-badge badge bg-danger" style="display: none;"></span>
          <ul class="dropdown-menu dropdown-menu-end notification-dropdown">
            <li class="dropdown-header">
              <h6 class="mb-0">Notifications</h6>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <div id="notificationList" class="px-2">
                <!-- Notifications will be loaded here via JS -->
              </div>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <a href="#" id="markAllRead" class="dropdown-footer text-center d-block">
                Mark all as read
              </a>
            </li>
          </ul>
        </div>

        <!-- Profile Dropdown -->
        <div class="dropdown">
          <a href="#" class="dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
            <img src="{{ auth('admin')->user()->profile_picture
                    ? asset('storage/' . auth('admin')->user()->profile_picture)
                    : 'data:image/svg+xml;base64,' . base64_encode('<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="15" cy="15" r="15" fill="#6c757d"/><circle cx="15" cy="12" r="5" fill="#ffffff"/><path d="M6 25c0-5.5 4.5-10 10-10s10 4.5 10 10" fill="#ffffff"/></svg>') }}"
                 alt="Profile" class="me-2 rounded-circle"
                 style="width: 30px; height: 30px; object-fit: cover;">
            <div>
              <span class="d-block fw-bold">{{ auth('admin')->user()->name ?? 'Admin' }}</span>
              <small class="text-muted">Administrator</small>
            </div>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}" style="text-align: center;">
              <i class="bi bi-person-gear me-2"></i>Edit Profile
            </a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('admin.verifications.users') }}"><i class="bi bi-person-check me-2"></i>User Verifications</a></li>
            <li><a class="dropdown-item" href="{{ route('admin.verifications.admins') }}"><i class="bi bi-shield-check me-2"></i>Admin Verifications</a></li>
            @if(auth('admin')->user()->isSuperAdmin())
                <li><a class="dropdown-item" href="{{ route('admin.credential-proofs.index') }}"><i class="bi bi-file-earmark-check me-2"></i>Credential Proofs</a></li>
            @endif

            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="dropdown-item" style="text-align: center;">
                  <i class="bi bi-box-arrow-right me-2"></i>Logout
                </button>
              </form>
            </li>
          </ul>
        </div>
      </div>

    </div>
  </header>

  <main class="main">

    {{-- Main Content --}}
    <div class="content-wrapper container-fluid my-4">
        @yield('content')
    </div>

  </main>

<footer id="footer" class="footer dark-background mt-auto py-3">
  <div class="container text-center">
    <small class="d-block fw-bold">Candidat.Who? – Admin Panel</small>
    <small class="d-block mb-1">Information Management System for Barangay Bonuan Binloc</small>
    <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-2">
      <small>&copy; {{ date('Y') }} Candidat.Who? All Rights Reserved</small>
      <small class="text-muted">|</small>
      <small>Designed by <a href="https://bootstrapmade.com/" target="_blank" class="text-decoration-none">BootstrapMade</a></small>
    </div>
  </div>
</footer>


  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>

  <!-- Notification JS -->
  <script>
document.addEventListener('DOMContentLoaded', function() {
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationBadge = document.getElementById('notificationBadge');
    const notificationList = document.getElementById('notificationList');
    const markAllRead = document.getElementById('markAllRead');

    // CSRF token
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                     document.querySelector('input[name="_token"]')?.value;

    // Fetch notifications safely
    async function loadNotifications() {
        try {
            const res = await fetch('{{ route("api.notifications.recent") }}', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            if (!res.ok) {
                console.warn('Notifications fetch failed:', res.status);
                updateNotificationList([]);
                updateNotificationBadge([]);
                return;
            }

            const data = await res.json();
            updateNotificationList(Array.isArray(data) ? data : []);
            updateNotificationBadge(Array.isArray(data) ? data : []);
        } catch (err) {
            console.warn('Notifications not loaded:', err);
            updateNotificationList([]);
            updateNotificationBadge([]);
        }
    }

    // Render notifications
    function updateNotificationList(notifications) {
        notificationList.innerHTML = '';
        if (notifications.length === 0) {
            notificationList.innerHTML = '<div class="text-center py-3"><small class="text-muted">No notifications</small></div>';
            return;
        }

        notifications.forEach(notification => {
            const item = document.createElement('div');
            item.className = `notification-item ${notification.read_at ? '' : 'unread'}`;
            item.innerHTML = `
                <div class="notification-title">${notification.title}</div>
                <div class="notification-message">${notification.message}</div>
                <div class="notification-time">${formatTime(notification.created_at)}</div>
            `;

            // Mark individual notification as read and redirect if applicable
            item.addEventListener('click', () => {
                if (!notification.read_at) markAsRead(notification.id);
                // Redirect if data has link and not to new-landing
                if (notification.data && notification.data.link && !notification.data.link.includes('/landing')) {
                    window.location.href = notification.data.link;
                }
            });

            notificationList.appendChild(item);
        });
    }

    function updateNotificationBadge(notifications) {
        const unreadCount = notifications.filter(n => !n.read_at).length;
        if (unreadCount > 0) {
            notificationBadge.textContent = unreadCount > 99 ? '99+' : unreadCount;
            notificationBadge.style.display = 'block';
        } else {
            notificationBadge.style.display = 'none';
        }
    }

    async function markAsRead(id) {
        try {
            const res = await fetch(`{{ route("api.notifications.mark-read", ":id") }}`.replace(':id', id), {
                method: 'PATCH',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            const data = await res.json();
            if (data.success) loadNotifications();
        } catch (err) {
            console.error('Error marking notification as read:', err);
        }
    }

    async function markAllAsRead() {
        try {
            const res = await fetch('{{ route("api.notifications.mark-all-read") }}', {
                method: 'PATCH',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });
            const data = await res.json();
            if (data.success) loadNotifications();
        } catch (err) {
            console.error('Error marking all notifications as read:', err);
        }
    }

    function formatTime(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diff = Math.floor((now - date) / 60000); // in minutes
        if (diff < 1) return 'Just now';
        if (diff < 60) return `${diff}m ago`;
        if (diff < 1440) return `${Math.floor(diff / 60)}h ago`;
        return `${Math.floor(diff / 1440)}d ago`;
    }

    // Event listeners
    notificationDropdown.addEventListener('click', e => {
        e.preventDefault();
        loadNotifications();
    });

    markAllRead.addEventListener('click', e => {
        e.preventDefault();
        markAllAsRead();
    });

    // Initial load & auto-refresh
    loadNotifications();
    setInterval(loadNotifications, 30000);
});
</script>

@stack('scripts')

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const navMenu = document.getElementById("navmenu");
        const toggleBtn = document.querySelector(".mobile-nav-toggle");
        const overlay = document.querySelector(".mobile-nav-overly");

        // --- Existing Code for Main Mobile Menu Toggle ---
        
        // Listener for the main menu, overlay, and icon toggle
        const handleMenuToggle = function () {
            // Your existing logic for opening/closing the main drawer
            document.body.classList.toggle('mobile-nav-active'); // From your first script
            if (navMenu) navMenu.classList.toggle("navmenu-active"); 
            if (overlay) overlay.classList.toggle("active");

            // Toggle icon between list and X
            if (toggleBtn.classList.contains("bi-list")) {
                toggleBtn.classList.remove("bi-list");
                toggleBtn.classList.add("bi-x");
            } else {
                toggleBtn.classList.remove("bi-x");
                toggleBtn.classList.add("bi-list");
            }
        };

        if (toggleBtn) {
            toggleBtn.addEventListener("click", handleMenuToggle);
        }

        if (overlay) {
            overlay.addEventListener("click", function () {
                // Close menu
                document.body.classList.remove('mobile-nav-active');
                if (navMenu) navMenu.classList.remove("navmenu-active");
                this.classList.remove("active");
                toggleBtn.classList.remove("bi-x");
                toggleBtn.classList.add("bi-list");
                
                // Close all nested dropdowns when the main menu closes
                document.querySelectorAll('.dropdown').forEach(li => {
                    li.classList.remove('mobile-active');
                    const submenu = li.querySelector('.dropdown-menu');
                    if (submenu) submenu.style.display = 'none';
                });
            });
        }
        
        // --- NEW CODE for Nested Dropdown Toggle (The Fix) ---

        // 1. Select all parent dropdown links within the navigation
        const dropdownToggles = document.querySelectorAll('.dropdown > a');

        dropdownToggles.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const parentLi = this.closest('li.dropdown');
                const submenu = parentLi.querySelector('.dropdown-menu');

                // Check if the link has a sub-menu to toggle
                if (submenu) {
                    // Prevent navigation to '#'
                    e.preventDefault();

                    // Toggle the custom class and display property
                    if (submenu.style.display === 'block') {
                        // Collapse
                        submenu.style.display = 'none';
                        submenu.style.opacity = '0';
                        submenu.style.visibility = 'hidden';
                        parentLi.classList.remove('mobile-active');
                    } else {
                        // Expand - Close other menus first
                        document.querySelectorAll('.dropdown.mobile-active').forEach(openLi => {
                            if (openLi !== parentLi) {
                                openLi.classList.remove('mobile-active');
                                const openSubmenu = openLi.querySelector('.dropdown-menu');
                                if (openSubmenu) {
                                    openSubmenu.style.display = 'none';
                                    openSubmenu.style.opacity = '0';
                                    openSubmenu.style.visibility = 'hidden';
                                }
                            }
                        });

                        // Open the current menu
                        submenu.style.display = 'block';
                        submenu.style.opacity = '1';
                        submenu.style.visibility = 'visible';
                        parentLi.classList.add('mobile-active');
                    }
                }
            });
        });

        // Close dropdown when a link is clicked
        document.querySelectorAll('.dropdown-menu a').forEach(link => {
            link.addEventListener('click', function() {
                const parentLi = this.closest('li.dropdown');
                const submenu = parentLi.querySelector('.dropdown-menu');
                if (submenu) {
                    submenu.style.display = 'none';
                    parentLi.classList.remove('mobile-active');
                }
                // Also close the main menu on mobile
                if (window.innerWidth <= 1200) {
                    document.body.classList.remove('mobile-nav-active');
                    document.getElementById('navmenu').classList.remove('navmenu-active');
                    document.querySelector('.mobile-nav-overly').classList.remove('active');
                    const toggleBtn = document.querySelector('.mobile-nav-toggle');
                    if (toggleBtn) {
                        toggleBtn.classList.remove('bi-x');
                        toggleBtn.classList.add('bi-list');
                    }
                }
            });
        });



    });
</script>
</body>
</html>
