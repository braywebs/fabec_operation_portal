@extends('layouts.app')

@section('content')
<style>
    /* ============================================
       1.  GLOBAL RESET & TYPOGRAPHY
      ============================================ */
    .report-wrapper {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem 1.5rem;
        background: #f8fafc;
    }

    /* ============================================
       2.  HEADER
      ============================================ */
    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
        background: white;
        padding: 1.5rem 2rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    .report-header .title-section h1 {
        font-size: 2rem;
        font-weight: 800;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .report-header .title-section h1 i {
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 2rem;
    }

    .report-meta {
        color: #718096;
        font-size: 0.9rem;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .report-meta span {
        background: #edf2f7;
        padding: 0.2rem 0.8rem;
        border-radius: 30px;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.8rem;
    }

    .report-meta .dept-badge {
        background: #ebf4ff;
        color: #667eea;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        align-items: center;
    }

    /* ============================================
       3.  BUTTONS
      ============================================ */
    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 0.6rem 1.5rem;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.25s ease;
        cursor: pointer;
        text-decoration: none;
        letter-spacing: 0.3px;
    }

    .btn-secondary {
        background: #edf2f7;
        color: #4a5568;
    }
    .btn-secondary:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .btn-pdf {
        background: #dc3545;
        color: white;
    }
    .btn-pdf:hover {
        background: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(220,53,69,0.3);
        color: white;
    }

    .btn-excel {
        background: #28a745;
        color: white;
    }
    .btn-excel:hover {
        background: #218838;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(40,167,69,0.3);
        color: white;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }
    .btn-primary:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 8px 25px rgba(102,126,234,0.4);
        color: white;
    }

    .btn-outline-secondary {
        background: transparent;
        color: #4a5568;
        border: 1.5px solid #e2e8f0;
    }
    .btn-outline-secondary:hover {
        background: #edf2f7;
        transform: translateY(-2px);
        border-color: #a0aec0;
    }

    /* Back button with dropdown */
    .btn-back-group {
        position: relative;
        display: inline-flex;
    }
    .btn-back-group .btn-secondary {
        border-radius: 50px 0 0 50px;
        padding-right: 1rem;
    }
    .btn-back-group .btn-back-dropdown {
        border-radius: 0 50px 50px 0;
        padding: 0.6rem 0.8rem;
        background: #edf2f7;
        color: #4a5568;
        border: none;
        border-left: 1px solid rgba(0,0,0,0.08);
        cursor: pointer;
        transition: all 0.25s ease;
    }
    .btn-back-group .btn-back-dropdown:hover {
        background: #e2e8f0;
    }
    .btn-back-group .dropdown-menu {
        display: none;
        position: absolute;
        top: 110%;
        left: 0;
        background: white;
        border-radius: 16px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        min-width: 220px;
        z-index: 1000;
        overflow: hidden;
        padding: 0.5rem 0;
    }
    .btn-back-group .dropdown-menu.show {
        display: block;
        animation: slideDown 0.25s ease;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .btn-back-group .dropdown-menu a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 0.6rem 1.2rem;
        color: #4a5568;
        text-decoration: none;
        transition: all 0.15s ease;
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

    /* ============================================
       4.  FILTER FORM
      ============================================ */
    .filter-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        border: 1px solid rgba(102,126,234,0.08);
    }

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.2rem 1.5rem;
        align-items: end;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .filter-group label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #4a5568;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .filter-group label i {
        color: #667eea;
        font-size: 0.8rem;
    }

    .filter-group input,
    .filter-group select {
        padding: 0.6rem 0.9rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        background: #f7fafc;
        width: 100%;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102,126,234,0.12);
        background: white;
    }

    .filter-actions {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        flex-wrap: wrap;
        justify-content: flex-end;
        margin-top: 0.2rem;
    }

    /* ============================================
       5.  SORT CONTROLS
      ============================================ */
    .sort-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.8rem;
        background: white;
        padding: 0.8rem 1.5rem;
        border-radius: 16px;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        border: 1px solid #edf2f7;
    }

    .sort-bar .sort-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: #4a5568;
    }

    .sort-bar select,
    .sort-bar .btn-sm {
        padding: 0.35rem 0.8rem;
        border-radius: 30px;
        font-size: 0.8rem;
        border: 1px solid #e2e8f0;
        background: #f7fafc;
    }

    .sort-bar select:focus {
        outline: none;
        border-color: #667eea;
    }

    .sort-bar .btn-sm {
        background: #667eea;
        color: white;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
    }
    .sort-bar .btn-sm:hover {
        background: #5a6fd6;
    }

    .sort-bar .record-count {
        margin-left: auto;
        font-size: 0.8rem;
        color: #718096;
    }

    /* ============================================
       6.  STATS CARDS
      ============================================ */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-bottom: 1.8rem;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1rem 0.8rem;
        text-align: center;
        box-shadow: 0 8px 24px rgba(0,0,0,0.04);
        border-left: 5px solid #667eea;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.08);
    }

    .stat-card .stat-icon {
        font-size: 1.4rem;
        margin-bottom: 0.2rem;
        display: block;
    }

    .stat-card .number {
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .stat-card .label {
        font-size: 0.65rem;
        color: #718096;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 0.15rem;
        font-weight: 600;
    }

    .stat-card.blue { border-left-color: #667eea; }
    .stat-card.green { border-left-color: #28a745; }
    .stat-card.yellow { border-left-color: #f6ad55; }
    .stat-card.red { border-left-color: #dc3545; }
    .stat-card.purple { border-left-color: #6f42c1; }

    .stat-card.blue .number { color: #667eea; }
    .stat-card.green .number { color: #28a745; }
    .stat-card.yellow .number { color: #d69e2e; }
    .stat-card.red .number { color: #dc3545; }
    .stat-card.purple .number { color: #6f42c1; }

    /* ============================================
       7.  TABLE
      ============================================ */
    .table-container {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.02);
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .report-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .report-table th {
        padding: 1rem 1.2rem;
        text-align: left;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        white-space: nowrap;
    }

    .report-table td {
        padding: 0.9rem 1.2rem;
        border-bottom: 1px solid #f0f4f8;
        vertical-align: middle;
    }

    .report-table tbody tr {
        transition: background 0.15s ease;
    }

    .report-table tbody tr:hover {
        background: #f7fafc;
    }

    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .status-badge {
        display: inline-block;
        padding: 0.2rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: capitalize;
        letter-spacing: 0.3px;
    }

    .status-approved { background: #d1fae5; color: #065f46; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .status-processed { background: #dbeafe; color: #1e40af; }
    .status-ceo_approved { background: #e0e7ff; color: #3730a3; }

    .amount {
        font-weight: 700;
        color: #1a202c;
    }

    /* ============================================
       8.  PAGINATION
      ============================================ */
    .pagination-wrap {
        padding: 1rem 1.5rem;
        background: #f9fafc;
        border-top: 1px solid #edf2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .pagination-wrap .pagination-info {
        font-size: 0.85rem;
        color: #4a5568;
    }

    /* ============================================
       9.  EMPTY STATE
      ============================================ */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #a0aec0;
    }

    .empty-state i {
        font-size: 3rem;
        display: block;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    .empty-state p {
        font-size: 1rem;
        font-weight: 500;
    }

    /* ============================================
       10. RESPONSIVE
      ============================================ */
    @media (max-width: 992px) {
        .report-header {
            flex-direction: column;
            align-items: stretch;
        }
        .report-header .title-section {
            text-align: center;
        }
        .action-buttons {
            justify-content: center;
        }
        .filter-grid {
            grid-template-columns: 1fr 1fr;
        }
        .sort-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .sort-bar .record-count {
            margin-left: 0;
            text-align: center;
        }
    }

    @media (max-width: 768px) {
        .report-wrapper {
            padding: 1rem;
        }
        .report-header {
            padding: 1rem;
            border-radius: 16px;
        }
        .report-header .title-section h1 {
            font-size: 1.5rem;
        }
        .filter-card {
            padding: 1rem;
        }
        .filter-grid {
            grid-template-columns: 1fr;
        }
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .report-table th,
        .report-table td {
            padding: 0.6rem 0.8rem;
            font-size: 0.8rem;
        }
        .action-buttons .btn {
            font-size: 0.8rem;
            padding: 0.4rem 1rem;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr 1fr;
        }
        .report-table th:last-child,
        .report-table td:last-child {
            display: none;
        }
        .filter-actions {
            flex-direction: column;
            align-items: stretch;
        }
        .pagination-wrap {
            flex-direction: column;
            text-align: center;
        }
    }

    /* ============================================
       11. PRINT
      ============================================ */
    @media print {
        .action-buttons,
        .btn-back-group,
        .no-print,
        .filter-card,
        .sort-bar {
            display: none !important;
        }

        .report-wrapper {
            padding: 0.2in;
            background: white;
        }

        .report-header {
            box-shadow: none;
            border-bottom: 2px solid #667eea;
            padding: 0 0 1rem 0;
            border-radius: 0;
            background: transparent;
        }
        .report-header .title-section h1 {
            font-size: 1.4rem;
        }
        .report-header .title-section h1 i {
            -webkit-text-fill-color: #667eea;
        }

        .stat-card {
            box-shadow: none !important;
            border: 1px solid #ddd;
            background: #f9f9f9;
        }

        .report-table thead {
            background: #667eea !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .report-table th {
            color: white !important;
        }

        .status-badge {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }

    /* ============================================
       12. ANIMATIONS
      ============================================ */
    .fade-in {
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="report-wrapper fade-in">

    {{-- ==========================================
         HEADER
        ========================================== --}}
    <div class="report-header">
        <div class="title-section">
            <h1>
                <i class="fas fa-building"></i>
                {{ $reportTitle ?? 'Department Requests' }}
            </h1>
            <div class="report-meta">
                <span><i class="fas fa-calendar-alt"></i> {{ now()->format('d-m-Y H:i:s') }}</span>
                <span><i class="fas fa-user"></i> {{ Auth::user()->username ?? 'User' }}</span>
                @if(isset($displayDepartment) && $displayDepartment)
                    <span class="dept-badge"><i class="fas fa-tag"></i> {{ $displayDepartment }}</span>
                @endif
                @if(request()->hasAny(['from_date','to_date','status','min_amount','max_amount','requester_name']))
                    <span style="background:#ebf4ff; color:#667eea;">
                        <i class="fas fa-filter"></i> Filtered
                    </span>
                @endif
            </div>
        </div>
        <div class="action-buttons no-print">
            <div class="btn-back-group">
                <a href="{{ route('reports.index') }}" class="btn btn-secondary" id="backButton">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <button class="btn-back-dropdown" id="backDropdownToggle">
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="backDropdownMenu">
                    <a href="{{ route('reports.index') }}"><i class="fas fa-chart-bar"></i> Reports</a>
                    <a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <div class="divider"></div>
                    <a href="{{ url()->previous() }}"><i class="fas fa-history"></i> Previous</a>
                    <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
                </div>
            </div>
            <a href="{{ route('reports.pdf', ['type' => 'department_requests']) }}?{{ http_build_query(request()->query()) }}" class="btn btn-pdf">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <button class="btn btn-secondary" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>

    {{-- ==========================================
         FILTER FORM
        ========================================== --}}
    <div class="filter-card no-print">
        <form method="GET" action="{{ route('reports.preview', 'department_requests') }}" id="filterForm">
            <div class="filter-grid">
                <div class="filter-group">
                    <label for="from_date"><i class="fas fa-calendar-plus"></i> From</label>
                    <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}">
                </div>
                <div class="filter-group">
                    <label for="to_date"><i class="fas fa-calendar-minus"></i> To</label>
                    <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}">
                </div>
                <div class="filter-group">
                    <label for="status"><i class="fas fa-flag"></i> Status</label>
                    <select name="status" id="status">
                        <option value="">All</option>
                        @foreach($statuses ?? [] as $status)
                            <option value="{{ $status }}" {{ request('status')==$status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label for="requester_name"><i class="fas fa-user"></i> Requester</label>
                    <input type="text" name="requester_name" id="requester_name" placeholder="Search name..."
                           value="{{ request('requester_name') }}">
                </div>
                <div class="filter-group">
                    <label for="min_amount"><i class="fas fa-sort-amount-down-alt"></i> Min Amount</label>
                    <input type="number" name="min_amount" id="min_amount" placeholder="0" value="{{ request('min_amount') }}">
                </div>
                <div class="filter-group">
                    <label for="max_amount"><i class="fas fa-sort-amount-up-alt"></i> Max Amount</label>
                    <input type="number" name="max_amount" id="max_amount" placeholder="e.g. 5000000" value="{{ request('max_amount') }}">
                </div>
                <div class="filter-group" style="justify-content: flex-end;">
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Apply
                        </button>
                        <a href="{{ route('reports.preview', 'department_requests') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- ==========================================
         STATS CARDS
        ========================================== --}}
    <div class="stats-grid">
        <div class="stat-card blue">
            <span class="stat-icon">📋</span>
            <div class="number">{{ $total_requests ?? 0 }}</div>
            <div class="label">Total Requests</div>
        </div>
        <div class="stat-card green">
            <span class="stat-icon">✅</span>
            <div class="number">{{ $approved_requests ?? 0 }}</div>
            <div class="label">Approved</div>
        </div>
        <div class="stat-card purple">
            <span class="stat-icon">👑</span>
            <div class="number">{{ $ceo_approved_requests ?? 0 }}</div>
            <div class="label">CEO Approved</div>
        </div>
        <div class="stat-card" style="border-left-color: #4299e1;">
            <span class="stat-icon">⚙️</span>
            <div class="number" style="color:#4299e1;">{{ $processed_requests ?? 0 }}</div>
            <div class="label">Processed</div>
        </div>
        <div class="stat-card yellow">
            <span class="stat-icon">⏳</span>
            <div class="number">{{ $pending_requests ?? 0 }}</div>
            <div class="label">Pending</div>
        </div>
        <div class="stat-card red">
            <span class="stat-icon">❌</span>
            <div class="number">{{ $rejected_requests ?? 0 }}</div>
            <div class="label">Rejected</div>
        </div>
    </div>

    <div class="stats-grid" style="margin-top:-0.5rem;">
        <div class="stat-card blue">
            <span class="stat-icon">💰</span>
            <div class="number">TSh {{ number_format($total_amount_all ?? 0, 0) }}</div>
            <div class="label">Total Amount</div>
        </div>
        <div class="stat-card green">
            <span class="stat-icon">💰</span>
            <div class="number">TSh {{ number_format($total_amount_approved ?? 0, 0) }}</div>
            <div class="label">Approved Amount</div>
        </div>
        <div class="stat-card" style="border-left-color: #4299e1;">
            <span class="stat-icon">💰</span>
            <div class="number" style="color:#4299e1;">TSh {{ number_format($total_amount_processed ?? 0, 0) }}</div>
            <div class="label">Processed Amount</div>
        </div>
        <div class="stat-card yellow">
            <span class="stat-icon">💰</span>
            <div class="number">TSh {{ number_format($total_amount_pending ?? 0, 0) }}</div>
            <div class="label">Pending Amount</div>
        </div>
        <div class="stat-card red">
            <span class="stat-icon">💰</span>
            <div class="number">TSh {{ number_format($total_amount_rejected ?? 0, 0) }}</div>
            <div class="label">Rejected Amount</div>
        </div>
    </div>

    {{-- ==========================================
         SORT BAR
        ========================================== --}}
    <div class="sort-bar no-print">
        <span class="sort-label"><i class="fas fa-sort"></i> Sort by:</span>
        <form method="GET" action="{{ route('reports.preview', 'department_requests') }}" class="d-inline-flex flex-wrap align-items-center gap-2">
            @foreach(request()->except(['sort_by', 'sort_order', 'page']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <select name="sort_by" class="form-select-sm">
                <option value="department_name" {{ request('sort_by', $isDepartmentReport ? 'department_name' : 'created_at') == 'department_name' ? 'selected' : '' }}>
                    Department
                </option>
                <option value="created_at" {{ request('sort_by', $isDepartmentReport ? 'department_name' : 'created_at') == 'created_at' ? 'selected' : '' }}>
                    Date
                </option>
                <option value="total_amount" {{ request('sort_by') == 'total_amount' ? 'selected' : '' }}>
                    Amount
                </option>
                <option value="status" {{ request('sort_by') == 'status' ? 'selected' : '' }}>
                    Status
                </option>
                <option value="request_name" {{ request('sort_by') == 'request_name' ? 'selected' : '' }}>
                    Requester
                </option>
            </select>
            <select name="sort_order" class="form-select-sm">
                <option value="asc" {{ request('sort_order', 'asc') == 'asc' ? 'selected' : '' }}>Ascending</option>
                <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Sort</button>
        </form>
        <span class="record-count">
            <i class="fas fa-database"></i> {{ $requests->total() ?? 0 }} records
        </span>
    </div>

    {{-- ==========================================
         TABLE
        ========================================== --}}
    <div class="table-container">
        <table class="report-table">
            <thead>
                <tr>
                    <th style="width:8%;"># ID</th>
                    <th style="width:20%;">Requester</th>
                    <th style="width:18%;">Department</th>
                    <th style="width:18%;">Amount (TSH)</th>
                    <th style="width:18%;">Status</th>
                    <th style="width:14%;">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                    <tr>
                        <td><strong>{{ $req->request_id }}</strong></td>
                        <td>{{ $req->request_name ?? 'N/A' }}</td>
                        <td>{{ $req->department_name ?? 'N/A' }}</td>
                        <td class="amount">{{ number_format($req->total_amount, 0) }}</td>
                        <td>
                            <span class="status-badge status-{{ $req->status }}">
                                {{ ucfirst($req->status) }}
                            </span>
                        </td>
                        <td>{{ $req->created_at ? date('d-m-Y', strtotime($req->created_at)) : 'N/A' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>No requests found for the selected filters.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination-wrap">
            <div class="pagination-info">
                Showing {{ $requests->firstItem() ?? 0 }} – {{ $requests->lastItem() ?? 0 }} of {{ $requests->total() ?? 0 }}
            </div>
            <div>
                {{ $requests->appends(request()->query())->links() }}
            </div>
        </div>
    </div>

</div>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Back dropdown toggle
    const dropdownToggle = document.getElementById('backDropdownToggle');
    const dropdownMenu = document.getElementById('backDropdownMenu');
    if (dropdownToggle && dropdownMenu) {
        dropdownToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            dropdownMenu.classList.toggle('show');
        });
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.btn-back-group')) {
                dropdownMenu.classList.remove('show');
            }
        });
    }

    // Sort form auto-submit on select change (optional)
    const sortForm = document.querySelector('#sortForm');
    if (sortForm) {
        sortForm.querySelectorAll('select').forEach(sel => {
            sel.addEventListener('change', () => sortForm.submit());
        });
    }
});
</script>
@endsection