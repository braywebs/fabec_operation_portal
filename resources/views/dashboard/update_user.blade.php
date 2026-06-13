@extends('layouts.admin')

@section('content')

<title>Update User - FABEC Admin</title>

<style>
    .container {
        max-width: 600px;
        margin: 2rem auto;
        background: white;
        padding: 2rem;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h1 {
        text-align: center;
        color: #007acc;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        margin-top: 1rem;
        font-weight: bold;
    }

    input, select {
        padding: 0.5rem;
        border: 1px solid #ccc;
        border-radius: 4px;
        margin-top: 0.5rem;
    }

    .btn {
        margin-top: 1.5rem;
        padding: 0.75rem;
        border: none;
        border-radius: 4px;
        background: #28a745;
        color: white;
        cursor: pointer;
    }

    .btn:hover {
        background: #1e7e34;
    }

    .current-profile {
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .profile-pic {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #007acc;
    }

    .no-profile-pic {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #e0e0e0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        border: 2px solid #007acc;
    }

    .file-info {
        font-size: 0.85rem;
        color: #666;
        margin-top: 5px;
    }

    .image-preview {
        margin-top: 10px;
        max-width: 150px;
    }

    .image-preview img {
        width: 100%;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    .remove-checkbox {
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .remove-checkbox input {
        width: auto;
        margin-top: 0;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 0.75rem;
        border-radius: 6px;
        margin-bottom: 1rem;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 0.75rem;
        border-radius: 6px;
        margin-bottom: 1rem;
    }

    .status-select {
        width: 100%;
        padding: 0.5rem;
        border: 1px solid #ccc;
        border-radius: 4px;
        margin-top: 0.5rem;
    }
</style>

<div class="container">

    <h1>Update User</h1>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif

    <!-- REMOVED @method('PUT') - using POST directly since route expects POST -->
    <form method="POST" action="{{ route('users.update', $user->user_id) }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user->user_id }}">

        <label>Username *</label>
        <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
        <small class="file-info">Unique username (max 100 characters)</small>

        <label>Email *</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>

        <label>Current Profile Picture</label>
        <div class="current-profile">
            @if($user->profile_picture)
                <img src="{{ Storage::url($user->profile_picture) }}" alt="Profile" class="profile-pic">
            @else
                <div class="no-profile-pic">👤</div>
            @endif
        </div>

        <label>Change Profile Picture</label>
        <input type="file" name="profile_picture" accept="image/jpeg,image/png,image/jpg,image/gif">
        <small class="file-info">Allowed: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
        <div id="imagePreview" class="image-preview"></div>

        <div class="remove-checkbox">
            <input type="checkbox" name="remove_profile_picture" id="remove_profile_picture" value="1">
            <label for="remove_profile_picture" style="margin-top: 0;">Remove current profile picture</label>
        </div>

        <label>Password</label>
        <input type="password" name="password" placeholder="Leave blank to keep current password">
        <small class="file-info">Minimum 4 characters (only enter if you want to change)</small>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm new password">

        <label>Role *</label>
        <select name="role" required>
            @foreach(['Admin', 'HR', 'SM', 'SE', 'FM', 'MM', 'IT', 'CEO', 'DAF', 'PO'] as $role)
                <option value="{{ $role }}" {{ isset($user->role_name) && $user->role_name == $role ? 'selected' : '' }}>
                    {{ $role }}
                </option>
            @endforeach
        </select>

        <label>Status</label>
        <select name="status" class="status-select">
            <option value="Active" {{ ($user->status ?? '') == 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ ($user->status ?? '') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
            <option value="Suspended" {{ ($user->status ?? '') == 'Suspended' ? 'selected' : '' }}>Suspended</option>
        </select>

        <button type="submit" class="btn">Update User</button>
    </form>

</div>

<script>
    // Image preview functionality
    document.querySelector('input[name="profile_picture"]').addEventListener('change', function(event) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        if (event.target.files && event.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                preview.appendChild(img);
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    });

    // Disable file input if remove checkbox is checked
    const removeCheckbox = document.getElementById('remove_profile_picture');
    const fileInput = document.querySelector('input[name="profile_picture"]');
    
    if (removeCheckbox) {
        removeCheckbox.addEventListener('change', function() {
            if (this.checked) {
                fileInput.disabled = true;
                fileInput.value = '';
                document.getElementById('imagePreview').innerHTML = '';
            } else {
                fileInput.disabled = false;
            }
        });
    }
</script>

@endsection