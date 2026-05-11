@extends('layouts.admin')

@section('content')

<style>
    /* Professional Office Color Scheme */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        --danger-gradient: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        --warning-gradient: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        --info-gradient: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
        --shadow-md: 0 4px 12px rgba(0,0,0,0.12);
        --shadow-lg: 0 8px 24px rgba(0,0,0,0.15);
        --shadow-hover: 0 12px 28px rgba(0,0,0,0.18);
    }

    .container {
        max-width: 1300px;
        margin: 2rem auto;
        padding: 2rem;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: var(--shadow-lg);
        position: relative;
        overflow: hidden;
    }

    .container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
    }

    /* Header Styles */
    .header-section {
        text-align: left;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e9ecef;
    }

    h1 {
        color: #2c3e50;
        font-size: 1.75rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
        letter-spacing: -0.3px;
    }

    .subtitle {
        color: #6c757d;
        font-size: 0.875rem;
        margin-top: 0;
    }

    h3 {
        color: #2c3e50;
        margin-bottom: 0;
        font-size: 1.1rem;
        font-weight: 600;
        display: inline-block;
    }

    /* Button Styles */
    .btn {
        padding: 0.5rem 1.25rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 500;
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: var(--shadow-sm);
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: var(--shadow-md);
    }

    .btn:active {
        transform: translateY(0);
    }

    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #218838 0%, #1aa179 100%);
    }

    .btn-delete {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        padding: 0.35rem 1rem;
        font-size: 0.8rem;
    }

    .btn-delete:hover:not(:disabled) {
        background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
    }

    .btn-delete:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .btn-add-role {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .btn-add-role:hover {
        background: linear-gradient(135deg, #5a67d8 0%, #6b3fa0 100%);
    }

    .button-group {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
    }

    /* Card Style for Table Container */
    .table-container {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e9ecef;
        box-shadow: var(--shadow-sm);
        transition: all 0.2s ease;
    }

    .table-container:hover {
        box-shadow: var(--shadow-md);
    }

    /* Modern Table Styles */
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    th {
        background: #f8f9fa;
        color: #2c3e50;
        padding: 1rem;
        text-align: center;
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.3px;
        border-bottom: 2px solid #e9ecef;
    }

    td {
        padding: 0.875rem;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
        background: white;
        transition: background 0.2s ease;
    }

    tr:hover td {
        background: #fafbfc;
    }

    tr:last-child td {
        border-bottom: none;
    }

    /* Column Specific Styles */
    td:first-child, th:first-child {
        text-align: center;
        width: 80px;
    }

    td:nth-child(2), th:nth-child(2) {
        text-align: left;
    }

    td:nth-child(3), th:nth-child(3) {
        text-align: left;
    }

    td:nth-child(4), th:nth-child(4) {
        text-align: center;
        width: 110px;
    }

    td:nth-child(5), th:nth-child(5) {
        text-align: center;
        width: 130px;
    }

    td:last-child, th:last-child {
        text-align: center;
        width: 100px;
    }

    /* Role Badge - Professional */
    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.3rem 1rem;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        letter-spacing: 0.3px;
    }

    /* User Count Badge */
    .user-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
        background: #f8f9fa;
        color: #2c3e50;
        border: 1px solid #e9ecef;
    }

    .user-count.has-users {
        background: #dc3545;
        color: white;
        border: none;
    }

    /* Description Cell */
    .description-cell {
        max-width: 280px;
        word-wrap: break-word;
        text-align: left;
        color: #6c757d;
        font-size: 0.85rem;
        line-height: 1.4;
    }

    /* Alert Messages - Professional */
    .alert {
        padding: 0.875rem 1rem;
        border-radius: 6px;
        margin-bottom: 1.25rem;
        animation: slideDown 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.875rem;
        border-left: 3px solid;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left-color: #28a745;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border-left-color: #dc3545;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem;
        background: #fafbfc;
    }

    .empty-state p {
        color: #6c757d;
        font-size: 0.9rem;
        margin: 0.5rem 0;
    }

    /* Footer Stats */
    .table-footer {
        padding: 0.75rem 1.25rem;
        background: #f8f9fa;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.8rem;
        color: #6c757d;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* ID Style */
    .id-badge {
        font-weight: 600;
        color: #667eea;
        font-family: monospace;
    }

    /* Date Style */
    .date-main {
        font-weight: 500;
        color: #2c3e50;
    }

    .date-small {
        font-size: 0.7rem;
        color: #adb5bd;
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
            padding: 0.6rem;
            font-size: 0.8rem;
        }
        
        .btn {
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
        }
        
        .role-badge, .user-count {
            padding: 0.2rem 0.6rem;
            font-size: 0.7rem;
        }
        
        .table-footer {
            flex-direction: column;
            gap: 8px;
            text-align: center;
        }
    }

    /* Print Styles */
    @media print {
        .btn, .button-group, .alert {
            display: none;
        }
        
        .container {
            box-shadow: none;
            margin: 0;
            padding: 0;
        }
    }
