<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $reportTitle ?? 'Requests' }} Report</title>
    <style>
        /* ---------- RESET & BASE ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            font-size: 12px;
            padding: 20px 25px;
            background: #fff;
            color: #1a202c;
            line-height: 1.5;
        }

        /* ---------- HEADER ---------- */
        .header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 3px solid #667eea;
            background: linear-gradient(to right, #f8faff, #ffffff);
            padding: 12px 16px;
            border-radius: 8px 8px 0 0;
        }
        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header-left h1 {
            font-size: 22px;
            font-weight: 800;
            color: #1a202c;
            margin: 0;
        }
        .header-left .badge-dept {
            background: #e2e8f0;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            color: #2d3748;
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .header-right .meta {
            font-size: 11px;
            color: #4a5568;
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .header-right .meta .filter-badge {
            background: #ebf4ff;
            color: #667eea;
            padding: 2px 10px;
            border-radius: 12px;
            font-weight: 600;
        }
        .btn-group {
            display: flex;
            gap: 8px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border: none;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s, transform 0.1s;
        }
        .btn-back {
            background: #6c757d;
            color: #fff;
            box-shadow: 0 3px 8px rgba(108,117,125,0.3);
        }
        .btn-back:hover { background: #5a6268; }
        .btn-print {
            background: #667eea;
            color: #fff;
            box-shadow: 0 3px 8px rgba(102,126,234,0.35);
        }
        .btn-print:hover { background: #5a6fd6; }
        .btn svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
            flex-shrink: 0;
        }

        /* ---------- SUMMARY CARDS ---------- */
        .summary-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .summary-grid td {
            border: 1px solid #e2e8f0;
            padding: 10px 6px;
            text-align: center;
            width: 16.66%;
            background: #f9fafc;
            transition: background 0.2s;
        }
        .summary-grid td:hover {
            background: #f1f4f9;
        }
        .summary-grid .icon {
            display: block;
            font-size: 18px;
            margin-bottom: 2px;
        }
        .summary-grid .number {
            font-size: 22px;
            font-weight: 800;
            display: block;
            line-height: 1.2;
        }
        .summary-grid .label {
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #4a5568;
        }
        .summary-grid .sub-label {
            font-size: 9px;
            color: #718096;
        }
        .summary-grid .card-total .number { color: #667eea; }
        .summary-grid .card-approved .number { color: #28a745; }
        .summary-grid .card-ceo .number { color: #9f7aea; }
        .summary-grid .card-processed .number { color: #4299e1; }
        .summary-grid .card-pending .number { color: #d69e2e; }
        .summary-grid .card-rejected .number { color: #e53e3e; }

        /* ---------- DATA TABLE ---------- */
        .table-container {
            width: 100%;
            margin-top: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        th {
            background: #667eea;
            color: #fff;
            font-weight: 700;
            padding: 10px 12px;
            text-align: left;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }
        td {
            padding: 8px 12px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tr:nth-child(even) td { background: #f8fafc; }
        tr:hover td { background: #eef2f9; }

        /* Status badges */
        .status-badge {
            display: inline-block;
            padding: 2px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
            letter-spacing: 0.3px;
        }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .status-processed { background: #dbeafe; color: #1e40af; }
        .status-ceo_approved { background: #e0e7ff; color: #3730a3; }

        /* Amount formatting */
        .amount {
            font-weight: 700;
            color: #1a202c;
        }

        /* ---------- FOOTER ---------- */
        .footer {
            text-align: center;
            font-size: 10px;
            color: #718096;
            margin-top: 25px;
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
        }

        /* ---------- PRINT OPTIMISATION ---------- */
        @page {
            margin: 20px 20px 25px 20px;
        }
        table { page-break-inside: auto; }
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        thead { display: table-header-group; }
        tfoot { display: table-footer-group; }

        /* Keep background colours in print */
        .status-badge, th, .summary-grid td {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Hide buttons on print */
        @media print {
            body { padding: 0; }
            .btn-group, .btn-back, .btn-print {
                display: none !important;
            }
            .header {
                border-bottom-width: 2px;
                padding: 8px 0;
                background: none;
            }
            .summary-grid td {
                padding: 6px 4px;
            }
            .summary-grid .number {
                font-size: 18px;
            }
            .table-container {
                border: 1px solid #ccc;
            }
            th {
                background: #4a5568 !important;
                color: #fff !important;
            }
            tr:nth-child(even) td {
                background: #f7fafc !important;
            }
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 700px) {
            .header {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }
            .header-left {
                justify-content: center;
                flex-wrap: wrap;
            }
            .header-left h1 {
                font-size: 18px;
            }
            .header-right {
                justify-content: center;
                flex-wrap: wrap;
            }
            .header-right .meta {
                justify-content: center;
                font-size: 10px;
                gap: 8px;
            }
            .btn-group {
                justify-content: center;
            }
            .summary-grid td {
                padding: 6px 2px;
            }
            .summary-grid .number {
                font-size: 16px;
            }
            .summary-grid .icon {
                font-size: 14px;
            }
            table {
                font-size: 10px;
            }
            th, td {
                padding: 6px 8px;
            }
        }
        @media (max-width: 480px) {
            .summary-grid td {
                width: 33.33% !important;
                display: inline-block;
                border: 1px solid #e2e8f0;
                margin-bottom: -1px;
                padding: 8px 4px;
            }
            .summary-grid tr {
                display: flex;
                flex-wrap: wrap;
            }
            .summary-grid {
                display: block;
            }
        }
    </style>
</head>
<body>

    <!-- ===== HEADER ===== -->
    <div class="header">
        <div class="header-left">
            <h1>{{ $reportTitle ?? 'Requests' }} Report</h1>
            @if(isset($displayDepartment) && $displayDepartment)
                <span class="badge-dept">📁 {{ $displayDepartment }}</span>
            @endif
        </div>
        <div class="header-right">
            <div class="meta">
                <span>📅 {{ now()->format('d-m-Y H:i') }}</span>
                <span>👤 {{ Auth::user()->username ?? 'User' }}</span>
                @if(request()->hasAny(['status','from_date','to_date','min_amount','max_amount','requester_name']))
                    <span class="filter-badge">🔍 Filtered</span>
                @endif
            </div>
            <div class="btn-group">
                <a href="{{ route('reports.index') }}" class="btn btn-back">
                    <svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
                    Back
                </a>
                <button class="btn btn-print" onclick="window.print()">
                    <svg viewBox="0 0 24 24"><path d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v4h12V3z"/></svg>
                    Print
                </button>
            </div>
        </div>
    </div>

    <!-- ===== COUNT SUMMARY ===== -->
    <table class="summary-grid">
        <tr>
            <td class="card-total"><span class="icon">📊</span><span class="number">{{ $total_requests ?? 0 }}</span><span class="label">Total</span></td>
            <td class="card-approved"><span class="icon">✅</span><span class="number">{{ $approved_requests ?? 0 }}</span><span class="label">Approved</span></td>
            <td class="card-ceo"><span class="icon">👑</span><span class="number">{{ $ceo_approved_requests ?? 0 }}</span><span class="label">CEO Approved</span></td>
            <td class="card-processed"><span class="icon">⚙️</span><span class="number">{{ $processed_requests ?? 0 }}</span><span class="label">Processed</span></td>
            <td class="card-pending"><span class="icon">⏳</span><span class="number">{{ $pending_requests ?? 0 }}</span><span class="label">Pending</span></td>
            <td class="card-rejected"><span class="icon">❌</span><span class="number">{{ $rejected_requests ?? 0 }}</span><span class="label">Rejected</span></td>
        </tr>
    </table>

    <!-- ===== AMOUNT SUMMARY ===== -->
    <table class="summary-grid">
        <tr>
            <td class="card-total"><span class="icon">💰</span><span class="number">TSh {{ number_format($total_amount_all ?? 0, 0) }}</span><span class="label">All Amount</span></td>
            <td class="card-approved"><span class="icon">💰</span><span class="number">TSh {{ number_format($total_amount_approved ?? 0, 0) }}</span><span class="label">Approved</span></td>
            <td class="card-ceo"><span class="icon">💰</span><span class="number">TSh {{ number_format($total_amount_ceo_approved ?? 0, 0) }}</span><span class="label">CEO Approved</span></td>
            <td class="card-processed"><span class="icon">💰</span><span class="number">TSh {{ number_format($total_amount_processed ?? 0, 0) }}</span><span class="label">Processed</span></td>
            <td class="card-pending"><span class="icon">💰</span><span class="number">TSh {{ number_format($total_amount_pending ?? 0, 0) }}</span><span class="label">Pending</span></td>
            <td class="card-rejected"><span class="icon">💰</span><span class="number">TSh {{ number_format($total_amount_rejected ?? 0, 0) }}</span><span class="label">Rejected</span></td>
        </tr>
    </table>

    <!-- ===== DATA TABLE ===== -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width:10%;"># ID</th>
                    <th style="width:22%;">Requester</th>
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
                    <td colspan="6" style="text-align:center; padding:30px 0; color:#999;">
                        No requests match the current filters.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ===== FOOTER ===== -->
    <div class="footer">
        Generated from the {{ $reportTitle ?? 'Requests' }} module &bull; Page {PAGE_NUM} of {PAGE_COUNT}
    </div>

</body>
</html>