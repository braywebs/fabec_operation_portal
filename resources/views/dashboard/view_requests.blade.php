@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">📋 My Requests</h4>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Request Name</th>
                                <th>Username</th>
                                <th>Date</th>
                                <th>Department</th>
                                <th>Site</th>
                                <th>Service Category</th>
                                <th>Mode of Payment</th>
                                <th>Total Amount (TSh)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $index => $request)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $request->request_name }}</strong>
                                </td>
                                <td>
                                    <span class="badge badge-info">
                                        <i class="fas fa-user"></i> {{ $request->username }}
                                    </span>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-alt"></i> 
                                    {{ date('d-m-Y', strtotime($request->date)) }}
                                </td>
                                <td>
                                    <span class="badge badge-secondary">
                                        {{ $request->department_name }}
                                    </span>
                                </td>
                                <td>{{ $request->site }}</td>
                                <td>
                                    <span class="badge badge-primary">
                                        {{ $request->service_category }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-warning">
                                        {{ $request->mode_of_payment }}
                                    </span>
                                </td>
                                <td class="salary-badge">
                                    <strong>TSh {{ number_format($request->total_amount, 2) }}/=</strong>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'rejected' => 'danger',
                                            'completed' => 'info',
                                            'processing' => 'primary',
                                            'submitted' => 'secondary'
                                        ];
                                        $color = $statusColors[strtolower($request->status ?? 'pending')] ?? 'secondary';
                                    @endphp
                                    <span class="badge badge-{{ $color }} badge-pill">
                                        <i class="fas fa-circle"></i> {{ ucfirst($request->status ?? 'Pending') }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-light">
                                <td colspan="8" class="text-right">
                                    <strong>Total Requests:</strong>
                                </td>
                                <td colspan="2">
                                    <strong>{{ $requests->count() }}</strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Pagination (if using paginate instead of get) -->
                @if(method_exists($requests, 'links'))
                    <div class="d-flex justify-content-center mt-3">
                        {{ $requests->links() }}
                    </div>
                @endif
            @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle fa-2x mb-2"></i>
                    <h5>No Requests Found</h5>
                    <p>You haven't created any requests yet.</p>
                    <a href="{{ url('/create-request') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Create New Request
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .container-fluid {
        max-width: 1400px;
        margin-top: 30px;
        margin-bottom: 30px;
    }
    
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    
    .card-header {
        background: linear-gradient(135deg, #007acc, #0056b3);
        border-bottom: none;
        padding: 15px 20px;
    }
    
    .card-header h4 {
        font-weight: 600;
    }
    
    .table-responsive {
        overflow-x: auto;
        border-radius: 8px;
    }
    
    .table {
        margin-bottom: 0;
        min-width: 1000px;
    }
    
    .table thead th {
        background-color: #007acc;
        color: white;
        font-weight: 600;
        border-bottom: none;
        padding: 12px 15px;
        white-space: nowrap;
    }
    
    .table tbody td {
        vertical-align: middle;
        padding: 12px 15px;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f0f8ff;
        transition: all 0.3s ease;
        transform: scale(1.01);
    }
    
    .salary-badge {
        font-weight: 700;
        color: #28a745;
        font-size: 1rem;
    }
    
    .badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }
    
    .badge-pill {
        border-radius: 20px;
    }
    
    .badge-warning {
        background-color: #ffc107;
        color: #333;
    }
    
    .badge-success {
        background-color: #28a745;
        color: white;
    }
    
    .badge-danger {
        background-color: #dc3545;
        color: white;
    }
    
    .badge-info {
        background-color: #17a2b8;
        color: white;
    }
    
    .badge-primary {
        background-color: #007bff;
        color: white;
    }
    
    .badge-secondary {
        background-color: #6c757d;
        color: white;
    }
    
    tfoot tr {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #d1ecf1, #bee5eb);
        border: none;
        border-radius: 10px;
        padding: 40px;
    }
    
    @media (max-width: 768px) {
        .container-fluid {
            margin: 10px;
            padding: 0;
        }
        
        .card-body {
            padding: 10px;
        }
        
        .table thead th,
        .table tbody td {
            padding: 8px 10px;
            font-size: 13px;
        }
        
        .badge {
            font-size: 11px;
            padding: 4px 8px;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    // Add any custom JavaScript if needed
    $(document).ready(function() {
        // You can add DataTables initialization here if needed
        // $('.table').DataTable();
    });
</script>
@endsection