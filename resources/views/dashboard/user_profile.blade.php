@extends('layouts.admin')

@section('content')

<style>
    .container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .back-button {
        display: inline-block;
        margin-bottom: 1.5rem;
        padding: 0.5rem 1.5rem;
        background: #6c757d;
        color: white;
        border-radius: 4px;
        text-decoration: none;
        transition: 0.3s ease;
        font-size: 0.9rem;
    }

    .back-button:hover {
        background: #5a6268;
        transform: scale(1.02);
    }

    .profile-header {
        display: flex;
        align-items: center;
        gap: 2rem;
        padding: 2rem;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 2rem;
        border: 1px solid #dee2e6;
    }

    .profile-image {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #007acc;
    }

    .profile-image-placeholder {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: #e0e0e0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
        border: 4px solid #007acc;
        color: #6c757d;
    }

    .profile-name {
        font-size: 1.8rem;
        font-weight: bold;
        color: #2c3e50;
        margin: 0;
    }

    .profile-role {
        font-size: 1.1rem;
        color: #007acc;
        margin: 0.3rem 0;
    }

    .profile-status {
        display: inline-block;
        padding: 0.3rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: bold;
        margin-top: 0.5rem;
    }

    .status-active {
        background: #d4edda;
        color: #155724;
    }

    .status-inactive {
        background: #f8d7da;
        color: #721c24;
    }

    .status-suspended {
        background: #fff3cd;
        color: #856404;
    }

    .details-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-top: 1.5rem;
    }

    .detail-card {
        background: #f8f9fa;
        padding: 1.2rem;
        border-radius: 6px;
        border-left: 4px solid #007acc;
    }

    .detail-card.full-width {
        grid-column: 1 / -1;
    }

    .detail-label {
        font-size: 0.85rem;
        color: #6c757d;
        text-transform: uppercase;
        font-weight: bold;
        margin-bottom: 0.3rem;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 1.1rem;
        color: #2c3e50;
        font-weight: 500;
        word-break: break-all;
    }

    .detail-value.email {
        color: #007acc;
    }

    .detail-value.role {
        color: #9b59b6;
    }

    .detail-value.date {
        color: #6c757d;
    }

    /* ========================================== */
    /* IMPROVED ACTION BUTTONS STYLING */
    /* ========================================== */
    .action-buttons {
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid #dee2e6;
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .btn {
        padding: 0.7rem 2.5rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.95rem;
        font-weight: 600;
        color: white;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        min-width: 140px;
        letter-spacing: 0.3px;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .btn:active {
        transform: translateY(0px);
    }

    /* Edit Button - Blue */
    .btn-edit {
        background: linear-gradient(135deg, #3498db, #2980b9);
        border: 1px solid #2980b9;
    }

    .btn-edit:hover {
        background: linear-gradient(135deg, #2980b9, #1a6d9b);
        box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
    }

    /* Delete Button - Red */
    .btn-delete {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        border: 1px solid #c0392b;
    }

    .btn-delete:hover {
        background: linear-gradient(135deg, #c0392b, #a93226);
        box-shadow: 0 4px 12px rgba(231, 76, 60, 0.4);
    }

    /* Back Button - Gray */
    .btn-back {
        background: linear-gradient(135deg, #95a5a6, #7f8c8d);
        border: 1px solid #7f8c8d;
    }

    .btn-back:hover {
        background: linear-gradient(135deg, #7f8c8d, #6c7a7b);
        box-shadow: 0 4px 12px rgba(127, 140, 141, 0.4);
    }

    /* Button Icons */
    .btn .icon {
        font-size: 1.1rem;
    }

    /* Delete button form styling */
    .btn-delete-form {
        display: inline-block;
        margin: 0;
    }

    /* Button container for better alignment */
    .button-group {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container {
            padding: 1rem;
            margin: 1rem;
        }

        .profile-header {
            flex-direction: column;
            text-align: center;
            padding: 1.5rem;
        }

        .profile-image,
        .profile-image-placeholder {
            width: 100px;
            height: 100px;
        }

        .profile-name {
            font-size: 1.5rem;
        }

        .details-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .detail-card.full-width {
            grid-column: 1;
        }

        .action-buttons {
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .button-group {
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .btn {
            width: 100%;
            max-width: 250px;
            padding: 0.7rem 1.5rem;
        }

        .btn-delete-form {
            width: 100%;
            display: flex;
            justify-content: center;
        }
    }

    @media (min-width: 769px) and (max-width: 1024px) {
        .btn {
            padding: 0.7rem 2rem;
            min-width: 120px;
        }
    }

    @media print {
        .action-buttons,
        .back-button {
            display: none !important;
        }
    }
</style>

<div class="container">
    <!-- Back Button -->
    <a href="{{ route('users.index') }}" class="back-button">
        <span class="icon">←</span> Back to Users
    </a>

    <!-- User Profile Header -->
    <div class="profile-header">
        @if($user->profile_picture)
            <img src="{{ Storage::url($user->profile_picture) }}" 
                 alt="{{ $user->username }}" 
                 class="profile-image">
        @else
            <div class="profile-image-placeholder">
                👤
            </div>
        @endif

        <div>
            <h1 class="profile-name">{{ $user->username }}</h1>
            <p class="profile-role">
                @if($user->role)
                    {{ $user->role->role_name ?? $user->role->name ?? 'No Role' }}
                @else
                    No Role Assigned
                @endif
            </p>
            <span class="profile-status 
                @if($user->status == 'Active') status-active
                @elseif($user->status == 'Inactive') status-inactive
                @elseif($user->status == 'Suspended') status-suspended
                @else status-inactive
                @endif">
                {{ $user->status ?? 'Inactive' }}
            </span>
        </div>
    </div>

    <!-- User Details -->
    <h3 style="color: #2c3e50; margin-bottom: 1rem;">User Information</h3>
    <div class="details-grid">
        <!-- User ID -->
        <div class="detail-card">
            <div class="detail-label">User ID</div>
            <div class="detail-value">#{{ $user->user_id ?? $user->id }}</div>
        </div>

        <!-- Username -->
        <div class="detail-card">
            <div class="detail-label">Username</div>
            <div class="detail-value">{{ $user->username }}</div>
        </div>

        <!-- Email -->
        <div class="detail-card">
            <div class="detail-label">Email Address</div>
            <div class="detail-value email">
                <a href="mailto:{{ $user->email }}" style="color: #007acc; text-decoration: none;">
                    {{ $user->email }}
                </a>
            </div>
        </div>

        <!-- Role -->
        <div class="detail-card">
            <div class="detail-label">Role</div>
            <div class="detail-value role">
                @if($user->role)
                    {{ $user->role->role_name ?? $user->role->name ?? 'N/A' }}
                @else
                    <span style="color: #e74c3c;">No Role Assigned</span>
                @endif
            </div>
        </div>

        <!-- Status -->
        <div class="detail-card">
            <div class="detail-label">Status</div>
            <div class="detail-value">
                <span class="profile-status 
                    @if($user->status == 'Active') status-active
                    @elseif($user->status == 'Inactive') status-inactive
                    @elseif($user->status == 'Suspended') status-suspended
                    @else status-inactive
                    @endif">
                    {{ $user->status ?? 'Inactive' }}
                </span>
            </div>
        </div>

        <!-- Created At -->
        <div class="detail-card">
            <div class="detail-label">Joined Date</div>
            <div class="detail-value date">
                {{ $user->created_at ? $user->created_at->format('F d, Y') : 'N/A' }}
            </div>
        </div>

        <!-- Created At (Time) -->
        <div class="detail-card">
            <div class="detail-label">Joined Time</div>
            <div class="detail-value date">
                {{ $user->created_at ? $user->created_at->format('h:i A') : 'N/A' }}
            </div>
        </div>

        <!-- Last Updated -->
        <div class="detail-card">
            <div class="detail-label">Last Updated</div>
            <div class="detail-value date">
                {{ $user->updated_at ? $user->updated_at->format('F d, Y h:i A') : 'N/A' }}
            </div>
        </div>

        <!-- Full Details (if available) -->
        @if(isset($user->bio) || isset($user->description) || isset($user->about))
        <div class="detail-card full-width">
            <div class="detail-label">About / Bio</div>
            <div class="detail-value">
                {{ $user->bio ?? $user->description ?? $user->about ?? 'No additional information provided.' }}
            </div>
        </div>
        @endif

        <!-- Additional Information -->
        @if(isset($user->phone) || isset($user->address))
        <div class="detail-card full-width">
            <div class="detail-label">Contact Information</div>
            <div class="detail-value">
                @if(isset($user->phone))
                    <div>📞 {{ $user->phone }}</div>
                @endif
                @if(isset($user->address))
                    <div>📍 {{ $user->address }}</div>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- Action Buttons - Clearly Arranged -->
    <div class="action-buttons">
        <div class="button-group">
            <!-- Edit Button -->
            <a href="{{ route('users.edit', $user->user_id ?? $user->id) }}" class="btn btn-edit">
                <span class="icon">✏️</span> Edit User
            </a>
            
            <!-- Delete Button -->
            <form method="POST" 
                  action="{{ route('users.destroy', $user->user_id ?? $user->id) }}" 
                  onsubmit="return confirm('⚠️ Are you sure you want to delete this user? This action cannot be undone!')" 
                  class="btn-delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-delete">
                    <span class="icon">🗑️</span> Delete User
                </button>
            </form>

            <!-- Back Button -->
            <a href="{{ route('users.index') }}" class="btn btn-back">
                <span class="icon">←</span> Back to List
            </a>
        </div>
    </div>
</div>

@endsection