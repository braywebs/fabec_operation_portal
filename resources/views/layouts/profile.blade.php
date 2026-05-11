@extends('layouts.admin')

@section('content')

<style>
    .profile-container {
        max-width: 800px;
        margin: 40px auto;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        padding: 40px;
        animation: fadeIn 0.5s ease-in-out;
    }

    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .profile-header h2 {
        margin: 0;
        color: #007acc;
        font-size: 28px;
    }

    .profile-header p {
        color: #777;
        font-size: 14px;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px 40px;
        margin-top: 30px;
    }

    .profile-item {
        display: flex;
        flex-direction: column;
    }

    .profile-item label {
        font-weight: bold;
        color: #555;
        margin-bottom: 5px;
        font-size: 14px;
    }

    .profile-item span {
        background: #f4f8fb;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 15px;
        color: #333;
    }

    .profile-actions {
        text-align: center;
        margin-top: 35px;
    }

    .btn-edit {
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        background: linear-gradient(90deg, #007acc, #005f99);
        color: white;
        transition: 0.3s ease;
    }

    .btn-edit:hover {
        background: linear-gradient(90deg, #005f99, #007acc);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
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
    }
</style>

<div class="profile-container">

    <div class="profile-header">
        <h2>{{ $employee->fullname }}</h2>
        <p>Employee Profile Information</p>
    </div>

    <div class="profile-grid">

        <div class="profile-item">
            <label>Email</label>
            <span>{{ $employee->email }}</span>
        </div>

        <div class="profile-item">
            <label>Phone</label>
            <span>{{ $employee->phone }}</span>
        </div>

        <div class="profile-item">
            <label>Gender</label>
            <span>{{ ucfirst($employee->gender) }}</span>
        </div>

        <div class="profile-item">
            <label>Department</label>
            <span>{{ $employee->department }}</span>
        </div>

        <div class="profile-item">
            <label>Position</label>
            <span>{{ $employee->position }}</span>
        </div>

        <div class="profile-item">
            <label>Salary</label>
            <span>TZS {{ number_format($employee->salary) }}</span>
        </div>

        <div class="profile-item">
            <label>Date of Birth</label>
            <span>{{ $employee->dob }}</span>
        </div>

    </div>

    <div class="profile-actions">
        <a href="{{ url('edit_employee/'.$employee->id) }}" class="btn-edit">
            Edit Profile
        </a>
    </div>

</div>

@endsection