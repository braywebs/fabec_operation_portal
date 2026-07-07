@extends('layouts.app')

@section('content')
<style>
    /* ============================================================
       SECTION 1: DASHBOARD WRAPPER
    ============================================================ */
    .dashboard-wrapper {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* ============================================================
       SECTION 2: WELCOME BANNER
    ============================================================ */
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2.5rem;
        margin-bottom: 2rem;
        text-align: center;
        color: white;
        animation: slideDown 0.6s ease-out;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .welcome-banner h1 {
        font-size: 2.2rem;
        margin-bottom: 0.5rem;
        font-weight: 800;
        letter-spacing: 1px;
        position: relative;
        z-index: 1;
    }

    .welcome-banner p {
        font-size: 1.1rem;
        opacity: 0.95;
        font-weight: 300;
        position: relative;
        z-index: 1;
    }

    .welcome-banner .emoji {
        display: inline-block;
        animation: wave 2s ease-in-out infinite;
    }

    @keyframes wave {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(-5deg); }
        75% { transform: rotate(5deg); }
    }

    /* ============================================================
       SECTION 3: STATISTICS CARDS
    ============================================================ */
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .stat-card:hover .stat-number {
        transform: scale(1.1);
    }

    .stat-card.pending::before { background: linear-gradient(90deg, #ffc107, #fd7e14); }
    .stat-card.approved::before { background: linear-gradient(90deg, #28a745, #20c997); }
    .stat-card.processed::before { background: linear-gradient(90deg, #17a2b8, #6f42c1); }
    .stat-card.total::before { background: linear-gradient(135deg, #667eea, #764ba2); }

    .stat-card.pending { border-color: rgba(255, 193, 7, 0.2); }
    .stat-card.approved { border-color: rgba(40, 167, 69, 0.2); }
    .stat-card.processed { border-color: rgba(23, 162, 184, 0.2); }
    .stat-card.total { border-color: rgba(102, 126, 234, 0.2); }

    .stat-icon {
        font-size: 2.2rem;
        margin-bottom: 0.5rem;
        display: block;
        transition: transform 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.2) rotate(-5deg);
    }

    .stat-number {
        font-size: 2.4rem;
        font-weight: 800;
        margin-bottom: 0.25rem;
        transition: all 0.3s ease;
        display: block;
    }

    .stat-card.pending .stat-number { color: #fd7e14; }
    .stat-card.approved .stat-number { color: #28a745; }
    .stat-card.processed .stat-number { color: #6f42c1; }
    .stat-card.total .stat-number { color: #667eea; }

    .stat-label {
        color: #666;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: color 0.3s ease;
    }

    .stat-card:hover .stat-label {
        color: #2c3e50;
    }

    /* ============================================================
       SECTION 4: MAIN CARDS - SEPARATED CLEARLY
    ============================================================ */
    
    /* Section Title */
    .cards-section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 3px solid #eef2ff;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .cards-section-title .title-icon {
        font-size: 2rem;
    }

    .cards-section-title .title-line {
        flex: 1;
        height: 2px;
        background: linear-gradient(90deg, #667eea, transparent);
        margin-left: 1rem;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        padding: 1.5rem 0;
        max-width: 100%;
        margin: 0;
    }

    /* Individual Card Styling */
    .card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem 1.8rem;
        text-align: center;
        transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
        position: relative;
        overflow: hidden;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        transform: scaleX(0);
        transition: transform 0.4s ease;
        transform-origin: left;
    }

    .card:hover::before {
        transform: scaleX(1);
    }

    /* Card Variants with Different Colors */
    .card:nth-child(1)::before { background: linear-gradient(90deg, #667eea, #764ba2); }
    .card:nth-child(2)::before { background: linear-gradient(90deg, #17a2b8, #6f42c1); }
    .card:nth-child(3)::before { background: linear-gradient(90deg, #28a745, #20c997); }
    .card:nth-child(4)::before { background: linear-gradient(90deg, #ffc107, #fd7e14); }

    .card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12);
        border-color: #eef2ff;
    }

    /* Card Icon */
    .card-icon {
        font-size: 4rem;
        margin-bottom: 1.2rem;
        display: inline-block;
        animation: float 3s ease-in-out infinite;
        line-height: 1;
        transition: all 0.3s ease;
    }

    .card:nth-child(2) .card-icon { animation-delay: 0.5s; }
    .card:nth-child(3) .card-icon { animation-delay: 1s; }
    .card:nth-child(4) .card-icon { animation-delay: 1.5s; }

    .card:hover .card-icon {
        transform: scale(1.15) rotate(-5deg);
        animation-play-state: paused;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    /* Card Title */
    .card h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        color: #1a202c;
        background: none;
        -webkit-background-clip: unset;
        -webkit-text-fill-color: unset;
        background-clip: unset;
        transition: all 0.3s ease;
    }

    .card:hover h2 {
        color: #4f46e5;
        transform: translateY(-2px);
    }

    .card:nth-child(2):hover h2 { color: #0d9488; }
    .card:nth-child(3):hover h2 { color: #16a34a; }
    .card:nth-child(4):hover h2 { color: #d97706; }

    .card h2 .emoji {
        margin-right: 6px;
    }

    /* Card Description */
    .card p {
        color: #64748b;
        margin-bottom: 1.8rem;
        line-height: 1.7;
        font-size: 0.95rem;
        transition: color 0.3s ease;
    }

    .card:hover p {
        color: #334155;
    }

    /* Card Button */
    .card a {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        border: none;
        cursor: pointer;
    }

    .card a::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.25);
        transform: translate(-50%, -50%);
        transition: width 0.5s, height 0.5s;
    }

    .card a:hover::before {
        width: 300px;
        height: 300px;
    }

    .card a:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .card a i {
        font-size: 1.1rem;
        transition: transform 0.3s ease;
    }

    .card a:hover i {
        transform: translateX(5px);
    }

    /* Individual Card Button Colors */
    .card:nth-child(1) a { background: linear-gradient(135deg, #667eea, #764ba2); }
    .card:nth-child(1) a:hover { box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4); }

    .card:nth-child(2) a { background: linear-gradient(135deg, #0d9488, #6f42c1); }
    .card:nth-child(2) a:hover { box-shadow: 0 8px 25px rgba(13, 148, 136, 0.4); }

    .card:nth-child(3) a { background: linear-gradient(135deg, #22c55e, #16a34a); }
    .card:nth-child(3) a:hover { box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4); }

    .card:nth-child(4) a { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .card:nth-child(4) a:hover { box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4); }

    /* Card Badge (Optional) */
    .card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .card:hover .card-badge {
        background: rgba(102, 126, 234, 0.2);
        transform: scale(1.05);
    }

    .card:nth-child(2) .card-badge { color: #0d9488; background: rgba(13, 148, 136, 0.1); }
    .card:nth-child(3) .card-badge { color: #16a34a; background: rgba(22, 163, 74, 0.1); }
    .card:nth-child(4) .card-badge { color: #d97706; background: rgba(217, 119, 6, 0.1); }

    /* ============================================================
       SECTION 5: RESPONSIVE DESIGN
    ============================================================ */
    @media (max-width: 1024px) {
        .cards {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .dashboard-wrapper {
            padding: 1rem;
        }

        .welcome-banner {
            padding: 1.5rem;
        }

        .welcome-banner h1 {
            font-size: 1.5rem;
        }

        .welcome-banner p {
            font-size: 0.95rem;
        }

        .stats-container {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .cards-section-title {
            font-size: 1.3rem;
        }

        .cards {
            grid-template-columns: 1fr;
            gap: 1.5rem;
            padding: 1rem 0;
        }

        .card {
            padding: 1.8rem 1.5rem;
        }

        .card-icon {
            font-size: 3.2rem;
        }

        .card h2 {
            font-size: 1.2rem;
        }

        .stat-number {
            font-size: 1.8rem;
        }

        .card a {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .stats-container {
            grid-template-columns: 1fr;
        }

        .stat-icon {
            font-size: 1.8rem;
        }

        .stat-number {
            font-size: 1.6rem;
        }

        .card {
            padding: 1.5rem 1.2rem;
        }

        .card-icon {
            font-size: 2.8rem;
        }

        .card-badge {
            font-size: 0.6rem;
            padding: 2px 10px;
        }
    }

    /* ============================================================
       SECTION 6: PRINT STYLES
    ============================================================ */
    @media print {
        .card a { display: none; }
        .card { 
            break-inside: avoid; 
            box-shadow: none !important;
            border: 1px solid #ddd;
        }
        .stats-container { break-inside: avoid; }
        .welcome-banner { 
            background: #667eea !important; 
            color: white !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .stat-card { 
            box-shadow: none !important;
            border: 1px solid #ddd;
        }
    }

    /* ============================================================
       SECTION 7: SCROLLBAR STYLING
    ============================================================ */
    .cards::-webkit-scrollbar {
        width: 8px;
    }

    .cards::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .cards::-webkit-scrollbar-thumb {
        background: #667eea;
        border-radius: 10px;
    }

    .cards::-webkit-scrollbar-thumb:hover {
        background: #764ba2;
    }
</style>

<!-- ============================================================
     SECTION 1: DASHBOARD WRAPPER
============================================================ -->
<div class="dashboard-wrapper">

    <!-- ============================================================
         SECTION 2: WELCOME BANNER
    ============================================================ -->
    <div class="welcome-banner">
        <h1>
            <span class="emoji">💰</span> 
            Welcome to Petty Cash Management System 
            <span class="emoji">💰</span>
        </h1>
        <p>Your one-stop solution for managing and tracking cash requests efficiently</p>
    </div>

    <!-- ============================================================
         SECTION 3: STATISTICS CARDS
    ============================================================ -->
    <div class="stats-container">
        <div class="stat-card pending">
            <span class="stat-icon">⏳</span>
            <span class="stat-number" id="pendingCount">0</span>
            <span class="stat-label">Pending Requests</span>
        </div>
        <div class="stat-card approved">
            <span class="stat-icon">✅</span>
            <span class="stat-number" id="approvedCount">0</span>
            <span class="stat-label">Approved Requests</span>
        </div>
        <div class="stat-card processed">
            <span class="stat-icon">💰</span>
            <span class="stat-number" id="processedCount">0</span>
            <span class="stat-label">Processed Amount (TSH)</span>
        </div>
        <div class="stat-card total">
            <span class="stat-icon">📋</span>
            <span class="stat-number" id="totalCount">0</span>
            <span class="stat-label">Total Requests</span>
        </div>
    </div>

    <!-- ============================================================
         SECTION 4: MAIN CARDS - CLEARLY SEPARATED
    ============================================================ -->
    
    <!-- Section Title -->
    <div class="cards-section-title">
        <span class="title-icon"></span>
        Quick Actions
        <span class="title-line"></span>
    </div>

    <!-- Cards Grid -->
    <section class="cards">
        
        <!-- Card 1: Make Cash Request -->
        <div class="card">
            <span class="card-badge">New</span>
            <div class="card-icon">📝</div>
            <h2>Make Cash Request</h2>
            <p>Submit and track your cash requests online. Fast, secure, and easy to use.</p>
            <a href="{{ url('/cash_request') }}">
                <i class="fas fa-plus-circle"></i> Go to Cash Request
            </a>
        </div>
        
        <!-- Card 2: Track Request Progress -->
        <div class="card">
            <span class="card-badge">Live</span>
            <div class="card-icon">📊</div>
            <h2>Track Request Progress</h2>
            <p>Keep tracking your request progression status in real-time with updates.</p>
            <a href="{{ url('/track_requests') }}">
                <i class="fas fa-chart-line"></i> Go to Request Progress
            </a>
        </div>
        
        <!-- Card 3: Approve Cash Requests -->
        <div class="card">
            <span class="card-badge">Action</span>
            <div class="card-icon">✅</div>
            <h2>Approve Cash Requests</h2>
            <p>Review and approve pending cash requests submitted by employees.</p>
            <a href="{{ url('/request_list') }}">
                <i class="fas fa-check-circle"></i> Go to Approval Dashboard
            </a>
        </div>
        
        <!-- Card 4: View All Your Requests -->
        <div class="card">
            <span class="card-badge">Overview</span>
            <div class="card-icon">👀</div>
            <h2>View All Requests</h2>
            <p>View all the requests made by you in one comprehensive dashboard.</p>
            <a href="{{ url('/view_requests') }}">
                <i class="fas fa-eye"></i> Go to View All Requests
            </a>
        </div>
        
    </section>

</div>

<!-- ============================================================
     SECTION 5: JAVASCRIPT
============================================================ -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // ============================================================
    // FETCH STATISTICS
    // ============================================================
    function fetchStatistics() {
        // Fetch statistics from your API endpoint
        fetch('{{ url("/requests/statistics") }}')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const stats = data.data;
                    
                    // Animate numbers
                    animateNumber('pendingCount', stats.pending || 0);
                    animateNumber('approvedCount', stats.approved || 0);
                    animateNumber('processedCount', stats.total_amount_processed || 0);
                    animateNumber('totalCount', stats.total || 0);
                }
            })
            .catch(error => {
                console.error('Error fetching statistics:', error);
                // Set default values if API fails
                document.getElementById('pendingCount').textContent = '0';
                document.getElementById('approvedCount').textContent = '0';
                document.getElementById('processedCount').textContent = '0';
                document.getElementById('totalCount').textContent = '0';
            });
    }

    // ============================================================
    // ANIMATE NUMBER
    // ============================================================
    function animateNumber(elementId, targetValue) {
        const element = document.getElementById(elementId);
        const currentValue = parseInt(element.textContent.replace(/[^0-9.]/g, '')) || 0;
        const duration = 500; // ms
        const startTime = performance.now();
        const startValue = currentValue;

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = startValue + (targetValue - startValue) * eased;
            
            if (elementId === 'processedCount') {
                element.textContent = formatNumber(current);
            } else {
                element.textContent = Math.round(current);
            }
            
            if (progress < 1) {
                requestAnimationFrame(update);
            }
        }
        
        requestAnimationFrame(update);
    }

    // ============================================================
    // FORMAT NUMBER
    // ============================================================
    function formatNumber(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(1) + 'K';
        }
        return Math.round(num).toLocaleString();
    }

    // ============================================================
    // CARD CLICK HANDLER
    // ============================================================
    document.addEventListener('DOMContentLoaded', function() {
        // Fetch statistics on page load
        fetchStatistics();
        
        // Refresh statistics every 30 seconds
        setInterval(fetchStatistics, 30000);
        
        // Add click animation to cards
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't trigger if clicking on the link itself
                if (!e.target.closest('a')) {
                    const link = this.querySelector('a');
                    if (link) {
                        // Add ripple effect before navigation
                        this.style.transform = 'scale(0.98)';
                        setTimeout(() => {
                            window.location.href = link.href;
                        }, 150);
                    }
                }
            });
        });

        // Add touch feedback for mobile
        cards.forEach(card => {
            card.addEventListener('touchstart', function() {
                this.style.transform = 'scale(0.98)';
            }, { passive: true });
            
            card.addEventListener('touchend', function() {
                this.style.transform = '';
            }, { passive: true });
        });
    });
</script>

<!-- ============================================================
     SECTION 6: FONT AWESOME
============================================================ -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

@endsection