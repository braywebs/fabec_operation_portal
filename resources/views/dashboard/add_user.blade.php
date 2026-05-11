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

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div class="form-group">
            <label>Email Address *</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label>Password *</label>
            <input type="password" name="password" required>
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
            <option value="MM" {{ old('role') == 'MM' ? 'selected' : '' }}>🎯 MM</option>
            <option value="IT" {{ old('role') == 'IT' ? 'selected' : '' }}>💻 IT</option>
            <option value="CEO" {{ old('role') == 'CEO' ? 'selected' : '' }}>🚀 CEO</option>
            <option value="DAF" {{ old('role') == 'DAF' ? 'selected' : '' }}>💰 DAF</option>
            <option value="PO" {{ old('role') == 'PO' ? 'selected' : '' }}>📦 PO</option>
        </select>
        </div>

        <button type="submit" class="btn">💾 Add User</button>
    </form>
</div>

@endsection