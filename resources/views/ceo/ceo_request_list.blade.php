@extends('layouts.app')

@section('content')
<style>
    .dashboard-wrapper {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .page-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-header .badge-count {
        background: #667eea;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    /* ============================================================
       ENHANCED BUTTON STYLES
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
        padding: 0.6rem 1.5rem;
        border: none;
        border-radius: 10px;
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

    .btn-secondary {
        background: #e2e8f0;
        color: #4a5568;
    }

    .btn-secondary:hover {
        background: #cbd5e0;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        color: #4a5568;
        text-decoration: none;
    }

    .btn-secondary:active {
        transform: translateY(0px);
    }

    /* Back Button with Dropdown */
    .btn-back-group {
        position: relative;
        display: inline-flex;
    }

    .btn-back-group .btn-secondary {
        border-radius: 10px 0 0 10px;
        padding-right: 1rem;
    }

    .btn-back-group .btn-back-dropdown {
        border-radius: 0 10px 10px 0;
        padding: 0.6rem 0.8rem;
        background: #e2e8f0;
        color: #4a5568;
        border: none;
        border-left: 1px solid rgba(0, 0, 0, 0.1);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-back-group .btn-back-dropdown:hover {
        background: #cbd5e0;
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
    }

    .btn-back-group .dropdown-menu.show {
        display: block;
        animation: slideDown 0.3s ease;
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

    /* Toast Notification */
    .toast-refresh {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #28a745;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        display: none;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        z-index: 9999;
        animation: slideUp 0.5s ease;
    }

    .toast-refresh.show {
        display: flex;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ============================================================
       EXISTING STYLES (kept as is)
    ============================================================ */
    .filter-section {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
    }

    .filter-section .row {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: flex-end;
    }

    .filter-section .form-group {
        flex: 1;
        min-width: 180px;
    }

    .filter-section label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #666;
        margin-bottom: 0.3rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .filter-section .form-control {
        width: 100%;
        padding: 0.6rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .filter-section .form-control:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .filter-section .btn {
        padding: 0.6rem 1.5rem;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .table-responsive {
        background: white;
        border-radius: 15px;
        padding: 1rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        overflow-x: auto;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
    }

    .table thead {
        background: #f7fafc;
        border-radius: 10px;
    }

    .table th {
        padding: 1rem 0.75rem;
        text-align: left;
        font-weight: 600;
        color: #4a5568;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
    }

    .table td {
        padding: 1rem 0.75rem;
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background: #f7fafc;
    }

    .table .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-hq-approved {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-ceo-approved {
        background: #d1fae5;
        color: #065f46;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .table .amount {
        font-weight: 700;
        color: #1a202c;
    }

    .table .btn-view {
        padding: 0.4rem 1rem;
        border: none;
        border-radius: 8px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        font-size: 0.8rem;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .table .btn-view:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .pagination-container .info {
        color: #718096;
        font-size: 0.9rem;
    }

    .pagination {
        display: flex;
        gap: 0.5rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .pagination li {
        display: inline;
    }

    .pagination li a,
    .pagination li span {
        display: inline-block;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        color: #4a5568;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .pagination li a:hover {
        background: #e2e8f0;
    }

    .pagination li.active span {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #718096;
    }

    .empty-state .icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .dashboard-wrapper {
            padding: 1rem;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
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

        .btn-back-group .btn-secondary {
            flex: 1;
        }

        .filter-section .row {
            flex-direction: column;
        }

        .filter-section .form-group {
            width: 100%;
        }

        .table-responsive {
            padding: 0.5rem;
        }

        .table th,
        .table td {
            padding: 0.5rem;
            font-size: 0.85rem;
        }

        .pagination-container {
            flex-direction: column;
            align-items: center;
        }
    }
</style>

<div class="dashboard-wrapper">
    <!-- Page Header -->
    <div class="page-header">
        <h1>
            <i class="fas fa-list" style="color: #667eea;"></i>
            Pending CEO Approval Requests
            <span class="badge-count">{{ $requests->total() }}</span>
        </h1>
        
        <!-- Enhanced Header Actions -->
        <div class="header-actions">
            <!-- Back Button with Dropdown -->
            <div class="btn-back-group">
                <a href="{{ route('ceo.dashboard') }}" class="btn btn-secondary" id="backButton">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <button class="btn-back-dropdown" id="backDropdownToggle" title="Go to specific page">
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="backDropdownMenu">
                    <a href="{{ route('ceo.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> CEO Dashboard
                    </a>
                    <a href="{{ route('ceo.request_list') }}">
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

    <!-- Filter Section -->
    <div class="filter-section">
        <form method="GET" action="{{ route('ceo.request_list') }}" id="filterForm">
            <div class="row">
                <div class="form-group">
                    <label for="search">Search</label>
                    <input type="text" id="search" name="search" class="form-control" 
                           placeholder="Request ID, Name, Description..." 
                           value="{{ request('search') }}">
                </div>
                <div class="form-group">
                    <label for="site">Site</label>
                    <select id="site" name="site" class="form-control">
                        <option value="">All Sites</option>
                        @foreach($sites as $site)
                            <option value="{{ $site }}" {{ request('site') == $site ? 'selected' : '' }}>
                                {{ $site }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="department_name">Department</label>
                    <select id="department_name" name="department_name" class="form-control">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department }}" {{ request('department_name') == $department ? 'selected' : '' }}>
                                {{ $department }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="from_date">From Date</label>
                    <input type="date" id="from_date" name="from_date" class="form-control" 
                           value="{{ request('from_date') }}">
                </div>
                <div class="form-group">
                    <label for="to_date">To Date</label>
                    <input type="date" id="to_date" name="to_date" class="form-control" 
                           value="{{ request('to_date') }}">
                </div>
                <div class="form-group" style="flex: 0 0 auto;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('ceo.request_list') }}" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        @if($requests->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Request Name</th>
                        <th>Department</th>
                        <th>Site</th>
                        <th>Amount (TSH)</th>
                        <th>HQ Approver</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                        <tr>
                            <td>
                                <strong>#{{ $request->request_id }}</strong>
                            </td>
                            <td>{{ $request->request_name ?? 'N/A' }}</td>
                            <td>{{ $request->department_name ?? 'N/A' }}</td>
                            <td>{{ $request->site ?? 'N/A' }}</td>
                            <td class="amount">
                                {{ number_format($request->total_amount, 0, '.', ',') }}
                            </td>
                            <td>
                                @if($request->approved_by)
                                    @php
                                        $approver = $hqApprovers->where('user_id', $request->approved_by)->first();
                                    @endphp
                                    {{ $approver->username ?? 'Unknown' }}
                                    <br>
                                    <small style="color: #718096;">{{ $approver->role_name ?? '' }}</small>
                                @else
                                    <span style="color: #a0aec0;">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if(isset($request->ceo_approved) && $request->ceo_approved == 1)
                                    <span class="status-badge status-ceo-approved">✅ CEO Approved</span>
                                @else
                                    <span class="status-badge status-hq-approved">⏳ HQ Approved</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('ceo.show', $request->request_id) }}" class="btn-view">
                                    <i class="fas fa-eye"></i> Review
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination-container">
                <div class="info">
                    Showing {{ $requests->firstItem() ?? 0 }} to {{ $requests->lastItem() ?? 0 }} 
                    of {{ $requests->total() }} requests
                </div>
                {{ $requests->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="icon">📭</div>
                <h3>No pending CEO requests</h3>
                <p>All requests have been processed or none meet the CEO approval criteria.</p>
                <br>
                <a href="{{ route('ceo.dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Toast Notification -->
<div class="toast-refresh" id="refreshToast">
    <i class="fas fa-check-circle"></i>
    <span>Page refreshed successfully!</span>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // ============================================================
    // REFRESH BUTTON WITH SPINNER
    // ============================================================
    const refreshBtn = document.getElementById('refreshButton');
    const refreshToast = document.getElementById('refreshToast');
    
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Show loading state
            this.classList.add('loading');
            this.disabled = true;
            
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
    if (performance.navigation.type === 1 || performance.getEntriesByType('navigation')[0]?.type === 'reload') {
        if (refreshToast) {
            refreshToast.classList.add('show');
            setTimeout(() => {
                refreshToast.classList.remove('show');
            }, 3000);
        }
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

    // ============================================================
    // SMOOTH SCROLL TO TOP ON PAGE LOAD
    // ============================================================
    window.scrollTo({ top: 0, behavior: 'smooth' });
});
</script>
@endsection