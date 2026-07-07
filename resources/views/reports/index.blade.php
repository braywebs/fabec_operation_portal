{{-- resources/views/reports/index.blade.php --}}
@extends('layouts.app')

@section('content')

{{-- ============================================================ --}}
{{--  ALL STYLES (embedded for self‑containment)                  --}}
{{-- ============================================================ --}}
<style>
    /* ----- Shared Report Styles ----- */
    .reports-wrapper {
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
    .badge-count {
        background: #667eea;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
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
    }
    .btn-secondary {
        background: #e2e8f0;
        color: #4a5568;
    }
    .btn-secondary:hover {
        background: #cbd5e0;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        text-decoration: none;
        color: #4a5568;
    }
    .btn-refresh {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }
    .btn-refresh:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        color: white;
        text-decoration: none;
    }
    .btn-refresh .spinner { display: none; animation: spin 1s linear infinite; }
    .btn-refresh.loading .spinner { display: inline-block; }
    .btn-refresh.loading .icon-default { display: none; }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Back button with dropdown */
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
        border-left: 1px solid rgba(0,0,0,0.1);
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
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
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

    /* Report categories */
    .report-categories {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }
    .report-category {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
    }
    .report-category:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    }
    .report-category h3 {
        color: #2c3e50;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .report-category h3 i { color: #667eea; font-size: 1.2rem; }
    .report-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .report-list li {
        padding: 0.5rem 0;
        border-bottom: 1px solid #f5f5f5;
    }
    .report-list li:last-child { border-bottom: none; }
    .report-list a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #4a5568;
        text-decoration: none;
        transition: all 0.2s ease;
        padding: 0.3rem 0.5rem;
        border-radius: 6px;
    }
    .report-list a:hover {
        background: #f7fafc;
        color: #667eea;
        transform: translateX(5px);
    }
    .report-list a .report-icon {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .report-list a .badge {
        background: #e2e8f0;
        color: #4a5568;
        padding: 0.15rem 0.6rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
    }
    .report-list a .badge.pdf { background: #fee2e2; color: #dc3545; }
    .report-list a .badge.excel { background: #d1fae5; color: #16a34a; }
    .report-list a .badge.preview { background: #dbeafe; color: #2563eb; }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 2rem;
    }
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1rem;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        border-left: 4px solid #667eea;
    }
    .stat-card .number { font-size: 1.8rem; font-weight: 700; }
    .stat-card .label { font-size: 0.75rem; color: #666; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 0.25rem; }
    .stat-card.blue { border-left-color: #667eea; }
    .stat-card.green { border-left-color: #28a745; }
    .stat-card.yellow { border-left-color: #ffc107; }
    .stat-card.red { border-left-color: #dc3545; }
    .stat-card.blue .number { color: #667eea; }
    .stat-card.green .number { color: #28a745; }
    .stat-card.yellow .number { color: #d97706; }
    .stat-card.red .number { color: #dc3545; }

    /* Toast */
    .toast-refresh {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #28a745;
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        display: none;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        z-index: 9999;
        animation: slideUp 0.5s ease;
    }
    .toast-refresh.show { display: flex; }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .reports-wrapper { padding: 1rem; }
        .page-header { flex-direction: column; align-items: flex-start; }
        .header-actions { width: 100%; }
        .header-actions .btn { flex: 1; justify-content: center; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 1rem; }
        .report-categories { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
    @media print {
        .header-actions, .btn-back-group { display: none !important; }
        .no-print { display: none !important; }
    }
</style>

{{-- ============================================================ --}}
{{--  HTML CONTENT                                               --}}
{{-- ============================================================ --}}
<div class="reports-wrapper">

    {{-- HEADER --}}
    <div class="page-header">
        <h1>
            <i class="fas fa-chart-bar" style="color: #667eea;"></i>
            Reports Dashboard
            <span class="badge-count">{{ count($availableReports ?? []) }}</span>
        </h1>
        <div class="header-actions">
            {{-- Back button with dropdown --}}
            <div class="btn-back-group">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary" id="backButton">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
                <button class="btn-back-dropdown" id="backDropdownToggle" title="Go to specific page">
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="backDropdownMenu">
                    <a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="{{ route('reports.index') }}"><i class="fas fa-chart-bar"></i> Reports</a>
                    <div class="divider"></div>
                    <a href="{{ url()->previous() }}"><i class="fas fa-history"></i> Previous Page</a>
                    <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
                </div>
            </div>
            {{-- Refresh button --}}
            <button class="btn btn-refresh" id="refreshButton">
                <span class="icon-default"><i class="fas fa-sync"></i></span>
                <span class="spinner"><i class="fas fa-circle-notch"></i></span>
                Refresh
            </button>
        </div>
    </div>

    {{-- REPORT CATEGORIES --}}
    <div class="report-categories">
        @php
            $categories = [
                'executive' => ['icon' => 'fa-crown', 'label' => 'Executive Reports'],
                'finance'   => ['icon' => 'fa-coins', 'label' => 'Finance Reports'],
                'department'=> ['icon' => 'fa-building', 'label' => 'Department Reports'],
                'user'      => ['icon' => 'fa-user', 'label' => 'Personal Reports'],
            ];
        @endphp
        @foreach($categories as $key => $cat)
            @if(isset($availableReports[$key]) && count($availableReports[$key]))
                <div class="report-category">
                    <h3><i class="fas {{ $cat['icon'] }}"></i> {{ $cat['label'] }}</h3>
                    <ul class="report-list">
                        @foreach($availableReports[$key] as $reportKey => $label)
                            <li>
                                <a href="{{ route('reports.preview', $reportKey) }}">
                                    <span class="report-icon">
                                        <i class="fas fa-file-alt"></i> {{ $label }}
                                    </span>
                                    <div>
                                        <span class="badge preview">Preview</span>
                                        <span class="badge pdf">PDF</span>
                                        <span class="badge excel">Excel</span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endforeach
    </div>

    {{-- QUICK STATS --}}
    @if(isset($statistics))
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="number">{{ $statistics['total_requests'] ?? 0 }}</div>
                <div class="label">📊 Total Requests</div>
            </div>
            <div class="stat-card green">
                <div class="number">{{ $statistics['total_approved'] ?? 0 }}</div>
                <div class="label">✅ Approved</div>
            </div>
            <div class="stat-card yellow">
                <div class="number">{{ $statistics['total_pending'] ?? 0 }}</div>
                <div class="label">⏳ Pending</div>
            </div>
            <div class="stat-card red">
                <div class="number">{{ $statistics['total_rejected'] ?? 0 }}</div>
                <div class="label">❌ Rejected</div>
            </div>
            <div class="stat-card" style="border-left-color: #6f42c1;">
                <div class="number" style="color: #6f42c1;">{{ number_format($statistics['total_amount'] ?? 0, 0) }}</div>
                <div class="label">💰 Total Amount (TSH)</div>
            </div>
        </div>
    @endif
</div>

{{-- TOAST NOTIFICATION --}}
<div class="toast-refresh" id="refreshToast">
    <i class="fas fa-check-circle"></i>
    <span>Page refreshed successfully!</span>
</div>

{{-- FONT AWESOME (CDN) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

{{-- ============================================================ --}}
{{--  JAVASCRIPT                                                 --}}
{{-- ============================================================ --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Refresh button
    const refreshBtn = document.getElementById('refreshButton');
    const refreshToast = document.getElementById('refreshToast');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function(e) {
            e.preventDefault();
            this.classList.add('loading');
            this.disabled = true;
            setTimeout(() => window.location.reload(), 500);
        });
        refreshBtn.title = 'Refresh page (Ctrl+R)';
    }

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
        dropdownMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => dropdownMenu.classList.remove('show'));
        });
    }

    // Show toast if page was reloaded
    if (performance.navigation.type === 1 ||
        (performance.getEntriesByType('navigation')[0]?.type === 'reload')) {
        if (refreshToast) {
            refreshToast.classList.add('show');
            setTimeout(() => refreshToast.classList.remove('show'), 3000);
        }
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
            e.preventDefault();
            if (refreshBtn) refreshBtn.click();
        }
        if (e.altKey && e.key === 'ArrowLeft') {
            e.preventDefault();
            const backButton = document.getElementById('backButton');
            if (backButton) backButton.click();
        }
    });
});
</script>
@endsection