</style>

<div class="container">
    <div class="header-section">
        <h1>
            Manage Roles
        </h1>
        <div class="subtitle">Role Management · Access Control · Permissions</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <span>✓</span> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <span>✗</span> {{ session('error') }}
        </div>
    @endif

    <!-- Button Group -->
    <div class="button-group">
        <a href="{{ route('roles.create') }}" class="btn btn-add-role">
            + Add New Role
        </a>
        <a href="{{ url('/users') }}" class="btn btn-success">
            ← Back to Users
        </a>
    </div>

    <!-- Roles Table -->
    <div class="table-container">
        <div style="padding: 1rem 1.25rem; background: white; border-bottom: 1px solid #e9ecef;">
            <h3>All Roles</h3>
        </div>
        
        @if(isset($roles) && $roles->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Role Name</th>
                        <th>Description</th>
                        <th>Users</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                        <tr>
                            <!-- ID Column -->
                            <td>
                                <span class="id-badge">#{{ $role->role_id }}</span>
                            </td>
                            
                            <!-- Role Name Column -->
                            <td>
                                <span class="role-badge">
                                    {{ $role->role_name }}
                                </span>
                            </td>
                            
                            <!-- Description Column -->
                            <td class="description-cell">
                                {{ $role->description ?: '—' }}
                            </td>
                            
                            <!-- Users Count Column -->
                            <td>
                                @php
                                    $userCount = $role->users_count ?? $role->users->count();
                                @endphp
                                <span class="user-count {{ $userCount > 0 ? 'has-users' : '' }}">
                                    {{ $userCount }}
                                </span>
                            </td>
                            
                            <!-- Created At Column -->
                            <td>
                                <div class="date-main">{{ $role->created_at ? $role->created_at->format('M d, Y') : 'N/A' }}</div>
                                <div class="date-small">{{ $role->created_at ? $role->created_at->format('h:i A') : '' }}</div>
                            </td>
                            
                            <!-- Actions Column -->
                            <td>
                                <form method="POST" 
                                      action="{{ route('roles.destroy', $role->role_id) }}" 
                                      onsubmit="return confirm('Delete role \"{{ $role->role_name }}\"? This action cannot be undone.')" 
                                      style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-delete" 
                                            {{ $userCount > 0 ? 'disabled' : '' }}
                                            title="{{ $userCount > 0 ? 'Cannot delete: Role has ' . $userCount . ' assigned user(s)' : 'Delete this role' }}">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Table Footer with Summary -->
            <div class="table-footer">
                <div class="stat-item">
                    📊 Total: {{ $roles->count() }} role(s)
                </div>
                <div class="stat-item">
                    👥 Active: {{ $roles->where('users_count', '>', 0)->count() }} role(s) with users
                </div>
                <div class="stat-item">
                    🕒 Updated: {{ now()->format('M d, Y h:i A') }}
                </div>
            </div>
        @else
            <div class="empty-state">
                <p><strong>No roles found</strong></p>
                <p>Click "Add New Role" to create your first role</p>
                <p style="margin-top: 1rem;">
                    <a href="{{ route('roles.create') }}" class="btn btn-add-role">
                        + Create Role
                    </a>
                </p>
            </div>
        @endif
    </div>
</div>

@endsection