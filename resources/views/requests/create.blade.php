@extends('layouts.app')

@section('content')
  <style>
      /* ============================================
    FABEC Operation Portal - Modern Glassmorphism Styles
    Petty Cash Request Form | Tech Vibe | Fully Responsive
    ============================================ */

  * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
  }

  body {
      font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', 'Helvetica Neue', sans-serif;
      background: radial-gradient(circle at 10% 20%, #0a0f1e, #030712);
      background-attachment: fixed;
      color: #eef2ff;
      line-height: 1.5;
      min-height: 100vh;
  }

  /* animated tech grid overlay */
  body::before {
      content: '';
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: 
          linear-gradient(rgba(0, 255, 255, 0.03) 1px, transparent 1px),
          linear-gradient(90deg, rgba(0, 255, 255, 0.03) 1px, transparent 1px);
      background-size: 48px 48px;
      pointer-events: none;
      z-index: 0;
  }

  /* floating animated orbs */
  .orb {
      position: fixed;
      border-radius: 50%;
      filter: blur(70px);
      opacity: 0.3;
      z-index: 0;
      animation: floatGlow 20s infinite alternate ease-in-out;
  }

  .orb-1 {
      width: 400px;
      height: 400px;
      background: radial-gradient(circle, #0891b2, #3b82f6);
      top: -150px;
      left: -100px;
  }

  .orb-2 {
      width: 500px;
      height: 500px;
      background: radial-gradient(circle, #8b5cf6, #ec489a);
      bottom: -200px;
      right: -120px;
      animation-duration: 28s;
  }

  .orb-3 {
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, #10b981, #06b6d4);
      top: 40%;
      right: 10%;
      animation-duration: 18s;
      opacity: 0.2;
  }

  @keyframes floatGlow {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(40px, 30px) scale(1.2); }
  }

  /* ============================================================
     BACK BUTTON
  ============================================================ */
  .back-button-container {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 1rem;
  }

  .btn-back {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 24px;
      background: rgba(108, 117, 125, 0.8);
      backdrop-filter: blur(10px);
      color: white;
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 12px;
      font-weight: 600;
      font-size: 0.9rem;
      text-decoration: none;
      transition: all 0.3s ease;
      cursor: pointer;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  }

  .btn-back:hover {
      background: rgba(90, 98, 104, 0.9);
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);
      color: white;
      text-decoration: none;
      border-color: rgba(255, 255, 255, 0.3);
  }

  .btn-back i {
      font-size: 1rem;
  }

  /* ========== FORM CONTAINER - Glass Morphism ========== */
  .form-container {
      position: relative;
      z-index: 10;
      background: rgba(15, 25, 45, 0.65);
      backdrop-filter: blur(16px);
      border-radius: 32px;
      border: 1px solid rgba(0, 255, 255, 0.2);
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
      padding: 2rem;
      max-width: 1200px;
      width: 95%;
      margin: 2rem auto;
      transition: all 0.3s ease;
  }

  .form-container:hover {
      transform: translateY(-5px);
      border-color: rgba(14, 165, 233, 0.5);
      box-shadow: 0 30px 60px -15px rgba(0, 160, 255, 0.3);
  }

  /* ========== HEADER SECTION ========== */
  .header {
      text-align: center;
      margin-bottom: 2rem;
      padding-bottom: 1.5rem;
      border-bottom: 1px solid rgba(0, 255, 255, 0.2);
      position: relative;
  }

  .header::after {
      content: '';
      position: absolute;
      bottom: -1px;
      left: 50%;
      transform: translateX(-50%);
      width: 120px;
      height: 2px;
      background: linear-gradient(90deg, transparent, #0ea5e9, #8b5cf6, #0ea5e9, transparent);
      border-radius: 2px;
  }

  .logo {
      max-width: 120px;
      margin-bottom: 15px;
      border-radius: 50%;
      box-shadow: 0 4px 20px rgba(0, 200, 255, 0.2);
      transition: all 0.3s ease;
      border: 2px solid rgba(14, 165, 233, 0.4);
  }

  .logo:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 30px rgba(14, 165, 233, 0.4);
      border-color: #0ea5e9;
  }

  h1 {
      font-size: clamp(1.6rem, 4vw, 2rem);
      font-weight: 800;
      background: linear-gradient(135deg, #FFFFFF, #a0e9ff, #8b5cf6);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      margin: 10px 0;
      letter-spacing: -0.3px;
  }

  .header-emoji {
      font-size: 1.8rem;
      display: inline-block;
      vertical-align: middle;
  }

  .header small {
      color: #7dd3fc;
      font-size: 0.75rem;
      letter-spacing: 0.5px;
      opacity: 0.8;
  }

  /* ========== ALERT MESSAGES - Modern Glass ========== */
  .alert {
      border-radius: 20px;
      padding: 1rem 1.5rem;
      margin-bottom: 1.8rem;
      backdrop-filter: blur(12px);
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
      animation: slideDown 0.3s ease-out;
  }

  @keyframes slideDown {
      from {
          opacity: 0;
          transform: translateY(-15px);
      }
      to {
          opacity: 1;
          transform: translateY(0);
      }
  }

  .alert-success {
      background: rgba(16, 185, 129, 0.15);
      border-left: 4px solid #10b981;
      color: #a7f3d0;
  }

  .alert-error {
      background: rgba(239, 68, 68, 0.15);
      border-left: 4px solid #ef4444;
      color: #fecaca;
  }

  .alert-error ul {
      margin: 0;
      padding-left: 1.2rem;
  }

  /* ========== FORM TABLE ========== */
  .form-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 16px;
  }

  .form-table td {
      padding: 0.75rem;
      vertical-align: top;
      background: rgba(0, 0, 0, 0.3);
      border-radius: 16px;
      transition: all 0.3s ease;
  }

  .form-table td:hover {
      background: rgba(20, 40, 65, 0.6);
      transform: translateX(4px);
  }

  strong {
      display: block;
      margin-bottom: 8px;
      color: #cbd5e6;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
  }

  .field-emoji {
      font-size: 1rem;
      margin-right: 6px;
      display: inline-block;
  }

  /* Required field indicator */
  strong:has(+ input[required])::after,
  strong:has(+ textarea[required])::after,
  strong:has(+ select[required])::after {
      content: '*';
      margin-left: 4px;
      color: #f43f5e;
      font-size: 14px;
  }

  /* ========== MODERN INPUT STYLES ========== */
  input[type="text"],
  input[type="date"],
  input[type="number"],
  input[type="email"],
  textarea,
  input[type="file"],
  select {
      width: 100%;
      font-size: 0.9rem;
      padding: 12px 16px;
      border: 1px solid rgba(56, 189, 248, 0.3);
      border-radius: 12px;
      background: rgba(0, 0, 0, 0.4);
      color: #eef2ff;
      transition: all 0.3s ease;
      font-family: inherit;
  }

  input, select, textarea {
      cursor: pointer;
  }

  select {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230ea5e9' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 12px center;
      background-size: 16px;
  }

  input::placeholder,
  textarea::placeholder {
      color: #6b8a9e;
  }

  input:focus,
  textarea:focus,
  select:focus {
      outline: none;
      border-color: #0ea5e9;
      box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2);
      background: rgba(10, 20, 35, 0.6);
      transform: translateY(-1px);
  }

  input:hover,
  textarea:hover,
  select:hover {
      border-color: #8b5cf6;
  }

  /* File input styling */
  input[type="file"] {
      padding: 10px;
      background: rgba(0, 0, 0, 0.3);
      cursor: pointer;
  }

  input[type="file"]::file-selector-button {
      padding: 8px 16px;
      border-radius: 8px;
      border: none;
      background: linear-gradient(135deg, #0ea5e9, #8b5cf6);
      color: white;
      cursor: pointer;
      transition: all 0.3s ease;
      font-weight: 500;
  }

  input[type="file"]::file-selector-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
  }

  textarea {
      resize: vertical;
      min-height: 100px;
  }

  /* ========== CONDITIONAL FIELDS ========== */
  .conditional-field {
      transition: all 0.3s ease;
  }

  .conditional-field.hidden {
      display: none;
  }

  /* ========== SUBMIT BUTTON - Premium Glass ========== */
  .submit-btn {
      display: block;
      width: 100%;
      padding: 16px 28px;
      font-size: 1rem;
      font-weight: 700;
      letter-spacing: 1.5px;
      color: white;
      background: linear-gradient(135deg, #0ea5e9, #8b5cf6, #ec489a);
      background-size: 200% 200%;
      border: none;
      border-radius: 40px;
      cursor: pointer;
      transition: all 0.4s ease;
      box-shadow: 0 8px 25px rgba(14, 165, 233, 0.3);
      text-transform: uppercase;
      position: relative;
      overflow: hidden;
      z-index: 1;
  }

  .submit-btn:hover {
      background-position: 100% 0;
      transform: translateY(-3px);
      box-shadow: 0 15px 35px rgba(14, 165, 233, 0.4);
      animation: gradientShift 0.8s ease infinite;
  }

  @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
  }

  .submit-btn::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transform: translate(-50%, -50%);
      transition: width 0.5s ease-out, height 0.5s ease-out;
      z-index: -1;
  }

  .submit-btn:hover::before {
      width: 400px;
      height: 400px;
  }

  .submit-btn:active {
      transform: translateY(0);
      transition: 0.05s;
  }

  .submit-btn.loading {
      pointer-events: none;
      position: relative;
      background-size: 200% 200%;
      animation: gradientShift 0.8s ease infinite;
  }

  .submit-btn.loading::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      animation: loadingShimmer 1.2s ease infinite;
  }

  @keyframes loadingShimmer {
      0% { left: -100%; }
      100% { left: 100%; }
  }

  .submit-btn .spinner-icon {
      display: inline-block;
      width: 18px;
      height: 18px;
      border: 2px solid white;
      border-top-color: transparent;
      border-radius: 50%;
      animation: spin 0.6s linear infinite;
      vertical-align: middle;
      margin-right: 8px;
  }

  @keyframes spin {
      to { transform: rotate(360deg); }
  }

  .submit-row {
      padding-top: 20px;
  }

  /* ========== INTERACTIVE HINTS & CHIPS ========== */
  .interactive-hint {
      font-size: 0.7rem;
      margin-top: 6px;
      color: #7ea6c2;
      display: flex;
      align-items: center;
      gap: 6px;
  }

  .interactive-hint i {
      font-size: 0.7rem;
      color: #0ea5e9;
  }

  .suggest-chip {
      display: inline-block;
      background: rgba(14, 165, 233, 0.15);
      border: 1px solid rgba(14, 165, 233, 0.3);
      border-radius: 50px;
      padding: 4px 12px;
      font-size: 0.7rem;
      margin-right: 6px;
      margin-top: 6px;
      cursor: pointer;
      transition: all 0.2s;
      font-weight: 500;
      color: #b9e6ff;
  }

  .suggest-chip:hover {
      background: linear-gradient(135deg, rgba(14, 165, 233, 0.3), rgba(139, 92, 246, 0.3));
      transform: translateY(-1px);
      border-color: #0ea5e9;
  }

  .sync-badge {
      background: rgba(14, 165, 233, 0.15);
      border: 1px solid rgba(14, 165, 233, 0.4);
      border-radius: 40px;
      font-size: 0.7rem;
      padding: 6px 14px;
      cursor: pointer;
      transition: all 0.2s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 500;
      color: #b9e6ff;
  }

  .sync-badge:hover {
      background: rgba(14, 165, 233, 0.3);
      color: white;
      transform: translateY(-1px);
  }

  .file-name-hint {
      font-size: 0.7rem;
      color: #0ea5e9;
      margin-top: 6px;
      display: inline-block;
      font-weight: 500;
      transition: 0.2s;
  }

  /* ========== FOOTER TEXT ========== */
  .footer-text {
      text-align: center;
      margin-top: 2rem;
      padding-top: 1.2rem;
      border-top: 1px solid rgba(0, 255, 255, 0.15);
      color: #6b8a9e;
      font-size: 0.7rem;
      letter-spacing: 0.5px;
  }

  /* ========== SCROLLBAR STYLING ========== */
  ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
  }

  ::-webkit-scrollbar-track {
      background: rgba(15, 25, 45, 0.8);
      border-radius: 10px;
  }

  ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #0ea5e9, #8b5cf6);
      border-radius: 10px;
  }

  ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, #38bdf8, #a78bfa);
  }

  /* ========== RESPONSIVE DESIGN ========== */
  @media (max-width: 768px) {
      .back-button-container {
          flex-direction: column;
      }
      
      .btn-back {
          width: 100%;
          justify-content: center;
      }
      
      .form-container {
          padding: 1.2rem;
          width: 98%;
          margin: 1rem auto;
      }

      .form-table td {
          display: block;
          width: 100%;
          margin-bottom: 12px;
          border-radius: 16px;
      }

      .form-table tr {
          display: block;
          margin-bottom: 0;
      }

      h1 {
          font-size: 1.4rem;
      }

      .header-emoji {
          font-size: 1.2rem;
      }

      .logo {
          max-width: 90px;
      }

      .submit-btn {
          padding: 14px 20px;
          font-size: 0.85rem;
      }

      .sync-badge {
          margin-top: 8px;
      }
  }

  @media (max-width: 480px) {
      .form-container {
          padding: 1rem;
      }

      .card {
          padding: 1rem;
      }

      .suggest-chip {
          font-size: 0.65rem;
          padding: 3px 10px;
      }

      .logo {
          max-width: 80px;
      }
  }

  /* ========== UTILITY CLASSES ========== */
  .text-gradient {
      background: linear-gradient(135deg, #fff, #0ea5e9);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
  }

  .glass-effect {
      background: rgba(15, 25, 45, 0.6);
      backdrop-filter: blur(12px);
      border: 1px solid rgba(0, 255, 255, 0.2);
  }

  ::selection {
      background: #0ea5e9;
      color: white;
  }

  html {
      scroll-behavior: smooth;
  }
  </style>

<section class="cards">
  <div class="form-container">
    <!-- ============================================================
         BACK BUTTON
    ============================================================ -->
    <div class="back-button-container">
        <a href="{{ route('hr.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="header">
      <img src="{{ asset('images/logo.jpg') }}" alt="FABEC Logo" class="logo"><br>
      <h1><span class="header-emoji">💰</span> PETTY CASH REQUEST FORM <span class="header-emoji">📋</span></h1><br>
      <small>FIL.IMS.SOP.FIN.PCRF | TSH (Tanzanian Shillings)</small>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-error">
      <ul style="margin: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <form action="{{ route('requests.store') }}" method="POST" enctype="multipart/form-data" id="requestForm">
      @csrf
      <table class="form-table">
        <!-- Row 1: Requester Name & Date -->
        <tr>
          <td>
            <strong><span class="field-emoji">👤</span> REQUESTER NAME</strong>
            <input type="text" name="request_name" id="request_name" 
                   value="{{ old('request_name', optional(auth()->user())->name ?? optional(auth()->user())->email ?? '') }}"
                   placeholder="Enter requester name" required>
            <div class="interactive-hint"><i class="fas fa-user-check"></i> Full name as per ID</div>
          </td>
          <td>
            <strong><span class="field-emoji">📅</span> DATE</strong>
            <input type="date" name="date" id="currentDate" value="{{ date('Y-m-d') }}" required>
          </td>
        </tr>

        <!-- Row 2: Department & Site/Station -->
        <tr>
          <td>
            <strong><span class="field-emoji">🏢</span> DEPARTMENT</strong>
            <select name="department_name" id="department_name" required>
              <option value="" disabled {{ old('department_name') ? '' : 'selected' }}>-- Select Department --</option>
              <option value="Administration" {{ old('department_name') == 'Administration' ? 'selected' : '' }}>🏛️ Administration</option>
              <option value="Informatics" {{ old('department_name') == 'Informatics' ? 'selected' : '' }}>💻 Informatics</option>
              <option value="Engineering" {{ old('department_name') == 'Engineering' ? 'selected' : '' }}>🔧 Engineering</option>
              <option value="Human Resource (HR)" {{ old('department_name') == 'Human Resource (HR)' ? 'selected' : '' }}>👥 Human Resource (HR)</option>
              <option value="Finance" {{ old('department_name') == 'Finance' ? 'selected' : '' }}>💰 Finance</option>
              <option value="Procurement" {{ old('department_name') == 'Procurement' ? 'selected' : '' }}>📦 Procurement</option>
            </select>
            <div class="interactive-hint"><i class="fas fa-building"></i> Select your department</div>
          </td>
          <td>
            <strong><span class="field-emoji">📍</span> SITE/STATION</strong>
            <input type="text" name="site" 
                   value="{{ old('site', optional(auth()->user())->site ?? '') }}" 
                   placeholder="Enter site or station" required>
            <div class="interactive-hint"><i class="fas fa-map-marker-alt"></i> Your work location</div>
          </td>
        </tr>

        <!-- Row 3: Service Category & Mode of Payment -->
        <tr>
          <td>
            <strong><span class="field-emoji">🔧</span> SERVICE CATEGORY</strong>
            <input type="text" name="service_category" id="service_category" value="{{ old('service_category') }}" placeholder="Enter service category" required>
            <div class="interactive-hint" id="categoryHints">
              <i class="fas fa-tags"></i> <span>Suggestions: </span>
              <span class="suggest-chip" data-cat="Office Supplies 📎">Office Supplies 📎</span>
              <span class="suggest-chip" data-cat="Travel & Transport 🚖">Travel & Transport 🚖</span>
              <span class="suggest-chip" data-cat="Maintenance 🔧">Maintenance 🔧</span>
              <span class="suggest-chip" data-cat="Utilities 💡">Utilities 💡</span>
            </div>
          </td>
          <td>
            <strong><span class="field-emoji">💳</span> MODE OF PAYMENT</strong>
            <select name="mode_of_payment" id="mode_of_payment" required>
              <option value="" disabled {{ old('mode_of_payment') ? '' : 'selected' }}>-- Select Payment Method --</option>
              <option value="Cash" {{ old('mode_of_payment') == 'Cash' ? 'selected' : '' }}>💵 Cash</option>
              <option value="Phone" {{ old('mode_of_payment') == 'Phone' ? 'selected' : '' }}>📱 Mobile Money (Phone)</option>
              <option value="Bank" {{ old('mode_of_payment') == 'Bank' ? 'selected' : '' }}>🏦 Bank Transfer</option>
            </select>
            <div class="interactive-hint"><i class="fas fa-credit-card"></i> Select preferred payment method</div>
          </td>
        </tr>

        <!-- Row 4: Bank Name (Conditional - shows when Bank selected) -->
        <tr id="bankRow" class="conditional-field" style="{{ old('mode_of_payment') == 'Bank' ? '' : 'display: none;' }}">
          <td colspan="2">
            <strong><span class="field-emoji">🏛️</span> BANK NAME</strong>
            <input type="text" name="bank_name" id="bank_name" value="{{ old('bank_name') }}" placeholder="Enter bank name (e.g., CRDB, NMB, NBC, ABSA)">
            <div class="interactive-hint"><i class="fas fa-university"></i> Name of the bank for transfer</div>
          </td>
        </tr>

        <!-- Row 5: Bank Account Number (Conditional - shows when Bank selected) -->
        <tr id="bankAccountRow" class="conditional-field" style="{{ old('mode_of_payment') == 'Bank' ? '' : 'display: none;' }}">
          <td colspan="2">
            <strong><span class="field-emoji">🏦</span> BANK ACCOUNT NUMBER</strong>
            <input type="text" name="bank_no" id="bank_no" value="{{ old('bank_no') }}" placeholder="Enter bank account number">
            <div class="interactive-hint"><i class="fas fa-university"></i> Required for bank transfers only</div>
          </td>
        </tr>

        <!-- Row 6: Phone Service Provider (Conditional - shows when Phone selected) -->
        <tr id="providerRow" class="conditional-field" style="{{ old('mode_of_payment') == 'Phone' ? '' : 'display: none;' }}">
          <td colspan="2">
            <strong><span class="field-emoji">📱</span> PHONE SERVICE PROVIDER</strong>
            <select name="phone_provider" id="phone_provider">
              <option value="" {{ old('phone_provider') ? '' : 'selected' }}>-- Select Provider --</option>
              <option value="Vodacom" {{ old('phone_provider') == 'Vodacom' ? 'selected' : '' }}>📶 Vodacom</option>
              <option value="Tigo" {{ old('phone_provider') == 'Tigo' ? 'selected' : '' }}>📶 Tigo</option>
              <option value="Airtel" {{ old('phone_provider') == 'Airtel' ? 'selected' : '' }}>📶 Airtel</option>
              <option value="Halotel" {{ old('phone_provider') == 'Halotel' ? 'selected' : '' }}>📶 Halotel</option>
              <option value="TTCL" {{ old('phone_provider') == 'TTCL' ? 'selected' : '' }}>📶 TTCL</option>
              <option value="Zantel" {{ old('phone_provider') == 'Zantel' ? 'selected' : '' }}>📶 Zantel</option>
            </select>
            <div class="interactive-hint"><i class="fas fa-mobile-alt"></i> Select your mobile network provider</div>
          </td>
        </tr>

        <!-- Row 7: Phone No & Description (Full width) -->
        <tr>
          <td>
            <strong><span class="field-emoji">📞</span> PHONE NO</strong>
            <input type="text" name="phone_no" value="{{ old('phone_no') }}" placeholder="+255 XXX XXX XXX" required>
            <div class="interactive-hint"><i class="fas fa-mobile-alt"></i> Active mobile number</div>
          </td>
          <td>
            <strong><span class="field-emoji">📝</span> BRIEF DESCRIPTION</strong>
            <textarea name="description" id="description" placeholder="Brief description..." required>{{ old('description') }}</textarea>
            <div class="interactive-hint"><i class="fas fa-pen-fancy"></i> Purpose, quantity, and justification</div>
          </td>
        </tr>

        <!-- Row 8: Attachments -->
        <tr>
          <td>
            <strong><span class="field-emoji">📎</span> ATTACH PREFORMER 01</strong>
            <input type="file" name="uploadfile1" id="file1" accept=".pdf,.jpg,.jpeg,.png">
            <span class="file-name-hint" id="file1Name"></span>
            <small style="color: #666; font-size: 11px;">📄 PDF, JPG, PNG (Max 10MB)</small>
          </td>
          <td>
            <strong><span class="field-emoji">📎</span> ATTACH PREFORMER 02</strong>
            <input type="file" name="uploadfile2" id="file2" accept=".pdf,.jpg,.jpeg,.png">
            <span class="file-name-hint" id="file2Name"></span>
            <small style="color: #666; font-size: 11px;">📄 PDF, JPG, PNG (Max 10MB)</small>
          </td>
        </tr>

        <!-- Row 9: Amount -->
        <tr>
          <td colspan="2">
            <strong><span class="field-emoji">💰</span> AMOUNT (TSH)</strong>
            <input type="number" step="0.01" name="total_amount" id="total_amount" value="{{ old('total_amount') }}" placeholder="Enter amount in Tanzanian Shillings" required>
            <div class="interactive-hint"><i class="fas fa-coins"></i> <span id="amountPreview"></span> Currency: TSH (Tanzanian Shillings) <strong>/=</strong></div>
          </td>
        </tr>

        <!-- Row 10: Amount in Words -->
        <tr>
          <td colspan="2">
            <strong><span class="field-emoji">🔤</span> AMOUNT IN WORDS</strong>
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
              <input type="text" name="words_amount" id="words_amount" value="{{ old('words_amount') }}" placeholder="e.g., Five Thousand Shillings Only" required style="flex:1">
              <span class="sync-badge" id="autoConvertBtn"><i class="fas fa-sync-alt"></i> Auto-convert</span>
            </div>
            <div class="interactive-hint"><i class="fas fa-language"></i> Amount in words must match the numeric amount in TSH.</div>
          </td>
        </tr>

        <!-- Row 11: Submit Button -->
        <tr>
          <td colspan="2" class="submit-row">
            <button type="submit" name="submit" class="submit-btn" id="submitBtn">
              🧾 SUBMIT PETTY CASH REQUEST 💰
            </button>
          </td>
        </tr>
      </table>

      <div class="footer-text">
        <em>Revision status: 03 | Effective date: September 2022 | Page 1 of 1 | 💱 All amounts in Tanzanian Shillings (TSH /=)</em>
      </div>
    </form>
  </div>
</section>

<script>
  // Ensure date field is always set to current date
  const dateInput = document.getElementById('currentDate');
  if (dateInput && !dateInput.value) {
    const today = new Date().toISOString().split('T')[0];
    dateInput.value = today;
  }

  // Conditional field logic for Mode of Payment
  const modeOfPayment = document.getElementById('mode_of_payment');
  const bankRow = document.getElementById('bankRow');
  const bankAccountRow = document.getElementById('bankAccountRow');
  const providerRow = document.getElementById('providerRow');
  const bankNameInput = document.getElementById('bank_name');
  const bankNoInput = document.getElementById('bank_no');
  const phoneProviderSelect = document.getElementById('phone_provider');

  function toggleConditionalFields() {
    const selectedMode = modeOfPayment.value;
    
    if (selectedMode === 'Bank') {
      // Show bank name and bank account number as full rows
      bankRow.style.display = 'table-row';
      bankAccountRow.style.display = 'table-row';
      providerRow.style.display = 'none';
      bankNameInput.required = true;
      if (bankNoInput) bankNoInput.required = true;
      phoneProviderSelect.required = false;
      phoneProviderSelect.value = '';
    } else if (selectedMode === 'Phone') {
      // Show phone provider, hide bank fields
      bankRow.style.display = 'none';
      bankAccountRow.style.display = 'none';
      providerRow.style.display = 'table-row';
      bankNameInput.required = false;
      if (bankNoInput) {
        bankNoInput.required = false;
        bankNoInput.value = ''; // Clear bank account number
      }
      phoneProviderSelect.required = true;
      bankNameInput.value = ''; // Clear bank name
    } else {
      // Cash or no selection - hide both
      bankRow.style.display = 'none';
      bankAccountRow.style.display = 'none';
      providerRow.style.display = 'none';
      bankNameInput.required = false;
      if (bankNoInput) {
        bankNoInput.required = false;
        bankNoInput.value = ''; // Clear bank account number
      }
      phoneProviderSelect.required = false;
      bankNameInput.value = ''; // Clear bank name
      phoneProviderSelect.value = '';
    }
  }

  // Add event listener for mode of payment changes
  modeOfPayment.addEventListener('change', toggleConditionalFields);
  
  // Run on page load to set correct state based on old input
  toggleConditionalFields();

  // Add loading state to submit button with full bar animation
  const form = document.getElementById('requestForm');
  const submitBtn = document.getElementById('submitBtn');

  form.addEventListener('submit', function(e) {
    // Validate conditional required fields
    const selectedMode = modeOfPayment.value;
    
    if (selectedMode === 'Bank') {
      if (!bankNameInput.value || bankNameInput.value.trim() === '') {
        e.preventDefault();
        alert('🏦 Please enter the bank name for bank transfer.');
        bankNameInput.focus();
        return false;
      }
      if (!bankNoInput || !bankNoInput.value || bankNoInput.value.trim() === '') {
        e.preventDefault();
        alert('🏦 Please enter the bank account number for bank transfer.');
        if (bankNoInput) bankNoInput.focus();
        return false;
      }
    }
    
    if (selectedMode === 'Phone') {
      if (!phoneProviderSelect.value || phoneProviderSelect.value === '') {
        e.preventDefault();
        alert('📱 Please select your phone service provider for mobile money payment.');
        phoneProviderSelect.focus();
        return false;
      }
    }
    
    // Change button to loading state
    submitBtn.classList.add('loading');
    submitBtn.innerHTML = '<span class="spinner-icon"></span> SUBMITTING... 💰';
    submitBtn.disabled = true;
  });

  // File name display with emoji
  document.getElementById('file1')?.addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || '';
    document.getElementById('file1Name').innerHTML = fileName ? `📎 ${fileName}` : '';
  });
  
  document.getElementById('file2')?.addEventListener('change', function(e) {
    const fileName = e.target.files[0]?.name || '';
    document.getElementById('file2Name').innerHTML = fileName ? `📎 ${fileName}` : '';
  });

  // Amount to Words Converter (Tanzanian Shillings)
  function numberToWords(num) {
    if (num === null || num === '' || isNaN(num)) return '';
    let number = parseFloat(num);
    if (isNaN(number)) return '';
    
    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine'];
    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
    const teens = ['Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];

    function convertHundreds(n) {
      let str = '';
      let hundred = Math.floor(n / 100);
      if (hundred > 0) {
        str += ones[hundred] + ' Hundred ';
        n %= 100;
      }
      if (n >= 10 && n <= 19) {
        str += teens[n - 10] + ' ';
      } else {
        let ten = Math.floor(n / 10);
        if (ten > 0) str += tens[ten] + ' ';
        let unit = n % 10;
        if (unit > 0) str += ones[unit] + ' ';
      }
      return str.trim();
    }

    let integerPart = Math.floor(number);
    let decimalPart = Math.round((number - integerPart) * 100);
    if (decimalPart === 100) { integerPart++; decimalPart = 0; }

    let words = '';
    if (integerPart === 0) {
      words = 'Zero';
    } else {
      let millions = Math.floor(integerPart / 1000000);
      let remainderAfterMillion = integerPart % 1000000;
      let thousands = Math.floor(remainderAfterMillion / 1000);
      let remainder = remainderAfterMillion % 1000;
      
      if (millions > 0) {
        words += convertHundreds(millions) + ' Million ';
      }
      if (thousands > 0) {
        words += convertHundreds(thousands) + ' Thousand ';
      }
      if (remainder > 0) {
        words += convertHundreds(remainder);
      }
    }
    words = words.trim() + ' Tanzanian Shillings';
    if (decimalPart > 0) {
      words += ' and ' + convertHundreds(decimalPart) + ' Cents';
    } else {
      words += ' Only';
    }
    return words.charAt(0).toUpperCase() + words.slice(1);
  }

  const amountInput = document.getElementById('total_amount');
  const wordsInput = document.getElementById('words_amount');
  const amountPreview = document.getElementById('amountPreview');

  function updateAmountPreview() {
    let val = amountInput.value;
    if (val && !isNaN(val) && val !== '') {
      amountPreview.innerHTML = `<i class="fas fa-chart-line"></i> Amount entered: ${parseFloat(val).toLocaleString()} TSH (/=)`;
    } else {
      amountPreview.innerHTML = '';
    }
  }

  amountInput.addEventListener('input', function() {
    updateAmountPreview();
    if (!wordsInput.value || wordsInput.value.trim() === '') {
      let words = numberToWords(amountInput.value);
      if (words && words !== '') wordsInput.value = words;
    }
  });

  document.getElementById('autoConvertBtn')?.addEventListener('click', function() {
    if (amountInput.value && !isNaN(amountInput.value) && amountInput.value !== '') {
      let converted = numberToWords(amountInput.value);
      wordsInput.value = converted;
      wordsInput.style.borderColor = "#667eea";
      setTimeout(() => wordsInput.style.borderColor = "", 800);
    } else {
      alert("💰 Please enter a valid numeric amount in TSH first.");
    }
  });

  // Service category suggestion chips
  const chips = document.querySelectorAll('.suggest-chip');
  const serviceCatInput = document.getElementById('service_category');
  chips.forEach(chip => {
    chip.addEventListener('click', function() {
      const value = this.getAttribute('data-cat');
      serviceCatInput.value = value;
      serviceCatInput.focus();
      serviceCatInput.style.borderColor = "#764ba2";
      setTimeout(() => serviceCatInput.style.borderColor = "", 400);
    });
  });

  window.addEventListener('load', function() {
    updateAmountPreview();
    if(amountInput.value && amountInput.value !== '') {
      let words = numberToWords(amountInput.value);
      if(words && wordsInput.value === '') wordsInput.value = words;
    }
  });
</script>

@endsection