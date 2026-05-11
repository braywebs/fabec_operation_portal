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
        background: green;
        color: white;
        cursor: pointer;
    }
</style>

<div class="container">

    <h1>Update User</h1>

    {{-- FIXED: Include user_id in the action URL --}}
    <form method="POST" action="/update_user/{{ $user->user_id }}">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user->user_id }}">

        <label>Email:</label>
        <input type="email" name="email" value="{{ $user->email }}" required>

        <label>Password:</label>
        <input type="password" name="password" placeholder="Leave blank to keep current password">

        <label>Role:</label>
        <select name="role" required>
            @foreach(['Admin', 'HR', 'SM', 'SE', 'FM', 'MM', 'IT', 'CEO', 'DAF', 'PO'] as $role)
                <option value="{{ $role }}" {{ isset($user->role_name) && $user->role_name == $role ? 'selected' : '' }}>
                    {{ $role }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn">Update User</button>
    </form>

</div>

@endsection