<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HQ Approval | Petty Cash #{{ $request_id }} | FABEC</title>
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
        .form-container {
            background: white;
            border-radius: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(102, 126, 234, 0.15);
            padding: 2rem;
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
        .readonly-input, .readonly-select, .readonly-textarea {
            width: 100%;
            font-size: 15px;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 18px;
            background: #f8fafc;
            font-weight: 500;
            color: #0c0a2a;
            cursor: default;
            pointer-events: none;
            opacity: 0.85;
        }
        .readonly-textarea {
            min-height: 110px;
            resize: vertical;
            background: #f1f5f9;
        }
        .readonly-select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236366f1' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 18px center;
            background-size: 18px;
        }
        .badge-approved {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 8px 18px;
            border-radius: 60px;
            font-weight: 700;
            font-size: 14px;
            border: 2px solid #22c55e;
            margin-left: 12px;
        }
        .badge-pending {
            display: inline-block;
            background: #fef9c3;
            color: #854d0e;
            padding: 8px 18px;
            border-radius: 60px;
            font-weight: 700;
            font-size: 14px;
            border: 2px solid #eab308;
            margin-left: 12px;
        }
        .badge-rejected {
            display: inline-block;
            background: #fee2e2;
            color: #991b1b;
            padding: 8px 18px;
            border-radius: 60px;
            font-weight: 700;
            font-size: 14px;
            border: 2px solid #ef4444;
            margin-left: 12px;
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
        .sync-badge {
            background: #eef2ff;
            border-radius: 36px;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 700;
            cursor: default;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #4f46e5;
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
        .approval-actions {
            display: flex;
            gap: 16px;
            margin-top: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .btn-approve {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
            color: white;
            padding: 16px 40px;
            border-radius: 60px;
            font-weight: 800;
            font-size: 18px;
            cursor: pointer;
            transition: 0.25s;
            box-shadow: 0 12px 28px -8px #22c55e80;
            flex: 1 1 auto;
            min-width: 160px;
        }
        .btn-approve:hover {
            transform: scale(1.04);
            box-shadow: 0 18px 32px -8px #16a34a;
        }
        .btn-approve:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        .btn-reject {
            background: linear-gradient(135deg, #ef4444, #b91c1c);
            border: none;
            color: white;
            padding: 16px 40px;
            border-radius: 60px;
            font-weight: 800;
            font-size: 18px;
            cursor: pointer;
            transition: 0.25s;
            box-shadow: 0 12px 28px -8px #ef444480;
            flex: 1 1 auto;
            min-width: 160px;
        }
        .btn-reject:hover {
            transform: scale(1.04);
            box-shadow: 0 18px 32px -8px #b91c1c;
        }
        .btn-reject:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        .footer-text {
            margin-top: 32px;
            text-align: center;
            font-size: 11px;
            color: #5b6e8c;
            border-top: 1.5px dashed #cbd5e1;
            padding-top: 20px;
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
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 60px;
            font-weight: 700;
            font-size: 13px;
            margin-left: 8px;
        }
        .status-approved {
            background: #dcfce7;
            color: #166534;
            border: 2px solid #22c55e;
        }
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
            border: 2px solid #ef4444;
        }
        .status-pending {
            background: #fef9c3;
            color: #854d0e;
            border: 2px solid #eab308;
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
            .approval-actions {
                flex-direction: column;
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
        <h1><span class="header-emoji">✅</span> HQ APPROVAL <span style="font-size:20px; color:#1e293b;">| PETTY CASH #{{ $request_id }}</span></h1>
        <small style="font-weight: 600; background: #eef2ff; padding: 4px 14px; border-radius: 40px;">FIL.IMS.SOP.FIN.PCRF | TSH (Tanzanian Shillings)</small>
        
        @php
            $status = $status ?? 'pending';
        @endphp
        <span class="status-badge status-{{ $status }}">
            <i class="fas fa-{{ $status === 'approved' ? 'check-circle' : ($status === 'rejected' ? 'times-circle' : 'clock') }}"></i>
            {{ strtoupper($status) }}
        </span>
    </div>

    <!-- Alert Container -->
    <div id="dynamicAlert" style="display: none;" class="alert"></div>

    <!-- APPROVAL FORM (READ-ONLY DATA) -->
    <form id="approvalForm">
        @csrf
        <input type="hidden" name="request_id" value="{{ $request_id }}">
        
        <table class="form-table">
            <!-- Row 1: Requester + Date -->
            <tr>
                <td>
                    <strong><span class="field-emoji">👤</span> REQUESTER NAME</strong>
                    <input type="text" class="readonly-input" value="{{ $user_name }}" readonly>
                </td>
                <td>
                    <strong><span class="field-emoji">📅</span> DATE</strong>
                    <input type="text" class="readonly-input" value="{{ $date }}" readonly>
                </td>
            </tr>
            <!-- Department + Site -->
            <tr>
                <td>
                    <strong><span class="field-emoji">🏢</span> DEPARTMENT</strong>
                    <input type="text" class="readonly-input" value="{{ $department_name }}" readonly>
                </td>
                <td>
                    <strong><span class="field-emoji">📍</span> SITE/STATION</strong>
                    <input type="text" class="readonly-input" value="{{ $site }}" readonly>
                </td>
            </tr>
            <!-- Service Category + Mode of Payment -->
            <tr>
                <td>
                    <strong><span class="field-emoji">🔧</span> SERVICE CATEGORY</strong>
                    <input type="text" class="readonly-input" value="{{ $service_category }}" readonly>
                </td>
                <td>
                    <strong><span class="field-emoji">💳</span> MODE OF PAYMENT</strong>
                    <input type="text" class="readonly-input" value="{{ $mode_of_payment }}" readonly>
                </td>
            </tr>
            <!-- Bank / Phone details (conditional) -->
            <tr>
                <td colspan="2">
                    <strong><span class="field-emoji">💳</span> PAYMENT DETAILS</strong>
                    <input type="text" class="readonly-input" value="{{ $payment_details }}" readonly>
                    <div class="interactive-hint"><i class="fas fa-info-circle"></i> Payment method: {{ $mode_of_payment }}</div>
                </td>
            </tr>
            <!-- Phone No (always visible) + Bank Account (if any) -->
            <tr>
                <td>
                    <strong><span class="field-emoji">📞</span> PHONE NO</strong>
                    <input type="text" class="readonly-input" value="{{ $phone_no }}" readonly>
                </td>
                <td>
                    <strong><span class="field-emoji">🏦</span> BANK ACCOUNT (if applicable)</strong>
                    <input type="text" class="readonly-input" value="{{ $bank_no }}" readonly>
                </td>
            </tr>
            <!-- Description -->
            <tr>
                <td colspan="2">
                    <strong><span class="field-emoji">📝</span> DESCRIPTION</strong>
                    <textarea class="readonly-textarea" readonly>{{ $description }}</textarea>
                </td>
            </tr>
            <!-- Attachments -->
            <tr>
                <td>
                    <strong><span class="field-emoji">📎</span> ATTACHMENT 01</strong>
                    <div class="readonly-input" style="background:#f1f5f9; padding:14px 18px; border-radius:18px; border:2px solid #e2e8f0; pointer-events:none;">
                        <i class="fas fa-file"></i> {{ $file1_name ?? 'No file attached' }}
                    </div>
                </td>
                <td>
                    <strong><span class="field-emoji">📎</span> ATTACHMENT 02</strong>
                    <div class="readonly-input" style="background:#f1f5f9; padding:14px 18px; border-radius:18px; border:2px solid #e2e8f0; pointer-events:none;">
                        <i class="fas fa-file"></i> {{ $file2_name ?? 'No file attached' }}
                    </div>
                </td>
            </tr>
            <!-- Amount TSH -->
            <tr>
                <td colspan="2">
                    <strong><span class="field-emoji">💰</span> AMOUNT (TSH)</strong>
                    <input type="text" class="readonly-input" value="{{ $total_amount_formatted }} TSH" readonly>
                </td>
            </tr>
            <!-- Amount in Words -->
            <tr>
                <td colspan="2">
                    <strong><span class="field-emoji">🔤</span> AMOUNT IN WORDS</strong>
                    <input type="text" class="readonly-input" value="{{ $words_amount }}" readonly>
                </td>
            </tr>
            
            @if(($status ?? 'pending') === 'pending')
            <!-- APPROVAL ACTIONS (only if pending) -->
            <tr>
                <td colspan="2" style="background: #f8fafc; border: 2px solid #e2e8f0;">
                    <strong style="justify-content: center; font-size: 18px; color: #1e293b;">
                        <i class="fas fa-gavel"></i> DECISION
                    </strong>
                    <div class="approval-actions">
                        <button type="button" class="btn-approve" id="approveBtn">
                            <i class="fas fa-check-circle"></i> APPROVE
                        </button>
                        <button type="button" class="btn-reject" id="rejectBtn">
                            <i class="fas fa-times-circle"></i> REJECT
                        </button>
                    </div>
                    <div class="interactive-hint" style="width:100%; justify-content:center; margin-top:10px;">
                        <i class="fas fa-info-circle"></i> Approving will finalize the request. Reject will return it to the requester.
                    </div>
                </td>
            </tr>
            @else
            <!-- Status Display (already processed) -->
            <tr>
                <td colspan="2" style="background: #f8fafc; border: 2px solid #e2e8f0; text-align: center;">
                    <strong style="justify-content: center; font-size: 18px; color: #1e293b;">
                        <i class="fas fa-info-circle"></i> REQUEST STATUS
                    </strong>
                    <div style="padding: 20px 0; font-size: 20px; font-weight: 700;">
                        @if(($status ?? 'pending') === 'approved')
                            <span style="color: #16a34a;">✅ APPROVED</span>
                        @elseif(($status ?? 'pending') === 'rejected')
                            <span style="color: #dc2626;">❌ REJECTED</span>
                        @else
                            <span style="color: #eab308;">⏳ PENDING</span>
                        @endif
                    </div>
                    <div class="interactive-hint" style="width:100%; justify-content:center; margin-top:10px;">
                        <i class="fas fa-clock"></i> This request has already been processed.
                    </div>
                </td>
            </tr>
            @endif
        </table>
        <div class="footer-text">
            <em>Revision status: 03 | Effective date: September 2022 | Page 1 of 1 | 💱 All amounts in Tanzanian Shillings (TSH /=)</em>
        </div>
    </form>
</div>

<script>
    (function() {
        const approveBtn = document.getElementById('approveBtn');
        const rejectBtn = document.getElementById('rejectBtn');
        const alertBox = document.getElementById('dynamicAlert');
        const requestId = {{ $request_id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function showAlert(message, type) {
            if (alertBox) {
                alertBox.style.display = 'block';
                alertBox.className = 'alert alert-' + type;
                alertBox.innerHTML = '<i class="fas fa-' + (type === 'success' ? 'check-circle' : 'exclamation-circle') + '"></i> ' + message;
                
                // Auto-hide after 5 seconds
                clearTimeout(window.alertTimeout);
                window.alertTimeout = setTimeout(() => {
                    alertBox.style.display = 'none';
                }, 5000);
            } else {
                alert(message);
            }
        }

        function processAction(action) {
            const confirmMsg = action === 'approve' 
                ? '⚠️ Confirm approval of Petty Cash Request #' + requestId + '?' 
                : '⚠️ Confirm rejection of Petty Cash Request #' + requestId + '?';
            
            if (!confirm(confirmMsg)) {
                return;
            }

            const button = action === 'approve' ? approveBtn : rejectBtn;
            const originalHtml = button.innerHTML;
            
            // Disable buttons
            approveBtn.disabled = true;
            rejectBtn.disabled = true;
            button.innerHTML = '<span class="spinner-icon"></span> PROCESSING...';

            // Send AJAX request
            fetch('{{ route("hq-approval.process") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    request_id: requestId,
                    action: action
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    
                    // Update UI
                    const statusBadge = document.querySelector('.status-badge');
                    if (action === 'approve') {
                        statusBadge.className = 'status-badge status-approved';
                        statusBadge.innerHTML = '<i class="fas fa-check-circle"></i> APPROVED';
                        approveBtn.innerHTML = '<i class="fas fa-check-circle"></i> APPROVED';
                        approveBtn.style.background = 'linear-gradient(135deg, #22c55e, #15803d)';
                    } else {
                        statusBadge.className = 'status-badge status-rejected';
                        statusBadge.innerHTML = '<i class="fas fa-times-circle"></i> REJECTED';
                        rejectBtn.innerHTML = '<i class="fas fa-times-circle"></i> REJECTED';
                        rejectBtn.style.background = 'linear-gradient(135deg, #ef4444, #991b1b)';
                    }
                    
                    // Remove action buttons after 2 seconds
                    setTimeout(() => {
                        const actionRow = document.querySelector('.approval-actions');
                        if (actionRow) {
                            actionRow.parentElement.innerHTML = `
                                <strong style="justify-content: center; font-size: 18px; color: #1e293b;">
                                    <i class="fas fa-info-circle"></i> REQUEST STATUS
                                </strong>
                                <div style="padding: 20px 0; font-size: 20px; font-weight: 700;">
                                    <span style="color: ${action === 'approve' ? '#16a34a' : '#dc2626'};">
                                        ${action === 'approve' ? '✅ APPROVED' : '❌ REJECTED'}
                                    </span>
                                </div>
                                <div class="interactive-hint" style="width:100%; justify-content:center; margin-top:10px;">
                                    <i class="fas fa-clock"></i> This request has been processed.
                                </div>
                            `;
                        }
                    }, 2000);
                    
                } else {
                    showAlert(data.message || 'An error occurred.', 'error');
                    approveBtn.disabled = false;
                    rejectBtn.disabled = false;
                    button.innerHTML = originalHtml;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Network error. Please try again.', 'error');
                approveBtn.disabled = false;
                rejectBtn.disabled = false;
                button.innerHTML = originalHtml;
            });
        }

        // Event listeners
        if (approveBtn) {
            approveBtn.addEventListener('click', function() {
                processAction('approve');
            });
        }

        if (rejectBtn) {
            rejectBtn.addEventListener('click', function() {
                processAction('reject');
            });
        }

        // Disable right-click on readonly fields (optional)
        document.querySelectorAll('.readonly-input, .readonly-textarea').forEach(el => {
            el.addEventListener('contextmenu', (e) => e.preventDefault());
        });
    })();
</script>
</body>
</html>