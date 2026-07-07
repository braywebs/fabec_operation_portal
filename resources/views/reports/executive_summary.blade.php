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

    .btn-pdf:hover {
        background: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-excel {
        background: #28a745;
        color: white;
    }

    .btn-excel:hover {
        background: #218838;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        color: white;
        text-decoration: none;
    }

    .btn-secondary {
        background: #e2e8f0;
        color: #4a5568;
    }

    .btn-secondary:hover {
        background: #cbd5e0;
        transform: translateY(-2px);
        text-decoration: none;
        color: #4a5568;
    }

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

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
        border-left: 4px solid #667eea;
    }

    .stat-card .number {
        font-size: 2.2rem;
        font-weight: 700;
    }

    .stat-card .label {
        font-size: 0.8rem;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 0.25rem;
    }

    .stat-card.blue { border-left-color: #667eea; }
    .stat-card.green { border-left-color: #28a745; }
    .stat-card.yellow { border-left-color: #ffc107; }
    .stat-card.red { border-left-color: #dc3545; }
    .stat-card.purple { border-left-color: #6f42c1; }
    .stat-card.teal { border-left-color: #20c997; }

    .stat-card.blue .number { color: #667eea; }
    .stat-card.green .number { color: #28a745; }
    .stat-card.yellow .number { color: #d97706; }
    .stat-card.red .number { color: #dc3545; }
    .stat-card.purple .number { color: #6f42c1; }
    .stat-card.teal .number { color: #20c997; }

    .report-section {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
    }

    .report-section h3 {
        color: #2c3e50;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .report-section h3 i {
        color: #667eea;
    }

    .chart-container {
        height: 300px;
        margin: 1rem 0;
        background: #f8f9fa;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
    }

    @media print {
        .action-buttons { display: none; }
        .btn-back-group { display: none; }
        .no-print { display: none; }
        .report-section { box-shadow: none; border: 1px solid #ddd; }
    }

    @media (max-width: 768px) {
        .report-wrapper { padding: 1rem; }
        .report-header { flex-direction: column; align-items: flex-start; }
        .action-buttons { width: 100%; flex-wrap: wrap; }
        .action-buttons .btn { flex: 1; justify-content: center; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
    }

    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="report-wrapper">
    <!-- Report Header -->
    <div class="report-header">
        <div>
            <h1>
                <i class="fas fa-chart-line" style="color: #667eea;"></i>
                Executive Summary Report
            </h1>
            <div class="report-meta">
                <i class="fas fa-calendar-alt"></i> Generated: {{ now()->format('d-m-Y H:i:s') }}
                <span style="margin-left: 1rem;">
                    <i class="fas fa-user"></i> By: {{ Auth::user()->username ?? 'System' }}
                </span>
            </div>
        </div>
        
        <div class="action-buttons">
            <!-- Back Button -->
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

            <!-- Export Buttons -->
            <a href="{{ route('reports.pdf', 'executive_summary') }}" class="btn btn-pdf">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <a href="{{ route('reports.excel', 'executive_summary') }}" class="btn btn-excel">
                <i class="fas fa-file-excel"></i> Excel
            </a>
            <button class="btn btn-secondary" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="number">{{ $total_requests ?? 0 }}</div>
            <div class="label">📊 Total Requests</div>
        </div>
        <div class="stat-card green">
            <div class="number">{{ $total_approved ?? 0 }}</div>
            <div class="label">✅ Approved</div>
        </div>
        <div class="stat-card yellow">
            <div class="number">{{ $total_pending ?? 0 }}</div>
            <div class="label">⏳ Pending</div>
        </div>
        <div class="stat-card red">
            <div class="number">{{ $total_rejected ?? 0 }}</div>
            <div class="label">❌ Rejected</div>
        </div>
        <div class="stat-card purple">
            <div class="number">{{ number_format($total_amount ?? 0, 0) }}</div>
            <div class="label">💰 Total Amount (TSH)</div>
        </div>
        <div class="stat-card teal">
            <div class="number">{{ $ceo_approved ?? 0 }}</div>
            <div class="label">🏆 CEO/DAF Approved</div>
        </div>
    </div>

    <!-- Approval Breakdown -->
    <div class="report-section">
        <h3><i class="fas fa-check-circle"></i> Approval Breakdown</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div style="background: #f8f9fa; border-radius: 10px; padding: 1rem; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 700; color: #28a745;">{{ $hq_approved ?? 0 }}</div>
                <div style="color: #666;">HQ Approved (≤ 200,000)</div>
            </div>
            <div style="background: #f8f9fa; border-radius: 10px; padding: 1rem; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 700; color: #6f42c1;">{{ $ceo_approved ?? 0 }}</div>
                <div style="color: #666;">CEO/DAF Approved (≥ 200,000)</div>
            </div>
            <div style="background: #f8f9fa; border-radius: 10px; padding: 1rem; text-align: center;">
                <div style="font-size: 1.5rem; font-weight: 700; color: #20c997;">{{ ($total_approved ?? 0) - ($ceo_approved ?? 0) - ($hq_approved ?? 0) }}</div>
                <div style="color: #666;">Other Approved</div>
            </div>
        </div>
    </div>

    <!-- Chart Placeholder -->
    <div class="report-section">
        <h3><i class="fas fa-chart-bar"></i> Request Trends</h3>
        <div class="chart-container">
            <div style="text-align: center;">
                <i class="fas fa-chart-line" style="font-size: 3rem; color: #667eea;"></i>
                <p style="margin-top: 0.5rem;">Chart will be displayed here</p>
                <small style="color: #999;">(Integrate with Chart.js or similar)</small>
            </div>
        </div>
    </div>

    <!-- Recent Requests -->
    <div class="report-section">
        <h3><i class="fas fa-list"></i> Recent Requests</h3>
        @if(isset($recent_requests) && count($recent_requests) > 0)
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: #f8f9fa;">
                <tr>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; font-size: 0.85rem;">Request ID</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; font-size: 0.85rem;">Department</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; font-size: 0.85rem;">Amount</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; font-size: 0.85rem;">Status</th>
                    <th style="padding: 0.75rem; text-align: left; font-weight: 600; font-size: 0.85rem;">Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recent_requests as $request)
                <tr style="border-bottom: 1px solid #f0f0f0;">
                    <td style="padding: 0.75rem;">#{{ $request->request_id }}</td>
                    <td style="padding: 0.75rem;">{{ $request->department_name }}</td>
                    <td style="padding: 0.75rem; font-weight: 700;">{{ number_format($request->total_amount, 0) }} TSH</td>
                    <td style="padding: 0.75rem;">
                        <span class="status-badge status-{{ $request->status }}">
                            {{ ucfirst($request->status) }}
                        </span>
                    </td>
                    <td style="padding: 0.75rem;">{{ $request->created_at ? date('d-m-Y', strtotime($request->created_at)) : 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="text-align: center; color: #999; padding: 2rem;">No recent requests found.</p>
        @endif
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Back Button Dropdown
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