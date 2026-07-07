<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FABEC Operations Support')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0a1e3c;
            --secondary-blue: #1a3a6e;
            --accent-gold: #d4a843;
            --light-gray: #f8f9fa;
            --dark-gray: #2d3748;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--light-gray);
            color: var(--dark-gray);
            padding-top: 76px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background: var(--primary-blue) !important;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }
        
        .navbar-brand span {
            color: var(--accent-gold);
        }
        
        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1.25rem !important;
            border-radius: 8px;
        }
        
        .nav-link:hover {
            color: var(--accent-gold) !important;
            background: rgba(255,255,255,0.05);
        }
        
        .nav-link.active {
            color: var(--accent-gold) !important;
            background: rgba(212, 168, 67, 0.15);
        }
        
        .footer {
            background: var(--primary-blue);
            color: rgba(255,255,255,0.8);
            padding: 3rem 0 2rem;
            margin-top: auto;
        }
        
        .footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer a:hover {
            color: var(--accent-gold);
        }
        
        .footer h5 {
            color: white;
            font-weight: 600;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        .transition-all {
            transition: all 0.3s ease;
        }
        
        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
        }
        
        .card {
            transition: all 0.3s ease;
        }
        
        .btn-gold {
            background: var(--accent-gold);
            color: var(--primary-blue);
            font-weight: 600;
            border: none;
            padding: 0.75rem 2rem;
            transition: all 0.3s ease;
        }
        
        .btn-gold:hover {
            background: #c49a3a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 168, 67, 0.3);
            color: var(--primary-blue);
        }
        
        .btn-outline-gold {
            border: 2px solid var(--accent-gold);
            color: var(--accent-gold);
            font-weight: 600;
            padding: 0.75rem 2rem;
            transition: all 0.3s ease;
        }
        
        .btn-outline-gold:hover {
            background: var(--accent-gold);
            color: var(--primary-blue);
            transform: translateY(-2px);
        }
        
        .breadcrumb-item a {
            color: var(--secondary-blue);
            text-decoration: none;
        }
        
        .breadcrumb-item a:hover {
            color: var(--accent-gold);
        }
        
        .breadcrumb-item.active {
            color: var(--dark-gray);
        }
        
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 0.2rem rgba(212, 168, 67, 0.25);
        }
        
        .form-control-lg {
            padding: 0.875rem 1.25rem;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .badge-custom {
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .emergency-card {
            background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
            color: white;
        }
        
        .emergency-card .btn {
            background: white;
            color: #dc3545;
            font-weight: 700;
        }
        
        .emergency-card .btn:hover {
            transform: scale(1.05);
        }
        
        .icon-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        
        @media (max-width: 768px) {
            .display-4 {
                font-size: 2.25rem;
            }
            
            .card-body {
                padding: 1.5rem !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-route me-2"></i>FABEC<span>Support</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('fabec.operations') ? 'active' : '' }}" 
                           href="{{ route('fabec.operations') }}">
                            <i class="fas fa-cogs me-1"></i>Operations
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('fabec.contact') ? 'active' : '' }}" 
                           href="{{ route('fabec.contact') }}">
                            <i class="fas fa-envelope me-1"></i>Contact
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="mb-3"><i class="fas fa-route me-2"></i>FABEC Support</h5>
                    <p style="opacity: 0.8;">Comprehensive operations support for Europe's most complex airspace block.</p>
                    <div class="mt-3">
                        <a href="#" class="me-3"><i class="fab fa-linkedin fa-lg"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#"><i class="fab fa-youtube fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('fabec.operations') }}"><i class="fas fa-chevron-right me-2" style="color: var(--accent-gold);"></i>Operations Support</a></li>
                        <li class="mb-2"><a href="{{ route('fabec.contact') }}"><i class="fas fa-chevron-right me-2" style="color: var(--accent-gold);"></i>Contact Us</a></li>
                        <li class="mb-2"><a href="#"><i class="fas fa-chevron-right me-2" style="color: var(--accent-gold);"></i>Emergency Support</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="mb-3">Contact Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-phone me-2" style="color: var(--accent-gold);"></i>+32 2 206 2012</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2" style="color: var(--accent-gold);"></i>contact@fabec.eu</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2" style="color: var(--accent-gold);"></i>Brussels, 1000, Belgium</li>
                    </ul>
                </div>
            </div>
            <hr class="border-light opacity-25 my-4">
            <div class="text-center">
                <small>&copy; {{ date('Y') }} FABEC Operations Support. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>