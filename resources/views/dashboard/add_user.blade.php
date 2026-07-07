@extends('layouts.admin')

@section('content')

<title>Add User - FABEC Admin</title>

<style>
    .container {
        max-width: 500px;
        margin: 3rem auto;
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    h1 {
        text-align: center;
        margin-bottom: 2rem;
        color: #007acc;
    }

    .form-group {
        margin-bottom: 1.2rem;
    }

    label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: bold;
        color: #444;
    }

    input, select {
        width: 100%;
        padding: 0.7rem;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
    }

    input:focus, select:focus {
        border-color: #007acc;
        outline: none;
    }

    .btn {
        width: 100%;
        padding: 0.7rem;
        background: #28a745;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        cursor: pointer;
    }

    .btn:hover {
        background: #1e7e34;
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

    .image-preview {
        margin-top: 10px;
        max-width: 150px;
    }

    .image-preview img {
        width: 100%;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    .file-info {
        font-size: 0.85rem;
        color: #666;
        margin-top: 5px;
    }
</style>

<div class="container">
    <h1>➕ Add New User</h1>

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

    <form method="POST" action="{{ route('users.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Username *</label>
            <input type="text" name="username" value="{{ old('username') }}" required placeholder="e.g., john_doe">
            <small class="file-info">Unique username for login (max 100 characters)</small>
        </div>

        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="example@fabec.com">
        </div>

        <div class="form-group">
            <label>Profile Picture</label>
            <input type="file" name="profile_picture" accept="image/jpeg,image/png,image/jpg,image/gif">
            <small class="file-info">Allowed: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
            <div id="imagePreview" class="image-preview"></div>
        </div>

        <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" required placeholder="Minimum 4 characters">
        </div>

        <div class="form-group">
            <label>Confirm Password *</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <div class="form-group">
            <label>Role *</label>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>👑 Admin</option>
                <option value="HR" {{ old('role') == 'HR' ? 'selected' : '' }}>👥 HR</option>
                <option value="SM" {{ old('role') == 'SM' ? 'selected' : '' }}>📈 SM</option>
                <option value="SE" {{ old('role') == 'SE' ? 'selected' : '' }}>💼 SE</option>
                <option value="FM" {{ old('role') == 'FM' ? 'selected' : '' }}>📋 FM</option>
                <option value="GM" {{ old('role') == 'GM' ? 'selected' : '' }}>🎯 GM</option>
                <option value="IT" {{ old('role') == 'IT' ? 'selected' : '' }}>💻 IT</option>
                <option value="CEO" {{ old('role') == 'CEO' ? 'selected' : '' }}>🚀 CEO</option>
                <option value="DAF" {{ old('role') == 'DAF' ? 'selected' : '' }}>💰 DAF</option>
                <option value="PO" {{ old('role') == 'PO' ? 'selected' : '' }}>📦 PO</option>
            </select>
        </div>

        <button type="submit" class="btn">💾 Add User</button>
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
</script>

@endsection