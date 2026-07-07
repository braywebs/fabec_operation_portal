{{-- resources/views/reports/my_requests.blade.php --}}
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
         5.  STATS CARDS (Counts)
        ============================================ */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 1.2rem;
        margin-bottom: 1.8rem;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.2rem 0.8rem;
        text-align: center;
        box-shadow: 0 8px 24px rgba(0,0,0,0.04);
        border-left: 5px solid #667eea;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(102,126,234,0.04);
        transform: translate(30%, -30%);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.08);
    }

    .stat-card .stat-icon {
        font-size: 1.6rem;
        margin-bottom: 0.2rem;
        display: block;
    }

    .stat-card .number {
        font-size: 2rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .stat-card .label {
        font-size: 0.7rem;
        color: #718096;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 0.15rem;
        font-weight: 600;
    }

    .stat-card.blue { border-left-color: #667eea; }
    .stat-card.green { border-left-color: #28a745; }
    .stat-card.yellow { border-left-color: #f6ad55; }
    .stat-card.red { border-left-color: #fc8181; }
    .stat-card.ceo { border-left-color: #9f7aea; }
    .stat-card.processed { border-left-color: #4299e1; }

    .stat-card.blue .number { color: #667eea; }
    .stat-card.green .number { color: #28a745; }
    .stat-card.yellow .number { color: #d69e2e; }
    .stat-card.red .number { color: #e53e3e; }
    .stat-card.ceo .number { color: #9f7aea; }
    .stat-card.processed .number { color: #4299e1; }

    /* ============================================
         6.  AMOUNT CARDS
        ============================================ */
    .amount-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1.2rem;
        margin-bottom: 2rem;
    }

    .amount-card {
        background: white;
        border-radius: 16px;
        padding: 1rem 0.8rem;
        text-align: center;
        box-shadow: 0 8px 24px rgba(0,0,0,0.04);
        border-top: 5px solid #667eea;
        transition: all 0.25s ease;
        position: relative;
    }

    .amount-card:hover {
        transform: translateY(-4px) scale(1.01);
        box-shadow: 0 12px 32px rgba(0,0,0,0.08);
    }

    .amount-card .amount-icon {
        font-size: 1.4rem;
        display: block;
        margin-bottom: 0.1rem;
    }

    .amount-card .amount {
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .amount-card .label {
        font-size: 0.7rem;
        color: #718096;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 600;
        margin-top: 0.1rem;
    }

    .amount-card.blue { border-top-color: #667eea; }
    .amount-card.green { border-top-color: #28a745; }
    .amount-card.yellow { border-top-color: #f6ad55; }
    .amount-card.red { border-top-color: #fc8181; }
    .amount-card.ceo { border-top-color: #9f7aea; }
    .amount-card.processed { border-top-color: #4299e1; }

    .amount-card.blue .amount { color: #667eea; }
    .amount-card.green .amount { color: #28a745; }
    .amount-card.yellow .amount { color: #d69e2e; }
    .amount-card.red .amount { color: #e53e3e; }
    .amount-card.ceo .amount { color: #9f7aea; }
    .amount-card.processed .amount { color: #4299e1; }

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

    /* Status badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.25rem 0.9rem;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: capitalize;
        letter-spacing: 0.3px;
    }

    .status-badge i {
        font-size: 0.6rem;
    }

    .status-approved { background: #d1fae5; color: #065f46; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    .status-processed { background: #dbeafe; color: #1e40af; }
    .status-ceo_approved { background: #e0e7ff; color: #3730a3; }

    /* Action button inside table */
    .btn-sm {
        padding: 0.25rem 0.8rem;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    /* ============================================
         8.  PAGINATION
        ============================================ */
    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        padding: 0.8rem 1.2rem;
        flex-wrap: wrap;
        gap: 1rem;
        background: #f8fafc;
        border-radius: 0 0 20px 20px;
    }

    .pagination-container .info {
        font-size: 0.85rem;
        color: #4a5568;
        font-weight: 500;
    }

    .pagination-container .info strong {
        color: #667eea;
    }

    /* ============================================
         9.  RESPONSIVE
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
            grid-template-columns: repeat(3, 1fr);
        }
        .amount-grid {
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
        .amount-grid {
            grid-template-columns: 1fr;
        }
        .report-table th,
        .report-table td {
            padding: 0.4rem 0.5rem;
            font-size: 0.7rem;
        }
        .report-table th:last-child,
        .report-table td:last-child {
            display: none; /* Hide Action column on very small screens */
        }
        .filter-actions {
            flex-direction: column;
            align-items: stretch;
        }
    }

    /* ============================================
         10. PRINT / PDF
        ============================================ */
    @media print {
        .action-buttons,
        .btn-back-group,
        .no-print,
        .filter-card {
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

        .stat-card,
        .amount-card {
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

        .pagination-container {
            display: none !important;
        }
    }

    /* ============================================
         11. MISC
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

    /* subtle animation */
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
                <i class="fas fa-file-alt"></i>
                My Requests Report
            </h1>
            <div class="report-meta">
                <span><i class="fas fa-calendar-alt"></i> {{ now()->format('d-m-Y H:i:s') }}</span>
                <span><i class="fas fa-user"></i> {{ Auth::user()->username ?? 'User' }}</span>
                @if(request()->hasAny(['department','status','from_date','to_date','min_amount','max_amount','requester_name']))
                    <span style="background: #ebf4ff; color: #667eea;">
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
            <a href="{{ route('reports.pdf', 'my_requests') }}" class="btn btn-pdf">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <a href="{{ route('reports.excel', 'my_requests') }}" class="btn btn-excel">
                <i class="fas fa-file-excel"></i> Excel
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
        <form method="GET" action="{{ route('reports.preview', 'my_requests') }}" id="filterForm">
            <div class="filter-grid">
                <div class="filter-group">
                    <label for="department"><i class="fas fa-building"></i> Department</label>
                    <select name="department" id="department">
                        <option value="">All Departments</option>
                        @foreach($departments ?? [] as $dept)
                            <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                                {{ $dept }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label for="status"><i class="fas fa-tag"></i> Status</label>
                    <select name="status" id="status">
                        <option value="">All Statuses</option>
                        @foreach($statuses ?? [] as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label for="from_date"><i class="fas fa-calendar-plus"></i> From</label>
                    <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}">
                </div>
                <div class="filter-group">
                    <label for="to_date"><i class="fas fa-calendar-minus"></i> To</label>
                    <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}">
                </div>
                <div class="filter-group">
                    <label for="min_amount"><i class="fas fa-sort-amount-down-alt"></i> Min Amount</label>
                    <input type="number" name="min_amount" id="min_amount" placeholder="0" value="{{ request('min_amount') }}">
                </div>
                <div class="filter-group">
                    <label for="max_amount"><i class="fas fa-sort-amount-up-alt"></i> Max Amount</label>
                    <input type="number" name="max_amount" id="max_amount" placeholder="e.g. 5000000" value="{{ request('max_amount') }}">
                </div>
                <div class="filter-group">
                    <label for="requester_name"><i class="fas fa-user-search"></i> Requester</label>
                    <input type="text" name="requester_name" id="requester_name" placeholder="Search by name..." value="{{ request('requester_name') }}">
                </div>
                <div class="filter-group" style="justify-content: flex-end;">
                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Apply
                        </button>
                        <a href="{{ route('reports.preview', 'my_requests') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- ==========================================
         STATS – COUNTS (6 cards)
        ========================================== --}}
    <div class="stats-grid">
        <div class="stat-card blue">
            <span class="stat-icon">📊</span>
            <div class="number">{{ $total_requests ?? 0 }}</div>
            <div class="label">Total Requests</div>
        </div>
        <div class="stat-card green">
            <span class="stat-icon">✅</span>
            <div class="number">{{ $approved_requests ?? 0 }}</div>
            <div class="label">Approved</div>
        </div>
        <div class="stat-card ceo">
            <span class="stat-icon">👑</span>
            <div class="number">{{ $ceo_approved_requests ?? 0 }}</div>
            <div class="label">CEO Approved</div>
        </div>
        <div class="stat-card processed">
            <span class="stat-icon">⚙️</span>
            <div class="number">{{ $processed_requests ?? 0 }}</div>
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

    {{-- ==========================================
         AMOUNT SUMMARIES (6 cards)
        ========================================== --}}
    <div class="amount-grid">
        <div class="amount-card blue">
            <span class="amount-icon">💰</span>
            <div class="amount">TSh {{ number_format($total_amount_all ?? 0, 0) }}</div>
            <div class="label">All Requests</div>
        </div>
        <div class="amount-card green">
            <span class="amount-icon">✅</span>
            <div class="amount">TSh {{ number_format($total_amount_approved ?? 0, 0) }}</div>
            <div class="label">Approved</div>
        </div>
        <div class="amount-card ceo">
            <span class="amount-icon">👑</span>
            <div class="amount">TSh {{ number_format($total_amount_ceo_approved ?? 0, 0) }}</div>
            <div class="label">CEO Approved</div>
        </div>
        <div class="amount-card processed">
            <span class="amount-icon">⚙️</span>
            <div class="amount">TSh {{ number_format($total_amount_processed ?? 0, 0) }}</div>
            <div class="label">Processed</div>
        </div>
        <div class="amount-card yellow">
            <span class="amount-icon">⏳</span>
            <div class="amount">TSh {{ number_format($total_amount_pending ?? 0, 0) }}</div>
            <div class="label">Pending</div>
        </div>
        <div class="amount-card red">
            <span class="amount-icon">❌</span>
            <div class="amount">TSh {{ number_format($total_amount_rejected ?? 0, 0) }}</div>
            <div class="label">Rejected</div>
        </div>
    </div>

    {{-- ==========================================
         TABLE
        ========================================== --}}
    <div class="table-container">
        <table class="report-table">
            <thead>
                <tr>
                    <th># ID</th>
                    <th>Requester</th>
                    <th>Department</th>
                    <th>Amount (TSH)</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="no-print">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests ?? [] as $request)
                    <tr>
                        <td><strong>#{{ $request->request_id }}</strong></td>
                        <td>{{ $request->request_name ?? 'N/A' }}</td>
                        <td>{{ $request->department_name ?? 'N/A' }}</td>
                        <td><strong>{{ number_format($request->total_amount, 0) }}</strong></td>
                        <td>
                            <span class="status-badge status-{{ $request->status }}">
                                <i class="fas fa-circle"></i>
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>
                        <td>{{ $request->created_at ? date('d-m-Y', strtotime($request->created_at)) : 'N/A' }}</td>
                        <td class="no-print">
                            <a href="{{ route('approval.show', $request->request_id) }}"
                               class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>No requests match your filters.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if(isset($requests) && $requests->hasPages())
            <div class="pagination-container no-print">
                <div class="info">
                    Showing <strong>{{ $requests->firstItem() ?? 0 }}</strong> to <strong>{{ $requests->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $requests->total() }}</strong> requests
                </div>
                {{ $requests->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Font Awesome (CDN) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Dropdown toggle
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
});
</script>
@endsection