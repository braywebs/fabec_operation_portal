@extends('layouts.app')

@section('content')

<style>
    /* ===== BASE ===== */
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

    /* ===== FILTER BAR ===== */
    .filter-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 1.75rem 1.5rem;
        margin-bottom: 2.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: 1px solid #edf2f7;
    }
    .filter-card .filter-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #4a5568;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .filter-card .filter-title i {
        color: #667eea;
    }
    .filter-row {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 1rem 1.5rem;
    }
    .filter-row .filter-group {
        flex: 1 1 160px;
        min-width: 130px;
    }
    .filter-row .filter-group label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 0.25rem;
        letter-spacing: 0.3px;
    }
    .filter-row .filter-group .form-control,
    .filter-row .filter-group .form-select {
        width: 100%;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
        background: #f9fafc;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .filter-row .filter-group .form-control:focus,
    .filter-row .filter-group .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.15);
        outline: none;
        background: #fff;
    }
    .filter-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        align-items: center;
        margin-top: 0.25rem;
    }
    .filter-actions .btn {
        padding: 0.5rem 1.25rem;
        font-size: 0.85rem;
        border-radius: 8px;
    }
    .btn-filter {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
    }
    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102,126,234,0.4);
        color: white;
    }
    .btn-clear {
        background: #edf2f7;
        color: #4a5568;
        border: none;
    }
    .btn-clear:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
        color: #2d3748;
    }
    .filter-divider {
        width: 1px;
        height: 36px;
        background: #e2e8f0;
        align-self: center;
        display: none;
    }
    @media (min-width: 992px) {
        .filter-divider { display: block; }
        .filter-row .filter-group { flex: 0 1 auto; }
        .filter-actions { flex: 0 0 auto; }
    }
    @media (max-width: 768px) {
        .filter-row { gap: 0.75rem; }
        .filter-row .filter-group { flex: 1 1 100%; min-width: 0; }
        .filter-actions { width: 100%; justify-content: stretch; }
        .filter-actions .btn { flex: 1; justify-content: center; }
    }

    /* ===== REPORT CATEGORIES – ONLY PERSONAL ===== */
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.75rem;
        margin-top: 0.5rem;
    }
    .category-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem 1.25rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        border: 1px solid #edf2f7;
        transition: all 0.25s ease;
    }
    .category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.10);
        border-color: #cbd5e0;
    }
    .category-card .cat-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 1rem;
        padding-bottom: 0.6rem;
        border-bottom: 2px solid #f0f4f8;
    }
    .category-card .cat-header i {
        font-size: 1.4rem;
        color: #667eea;
        width: 2rem;
        text-align: center;
    }
    .category-card .cat-header h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2d3748;
        margin: 0;
        flex: 1;
    }
    .category-card .cat-header .cat-count {
        background: #edf2f7;
        color: #4a5568;
        padding: 0.15rem 0.6rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .report-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .report-list li {
        padding: 0.4rem 0;
        border-bottom: 1px solid #f7fafc;
    }
    .report-list li:last-child { border-bottom: none; }
    .report-list a {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #4a5568;
        text-decoration: none;
        padding: 0.3rem 0.4rem;
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    .report-list a:hover {
        background: #f7fafc;
        color: #667eea;
        transform: translateX(4px);
    }
    .report-list a .report-icon {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.95rem;
        font-weight: 500;
    }
    .report-list a .report-icon i {
        color: #a0aec0;
        width: 1.2rem;
        text-align: center;
        font-size: 0.9rem;
    }
    .report-list a .badge-group {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
    }
    .report-list a .badge {
        background: #e2e8f0;
        color: #4a5568;
        padding: 0.15rem 0.6rem;
        border-radius: 12px;
        font-size: 0.65rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .report-list a .badge.preview {
        background: #dbeafe;
        color: #2563eb;
    }
    .report-list a .badge.pdf {
        background: #fee2e2;
        color: #dc3545;
    }
    .report-list a .badge.print {
        background: #e0e7ff;
        color: #4f46e5;
    }
    .report-list a .badge:hover {
        transform: scale(1.05);
    }

    /* ===== QUICK STATS ===== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 1rem;
        margin-top: 2.5rem;
    }
    .stat-card {
        background: white;
        border-radius: 14px;
        padding: 1.2rem 0.8rem;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        border-left: 5px solid #667eea;
        transition: all 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .stat-card .number {
        font-size: 1.8rem;
        font-weight: 800;
    }
    .stat-card .label {
        font-size: 0.7rem;
        color: #718096;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 0.2rem;
        font-weight: 600;
    }
    .stat-card.blue { border-left-color: #667eea; }
    .stat-card.green { border-left-color: #28a745; }
    .stat-card.yellow { border-left-color: #d69e2e; }
    .stat-card.red { border-left-color: #dc3545; }
    .stat-card.blue .number { color: #667eea; }
    .stat-card.green .number { color: #28a745; }
    .stat-card.yellow .number { color: #d69e2e; }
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

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .reports-wrapper { padding: 1rem; }
        .page-header { flex-direction: column; align-items: flex-start; }
        .header-actions { width: 100%; }
        .header-actions .btn { flex: 1; justify-content: center; }
        .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
        .categories-grid { grid-template-columns: 1fr; }
        .category-card { padding: 1.25rem; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
    @media print {
        .header-actions, .btn-back-group, .filter-card { display: none !important; }
        .no-print { display: none !important; }
    }
</style>

<div class="reports-wrapper">

    {{-- HEADER --}}
    <div class="page-header">
        <h1>
            <i class="fas fa-chart-bar" style="color: #667eea;"></i>
            Reports Dashboard
            <span class="badge-count">{{ count($availableReports['user'] ?? []) }}</span>
        </h1>
        <div class="header-actions">
            <div class="btn-back-group">
                {{-- MAIN BUTTON NOW GOES TO HOME PAGE --}}
                <a href="{{ url('/') }}" class="btn btn-secondary" id="backButton">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
                <button class="btn-back-dropdown" id="backDropdownToggle" title="Go to specific page">
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-menu" id="backDropdownMenu">
                    {{-- Updated Dashboard link also points to home --}}
                    <a href="{{ url('/') }}"><i class="fas fa-tachometer-alt"></i> Home</a>
                    <a href="{{ route('reports.index') }}"><i class="fas fa-chart-bar"></i> Reports</a>
                    <div class="divider"></div>
                    <a href="{{ url()->previous() }}"><i class="fas fa-history"></i> Previous Page</a>
                    <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
                </div>
            </div>
            <button class="btn btn-refresh" id="refreshButton">
                <span class="icon-default"><i class="fas fa-sync"></i></span>
                <span class="spinner"><i class="fas fa-circle-notch"></i></span>
                Refresh
            </button>
        </div>
    </div>

    {{-- FILTER CARD --}}
    <div class="filter-card">
        <div class="filter-title">
            <i class="fas fa-sliders-h"></i> Filter Reports
        </div>
        <form action="{{ route('reports.index') }}" method="GET" id="reportFilterForm">
            <div class="filter-row">
                <!-- Month -->
                <div class="filter-group">
                    <label for="reportMonth"><i class="far fa-calendar-alt"></i> Month</label>
                    <input type="month" name="month" id="reportMonth" class="form-control"
                           value="{{ request('month', date('Y-m')) }}">
                </div>

                <!-- Preset -->
                <div class="filter-group">
                    <label><i class="fas fa-clock"></i> Preset</label>
                    <select name="preset" id="presetSelect" class="form-select">
                        <option value="">Custom</option>
                        <option value="this_month" {{ request('preset')=='this_month'?'selected':'' }}>This Month</option>
                        <option value="last_month" {{ request('preset')=='last_month'?'selected':'' }}>Last Month</option>
                        <option value="last_3_months" {{ request('preset')=='last_3_months'?'selected':'' }}>Last 3 Months</option>
                        <option value="year_to_date" {{ request('preset')=='year_to_date'?'selected':'' }}>Year to Date</option>
                    </select>
                </div>

                <div class="filter-divider"></div>

                <!-- From -->
                <div class="filter-group">
                    <label for="startDate"><i class="fas fa-calendar-day"></i> From</label>
                    <input type="date" name="from_date" id="startDate" class="form-control"
                           value="{{ request('from_date') }}">
                </div>

                <!-- To -->
                <div class="filter-group">
                    <label for="endDate"><i class="fas fa-calendar-day"></i> To</label>
                    <input type="date" name="to_date" id="endDate" class="form-control"
                           value="{{ request('to_date') }}">
                </div>

                <div class="filter-divider"></div>

                <!-- Department -->
                @if(isset($departments) && count($departments) > 1)
                <div class="filter-group">
                    <label for="departmentSelect"><i class="fas fa-building"></i> Department</label>
                    <select name="department" id="departmentSelect" class="form-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ request('department')==$dept ? 'selected' : '' }}>
                                {{ $dept }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @endif

                <!-- Actions -->
                <div class="filter-actions">
                    <button type="submit" class="btn btn-filter">
                        <i class="fas fa-filter"></i> Apply
                    </button>
                    <a href="{{ route('reports.index') }}" class="btn btn-clear">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- REPORT CATEGORIES – ONLY PERSONAL --}}
    <div class="categories-grid">
        @if(isset($availableReports['user']) && count($availableReports['user']))
            <div class="category-card">
                <div class="cat-header">
                    <i class="fas fa-user" style="color: #6c757d;"></i>
                    <h3>Personal Reports</h3>
                    <span class="cat-count">{{ count($availableReports['user']) }}</span>
                </div>
                <ul class="report-list">
                    @foreach($availableReports['user'] as $reportKey => $label)
                        @php
                            $queryParams = http_build_query([
                                'month'      => request('month'),
                                'from_date'  => request('from_date'),
                                'to_date'    => request('to_date'),
                                'preset'     => request('preset'),
                                'department' => request('department'),
                            ]);
                            $previewUrl = route('reports.preview', $reportKey) . '?' . $queryParams;
                            $pdfUrl     = route('reports.pdf', $reportKey) . '?' . $queryParams;
                            $printUrl   = route('reports.print', $reportKey) . '?' . $queryParams;
                        @endphp
                        <li>
                            <a href="{{ $previewUrl }}">
                                <span class="report-icon">
                                    <i class="fas fa-file-alt"></i> {{ $label }}
                                </span>
                                <span class="badge-group">
                                    <a href="{{ $previewUrl }}" class="badge preview">Preview</a>
                                    <a href="{{ $pdfUrl }}" class="badge pdf">PDF</a>
                                    <a href="{{ $printUrl }}" class="badge print">Print</a>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            <div style="grid-column:1/-1; text-align:center; padding:2rem; color:#999;">
                No personal reports available.
            </div>
        @endif
    </div>

    {{-- QUICK STATISTICS --}}
    @if(isset($statistics))
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="number">{{ $statistics['total_requests'] ?? 0 }}</div>
                <div class="label">📊 Total Requests</div>
            </div>
            <div class="stat-card green">
                <div class="number">{{ $statistics['approved_requests'] ?? 0 }}</div>
                <div class="label">✅ Approved</div>
            </div>
            <div class="stat-card yellow">
                <div class="number">{{ $statistics['pending_requests'] ?? 0 }}</div>
                <div class="label">⏳ Pending</div>
            </div>
            <div class="stat-card red">
                <div class="number">{{ $statistics['rejected_requests'] ?? 0 }}</div>
                <div class="label">❌ Rejected</div>
            </div>
        </div>
    @endif
</div>

{{-- TOAST --}}
<div class="toast-refresh" id="refreshToast">
    <i class="fas fa-check-circle"></i>
    <span>Page refreshed successfully!</span>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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

    // Preset logic
    const presetSelect = document.getElementById('presetSelect');
    const monthInput = document.getElementById('reportMonth');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');

    if (presetSelect) {
        presetSelect.addEventListener('change', function() {
            const val = this.value;
            const now = new Date();
            let start = null, end = null;
            switch(val) {
                case 'this_month':
                    start = new Date(now.getFullYear(), now.getMonth(), 1);
                    end = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                    break;
                case 'last_month':
                    start = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                    end = new Date(now.getFullYear(), now.getMonth(), 0);
                    break;
                case 'last_3_months':
                    start = new Date(now.getFullYear(), now.getMonth() - 3, 1);
                    end = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                    break;
                case 'year_to_date':
                    start = new Date(now.getFullYear(), 0, 1);
                    end = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                    break;
                default:
                    return;
            }
            const formatDate = (d) => d.getFullYear() + '-' + 
                String(d.getMonth() + 1).padStart(2, '0') + '-' + 
                String(d.getDate()).padStart(2, '0');
            startDate.value = formatDate(start);
            endDate.value = formatDate(end);
            monthInput.value = '';
        });
    }

    if (monthInput) {
        monthInput.addEventListener('change', function() {
            presetSelect.value = '';
            if (this.value) {
                startDate.value = '';
                endDate.value = '';
            }
        });
    }
});
</script>
@endsection