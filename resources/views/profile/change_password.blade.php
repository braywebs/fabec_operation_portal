@extends('layouts.app')

@section('content')
<style>
    .change-password-container {
        max-width: 600px;
        margin: 2rem auto;
        padding: 0 2rem;
    }

    .change-password-card {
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

    .password-input-wrapper {
        position: relative;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        padding-right: 45px;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-control.is-valid {
        border-color: #48bb78;
    }

    .form-control.is-invalid {
        border-color: #fc8181;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #a0aec0;
        cursor: pointer;
        padding: 5px;
        transition: color 0.3s ease;
    }

    .toggle-password:hover {
        color: #4a5568;
    }

    .text-muted {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.85rem;
        color: #6c757d;
    }

    /* ============================================================
       PASSWORD STRENGTH METER
    ============================================================ */
    .password-strength {
        margin-top: 0.75rem;
    }

    .strength-bar {
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }

    .strength-bar .bar {
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease, background 0.5s ease;
        width: 0%;
    }

    .strength-bar .bar.weak {
        width: 25%;
        background: #fc8181;
    }

    .strength-bar .bar.fair {
        width: 50%;
        background: #f6ad55;
    }

    .strength-bar .bar.good {
        width: 75%;
        background: #68d391;
    }

    .strength-bar .bar.strong {
        width: 100%;
        background: #48bb78;
    }

    .strength-text {
        font-size: 0.8rem;
        font-weight: 600;
    }

    .strength-text.weak { color: #fc8181; }
    .strength-text.fair { color: #f6ad55; }
    .strength-text.good { color: #68d391; }
    .strength-text.strong { color: #48bb78; }

    /* ============================================================
       PASSWORD REQUIREMENTS
    ============================================================ */
    .password-requirements {
        margin-top: 0.75rem;
        padding: 0.75rem 1rem;
        background: #f7fafc;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }

    .password-requirements ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .password-requirements li {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.25rem 0;
        font-size: 0.85rem;
        color: #718096;
        transition: color 0.3s ease;
    }

    .password-requirements li.valid {
        color: #48bb78;
    }

    .password-requirements li i {
        width: 18px;
        font-size: 0.8rem;
    }

    .password-requirements li .fa-check-circle {
        color: #48bb78;
    }

    .password-requirements li .fa-times-circle {
        color: #fc8181;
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

    .btn-warning {
        background: linear-gradient(135deg, #f6ad55 0%, #ed8936 100%);
        color: white;
    }

    .btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(246, 173, 85, 0.4);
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
        .change-password-container {
            padding: 0 1rem;
        }
        
        .change-password-card {
            padding: 1.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .action-buttons .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="change-password-container">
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

    <div class="change-password-card">
        <h3 class="card-title">
            <i class="fas fa-lock"></i> Change Password
        </h3>
        
        <form action="{{ route('profile.change_password.update') }}" method="POST" id="passwordForm">
            @csrf
            
            <!-- Current Password -->
            <div class="form-group">
                <label for="current_password"><i class="fas fa-key"></i> Current Password</label>
                <div class="password-input-wrapper">
                    <input type="password" name="current_password" id="current_password" 
                           class="form-control" placeholder="Enter your current password" required>
                    <button type="button" class="toggle-password" onclick="togglePasswordVisibility('current_password')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <!-- New Password -->
            <div class="form-group">
                <label for="password"><i class="fas fa-plus-circle"></i> New Password</label>
                <div class="password-input-wrapper">
                    <input type="password" name="password" id="password" 
                           class="form-control" placeholder="Enter new password" 
                           onkeyup="validatePassword(this.value)" required>
                    <button type="button" class="toggle-password" onclick="togglePasswordVisibility('password')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                
                <!-- Password Strength Meter -->
                <div class="password-strength" id="strengthMeter" style="display: none;">
                    <div class="strength-bar">
                        <div class="bar" id="strengthBar"></div>
                    </div>
                    <span class="strength-text" id="strengthText">Weak</span>
                </div>
                
                <!-- Password Requirements -->
                <div class="password-requirements" id="requirements">
                    <ul>
                        <li id="req-length">
                            <i class="fas fa-times-circle"></i> At least 4 characters
                        </li>
                        <li id="req-uppercase">
                            <i class="fas fa-times-circle"></i> At least one uppercase letter
                        </li>
                        <li id="req-lowercase">
                            <i class="fas fa-times-circle"></i> At least one lowercase letter
                        </li>
                        <li id="req-number">
                            <i class="fas fa-times-circle"></i> At least one number
                        </li>
                    </ul>
                </div>
                
                <small class="text-muted">Password must be at least 4 characters with letters and numbers.</small>
            </div>
            
            <!-- Confirm New Password -->
            <div class="form-group">
                <label for="password_confirmation"><i class="fas fa-check-circle"></i> Confirm New Password</label>
                <div class="password-input-wrapper">
                    <input type="password" name="password_confirmation" id="password_confirmation" 
                           class="form-control" placeholder="Confirm your new password" 
                           onkeyup="matchPassword()" required>
                    <button type="button" class="toggle-password" onclick="togglePasswordVisibility('password_confirmation')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <small id="confirmMessage" style="display: none; margin-top: 0.5rem; font-size: 0.85rem;"></small>
            </div>
            
            <div class="action-buttons">
                <button type="submit" class="btn btn-warning" id="submitBtn">
                    <i class="fas fa-sync-alt"></i> Update Password
                </button>
                <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    // ============================================================
    // TOGGLE PASSWORD VISIBILITY
    // ============================================================
    function togglePasswordVisibility(inputId) {
        const input = document.getElementById(inputId);
        const icon = input.nextElementSibling.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }

    // ============================================================
    // PASSWORD STRENGTH METER
    // ============================================================
    function validatePassword(password) {
        const meter = document.getElementById('strengthMeter');
        const bar = document.getElementById('strengthBar');
        const text = document.getElementById('strengthText');
        
        if (password.length === 0) {
            meter.style.display = 'none';
            return;
        }
        
        meter.style.display = 'block';
        
        // Check requirements
        const hasLength = password.length >= 4;
        const hasUppercase = /[A-Z]/.test(password);
        const hasLowercase = /[a-z]/.test(password);
        const hasNumber = /[0-9]/.test(password);
        
        // Update requirements list
        updateRequirement('req-length', hasLength);
        updateRequirement('req-uppercase', hasUppercase);
        updateRequirement('req-lowercase', hasLowercase);
        updateRequirement('req-number', hasNumber);
        
        // Calculate strength
        let score = 0;
        if (hasLength) score++;
        if (hasUppercase) score++;
        if (hasLowercase) score++;
        if (hasNumber) score++;
        
        // Update bar and text
        bar.className = 'bar';
        if (score <= 2) {
            bar.classList.add('weak');
            text.textContent = 'Weak';
            text.className = 'strength-text weak';
        } else if (score === 3) {
            bar.classList.add('fair');
            text.textContent = 'Fair';
            text.className = 'strength-text fair';
        } else if (score === 4) {
            bar.classList.add('good');
            text.textContent = 'Good';
            text.className = 'strength-text good';
        } else {
            bar.classList.add('strong');
            text.textContent = 'Strong';
            text.className = 'strength-text strong';
        }
    }

    function updateRequirement(id, isValid) {
        const element = document.getElementById(id);
        const icon = element.querySelector('i');
        
        if (isValid) {
            element.classList.add('valid');
            icon.className = 'fas fa-check-circle';
        } else {
            element.classList.remove('valid');
            icon.className = 'fas fa-times-circle';
        }
    }

    // ============================================================
    // CONFIRM PASSWORD MATCH
    // ============================================================
    function matchPassword() {
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('password_confirmation').value;
        const message = document.getElementById('confirmMessage');
        
        if (confirm.length === 0) {
            message.style.display = 'none';
            return;
        }
        
        message.style.display = 'block';
        
        if (password === confirm) {
            message.innerHTML = '<i class="fas fa-check-circle" style="color: #48bb78;"></i> Passwords match!';
            message.style.color = '#48bb78';
            document.getElementById('password_confirmation').classList.remove('is-invalid');
            document.getElementById('password_confirmation').classList.add('is-valid');
        } else {
            message.innerHTML = '<i class="fas fa-times-circle" style="color: #fc8181;"></i> Passwords do not match!';
            message.style.color = '#fc8181';
            document.getElementById('password_confirmation').classList.remove('is-valid');
            document.getElementById('password_confirmation').classList.add('is-invalid');
        }
    }

    // ============================================================
    // FORM SUBMIT VALIDATION
    // ============================================================
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('password_confirmation').value;
        
        if (password !== confirm) {
            e.preventDefault();
            alert('Passwords do not match!');
            return false;
        }
        
        if (password.length < 4) {
            e.preventDefault();
            alert('Password must be at least 4 characters long!');
            return false;
        }
    });
</script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

@endsection