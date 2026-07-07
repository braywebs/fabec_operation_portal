@extends('layouts.app')

@section('content')
<style>
    .report-wrapper {
        max-width: 1400px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .report-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .report-meta {
        color: #666;
        font-size: 0.9rem;
        margin-top: 0.25rem;
    }

    .action-buttons {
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
    }

    .btn-pdf {
        background: #dc3545;
        color: white;
    }
    .btn-pdf:hover { background: #c82333; transform: translateY(-2px); color: white; text-decoration: none; }

    .btn-excel {
        background: #28a745;
        color: white;
    }
    .btn-excel:hover { background: #218838; transform: translateY(-2px); color: white; text-decoration: none; }

    .btn-secondary {
        background: #e2e8f0;
        color: #4a5568;
    }
    .btn-secondary:hover { background: #cbd5e0; transform: translateY(-2px); text-decoration: none; color: #4a5568; }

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

    .btn-back-group .btn-back-dropdown:hover { background: #cbd5e0; }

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

    .btn-back-group .dropdown-menu.show { display: block; animation: slideDown 0.3s ease; }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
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

    .btn-back-group .dropdown-menu a:hover { background: #f7fafc; color: #667eea; }
    .btn-back-group .dropdown-menu a i { width: 20px; color: #667eea; }
    .btn-back-group .dropdown-menu .divider { height: 1px; background: #e2e8f0; margin: 0.3rem 0; }

    .filter-section {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
    }

    .filter-section .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: flex-end;
    }

    .filter-section .filter-group {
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

    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .report-table th {
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    .report-table td {
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
    }

    .report-table tbody tr:hover { background: #f8f9fa; }

    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-ceo-approved { background: #d1fae5; color: #065f46; }
    .status-approved { background: #dbeafe; color: #1e40af; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-rejected { background: #fee2e2; color: #991b1b; }

    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        padding: 1rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    @media print {
        .action-buttons { display: none; }
        .btn-back-group { display: none; }
        .filter-section { display: none; }
        .no-print { display: none; }
    }

    @media (max-width: 768px) {
        .report-wrapper { padding: 1rem; }
        .report-header { flex-direction: column; align-items: flex-start; }
        .action-buttons { width: 100%; flex-wrap: wrap; }
        .action-buttons .btn { flex: 1; justify-content: center; }
        .filter-section .filter-form { flex-direction: column; }
        .filter-section .filter-group { width: 100%; }
    }
</style>

<div class="report-wrapper">
    <!-- Report Header -->
    <div class="report-header">
        <div>
            <h1>
                <i class="fas fa-check-circle" style="color: #28a745;"></i>
                Approved Requests Report
            </h1>
            <div class="report-meta">
                <i class="fas fa-calendar-alt"></i> Generated: {{ now()->format('d-m-Y H:i:s') }}
                <span style="margin-left: 1rem;">
                    <i class="fas fa-user"></i> By: {{ Auth::user()->username ?? 'System' }}
                </span>
                <span style="margin-left: 1rem;">
                    <i class="fas fa-file-alt"></i> Total: {{ $requests->total() ?? 0 }}
                </span>
            </div>
        </div>
        
        <div class="action-buttons">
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
            <a href="{{ route('reports.pdf', 'approved_requests') }}" class="btn btn-pdf">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <a href="{{ route('reports.excel', 'approved_requests') }}" class="btn btn-excel">
                <i class="fas fa-file-excel"></i> Excel
            </a>
            <button class="btn btn-secondary" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>

    <!-- Filters -->
    @include('reports.partials.filters', ['reportType' => 'approved_requests'])

    <!-- Table -->
    <div class="table-container">
        <table class="report-table">
            <thead>
                <tr>
                    <th>Request ID</th>
                    <th>Request Name</th>
                    <th>Department</th>
                    <th>Site</th>
                    <th>Amount (TSH)</th>
                    <th>Approval Type</th>
                    <th>Approved By</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests ?? [] as $request)
                <tr>
                    <td><strong>#{{ $request->request_id }}</strong></td>
                    <td>{{ $request->request_name ?? 'N/A' }}</td>
                    <td>{{ $request->department_name ?? 'N/A' }}</td>
                    <td>{{ $request->site ?? 'N/A' }}</td>
                    <td style="font-weight: 700;">{{ number_format($request->total_amount, 0) }}</td>
                    <td>
                        @if($request->total_amount >= 200000)
                            <span class="status-badge status-ceo-approved">🏆 CEO/DAF</span>
                        @else
                            <span class="status-badge status-approved">✅ HQ</span>
                        @endif
                    </td>
                    <td>
                        @if($request->ceo_approved_by)
                            {{ $request->ceo_approver_name ?? 'CEO/DAF' }}
                        @elseif($request->approved_by)
                            {{ $request->approver_name ?? 'HQ Approver' }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $request->created_at ? date('d-m-Y', strtotime($request->created_at)) : 'N/A' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 3rem; color: #999;">
                        <i style="font-size: 2rem;">📭</i>
                        <p style="margin-top: 0.5rem;">No approved requests found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
            <tfoot style="background: #f7fafc; font-weight: 700;">
                <tr>
                    <td colspan="4" style="padding: 1rem; text-align: right;">Total Amount:</td>
                    <td style="padding: 1rem; color: #28a745;">{{ number_format($total_amount ?? 0, 0) }} TSH</td>
                    <td colspan="3"></td>
                </tr>
            </tfoot>
        </table>

        <!-- Pagination -->
        @if(isset($requests) && $requests->hasPages())
        <div class="pagination-container">
            <div class="info">
                Showing {{ $requests->firstItem() ?? 0 }} to {{ $requests->lastItem() ?? 0 }} 
                of {{ $requests->total() }} requests
            </div>
            {{ $requests->appends(request()->query())->links() }}
        </div>
        @endif
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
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
