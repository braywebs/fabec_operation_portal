@extends('layouts.admin')

@section('content')
<title>Manage Cash Requests - FABEC Admin</title>

<style>
    .container {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h1 {
        text-align: center;
        margin-bottom: 2rem;
        color: #007acc;
    }

    .alert {
        padding: 1rem;
        border-radius: 4px;
        margin-bottom: 1rem;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .btn {
        padding: 0.5rem 1rem;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-block;
    }

    .btn-view {
        background: #17a2b8;
        color: white;
    }

    .btn-view:hover {
        background: #138496;
    }

    .btn-edit {
        background: #ffc107;
        color: #000;
    }

    .btn-edit:hover {
        background: #e0a800;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
    }

    .btn-delete:hover {
        background: #c82333;
    }

    .btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.8rem;
    }

    .status-badge {
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: bold;
        display: inline-block;
    }

    .status-pending {
        background: #ffc107;
        color: #000;
    }

    .status-approved {
        background: #28a745;
        color: #fff;
    }

    .status-rejected {
        background: #dc3545;
        color: #fff;
    }

    .status-processing {
        background: #17a2b8;
        color: #fff;
    }

    .status-cancelled {
        background: #6c757d;
        color: #fff;
    }

    .table-container {
        margin-top: 1.5rem;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
        min-width: 800px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 0.75rem;
        text-align: left;
        vertical-align: top;
    }

    th {
        background: #007acc;
        color: white;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background: #f9f9f9;
    }

    tr:hover {
        background: #f1f1f1;
    }

    .attachment-link {
        color: #007acc;
        text-decoration: none;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .search-box {
        margin-bottom: 1.5rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .search-box input,
    .search-box select {
        padding: 0.5rem;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 0.9rem;
    }

    .search-box input {
        flex: 2;
    }

    .search-box select {
        flex: 1;
    }

    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 8px;
        text-align: center;
        border: 1px solid #dee2e6;
    }

    .stat-number {
        font-size: 1.8rem;
        font-weight: bold;
        color: #007acc;
    }

    .stat-label {
        color: #6c757d;
        margin-top: 0.5rem;
    }
</style>

<div class="container">
    <h1>Manage Cash Requests</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-number">{{ $statistics['total'] ?? 0 }}</div>
            <div class="stat-label">Total Requests</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $statistics['pending'] ?? 0 }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $statistics['approved'] ?? 0 }}</div>
            <div class="stat-label">Approved</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $statistics['rejected'] ?? 0 }}</div>
            <div class="stat-label">Rejected</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ number_format($statistics['total_amount'] ?? 0, 2) }}</div>
            <div class="stat-label">Total Amount (TZS)</div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search by name, ID, department, site...">
        <select id="statusFilter">
            <option value="">All Status</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
            <option value="processing">Processing</option>
            <option value="cancelled">Cancelled</option>
        </select>
    </div>

    <div class="table-container">
        <table id="requestsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Request Name</th>
                    <th>Date</th>
                    <th>Department</th>
                    <th>Site</th>
                    <th>Service Category</th>
                    <th>Payment Mode</th>
                    <th>Bank Name</th>
                    <th>Phone Provider</th>
                    <th>Phone No</th>
                    <th>Description</th>
                    <th>Total (TZS)</th>
                    <th>Words Amount</th>
                    <th>Attachment 1</th>
                    <th>Attachment 2</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $request)
                <tr>
                    <td>{{ $request->request_id ?? $request->id }}</td>
                    <td>{{ $request->request_name }}</td>
                    <td>{{ isset($request->date) ? date('d-m-Y', strtotime($request->date)) : 'N/A' }}</td>
                    <td>{{ $request->department_name ?? 'N/A' }}</td>
                    <td>{{ $request->site ?? 'N/A' }}</td>
                    <td>{{ $request->service_category ?? 'N/A' }}</td>
                    <td>{{ $request->mode_of_payment ?? 'N/A' }}</td>
                    <td>{{ $request->bank_name ?? 'N/A' }}</td>
                    <td>{{ $request->phone_provider ?? 'N/A' }}</td>
                    <td>{{ $request->phone_no ?? 'N/A' }}</td>
                    <td style="white-space: normal; max-width: 200px;">{{ Str::limit($request->description ?? '', 80) }}</td>
                    <td>{{ number_format($request->total_amount ?? 0, 2) }}</td>
                    <td>{{ $request->words_amount ?? 'N/A' }}</td>
                    <td>
                        @if(!empty($request->uploadfile1))
                            <a href="{{ Storage::url($request->uploadfile1) }}" target="_blank" class="attachment-link">View File</a>
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if(!empty($request->uploadfile2))
                            <a href="{{ Storage::url($request->uploadfile2) }}" target="_blank" class="attachment-link">View File</a>
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        <span class="status-badge status-{{ strtolower($request->status ?? 'pending') }}">
                            {{ ucfirst($request->status ?? 'Pending') }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            {{-- Using simple URLs - NO route parameter issues --}}
                            <a href="{{ url('/admin/requests/' . $request->id) }}" class="btn btn-view btn-sm">View</a>
                            
                            @if(in_array(auth()->user()->role->role_name, ['Admin', 'admin']))
                                <a href="{{ url('/admin/requests/' . $request->id . '/edit') }}" class="btn btn-edit btn-sm">Edit</a>
                                <form action="{{ url('/admin/requests/' . $request->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure you want to delete this request?')">Delete</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="17" style="text-align: center; padding: 2rem;">
                        <strong>No requests found</strong><br>
                        <small>There are no cash requests in the system yet.</small>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($requests) && method_exists($requests, 'links'))
        <div style="margin-top: 1.5rem; display: flex; justify-content: center;">
            {{ $requests->links() }}
        </div>
    @endif
</div>

<script>
    function filterTable() {
        const searchValue = document.getElementById('searchInput').value.toLowerCase();
        const statusValue = document.getElementById('statusFilter').value.toLowerCase();
        const table = document.getElementById('requestsTable');
        const rows = table.getElementsByTagName('tr');
        
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const text = row.textContent.toLowerCase();
            const statusCell = row.cells[15]; // Status column index
            const rowStatus = statusCell ? statusCell.textContent.toLowerCase() : '';
            
            const matchesSearch = text.includes(searchValue);
            const matchesStatus = statusValue === '' || rowStatus.includes(statusValue);
            
            row.style.display = matchesSearch && matchesStatus ? '' : 'none';
        }
    }
    
    document.getElementById('searchInput').addEventListener('keyup', filterTable);
    document.getElementById('statusFilter').addEventListener('change', filterTable);
</script>
@endsection