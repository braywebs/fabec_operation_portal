<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FABEC Operation Portal | Unified Command Center</title>
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- External CSS -->
    <link rel="stylesheet" href="{{ asset('css/default.css') }}">
</head>
<body>

    <!-- animated background orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <header>
        <div class="header-logo">
            <div class="logo-container">
                <img src="{{ asset('images/logo.jpg') }}" alt="FABEC Logo" class="logo">
            </div>
            <p class="portal-name">FABEC Investiment Limited</p>
        </div>
        <nav>
            <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
            <a href="{{ route('profile.show') }}"><i class="fas fa-user-astronaut"></i> Profile</a>
            <a href="{{ route('profile.change_password') }}"><i class="fas fa-key"></i> Change Password</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="logout-button"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </nav>
        <div class="date-container">
            <p><i class="far fa-calendar-alt"></i> Today is <span class="date-display" id="date"></span></p>
        </div>
    </header>

    <section class="hero">
        <h1>Welcome to FABEC Operation Portal</h1>
        <p>Centralized hub for Quality FABEC Request Operations and Management, employee resources and strategic tools.</p>
    </section>

    <main>
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <ul style="margin: 0; padding-left: 1.2rem;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- dynamic content injected via yield -->
        @yield('content')

        <!-- default cards section -->
        <div class="cards">
            <!-- Card 1: Flow Manager -->
            <div class="card">
                <i class="fas fa-chart-line"></i>
                <h2>Flow Manager</h2>
                <p>Live traffic overview, sector loads and real-time capacity.</p>
                <a href="{{ url('/flow-manager') }}">
                    Access Dashboard <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <!-- Card 2: e-Requests -->
            <div class="card">
                <i class="fas fa-file-alt"></i>
                <h2>e-Requests</h2>
                <p>Submit time-off, equipment, or access requests instantly.</p>
                <a href="{{ url('/cash_request') }}">
                    New Request <i class="fas fa-pen-alt"></i>
                </a>
            </div>
            
            <!-- Card 3: Report Generation -->
            <div class="card">
                <i class="fas fa-print"></i>
                <h2>Report Generation</h2>
                <p>Generate and download reports in various formats for analysis and record keeping.</p>
                <a href="{{ route('reports.index') }}">
                    Generate Reports <i class="fas fa-file-alt"></i>
                </a>
            </div>
            
            <!-- Card 4: Operations Support -->
            <div class="card">
                <i class="fas fa-phone-alt"></i>
                <h2>Operations Support</h2>
                <p>24/7 contact list, incident reporting & documentation.</p>
                <a href="{{ url('/fabec/operations-support') }}">
                    Contact Center <i class="fas fa-headset"></i>
                </a>
            </div>
        </div>
    </main>

    <footer>
        <i class="far fa-copyright"></i> {{ date('Y') }} FABEC — Investiment Limited. All rights reserved. 
        <span style="opacity:0.7;">| Secure Operational Environment</span>
    </footer>

    <script>
        // live date update
        const dateElem = document.getElementById("date");
        if (dateElem) {
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            dateElem.textContent = new Date().toLocaleDateString(undefined, options);
        }

        console.log("FABEC Portal Ready | Modern Interface Active");
    </script>
</body>
</html>