
@extends('layouts.app')

@section('content')
<style>
    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        padding: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .card:hover::before {
        transform: scaleX(1);
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .card-icon {
        font-size: 48px;
        margin-bottom: 1rem;
        display: inline-block;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    .card h2 {
        font-size: 1.8rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .card p {
        color: #666;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }

    .card a {
        display: inline-block;
        padding: 12px 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .card a::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.5s, height 0.5s;
    }

    .card a:hover::before {
        width: 200px;
        height: 200px;
    }

    .card a:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    /* Stats Section */
    .stats-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-label {
        color: #666;
        margin-top: 0.5rem;
        font-size: 0.9rem;
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        padding: 2rem;
        margin: 2rem auto 0;
        max-width: 1200px;
        text-align: center;
        color: white;
        animation: slideDown 0.5s ease-out;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .welcome-banner h1 {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .welcome-banner p {
        font-size: 1.1rem;
        opacity: 0.95;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .cards {
            grid-template-columns: 1fr;
            padding: 1rem;
            gap: 1rem;
        }
        
        .card {
            padding: 1.5rem;
        }
        
        .card h2 {
            font-size: 1.5rem;
        }
        
        .stats-container {
            grid-template-columns: repeat(2, 1fr);
            padding: 0 1rem;
        }
        
        .welcome-banner h1 {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .stats-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <h1>💰 Welcome to Petty Cash Management System 💰</h1>
    <p>Your one-stop solution for managing and tracking cash requests efficiently</p>
</div>

<!-- Stats Section -->
<div class="stats-container">
    <div class="stat-card">
        <div class="stat-number" id="pendingCount">0</div>
        <div class="stat-label">⏳ Pending Requests</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" id="approvedCount">0</div>
        <div class="stat-label">✅ Approved Requests</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" id="processedCount">0</div>
        <div class="stat-label">💰 Processed Amount (TSH)</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" id="totalCount">0</div>
        <div class="stat-label">📋 Total Requests</div>
    </div>
</div>

<!-- Main Cards Section -->
<section class="cards">
    <div class="card">
        <div class="card-icon">📝</div>
        <h2>Make Cash Request</h2>
        <p>Submit and track your cash requests online. Fast, secure, and easy to use.</p>
        <a href="{{ url('/cash_request') }}">
            <i class="fas fa-plus-circle"></i> Go to Cash Request
        </a>
    </div>

    <div class="card">
        <div class="card-icon">📝</div>
        <h2>View Cash Request</h2>
        <p>Submit and track your cash requests online. Fast, secure, and easy to use.</p>
        <a href="/hq_requests_list">
            <i class="fas fa-plus-circle"></i> Go to View Request Page
        </a>
    </div>
    
    <div class="card">
        <div class="card-icon">🔍</div>
        <h2>Track Request Progress</h2>
        <p>Keep tracking your request progression status in real-time.</p>
        <a href="{{ url('/track_requests') }}">
            <i class="fas fa-chart-line"></i> Go to Request Progress
        </a>
    </div>
    
    <div class="card">
        <div class="card-icon">📊</div>
        <h2>View All Your Requests</h2>
        <p>View all the requests made by you in one comprehensive dashboard.</p>
        <a href="{{ url('/view_requests') }}">
            <i class="fas fa-eye"></i> Go to View All Requests
        </a>
    </div>
</section>

<script>
    // Fetch statistics when page loads
    document.addEventListener('DOMContentLoaded', function() {
        fetchStatistics();
        
        // Add click animation to cards
        const cards = document.querySelectorAll('.card');
        cards.forEach(card => {
            card.addEventListener('click', function(e) {
                // Don't trigger if clicking on the link itself
                if (!e.target.closest('a')) {
                    const link = this.querySelector('a');
                    if (link) {
                        window.location.href = link.href;
                    }
                }
            });
        });
    });
    
    function fetchStatistics() {
        // Fetch statistics from your API endpoint
        fetch('{{ url("/requests/statistics") }}')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('pendingCount').innerHTML = data.data.pending || 0;
                    document.getElementById('approvedCount').innerHTML = data.data.approved || 0;
                    document.getElementById('processedCount').innerHTML = formatNumber(data.data.total_amount_processed || 0);
                    document.getElementById('totalCount').innerHTML = data.data.total || 0;
                }
            })
            .catch(error => {
                console.error('Error fetching statistics:', error);
                // Set demo/default values if API is not ready
                document.getElementById('pendingCount').innerHTML = '0';
                document.getElementById('approvedCount').innerHTML = '0';
                document.getElementById('processedCount').innerHTML = '0';
                document.getElementById('totalCount').innerHTML = '0';
            });
    }
    
    function formatNumber(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(1) + 'K';
        }
        return num.toLocaleString();
    }
    
    // Refresh statistics every 30 seconds
    setInterval(fetchStatistics, 30000);
</script>

<!-- Add Font Awesome if not already included -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

@endsection