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
            <small>#{{ $pettyRequest->request_id }}</small>
            @php
                $statusColors = [
                    'pending'   => ['bg' => '#fff3cd', 'text' => '#856404', 'border' => '#ffc107', 'icon' => '⏳'],
                    'approved'  => ['bg' => '#d4edda', 'text' => '#155724', 'border' => '#28a745', 'icon' => '✅'],
                    'processed' => ['bg' => '#cce5ff', 'text' => '#004085', 'border' => '#17a2b8', 'icon' => '💰'],
                    'rejected'  => ['bg' => '#f8d7da', 'text' => '#721c24', 'border' => '#dc3545', 'icon' => '❌'],
                    'cancelled' => ['bg' => '#e2e3e5', 'text' => '#383d41', 'border' => '#6c757d', 'icon' => '🚫'],
                ];
                $status = $pettyRequest->status ?? 'pending';
                $color = $statusColors[$status] ?? $statusColors['pending'];
            @endphp
            <span class="status-badge-large" 
                  style="background: {{ $color['bg'] }}; 
                         color: {{ $color['text'] }}; 
                         border-color: {{ $color['border'] }};">
                {{ $color['icon'] }} {{ ucfirst($status) }}
            </span>
        </h2>
        <div class="header-actions">
            <a href="{{ url()->previous() }}" class="btn-back">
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
                <span class="detail-value"><strong>#{{ $pettyRequest->request_id }}</strong></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Requester</span>
                <span class="detail-value">{{ $pettyRequest->request_name ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date</span>
                <span class="detail-value">{{ $pettyRequest->date ? date('d-m-Y', strtotime($pettyRequest->date)) : 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Department</span>
                <span class="detail-value">{{ $pettyRequest->department_name ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Site</span>
                <span class="detail-value">{{ $pettyRequest->site ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- SERVICE DETAILS -->
        <div class="detail-card">
            <h4><i class="fas fa-cogs"></i> Service Details</h4>
            <div class="detail-row">
                <span class="detail-label">Service Category</span>
                <span class="detail-value">{{ $pettyRequest->service_category ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Mode of Payment</span>
                <span class="detail-value"><strong>{{ $pettyRequest->mode_of_payment ?? 'Cash' }}</strong></span>
            </div>
            
            @if(($pettyRequest->mode_of_payment ?? '') == 'Bank')
            <div class="detail-row">
                <span class="detail-label">Bank Name</span>
                <span class="detail-value">{{ $pettyRequest->bank_name ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Bank Account</span>
                <span class="detail-value">{{ $pettyRequest->bank_no ?? 'N/A' }}</span>
            </div>
            @endif
            
            @if(($pettyRequest->mode_of_payment ?? '') == 'Phone')
            <div class="detail-row">
                <span class="detail-label">Phone Provider</span>
                <span class="detail-value">{{ $pettyRequest->phone_provider ?? 'N/A' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Phone Number</span>
                <span class="detail-value">{{ $pettyRequest->phone_no ?? 'N/A' }}</span>
            </div>
            @endif

            @if(($pettyRequest->mode_of_payment ?? '') == 'Cash')
            <div class="detail-row">
                <span class="detail-label">Phone Number</span>
                <span class="detail-value">{{ $pettyRequest->phone_no ?? 'N/A' }}</span>
            </div>
            @endif
        </div>

        <!-- FINANCIAL DETAILS -->
        <div class="detail-card">
            <h4><i class="fas fa-money-bill-wave"></i> Financial Details</h4>
            <div class="detail-row">
                <span class="detail-label">Total Amount</span>
                <span class="detail-value amount">{{ number_format($pettyRequest->total_amount ?? 0, 2) }} TSH</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Amount in Words</span>
                <span class="detail-value">{{ $pettyRequest->words_amount ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- STATUS INFORMATION -->
        <div class="detail-card">
            <h4><i class="fas fa-tasks"></i> Status Information</h4>
            <div class="detail-row">
                <span class="detail-label">Current Status</span>
                <span class="detail-value">
                    <span class="status-badge-large" 
                          style="background: {{ $color['bg'] }}; 
                                 color: {{ $color['text'] }}; 
                                 border-color: {{ $color['border'] }};
                                 font-size: 0.85rem;
                                 padding: 4px 14px;">
                        {{ $color['icon'] }} {{ ucfirst($status) }}
                    </span>
                </span>
            </div>
            @if(in_array($status, ['approved', 'processed']) && $pettyRequest->updated_at)
            <div class="detail-row">
                <span class="detail-label">Approved/Processed At</span>
                <span class="detail-value">{{ $pettyRequest->updated_at->format('d-m-Y H:i:s') }}</span>
            </div>
            @endif
            @if($pettyRequest->rejection_reason)
            <div class="detail-row">
                <span class="detail-label">Rejection Reason</span>
                <span class="detail-value" style="color: #dc3545; font-weight: 500;">{{ $pettyRequest->rejection_reason }}</span>
            </div>
            @endif
        </div>

        <!-- DESCRIPTION - Full Width -->
        <div class="detail-card full-width">
            <h4><i class="fas fa-file-alt"></i> Description</h4>
            <div class="description-box">
                {{ nl2br(e($pettyRequest->description ?? 'No description provided.')) }}
            </div>
        </div>

        <!-- ATTACHMENTS - Full Width -->
        @php
            $attachments = [];
            if (!empty($pettyRequest->uploadfile1)) {
                $attachments[] = [
                    'name' => basename($pettyRequest->uploadfile1),
                    'url' => Storage::url($pettyRequest->uploadfile1)
                ];
            }
            if (!empty($pettyRequest->uploadfile2)) {
                $attachments[] = [
                    'name' => basename($pettyRequest->uploadfile2),
                    'url' => Storage::url($pettyRequest->uploadfile2)
                ];
            }
        @endphp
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
</div>
@endsection