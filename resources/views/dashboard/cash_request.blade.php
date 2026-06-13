@extends('layouts.app')

@section('content')
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    /* additional global refinements */
    body {
      background: linear-gradient(145deg, #f4f7fc 0%, #eef2f8 100%);
      font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
    }

    .form-container {
      background: white;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      padding: 2rem;
      max-width: 1000px;
      width: 95%;
      margin: 2rem auto;
      animation: slideIn 0.5s ease-out;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .form-container:hover {
      transform: translateY(-5px);
      box-shadow: 0 28px 70px rgba(0, 0, 0, 0.35);
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .header {
      text-align: center;
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 3px solid linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      position: relative;
    }

    .header::after {
      content: '';
      position: absolute;
      bottom: -3px;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 3px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 3px;
    }

    .logo {
      max-width: 100px;
      margin-bottom: 15px;
      border-radius: 50%;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, filter 0.3s ease;
    }

    .logo:hover {
      transform: scale(1.05);
      filter: brightness(1.02);
    }

    h1 {
      font-size: 28px;
      color: #333;
      margin: 10px 0;
      font-weight: 700;
      letter-spacing: 1px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* header emoji style */
    .header-emoji {
      font-size: 32px;
      display: inline-block;
      margin-right: 8px;
      vertical-align: middle;
    }

    .form-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 15px;
    }

    .form-table td {
      padding: 0.75rem;
      vertical-align: top;
      background: #f8f9fa;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .form-table td:hover {
      background: #f1f3f5;
      transform: translateX(5px);
    }

    .form-table td:first-child {
      border-radius: 10px 0 0 10px;
    }

    .form-table td:last-child {
      border-radius: 0 10px 10px 0;
    }

    strong {
      display: block;
      margin-bottom: 8px;
      color: #333;
      font-size: 14px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* emoji inside strong labels */
    .field-emoji {
      font-size: 16px;
      margin-right: 6px;
      display: inline-block;
    }

    /* unified input style with modern micro-interactions */
    input[type="text"],
    input[type="date"],
    input[type="number"],
    textarea,
    input[type="file"],
    select {
      width: 100%;
      font-size: 14px;
      padding: 12px 15px;
      border: 2px solid #e0e0e0;
      border-radius: 8px;
      box-sizing: border-box;
      transition: all 0.3s ease;
      background: white;
      font-family: inherit;
      cursor: pointer;
    }

    select {
      appearance: none;
      background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23667eea' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
      background-repeat: no-repeat;
      background-position: right 12px center;
      background-size: 16px;
    }

    input[type="text"]:focus,
    input[type="date"]:focus,
    input[type="number"]:focus,
    textarea:focus,
    input[type="file"]:focus,
    select:focus {
      outline: none;
      border-color: #667eea;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
      transform: translateY(-2px);
    }

    input[type="text"]:hover,
    input[type="date"]:hover,
    input[type="number"]:hover,
    textarea:hover,
    select:hover {
      border-color: #764ba2;
    }

    textarea {
      resize: vertical;
      min-height: 120px;
    }

    input[type="file"] {
      padding: 10px;
      cursor: pointer;
      background: white;
    }

    input[type="file"]::file-selector-button {
      padding: 8px 16px;
      border-radius: 6px;
      border: none;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    input[type="file"]::file-selector-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
    }

    /* Enhanced submit button with full bar animation */
    .submit-btn {
      display: block;
      width: 100%;
      padding: 16px 24px;
      font-size: 16px;
      font-weight: 700;
      letter-spacing: 1px;
      color: white;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      background-size: 200% 200%;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.4s ease;
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
      text-transform: uppercase;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }

    .submit-btn:hover {
      background-position: 100% 0;
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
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
      background: rgba(255, 255, 255, 0.4);
      transform: translate(-50%, -50%);
      transition: width 0.5s ease-out, height 0.5s ease-out;
      z-index: -1;
    }

    .submit-btn:hover::before {
      width: 500px;
      height: 500px;
    }

    .submit-btn:active {
      transform: translateY(0);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
      transition: 0.05s;
    }

    .submit-btn.loading {
      pointer-events: none;
      position: relative;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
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

    .footer-text {
      text-align: center;
      margin-top: 2rem;
      padding-top: 1rem;
      border-top: 1px solid #e0e0e0;
      color: #888;
      font-size: 12px;
      letter-spacing: 0.5px;
    }

    /* Required field indicator */
    strong::after {
      content: '';
      margin-left: 4px;
    }

    strong:has(+ input[required])::after,
    strong:has(+ textarea[required])::after,
    strong:has(+ select[required])::after {
      content: '*';
      color: #dc3545;
      font-size: 16px;
    }

    /* Conditional field styling */
    .conditional-field {
      transition: all 0.3s ease;
    }

    .conditional-field.hidden {
      display: none;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .form-container {
        padding: 1rem;
      }

      .form-table td {
        display: block;
        width: 100%;
        margin-bottom: 10px;
      }

      .form-table td:first-child,
      .form-table td:last-child {
        border-radius: 10px;
      }

      .form-table tr {
        display: block;
        margin-bottom: 0;
      }

      h1 {
        font-size: 22px;
      }

      .logo {
        max-width: 80px;
      }
    }

    /* Success/Error message styles */
    .alert {
      padding: 12px 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .alert-success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .alert-error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    /* Scrollbar styling */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(135deg, #5a67d8 0%, #6b46a0 100%);
    }

    /* Interactive elements */
    input:focus::placeholder, textarea:focus::placeholder {
      opacity: 0.5;
      transition: opacity 0.2s;
    }

    .interactive-hint {
      font-size: 11px;
      margin-top: 6px;
      color: #6c757d;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .interactive-hint i {
      font-size: 12px;
      color: #667eea;
    }

    .suggest-chip {
      display: inline-block;
      background: #f1f3f5;
      border-radius: 50px;
      padding: 4px 12px;
      font-size: 11px;
      margin-right: 6px;
      margin-top: 6px;
      cursor: pointer;
      transition: all 0.2s;
      font-weight: 500;
    }
    .suggest-chip:hover {
      background: linear-gradient(135deg, #667eea20, #764ba220);
      transform: translateY(-1px);
    }

    .sync-badge {
      background: #e9ecef;
      border-radius: 20px;
      font-size: 10px;
      padding: 2px 8px;
      margin-left: 8px;
      cursor: pointer;
      transition: 0.2s;
      display: inline-block;
    }
    .sync-badge:hover {
      background: #667eea20;
      color: #667eea;
    }

    .file-name-hint {
      font-size: 11px;
      color: #667eea;
      margin-top: 4px;
      display: inline-block;
      font-weight: 500;
      transition: 0.2s;
    }
  </style>

<section class="cards">
  <div class="form-container">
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
        <tr>
          <td>
            <strong><span class="field-emoji">👤</span> REQUESTER NAME</strong>
            <input type="text" name="request_name" id="request_name" 
                   value="{{ old('request_name', optional(auth()->user())->tryGet('name') ?? optional(auth()->user())->email ?? '') }}" 
                   placeholder="Enter requester name" required>
            <div class="interactive-hint"><i class="fas fa-user-check"></i> Full name as per ID</div>
          </td>
          <td>
            <strong><span class="field-emoji">📅</span> DATE</strong>
            <input type="date" name="date" id="currentDate" value="{{ date('Y-m-d') }}" required>
          </td>
        </tr>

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
          </td>
        </tr>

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

        <!-- Conditional: Bank Name Field (shows when Bank selected) -->
        <tr id="bankRow" class="conditional-field" style="{{ old('mode_of_payment') == 'Bank' ? '' : 'display: none;' }}">
          <td colspan="2">
            <strong><span class="field-emoji">🏛️</span> BANK NAME</strong>
            <input type="text" name="bank_name" id="bank_name" value="{{ old('bank_name') }}" placeholder="Enter bank name (e.g., CRDB, NMB, NBC, ABSA)">
            <div class="interactive-hint"><i class="fas fa-university"></i> Name of the bank for transfer</div>
          </td>

        <!-- Conditional: Phone Service Provider Field (shows when Phone selected) -->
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

        <tr>
          <td>
            <strong><span class="field-emoji">📞</span> PHONE NO</strong>
            <input type="text" name="phone_no" value="{{ old('phone_no') }}" placeholder="+255 XXX XXX XXX" required>
            <div class="interactive-hint"><i class="fas fa-mobile-alt"></i> Active mobile number</div>
          </td>
          <td>
            <strong><span class="field-emoji">🏦</span> BANK ACCOUNT NUMBER</strong>
            <input type="text" name="bank_no" value="{{ old('bank_no') }}" placeholder="Enter bank account number (if any)">
            <div class="interactive-hint"><i class="fas fa-university"></i> For bank transfers</div>
          </td>
        </tr>

        <tr>
          <td colspan="2">
            <strong><span class="field-emoji">📝</span> BRIEF DESCRIPTION OF THE REQUEST</strong>
            <textarea name="description" id="description" placeholder="Describe the request in detail..." required>{{ old('description') }}</textarea>
            <div class="interactive-hint"><i class="fas fa-pen-fancy"></i> Include purpose, quantity, and justification</div>
          </td>
        </tr>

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

        <tr>
          <td colspan="2">
            <strong><span class="field-emoji">💰</span> AMOUNT (TSH)</strong>
            <input type="number" step="0.01" name="total_amount" id="total_amount" value="{{ old('total_amount') }}" placeholder="Enter amount in Tanzanian Shillings" required>
            <div class="interactive-hint"><i class="fas fa-coins"></i> <span id="amountPreview"></span> Currency: TSH (Tanzanian Shillings) <strong>/=</strong></div>
          </td>
        </tr>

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
  const providerRow = document.getElementById('providerRow');
  const bankNameInput = document.getElementById('bank_name');
  const phoneProviderSelect = document.getElementById('phone_provider');

  function toggleConditionalFields() {
    const selectedMode = modeOfPayment.value;
    
    if (selectedMode === 'Bank') {
      bankRow.style.display = 'table-row';
      providerRow.style.display = 'none';
      bankNameInput.required = true;
      phoneProviderSelect.required = false;
      phoneProviderSelect.value = '';
    } else if (selectedMode === 'Phone') {
      bankRow.style.display = 'none';
      providerRow.style.display = 'table-row';
      bankNameInput.required = false;
      phoneProviderSelect.required = true;
      bankNameInput.value = '';
    } else {
      bankRow.style.display = 'none';
      providerRow.style.display = 'none';
      bankNameInput.required = false;
      phoneProviderSelect.required = false;
      bankNameInput.value = '';
      phoneProviderSelect.value = '';
    }
  }

  modeOfPayment.addEventListener('change', toggleConditionalFields);
  
  // Run on page load to set correct state based on old input
  toggleConditionalFields();

  // Add loading state to submit button with full bar animation
  const form = document.getElementById('requestForm');
  const submitBtn = document.getElementById('submitBtn');

  form.addEventListener('submit', function(e) {
    // Validate conditional required fields
    const selectedMode = modeOfPayment.value;
    if (selectedMode === 'Bank' && (!bankNameInput.value || bankNameInput.value.trim() === '')) {
      e.preventDefault();
      alert('🏦 Please enter the bank name for bank transfer.');
      bankNameInput.focus();
      return false;
    }
    if (selectedMode === 'Phone' && (!phoneProviderSelect.value || phoneProviderSelect.value === '')) {
      e.preventDefault();
      alert('📱 Please select your phone service provider for mobile money payment.');
      phoneProviderSelect.focus();
      return false;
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