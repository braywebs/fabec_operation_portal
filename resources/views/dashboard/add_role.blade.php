@extends('layouts.admin')

@section('content')

<style>
    /* Professional Office Color Scheme - Matching Manage Roles Exactly */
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
        max-width: 700px;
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

    /* Header Section - Matching Manage Roles */
    .header-section {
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

    /* Form Styles */
    .form-group {
        margin-bottom: 1.5rem;
    }

    label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.875rem;
    }

    input[type="text"],
    textarea {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        font-size: 0.875rem;
        font-family: inherit;
        transition: all 0.2s ease;
        background: #ffffff;
    }

    input[type="text"]:focus,
    textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    input[type="text"]:hover,
    textarea:hover {
        border-color: #adb5bd;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    /* Button Styles - Matching Manage Roles Exactly */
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

    .btn-primary {
        background: var(--primary-gradient);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5a67d8 0%, #6b3fa0 100%);
    }

    .btn-secondary {
        background: #6c757d;
    }

    .btn-secondary:hover {
        background: #5a6268;
    }

    .btn-reset {
        background: #6c757d;
    }

    .btn-reset:hover {
        background: #5a6268;
    }

    .button-group {
        display: flex;
        gap: 1rem;
        justify-content: space-between;
        align-items: center;
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 1px solid #e9ecef;
    }

    .form-actions {
        display: flex;
        gap: 0.75rem;
        align-items: center;
    }

    /* Alert Messages - Matching Manage Roles Exactly */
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

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border-left-color: #dc3545;
    }

    .alert-danger ul {
        margin: 0;
        padding-left: 1.25rem;
    }

    .alert-danger li {
        margin: 0.25rem 0;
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

    /* Required Field Star */
    .required-star {
        color: #dc3545;
        margin-left: 2px;
    }

    /* Helper Text */
    .info-text {
        font-size: 0.75rem;
        color: #6c757d;
        margin-top: 0.375rem;
    }

    /* Character Counter */
    .char-counter {
        font-size: 0.7rem;
        color: #adb5bd;
        text-align: right;
        margin-top: 0.25rem;
    }

    /* Focus States */
    .form-group:focus-within label {
        color: #667eea;
    }

    /* Icon Styles */
    .btn-icon {
        font-size: 1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container {
            margin: 1rem;
            padding: 1.5rem;
        }
        
        h1 {
            font-size: 1.5rem;
        }
        
        .button-group {
            flex-direction: column;
            gap: 1rem;
        }
        
        .form-actions {
            width: 100%;
            justify-content: stretch;
        }
        
        .form-actions .btn {
            flex: 1;
            justify-content: center;
        }
        
        .btn-secondary {
            width: 100%;
            text-align: center;
            justify-content: center;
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
        
        input, textarea {
            border: none;
            padding: 0;
        }
    }
</style>

<div class="container">
    <div class="header-section">
        <h1>Add New Role</h1>
        <div class="subtitle">Create a new role with specific permissions</div>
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

    @if($errors->any())
        <div class="alert alert-danger">
            <span>⚠</span>
            <div>
                <strong>Please fix the following errors:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('roles.store') }}" id="roleForm">
        @csrf
        
        <div class="form-group">
            <label for="role_name">
                Role Name <span class="required-star">*</span>
            </label>
            <input type="text" 
                   name="role_name" 
                   id="role_name" 
                   value="{{ old('role_name') }}" 
                   required 
                   maxlength="50" 
                   placeholder="e.g., Admin, Editor, Viewer, Manager"
                   autocomplete="off"
                   autofocus>
            <div class="info-text">Maximum 50 characters. Must be unique.</div>
            <div class="char-counter">
                <span id="charCount">0</span> / 50 characters
            </div>
        </div>

        <div class="form-group">
            <label for="description">
                Description
            </label>
            <textarea name="description" 
                      id="description" 
                      placeholder="Describe the role's permissions, responsibilities, or purpose..."
                      maxlength="255">{{ old('description') }}</textarea>
            <div class="info-text">Optional. Maximum 255 characters.</div>
            <div class="char-counter">
                <span id="descCharCount">0</span> / 255 characters
            </div>
        </div>

        <div class="button-group">
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                ← Back to Roles
            </a>
            <div class="form-actions">
                <button type="reset" class="btn btn-reset" onclick="return confirm('Clear all form fields?')">
                    Clear
                </button>
                <button type="submit" class="btn btn-primary">
                    Create Role
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    // Real-time character counter for Role Name
    const roleNameInput = document.getElementById('role_name');
    const charCountSpan = document.getElementById('charCount');
    
    function updateCharCount() {
        const count = roleNameInput.value.length;
        charCountSpan.textContent = count;
        
        // Change color when approaching limit
        if (count > 45) {
            charCountSpan.style.color = '#dc3545';
        } else if (count > 40) {
            charCountSpan.style.color = '#ffc107';
        } else {
            charCountSpan.style.color = '#adb5bd';
        }
    }
    
    roleNameInput.addEventListener('input', updateCharCount);
    updateCharCount(); // Initial call
    
    // Real-time character counter for Description
    const descriptionInput = document.getElementById('description');
    const descCharCountSpan = document.getElementById('descCharCount');
    
    function updateDescCharCount() {
        const count = descriptionInput.value.length;
        descCharCountSpan.textContent = count;
        
        // Change color when approaching limit
        if (count > 230) {
            descCharCountSpan.style.color = '#dc3545';
        } else if (count > 200) {
            descCharCountSpan.style.color = '#ffc107';
        } else {
            descCharCountSpan.style.color = '#adb5bd';
        }
    }
    
    descriptionInput.addEventListener('input', updateDescCharCount);
    updateDescCharCount(); // Initial call
    
    // Auto-focus on page load
    window.addEventListener('load', function() {
        document.getElementById('role_name').focus();
    });
</script>

@endsection