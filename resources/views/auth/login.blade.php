<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>FABEC Operations Portal | Secure Access</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: radial-gradient(ellipse at 20% 30%, #0a0f1e, #03060e);
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow-x: hidden;
        }

        /* animated grid pattern (tech/operations vibe) */
        body::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        /* floating orbs with operations colors (cyan & deep blue) */
        .bg-shape {
            position: absolute;
            z-index: 0;
            filter: blur(80px);
            opacity: 0.35;
            border-radius: 50%;
            animation: floatAround 24s infinite alternate ease-in-out;
        }

        .shape-1 {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, #0891b2, #3b82f6);
            top: -150px;
            left: -100px;
        }

        .shape-2 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, #2563eb, #6366f1);
            bottom: -180px;
            right: -120px;
            animation-duration: 30s;
        }

        .shape-3 {
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, #14b8a6, #0284c7);
            top: 50%;
            left: 75%;
            animation-duration: 20s;
            opacity: 0.25;
        }

        @keyframes floatAround {
            0% {
                transform: translate(0, 0) scale(1);
            }
            100% {
                transform: translate(50px, 40px) scale(1.25);
            }
        }

        /* main glass card - premium operational dashboard style */
        .auth-card {
            position: relative;
            z-index: 20;
            width: 100%;
            max-width: 500px;
            backdrop-filter: blur(18px);
            background: rgba(8, 20, 40, 0.55);
            background: linear-gradient(145deg, rgba(15, 30, 55, 0.7) 0%, rgba(5, 12, 24, 0.75) 100%);
            border-radius: 2rem;
            padding: 2.2rem 2rem 2.8rem;
            box-shadow: 0 30px 50px -20px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(0, 255, 255, 0.15);
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            animation: floatUp 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            border: 1px solid rgba(0, 255, 255, 0.2);
        }

        @keyframes floatUp {
            0% {
                opacity: 0;
                transform: translateY(35px) scale(0.96);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .auth-card:hover {
            box-shadow: 0 35px 55px -18px rgba(0, 150, 255, 0.3), 0 0 0 1px rgba(0, 255, 255, 0.35);
            transform: translateY(-3px);
        }

        /* logo container - professional with shine */
        .logo-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 1.25rem;
        }

        .logo-frame {
            background: rgba(0, 30, 50, 0.5);
            backdrop-filter: blur(4px);
            width: 100px;
            height: 100px;
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 255, 255, 0.4);
            transition: transform 0.25s ease;
            overflow: hidden;
            padding: 8px;
        }

        .logo-frame img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 20px;
            filter: drop-shadow(0 2px 6px rgba(0,0,0,0.3));
        }

        .logo-frame:hover {
            transform: scale(1.02);
            border-color: rgba(0, 255, 255, 0.7);
        }

        /* brand text */
        .brand {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand h1 {
            font-size: 1.9rem;
            font-weight: 700;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, #FFFFFF, #b3e4ff);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 0.3rem;
        }

        .brand p {
            font-size: 0.85rem;
            color: #8bb5e0;
            opacity: 0.85;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        /* form styling */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: #e0f2fe;
            letter-spacing: 0.2px;
        }

        .form-group label i {
            font-size: 0.85rem;
            color: #38bdf8;
        }

        .input-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon i {
            position: absolute;
            left: 18px;
            color: #5b8cbc;
            font-size: 1.1rem;
            transition: color 0.2s ease;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            background: rgba(2, 10, 22, 0.75);
            border: 1px solid rgba(56, 189, 248, 0.3);
            padding: 14px 18px 14px 48px;
            border-radius: 2rem;
            font-size: 0.95rem;
            font-family: 'Inter', monospace;
            color: #f0f9ff;
            transition: all 0.25s ease;
            outline: none;
            font-weight: 500;
            backdrop-filter: blur(4px);
        }

        .form-group input::placeholder {
            color: #6c8fb3;
            font-weight: 400;
            font-size: 0.85rem;
        }

        .form-group input:focus {
            border-color: #0ea5e9;
            background: rgba(12, 30, 50, 0.9);
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.2);
            transform: scale(1.01);
        }

        /* extras row */
        .form-extras {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 0.5rem 0 2rem;
            font-size: 0.8rem;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: #bbd7fb;
        }

        .checkbox input {
            width: 16px;
            height: 16px;
            accent-color: #0ea5e9;
            cursor: pointer;
        }

        .forgot-link {
            color: #7ab7e0;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            font-size: 0.8rem;
            border-bottom: 1px solid transparent;
        }

        .forgot-link:hover {
            color: #b9e2ff;
            border-bottom-color: #0ea5e9;
        }

        /* login button - operations gradient */
        .btn-login {
            width: 100%;
            background: linear-gradient(105deg, #0284c7, #2563eb, #1e3a8a);
            background-size: 200% auto;
            border: none;
            padding: 14px 0;
            border-radius: 3rem;
            font-weight: 700;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 8px 20px -6px #0369a180;
            letter-spacing: 0.5px;
        }

        .btn-login i {
            font-size: 1rem;
            transition: transform 0.2s ease;
        }

        .btn-login:hover {
            background-position: right center;
            transform: translateY(-2px);
            box-shadow: 0 16px 28px -10px #1e3a8a;
        }

        .btn-login:active {
            transform: translateY(1px);
        }

        /* error message elegant */
        .error-list {
            margin-top: 1.8rem;
            background: rgba(220, 38, 38, 0.2);
            backdrop-filter: blur(12px);
            border-radius: 2rem;
            padding: 0.8rem 1.3rem;
            list-style: none;
            border-left: 4px solid #f87171;
        }

        .error-list li {
            color: #ffe0e0;
            font-size: 0.8rem;
            margin: 0.3rem 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .error-list li i {
            font-size: 0.75rem;
            color: #fca5a5;
        }

        /* signup / portal hint */
        .portal-hint {
            text-align: center;
            margin-top: 2rem;
            color: #7c9bc2;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .portal-hint a {
            color: #7ab7e0;
            font-weight: 700;
            text-decoration: none;
            margin-left: 6px;
            transition: 0.2s;
            border-bottom: 1px dotted #38bdf8;
        }

        .portal-hint a:hover {
            color: white;
            border-bottom-color: white;
        }

        /* responsive touches */
        @media (max-width: 520px) {
            .auth-card {
                padding: 1.6rem;
                border-radius: 1.8rem;
            }
            .logo-frame {
                width: 80px;
                height: 80px;
                border-radius: 22px;
            }
            .brand h1 {
                font-size: 1.5rem;
            }
        }

        /* accessibility & focus */
        input:focus-visible, button:focus-visible {
            outline: 2px solid #38bdf8;
            outline-offset: 2px;
        }

        /* add a subtle pulse to portal badge */
        .badge-op {
            display: inline-block;
            font-size: 0.7rem;
            background: rgba(0, 200, 255, 0.15);
            padding: 0.2rem 0.6rem;
            border-radius: 50px;
            margin-top: 0.5rem;
            color: #88ddff;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- animated tech orbs -->
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>
    <div class="bg-shape shape-3"></div>

    <div class="auth-card">
        <div class="logo-wrapper">
            <div class="logo-frame">
                <!-- FABEC logo integration exactly as required -->
                <img src="{{ asset('images/logo.jpg') }}" alt="FABEC Logo" class="logo">
            </div>
        </div>
        <div class="brand">
            <h1>FABEC Operations Portal</h1>
            <p>Secure access • Air Traffic & Flow Management</p>
            <div class="badge-op"><i class="fas fa-shield-alt"></i> Operational Environment</div>
        </div>

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="form-group">
                <label><i class="fas fa-id-card"></i> Email or Username</label>
                <div class="input-icon">
                    <i class="fas fa-user-astronaut"></i>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="operations@fabec.int or username" autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-fingerprint"></i> Password</label>
                <div class="input-icon">
                    <i class="fas fa-lock-keyhole"></i>
                    <input type="password" name="password" required placeholder="Enter your secure password" autocomplete="current-password">
                </div>
            </div>

            <div class="form-extras">
                <label class="checkbox">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Keep me signed in</span>
                </label>
                <a href="#" class="forgot-link"><i class="fas fa-question-circle"></i> Reset credentials</a>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-arrow-right-to-bracket"></i> Access Dashboard
            </button>

            @if($errors->any())
            <ul class="error-list">
                @foreach($errors->all() as $error)
                <li><i class="fas fa-circle-exclamation"></i> {{$error}}</li>
                @endforeach
            </ul>
            @endif

            <div class="portal-hint">
                <i class="fas fa-headset"></i> Need assistance? 
                <a href="#"><i class="fas fa-life-ring"></i> Contact Operations Support</a>
            </div>
        </form>
    </div>

    <!-- interactive micro-interactions: password visibility + modern ripple (non-intrusive, backend-ready) -->
    <script>
        (function() {
            // password visibility toggle (user comfort)
            const addPasswordToggle = () => {
                const passwordField = document.querySelector('input[name="password"]');
                if(!passwordField) return;
                const wrapper = passwordField.closest('.input-icon');
                if(!wrapper) return;
                const toggleBtn = document.createElement('i');
                toggleBtn.className = 'fas fa-eye-slash';
                toggleBtn.style.position = 'absolute';
                toggleBtn.style.right = '18px';
                toggleBtn.style.top = '50%';
                toggleBtn.style.transform = 'translateY(-50%)';
                toggleBtn.style.cursor = 'pointer';
                toggleBtn.style.color = '#6c8fb3';
                toggleBtn.style.zIndex = '5';
                toggleBtn.style.fontSize = '1rem';
                toggleBtn.style.transition = '0.2s';
                wrapper.style.position = 'relative';
                wrapper.appendChild(toggleBtn);
                let isVisible = false;
                toggleBtn.addEventListener('click', () => {
                    isVisible = !isVisible;
                    if(isVisible) {
                        passwordField.type = 'text';
                        toggleBtn.className = 'fas fa-eye';
                        toggleBtn.style.color = '#38bdf8';
                    } else {
                        passwordField.type = 'password';
                        toggleBtn.className = 'fas fa-eye-slash';
                        toggleBtn.style.color = '#6c8fb3';
                    }
                });
            };
            addPasswordToggle();

            // subtle ripple effect on login button (delight)
            const btn = document.querySelector('.btn-login');
            if(btn) {
                btn.addEventListener('click', (e) => {
                    // only if the click is not just from validation, add visual ripple for better feedback
                    let ripple = document.createElement('span');
                    ripple.classList.add('ripple-effect');
                    ripple.style.position = 'absolute';
                    ripple.style.backgroundColor = 'rgba(255,255,255,0.5)';
                    ripple.style.borderRadius = '50%';
                    ripple.style.width = '20px';
                    ripple.style.height = '20px';
                    ripple.style.transform = 'scale(0)';
                    ripple.style.animation = 'rippleAnim 0.5s linear';
                    ripple.style.pointerEvents = 'none';
                    const rect = btn.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    btn.style.position = 'relative';
                    btn.style.overflow = 'hidden';
                    btn.appendChild(ripple);
                    setTimeout(() => ripple.remove(), 500);
                });
            }
            const styleRipple = document.createElement('style');
            styleRipple.innerText = `
                @keyframes rippleAnim {
                    0% { transform: scale(0); opacity: 0.6; }
                    100% { transform: scale(14); opacity: 0; }
                }
            `;
            document.head.appendChild(styleRipple);

            // add dynamic glow effect on card for modern operations look (already fine)
            // console log placeholder for any Laravel backend integration (preserves routes)
        })();
    </script>
</body>
</html>