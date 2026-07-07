@extends('layouts.app')

@section('content')
<style>
    .edit-profile-container {
        max-width: 800px;
        margin: 2rem auto;
        padding: 0 2rem;
    }

    .edit-profile-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .card-title {
        font-size: 1.5rem;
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

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #4a5568;
    }

    .form-group label i {
        color: #667eea;
        width: 20px;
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

    .form-control.is-invalid {
        border-color: #fc8181;
    }

    .form-control.is-valid {
        border-color: #48bb78;
    }

    /* ============================================================
       PROFILE PICTURE UPLOAD
    ============================================================ */
    .profile-picture-section {
        display: flex;
        align-items: center;
        gap: 2rem;
        padding: 1rem 0 1.5rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid #f0f0f0;
    }

    .profile-picture-preview {
        position: relative;
        flex-shrink: 0;
    }

    .profile-picture-preview img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e2e8f0;
        background: #e9ecef;
        transition: all 0.3s ease;
    }

    .profile-picture-preview img:hover {
        border-color: #667eea;
    }

    .profile-picture-upload {
        flex: 1;
    }

    .profile-picture-upload .file-input-wrapper {
        position: relative;
        display: inline-block;
        overflow: hidden;
    }

    .profile-picture-upload .file-input-wrapper input[type="file"] {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .profile-picture-upload .file-input-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        background: #e2e8f0;
        color: #4a5568;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
        border: 2px dashed #cbd5e0;
    }

    .profile-picture-upload .file-input-label:hover {
        background: #cbd5e0;
        border-color: #667eea;
    }

    .profile-picture-upload .file-input-label i {
        color: #667eea;
    }

    .profile-picture-upload .file-name {
        display: block;
        margin-top: 0.5rem;
        color: #718096;
        font-size: 0.9rem;
    }

    .profile-picture-upload .help-text {
        display: block;
        margin-top: 0.25rem;
        color: #a0aec0;
        font-size: 0.8rem;
    }

    .profile-picture-upload .help-text i {
        color: #667eea;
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
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(108, 117, 125, 0.4);
        color: white;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid #f0f0f0;
    }

    /* ============================================================
       ALERTS
    ============================================================ */
    .alert {
        padding: 1rem 1.25rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        animation: slideDown 0.3s ease-out;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert ul {
        margin: 0;
        padding-left: 1.5rem;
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

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 768px) {
        .edit-profile-container {
            padding: 0 1rem;
        }
        
        .edit-profile-card {
            padding: 1.5rem;
        }

        .profile-picture-section {
            flex-direction: column;
            text-align: center;
        }

        .profile-picture-upload .file-input-wrapper {
            display: block;
            width: 100%;
        }

        .profile-picture-upload .file-input-label {
            width: 100%;
            justify-content: center;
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
        .profile-picture-preview img {
            width: 100px;
            height: 100px;
        }
    }
</style>

<div class="edit-profile-container">
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="edit-profile-card">
        <h3 class="card-title">
            <i class="fas fa-user-edit"></i> Edit Profile Information
        </h3>

        <!-- ============================================================
        PROFILE PICTURE SECTION
        ============================================================ -->
        <div class="profile-picture-section">
            <div class="profile-picture-preview">
                @php
                    $avatarPath = asset('images/default-avatar.png');
                    if (isset($editUser) && !empty($editUser->profile_picture)) {
                        // Check if file exists using the full path from database
                        $storagePath = storage_path('app/public/' . $editUser->profile_picture);
                        $publicPath = public_path('storage/' . $editUser->profile_picture);
                        if (file_exists($storagePath) || file_exists($publicPath)) {
                            $avatarPath = asset('storage/' . $editUser->profile_picture);
                        }
                    }
                @endphp
                <img src="{{ $avatarPath }}" 
                     alt="{{ $editUser->username ?? 'User' }}'s Profile Picture" 
                     id="profilePreview"
                     onerror="this.onerror=null; this.src='{{ asset('images/default-avatar.png') }}';">
            </div>

            <div class="profile-picture-upload">
                <form action="{{ route('profile.update-picture') }}" method="POST" enctype="multipart/form-data" id="pictureForm">
                    @csrf
                    <div class="file-input-wrapper">
                        <span class="file-input-label">
                            <i class="fas fa-camera"></i> Choose New Picture
                        </span>
                        <input type="file" name="profile_picture" accept="image/*" 
                               onchange="previewImage(this); document.getElementById('pictureForm').submit();">
                    </div>
                    <span class="file-name" id="fileName">
                        @if(isset($editUser) && !empty($editUser->profile_picture))
                            <i class="fas fa-check-circle" style="color: #48bb78;"></i> Current: {{ basename($editUser->profile_picture) }}
                        @else
                            <i class="fas fa-info-circle" style="color: #667eea;"></i> No file chosen
                        @endif
                    </span>
                    <span class="help-text">
                        <i class="fas fa-info-circle"></i> Maximum file size: 2MB. Supported formats: JPG, PNG, GIF
                    </span>
                </form>
            </div>
        </div>
        
        <!-- ============================================================
        EDIT FORM
        ============================================================ -->
        <form action="{{ route('profile.update', $editUser->user_id) }}" method="POST" id="editForm">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="username"><i class="fas fa-user"></i> Full Name</label>
                <input type="text" name="username" id="username" class="form-control" 
                       value="{{ old('username', $editUser->username) }}" 
                       placeholder="Enter your full name" required>
            </div>
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="{{ old('email', $editUser->email) }}" 
                       placeholder="Enter your email address" required>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i> Update Profile
                </button>
                <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const file = input.files[0];
        const fileNameSpan = document.getElementById('fileName');
        
        if (file) {
            // Update file name display
            fileNameSpan.innerHTML = '<i class="fas fa-check-circle" style="color: #48bb78;"></i> Selected: ' + file.name;
            
            // Preview the image
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profilePreview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        } else {
            // Reset to current image if no file selected
            fileNameSpan.innerHTML = '<i class="fas fa-info-circle" style="color: #667eea;"></i> No file chosen';
            // Reload the current profile picture
            @if(isset($editUser) && !empty($editUser->profile_picture))
                const currentPath = '{{ asset('storage/' . $editUser->profile_picture) }}';
                document.getElementById('profilePreview').src = currentPath;
            @else
                document.getElementById('profilePreview').src = '{{ asset('images/default-avatar.png') }}';
            @endif
        }
    }

    // Form validation
    document.getElementById('editForm').addEventListener('submit', function(e) {
        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('email').value.trim();
        
        if (username === '') {
            e.preventDefault();
            alert('Please enter your full name.');
            document.getElementById('username').focus();
            return false;
        }
        
        if (email === '') {
            e.preventDefault();
            alert('Please enter your email address.');
            document.getElementById('email').focus();
            return false;
        }
        
        // Simple email validation
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            e.preventDefault();
            alert('Please enter a valid email address.');
            document.getElementById('email').focus();
            return false;
        }
    });

    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.3s ease';
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) alert.remove();
                }, 300);
            }, 5000);
        });
    });
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

@endsection