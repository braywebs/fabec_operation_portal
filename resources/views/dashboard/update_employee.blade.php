@extends('layouts.admin')

@section('content')

<title>Update Employee - FABEC Admin</title>

<style>
    .container {
        max-width: 600px;
        margin: 3rem auto;
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        animation: fadeIn 0.6s ease-in-out;
    }

    h1 {
        text-align: center;
        margin-bottom: 2rem;
        color: #007acc;
        font-size: 1.8rem;
    }

    .form-group {
        margin-bottom: 1.2rem;
    }

    form label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: bold;
        color: #444;
    }

    form label .required {
        color: #e74c3c;
        margin-left: 3px;
    }

    form input,
    form select {
        width: 100%;
        padding: 0.7rem;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 0.95rem;
        background: #fafafa;
        transition: all 0.3s ease;
    }

    form input:focus,
    form select:focus {
        border-color: #007acc;
        background: white;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 122, 204, 0.1);
    }

    /* Read-only field style */
    form input[readonly] {
        background: #e9ecef;
        cursor: not-allowed;
    }

    .btn {
        padding: 0.7rem 1.5rem;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        font-size: 1rem;
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: white;
        font-weight: bold;
        transition: all 0.3s ease;
        width: 100%;
    }

    .btn:hover {
        background: linear-gradient(135deg, #1e7e34, #155724);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    .btn-secondary {
        background: linear-gradient(135deg, #6c757d, #5a6268);
        margin-top: 0.5rem;
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, #5a6268, #4e555b);
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 0.75rem;
        margin-bottom: 1rem;
        border-radius: 6px;
        border-left: 4px solid #28a745;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        padding: 0.75rem;
        margin-bottom: 1rem;
        border-radius: 6px;
        border-left: 4px solid #dc3545;
    }

    .alert-warning {
        background: #fff3cd;
        color: #856404;
        padding: 0.75rem;
        margin-bottom: 1rem;
        border-radius: 6px;
        border-left: 4px solid #ffc107;
    }

    .error-message {
        color: #e74c3c;
        font-size: 0.8rem;
        margin-top: 0.3rem;
        display: block;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .container {
            margin: 1rem;
            padding: 1.5rem;
        }
        h1 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="container">
    <h1>✏️ Update Employee</h1>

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

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert-error">
            <strong>⚠️ Please fix the following errors:</strong>
            <ul style="margin-top: 0.5rem; margin-bottom: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Employee ID Display (Read-only) --}}
    <div class="alert-warning" style="margin-bottom: 1.5rem;">
        📌 Editing Employee ID: <strong>{{ $employee->employee_id }}</strong>
    </div>

    <form method="POST" action="{{ url('/update_employee/' . $employee->employee_id) }}">
        @csrf
        @method('PUT')

        {{-- Full Name --}}
        <div class="form-group">
            <label for="fullname">Full Name <span class="required">*</span></label>
            <input type="text" 
                   name="fullname" 
                   id="fullname" 
                   value="{{ old('fullname', $employee->fullname) }}" 
                   required>
            @error('fullname')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Email <span class="required">*</span></label>
            <input type="email" 
                   name="email" 
                   id="email" 
                   value="{{ old('email', $employee->email) }}" 
                   required>
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Phone --}}
        <div class="form-group">
            <label for="phone">Phone <span class="required">*</span></label>
            <input type="text" 
                   name="phone" 
                   id="phone" 
                   value="{{ old('phone', $employee->phone) }}" 
                   required>
            @error('phone')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Gender (Dropdown) --}}
        <div class="form-group">
            <label for="gender">Gender <span class="required">*</span></label>
            <select name="gender" id="gender" required>
                <option value="">Select Gender</option>
                <option value="Male" {{ old('gender', $employee->gender) == 'Male' ? 'selected' : '' }}>👨 Male</option>
                <option value="Female" {{ old('gender', $employee->gender) == 'Female' ? 'selected' : '' }}>👩 Female</option>
            </select>
            @error('gender')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Department (Dropdown) --}}
        <div class="form-group">
            <label for="department">Department <span class="required">*</span></label>
            <select name="department" id="department" required>
                <option value="">Select Department</option>
                <option value="IT" {{ old('department', $employee->department_name) == 'IT' ? 'selected' : '' }}>💻 IT</option>
                <option value="HR" {{ old('department', $employee->department_name) == 'HR' ? 'selected' : '' }}>👥 HR</option>
                <option value="ADMINISTRATION" {{ old('department', $employee->department_name) == 'ADMINISTRATION' ? 'selected' : '' }}>📋 ADMINISTRATION</option>
                <option value="PROCUREMENT" {{ old('department', $employee->department_name) == 'PROCUREMENT' ? 'selected' : '' }}>📦 PROCUREMENT</option>
                <option value="ENGINEERING" {{ old('department', $employee->department_name) == 'ENGINEERING' ? 'selected' : '' }}>🔧 ENGINEERING</option>
                <option value="SECURITY" {{ old('department', $employee->department_name) == 'SECURITY' ? 'selected' : '' }}>🔒 SECURITY</option>
            </select>
            @error('department')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Position --}}
        <div class="form-group">
            <label for="position">Position <span class="required">*</span></label>
            <input type="text" 
                   name="position" 
                   id="position" 
                   value="{{ old('position', $employee->position) }}" 
                   required>
            @error('position')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Salary --}}
        <div class="form-group">
            <label for="salary">Salary (Monthly) <span class="required">*</span></label>
            <input type="number" 
                   name="salary" 
                   id="salary" 
                   step="0.01" 
                   value="{{ old('salary', $employee->salary) }}" 
                   required>
            @error('salary')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Date of Birth --}}
        <div class="form-group">
            <label for="dob">Date of Birth <span class="required">*</span></label>
            <input type="date" 
                   name="dob" 
                   id="dob" 
                   value="{{ old('dob', $employee->dob ? \Carbon\Carbon::parse($employee->dob)->format('Y-m-d') : '') }}" 
                   required>
            @error('dob')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Joined Date (Read-only) --}}
        <div class="form-group">
            <label for="joined_date">Joined Date</label>
            <input type="text" 
                   id="joined_date" 
                   value="{{ $employee->joined_date ? \Carbon\Carbon::parse($employee->joined_date)->format('d M Y') : 'N/A' }}" 
                   readonly>
        </div>

        <button type="submit" class="btn">💾 Update Employee</button>
        
        <a href="{{ url('/manage_employees') }}" class="btn btn-secondary" style="text-align: center; display: inline-block; text-decoration: none;">
            ← Cancel & Back to List
        </a>
    </form>
</div>

@endsection