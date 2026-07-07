@extends('layouts.app')

@section('content')
<style>
    /* ============================================================
       HEADER WITH BACK BUTTON
    ============================================================ */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .page-header .track-header {
        margin-bottom: 0;
    }
    
    .page-header .track-header h1 {
        font-size: 1.8rem;
        margin-bottom: 0.25rem;
    }
    
    .page-header .track-header p {
        margin-bottom: 0;
        color: #666;
    }
    
    .track-header .role-badge {
        display: inline-block;
        background: #667eea;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }

    /* ============================================================
       ENHANCED BUTTON GROUP
    ============================================================ */
    .header-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    .btn i {
        font-size: 1rem;
        transition: transform 0.3s ease;
    }

    .btn:hover i {
        transform: translateX(-3px);
    }

    .btn-refresh:hover i {
        transform: rotate(180deg);
    }

    /* Back Button */
    .btn-back {
        background: #6c757d;
        color: white;
    }

    .btn-back:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-back:active {
        transform: translateY(0px);
    }

    /* Back Button with Dropdown */
    .btn-back-group {
        position: relative;
        display: inline-flex;
    }

    .btn-back-group .btn-back {
        border-radius: 8px 0 0 8px;
        padding-right: 1rem;
    }

    .btn-back-group .btn-back-dropdown {
        border-radius: 0 8px 8px 0;
        padding: 10px 12px;
        background: #6c757d;
        color: white;
        border: none;
        border-left: 1px solid rgba(255, 255, 255, 0.2);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-back-group .btn-back-dropdown:hover {
        background: #5a6268;
    }

    .btn-back-group .dropdown-menu {
        display: none;
        position: absolute;
        top: 110%;
        left: 0;
        background: white;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        min-width: 220px;
        z-index: 1000;
        overflow: hidden;
        padding: 0.5rem 0;
        animation: slideDown 0.3s ease;
    }

    .btn-back-group .dropdown-menu.show {
        display: block;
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

    .btn-back-group .dropdown-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0.6rem 1.2rem;
        color: #4a5568;
        text-decoration: none;
        transition: all 0.2s ease;
        font-size: 0.9rem;
    }

    .btn-back-group .dropdown-menu a:hover {
        background: #f7fafc;
        color: #667eea;
    }

    .btn-back-group .dropdown-menu a i {
        width: 20px;
        color: #667eea;
    }

    .btn-back-group .dropdown-menu .divider {
        height: 1px;
        background: #e2e8f0;
        margin: 0.3rem 0;
    }

    /* Refresh Button */
    .btn-refresh {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .btn-refresh:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-refresh:active {
        transform: scale(0.98);
    }

    .btn-refresh .spinner {
        display: none;
        animation: spin 1s linear infinite;
    }

    .btn-refresh.loading .spinner {
        display: inline-block;
    }

    .btn-refresh.loading .icon-default {
        display: none;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* ============================================================
       STATISTICS CARDS
    ============================================================ */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }
    
    .stat-card.pending::before { background: linear-gradient(90deg, #ffc107, #fd7e14); }
    .stat-card.approved::before { background: linear-gradient(90deg, #28a745, #20c997); }
    .stat-card.rejected::before { background: linear-gradient(90deg, #dc3545, #f86c6b); }
    .stat-card.total::before { background: linear-gradient(135deg, #667eea, #764ba2); }
    
    .stat-icon { font-size: 2.5rem; margin-bottom: 0.5rem; }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
    
    .stat-card.pending .stat-number { color: #fd7e14; }
    .stat-card.approved .stat-number { color: #28a745; }
    .stat-card.rejected .stat-number { color: #dc3545; }
    .stat-card.total .stat-number { color: #667eea; }
    
    .stat-label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* ============================================================
       FILTER CARD
    ============================================================ */
    .filter-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .filter-form {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: flex-end;
    }
    
    .filter-group {
        flex: 1;
        min-width: 150px;
    }
    
    .filter-group label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }
    
    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
    }
    
    .btn-search {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102,126,234,0.4);
    }
    
    .btn-reset {
        background: #6c757d;
        color: white;
        padding: 10px 24px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        width: 100%;
    }
    
    .btn-reset:hover {
        background: #5a6268;
        color: white;
        text-decoration: none;
    }
    
    /* ============================================================
       REQUESTS TABLE
    ============================================================ */
    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .requests-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .requests-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .requests-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    
    .requests-table td {
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }
    
    .requests-table tbody tr {
        transition: background 0.2s ease;
    }
    
    .requests-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    /* ============================================================
       STATUS BADGES
    ============================================================ */
    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-align: center;
        min-width: 100px;
    }
    
    .status-pending {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffc107;
    }
    
    .status-approved {
        background: #d4edda;
        color: #155724;
        border: 1px solid #28a745;
    }
    
    .status-processed {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #17a2b8;
    }
    
    .status-rejected {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #dc3545;
    }
    
    .status-cancelled {
        background: #e2e3e5;
        color: #383d41;
        border: 1px solid #6c757d;
    }
    
    /* ============================================================
       AMOUNT STYLING
    ============================================================ */
    .amount {
        font-weight: 700;
        color: #2c3e50;
    }
    
    /* ============================================================
       ACTION BUTTONS
    ============================================================ */
    .btn-view {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 6px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.2s ease;
        display: inline-block;
        border: none;
        cursor: pointer;
    }
    
    .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102,126,234,0.3);
        color: white;
        text-decoration: none;
    }
    
    /* ============================================================
       MODAL STYLES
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
        max-width: 700px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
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
        color: #2c3e50;
    }
    
    .close-modal {
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #999;
        transition: all 0.3s ease;
    }
    
    .close-modal:hover {
        color: #333;
        transform: rotate(90deg);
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
    
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    /* ============================================================
       PAGINATION
    ============================================================ */
    .pagination-container {
        margin-top: 1.5rem;
        padding: 1rem;
        display: flex;
        justify-content: center;
    }
    
    .no-data {
        text-align: center;
        padding: 3rem;
        color: #999;
    }
    
    .no-data i {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
    }
    
    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .page-header .track-header h1 {
            font-size: 1.4rem;
        }
        
        .header-actions {
            width: 100%;
        }
        
        .header-actions .btn {
            flex: 1;
            justify-content: center;
        }
        
        .btn-back-group {
            width: 100%;
        }
        
        .btn-back-group .btn-back {
            flex: 1;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .filter-form {
            flex-direction: column;
        }
        
        .filter-group {
            width: 100%;
            min-width: 100%;
        }
        
        .requests-table {
            font-size: 0.75rem;
        }
        
        .requests-table th,
        .requests-table td {
            padding: 0.5rem;
        }
        
        .status-badge {
            min-width: 60px;
            font-size: 0.65rem;
            padding: 3px 8px;
        }
        
        .btn-view {
            font-size: 0.65rem;
            padding: 4px 10px;
            width: 100%;
            text-align: center;
        }
        
        .modal-content {
            padding: 1rem;
        }
    }
    
    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .stat-number {
            font-size: 1.8rem;
        }
    }
</style>

<div class="container">
    <!-- ============================================================
    TOAST NOTIFICATION
    ============================================================ -->
    <div id="toast" class="toast"></div>
    
    <!-- ============================================================
    HEADER WITH BACK BUTTON
    ============================================================ -->
    <div class="page-header">
        <div class="track-header">
            <h1>
                🔍 Pending Requests Dashboard
                <span class="role-badge">{{ $userRole ?? 'User' }} Access</span>
            </h1>
            <p>View pending requests for your department</p>
        </div>
        
        <!-- Enhanced Header Actions -->
        <div class="header-actions">
            <!-- Back Button with Dropdown -->
            <div class="btn-back-group">
                <a href="{{ route('hr.index') }}" class="btn btn-back" id="backButton">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <button class="btn-back-dropdown" id="backDropdownToggle" title="Go to specific page">
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="backDropdownMenu">
                    <a href="{{ route('hr.index') }}">
                        <i class="fas fa-tachometer-alt"></i> HR Dashboard
                    </a>
                    <a href="{{ route('request_list') }}">
                        <i class="fas fa-list"></i> Requests List
                    </a>
                    <div class="divider"></div>
                    <a href="{{ url()->previous() }}">
                        <i class="fas fa-history"></i> Previous Page
                    </a>
                    <a href="{{ url('/') }}">
                        <i class="fas fa-home"></i> Home
                    </a>
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-chart-bar"></i> Main Dashboard
                    </a>
                </div>
            </div>

            <!-- Refresh Button -->
            <button class="btn btn-refresh" id="refreshButton">
                <span class="icon-default"><i class="fas fa-sync"></i></span>
                <span class="spinner"><i class="fas fa-circle-notch"></i></span>
                Refresh
            </button>
        </div>
    </div>
    
    <!-- ============================================================
    STATISTICS CARDS
    ============================================================ -->
    <div class="stats-grid">
        <div class="stat-card total">
            <div class="stat-icon">📊</div>
            <div class="stat-number">{{ $totalCount ?? 0 }}</div>
            <div class="stat-label">Total Requests</div>
        </div>
        <div class="stat-card pending">
            <div class="stat-icon">⏳</div>
            <div class="stat-number">{{ $pendingCount ?? 0 }}</div>
            <div class="stat-label">Pending Approval</div>
        </div>
        <div class="stat-card approved">
            <div class="stat-icon">✅</div>
            <div class="stat-number">{{ $approvedCount ?? 0 }}</div>
            <div class="stat-label">Approved</div>
        </div>
        <div class="stat-card rejected">
            <div class="stat-icon">❌</div>
            <div class="stat-number">{{ $rejectedCount ?? 0 }}</div>
            <div class="stat-label">Rejected</div>
        </div>
    </div>
    
    <!-- ============================================================
    FILTERS
    ============================================================ -->
    <div class="filter-card">
        <form method="GET" action="{{ route('request_list') }}" class="filter-form" id="filterForm">
            <div class="filter-group">
                <label>🔍 Search</label>
                <input type="text" name="search" placeholder="Request ID or Description..." value="{{ request('search') }}">
            </div>
            <div class="filter-group">
                <label>📊 Status</label>
                <select name="status" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                    <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>💰 Processed</option>
                </select>
            </div>
            <div class="filter-group">
                <label>📅 From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}">
            </div>
            <div class="filter-group">
                <label>📅 To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}">
            </div>
            <div class="filter-group">
                <label>📍 Site</label>
                <select name="site">
                    <option value="">All Sites</option>
                    @foreach($sites ?? [] as $site)
                        <option value="{{ $site }}" {{ request('site') == $site ? 'selected' : '' }}>{{ $site }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>🏢 Department</label>
                <select name="department_name">
                    <option value="">All Departments</option>
                    @foreach($departments ?? [] as $dept)
                        <option value="{{ $dept }}" {{ request('department_name') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <button type="submit" class="btn-search">🔍 Search</button>
            </div>
            <div class="filter-group">
                <a href="{{ route('request_list') }}" class="btn-reset">🔄 Reset</a>
            </div>
        </form>
    </div>
    
    <!-- ============================================================
    REQUESTS TABLE
    ============================================================ -->
    <div class="table-container">
        <table class="requests-table">
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Date</th>
                    <th>Department</th>
                    <th>Site</th>
                    <th>Service Category</th>
                    <th>Amount (TSH)</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                <tr>
                    <td><strong>#{{ $request->request_id }}</strong></td>
                    <td>{{ $request->date ? date('d-m-Y', strtotime($request->date)) : 'N/A' }}</td>
                    <td>{{ $request->department_name }}</td>
                    <td>{{ $request->site ?? 'N/A' }}</td>
                    <td>{{ $request->service_category ?? 'N/A' }}</td>
                    <td class="amount">{{ number_format($request->total_amount, 2) }} /=</td>
                    <td>
                        <span class="status-badge status-{{ $request->status }}">
                            @if($request->status == 'pending') ⏳ Pending
                            @elseif($request->status == 'approved') ✅ Approved
                            @elseif($request->status == 'processed') 💰 Processed
                            @elseif($request->status == 'rejected') ❌ Rejected
                            @elseif($request->status == 'cancelled') 🚫 Cancelled
                            @else {{ ucfirst($request->status) }}
                            @endif
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('approval.show', $request->request_id) }}" class="btn-view">
                            👁️ View Details
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="no-data">
                        <i>📭</i>
                        No pending requests found for your department.<br>
                        <small>All requests have been processed or none are pending approval</small>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- ============================================================
    PAGINATION
    ============================================================ -->
    @if($requests->hasPages())
    <div class="pagination-container">
        {{ $requests->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<!-- ============================================================
REQUEST DETAILS MODAL
============================================================ -->
<div id="requestModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>📄 Request Details</h3>
            <button class="close-modal" onclick="closeModal()">&times;</button>
        </div>
        <div id="modalContent">
            <div class="text-center" style="padding: 2rem; color: #999;">
                <i style="font-size: 2rem;">⏳</i>
                <p>Loading request details...</p>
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
    // CSRF TOKEN SETUP
    // ============================================================
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        // ============================================================
        // REFRESH BUTTON WITH SPINNER
        // ============================================================
        const refreshBtn = document.getElementById('refreshButton');
        const toast = document.getElementById('toast');
        
        if (refreshBtn) {
            refreshBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Show loading state
                this.classList.add('loading');
                this.disabled = true;
                
                // Show toast notification
                showToast('🔄 Refreshing page...', 'info');
                
                // Reload the page after a short delay
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            });
        }

        // ============================================================
        // BACK BUTTON DROPDOWN
        // ============================================================
        const dropdownToggle = document.getElementById('backDropdownToggle');
        const dropdownMenu = document.getElementById('backDropdownMenu');
        
        if (dropdownToggle && dropdownMenu) {
            dropdownToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.btn-back-group')) {
                    dropdownMenu.classList.remove('show');
                }
            });

            // Close dropdown when clicking a link
            dropdownMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', function() {
                    dropdownMenu.classList.remove('show');
                });
            });
        }

        // ============================================================
        // SHOW TOAST ON PAGE LOAD (if coming from refresh)
        // ============================================================
        // Check if page was just refreshed
        if (performance.navigation.type === 1 || performance.getEntriesByType('navigation')[0]?.type === 'reload') {
            showToast('✅ Page refreshed successfully!', 'success');
        }

        // ============================================================
        // KEYBOARD SHORTCUTS
        // ============================================================
        document.addEventListener('keydown', function(e) {
            // Ctrl+R or Cmd+R - Refresh
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                if (refreshBtn) refreshBtn.click();
            }
            
            // Alt+Left Arrow - Go Back
            if (e.altKey && e.key === 'ArrowLeft') {
                e.preventDefault();
                const backButton = document.getElementById('backButton');
                if (backButton) {
                    backButton.click();
                }
            }
            
            // Escape - Close modal
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // ============================================================
        // TOOLTIP FOR BUTTONS
        // ============================================================
        if (refreshBtn) {
            refreshBtn.title = 'Refresh page (Ctrl+R)';
        }
        const backButton = document.getElementById('backButton');
        if (backButton) {
            backButton.title = 'Go back to dashboard (Alt+Left)';
        }
    });
    
    // ============================================================
    // TOAST NOTIFICATION (Global)
    // ============================================================
    function showToast(message, type) {
        const toast = document.getElementById('toast');
        toast.className = 'toast ' + type;
        toast.textContent = message;
        toast.style.display = 'block';
        
        setTimeout(() => {
            toast.style.display = 'none';
        }, 3000);
    }
    
    // ============================================================
    // VIEW REQUEST DETAILS
    // ============================================================
    function viewRequestDetails(requestId) {
        $('#modalContent').html(
            '<div class="text-center" style="padding: 2rem; color: #999;">' +
            '<i style="font-size: 2rem;">⏳</i>' +
            '<p>Loading request details...</p>' +
            '</div>'
        );
        $('#requestModal').addClass('active');
        
        $.ajax({
            url: '/requests/' + requestId,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#modalContent').html(response.html);
                } else {
                    showToast(response.message || 'Error loading details', 'error');
                }
            },
            error: function(xhr) {
                let errorMsg = 'Error loading request details';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                $('#modalContent').html(
                    '<div class="text-center" style="padding: 2rem; color: #dc3545;">' +
                    '<i style="font-size: 2rem;">❌</i>' +
                    '<p>' + errorMsg + '</p>' +
                    '<small>Please try again</small>' +
                    '</div>'
                );
                showToast(errorMsg, 'error');
            }
        });
    }
    
    // ============================================================
    // CLOSE MODAL
    // ============================================================
    function closeModal() {
        $('#requestModal').removeClass('active');
    }
    
    // Close modal when clicking outside
    $('#requestModal').click(function(e) {
        if (e.target === this) {
            closeModal();
        }
    });
    
    // ============================================================
    // AUTO-SUBMIT FILTERS
    // ============================================================
    $('#statusFilter').change(function() {
        $('#filterForm').submit();
    });
</script>
@endsection