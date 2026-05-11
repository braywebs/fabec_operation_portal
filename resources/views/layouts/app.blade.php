<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FABEC Operation Portal</title>
    <link rel="stylesheet" href="{{ asset('css/default.css') }}">
</head>

<body>
    <header>
        <div class="header-logo">
            <img src="{{ asset('images/logo.jpg') }}" alt="FABEC Logo" class="logo">
            <p class="portal-name">FABEC Operation Portal</p>
        </div>
        <nav>
            <a href="#">Home</a>
            <a href="{{route('profile')}}">Profile</a>
            <a href="/change_password">Change Password</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </nav>

        <div class="date-container">
            <p>Today is <span class="date-display" id="date"></span></p>
        </div>
    </header>

    <section class="hero">
        <h1>Welcome to FABEC Employee Portal</h1>
        <p>Access your tools, requests, and resources easily.</p>
    </section>

    <main>
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 1.5rem;">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <footer>
        &copy; {{ date('Y') }} FABEC. All rights reserved.
    </footer>

    <script>
        document.getElementById("date").textContent = new Date().toDateString();
    </script>
</body>

</html>