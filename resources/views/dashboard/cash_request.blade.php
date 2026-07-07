<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Petty Cash Request | FABEC | Dynamic Bank Fields</title>
    <!-- Font Awesome 6 (free icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* ========== GLOBAL RESET & VERY VISIBLE DESIGN ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #f0f4fa 0%, #e9eef4 100%);
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            padding: 1rem;
            min-height: 100vh;
        }

        /* MAIN CARD — ultra visible with glow & depth */
        .form-container {
            background: white;
            border-radius: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(102, 126, 234, 0.15);
            padding: 2rem 2rem 2rem 2rem;
            max-width: 1200px;
            width: 96%;
            margin: 2rem auto;
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        .form-container:hover {
            transform: translateY(-6px);
            box-shadow: 0 32px 65px -12px rgba(0, 0, 0, 0.4);
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1.2rem;
            border-bottom: 3px solid #e2e8f0;
            position: relative;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 50%;
            transform: translateX(-50%);
            width: 140px;
            height: 4px;
            background: linear-gradient(135deg, #6366f1, #a855f7, #ec4899);
            border-radius: 4px;
        }

        .logo {
            max-width: 110px;
            margin-bottom: 12px;
            border-radius: 60px;
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
            transition: all 0.25s;
            border: 2px solid white;
        }

        .logo:hover {
            transform: scale(1.03);
        }

        h1 {
            font-size: 32px;
            font-weight: 800;
            margin: 8px 0 4px;
            background: linear-gradient(125deg, #1e293b, #4c1d95, #0f172a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .header-emoji {
            font-size: 36px;
            display: inline-block;
            filter: drop-shadow(2px 2px 6px rgba(0,0,0,0.2));
        }

        .form-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 18px;
        }

        .form-table td {
            padding: 0.85rem 1rem;
            vertical-align: top;
            background: #fefefe;
            border-radius: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03), 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            border: 1px solid #eef2ff;
        }

        .form-table td:hover {
            background: #fafcff;
            border-color: #cbd5e1;
        }

        strong {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: #0f172a;
            font-size: 15px;
            font-weight: 700;
        }

        .field-emoji {
            font-size: 1.3rem;
        }

        input[type="text"],
        input[type="date"],
        input[type="number"],
        textarea,
        input[type="file"],
        select {
            width: 100%;
            font-size: 15px;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 18px;
            background: white;
            transition: all 0.25s;
            font-weight: 500;
            color: #0c0a2a;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236366f1' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 18px center;
            background-size: 18px;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.2);
            transform: scale(1.01);
        }

        input:hover, select:hover, textarea:hover {
            border-color: #a78bfa;
        }

        input[type="file"] {
            padding: 12px;
            background: #f8fafc;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border: none;
            padding: 8px 18px;
            border-radius: 40px;
            color: white;
            font-weight: bold;
            margin-right: 16px;
            transition: 0.2s;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
        }

        .interactive-hint {
            font-size: 12px;
            margin-top: 8px;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            background: #f1f5f9;
            padding: 6px 12px;
            border-radius: 60px;
            width: fit-content;
        }

        .suggest-chip {
            background: white;
            border-radius: 60px;
            padding: 5px 14px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid #cbd5e1;
        }

        .suggest-chip:hover {
            background: #4f46e5;
            color: white;
            transform: translateY(-2px);
        }

        .sync-badge {
            background: #eef2ff;
            border-radius: 36px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #4f46e5;
        }

        .sync-badge:hover {
            background: #4f46e5;
            color: white;
        }

        .submit-btn {
            display: block;
            width: 100%;
            padding: 18px 24px;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 1px;
            color: white;
            background: linear-gradient(115deg, #4f46e5, #c2410c, #7e22ce);
            background-size: 180% 180%;
            border: none;
            border-radius: 44px;
            cursor: pointer;
            transition: all 0.35s;
            box-shadow: 0 20px 35px -10px #7c3aed80;
            text-transform: uppercase;
        }

        .submit-btn:hover {
            background-position: 100% 50%;
            transform: translateY(-4px);
            box-shadow: 0 28px 40px -12px #a855f7;
            animation: shimmer 0.8s infinite;
        }

        @keyframes shimmer {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }

        .submit-btn.loading {
            pointer-events: none;
            opacity: 0.85;
        }

        .submit-btn .spinner-icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid white;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            vertical-align: middle;
            margin-right: 12px;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .alert {
            padding: 14px 20px;
            border-radius: 28px;
            margin-bottom: 24px;
            font-weight: 600;
            border-left: 8px solid;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border-left-color: #22c55e;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-left-color: #ef4444;
        }

        /* Conditional field visibility */
        .conditional-field {
            transition: all 0.3s ease;
        }
        .conditional-field.hidden-row {
            display: none;
        }

        /* Special class for the bank account number cell */
        .bank-account-cell {
            transition: all 0.3s ease;
        }
        .bank-account-cell.hidden-bank-field {
            display: none;
        }

        .file-name-hint {
            font-size: 12px;
            font-weight: 500;
            margin-top: 6px;
            display: inline-block;
            color: #4f46e5;
            background: #eef2ff;
            padding: 2px 12px;
            border-radius: 30px;
        }

        .footer-text {
            margin-top: 32px;
            text-align: center;
            font-size: 11px;
            color: #5b6e8c;
            border-top: 1.5px dashed #cbd5e1;
            padding-top: 20px;
        }

        @media (max-width: 780px) {
            .form-table td {
                display: block;
                width: 100%;
                margin-bottom: 10px;
            }
            .form-container {
                padding: 1.2rem;
            }
            h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
<div class="form-container">
    <div class="header">
        <div style="text-align: center;">
            <img src="https://placehold.co/100x100/e6e9ff/4f46e5?text=FABEC" alt="FABEC Logo" class="logo" style="background:white; object-fit:cover;">
        </div>
        <h1><span class="header-emoji">💰</span> PETTY CASH REQUEST FORM <span class="header-emoji">📋</span></h1>
        <small style="font-weight: 600; background: #eef2ff; padding: 4px 14px; border-radius: 40px;">FIL.IMS.SOP.FIN.PCRF | TSH (Tanzanian Shillings)</small>
    </div>

    <div id="dynamicAlert" style="display: none;" class="alert"></div>

    <form action="#" method="POST" enctype="multipart/form-data" id="requestForm">
        <table class="form-table">
            <!-- Row 1: Requester + Date -->
            <tr>
                <td>
                    <strong><span class="field-emoji">👤</span> REQUESTER NAME</strong>
                    <input type="text" name="request_name" id="request_name" value="John Mbwambo" placeholder="Full name as per ID" required>
                    <div class="interactive-hint"><i class="fas fa-id-card"></i> Enter your legal full name</div>
                </td>
                <td>
                    <strong><span class="field-emoji">📅</span> DATE</strong>
                    <input type="date" name="date" id="currentDate" value="2026-06-15" required>
                </td>
            </tr>
            <!-- Department + Site -->
            <tr>
                <td>
                    <strong><span class="field-emoji">🏢</span> DEPARTMENT</strong>
                    <select name="department_name" id="department_name" required>
                        <option value="" disabled>-- Select Department --</option>
                        <option value="Administration" selected>🏛️ Administration</option>
                        <option value="Informatics">💻 Informatics</option>
                        <option value="Engineering">🔧 Engineering</option>
                        <option value="Human Resource (HR)">👥 Human Resource (HR)</option>
                        <option value="Finance">💰 Finance</option>
                        <option value="Procurement">📦 Procurement</option>
                    </select>
                </td>
                <td>
                    <strong><span class="field-emoji">📍</span> SITE/STATION</strong>
                    <input type="text" name="site" value="Dar es Salaam - HQ" placeholder="Site or station" required>
                </td>
            </tr>
            <!-- Service Category + Mode of Payment -->
            <tr>
                <td>
                    <strong><span class="field-emoji">🔧</span> SERVICE CATEGORY</strong>
                    <input type="text" name="service_category" id="service_category" value="Office Supplies 📎" placeholder="Service category" required>
                    <div class="interactive-hint">
                        <i class="fas fa-tags"></i> Suggestions:
                        <span class="suggest-chip" data-cat="Office Supplies 📎">Office Supplies 📎</span>
                        <span class="suggest-chip" data-cat="Travel & Transport 🚖">Travel & Transport 🚖</span>
                        <span class="suggest-chip" data-cat="Maintenance 🔧">Maintenance 🔧</span>
                        <span class="suggest-chip" data-cat="Utilities 💡">Utilities 💡</span>
                    </div>
                </td>
                <td>
                    <strong><span class="field-emoji">💳</span> MODE OF PAYMENT</strong>
                    <select name="mode_of_payment" id="mode_of_payment" required>
                        <option value="" disabled>-- Select Payment Method --</option>
                        <option value="Cash">💵 Cash</option>
                        <option value="Phone" selected>📱 Mobile Money (Phone)</option>
                        <option value="Bank">🏦 Bank Transfer</option>
                    </select>
                </td>
            </tr>
            
            <!-- Conditional: Bank Name Row (appears only when Bank is selected) -->
            <tr id="bankNameRow" class="conditional-field" style="display: none;">
                <td colspan="2">
                    <strong><span class="field-emoji">🏛️</span> BANK NAME</strong>
                    <input type="text" name="bank_name" id="bank_name" placeholder="e.g., CRDB, NMB, NBC, ABSA">
                    <div class="interactive-hint"><i class="fas fa-university"></i> Required for bank transfers</div>
                </td>
            </tr>
            
            <!-- Conditional: Phone Service Provider Row (appears only when Phone is selected) -->
            <tr id="providerRow" class="conditional-field">
                <td colspan="2">
                    <strong><span class="field-emoji">📱</span> PHONE SERVICE PROVIDER</strong>
                    <select name="phone_provider" id="phone_provider">
                        <option value="" disabled>-- Select Provider --</option>
                        <option value="Vodacom" selected>📶 Vodacom</option>
                        <option value="Tigo">📶 Tigo</option>
                        <option value="Airtel">📶 Airtel</option>
                        <option value="Halotel">📶 Halotel</option>
                        <option value="TTCL">📶 TTCL</option>
                        <option value="Zantel">📶 Zantel</option>
                    </select>
                    <div class="interactive-hint"><i class="fas fa-mobile-alt"></i> Required for mobile money payments</div>
                </td>
            </tr>
            
            <!-- Phone No (always visible) + BANK ACCOUNT NUMBER (dynamically appears only for Bank) -->
            <tr>
                <td>
                    <strong><span class="field-emoji">📞</span> PHONE NO</strong>
                    <input type="text" name="phone_no" value="+255 712 345 678" placeholder="+255 XXX XXX XXX" required>
                    <div class="interactive-hint"><i class="fas fa-mobile-alt"></i> Active mobile number</div>
                </td>
                <td id="bankAccountCell" class="bank-account-cell" style="display: none;">
                    <!-- Bank Account Number field - ONLY visible when Mode of Payment = Bank -->
                    <div id="bankAccountWrapper">
                        <strong><span class="field-emoji">🏦</span> BANK ACCOUNT NUMBER</strong>
                        <input type="text" name="bank_no" id="bank_no" value="" placeholder="Enter bank account number">
                        <div class="interactive-hint" id="bankAccountHint"><i class="fas fa-university"></i> Required for bank transfers only</div>
                    </div>
                </td>
            </tr>
            
            <!-- Description -->
            <tr>
                <td colspan="2">
                    <strong><span class="field-emoji">📝</span> BRIEF DESCRIPTION OF THE REQUEST</strong>
                    <textarea name="description" placeholder="Describe purpose, quantity, justification..." required>Purchase of stationery: notebooks, pens, printer cartridges for monthly office use.</textarea>
                </td>
            </tr>
            
            <!-- Attachments -->
            <tr>
                <td>
                    <strong><span class="field-emoji">📎</span> ATTACH PREFORMER 01</strong>
                    <input type="file" name="uploadfile1" id="file1" accept=".pdf,.jpg,.jpeg,.png">
                    <span class="file-name-hint" id="file1Name"></span>
                </td>
                <td>
                    <strong><span class="field-emoji">📎</span> ATTACH PREFORMER 02</strong>
                    <input type="file" name="uploadfile2" id="file2" accept=".pdf,.jpg,.jpeg,.png">
                    <span class="file-name-hint" id="file2Name"></span>
                </td>
            </tr>
            
            <!-- Amount TSH -->
            <tr>
                <td colspan="2">
                    <strong><span class="field-emoji">💰</span> AMOUNT (TSH)</strong>
                    <input type="number" step="0.01" name="total_amount" id="total_amount" value="275000.00" placeholder="Tanzanian Shillings" required>
                    <div class="interactive-hint"><i class="fas fa-coins"></i> <span id="amountPreview">275,000 TSH /=</span> | Currency: Tanzanian Shillings</div>
                </td>
            </tr>
            
            <!-- Amount in Words + auto-convert -->
            <tr>
                <td colspan="2">
                    <strong><span class="field-emoji">🔤</span> AMOUNT IN WORDS</strong>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                        <input type="text" name="words_amount" id="words_amount" value="Two Hundred Seventy Five Thousand Tanzanian Shillings Only" placeholder="Amount in words" required style="flex:3">
                        <span class="sync-badge" id="autoConvertBtn"><i class="fas fa-sync-alt"></i> Auto-convert</span>
                    </div>
                    <div class="interactive-hint"><i class="fas fa-language"></i> Must match numeric TSH value</div>
                </td>
            </tr>
            
            <!-- submit row -->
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

<script>
    (function() {
        // Set today's date if empty
        const dateField = document.getElementById('currentDate');
        if (dateField && !dateField.value) {
            dateField.value = new Date().toISOString().split('T')[0];
        }

        // DOM elements for conditional logic
        const modeSelect = document.getElementById('mode_of_payment');
        const bankNameRow = document.getElementById('bankNameRow');
        const providerRow = document.getElementById('providerRow');
        const bankNameInput = document.getElementById('bank_name');
        const phoneProviderSelect = document.getElementById('phone_provider');
        
        // Bank Account Number cell (the entire <td> that contains the bank account field)
        const bankAccountCell = document.getElementById('bankAccountCell');
        const bankNoInput = document.getElementById('bank_no');
        const bankAccountHint = document.getElementById('bankAccountHint');
        
        // Function to toggle ALL bank-related fields (Bank Name row + Bank Account Number cell)
        function togglePaymentFields() {
            const mode = modeSelect.value;
            
            if (mode === 'Bank') {
                // Show Bank Name row
                bankNameRow.style.display = 'table-row';
                // Hide Phone Provider row
                providerRow.style.display = 'none';
                // Bank Name becomes required
                bankNameInput.required = true;
                phoneProviderSelect.required = false;
                phoneProviderSelect.value = '';
                
                // --- SHOW BANK ACCOUNT NUMBER CELL (the entire <td>) ---
                if (bankAccountCell) {
                    bankAccountCell.style.display = 'table-cell';
                }
                // Make bank account number required
                bankNoInput.required = true;
                if (bankAccountHint) {
                    bankAccountHint.innerHTML = '<i class="fas fa-university"></i> Required: Enter your bank account number for transfer';
                    bankAccountHint.style.background = '#fef3c7';
                }
                bankNoInput.placeholder = "Enter bank account number (required)";
                
            } else if (mode === 'Phone') {
                // Show Phone Provider row, hide Bank Name row
                bankNameRow.style.display = 'none';
                providerRow.style.display = 'table-row';
                bankNameInput.required = false;
                phoneProviderSelect.required = true;
                bankNameInput.value = '';
                
                // --- HIDE BANK ACCOUNT NUMBER CELL ---
                if (bankAccountCell) {
                    bankAccountCell.style.display = 'none';
                }
                bankNoInput.required = false;
                bankNoInput.value = ''; // clear value when hidden
                if (bankAccountHint) {
                    bankAccountHint.innerHTML = '<i class="fas fa-university"></i> Not needed for mobile money payments';
                    bankAccountHint.style.background = '#f1f5f9';
                }
                
            } else { // Cash or any other
                bankNameRow.style.display = 'none';
                providerRow.style.display = 'none';
                bankNameInput.required = false;
                phoneProviderSelect.required = false;
                bankNameInput.value = '';
                phoneProviderSelect.value = '';
                
                // --- HIDE BANK ACCOUNT NUMBER CELL for Cash ---
                if (bankAccountCell) {
                    bankAccountCell.style.display = 'none';
                }
                bankNoInput.required = false;
                bankNoInput.value = '';
                if (bankAccountHint) {
                    bankAccountHint.innerHTML = '<i class="fas fa-university"></i> Bank account number only required for bank transfers';
                    bankAccountHint.style.background = '#f1f5f9';
                }
            }
        }
        
        // Initialize event listener and initial state
        if (modeSelect) {
            modeSelect.addEventListener('change', togglePaymentFields);
            // Run on page load to set correct initial state (default is "Phone" selected)
            togglePaymentFields();
        }
        
        // File name preview
        const file1 = document.getElementById('file1');
        const file2 = document.getElementById('file2');
        const file1NameSpan = document.getElementById('file1Name');
        const file2NameSpan = document.getElementById('file2Name');
        if(file1) {
            file1.addEventListener('change', (e) => {
                const name = e.target.files[0]?.name || '';
                file1NameSpan.innerHTML = name ? `📎 ${name}` : '';
            });
        }
        if(file2) {
            file2.addEventListener('change', (e) => {
                const name = e.target.files[0]?.name || '';
                file2NameSpan.innerHTML = name ? `📎 ${name}` : '';
            });
        }

        // AMOUNT TO WORDS (Tanzanian Shillings & Cents)
        function numberToWordsTsh(num) {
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
        const amountPreviewSpan = document.getElementById('amountPreview');

        function updatePreviewAndWords() {
            let val = amountInput.value;
            if (val && !isNaN(val) && val !== '') {
                let numeric = parseFloat(val);
                amountPreviewSpan.innerHTML = `<i class="fas fa-chart-line"></i> ${numeric.toLocaleString()} TSH (/=)`;
                if (wordsInput && (!wordsInput.value || wordsInput.value.trim() === '')) {
                    wordsInput.value = numberToWordsTsh(val);
                }
            } else {
                amountPreviewSpan.innerHTML = `<i class="fas fa-coins"></i> Enter amount in TSH`;
            }
        }

        if(amountInput) {
            amountInput.addEventListener('input', function() {
                updatePreviewAndWords();
            });
        }

        // Auto-convert button
        const autoBtn = document.getElementById('autoConvertBtn');
        if(autoBtn) {
            autoBtn.addEventListener('click', function() {
                if(amountInput.value && !isNaN(amountInput.value) && amountInput.value !== '') {
                    let converted = numberToWordsTsh(amountInput.value);
                    wordsInput.value = converted;
                    wordsInput.style.borderColor = "#10b981";
                    wordsInput.style.backgroundColor = "#f0fdf4";
                    setTimeout(() => {
                        wordsInput.style.borderColor = "";
                        wordsInput.style.backgroundColor = "";
                    }, 600);
                } else {
                    alert("⚠️ Please enter a valid numeric amount in TSH before converting.");
                }
            });
        }

        // Suggestion chips for service category
        const chips = document.querySelectorAll('.suggest-chip');
        const serviceCat = document.getElementById('service_category');
        chips.forEach(chip => {
            chip.addEventListener('click', function() {
                const catVal = this.getAttribute('data-cat');
                if(serviceCat) {
                    serviceCat.value = catVal;
                    serviceCat.style.border = "2px solid #a855f7";
                    setTimeout(() => serviceCat.style.border = "", 500);
                }
            });
        });

        // Form submission with validation (including bank account number when visible)
        const form = document.getElementById('requestForm');
        const submitBtn = document.getElementById('submitBtn');

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const selectedMode = modeSelect.value;
            
            // Validate Bank Name if Bank mode selected
            if (selectedMode === 'Bank' && (!bankNameInput.value || bankNameInput.value.trim() === '')) {
                alert('🏦 ERROR: Please enter the bank name for bank transfer.');
                bankNameInput.focus();
                return;
            }
            // Validate Phone Provider if Phone mode selected
            if (selectedMode === 'Phone' && (!phoneProviderSelect.value || phoneProviderSelect.value === '')) {
                alert('📱 ERROR: Please select your phone service provider for mobile money.');
                phoneProviderSelect.focus();
                return;
            }
            // Validate Bank Account Number ONLY when mode is Bank and the field is visible
            if (selectedMode === 'Bank') {
                if (!bankNoInput.value || bankNoInput.value.trim() === '') {
                    alert('🏦 ERROR: Bank Account Number is required for bank transfers. Please enter your account number.');
                    bankNoInput.focus();
                    return;
                }
            }
            
            // Validate amount vs words consistency (warning but allow)
            const amountVal = amountInput.value;
            const wordsVal = wordsInput.value;
            if (amountVal && wordsVal) {
                const generatedWords = numberToWordsTsh(amountVal);
                if (generatedWords !== wordsVal.trim() && wordsVal.trim() !== '') {
                    if (!confirm("⚠️ Amount in words does not match the numeric amount exactly. Do you want to auto-correct before submitting?")) {
                        // proceed anyway
                    } else {
                        wordsInput.value = generatedWords;
                    }
                }
            }
            
            // Loading state
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<span class="spinner-icon"></span> SUBMITTING REQUEST ...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                const alertBox = document.getElementById('dynamicAlert');
                if(alertBox) {
                    alertBox.style.display = 'block';
                    alertBox.className = 'alert alert-success';
                    alertBox.innerHTML = '<i class="fas fa-check-circle"></i> ✅ Petty cash request submitted successfully! (DEMO) All fields validated including bank account number.';
                    setTimeout(() => {
                        alertBox.style.display = 'none';
                    }, 4000);
                } else {
                    alert("✅ [DEMO] Petty Cash Request submitted. Bank account validation passed.");
                }
                submitBtn.classList.remove('loading');
                submitBtn.innerHTML = '🧾 SUBMIT PETTY CASH REQUEST 💰';
                submitBtn.disabled = false;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }, 1300);
        });
        
        // Initial preview
        updatePreviewAndWords();
        if(amountInput.value && (!wordsInput.value || wordsInput.value.trim() === "")) {
            wordsInput.value = numberToWordsTsh(amountInput.value);
        }
        
        // Add required indicator stars for visual emphasis
        document.querySelectorAll('strong').forEach(strong => {
            let parentCell = strong.closest('td');
            if(parentCell) {
                let requiredInput = parentCell.querySelector('input[required], select[required], textarea[required]');
                if(requiredInput && !strong.querySelector('.req-star')) {
                    let starSpan = document.createElement('span');
                    starSpan.textContent = ' *';
                    starSpan.style.color = '#dc2626';
                    starSpan.style.fontWeight = 'bold';
                    starSpan.classList.add('req-star');
                    strong.appendChild(starSpan);
                }
            }
        });
    })();
</script>
</body>
</html>