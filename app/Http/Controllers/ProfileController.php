<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Show profile page for logged-in user
     */
    public function show()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }
        
        return view('profile.show', compact('user'));
    }
    
    /**
     * Show edit profile form
     */
    public function edit($id)
    {
        $user = Auth::user();
        $editUser = User::findOrFail($id);
        
        // Only allow users to edit their own profile
        if ($editUser->user_id !== $user->user_id) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('profile.edit', compact('editUser'));
    }
    
    /**
     * Update profile information
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $authUser = Auth::user();
        
        // Check authorization
        if ($user->user_id !== $authUser->user_id) {
            abort(403, 'Unauthorized action.');
        }
        
        // Validate input
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id . ',user_id',
        ]);
        
        $user->update($validated);
        
        return redirect()->route('profile.show')
            ->with('success', 'Profile updated successfully!');
    }
    
    /**
     * Show change password form
     */
    public function showChangePasswordForm()
    {
        return view('profile.change_password');
    }
    
    /**
     * Update password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:4|confirmed',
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
    
    /**
     * Update profile picture
     */
    public function updatePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $user = Auth::user();
        
        // Delete old profile picture if exists
        if ($user->profile_picture) {
            $oldPath = storage_path('app/public/' . $user->profile_picture);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }
        
        // Upload new profile picture
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            
            // Generate unique filename with folder path
            $filename = 'profile_pictures/' . time() . '_' . $user->user_id . '.' . $file->getClientOriginalExtension();
            
            // Store the file
            $file->storeAs('public', $filename);
            
            // Update user record with full path
            $user->profile_picture = $filename;
            $user->save();
        }
        
        // Redirect back to edit page with success message
        return redirect()->route('profile.edit', $user->user_id)
            ->with('success', 'Profile picture updated successfully!');
    }
    
    /**
     * Update password from admin panel (for other users)
     */
    public function changeUserPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'password' => 'required|string|min:4|confirmed',
        ]);
        
        $user->password = Hash::make($request->password);
        $user->save();
        
        return back()->with('success', 'Password has been reset successfully!');
    }
    
    /**
     * API endpoint to get profile data (for AJAX)
     */
    public function getProfileData()
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'user_id' => $user->user_id,
                'username' => $user->username,
                'email' => $user->email,
                'profile_picture' => $user->profile_picture ? asset('storage/' . $user->profile_picture) : null,
                'status' => $user->status,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]
        ]);
    }
}