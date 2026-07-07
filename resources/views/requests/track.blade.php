@extends('layouts.app')

@section('content')
<style>
    /* ============================================================
       PAGE HEADER WITH BACK BUTTON
    ============================================================ */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .page-header .track-header {
        margin-bottom: 0;
        text-align: left;
        flex: 1;
    }
    
    .page-header .track-header h1 {
        margin-bottom: 0.25rem;
        font-size: 1.8rem;
    }
    
    .page-header .track-header p {
        margin-bottom: 0;
    }
    
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        white-space: nowrap;
    }
    
    .btn-back:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        color: white;
        text-decoration: none;
    }
    
    .btn-back i {
        font-size: 1rem;
    }

    /* ============================================================
       MAIN CONTAINER
    ============================================================ */
    .container {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }
    
    /* Header Section */
    .track-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .track-header h1 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }
    
    .track-header p {
        color: #666;
        font-size: 1rem;
    }
    
    /* Statistics Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
    
    .stat-card.pending::before {
        background: linear-gradient(90deg, #ffc107, #ff9800);
    }
    
    .stat-card.approved::before {
        background: linear-gradient(90deg, #28a745, #20c997);
    }
    
    .stat-card.rejected::before {
        background: linear-gradient(90deg, #dc3545, #f86c6b);
    }
    
    .stat-card.total::before {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }
    
    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
    
    .stat-card.pending .stat-number { color: #ff9800; }
    .stat-card.approved .stat-number { color: #28a745; }
    .stat-card.rejected .stat-number { color: #dc3545; }
    .stat-card.total .stat-number { color: #667eea; }
    
    .stat-label {
        color: #666;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    /* Search and Filter Section */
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
        min-width: 180px;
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
    }
    
    .btn-reset:hover {
        background: #5a6268;
    }
    
    /* Requests Table */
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
    
    /* Status Badges */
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
        border: 1px solid #ffeeaa;
    }
    
    .status-approved {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .status-rejected {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .status-processed {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }
    
    .status-cancelled {
        background: #e2e3e5;
        color: #383d41;
        border: 1px solid #d6d8db;
    }
    
    /* Amount styling */
    .amount {
        font-weight: 700;
        color: #2c3e50;
    }
    
    /* View button */
    .btn-view {
        background: #667eea;
        color: white;
        padding: 5px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.75rem;
        transition: all 0.2s ease;
        display: inline-block;
    }
    
    .btn-view:hover {
        background: #5a67d8;
        transform: translateY(-1px);
    }
    
    /* Pagination */
    .pagination-container {
        margin-top: 1.5rem;
        padding: 1rem;
        display: flex;
        justify-content: center;
    }
    
    .pagination {
        display: flex;
        gap: 0.5rem;
        list-style: none;
    }
    
    .pagination li a,
    .pagination li span {
        padding: 8px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        color: #667eea;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    
    .pagination li.active span {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
    }
    
    .pagination li a:hover {
        background: #f0f0f0;
        border-color: #667eea;
    }
    
    /* No data message */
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
    
    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .page-header .track-header h1 {
            font-size: 1.5rem;
        }
        
        .btn-back {
            width: 100%;
            justify-content: center;
        }
        
        .container {
            padding: 0 1rem;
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
            font-size: 0.8rem;
        }
        
        .requests-table th,
        .requests-table td {
            padding: 0.75rem 0.5rem;
        }
        
        .status-badge {
            min-width: 80px;
            font-size: 0.7rem;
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
         PAGE HEADER WITH BACK BUTTON
    ============================================================ -->
    <div class="page-header">
        <div class="track-header">
            <h1>🔍 Track Your Petty Cash Requests</h1>
            <p>Monitor the status and progress of all your requests in real-time</p>
        </div>
        
        <a href="{{ route('hr.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
    
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card pending" onclick="filterByStatus('pending')">
            <div class="stat-icon">⏳</div>
            <div class="stat-number" id="pendingCount">{{ $pendingCount ?? 0 }}</div>
            <div class="stat-label">Pending Requests</div>
        </div>
        <div class="stat-card approved" onclick="filterByStatus('approved')">
            <div class="stat-icon">✅</div>
            <div class="stat-number" id="approvedCount">{{ $approvedCount ?? 0 }}</div>
            <div class="stat-label">Approved Requests</div>
        </div>
        <div class="stat-card rejected" onclick="filterByStatus('rejected')">
            <div class="stat-icon">❌</div>
            <div class="stat-number" id="rejectedCount">{{ $rejectedCount ?? 0 }}</div>
            <div class="stat-label">Rejected Requests</div>
        </div>
        <div class="stat-card total" onclick="filterByStatus('')">
            <div class="stat-icon">📋</div>
            <div class="stat-number" id="totalCount">{{ $totalCount ?? 0 }}</div>
            <div class="stat-label">Total Requests</div>
        </div>
    </div>
    
    <!-- Search and Filter Section -->
    <div class="filter-card">
        <form method="GET" action="{{ url('/track_requests') }}" class="filter-form" id="filterForm">
            <div class="filter-group">
                <label>🔍 Search by ID or Requester</label>
                <input type="text" name="search" placeholder="Request ID or Requester Name..." value="{{ request('search') }}">
            </div>
            <div class="filter-group">
                <label>📊 Filter by Status</label>
                <select name="status" id="statusFilter">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Rejected</option>
                    <option value="processed" {{ request('status') == 'processed' ? 'selected' : '' }}>💰 Processed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>🚫 Cancelled</option>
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
                <button type="submit" class="btn-search">🔍 Search</button>
            </div>
            <div class="filter-group">
                <a href="{{ url('/track_requests') }}" class="btn-reset">🔄 Reset</a>
            </div>
        </form>
    </div>
    
    <!-- Requests Table -->
    <div class="table-container">
        <table class="requests-table">
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Date Request Made</th>
                    <th>Department Name</th>
                    <th>Site/Station</th>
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
                    <td>{{ date('d-m-Y', strtotime($request->date)) }}</td>
                    <td>{{ $request->department_name }}</td>
                    <td>{{ $request->site ?? 'N/A' }}</td>
                    <td>{{ $request->service_category }}</td>
                    <td class="amount">{{ number_format($request->total_amount, 2) }} /=</td>
                    <td>
                        <span class="status-badge status-{{ $request->status }}">
                            @if($request->status == 'pending') ⏳ Pending
                            @elseif($request->status == 'approved') ✅ Approved
                            @elseif($request->status == 'rejected') ❌ Rejected
                            @elseif($request->status == 'processed') 💰 Processed
                            @elseif($request->status == 'cancelled') 🚫 Cancelled
                            @endif
                        </span>
                    </td>
                    <td>
                        <a href="{{ url('/requests/' . $request->request_id) }}" class="btn-view">View Details</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="no-data">
                        <i>📭</i>
                        No requests found matching your criteria.<br>
                        <a href="{{ url('/cash_request') }}" style="color: #667eea;">Create your first request</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if(isset($requests) && $requests->hasPages())
    <div class="pagination-container">
        {{ $requests->appends(request()->query())->links() }}
    </div>
    @endif
</div>

<script>
    // Function to filter by status when clicking on stat cards
    function filterByStatus(status) {
        const statusSelect = document.getElementById('statusFilter');
        if (statusSelect) {
            statusSelect.value = status;
            document.getElementById('filterForm').submit();
        }
    }
    
    // Update statistics dynamically from the table data
    function updateStatistics() {
        let pending = 0, approved = 0, rejected = 0, total = 0;
        
        document.querySelectorAll('.requests-table tbody tr').forEach(row => {
            if (!row.querySelector('.no-data')) {
                total++;
                const statusCell = row.cells[6];
                if (statusCell) {
                    const statusText = statusCell.innerText.toLowerCase();
                    if (statusText.includes('pending')) pending++;
                    else if (statusText.includes('approved')) approved++;
                    else if (statusText.includes('rejected')) rejected++;
                }
            }
        });
        
        // Update the stat cards
        document.getElementById('pendingCount').innerText = pending;
        document.getElementById('approvedCount').innerText = approved;
        document.getElementById('rejectedCount').innerText = rejected;
        document.getElementById('totalCount').innerText = total;
    }
    
    // Run on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateStatistics();
    });
    
    // Auto-submit when status filter changes
    document.getElementById('statusFilter')?.addEventListener('change', function() {
        document.getElementById('filterForm').submit();
    });
</script>

<!-- Add Font Awesome if needed -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endsection