<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <title>FABEC Operations Portal | Secure Access</title>

    <!-- Prevent caching of this login page -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <!-- Google Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <style>
        /* ================================================================
               1.  RESET & BASE
               ================================================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            /* --- Dimensions --- */
            --card-max-width: 520px;
            --card-padding: clamp(1.25rem, 4vw, 2.5rem);
            --card-radius: clamp(1.5rem, 4vw, 2.5rem);
            --input-height: clamp(48px, 6vh, 60px);
            --logo-size: clamp(72px, 12vw, 110px);
            --shape-size: clamp(200px, 40vw, 500px);

            /* --- Typography --- */
            --font-base: clamp(0.875rem, 1.2vw, 1rem);
            --font-heading: clamp(1.4rem, 3vw, 2rem);
            --font-sub: clamp(0.7rem, 1vw, 0.85rem);

            /* --- Spacing --- */
            --gap-sm: clamp(0.5rem, 1vh, 0.75rem);
            --gap-md: clamp(1rem, 2vh, 1.5rem);
            --gap-lg: clamp(1.5rem, 3vh, 2.5rem);

            /* --- Colors --- */
            --color-primary: #0ea5e9;
            --color-primary-dark: #0284c7;
            --color-primary-darker: #1e3a8a;
            --color-accent: #38bdf8;
            --color-text-light: #f0f9ff;
            --color-text-muted: #8bb5e0;
            --color-text-dim: #6c8fb3;
            --color-border: rgba(0, 255, 255, 0.2);
            --color-border-hover: rgba(0, 255, 255, 0.35);
            --color-bg-card: rgba(15, 30, 55, 0.7);
            --color-bg-input: rgba(2, 10, 22, 0.75);
            --color-error-bg: rgba(220, 38, 38, 0.2);
            --color-error-text: #ffe0e0;
            --shadow-card: 0 30px 50px -20px rgba(0, 0, 0, 0.6),
                0 0 0 1px var(--color-border);
            --shadow-card-hover: 0 35px 55px -18px rgba(0, 150, 255, 0.3),
                0 0 0 1px var(--color-border-hover);
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: radial-gradient(ellipse at 20% 30%, #0a0f1e, #03060e);
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(0.75rem, 2vw, 1.5rem);
            position: relative;
            overflow-x: hidden;
        }

        /* ================================================================
               2.  BACKGROUND – Grid & Floating Shapes
               ================================================================ */

        /* --- Grid overlay --- */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(0, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 255, 255, 0.03) 1px, transparent 1px);
            background-size: clamp(24px, 5vw, 44px) clamp(24px, 5vw, 44px);
            pointer-events: none;
            z-index: 0;
        }

        /* --- Floating blobs --- */
        .bg-shape {
            position: fixed;
            z-index: 0;
            filter: blur(80px);
            border-radius: 50%;
            opacity: 0.35;
            animation: floatAround 24s infinite alternate ease-in-out;
            will-change: transform;
            pointer-events: none;
        }

        .shape-1 {
            width: var(--shape-size);
            height: var(--shape-size);
            background: radial-gradient(circle, #0891b2, #3b82f6);
            top: -10%;
            left: -8%;
            animation-duration: 22s;
        }

        .shape-2 {
            width: calc(var(--shape-size) * 1.15);
            height: calc(var(--shape-size) * 1.15);
            background: radial-gradient(circle, #2563eb, #6366f1);
            bottom: -12%;
            right: -10%;
            animation-duration: 30s;
        }

        .shape-3 {
            width: calc(var(--shape-size) * 0.75);
            height: calc(var(--shape-size) * 0.75);
            background: radial-gradient(circle, #14b8a6, #0284c7);
            top: 45%;
            left: 70%;
            animation-duration: 20s;
            opacity: 0.25;
        }

        @keyframes floatAround {
            0% {
                transform: translate(0, 0) scale(1);
            }
            100% {
                transform: translate(clamp(20px, 3vw, 50px), clamp(15px, 2vw, 40px)) scale(1.2);
            }
        }

        /* ================================================================
               3.  AUTH CARD
               ================================================================ */
        .auth-card {
            position: relative;
            z-index: 20;
            width: 100%;
            max-width: var(--card-max-width);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            background: linear-gradient(145deg,
                    rgba(15, 30, 55, 0.7) 0%,
                    rgba(5, 12, 24, 0.75) 100%);
            border-radius: var(--card-radius);
            padding: var(--card-padding);
            padding-bottom: calc(var(--card-padding) * 1.3);
            box-shadow: var(--shadow-card);
            border: 1px solid var(--color-border);
            transition: all 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            animation: floatUp 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        @media (hover: hover) {
            .auth-card:hover {
                box-shadow: var(--shadow-card-hover);
                transform: translateY(-3px);
            }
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

        /* ================================================================
               4.  LOGO
               ================================================================ */
        .logo-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: var(--gap-md);
        }

        .logo-frame {
            background: rgba(0, 30, 50, 0.5);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            width: var(--logo-size);
            height: var(--logo-size);
            border-radius: clamp(18px, 3vw, 30px);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 255, 255, 0.4);
            transition: transform 0.25s ease, border-color 0.25s ease;
            overflow: hidden;
            padding: clamp(6px, 1vw, 10px);
            flex-shrink: 0;
        }

        .logo-frame img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: clamp(12px, 2vw, 20px);
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.3));
        }

        @media (hover: hover) {
            .logo-frame:hover {
                transform: scale(1.02);
                border-color: rgba(0, 255, 255, 0.7);
            }
        }

        /* ================================================================
               5.  BRAND / HEADER
               ================================================================ */
        .brand {
            text-align: center;
            margin-bottom: var(--gap-lg);
        }

        .brand h1 {
            font-size: var(--font-heading);
            font-weight: 700;
            letter-spacing: -0.3px;
            background: linear-gradient(135deg, #ffffff, #b3e4ff);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 0.2rem;
            line-height: 1.2;
        }

        .brand p {
            font-size: var(--font-sub);
            color: var(--color-text-muted);
            opacity: 0.85;
            font-weight: 500;
            letter-spacing: 0.3px;
            line-height: 1.4;
        }

        .badge-op {
            display: inline-block;
            font-size: clamp(0.6rem, 0.9vw, 0.7rem);
            background: rgba(0, 200, 255, 0.15);
            padding: 0.2rem clamp(0.5rem, 1vw, 0.8rem);
            border-radius: 50px;
            margin-top: 0.5rem;
            color: #88ddff;
            font-weight: 500;
            letter-spacing: 0.2px;
        }

        .badge-op i {
            margin-right: 4px;
        }

        /* ================================================================
               6.  FORM – Groups, Labels, Inputs
               ================================================================ */
        .form-group {
            margin-bottom: var(--gap-md);
            position: relative;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: var(--font-sub);
            font-weight: 600;
            margin-bottom: clamp(4px, 0.6vh, 8px);
            color: #e0f2fe;
            letter-spacing: 0.2px;
        }

        .form-group label i {
            font-size: 0.85em;
            color: var(--color-accent);
        }

        /* --- Input with icon --- */
        .input-icon {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon i:first-child {
            position: absolute;
            left: clamp(14px, 2vw, 20px);
            color: #5b8cbc;
            font-size: clamp(0.95rem, 1.2vw, 1.1rem);
            transition: color 0.2s ease;
            pointer-events: none;
            z-index: 2;
        }

        .input-icon input {
            width: 100%;
            height: var(--input-height);
            background: var(--color-bg-input);
            border: 1px solid rgba(56, 189, 248, 0.3);
            /* right padding: extra room for the toggle eye button */
            padding: 0 clamp(44px, 6vw, 54px) 0 clamp(42px, 6vw, 52px);
            border-radius: 2rem;
            font-size: var(--font-base);
            font-family: 'Inter', monospace;
            color: var(--color-text-light);
            transition: all 0.25s ease;
            outline: none;
            font-weight: 500;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            min-height: var(--input-height);
        }

        .input-icon input::placeholder {
            color: var(--color-text-dim);
            font-weight: 400;
            font-size: clamp(0.75rem, 1vw, 0.85rem);
        }

        .input-icon input:focus {
            border-color: var(--color-primary);
            background: rgba(12, 30, 50, 0.9);
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.2);
            transform: scale(1.01);
        }

        /* --- Password toggle – always on the right --- */
        .input-icon .toggle-pass {
            position: absolute;
            right: clamp(12px, 1.8vw, 18px);
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--color-text-dim);
            z-index: 5;
            font-size: clamp(0.95rem, 1.2vw, 1.1rem);
            transition: color 0.2s ease;
            padding: 6px;
            border-radius: 50%;
            background: transparent;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            width: clamp(32px, 4vw, 40px);
            height: clamp(32px, 4vw, 40px);
        }

        .input-icon .toggle-pass:hover {
            color: var(--color-accent);
            background: rgba(56, 189, 248, 0.08);
        }

        .input-icon .toggle-pass:focus-visible {
            outline: 2px solid var(--color-accent);
            outline-offset: 2px;
        }

        /* ================================================================
               7.  FORM EXTRAS – Remember me + Forgot link
               ================================================================ */
        .form-extras {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: clamp(0.4rem, 1vh, 0.8rem);
            margin: 0.3rem 0 var(--gap-lg);
            font-size: var(--font-sub);
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: clamp(6px, 1vw, 10px);
            cursor: pointer;
            color: #bbd7fb;
            font-weight: 500;
            font-size: inherit;
            user-select: none;
        }

        .checkbox input[type="checkbox"] {
            width: clamp(16px, 2vw, 20px);
            height: clamp(16px, 2vw, 20px);
            accent-color: var(--color-primary);
            cursor: pointer;
            flex-shrink: 0;
        }

        .forgot-link {
            color: #7ab7e0;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            font-size: inherit;
            border-bottom: 1px solid transparent;
            white-space: nowrap;
        }

        .forgot-link i {
            margin-right: 4px;
            font-size: 0.85em;
        }

        @media (hover: hover) {
            .forgot-link:hover {
                color: #b9e2ff;
                border-bottom-color: var(--color-primary);
            }
        }

        /* ================================================================
               8.  LOGIN BUTTON
               ================================================================ */
        .btn-login {
            width: 100%;
            height: var(--input-height);
            min-height: var(--input-height);
            background: linear-gradient(105deg, #0284c7, #2563eb, #1e3a8a);
            background-size: 200% auto;
            border: none;
            border-radius: 3rem;
            font-weight: 700;
            font-size: var(--font-base);
            font-family: 'Inter', sans-serif;
            color: #fff;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(8px, 1.5vw, 14px);
            box-shadow: 0 8px 20px -6px #0369a180;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            padding: 0 1.5rem;
        }

        .btn-login i {
            font-size: 1rem;
            transition: transform 0.2s ease;
        }

        @media (hover: hover) {
            .btn-login:hover {
                background-position: right center;
                transform: translateY(-2px);
                box-shadow: 0 16px 28px -10px #1e3a8a;
            }
        }

        .btn-login:active {
            transform: translateY(1px);
        }

        .btn-login:focus-visible {
            outline: 2px solid var(--color-accent);
            outline-offset: 3px;
        }

        /* --- Ripple effect --- */
        .ripple-effect {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: scale(0);
            animation: rippleAnim 0.5s linear;
            pointer-events: none;
        }

        @keyframes rippleAnim {
            0% {
                transform: scale(0);
                opacity: 0.6;
            }
            100% {
                transform: scale(14);
                opacity: 0;
            }
        }

        /* ================================================================
               9.  ERROR LIST
               ================================================================ */
        .error-list {
            margin-top: var(--gap-md);
            background: var(--color-error-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 2rem;
            padding: clamp(0.6rem, 1.2vh, 0.9rem) clamp(1rem, 2vw, 1.5rem);
            list-style: none;
            border-left: 4px solid #f87171;
        }

        .error-list li {
            color: var(--color-error-text);
            font-size: var(--font-sub);
            margin: 0.2rem 0;
            display: flex;
            align-items: center;
            gap: 10px;
            line-height: 1.4;
        }

        .error-list li i {
            font-size: 0.75rem;
            color: #fca5a5;
            flex-shrink: 0;
        }

        /* ================================================================
               10. PORTAL HINT (footer)
               ================================================================ */
        .portal-hint {
            text-align: center;
            margin-top: var(--gap-lg);
            color: #7c9bc2;
            font-size: var(--font-sub);
            font-weight: 500;
            line-height: 1.5;
        }

        .portal-hint i {
            margin-right: 4px;
        }

        .portal-hint a {
            color: #7ab7e0;
            font-weight: 700;
            text-decoration: none;
            margin-left: 4px;
            transition: 0.2s;
            border-bottom: 1px dotted var(--color-accent);
            display: inline-block;
        }

        @media (hover: hover) {
            .portal-hint a:hover {
                color: #fff;
                border-bottom-color: #fff;
            }
        }

        /* ================================================================
               11. ACCESSIBILITY – Focus-visible
               ================================================================ */
        input:focus-visible,
        button:focus-visible,
        a:focus-visible,
        .checkbox input:focus-visible {
            outline: 2px solid var(--color-accent);
            outline-offset: 2px;
        }

        /* ================================================================
               12. RESPONSIVE TWEAKS
               ================================================================ */

        /* --- Small phones (≤ 400px) --- */
        @media (max-width: 400px) {
            .form-extras {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            .forgot-link {
                white-space: normal;
            }
            .brand h1 {
                font-size: clamp(1.2rem, 5vw, 1.5rem);
            }
            .auth-card {
                padding: 1rem;
                padding-bottom: 1.5rem;
                border-radius: 1.5rem;
            }
            .logo-frame {
                width: 64px;
                height: 64px;
            }
            .input-icon input {
                padding-left: 38px;
                padding-right: 42px;
                font-size: 0.85rem;
            }
            .input-icon i:first-child {
                left: 14px;
                font-size: 0.9rem;
            }
            .input-icon .toggle-pass {
                right: 10px;
                font-size: 0.85rem;
                width: 32px;
                height: 32px;
            }
            .btn-login {
                font-size: 0.9rem;
                height: 48px;
                min-height: 48px;
            }
            .error-list {
                padding: 0.5rem 0.8rem;
            }
            .error-list li {
                font-size: 0.7rem;
            }
        }

        /* --- Tablets & small laptops (521px – 820px) --- */
        @media (min-width: 521px) and (max-width: 820px) {
            :root {
                --card-max-width: 480px;
                --card-padding: 2rem;
            }
            .brand h1 {
                font-size: 1.7rem;
            }
            .logo-frame {
                width: 90px;
                height: 90px;
            }
        }

        /* --- Large screens (≥ 1200px) --- */
        @media (min-width: 1200px) {
            :root {
                --card-max-width: 540px;
                --card-padding: 2.8rem;
            }
            .auth-card {
                backdrop-filter: blur(22px);
                -webkit-backdrop-filter: blur(22px);
            }
            .brand h1 {
                font-size: 2.1rem;
            }
            .logo-frame {
                width: 110px;
                height: 110px;
            }
        }

        /* --- Very tall screens (foldables, tall phones) --- */
        @media (min-height: 800px) and (max-width: 500px) {
            .auth-card {
                padding-top: clamp(1.5rem, 4vh, 2.5rem);
                padding-bottom: clamp(1.8rem, 5vh, 3rem);
            }
            .brand {
                margin-bottom: 2rem;
            }
            .form-group {
                margin-bottom: 1.2rem;
            }
            .portal-hint {
                margin-top: 2rem;
            }
        }

        /* --- Short screens (landscape phones) --- */
        @media (max-height: 600px) and (orientation: landscape) {
            body {
                padding: 0.5rem 1rem;
                align-items: flex-start;
                padding-top: 1rem;
            }
            .auth-card {
                padding: 1rem 1.5rem 1.2rem;
                max-width: 480px;
                border-radius: 1.5rem;
            }
            .logo-wrapper {
                margin-bottom: 0.5rem;
            }
            .logo-frame {
                width: 56px;
                height: 56px;
                border-radius: 16px;
                padding: 4px;
            }
            .brand {
                margin-bottom: 0.8rem;
            }
            .brand h1 {
                font-size: 1.2rem;
            }
            .brand p {
                font-size: 0.65rem;
            }
            .badge-op {
                font-size: 0.5rem;
                padding: 0.1rem 0.5rem;
                margin-top: 0.2rem;
            }
            .form-group {
                margin-bottom: 0.6rem;
            }
            .form-group label {
                font-size: 0.65rem;
                margin-bottom: 3px;
            }
            .input-icon input {
                height: 38px;
                min-height: 38px;
                padding-left: 34px;
                padding-right: 40px;
                font-size: 0.8rem;
            }
            .input-icon i:first-child {
                left: 12px;
                font-size: 0.8rem;
            }
            .input-icon .toggle-pass {
                right: 8px;
                font-size: 0.8rem;
                width: 30px;
                height: 30px;
                padding: 4px;
            }
            .form-extras {
                margin: 0.2rem 0 0.8rem;
                font-size: 0.65rem;
                gap: 0.3rem;
            }
            .checkbox input[type="checkbox"] {
                width: 14px;
                height: 14px;
            }
            .btn-login {
                height: 40px;
                min-height: 40px;
                font-size: 0.8rem;
                gap: 8px;
            }
            .portal-hint {
                margin-top: 0.8rem;
                font-size: 0.65rem;
            }
            .error-list {
                margin-top: 0.6rem;
                padding: 0.3rem 0.8rem;
            }
            .error-list li {
                font-size: 0.6rem;
            }
        }

        /* ================================================================
               13. PRINT STYLES
               ================================================================ */
        @media print {
            body {
                background: #fff !important;
                padding: 1rem !important;
            }
            .bg-shape {
                display: none !important;
            }
            .auth-card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
                background: #fff !important;
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }
            .brand h1 {
                color: #111 !important;
                background: none !important;
                -webkit-background-clip: unset !important;
                background-clip: unset !important;
            }
            .brand p,
            .badge-op,
            .portal-hint,
            .form-extras,
            .error-list {
                color: #333 !important;
            }
            .btn-login {
                background: #2563eb !important;
                color: #fff !important;
            }
            .input-icon input {
                border-color: #aaa !important;
                background: #f5f5f5 !important;
                color: #111 !important;
            }
            .logo-frame {
                border-color: #aaa !important;
                background: #eee !important;
            }
            .forgot-link {
                color: #2563eb !important;
            }
        }

        /* ================================================================
               14. REDUCED MOTION
               ================================================================ */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            .auth-card {
                animation: none !important;
            }
            .bg-shape {
                animation: none !important;
            }
            .btn-login .ripple-effect {
                display: none !important;
            }
        }

        /* ================================================================
               15. DARK MODE PREFERENCE – keep our dark theme
               ================================================================ */
        @media (prefers-color-scheme: light) {
            body {
                background: radial-gradient(ellipse at 20% 30%, #0a0f1e, #03060e);
            }
        }
    </style>
</head>

<body>
    <!-- ===== BACKGROUND SHAPES ===== -->
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>
    <div class="bg-shape shape-3"></div>

    <!-- ===== AUTH CARD ===== -->
    <div class="auth-card">

        <!-- Logo -->
        <div class="logo-wrapper">
            <div class="logo-frame">
                <img src="{{ asset('images/logo.jpg') }}" alt="FABEC Logo" />
            </div>
        </div>

        <!-- Brand -->
        <div class="brand">
            <h1>FABEC Operations Portal</h1>
            <p>Secure access &bull; Cash Request Operation &amp; Flow Management</p>
            <div class="badge-op"><i class="fas fa-shield-alt"></i> Operational Environment</div>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <!-- Email -->
            <div class="form-group">
                <label><i class="fas fa-id-card"></i> Email or Username</label>
                <div class="input-icon">
                    <i class="fas fa-user-astronaut"></i>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="operations@fabec.int or username" autocomplete="email" />
                </div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label><i class="fas fa-fingerprint"></i> Password</label>
                <div class="input-icon">
                    <i class="fas fa-lock-keyhole"></i>
                    <input type="password" name="password" required placeholder="Enter your secure password"
                    autocomplete="current-password" id="passwordField" />
                    <button type="button" class="toggle-pass" id="togglePass" aria-label="Toggle password visibility">
                        <i class="fas fa-eye-slash"></i>
                    </button>
                </div>
            </div>

            <!-- Extras -->
            <div class="form-extras">
                <label class="checkbox">
                    <input type="checkbox" name="remember" id="remember" />
                    <span>Keep me signed in</span>
                </label>
                <a href="#" class="forgot-link"><i class="fas fa-question-circle"></i> Reset credentials</a>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-login" id="loginBtn">
                <i class="fas fa-arrow-right-to-bracket"></i> Access Dashboard
            </button>

            <!-- Errors -->
            @if($errors->any())
            <ul class="error-list">
                @foreach($errors->all() as $error)
                <li><i class="fas fa-circle-exclamation"></i> {{ $error }}</li>
                @endforeach
            </ul>
            @endif

            <!-- Footer -->
            <div class="portal-hint">
                <i class="fas fa-headset"></i> Need assistance?
                <a href="#"><i class="fas fa-life-ring"></i> Contact Operations Support</a>
            </div>
        </form>
    </div>

    <!-- ================================================================
    JAVASCRIPT
    ================================================================ -->
    <script>
        (function() {
            'use strict';

            /* ----------------------------------------------------------------
               1. Redirect already authenticated users
               ---------------------------------------------------------------- */
            @auth
                window.location.replace("{{ route('dashboard') }}");
                return;
            @endauth

            /* ----------------------------------------------------------------
               2. History – prevent back to dashboard after logout
               ---------------------------------------------------------------- */
            function ensureLoginHistory() {
                window.history.replaceState(null, null, window.location.href);
                window.history.pushState(null, null, window.location.href);
            }

            ensureLoginHistory();

            window.addEventListener('pageshow', function(event) {
                if (event.persisted) ensureLoginHistory();
            });

            window.addEventListener('popstate', ensureLoginHistory);

            /* ----------------------------------------------------------------
               3. Password visibility toggle
               ---------------------------------------------------------------- */
            const passwordField = document.getElementById('passwordField');
            const toggleBtn = document.getElementById('togglePass');
            let isVisible = false;

            if (passwordField && toggleBtn) {
                toggleBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    isVisible = !isVisible;
                    passwordField.type = isVisible ? 'text' : 'password';
                    const icon = toggleBtn.querySelector('i');
                    if (icon) {
                        icon.className = isVisible ? 'fas fa-eye' : 'fas fa-eye-slash';
                    }
                    toggleBtn.setAttribute('aria-label', isVisible ? 'Hide password' :
                        'Show password');
                });
            }

            /* ----------------------------------------------------------------
               4. Ripple effect on login button
               ---------------------------------------------------------------- */
            const btn = document.getElementById('loginBtn');
            if (btn) {
                btn.addEventListener('click', function(e) {
                    const rect = this.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const ripple = document.createElement('span');
                    ripple.className = 'ripple-effect';
                    ripple.style.left = x + 'px';
                    ripple.style.top = y + 'px';
                    this.appendChild(ripple);
                    setTimeout(() => ripple.remove(), 500);
                });
            }

            /* ----------------------------------------------------------------
               5. Smooth placeholder handling for iOS / older browsers
               ---------------------------------------------------------------- */
            document.querySelectorAll('input').forEach(function(input) {
                input.addEventListener('focus', function() {
                    this.closest('.input-icon')?.querySelector('i:first-child')?.style
                        .setProperty('color', '#38bdf8');
                });
                input.addEventListener('blur', function() {
                    if (!this.value) {
                        this.closest('.input-icon')?.querySelector('i:first-child')?.style
                            .setProperty('color', '#5b8cbc');
                    }
                });
                if (input.value) {
                    input.closest('.input-icon')?.querySelector('i:first-child')?.style
                        .setProperty('color', '#38bdf8');
                }
            });

        })();
    </script>
</body>
</html>