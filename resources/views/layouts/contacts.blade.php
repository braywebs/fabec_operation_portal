@extends('layouts.master')

@section('title', 'Contact FABEC')

@section('content')
<div class="container py-5">
    <div class="row g-4 animate-fade-in">
        <div class="col-lg-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
            </nav>
            
            <h1 class="display-4 fw-bold mb-3" style="color: var(--primary-blue);">
                <i class="fas fa-envelope me-3" style="color: var(--accent-gold);"></i>
                Get in Touch
            </h1>
            <p class="lead text-muted">We're here to help with any questions about our operations and support services.</p>
            
            <div class="mt-5">
                <div class="d-flex align-items-start mb-4">
                    <div class="icon-circle bg-primary bg-opacity-10 me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="fas fa-map-marker-alt text-primary"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Visit Us</h6>
                        <p class="text-muted mb-0">Brussels, 1000, Belgium</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="icon-circle bg-success bg-opacity-10 me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="fas fa-phone text-success"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Call Us</h6>
                        <p class="text-muted mb-0">+32 2 206 2012 (Mon-Fri 09:00-17:00 CET)</p>
                        <p class="text-danger fw-bold mb-0">+32 2 206 2030 (24/7 Emergency)</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start mb-4">
                    <div class="icon-circle bg-info bg-opacity-10 me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="fas fa-envelope text-info"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Email Us</h6>
                        <p class="text-muted mb-0">
                            <a href="mailto:contact@fabec.eu" class="text-decoration-none">contact@fabec.eu</a>
                        </p>
                    </div>
                </div>
                
                <div class="d-flex align-items-start">
                    <div class="icon-circle bg-warning bg-opacity-10 me-3" style="width: 50px; height: 50px; flex-shrink: 0;">
                        <i class="fas fa-clock text-warning"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Working Hours</h6>
                        <p class="text-muted mb-0">Monday - Friday: 09:00 - 17:00 CET</p>
                        <p class="text-muted mb-0">Emergency Support: 24/7</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <h4 class="fw-bold mb-4" style="color: var(--primary-blue);">
                        <i class="fas fa-paper-plane me-2" style="color: var(--accent-gold);"></i>
                        Send a Message
                    </h4>
                    
                    <form action="#" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Full Name *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Address *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label fw-semibold">Subject *</label>
                            <input type="text" class="form-control" id="subject" name="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label fw-semibold">Message *</label>
                            <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection