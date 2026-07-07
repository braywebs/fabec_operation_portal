@extends('layouts.app')

@section('content')
<style>
    
.ops-support-wrapper {
    padding: 1.5rem 0;
    position: relative;
    z-index: 5;
}

.ops-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

/* ===== HERO SECTION ===== */
.ops-hero {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2rem;
    margin-bottom: 3rem;
    align-items: start;
}

.ops-hero-content {
    background: rgba(20, 30, 55, 0.5);
    backdrop-filter: blur(12px);
    border-radius: 24px;
    padding: 2.5rem;
    border: 1px solid rgba(56, 189, 248, 0.15);
}

.ops-breadcrumb {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.85rem;
    color: #94a3b8;
    margin-bottom: 1.5rem;
}

.ops-breadcrumb a {
    color: #60a5fa;
    text-decoration: none;
    transition: color 0.2s;
}

.ops-breadcrumb a:hover {
    color: #93c5fd;
}

.ops-breadcrumb-sep {
    color: #475569;
}

.ops-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #f0f9ff;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.ops-title-icon {
    color: #fbbf24;
    font-size: 2.2rem;
}

.ops-subtitle {
    font-size: 1.1rem;
    color: #cbd5e1;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.ops-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 0.75rem;
}

.ops-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1.2rem;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
    backdrop-filter: blur(8px);
}

.ops-badge i {
    font-size: 0.9rem;
}

.ops-badge-primary {
    background: rgba(59, 130, 246, 0.2);
    color: #93c5fd;
    border: 1px solid rgba(59, 130, 246, 0.3);
}

.ops-badge-success {
    background: rgba(16, 185, 129, 0.2);
    color: #6ee7b7;
    border: 1px solid rgba(16, 185, 129, 0.3);
}

.ops-badge-info {
    background: rgba(6, 182, 212, 0.2);
    color: #67e8f9;
    border: 1px solid rgba(6, 182, 212, 0.3);
}

.ops-badge-warning {
    background: rgba(251, 191, 36, 0.2);
    color: #fcd34d;
    border: 1px solid rgba(251, 191, 36, 0.3);
}

/* ===== EMERGENCY CARD ===== */
.ops-emergency-card {
    background: linear-gradient(145deg, rgba(220, 38, 38, 0.25), rgba(185, 28, 28, 0.35));
    backdrop-filter: blur(12px);
    border-radius: 24px;
    padding: 2rem;
    border: 1px solid rgba(239, 68, 68, 0.3);
    text-align: center;
}

.ops-emergency-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
}

.ops-emergency-icon {
    font-size: 3rem;
    color: #fca5a5;
}

.ops-emergency-title {
    color: #fecaca;
    font-size: 1.1rem;
    font-weight: 700;
    margin: 0;
}

.ops-emergency-text {
    color: #fca5a5;
    font-size: 0.9rem;
    margin: 0;
}

.ops-emergency-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    background: #ffffff;
    color: #dc2626;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.3s ease;
    width: 100%;
    justify-content: center;
}

.ops-emergency-btn:hover {
    transform: scale(1.03);
    box-shadow: 0 8px 25px rgba(220, 38, 38, 0.4);
    color: #dc2626;
}

.ops-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    color: #94a3b8;
    text-decoration: none;
    font-size: 0.85rem;
    transition: color 0.2s;
    margin-top: 0.25rem;
}

.ops-back-btn:hover {
    color: #e2e8f0;
}

/* ===== SECTION HEADERS ===== */
.ops-section {
    margin-bottom: 3rem;
}

.ops-section-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #f0f9ff;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.ops-section-icon {
    color: #fbbf24;
    font-size: 1.3rem;
}

/* ===== GRID LAYOUTS ===== */
.ops-grid {
    display: grid;
    gap: 1.5rem;
}

.ops-grid-4 {
    grid-template-columns: repeat(4, 1fr);
}

.ops-grid-3 {
    grid-template-columns: repeat(3, 1fr);
}

/* ===== CARDS (Operational Bodies) ===== */
.ops-card {
    background: rgba(20, 30, 55, 0.5);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    padding: 1.75rem 1.5rem;
    text-align: center;
    border: 1px solid rgba(56, 189, 248, 0.1);
    transition: all 0.3s ease;
}

.ops-card:hover {
    transform: translateY(-4px);
    border-color: rgba(56, 189, 248, 0.3);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
}

.ops-card-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.5rem;
}

.ops-icon-primary {
    background: rgba(59, 130, 246, 0.2);
    color: #93c5fd;
}

.ops-icon-success {
    background: rgba(16, 185, 129, 0.2);
    color: #6ee7b7;
}

.ops-icon-info {
    background: rgba(6, 182, 212, 0.2);
    color: #67e8f9;
}

