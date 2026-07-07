@extends('layouts.app')

@section('content')
<style>
    /* ============================================================
       PAGE HEADER
    ============================================================ */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .btn-back:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        color: white;
        text-decoration: none;
    }

    /* ============================================================
       PROFILE LAYOUT
    ============================================================ */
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

    /* ============================================================
       SIDEBAR
    ============================================================ */
    .profile-sidebar {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        height: fit-content;
    }

    /* Avatar */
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
        background: #e9ecef;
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

    /* Profile Info */
    .profile-name {
        font-size: 1.5rem;
        font-weight: bold;
        color: #2d3748;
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
        flex-shrink: 0;
    }

    .profile-info-value {
        color: #2d3748;
        flex: 1;
        word-break: break-word;
    }

    /* ============================================================
       CARDS
    ============================================================ */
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
        color: #2d3748;
        font-weight: 700;
    }

    .card-title i {
        color: #667eea;
    }

    .info-row {
        display: flex;
        padding: 0.75rem 0;
        border-bottom: 1px solid #eef2f7;
        align-items: flex-start;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        width: 140px;
        font-weight: 600;
        color: #4a5568;
        flex-shrink: 0;
    }

    .info-value {
        flex: 1;
        color: #2d3748;
        word-break: break-word;
    }

    /* ============================================================
       BUTTONS
    ============================================================ */
    .btn {
        padding: 12px 28px;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-warning {
        background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
        color: white;
    }

    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(246, 173, 85, 0.4);
        color: white;
        text-decoration: none;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 1rem;
        flex-wrap: wrap;
    }

    /* ============================================================
       ALERTS
    ============================================================ */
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

    .alert i {
        margin-right: 0.5rem;
    }

    .text-success { color: #155724; }
    .text-warning { color: #856404; }
    .text-danger { color: #721c24; }
    .text-muted { color: #6c757d; }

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

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 992px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .btn-back {
            width: 100%;
            justify-content: center;
        }
        
        .profile-container {
            padding: 0 1rem;
        }
        
        .profile-card,
        .profile-sidebar {
            padding: 1.5rem;
        }
        
        .info-label {
            width: 100px;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .action-buttons .btn {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .profile-info-item {
            flex-wrap: wrap;
            gap: 0.25rem;
        }
        
        .profile-info-label {
            width: 100%;
        }
        
        .profile-info-value {
            width: 100%;
            padding-left: 30px;
        }
        
        .info-row {
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .info-label {
            width: 100%;
        }
        
        .profile-avatar img {
            width: 120px;
            height: 120px;
        }
        
        .profile-name {
            font-size: 1.2rem;
        }
    }
</style>

<div class="profile-container">
    <!-- ============================================================
    HEADER
    ============================================================ -->
    <div class="page-header">
        <h1 style="margin: 0; font-size: 1.8rem; color: #2c3e50;">
            <i class="fas fa-user-circle" style="color: #667eea;"></i> My Profile
        </h1>
        <a href="{{ route('hq.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <!-- ============================================================
    ALERTS
    ============================================================ -->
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

    <!-- ============================================================
    PROFILE GRID
    ============================================================ -->
    <div class="profile-grid">
        <!-- LEFT: SIDEBAR -->
        <div class="profile-sidebar">
            <!-- Avatar -->
            <div class="profile-avatar">
                @php
                    $avatarPath = asset('images/default-avatar.png');
                    if (isset($user) && !empty($user->profile_picture)) {
                        // Check if file exists using the full path from database
                        $storagePath = storage_path('app/public/' . $user->profile_picture);
                        $publicPath = public_path('storage/' . $user->profile_picture);
                        
                        // Log for debugging
                        // \Log::info('Profile picture path check', [
                        //     'db_value' => $user->profile_picture,
                        //     'storage_path' => $storagePath,
                        //     'storage_exists' => file_exists($storagePath),
                        //     'public_path' => $publicPath,
                        //     'public_exists' => file_exists($publicPath)
                        // ]);
                        
                        if (file_exists($storagePath) || file_exists($publicPath)) {
                            $avatarPath = asset('storage/' . $user->profile_picture);
                        }
                    }
                @endphp
                
                <img src="{{ $avatarPath }}" 
                     alt="{{ $user->username ?? 'User' }}'s Profile Picture" 
                     id="profileImage"
                     onerror="this.onerror=null; this.src='{{ asset('images/default-avatar.png') }}';">
                
                <form action="{{ route('profile.update-picture') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <div class="avatar-upload" title="Upload new profile picture">
                        <i class="fas fa-camera"></i>
                        <input type="file" name="profile_picture" accept="image/*" onchange="document.getElementById('uploadForm').submit()">
                    </div>
                </form>
            </div>
            
            <!-- Name & Role -->
            <h3 class="profile-name">{{ $user->username ?? 'N/A' }}</h3>
            
            <div class="profile-role">
                <i class="fas fa-tag"></i> {{ $user->role->role_name ?? 'User' }}
            </div>
            
            <div class="profile-status status-active">
                <i class="fas fa-circle" style="font-size: 8px;"></i> {{ $user->status ?? 'Active' }}
            </div>
            
            <!-- Info Items -->
            <div class="profile-info-item">
                <i class="fas fa-envelope"></i>
                <span class="profile-info-label">Email:</span>
                <span class="profile-info-value">{{ $user->email ?? 'N/A' }}</span>
            </div>
            
            <div class="profile-info-item">
                <i class="fas fa-calendar-alt"></i>
                <span class="profile-info-label">Member Since:</span>
                <span class="profile-info-value">{{ isset($user->created_at) ? $user->created_at->format('F j, Y') : 'N/A' }}</span>
            </div>
            
            <div class="profile-info-item">
                <i class="fas fa-id-card"></i>
                <span class="profile-info-label">User ID:</span>
                <span class="profile-info-value">{{ $user->user_id ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- RIGHT: MAIN CONTENT -->
        <div>
            <!-- Profile Information -->
            <div class="profile-card">
                <h3 class="card-title">
                    <i class="fas fa-user-circle"></i> Profile Information
                </h3>
                
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-user"></i> Full Name:</span>
                    <span class="info-value" style="font-weight: 600; font-size: 1.1rem; color: #2d3748;">
                        {{ $user->username ?? 'N/A' }}
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-envelope"></i> Email Address:</span>
                    <span class="info-value">{{ $user->email ?? 'N/A' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label"><i class="fas fa-calendar-alt"></i> Last Updated:</span>
                    <span class="info-value">{{ isset($user->updated_at) ? $user->updated_at->format('F j, Y g:i A') : 'N/A' }}</span>
                </div>
                
                <div class="action-buttons">
                    <a href="{{ route('profile.edit', $user->user_id ?? 0) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                    <a href="{{ route('profile.change_password') }}" class="btn btn-warning">
                        <i class="fas fa-key"></i> Change Password
                    </a>
                </div>
            </div>

            <!-- Account Details -->
            <div class="profile-card">
                <h3 class="card-title">
                    <i class="fas fa-info-circle"></i> Account Details
                </h3>
                
                <div class="info-row">
                    <span class="info-label">Role ID:</span>
                    <span class="info-value">{{ $user->role_id ?? 'Not Assigned' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Role Name:</span>
                    <span class="info-value">{{ $user->role->role_name ?? 'Not Assigned' }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Account Status:</span>
                    <span class="info-value">
                        <span class="text-success"><i class="fas fa-check-circle"></i> {{ $user->status ?? 'Active' }}</span>
                    </span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Created At:</span>
                    <span class="info-value">{{ isset($user->created_at) ? $user->created_at->format('F j, Y g:i A') : 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.3s ease';
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) alert.remove();
                }, 300);
            }, 5000);
        });
        
        // Log profile picture info for debugging (remove in production)
        @if(isset($user))
            console.log('Profile Picture DB Value:', '{{ $user->profile_picture }}');
            console.log('Avatar URL:', '{{ $avatarPath ?? '' }}');
        @endif
    });
</script>
@endsection