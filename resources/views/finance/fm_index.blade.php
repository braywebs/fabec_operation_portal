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

    /* FM Specific Colors */
    .stat-card.ceo-approved::before { background: linear-gradient(90deg, #28a745, #20c997); }
    .stat-card.hq-approved::before { background: linear-gradient(90deg, #17a2b8, #6f42c1); }
    .stat-card.total-amount::before { background: linear-gradient(90deg, #ffc107, #fd7e14); }
    .stat-card.total-requests::before { background: linear-gradient(135deg, #667eea, #764ba2); }

    .stat-card.ceo-approved { border-color: rgba(40, 167, 69, 0.2); }
    .stat-card.hq-approved { border-color: rgba(23, 162, 184, 0.2); }
    .stat-card.total-amount { border-color: rgba(255, 193, 7, 0.2); }
    .stat-card.total-requests { border-color: rgba(102, 126, 234, 0.2); }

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

    .stat-card.ceo-approved .stat-number { color: #28a745; }
    .stat-card.hq-approved .stat-number { color: #17a2b8; }
    .stat-card.total-amount .stat-number { color: #fd7e14; }
    .stat-card.total-requests .stat-number { color: #667eea; }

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

    .stat-sub-label {
        font-size: 0.75rem;
        color: #999;
        margin-top: 0.25rem;
        display: block;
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
    .card:nth-child(2)::before { background: linear-gradient(90deg, #28a745, #20c997); }
    .card:nth-child(3)::before { background: linear-gradient(90deg, #17a2b8, #6f42c1); }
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
        transition: all 0.3s ease;
    }

    .card:hover h2 {
        color: #4f46e5;
        transform: translateY(-2px);
    }

    .card:nth-child(2):hover h2 { color: #16a34a; }
    .card:nth-child(3):hover h2 { color: #0d9488; }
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

    .card:nth-child(2) a { background: linear-gradient(135deg, #22c55e, #16a34a); }
    .card:nth-child(2) a:hover { box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4); }

    .card:nth-child(3) a { background: linear-gradient(135deg, #0d9488, #6f42c1); }
    .card:nth-child(3) a:hover { box-shadow: 0 8px 25px rgba(13, 148, 136, 0.4); }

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

    .card:nth-child(2) .card-badge { color: #16a34a; background: rgba(22, 163, 74, 0.1); }
    .card:nth-child(3) .card-badge { color: #0d9488; background: rgba(13, 148, 136, 0.1); }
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

    /* Loading spinner for statistics */
    .stat-loading {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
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
            FM Dashboard - Petty Cash Management 
            <span class="emoji">💰</span>
        </h1>
        <p>Welcome, <strong>{{ $userName ?? 'User' }}</strong>! Manage and track approved cash requests efficiently</p>
        <p style="font-size: 0.9rem; opacity: 0.8; margin-top: 0.5rem;">
            <span style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 20px; display: inline-block;">
                Role: {{ $userRole ?? 'FM' }}
            </span>
        </p>
    </div>

    <!-- ============================================================
         SECTION 3: STATISTICS CARDS
    ============================================================ -->
    <div class="stats-container">
        <!-- CEO/DAF Approved (Amount >= 200,000) -->
        <div class="stat-card ceo-approved">
            <span class="stat-icon">🏆</span>
            <span class="stat-number" id="ceoApprovedCount">
                <span class="stat-loading"></span>
            </span>
            <span class="stat-label">CEO/DAF Approved</span>
            <span class="stat-sub-label">(Amount ≥ 200,000)</span>
        </div>

        <!-- HQ Approved (Amount <= 200,000) -->
        <div class="stat-card hq-approved">
            <span class="stat-icon">✅</span>
            <span class="stat-number" id="hqApprovedCount">
                <span class="stat-loading"></span>
            </span>
            <span class="stat-label">HQ Approved</span>
            <span class="stat-sub-label">(Amount ≤ 200,000)</span>
        </div>

        <!-- Total Approved Amount -->
        <div class="stat-card total-amount">
            <span class="stat-icon">💰</span>
            <span class="stat-number" id="totalAmount">
                <span class="stat-loading"></span>
            </span>
            <span class="stat-label">Total Approved Amount</span>
            <span class="stat-sub-label">(All Approved Requests)</span>
        </div>

        <!-- Total Requests -->
        <div class="stat-card total-requests">
            <span class="stat-icon">📋</span>
            <span class="stat-number" id="totalRequests">
                <span class="stat-loading"></span>
            </span>
            <span class="stat-label">Total Approved Requests</span>
            <span class="stat-sub-label">(All Categories)</span>
        </div>
    </div>

    <!-- ============================================================
         SECTION 4: MAIN CARDS - FM SPECIFIC ACTIONS
    ============================================================ -->
    
    <!-- Section Title -->
    <div class="cards-section-title">
        <span class="title-icon">🚀</span>
        FM Quick Actions
        <span class="title-line"></span>
    </div>

    <!-- Cards Grid -->
    <section class="cards">
        
        <!-- Card 1: View CEO Approved Requests -->
        <div class="card">
            <span class="card-badge">High Value</span>
            <div class="card-icon">🏆</div>
            <h2>CEO/DAF Approved</h2>
            <p>View all requests approved by CEO/DAF with amount ≥ 200,000 Tsh</p>
            <a href="{{ route('finance.fm.requests', ['type' => 'ceo_approved']) }}">
                <i class="fas fa-crown"></i> View CEO Approved
            </a>
        </div>
        
        <!-- Card 2: View HQ Approved Requests -->
        <div class="card">
            <span class="card-badge">Standard</span>
            <div class="card-icon">✅</div>
            <h2>HQ Approved Requests</h2>
            <p>View all requests approved by HQ members with amount ≤ 200,000 Tsh</p>
            <a href="{{ route('finance.fm.requests', ['type' => 'hq_approved']) }}">
                <i class="fas fa-check-circle"></i> View HQ Approved
            </a>
        </div>
        
        <!-- Card 3: View All FM Requests -->
        <div class="card">
            <span class="card-badge">All</span>
            <div class="card-icon">📊</div>
            <h2>All Approved Requests</h2>
            <p>View complete list of all approved requests for FM review</p>
            <a href="{{ route('finance.fm.requests') }}">
                <i class="fas fa-list"></i> View All Requests
            </a>
        </div>
        
        <!-- Card 4: Request Statistics -->
        <div class="card">
            <span class="card-badge">Analytics</span>
            <div class="card-icon">📈</div>
            <h2>Request Analytics</h2>
            <p>View detailed statistics and analytics of all approved requests</p>
            <a href="{{ route('finance.fm.requests', ['analytics' => 'true']) }}">
                <i class="fas fa-chart-pie"></i> View Analytics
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
    // FETCH STATISTICS FROM FM CONTROLLER
    // ============================================================
    function fetchStatistics() {
        // Use the FM statistics route
        fetch('{{ route("finance.fm.statistics") }}')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const stats = data.statistics;
                    
                    // Animate numbers with the correct values from FM Controller
                    animateNumber('ceoApprovedCount', stats.ceoApproved || 0);
                    animateNumber('hqApprovedCount', stats.hqApproved || 0);
                    animateNumber('totalAmount', stats.totalAmount || 0);
                    animateNumber('totalRequests', stats.totalApproved || 0);
                } else {
                    console.error('Failed to fetch statistics:', data.message);
                    setDefaultValues();
                }
            })
            .catch(error => {
                console.error('Error fetching statistics:', error);
                setDefaultValues();
            });
    }

    // ============================================================
    // SET DEFAULT VALUES IF API FAILS
    // ============================================================
    function setDefaultValues() {
        document.getElementById('ceoApprovedCount').textContent = '0';
        document.getElementById('hqApprovedCount').textContent = '0';
        document.getElementById('totalAmount').textContent = '0';
        document.getElementById('totalRequests').textContent = '0';
    }

    // ============================================================
    // ANIMATE NUMBER
    // ============================================================
    function animateNumber(elementId, targetValue) {
        const element = document.getElementById(elementId);
        if (!element) return;
        
        // Remove loading spinner if present
        element.innerHTML = '';
        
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
            
            // Format based on element ID
            if (elementId === 'totalAmount') {
                element.textContent = formatCurrency(current);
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
    // FORMAT CURRENCY
    // ============================================================
    function formatCurrency(num) {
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