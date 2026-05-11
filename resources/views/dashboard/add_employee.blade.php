@extends('layouts.admin')

@section('content')

<title>Add Employee - FABEC Admin</title>

<style>
    /* Container Styles */
    .employee-form-container {
        max-width: 600px;
        margin: 3rem auto;
        background: #ffffff;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        animation: fadeIn 0.6s ease-in-out;
    }

    /* Header */
    .employee-form-container h1 {
        text-align: center;
        margin-bottom: 2rem;
        color: #007acc;
        font-size: 1.8rem;
        font-weight: 600;
    }

    /* Form Labels */
    .form-group {
        margin-bottom: 1.2rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #444;
        font-size: 0.9rem;
    }

    .form-group label .required {
        color: #e74c3c;
        margin-left: 3px;
    }

    /* Form Inputs */
    .form-group input,
    .form-group select {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fafafa;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #007acc;
        background: #ffffff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(0, 122, 204, 0.1);
    }

    /* Error Messages */
    .error-message {
        color: #e74c3c;
        font-size: 0.8rem;
        margin-top: 0.3rem;
        display: block;
    }

    .error-summary {
        background: #fee;
        border-left: 4px solid #e74c3c;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 6px;
    }

    .error-summary ul {
        margin: 0;
        padding-left: 1.2rem;
    }

    .error-summary li {
        color: #c0392b;
        font-size: 0.9rem;
        margin: 0.3rem 0;
    }

    /* Success Message */
    .success-message {
        background: #d4edda;
        border-left: 4px solid #28a745;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 6px;
        color: #155724;
        font-weight: 500;
    }

    /* Submit Button */
    .btn-submit {
        width: 100%;
        padding: 0.9rem;
        background: linear-gradient(135deg, #28a745, #1e7e34);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 0.5rem;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #1e7e34, #155724);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }

    /* Animation */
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

    /* Responsive */
    @media (max-width: 768px) {
        .employee-form-container {
            margin: 1rem;
            padding: 1.5rem;
        }
    }
</style>

<div class="employee-form-container">
    <h1>Add New Employee</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="success-message">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="error-summary">
            <ul>
                @foreach($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ url('add_employee') }}">
        @csrf

        {{-- Full Name --}}
        <div class="form-group">
            <label for="fullname">Full Name <span class="required">*</span></label>
            <input type="text" 
                   name="fullname" 
                   id="fullname" 
                   placeholder="Enter full name" 
                   value="{{ old('fullname') }}"
                   required>
            @error('fullname')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Email --}}
        <div class="form-group">
            <label for="email">Email Address <span class="required">*</span></label>
            <input type="email" 
                   name="email" 
                   id="email" 
                   placeholder="example@domain.com" 
                   value="{{ old('email') }}"
                   required>
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Phone --}}
        <div class="form-group">
            <label for="phone">Phone Number <span class="required">*</span></label>
            <input type="tel" name="phone"  id="phone"  placeholder="+255 999 999 999" value="{{ old('phone') }}" required>
            @error('phone')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Gender --}}
        <div class="form-group">
            <label for="gender">Gender <span class="required">*</span></label>
            <select name="gender" id="gender" required>
                <option value="">Select Gender</option>
                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            @error('gender')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Department --}}
        <div class="form-group">
            <label for="department">Department <span class="required">*</span></label>
            <select name="department" id="department" required>
                <option value="">Select Department</option>
                <option value="IT" {{ old('department') == 'IT' ? 'selected' : '' }}>💻 IT</option>
                <option value="HR" {{ old('department') == 'HR' ? 'selected' : '' }}>👥 Human Resources</option>
                <option value="ADMINISTRATION" {{ old('department') == 'ADMINISTRATION' ? 'selected' : '' }}>📋 Administration</option>
                <option value="PROCUREMENT" {{ old('department') == 'PROCUREMENT' ? 'selected' : '' }}>📦 Procurement</option>
                <option value="ENGINEERING" {{ old('department') == 'ENGINEERING' ? 'selected' : '' }}>🔧 Engineering</option>
                <option value="SECURITY" {{ old('department') == 'SECURITY' ? 'selected' : '' }}>🔒 Security</option>
            </select>
            @error('department')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Position --}}
        <div class="form-group">
            <label for="position">Position/Job Title <span class="required">*</span></label>
            <input type="text" name="position" id="position" placeholder="e.g., Engineer, HR Manager" value="{{ old('position') }}" required>
            @error('position')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Salary --}}
        <div class="form-group">
            <label for="salary">Salary (Monthly) <span class="required">*</span></label>
            <input type="number" name="salary" id="salary" placeholder="Enter amount in NGN" value="{{ old('salary') }}" step="0.01"  required>
            @error('salary')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Date of Birth --}}
        <div class="form-group">
            <label for="dob">Date of Birth <span class="required">*</span></label>
            <input type="date" name="dob" id="dob" value="{{ old('dob') }}" required>
            @error('dob')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="btn-submit">
            💾 Save Employee
        </button>
    </form>
</div>

@endsection