.ops-icon-danger {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
}

.ops-card-title {
    color: #f0f9ff;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.ops-card-text {
    color: #94a3b8;
    font-size: 0.85rem;
    line-height: 1.5;
    margin: 0;
}

/* ===== CONTACT CARDS ===== */
.ops-contact-card {
    background: rgba(20, 30, 55, 0.5);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    padding: 1.75rem;
    border: 1px solid rgba(56, 189, 248, 0.1);
    transition: all 0.3s ease;
}

.ops-contact-card:hover {
    border-color: rgba(56, 189, 248, 0.25);
    transform: translateY(-2px);
}

.ops-contact-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.ops-contact-icon {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.ops-contact-title {
    color: #f0f9ff;
    font-size: 1rem;
    font-weight: 600;
    margin: 0;
}

.ops-contact-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.ops-contact-list li {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 0;
    color: #cbd5e1;
    font-size: 0.9rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.ops-contact-list li:last-child {
    border-bottom: none;
}

.ops-contact-list li i {
    color: #fbbf24;
    width: 18px;
    font-size: 0.85rem;
}

.ops-contact-list li a {
    color: #93c5fd;
    text-decoration: none;
    transition: color 0.2s;
}

.ops-contact-list li a:hover {
    color: #bfdbfe;
}

.ops-emergency-text-small {
    color: #6ee7b7;
    font-weight: 600;
}

/* ===== SERVICE CARDS ===== */
.ops-service-card {
    background: rgba(20, 30, 55, 0.4);
    backdrop-filter: blur(12px);
    border-radius: 16px;
    padding: 1.75rem 1.25rem;
    text-align: center;
    border: 1px solid rgba(56, 189, 248, 0.08);
    transition: all 0.3s ease;
}

.ops-service-card:hover {
    transform: translateY(-3px);
    border-color: rgba(56, 189, 248, 0.2);
    background: rgba(20, 30, 55, 0.6);
}

.ops-service-card i {
    font-size: 2rem;
    color: #fbbf24;
    margin-bottom: 0.75rem;
    display: block;
}

.ops-service-card h6 {
    color: #f0f9ff;
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.ops-service-card p {
    color: #94a3b8;
    font-size: 0.8rem;
    margin: 0;
    line-height: 1.4;
}

/* ===== FORM SECTION ===== */
.ops-form-section {
    margin-top: 2rem;
}

.ops-form-card {
    background: rgba(20, 30, 55, 0.5);
    backdrop-filter: blur(12px);
    border-radius: 24px;
    padding: 2.5rem;
    border: 1px solid rgba(56, 189, 248, 0.1);
}

.ops-form-title {
    color: #f0f9ff;
    font-size: 1.5rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.5rem;
}

.ops-form-title i {
    color: #fbbf24;
}

.ops-form-subtitle {
    color: #94a3b8;
    font-size: 0.95rem;
    margin-bottom: 1.5rem;
}

.ops-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
}

.ops-form-full {
    grid-column: 1 / -1;
}

.ops-form-group {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.ops-form-group label {
    color: #cbd5e1;
    font-size: 0.85rem;
    font-weight: 500;
}

.ops-form-control {
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(56, 189, 248, 0.15);
    border-radius: 12px;
    padding: 0.75rem 1rem;
    color: #e2e8f0;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    outline: none;
    font-family: inherit;
}

.ops-form-control::placeholder {
    color: #64748b;
}

.ops-form-control:focus {
    border-color: rgba(56, 189, 248, 0.5);
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15);
    background: rgba(15, 23, 42, 0.8);
}

.ops-form-control select {
    appearance: none;
    cursor: pointer;
}

.ops-form-control option {
    background: #1e293b;
    color: #e2e8f0;
}

.ops-form-textarea {
    resize: vertical;
    min-height: 100px;
}

.ops-form-check {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
}

.ops-form-check input[type="checkbox"] {
    margin-top: 0.2rem;
    width: 18px;
    height: 18px;
    accent-color: #fbbf24;
    cursor: pointer;
    flex-shrink: 0;
}

.ops-form-check label {
    color: #94a3b8;
    font-size: 0.85rem;
    cursor: pointer;
}

.ops-submit-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: #0f172a;
    padding: 0.85rem 2rem;
    border: none;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
}

.ops-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(251, 191, 36, 0.35);
}

.ops-submit-btn i {
    font-size: 0.9rem;
}

.ops-secure-text {
    color: #64748b;
    font-size: 0.85rem;
    margin-left: 1rem;
}

