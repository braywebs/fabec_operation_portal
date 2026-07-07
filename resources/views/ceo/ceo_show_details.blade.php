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
        flex-wrap: wrap;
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
       APPROVAL MODAL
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
        max-height: 90vh;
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
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .modal-header h3.approve {
        color: #28a745;
    }
    
    .modal-header h3.reject {
        color: #dc3545;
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
    
    /* Request Summary Box */
    .request-summary {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #667eea;
    }
    
    .request-summary .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e9ecef;
    }
    
    .request-summary .summary-row:last-child {
        border-bottom: none;
    }
    
    .request-summary .summary-label {
        font-weight: 600;
        color: #666;
    }
    
    .request-summary .summary-value {
        color: #2c3e50;
        font-weight: 500;
    }
    
    .request-summary .summary-value.amount {
        color: #28a745;
        font-size: 1.2rem;
        font-weight: 700;
    }
    
    .request-summary .summary-value.email {
        color: #667eea;
    }
    
    .modal-body label {
        display: block;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .modal-body label .required {
        color: #dc3545;
        font-weight: 700;
    }
    
    .modal-body textarea {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.95rem;
        resize: vertical;
        min-height: 100px;
        transition: all 0.3s ease;
    }
    
    .modal-body textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
    }
    
    .modal-body textarea.approve-focus:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 3px rgba(40,167,69,0.1);
    }
    
    .modal-body textarea.reject-focus:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 3px rgba(220,53,69,0.1);
    }
    
    .character-count {
        text-align: right;
        font-size: 0.85rem;
        color: #999;
        margin-top: 0.25rem;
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
    
    .btn-confirm-approve {
        padding: 10px 30px;
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-confirm-approve:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(40,167,69,0.3);
    }
    
    .btn-confirm-approve:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }
    
    .btn-confirm-reject {
        padding: 10px 30px;
        background: linear-gradient(135deg, #dc3545, #f86c6b);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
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
        
        .details-header h2 {
            font-size: 1.2rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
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
        .btn-confirm-approve,
        .btn-confirm-reject {
            width: 100%;
            justify-content: center;
        }
        
        .request-summary .summary-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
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
            <i class="fas fa-file-alt"></i> Request Details
            <small>#{{ $request->request_id }}</small>
            <span class="status-badge-large {{ $statusConfig['badge_class'] ?? 'status-pending' }}" 
                  style="background: {{ $statusConfig['bg_color'] ?? '#fff3cd' }}; 
                         color: {{ $statusConfig['text_color'] ?? '#856404' }}; 
                         border-color: {{ $statusConfig['border_color'] ?? '#ffc107' }};">
                {{ $statusConfig['icon'] ?? '📋' }} {{ $statusConfig['text'] ?? 'Pending' }}
            </span>
        </h2>
        <div class="header-actions">
            <a href="{{ route('ceo.request_list', ['status' => 'ceo_approved']) }}" class="btn-back">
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
                <span class="detail-label">Requester Email</span>
                <span class="detail-value">{{ $requesterEmail ?? 'N/A' }}</span>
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
            
            @if(($request->mode_of_payment ?? '') == 'Bank')
            <div class="detail-row">
                <span class="detail-label">Bank Name</span>
                <span class="detail-value">{{ $request->bank_name ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Bank Account</span>
                <span class="detail-value">{{ $request->bank_no ?? 'N/A' }}</span>
            </div>
            @endif
            
            @if(($request->mode_of_payment ?? '') == 'Phone')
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
                <span class="detail-value amount">{{ number_format($request->total_amount ?? 0, 2) }} TSH</span>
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
                    <span class="status-badge-large {{ $statusConfig['badge_class'] ?? 'status-pending' }}" 
                          style="background: {{ $statusConfig['bg_color'] ?? '#fff3cd' }}; 
                                 color: {{ $statusConfig['text_color'] ?? '#856404' }}; 
                                 border-color: {{ $statusConfig['border_color'] ?? '#ffc107' }};
                                 font-size: 0.85rem;
                                 padding: 4px 14px;">
                        {{ $statusConfig['icon'] ?? '📋' }} {{ $statusConfig['text'] ?? 'Pending' }}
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
            @if($request->current_approver_role ?? false)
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
        @if(count($attachments ?? []) > 0)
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
    APPROVAL ACTIONS (Only show if not CEO approved yet)
    ============================================================ -->
    @if(!$isCeoApproved && ($request->status == 'approved' || $request->status == 'pending'))
    <div class="approval-actions">
        <h4><i class="fas fa-gavel"></i> CEO/DAF Approval Actions</h4>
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
    @elseif($isCeoApproved || $request->status == 'processed')
    <!-- Already CEO Approved -->
    <div class="approval-actions" style="background: #d4edda; border: 2px solid #28a745;">
        <h4 style="color: #155724;">
            <i class="fas fa-check-circle" style="color: #28a745;"></i> 
            CEO/DAF Approved
        </h4>
        <p style="color: #155724; font-size: 1rem;">
            This request has been <strong>approved by CEO/DAF</strong> and cannot be modified.
        </p>
    </div>
    @elseif($request->status == 'rejected')
    <!-- Already Rejected -->
    <div class="approval-actions" style="background: #f8d7da; border: 2px solid #dc3545;">
        <h4 style="color: #721c24;">
            <i class="fas fa-times-circle" style="color: #dc3545;"></i> 
            Rejected
        </h4>
        <p style="color: #721c24; font-size: 1rem;">
            This request has been <strong>rejected</strong> and cannot be modified.
        </p>
        @if($request->rejection_reason)
        <div style="margin-top: 1rem; padding: 1rem; background: white; border-radius: 8px; border-left: 4px solid #dc3545; text-align: left;">
            <strong style="color: #721c24;">Rejection Reason:</strong>
            <p style="margin-top: 0.5rem; color: #721c24;">{{ $request->rejection_reason }}</p>
        </div>
        @endif
    </div>
    @endif

    <!-- ============================================================
    APPROVAL MODAL
    ============================================================ -->
    <div id="approvalModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="approve" id="modalTitle">
                    <i class="fas fa-check-circle"></i> Confirm Approval
                </h3>
                <button class="close-modal" onclick="closeApprovalModal()">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Request Summary -->
                <div class="request-summary">
                    <div class="summary-row">
                        <span class="summary-label">Request ID</span>
                        <span class="summary-value">#{{ $request->request_id }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Requester</span>
                        <span class="summary-value">{{ $request->request_name ?? 'N/A' }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Requester Email</span>
                        <span class="summary-value email">{{ $requesterEmail ?? 'N/A' }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Department</span>
                        <span class="summary-value">{{ $request->department_name ?? 'N/A' }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Total Amount</span>
                        <span class="summary-value amount">{{ number_format($request->total_amount ?? 0, 2) }} TSH</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Action</span>
                        <span class="summary-value" id="modalActionLabel">
                            <span class="badge badge-success">Approve</span>
                        </span>
                    </div>
                </div>

                <!-- Comment Field -->
                <label for="approvalComment">
                    <span id="commentLabel">Comment / Notes</span>
                    <span style="color: #999; font-weight: normal;" id="optionalLabel">(Optional)</span>
                </label>
                <textarea id="approvalComment" 
                          class="approve-focus" 
                          placeholder="Enter your comments or notes here..."></textarea>
                <div class="character-count">
                    <span id="charCount">0</span> characters
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeApprovalModal()">Cancel</button>
                <button type="button" class="btn-confirm-approve" id="confirmActionBtn">
                    <i class="fas fa-check"></i> Confirm
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
JAVASCRIPT - FIXED FOR REJECTION VALIDATION
============================================================ -->
<script>
    // ============================================================
    // CSRF TOKEN SETUP
    // ============================================================
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    
    // ============================================================
    // VARIABLES
    // ============================================================
    const requestId = {{ $request->request_id }};
    const approveBtn = document.getElementById('approveBtn');
    const rejectBtn = document.getElementById('rejectBtn');
    const approvalModal = document.getElementById('approvalModal');
    const confirmActionBtn = document.getElementById('confirmActionBtn');
    const approvalComment = document.getElementById('approvalComment');
    const modalTitle = document.getElementById('modalTitle');
    const modalActionLabel = document.getElementById('modalActionLabel');
    const commentLabel = document.getElementById('commentLabel');
    const optionalLabel = document.getElementById('optionalLabel');
    const charCount = document.getElementById('charCount');
    
    let currentAction = 'approve';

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
    // OPEN APPROVAL MODAL
    // ============================================================
    function openApprovalModal(action) {
        currentAction = action;
        
        // Reset comment
        approvalComment.value = '';
        charCount.textContent = '0';
        
        if (action === 'approve') {
            modalTitle.className = 'approve';
            modalTitle.innerHTML = '<i class="fas fa-check-circle"></i> Confirm Approval';
            modalActionLabel.innerHTML = '<span class="badge badge-success" style="padding: 6px 15px; font-size: 14px;">✅ Approve</span>';
            confirmActionBtn.className = 'btn-confirm-approve';
            confirmActionBtn.innerHTML = '<i class="fas fa-check"></i> Confirm Approval';
            approvalComment.className = 'approve-focus';
            commentLabel.textContent = 'Comment / Notes';
            optionalLabel.textContent = '(Optional)';
            approvalComment.placeholder = 'Enter your approval notes or comments here...';
            approvalComment.removeAttribute('data-required');
        } else {
            modalTitle.className = 'reject';
            modalTitle.innerHTML = '<i class="fas fa-times-circle"></i> Confirm Rejection';
            modalActionLabel.innerHTML = '<span class="badge badge-danger" style="padding: 6px 15px; font-size: 14px;">❌ Reject</span>';
            confirmActionBtn.className = 'btn-confirm-reject';
            confirmActionBtn.innerHTML = '<i class="fas fa-times"></i> Confirm Rejection';
            approvalComment.className = 'reject-focus';
            commentLabel.textContent = 'Rejection Reason';
            optionalLabel.textContent = '(Required)';
            approvalComment.placeholder = 'Please provide a reason for rejection (minimum 10 characters)...';
            approvalComment.setAttribute('data-required', 'true');
        }
        
        approvalModal.classList.add('active');
        setTimeout(() => {
            approvalComment.focus();
        }, 300);
    }

    // ============================================================
    // CLOSE APPROVAL MODAL
    // ============================================================
    function closeApprovalModal() {
        approvalModal.classList.remove('active');
        approvalComment.value = '';
        charCount.textContent = '0';
    }

    // ============================================================
    // CHARACTER COUNTER
    // ============================================================
    if (approvalComment) {
        approvalComment.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = count;
            
            if (count > 500) {
                charCount.style.color = '#dc3545';
            } else if (count > 300) {
                charCount.style.color = '#ffc107';
            } else {
                charCount.style.color = '#999';
            }
        });
    }

    // ============================================================
    // APPROVE BUTTON
    // ============================================================
    if (approveBtn) {
        approveBtn.addEventListener('click', function() {
            openApprovalModal('approve');
        });
    }

    // ============================================================
    // REJECT BUTTON
    // ============================================================
    if (rejectBtn) {
        rejectBtn.addEventListener('click', function() {
            openApprovalModal('reject');
        });
    }

    // ============================================================
    // CONFIRM ACTION
    // ============================================================
    if (confirmActionBtn) {
        confirmActionBtn.addEventListener('click', function() {
            const comment = approvalComment.value.trim();
            
            // For reject, require a reason
            if (currentAction === 'reject') {
                if (!comment) {
                    showToast('Please provide a reason for rejection.', 'error');
                    approvalComment.focus();
                    return;
                }
                if (comment.length < 10) {
                    showToast('Please provide a more detailed reason (at least 10 characters).', 'error');
                    approvalComment.focus();
                    return;
                }
            }
            
            // Confirm with user
            const actionText = currentAction === 'approve' ? 'approve' : 'reject';
            const confirmMsg = `⚠️ Are you sure you want to ${actionText} this request?\n\nRequest #${requestId}`;
            
            if (!confirm(confirmMsg)) {
                return;
            }
            
            processAction(currentAction, comment);
        });
    }

    // ============================================================
    // PROCESS ACTION - THE FIX IS HERE
    // ============================================================
    function processAction(action, comment) {
        // Disable button
        confirmActionBtn.disabled = true;
        confirmActionBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

        // Build data object based on action
        const data = {
            request_id: requestId
        };

        // ⚠️ CRITICAL FIX: Send the correct field name for each action
        if (action === 'approve') {
            // Approve endpoint expects 'notes'
            data.notes = comment || '';
        } else {
            // Reject endpoint expects 'rejection_reason' - THIS FIXES THE VALIDATION ERROR
            data.rejection_reason = comment || '';
        }

        // Determine endpoint
        const endpoint = action === 'approve' 
            ? '{{ route("ceo.approve") }}' 
            : '{{ route("ceo.reject") }}';

        console.log('🔍 Sending data:', JSON.stringify(data, null, 2));

        fetch(endpoint, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(response => {
            console.log('📥 Response:', response);
            
            if (response.success) {
                showToast(response.message, 'success');
                closeApprovalModal();
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                let errorMsg = response.message || 'An error occurred.';
                
                // Show validation errors clearly
                if (response.errors) {
                    const errorMessages = Object.values(response.errors).flat();
                    errorMsg = '❌ Validation Error:\n' + errorMessages.join('\n');
                }
                
                showToast(errorMsg, 'error');
                confirmActionBtn.disabled = false;
                confirmActionBtn.innerHTML = action === 'approve' 
                    ? '<i class="fas fa-check"></i> Confirm Approval'
                    : '<i class="fas fa-times"></i> Confirm Rejection';
            }
        })
        .catch(error => {
            console.error('❌ Fetch Error:', error);
            showToast('An error occurred. Please try again.', 'error');
            confirmActionBtn.disabled = false;
            confirmActionBtn.innerHTML = action === 'approve' 
                ? '<i class="fas fa-check"></i> Confirm Approval'
                : '<i class="fas fa-times"></i> Confirm Rejection';
        });
    }

    // ============================================================
    // CLOSE MODAL ON OUTSIDE CLICK
    // ============================================================
    if (approvalModal) {
        approvalModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeApprovalModal();
            }
        });
    }

    // ============================================================
    // KEYBOARD SHORTCUTS
    // ============================================================
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (approvalModal && approvalModal.classList.contains('active')) {
                closeApprovalModal();
            }
        }
        
        if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
            if (approvalModal && approvalModal.classList.contains('active') && confirmActionBtn) {
                confirmActionBtn.click();
            }
        }
    });
</script>
@endsection