@extends('layouts.app')

@section('content')
<style>
    /* ============================================================
       PAGE HEADER
    ============================================================ */
    .page-header {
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
    
    .page-header h1 {
        margin: 0;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.8rem;
    }
    
    .page-header h1 small {
        font-size: 0.9rem;
        font-weight: normal;
        color: #666;
    }
    
    .btn-back {
        padding: 8px 20px;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-back:hover {
        background: #5a6268;
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }
    
    /* ============================================================
       STATISTICS CARDS
    ============================================================ */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    
    .stat-card .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }
    
    .stat-card .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2c3e50;
    }
    
    .stat-card .stat-label {
        color: #666;
        font-size: 0.95rem;
        margin-top: 0.25rem;
    }
    
    .stat-card .stat-note {
        font-size: 0.75rem;
        color: #999;
        margin-top: 0.25rem;
    }
    
    .stat-card.success .stat-icon { color: #28a745; }
    .stat-card.danger .stat-icon { color: #dc3545; }
    .stat-card.primary .stat-icon { color: #4e73df; }
    
    /* ============================================================
       SEARCH & FILTER BAR
    ============================================================ */
    .filter-bar {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }
    
    .filter-bar .form-group {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: flex-end;
    }
    
    .filter-bar .form-group > div {
        flex: 1;
        min-width: 150px;
    }
    
    .filter-bar label {
        display: block;
        font-weight: 600;
        color: #666;
        font-size: 0.85rem;
        margin-bottom: 0.25rem;
    }
    
    .filter-bar label i {
        margin-right: 4px;
        color: #4e73df;
    }
    
    .filter-bar input,
    .filter-bar select {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: white;
    }
    
    .filter-bar input:focus,
    .filter-bar select:focus {
        outline: none;
        border-color: #4e73df;
        box-shadow: 0 0 0 3px rgba(78,115,223,0.1);
    }
    
    .filter-bar .filter-actions {
        display: flex;
        gap: 0.5rem;
        align-items: flex-end;
        flex-wrap: wrap;
    }
    
    .btn-search {
        padding: 10px 30px;
        background: #4e73df;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 100px;
    }
    
    .btn-search:hover {
        background: #2e59d9;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(78,115,223,0.3);
    }
    
    .btn-reset {
        padding: 10px 20px;
        background: #e9ecef;
        color: #666;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .btn-reset:hover {
        background: #dde1e6;
    }
    
    .filter-summary {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #e9ecef;
        color: #666;
        font-size: 0.9rem;
    }
    
    .filter-summary .badge-filter {
        background: #e9ecef;
        padding: 4px 10px;
        border-radius: 12px;
        margin: 0 4px;
        display: inline-block;
        font-weight: 600;
        color: #2c3e50;
    }
    
    /* ============================================================
       TABLE
    ============================================================ */
    .table-container {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        overflow-x: auto;
    }
    
    .table-container .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .table-container .table-header h3 {
        margin: 0;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.2rem;
    }
    
    .table-container .table-header .total-badge {
        background: #4e73df;
        color: white;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .table-container .table-header .total-amount-badge {
        background: #28a745;
        color: white;
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    table {
        width: 100%;
        border-collapse: collapse;
    }
    
    table th {
        background: #f8f9fc;
        padding: 12px 15px;
        text-align: left;
        font-weight: 700;
        color: #2c3e50;
        border-bottom: 2px solid #e3e6f0;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: middle;
    }
    
    table tbody tr:hover {
        background: #f8f9fc;
    }
    
    /* -------- STATUS BADGES (clearer) -------- */
    .badge {
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        letter-spacing: 0.3px;
    }
    
    .badge-success {
        background: #d4edda;
        color: #155724;
    }
    
    .badge-danger {
        background: #f8d7da;
        color: #721c24;
    }
    
    .badge-info {
        background: #d1ecf1;
        color: #0c5460;
    }
    
    .badge-warning {
        background: #fff3cd;
        color: #856404;
    }
    
    .badge-secondary {
        background: #e2e3e5;
        color: #383d41;
    }
    
    /* -------- ACTION BUTTON -------- */
    .btn-view {
        padding: 5px 14px;
        background: #4e73df;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 0.8rem;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s ease;
    }
    
    .btn-view:hover {
        background: #2e59d9;
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }
    
    /* ============================================================
       PAGINATION
    ============================================================ */
    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .pagination-container .pagination {
        display: flex;
        gap: 0.25rem;
        flex-wrap: wrap;
    }
    
    .pagination-container .pagination a,
    .pagination-container .pagination span {
        padding: 8px 14px;
        border-radius: 6px;
        text-decoration: none;
        color: #4e73df;
        background: #f8f9fc;
        transition: all 0.3s ease;
        border: 1px solid #e3e6f0;
    }
    
    .pagination-container .pagination a:hover {
        background: #4e73df;
        color: white;
        border-color: #4e73df;
    }
    
    .pagination-container .pagination .active span {
        background: #4e73df;
        color: white;
        border-color: #4e73df;
    }
    
    .pagination-container .pagination .disabled span {
        color: #999;
        cursor: not-allowed;
    }
    
    .pagination-info {
        color: #666;
        font-size: 0.9rem;
    }
    
    /* ============================================================
       EMPTY STATE
    ============================================================ */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
    }
    
    .empty-state .empty-icon {
        font-size: 4rem;
        color: #ccc;
        margin-bottom: 1rem;
    }
    
    .empty-state h4 {
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .empty-state p {
        color: #999;
    }
    
    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .page-header h1 {
            font-size: 1.4rem;
        }
        
        .filter-bar .form-group > div {
            min-width: 100%;
        }
        
        .table-container .table-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .pagination-container {
            flex-direction: column;
            align-items: center;
        }
        
        table {
            font-size: 0.85rem;
        }
        
        table th,
        table td {
            padding: 8px 10px;
        }
    }
</style>

<div class="container">
    <!-- ============================================================
    PAGE HEADER
    ============================================================ -->
    <div class="page-header">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <a href="javascript:history.back()" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <h1 style="margin: 0;">
                <i class="fas fa-history" style="color: #4e73df;"></i>
                CEO Approval History
                <small>All requests reviewed by CEO/DAF</small>
            </h1>
        </div>
        <div>
            <span class="badge badge-info" style="font-size: 0.9rem; padding: 8px 16px;">
                <i class="fas fa-calendar-alt"></i> {{ date('d M Y') }}
            </span>
        </div>
    </div>

    <!-- ============================================================
    STATISTICS CARDS
    ============================================================ -->
    @php
        $pageTotal = $requests->sum('total_amount');
    @endphp
    <div class="stats-grid">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-number">{{ $statistics['approvedByCEO'] ?? 0 }}</div>
            <div class="stat-label">CEO Approved</div>
            <div class="stat-note">Requests with final approval</div>
        </div>
        <div class="stat-card danger">
            <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
            <div class="stat-number">{{ $statistics['rejected'] ?? 0 }}</div>
            <div class="stat-label">CEO Rejected</div>
            <div class="stat-note">Requests declined by CEO</div>
        </div>
        <div class="stat-card primary">
            <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div class="stat-number">{{ number_format($pageTotal, 2) }}</div>
            <div class="stat-label">Total Amount (Current Page)</div>
            <div class="stat-note">Sum of displayed requests only</div>
        </div>
    </div>

    <!-- ============================================================
    SEARCH & FILTER BAR
    ============================================================ -->
    <div class="filter-bar">
        <form method="GET" action="{{ route('ceo.request_list') }}" class="form-group" id="filterForm">
            <input type="hidden" name="status" value="ceo_approved">
            
            <div>
                <label><i class="fas fa-search"></i> Search</label>
                <input type="text" name="search" placeholder="Search by request ID or name..." 
                       value="{{ request('search') }}">
            </div>
            
            <div>
                <label><i class="fas fa-filter"></i> Status</label>
                <select name="filter">
                    <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>All Statuses</option>
                    <option value="approved" {{ request('filter') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('filter') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            
            <div>
                <label><i class="fas fa-building"></i> Department</label>
                <select name="department_name">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" 
                            {{ request('department_name') == $dept ? 'selected' : '' }}>
                            {{ $dept }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label><i class="fas fa-map-marker-alt"></i> Site</label>
                <select name="site">
                    <option value="">All Sites</option>
                    @foreach($sites as $site)
                        <option value="{{ $site }}" 
                            {{ request('site') == $site ? 'selected' : '' }}>
                            {{ $site }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label><i class="fas fa-calendar-alt"></i> From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" placeholder="YYYY-MM-DD">
            </div>
            
            <div>
                <label><i class="fas fa-calendar-alt"></i> To Date</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" placeholder="YYYY-MM-DD">
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> Apply Filters
                </button>
                <a href="{{ route('ceo.request_list', ['status' => 'ceo_approved']) }}" class="btn-reset">
                    <i class="fas fa-undo"></i> Reset All
                </a>
            </div>
        </form>

        <!-- Filter Summary -->
        @php
            $activeFilters = [];
            if (request('search')) $activeFilters[] = 'Search: "'.request('search').'"';
            if (request('filter') && request('filter') != 'all') $activeFilters[] = 'Status: '.ucfirst(request('filter'));
            if (request('department_name')) $activeFilters[] = 'Dept: '.request('department_name');
            if (request('site')) $activeFilters[] = 'Site: '.request('site');
            if (request('from_date')) $activeFilters[] = 'From: '.request('from_date');
            if (request('to_date')) $activeFilters[] = 'To: '.request('to_date');
        @endphp
        @if(count($activeFilters))
            <div class="filter-summary">
                <i class="fas fa-tags"></i> Active filters: 
                @foreach($activeFilters as $filter)
                    <span class="badge-filter">{{ $filter }}</span>
                @endforeach
            </div>
        @endif
    </div>

    <!-- ============================================================
    TABLE
    ============================================================ -->
    <div class="table-container">
        <div class="table-header">
            <h3>
                <i class="fas fa-list-ul" style="color: #4e73df;"></i>
                @php
                    $statusLabel = request('filter') == 'approved' ? 'Approved' : 
                                   (request('filter') == 'rejected' ? 'Rejected' : 'All');
                @endphp
                {{ $statusLabel }} Requests
                <span style="font-size:0.8rem; font-weight:normal; color:#999;">
                    (CEO decision history)
                </span>
            </h3>
            <div style="display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap;">
                <span class="total-amount-badge">
                    <i class="fas fa-money-bill"></i> Total: {{ number_format($pageTotal, 2) }}
                </span>
                <span class="total-badge">
                    <i class="fas fa-copy"></i> Count: {{ $requests->total() }}
                </span>
            </div>
        </div>

        @if($requests->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Request ID</th>
                    <th>Request Name</th>
                    <th>Department</th>
                    <th>Amount</th>
                    <th>CEO Decision</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $request)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>#{{ $request->request_id }}</strong></td>
                        <td>
                            {{ $request->request_name ?? 'N/A' }}
                            <br>
                            <small class="text-muted">{{ Str::limit($request->description ?? '', 30) }}</small>
                        </td>
                        <td>{{ $request->department_name ?? 'N/A' }}</td>
                        <td>
                            <strong style="color: #28a745;">
                                {{ number_format($request->total_amount ?? 0, 2) }}
                            </strong>
                        </td>
                        <td>
                            @php
                                $status = isset($request->ceo_action) ? $request->ceo_action->action : $request->status;
                            @endphp
                            @if($status == 'ceo_approved' || $status == 'processed' || $status == 'approved')
                                <span class="badge badge-success" title="This request was approved by CEO">
                                    <i class="fas fa-check-circle"></i> CEO Approved
                                </span>
                            @elseif($status == 'rejected')
                                <span class="badge badge-danger" title="This request was rejected by CEO">
                                    <i class="fas fa-times-circle"></i> Rejected
                                </span>
                            @elseif($status == 'pending' || $status == 'ceo_pending')
                                <span class="badge badge-warning" title="Awaiting CEO action">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                            @else
                                <span class="badge badge-secondary" title="Status: {{ $status }}">
                                    <i class="fas fa-circle"></i> {{ ucfirst($status) }}
                                </span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('ceo.show', $request->request_id) }}" class="btn-view">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination-container">
            <div class="pagination-info">
                Showing {{ $requests->firstItem() ?? 0 }} to {{ $requests->lastItem() ?? 0 }} 
                of {{ $requests->total() }} results
            </div>
            <div class="pagination">
                {{ $requests->appends(request()->query())->links() }}
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-inbox"></i></div>
            <h4>No Requests Found</h4>
            <p>No requests match the current filters. Try adjusting your search criteria.</p>
            <a href="{{ route('ceo.request_list', ['status' => 'ceo_approved']) }}" class="btn-search" style="display: inline-block; margin-top: 1rem;">
                <i class="fas fa-undo"></i> Reset Filters
            </a>
        </div>
        @endif
    </div>
</div>

<!-- ============================================================
   SCRIPTS
============================================================ -->
<script>
    // Auto-submit form when any filter select changes (excluding date inputs)
    document.querySelectorAll('select[name="department_name"], select[name="site"], select[name="filter"]').forEach(select => {
        select.addEventListener('change', function() {
            this.closest('form').submit();
        });
    });

    // Optional: Clear all filters (already have reset link)
    // Show a confirmation before reset? Not needed.
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endsection