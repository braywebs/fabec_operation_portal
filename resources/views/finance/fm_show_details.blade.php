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
    
    .detail-value.ceo-amount {
        color: #6f42c1;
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
       APPROVAL INFO BADGES
    ============================================================ */
    .approval-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .approval-badge.ceo {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .approval-badge.hq {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }
    
    .approval-badge.pending {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffc107;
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
       VIEW ONLY - FM HAS NO APPROVAL ACTIONS
    ============================================================ */
    .view-only-banner {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-top: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        text-align: center;
        border-left: 5px solid #667eea;
    }
    
    .view-only-banner h4 {
        color: #2c3e50;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .view-only-banner p {
        color: #666;
        font-size: 1rem;
        margin-bottom: 0;
    }
    
    .view-only-banner .info-icon {
        font-size: 2.5rem;
        color: #667eea;
        display: block;
        margin-bottom: 0.5rem;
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
    }
</style>

<div class="container">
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
            <a href="{{ route('finance.fm.requests') }}" class="btn-back">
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
                <span class="detail-value">{{ $request->email ?? 'N/A' }}</span>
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
            
            <!-- Show approval category -->
            <div class="detail-row" style="margin-top: 0.5rem; padding-top: 0.5rem; border-top: 2px dashed #e0e0e0;">
                <span class="detail-label">Approval Category</span>
                <span class="detail-value">
                    @if($request->total_amount >= 200000)
                        <span class="approval-badge ceo">🏆 CEO/DAF Approved</span>
                    @else
                        <span class="approval-badge hq">✅ HQ Approved</span>
                    @endif
                </span>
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
            
            <!-- Show HQ Approval Info -->
            @if($request->status == 'approved' && $request->approved_at)
            <div class="detail-row">
                <span class="detail-label">HQ Approved At</span>
                <span class="detail-value">{{ date('d-m-Y H:i:s', strtotime($request->approved_at)) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">HQ Approver</span>
                <span class="detail-value">
                    @if($approver && isset($approver['name']))
                        {{ $approver['name'] }} 
                        <span style="font-size: 0.8rem; color: #666;">({{ $approver['role'] ?? 'HQ' }})</span>
                    @else
                        User #{{ $request->approved_by }}
                    @endif
                </span>
            </div>
            @endif
            
            <!-- Show CEO/DAF Approval Info -->
            @if($request->status == 'ceo_approved' && $request->ceo_approved_at)
            <div class="detail-row">
                <span class="detail-label">CEO/DAF Approved At</span>
                <span class="detail-value">{{ date('d-m-Y H:i:s', strtotime($request->ceo_approved_at)) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">CEO/DAF Approver</span>
                <span class="detail-value">
                    @if($approver && isset($approver['name']))
                        {{ $approver['name'] }} 
                        <span style="font-size: 0.8rem; color: #666;">({{ $approver['role'] ?? 'CEO/DAF' }})</span>
                    @else
                        User #{{ $request->ceo_approved_by }}
                    @endif
                </span>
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
    VIEW ONLY BANNER - FM IS VIEW-ONLY
    ============================================================ -->
    <div class="view-only-banner">
        <span class="info-icon">👁️</span>
        <h4><i class="fas fa-eye"></i> View-Only Mode</h4>
        <p>
            <strong>FM - View Only Access</strong><br>
            You are viewing this request in <strong>read-only</strong> mode. 
            @if($request->total_amount >= 200000)
                This request has been <strong>approved by CEO/DAF</strong> (Amount ≥ 200,000 TSH).
            @else
                This request has been <strong>approved by HQ</strong> (Amount ≤ 200,000 TSH).
            @endif
        </p>
        <p style="margin-top: 0.5rem; font-size: 0.85rem; color: #999;">
            <i class="fas fa-info-circle"></i> 
            As FM, you can view all approved requests but cannot approve or reject them.
        </p>
    </div>

</div>

<!-- ============================================================
JAVASCRIPT
============================================================ -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('📋 FM Request Details View');
        console.log('📌 Request ID: #{{ $request->request_id }}');
        console.log('💰 Amount: {{ number_format($request->total_amount ?? 0, 2) }} TSH');
        console.log('📊 Status: {{ $request->status }}');
        
        @if($request->total_amount >= 200000)
            console.log('🏆 Category: CEO/DAF Approved (≥ 200,000 TSH)');
        @else
            console.log('✅ Category: HQ Approved (≤ 200,000 TSH)');
        @endif
        
        console.log('👤 User Role: {{ $userRole ?? 'FM' }}');
        console.log('👋 Welcome, {{ $userName ?? 'User' }}');
    });
</script>
@endsection