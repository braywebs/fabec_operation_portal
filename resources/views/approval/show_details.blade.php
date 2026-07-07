@extends('layouts.app')

@section('content')
<style>
    /* ============================================================
       PAGE HEADER
    ============================================================ */
    .details-header {
        background: white;
        border-radius: 15px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .details-header h2 {
        margin: 0;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .details-header h2 small {
        font-size: 0.9rem;
        font-weight: normal;
        color: #666;
    }
    
    .header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: #6c757d;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }
    
    .btn-back:hover {
        background: #5a6268;
        color: white;
        transform: translateY(-2px);
        text-decoration: none;
    }
    
    /* ============================================================
       STATUS BADGE (Large)
    ============================================================ */
    .status-badge-large {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 1.1rem;
        border: 2px solid;
    }
    
    /* ============================================================
       DETAILS CARDS
    ============================================================ */
    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .detail-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .detail-card.full-width {
        grid-column: 1 / -1;
    }
    
    .detail-card h4 {
        color: #2c3e50;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .detail-card h4 i {
        color: #667eea;
    }
    
    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 0.6rem 0;
        border-bottom: 1px solid #f5f5f5;
    }
    
    .detail-row:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        font-weight: 600;
        color: #666;
        font-size: 0.9rem;
    }
    
    .detail-value {
        color: #2c3e50;
        text-align: right;
        max-width: 60%;
        word-break: break-word;
        font-size: 0.9rem;
    }
    
    .detail-value.amount {
        font-size: 1.2rem;
        font-weight: bold;
        color: #28a745;
    }
    
    .description-box {
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid #667eea;
        color: #444;
        line-height: 1.8;
        font-size: 0.95rem;
    }
    
    /* ============================================================
       ATTACHMENTS
    ============================================================ */
    .attachment-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 15px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 10px;
        border: 1px solid #e0e0e0;
        transition: all 0.2s;
    }
    
    .attachment-item:hover {
        background: #eef2ff;
        border-color: #667eea;
    }
    
    .attachment-item i {
        font-size: 1.5rem;
        color: #667eea;
    }
    
    .attachment-item .file-name {
        flex: 1;
        font-weight: 500;
        color: #2c3e50;
    }
    
    .btn-download {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #667eea;
        color: white;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }
    
    .btn-download:hover {
        background: #5a6fd6;
        color: white;
        transform: scale(1.05);
        text-decoration: none;
    }
    
    /* ============================================================
       APPROVAL ACTIONS
    ============================================================ */
    .approval-actions {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-top: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        text-align: center;
    }
    
    .approval-actions h4 {
        color: #2c3e50;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .approval-buttons {
        display: flex;
        gap: 1.5rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-approve {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 40px;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(40,167,69,0.3);
        min-width: 180px;
        justify-content: center;
    }
    
    .btn-approve:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(40,167,69,0.4);
    }
    
    .btn-approve:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    .btn-reject {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 40px;
        background: linear-gradient(135deg, #dc3545, #f86c6b);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(220,53,69,0.3);
        min-width: 180px;
        justify-content: center;
    }
    
    .btn-reject:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(220,53,69,0.4);
    }
    
    .btn-reject:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    /* ============================================================
       REJECTION REASON MODAL
    ============================================================ */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }
    
    .modal-overlay.active {
        display: flex;
    }
    
    .modal-content {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        max-width: 600px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 1rem;
    }
    
    .modal-header h3 {
        margin: 0;
        color: #dc3545;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .close-modal {
        background: none;
        border: none;
        font-size: 1.8rem;
        cursor: pointer;
        color: #999;
        transition: all 0.2s;
    }
    
    .close-modal:hover {
        color: #333;
        transform: rotate(90deg);
    }
    
    .modal-body {
        margin-bottom: 1.5rem;
    }
    
    .modal-body label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .modal-body textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.95rem;
        resize: vertical;
        min-height: 120px;
        transition: all 0.3s ease;
    }
    
    .modal-body textarea:focus {
        outline: none;
        border-color: #dc3545;
        box-shadow: 0 0 0 3px rgba(220,53,69,0.1);
    }
    
    .modal-footer {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        border-top: 2px solid #f0f0f0;
        padding-top: 1rem;
    }
    
    .btn-cancel {
        padding: 10px 24px;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s;
    }
    
    .btn-cancel:hover {
        background: #5a6268;
    }
    
    .btn-confirm-reject {
        padding: 10px 24px;
        background: linear-gradient(135deg, #dc3545, #f86c6b);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s;
    }
    
    .btn-confirm-reject:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(220,53,69,0.3);
    }
    
    .btn-confirm-reject:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    /* ============================================================
       TOAST NOTIFICATION
    ============================================================ */
    .toast {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        z-index: 2000;
        display: none;
        animation: slideIn 0.3s ease;
        max-width: 400px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .toast.success {
        background: linear-gradient(135deg, #28a745, #20c997);
    }
    
    .toast.error {
        background: linear-gradient(135deg, #dc3545, #f86c6b);
    }
    
    .toast.info {
        background: linear-gradient(135deg, #17a2b8, #6f42c1);
    }
    
    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 992px) {
        .details-grid {
            grid-template-columns: 1fr;
        }
        
        .detail-card.full-width {
            grid-column: 1;
        }
    }
    
    @media (max-width: 768px) {
        .details-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .header-actions {
            width: 100%;
        }
        
        .header-actions .btn-back {
            width: 100%;
            justify-content: center;
        }
        
        .detail-row {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .detail-value {
            text-align: left;
            max-width: 100%;
            margin-top: 0.25rem;
        }
        
        .approval-buttons {
            flex-direction: column;
            width: 100%;
        }
        
        .btn-approve,
        .btn-reject {
            width: 100%;
        }
        
        .modal-content {
            padding: 1.5rem;
        }
        
        .modal-footer {
            flex-direction: column;
        }
        
        .btn-cancel,
        .btn-confirm-reject {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="container">
    <!-- ============================================================
    TOAST NOTIFICATION
    ============================================================ -->
    <div id="toast" class="toast"></div>

    <!-- ============================================================
    HEADER
    ============================================================ -->
    <div class="details-header">
        <h2>
            📄 Request Details
            <small>#{{ $request->request_id }}</small>
            <span class="status-badge-large {{ $statusConfig['badge_class'] }}" 
                  style="background: {{ $statusConfig['bg_color'] }}; 
                         color: {{ $statusConfig['text_color'] }}; 
                         border-color: {{ $statusConfig['border_color'] }};">
                {{ $statusConfig['icon'] }} {{ $statusConfig['text'] }}
            </span>
        </h2>
        <div class="header-actions">
            <a href="{{ route('request_list') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <!-- ============================================================
    DETAILS GRID
    ============================================================ -->
    <div class="details-grid">
        
        <!-- BASIC INFORMATION -->
        <div class="detail-card">
            <h4><i class="fas fa-info-circle"></i> Basic Information</h4>
            <div class="detail-row">
                <span class="detail-label">Request ID</span>
                <span class="detail-value"><strong>#{{ $request->request_id }}</strong></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Requester</span>
                <span class="detail-value">{{ $request->request_name ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date</span>
                <span class="detail-value">{{ $request->date ? date('d-m-Y', strtotime($request->date)) : 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Department</span>
                <span class="detail-value">{{ $request->department_name ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Site</span>
                <span class="detail-value">{{ $request->site ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- SERVICE DETAILS -->
        <div class="detail-card">
            <h4><i class="fas fa-cogs"></i> Service Details</h4>
            <div class="detail-row">
                <span class="detail-label">Service Category</span>
                <span class="detail-value">{{ $request->service_category ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Mode of Payment</span>
                <span class="detail-value"><strong>{{ $request->mode_of_payment ?? 'Cash' }}</strong></span>
            </div>
            
            @if($request->mode_of_payment == 'Bank')
            <div class="detail-row">
                <span class="detail-label">Bank Name</span>
                <span class="detail-value">{{ $request->bank_name ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Bank Account</span>
                <span class="detail-value">{{ $request->bank_no ?? 'N/A' }}</span>
            </div>
            @endif
            
            @if($request->mode_of_payment == 'Phone')
            <div class="detail-row">
                <span class="detail-label">Phone Provider</span>
                <span class="detail-value">{{ $request->phone_provider ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Phone Number</span>
                <span class="detail-value">{{ $request->phone_no ?? 'N/A' }}</span>
            </div>
            @endif
        </div>

        <!-- FINANCIAL DETAILS -->
        <div class="detail-card">
            <h4><i class="fas fa-money-bill-wave"></i> Financial Details</h4>
            <div class="detail-row">
                <span class="detail-label">Total Amount</span>
                <span class="detail-value amount">{{ number_format($request->total_amount, 2) }} TSH</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Amount in Words</span>
                <span class="detail-value">{{ $request->words_amount ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- STATUS INFORMATION -->
        <div class="detail-card">
            <h4><i class="fas fa-tasks"></i> Status Information</h4>
            <div class="detail-row">
                <span class="detail-label">Current Status</span>
                <span class="detail-value">
                    <span class="status-badge-large {{ $statusConfig['badge_class'] }}" 
                          style="background: {{ $statusConfig['bg_color'] }}; 
                                 color: {{ $statusConfig['text_color'] }}; 
                                 border-color: {{ $statusConfig['border_color'] }};
                                 font-size: 0.85rem;
                                 padding: 4px 14px;">
                        {{ $statusConfig['icon'] }} {{ $statusConfig['text'] }}
                    </span>
                </span>
            </div>
            @if($request->approved_at)
            <div class="detail-row">
                <span class="detail-label">Approved/Processed At</span>
                <span class="detail-value">{{ date('d-m-Y H:i:s', strtotime($request->approved_at)) }}</span>
            </div>
            @endif
            @if($request->approved_by)
            <div class="detail-row">
                <span class="detail-label">Approved By (ID)</span>
                <span class="detail-value">User #{{ $request->approved_by }}</span>
            </div>
            @endif
            @if($request->current_approver_role)
            <div class="detail-row">
                <span class="detail-label">Approver Role</span>
                <span class="detail-value">{{ $request->current_approver_role }}</span>
            </div>
            @endif
            @if($request->rejection_reason)
            <div class="detail-row">
                <span class="detail-label">Rejection Reason</span>
                <span class="detail-value" style="color: #dc3545; font-weight: 500;">{{ $request->rejection_reason }}</span>
            </div>
            @endif
        </div>

        <!-- DESCRIPTION - Full Width -->
        <div class="detail-card full-width">
            <h4><i class="fas fa-file-alt"></i> Description</h4>
            <div class="description-box">
                {{ nl2br(e($request->description ?? 'No description provided.')) }}
            </div>
        </div>

        <!-- ATTACHMENTS - Full Width -->
        @if(count($attachments) > 0)
        <div class="detail-card full-width">
            <h4><i class="fas fa-paperclip"></i> Attachments</h4>
            @foreach($attachments as $attachment)
            <div class="attachment-item">
                <i class="fas fa-file-pdf"></i>
                <span class="file-name">{{ $attachment['name'] }}</span>
                <a href="{{ $attachment['url'] }}" target="_blank" class="btn-download">
                    <i class="fas fa-download"></i> View
                </a>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    <!-- ============================================================
    APPROVAL ACTIONS (Only show if pending)
    ============================================================ -->
    @if($request->status == 'pending')
    <div class="approval-actions">
        <h4><i class="fas fa-gavel"></i> Approval Actions</h4>
        <div class="approval-buttons">
            <button type="button" class="btn-approve" id="approveBtn">
                <i class="fas fa-check-circle"></i> Approve Request
            </button>
            <button type="button" class="btn-reject" id="rejectBtn">
                <i class="fas fa-times-circle"></i> Reject Request
            </button>
        </div>
        <p style="margin-top: 1rem; color: #666; font-size: 0.9rem;">
            <i class="fas fa-info-circle"></i> 
            Approving will finalize the request. Rejecting will require a reason.
        </p>
    </div>
    @else
    <!-- Already Processed -->
    <div class="approval-actions" style="background: #f8f9fa;">
        <h4><i class="fas fa-info-circle"></i> Request Already Processed</h4>
        <p style="color: #666; font-size: 1rem;">
            This request has been <strong>{{ $statusConfig['text'] }}</strong> and cannot be modified.
        </p>
        @if($request->rejection_reason)
        <div style="margin-top: 1rem; padding: 1rem; background: #f8d7da; border-radius: 8px; border-left: 4px solid #dc3545; text-align: left;">
            <strong style="color: #721c24;">Rejection Reason:</strong>
            <p style="margin-top: 0.5rem; color: #721c24;">{{ $request->rejection_reason }}</p>
        </div>
        @endif
    </div>
    @endif

    <!-- ============================================================
    REJECTION REASON MODAL
    ============================================================ -->
    <div id="rejectionModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-exclamation-triangle"></i> Rejection Reason</h3>
                <button class="close-modal" onclick="closeRejectionModal()">&times;</button>
            </div>
            <div class="modal-body">
                <label for="rejectionReason">Please provide a reason for rejecting this request:</label>
                <textarea id="rejectionReason" placeholder="Enter your rejection reason here..."></textarea>
                <small style="color: #666; display: block; margin-top: 0.5rem;">
                    <i class="fas fa-info-circle"></i> This reason will be visible to the requester.
                </small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeRejectionModal()">Cancel</button>
                <button type="button" class="btn-confirm-reject" id="confirmRejectBtn">
                    <i class="fas fa-times-circle"></i> Confirm Rejection
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
JAVASCRIPT
============================================================ -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // ============================================================
    // CSRF TOKEN SETUP - FIXED
    // ============================================================
    // Get CSRF token from meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    if (csrfToken) {
        // Set for all AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });
    } else {
        console.error('CSRF token not found. Please ensure the meta tag is present.');
    }

    // ============================================================
    // VARIABLES
    // ============================================================
    const requestId = {{ $request->request_id }};
    const approveBtn = document.getElementById('approveBtn');
    const rejectBtn = document.getElementById('rejectBtn');
    const rejectionModal = document.getElementById('rejectionModal');
    const confirmRejectBtn = document.getElementById('confirmRejectBtn');
    const rejectionReason = document.getElementById('rejectionReason');

    // ============================================================
    // TOAST NOTIFICATION
    // ============================================================
    function showToast(message, type) {
        const toast = document.getElementById('toast');
        toast.className = 'toast ' + type;
        toast.textContent = message;
        toast.style.display = 'block';
        
        setTimeout(() => {
            toast.style.display = 'none';
        }, 5000);
    }

    // ============================================================
    // PROCESS APPROVAL - FIXED
    // ============================================================
    function processApproval(action, reason = null) {
        // Disable buttons
        if (approveBtn) approveBtn.disabled = true;
        if (rejectBtn) rejectBtn.disabled = true;
        if (confirmRejectBtn) confirmRejectBtn.disabled = true;

        const data = {
            request_id: requestId,
            action: action
        };

        if (reason) {
            data.rejection_reason = reason;
        }

        // Log the data being sent for debugging
        console.log('Sending data:', data);

        $.ajax({
            url: '{{ route("approval.process") }}',
            method: 'POST',
            data: JSON.stringify(data),
            contentType: 'application/json',
            dataType: 'json',
            success: function(response) {
                console.log('Response:', response);
                if (response.success) {
                    showToast(response.message, 'success');
                    
                    // Update UI - reload page after delay
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    showToast(response.message, 'error');
                    // Re-enable buttons
                    if (approveBtn) approveBtn.disabled = false;
                    if (rejectBtn) rejectBtn.disabled = false;
                    if (confirmRejectBtn) confirmRejectBtn.disabled = false;
                }
            },
            error: function(xhr) {
                console.error('AJAX Error:', xhr);
                let errorMsg = 'An error occurred. Please try again.';
                
                // Check for CSRF error specifically
                if (xhr.status === 419) {
                    errorMsg = 'Session expired or CSRF token mismatch. Please refresh the page and try again.';
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                
                showToast(errorMsg, 'error');
                
                // Re-enable buttons
                if (approveBtn) approveBtn.disabled = false;
                if (rejectBtn) rejectBtn.disabled = false;
                if (confirmRejectBtn) confirmRejectBtn.disabled = false;
            }
        });
    }

    // ============================================================
    // APPROVE BUTTON
    // ============================================================
    if (approveBtn) {
        approveBtn.addEventListener('click', function() {
            if (confirm('⚠️ Are you sure you want to approve this request?\n\nRequest #' + requestId)) {
                processApproval('approve');
            }
        });
    }

    // ============================================================
    // REJECT BUTTON - Show Modal
    // ============================================================
    if (rejectBtn) {
        rejectBtn.addEventListener('click', function() {
            rejectionModal.classList.add('active');
            rejectionReason.value = '';
            rejectionReason.focus();
        });
    }

    // ============================================================
    // CONFIRM REJECTION
    // ============================================================
    if (confirmRejectBtn) {
        confirmRejectBtn.addEventListener('click', function() {
            const reason = rejectionReason.value.trim();
            
            if (!reason) {
                showToast('Please provide a reason for rejection.', 'error');
                rejectionReason.focus();
                return;
            }
            
            if (reason.length < 10) {
                showToast('Please provide a more detailed reason (at least 10 characters).', 'error');
                rejectionReason.focus();
                return;
            }
            
            if (confirm('⚠️ Are you sure you want to reject this request?\n\nRequest #' + requestId)) {
                closeRejectionModal();
                processApproval('reject', reason);
            }
        });
    }

    // ============================================================
    // CLOSE REJECTION MODAL
    // ============================================================
    function closeRejectionModal() {
        rejectionModal.classList.remove('active');
        rejectionReason.value = '';
    }

    // Close modal when clicking outside
    if (rejectionModal) {
        rejectionModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectionModal();
            }
        });
    }

    // ============================================================
    // KEYBOARD SHORTCUTS
    // ============================================================
    document.addEventListener('keydown', function(e) {
        // ESC - Close modal
        if (e.key === 'Escape') {
            if (rejectionModal && rejectionModal.classList.contains('active')) {
                closeRejectionModal();
            }
        }
        
        // Ctrl+Enter - Submit rejection (when modal is open)
        if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
            if (rejectionModal && rejectionModal.classList.contains('active') && confirmRejectBtn) {
                confirmRejectBtn.click();
            }
        }
    });

    // ============================================================
    // AUTO-RESIZE TEXTAREA
    // ============================================================
    if (rejectionReason) {
        rejectionReason.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    }
</script>
@endsection