.ops-secure-text i {
    margin-right: 0.25rem;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 1024px) {
    .ops-grid-4 {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 900px) {
    .ops-hero {
        grid-template-columns: 1fr;
    }
    
    .ops-grid-3 {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 768px) {
    .ops-container {
        padding: 0 1rem;
    }
    
    .ops-hero-content {
        padding: 1.5rem;
    }
    
    .ops-title {
        font-size: 1.8rem;
        flex-wrap: wrap;
    }
    
    .ops-badges {
        gap: 0.5rem;
    }
    
    .ops-badge {
        font-size: 0.75rem;
        padding: 0.4rem 0.8rem;
    }
    
    .ops-form-grid {
        grid-template-columns: 1fr;
    }
    
    .ops-form-card {
        padding: 1.5rem;
    }
    
    .ops-grid-3 {
        grid-template-columns: 1fr;
    }
    
    .ops-emergency-card {
        padding: 1.5rem;
    }
}

@media (max-width: 500px) {
    .ops-grid-4 {
        grid-template-columns: 1fr;
    }
    
    .ops-title {
        font-size: 1.5rem;
    }
    
    .ops-subtitle {
        font-size: 0.95rem;
    }
    
    .ops-hero-content {
        padding: 1.25rem;
    }
    
    .ops-card {
        padding: 1.25rem;
    }
    
    .ops-contact-card {
        padding: 1.25rem;
    }
    
    .ops-submit-btn {
        width: 100%;
        justify-content: center;
    }
    
    .ops-secure-text {
        display: block;
        margin-left: 0;
        margin-top: 0.75rem;
        text-align: center;
    }
}
</style>
<div class="ops-support-wrapper">
    <div class="ops-container">
        <!-- Hero Section -->
        <div class="ops-hero">
            <div class="ops-hero-content">
                <nav class="ops-breadcrumb">
                    <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
                    <span class="ops-breadcrumb-sep">/</span>
                    <span>Operations Support</span>
                </nav>
                <h1 class="ops-title">
                    <i class="fas fa-cogs ops-title-icon"></i>
                    Operations Support
                </h1>
                <p class="ops-subtitle">Comprehensive operational support for Europe's most complex airspace block, serving 6 member states with 24/7 reliability.</p>
                <div class="ops-badges">
                    <span class="ops-badge ops-badge-primary">
                        <i class="fas fa-clock"></i> 24/7 Support
                    </span>
                    <span class="ops-badge ops-badge-success">
                        <i class="fas fa-check-circle"></i> EU Certified
                    </span>
                    <span class="ops-badge ops-badge-info">
                        <i class="fas fa-users"></i> 6 Member States
                    </span>
                    <span class="ops-badge ops-badge-warning">
                        <i class="fas fa-trophy"></i> 15+ Years Excellence
                    </span>
                </div>
            </div>
            <div class="ops-emergency-card">
                <div class="ops-emergency-inner">
                    <i class="fas fa-headset ops-emergency-icon"></i>
                    <h5 class="ops-emergency-title">Emergency Support</h5>
                    <p class="ops-emergency-text">Available 24/7 for critical operations</p>
                    <a href="tel:+322062030" class="ops-emergency-btn">
                        <i class="fas fa-phone"></i> +32 2 206 2030
                    </a>
                    <a href="{{ url('/') }}" class="ops-back-btn">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Operational Bodies -->
        <div class="ops-section">
            <h2 class="ops-section-title">
                <i class="fas fa-sitemap ops-section-icon"></i>
                Operational Bodies
            </h2>
            <div class="ops-grid ops-grid-4">
                <div class="ops-card ops-card-body">
                    <div class="ops-card-icon ops-icon-primary">
                        <i class="fas fa-building"></i>
                    </div>
                    <h5 class="ops-card-title">FABEC Council & CEO Board</h5>
                    <p class="ops-card-text">Highest-level decision-making bodies overseeing strategic direction and performance of the entire airspace block.</p>
                </div>
                <div class="ops-card ops-card-body">
                    <div class="ops-card-icon ops-icon-success">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h5 class="ops-card-title">Operations Committee</h5>
                    <p class="ops-card-text">Focuses on operational aspects of airspace management and day-to-day coordination between member states.</p>
                </div>
                <div class="ops-card ops-card-body">
                    <div class="ops-card-icon ops-icon-info">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5 class="ops-card-title">Air Traffic Flow Management</h5>
                    <p class="ops-card-text">Optimizes traffic flow across the FABEC region ensuring safety, efficiency, and minimal environmental impact.</p>
                </div>
                <div class="ops-card ops-card-body">
                    <div class="ops-card-icon ops-icon-danger">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5 class="ops-card-title">Safety & Quality Unit</h5>
                    <p class="ops-card-text">Ensures the highest safety standards across all operational activities with rigorous quality assurance protocols.</p>
                </div>
            </div>
        </div>

        <!-- Contact Points -->
        <div class="ops-section">
            <h2 class="ops-section-title">
                <i class="fas fa-address-card ops-section-icon"></i>
                Contact Points
            </h2>
            <div class="ops-grid ops-grid-3">
                <div class="ops-contact-card">
                    <div class="ops-contact-header">
                        <div class="ops-contact-icon ops-icon-primary">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h5 class="ops-contact-title">General Inquiries</h5>
                    </div>
                    <ul class="ops-contact-list">
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:contact@fabec.eu">contact@fabec.eu</a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+322062012">+32 2 206 2012</a>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>Mon-Fri 09:00 - 17:00 CET</span>
                        </li>
                    </ul>
                </div>
                <div class="ops-contact-card">
                    <div class="ops-contact-header">
                        <div class="ops-contact-icon ops-icon-success">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h5 class="ops-contact-title">Operations Support</h5>
                    </div>
                    <ul class="ops-contact-list">
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:operations@fabec.eu">operations@fabec.eu</a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+322062030">+32 2 206 2030</a>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span class="ops-emergency-text-small">24/7 Emergency Support</span>
                        </li>
                    </ul>
                </div>
                <div class="ops-contact-card">
                    <div class="ops-contact-header">
                        <div class="ops-contact-icon ops-icon-info">
                            <i class="fas fa-microchip"></i>
                        </div>
                        <h5 class="ops-contact-title">Technical Support</h5>
                    </div>
                    <ul class="ops-contact-list">
                        <li>
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:techsupport@fabec.eu">techsupport@fabec.eu</a>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <a href="tel:+322062045">+32 2 206 2045</a>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>Mon-Fri 08:00 - 20:00 CET</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Support Services -->
        <div class="ops-section">
            <h2 class="ops-section-title">
                <i class="fas fa-concierge-bell ops-section-icon"></i>
                Support Services
            </h2>
            <div class="ops-grid ops-grid-4">
                <div class="ops-service-card">
                    <i class="fas fa-route"></i>
                    <h6>Airspace Management</h6>
                    <p>Optimized routing and airspace configuration management</p>
                </div>
                <div class="ops-service-card">
                    <i class="fas fa-cloud-sun"></i>
                    <h6>Weather Integration</h6>
                    <p>Real-time weather data integration for flight planning</p>
                </div>
                <div class="ops-service-card">
                    <i class="fas fa-network-wired"></i>
                    <h6>Communication Systems</h6>
                    <p>Secure voice and data communication networks</p>
                </div>
                <div class="ops-service-card">
                    <i class="fas fa-chart-pie"></i>
                    <h6>Performance Analytics</h6>
                    <p>Real-time performance monitoring and reporting</p>
                </div>
            </div>
        </div>

        <!-- Quick Contact Form -->
        <div class="ops-form-section">
            <div class="ops-form-card">
                <h3 class="ops-form-title">
                    <i class="fas fa-paper-plane"></i>
                    Send a Support Request
                </h3>
                <p class="ops-form-subtitle">Fill out the form below and our team will respond within 24 hours.</p>
                <form action="#" method="POST">
                    @csrf
                    <div class="ops-form-grid">
                        <div class="ops-form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" class="ops-form-control" id="name" name="name" placeholder="John Doe" required>
                        </div>
                        <div class="ops-form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" class="ops-form-control" id="email" name="email" placeholder="john@example.com" required>
                        </div>
                        <div class="ops-form-group ops-form-full">
                            <label for="department">Department *</label>
                            <select class="ops-form-control" id="department" name="department" required>
                                <option value="">Select a department...</option>
                                <option value="general">General Inquiries</option>
                                <option value="operations">Operations Support</option>
                                <option value="technical">Technical Support</option>
                            </select>
                        </div>
                        <div class="ops-form-group ops-form-full">
                            <label for="subject">Subject *</label>
                            <input type="text" class="ops-form-control" id="subject" name="subject" placeholder="Brief description of your issue" required>
                        </div>
                        <div class="ops-form-group ops-form-full">
                            <label for="message">Message *</label>
                            <textarea class="ops-form-control ops-form-textarea" id="message" name="message" rows="4" placeholder="Please provide detailed information about your support request..." required></textarea>
                        </div>
                        <div class="ops-form-group ops-form-full">
                            <div class="ops-form-check">
                                <input type="checkbox" id="agree" required>
                                <label for="agree">I agree to the processing of my personal data in accordance with GDPR.</label>
                            </div>
                        </div>
                        <div class="ops-form-group ops-form-full">
                            <button type="submit" class="ops-submit-btn">
                                <i class="fas fa-paper-plane"></i> Send Request
                            </button>
                            <span class="ops-secure-text"><i class="fas fa-lock"></i> Your data is secure</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection