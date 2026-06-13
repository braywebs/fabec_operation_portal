<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FABEC Admin Portal</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <div class="header-top">
            <div class="logo-brand">
                <div class="logo-oval">
                    <img src="{{ asset('images/logo.jpg') }}" alt="FABEC Logo">
                </div>
                <div class="brand-info">
                    <h2>FABEC</h2>
                    <span>Operation Portal</span>
                </div>
            </div>
            
            <div class="date-card">
                <div class="date-icon">📅</div>
                <div class="date-details">
                    <span class="date-label">Today</span>
                    <span class="date-value" id="date"></span>
                </div>
            </div>
        </div>

        <div class="header-bottom">
            <nav class="nav-menu">
                <a href="/admin" class="nav-link">
                    <span>🏠</span> Dashboard
                </a>
                <a href="/manage_roles" class="nav-link">
                    <span>👥</span> Role Management
                </a>
                <a href="/manage_users" class="nav-link">
                    <span>👥</span> User Management
                </a>
                <a href="/manage_employees" class="nav-link">
                    <span>💼</span> Employee Management
                </a>
                <a href="/manage_cash_requests" class="nav-link">
                    <span>💰</span> Request Management
                </a>
                <a href="/change_password" class="nav-link">
                    <span>🔐</span> Change Password
                </a>
            </nav>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <span>🚪</span> Logout
                </button>
            </form>
        </div>
    </header>

    <div class="hero-wrapper">
        <div class="hero-badge">Admin Dashboard</div>
        <h1>Welcome to FABEC Portal</h1>
        <p>Manage employees, cash requests, and system reports efficiently</p>
    </div>

    <main class="main-container">
        @yield('content')
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; {{ date('Y') }} FABEC. All rights reserved.</p>
            <div class="footer-nav">
                <a href="#">Help Center</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Contact Support</a>
            </div>
        </div>
    </footer>

    <script>
        const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById("date").textContent = new Date().toLocaleDateString('en-US', dateOptions);
    </script>
</body>

</html>