@extends('layouts.admin')

@section('content')

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Employees - FABEC Admin</title>

<style>
    /* Container Styles */
    .container {
        max-width: 1400px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    /* Header */
    h1 {
        text-align: center;
        margin-bottom: 2rem;
        color: #007acc;
        font-size: 1.8rem;
    }

    /* Add Button */
    .btn-add {
        display: inline-block;
        margin-bottom: 1.5rem;
        padding: 0.6rem 1.2rem;
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: white;
        text-decoration: none;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.95rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-add:hover {
        background: linear-gradient(135deg, #1e7e34, #155724);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    /* Table Container (Responsive) */
    .table-container {
        margin-top: 1.5rem;
        overflow-x: auto;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
    }

    /* Table Styles */
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
        min-width: 800px;
    }

    th {
        background: #007acc;
        color: white;
        padding: 0.9rem 0.75rem;
        text-align: left;
        font-weight: 600;
        white-space: nowrap;
    }

    td {
        border-bottom: 1px solid #e0e0e0;
        padding: 0.75rem;
        vertical-align: middle;
    }

    tr:hover {
        background: #f5f5f5;
        transition: background 0.2s ease;
    }

    /* Action Buttons */
    .btn-update {
        display: inline-block;
        padding: 0.35rem 0.8rem;
        background: #ffc107;
        color: #333;
        text-decoration: none;
        border-radius: 4px;
        font-size: 0.8rem;
        margin-right: 0.3rem;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .btn-update:hover {
        background: #e0a800;
        transform: translateY(-1px);
    }

    .btn-delete {
        display: inline-block;
        padding: 0.35rem 0.8rem;
        background: #dc3545;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        font-size: 0.8rem;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-delete:hover {
        background: #c82333;
        transform: translateY(-1px);
    }

    /* Alert Messages */
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 0.9rem;
        border-radius: 6px;
        margin-bottom: 1.5rem;
        border-left: 4px solid #28a745;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 0.9rem;
        border-radius: 6px;
        margin-bottom: 1.5rem;
        border-left: 4px solid #dc3545;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #666;
        font-size: 1rem;
    }

    /* Badge for Salary */
    .salary-badge {
        font-weight: 600;
        color: #28a745;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            padding: 1rem;
            margin: 1rem;
        }
        
        h1 {
            font-size: 1.5rem;
        }
        
        th, td {
            padding: 0.5rem;
            font-size: 0.8rem;
        }
        
        .btn-update, .btn-delete {
            padding: 0.25rem 0.6rem;
            font-size: 0.75rem;
        }
    }
</style>

<div class="container">
    <h1>📋 Manage Employees</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert-error">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    {{-- Add Employee Button --}}
    <a href="{{ url('/add_employee') }}" class="btn-add">
        ➕ Add New Employee
    </a>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Salary</th>
                    <th>Date of Birth</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $employee->fullname }}</strong></td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->phone ?? 'N/A' }}</td>
                    <td>
                        @if($employee->gender == 'Male')
                            👨 Male
                        @elseif($employee->gender == 'Female')
                            👩 Female
                        @else
                            {{ $employee->gender ?? 'N/A' }}
                        @endif
                    </td>
                    <td>{{ $employee->department_name ?? $employee->department ?? 'N/A' }}</td>
                    <td>{{ $employee->position }}</td>
                    <td class="salary-badge">TSh {{ number_format($employee->salary, 2) }}/=</td>
                    <td>{{ $employee->dob ? date('d M Y', strtotime($employee->dob)) : 'N/A' }}</td>
                    <td style="white-space: nowrap;">
                        <a href="{{ url('/update_employee/' . $employee->employee_id) }}" class="btn-update">
                            ✏️ Edit
                        </a>
                        <form action="{{ url('/delete_employee/' . $employee->employee_id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete {{ $employee->fullname }}?')">
                                🗑️ Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="empty-state">
                        📭 No employees found. Click "Add New Employee" to get started.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if(method_exists($employees, 'links'))
        <div style="margin-top: 1.5rem;">
            {{ $employees->links() }}
        </div>
    @endif
</div>

@endsection