@extends('layouts.admin')

@section('content')

<style>
    .container {
        max-width: 1200px;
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

    /* Header toolbar: button left, total right */
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    /* Base button style */
    .btn {
        padding: 0.5rem 1rem;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        color: white;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s ease;
    }

    /* Add button */
    .btn-success {
        background: #2ecc71;
    }

    .btn-success:hover {
        background: #27ae60;
        transform: scale(1.05);
    }

    /* Update button */
    .btn-update {
        background: #3498db;
    }

    .btn-update:hover {
        background: #2980b9;
        transform: scale(1.05);
    }

    /* Delete button */
    .btn-delete {
        background: #e74c3c;
    }

    .btn-delete:hover {
        background: #c0392b;
        transform: scale(1.05);
    }

    /* View button */
    .btn-view {
        background: #9b59b6;
    }

    .btn-view:hover {
        background: #8e44ad;
        transform: scale(1.05);
    }

    /* Total users badge */
    .total-badge {
        background: #f0f2f5;
        color: #007acc;
        padding: 0.5rem 1.2rem;
        border-radius: 40px;
        font-weight: bold;
        font-size: 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #dee2e6;
    }
    .total-badge span {
        font-size: 1.3rem;
        margin-right: 0.3rem;
        color: #2c3e50;
    }

    .table-container {
        margin-top: 1.5rem;
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
        min-width: 800px;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 0.75rem;
        text-align: left;
        white-space: nowrap;
    }

    th {
        background: #007acc;
        color: white;
        text-align: center;
    }

    tr:nth-child(even) {
        background: #f9f9f9;
    }

    .profile-pic {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #007acc;
    }

    .no-profile-pic {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e0e0e0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        border: 2px solid #007acc;
    }

    .badge-status {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: bold;
    }

    .status-active {
        background: #d4edda;
        color: #155724;
    }

    .status-inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .status-suspended {
        background: #fff3cd;
        color: #856404;
    }

    @media (max-width: 768px) {
        .container {
            padding: 1rem;
        }
        .toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        .total-badge {
            text-align: center;
        }
        table {
            font-size: 0.85rem;
        }

        th,
        td {
            padding: 0.5rem;
        }
    }
</style>

<div class="container">
    <h1>Manage Users</h1>

    <!-- Toolbar: "All Users" button + Total users displayed opposite -->
    <div class="toolbar">
        <a href="/add_user" class="btn btn-success">+ Add New User</a>

        <div class="total-badge">
            👥 Total Users: <span>{{ $users->total() ?? 0 }}</span>
        </div>
    </div>

    <div class="table-container">
        @if(isset($users) && $users->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Profile</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th colspan="3">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->user_id }}</td>
                            <td>
                                @if($user->profile_picture)
                                    <img src="{{ Storage::url($user->profile_picture) }}" 
                                         alt="Profile" 
                                         class="profile-pic">
                                @else
                                    <div class="no-profile-pic">
                                        👤
                                    </div>
                                @endif
                            </td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role)
                                    {{ $user->role->role_name }}
                                @else
                                    <span style="color: #e74c3c;">No Role Assigned</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-status 
                                    @if($user->status == 'Active') status-active
                                    @elseif($user->status == 'Inactive') status-inactive
                                    @else status-suspended
                                    @endif">
                                    {{ $user->status }}
                                </span>
                            </td>
                            <td>
                                <a href="/update_user/{{ $user->user_id }}" class="btn btn-update">
                                    Update
                                </a>
                            </td>
                            <td>
                                <form method="POST" action="/delete_user/{{ $user->user_id }}" 
                                    onsubmit="return confirm('Are you sure you want to delete this user?')" 
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 1rem;">
                {{ $users->links() }}
            </div>
        @else
            <p style="text-align:center;">No users found in the database.</p>
        @endif
    </div>
</div>

@endsection