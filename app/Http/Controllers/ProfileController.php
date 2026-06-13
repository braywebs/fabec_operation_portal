<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Employee;

class ProfileController extends Controller
{
    // Show profile page for logged-in user
    public function show()
    {
        // Get the authenticated user
        $user = Auth::user();
        
        // Fetch employee details based on user's email or user_id
        // Assuming employee table has email field that matches user's email
        $employee = Employee::where('email', $user->email)->first();
        
        // If employee not found by email, try by user_id
        if (!$employee) {
            $employee = Employee::where('user_id', $user->user_id)->first();
        }
        
        // If still no employee found, create a fallback with user data
        if (!$employee) {
            $employee = new Employee();
            $employee->fullname = $user->name;
            $employee->email = $user->email;
            $employee->phone = 'Not provided';
            $employee->gender = 'Not specified';
            $employee->department = 'Not assigned';
            $employee->position = 'Not assigned';
            $employee->salary = 0;
            $employee->dob = 'Not provided';
            $employee->id = $user->user_id;
        }
        
        return view('profile', compact('employee'));
    }
    
    // Show edit profile form
    public function edit($id)
    {
        // Check if user is editing their own profile or is admin
        $user = Auth::user();
        $employee = Employee::findOrFail($id);
        
        // Authorization: Allow if user is admin or editing their own profile
        if ($user->hasRole('Admin') || $employee->email === $user->email) {
            return view('edit-profile', compact('employee'));
        }
        
        abort(403, 'Unauthorized action.');
    }
    
    // Update profile
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        
        // Check authorization
        $user = Auth::user();
        if (!$user->hasRole('Admin') && $employee->email !== $user->email) {
            abort(403, 'Unauthorized action.');
        }
        
        // Validate input
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|string|in:male,female,other',
            'department' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'salary' => 'nullable|numeric|min:0',
            'dob' => 'nullable|date',
        ]);
        
        // Update employee record
        $employee->update($validated);
        
        // Also update the corresponding user record if email or name changed
        $user = User::where('email', $employee->getOriginal('email'))->first();
        if ($user) {
            $user->name = $validated['fullname'];
            $user->email = $validated['email'];
            $user->save();
        }
        
        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully!');
    }
    
    // Show change password form
    public function showChangePasswordForm()
    {
        return view('change-password');
    }
    
    // Update password
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);
        
        $user = Auth::user();
        
        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }
        
        // Update password
        $user->password = Hash::make($request->password);
        $user->save();
        
        return redirect()->route('profile.show')
            ->with('success', 'Password changed successfully!');
    }
    
    // Update password from admin panel (for other users)
    public function changeUserPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);
        
        $user->password = Hash::make($request->password);
        $user->save();
        
        return back()->with('success', 'Password has been reset successfully!');
    }
    
    // API endpoint to get profile data (for AJAX)
    public function getProfileData()
    {
        $user = Auth::user();
        $employee = Employee::where('email', $user->email)->first();
        
        return response()->json([
            'success' => true,
            'data' => $employee
        ]);
    }
}