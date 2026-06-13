@extends('layouts.app')

@section('content')
<style>
    /* Profile Page Specific Styles */
    .profile-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 2rem;
    }

    /* Profile Sidebar Card */
    .profile-sidebar {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        position: relative;
        height: fit-content;
    }

    .profile-avatar {
        position: relative;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .profile-avatar img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease;
    }

    .profile-avatar:hover img {
        transform: scale(1.02);
    }

    .avatar-upload {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid white;
    }

    .avatar-upload:hover {
        transform: scale(1.1);
    }

    .avatar-upload input {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .avatar-upload i {
        color: white;
        font-size: 1.2rem;
    }

    .profile-name {
        font-size: 1.5rem;
        font-weight: bold;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 1rem 0 0.5rem;
    }

    .profile-role {
        display: inline-block;
        padding: 5px 15px;
        background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
        border-radius: 50px;
        font-size: 0.85rem;
        color: #667eea;
        margin-bottom: 1rem;
    }

    .profile-status {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 1rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    .status-active {
        background: #d4edda;
        color: #155724;
    }

    .status-inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .profile-info-item {
        text-align: left;
        padding: 0.75rem 0;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .profile-info-item i {
        width: 30px;
        color: #667eea;
        font-size: 1.1rem;
    }

    .profile-info-label {
        font-weight: 600;
        color: #4a5568;
        width: 100px;
    }

    .profile-info-value {
        color: #2d3748;
        flex: 1;
    }

    /* Main Content Cards */
    .profile-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .card-title {
        font-size: 1.3rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #4a5568;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .btn {
        padding: 12px 28px;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-warning {
        background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
        color: white;
    }

    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(246, 173, 85, 0.4);
    }

    .alert {
        padding: 1rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        animation: slideDown 0.3s ease-out;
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

    .info-row {
        display: flex;
        padding: 0.75rem 0;
        border-bottom: 1px solid #eef2f7;
    }

    .info-label {
        width: 140px;
        font-weight: 600;
        color: #4a5568;
    }

    .info-value {
        flex: 1;
        color: #2d3748;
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

    @media (max-width: 768px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }
        
        .profile-container {
            padding: 0 1rem;
        }
        
        .profile-card {
            padding: 1.5rem;
        }
        
        .info-label {
            width: 100px;
        }
    }
</style>

<div class="profile-container">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profile-grid">
        <!-- Left Sidebar - Profile Information -->
        <div class="profile-sidebar">
            <div class="profile-avatar">
                <img src="{{ $user->profile_picture ? asset('storage/profile_pictures/' . $user->profile_picture) : asset('images/default-avatar.png') }}" 
                     alt="Profile Picture" id="profileImage">
                <form action="{{ route('profile.update-picture') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div class="avatar-upload">
                        <i class="fas fa-camera"></i>
                        <input type="file" name="profile_picture" accept="image/*" onchange="this.form.submit()">
                    </div>
                </form>
            </div>
            
            <h3 class="profile-name">{{ $user->username }}</h3>
            
            <div class="profile-role">
                <i class="fas fa-tag"></i> {{ $user->role ? $user->role->role_name : 'User' }}
            </div>
            
            <div class="profile-status status-{{ $user->status }}">
                <i class="fas fa-circle" style="font-size: 8px;"></i>
                {{ ucfirst($user->status) }}
            </div>
            
            <div class="profile-info-item">
                <i class="fas fa-envelope"></i>
                <div class="profile-info-label">Email:</div>
                <div class="profile-info-value">{{ $user->email }}</div>
            </div>
            
            <div class="profile-info-item">
                <i class="fas fa-calendar-alt"></i>
                <div class="profile-info-label">Member Since:</div>
                <div class="profile-info-value">{{ $user->created_at->format('F j, Y') }}</div>
            </div>
            
            <div class="profile-info-item">
                <i class="fas fa-id-card"></i>
                <div class="profile-info-label">User ID:</div>
                <div class="profile-info-value">{{ $user->user_id }}</div>
            </div>
        </div>

        <!-- Right Side - Edit Forms -->
        <div>
            <!-- Edit Profile Form -->
            <div class="profile-card">
                <h3 class="card-title">
                    <i class="fas fa-user-edit"></i> Edit Profile Information
                </h3>
                
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="username"><i class="fas fa-user"></i> Username</label>
                        <input type="text" name="username" id="username" class="form-control" 
                               value="{{ old('username', $user->username) }}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" 
                               value="{{ old('email', $user->email) }}" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </form>
            </div>

            <!-- Change Password Form -->
            <div class="profile-card">
                <h3 class="card-title">
                    <i class="fas fa-lock"></i> Change Password
                </h3>
                
                <form action="{{ route('profile.change-password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="current_password"><i class="fas fa-key"></i> Current Password</label>
                        <input type="password" name="current_password" id="current_password" 
                               class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password"><i class="fas fa-plus-circle"></i> New Password</label>
                        <input type="password" name="new_password" id="new_password" 
                               class="form-control" required>
                        <small class="text-muted">Password must be at least 6 characters</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password_confirmation"><i class="fas fa-check-circle"></i> Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" 
                               class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-sync-alt"></i> Update Password
                    </button>
                </form>
            </div>

            <!-- Account Details Card (Read-only) -->
            <div class="profile-card">
                <h3 class="card-title">
                    <i class="fas fa-info-circle"></i> Account Details
                </h3>
                
                <div class="info-row">
                    <div class="info-label">Role ID:</div>
                    <div class="info-value">{{ $user->role_id ?? 'Not Assigned' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Remember Token:</div>
                    <div class="info-value">
                        @if($user->remember_token)
                            <i class="fas fa-check-circle text-success"></i> Token exists
                        @else
                            <i class="fas fa-times-circle text-muted"></i> Not set
                        @endif
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Last Updated:</div>
                    <div class="info-value">{{ $user->updated_at->format('F j, Y g:i A') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Account Status:</div>
                    <div class="info-value">
                        @if($user->status === 'active')
                            <span class="text-success"><i class="fas fa-check-circle"></i> Active</span>
                        @elseif($user->status === 'pending')
                            <span class="text-warning"><i class="fas fa-clock"></i> Pending</span>
                        @else
                            <span class="text-danger"><i class="fas fa-ban"></i> Inactive</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        });
    });
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

@endsection