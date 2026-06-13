<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Display a listing of all users
     * GET: /manage_users
     */
    public function index()
    {
        // Use Eloquent to load users with their roles
        $users = User::with('role')->orderBy('created_at', 'desc')->paginate(10);
        
        return view('dashboard.manage_users', compact('users'));
    }
    
    public function create()
    {
        // Fetch all roles from the database
        $roles = DB::table('roles')->get();
        
        // Return view with roles data
        return view('dashboard.add_user', compact('roles'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:4|confirmed',
            'role' => 'required|exists:roles,role_name',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Find the role_id from roles table
        $role = DB::table('roles')->where('role_name', $request->role)->first();
        
        if (!$role) {
            return redirect('/manage_users')->with('error', 'Role not found!');
        }

        // Handle profile picture upload
        $profilePicturePath = null;
        if ($request->hasFile('profile_picture')) {
            $profilePicturePath = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        // Insert user without employee_id
        DB::table('users')->insert([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $role->role_id,
            'profile_picture' => $profilePicturePath,
            'status' => 'Active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/manage_users')->with('success', 'User added successfully!');
    }

    public function edit($id)
    {
        $user = DB::table('users')->where('user_id', $id)->first();
        
        if (!$user) {
            return redirect('/manage_users')->with('error', 'User not found!');
        }
        
        // Fetch all roles for the dropdown
        $roles = DB::table('roles')->get();
        
        // Fetch the role name to display in the select dropdown
        if ($user->role_id) {
            $role = DB::table('roles')->where('role_id', $user->role_id)->first();
            $user->role_name = $role ? $role->role_name : null;
        }
        
        return view('dashboard.update_user', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        // First check if user exists using 'user_id'
        $existingUser = DB::table('users')->where('user_id', $id)->first();
        
        if (!$existingUser) {
            return redirect('/manage_users')->with('error', 'User not found!');
        }

        // Validate input
        $request->validate([
            'username' => 'required|string|max:100|unique:users,username,' . $id . ',user_id',
            'email' => 'required|email|unique:users,email,' . $id . ',user_id',
            'role' => 'required|exists:roles,role_name',
            'password' => 'nullable|min:4|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Find role_id from roles table
        $role = DB::table('roles')->where('role_name', $request->role)->first();
        
        if (!$role) {
            return redirect('/manage_users')->with('error', 'Role not found!');
        }

        // Prepare update data
        $updateData = [
            'username' => $request->username,
            'email' => $request->email,
            'role_id' => $role->role_id,
            'updated_at' => now(),
        ];

        // Update password only if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($existingUser->profile_picture) {
                Storage::disk('public')->delete($existingUser->profile_picture);
            }
            
            $updateData['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        // Update using 'user_id'
        DB::table('users')->where('user_id', $id)->update($updateData);

        return redirect('/manage_users')->with('success', 'User updated successfully!');
    }

    public function destroy($id)
    {
        // Check if user exists using 'user_id'
        $user = DB::table('users')->where('user_id', $id)->first();

        if (!$user) {
            return redirect('/manage_users')->with('error', 'User not found!');
        }

        // Prevent deleting yourself
        if (session('user_id') == $id) {
            return redirect('/manage_users')->with('error', 'You cannot delete your own account!');
        }

        // Delete profile picture if exists
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        // Delete using 'user_id'
        DB::table('users')->where('user_id', $id)->delete();

        return redirect('/manage_users')->with('success', 'User deleted successfully!');
    }

    public function show($id)
    {
        // Use 'user_id' instead of 'id'
        $user = DB::table('users')->where('user_id', $id)->first();
        
        // Load role name if needed
        if ($user && $user->role_id) {
            $role = DB::table('roles')->where('role_id', $user->role_id)->first();
            $user->role_name = $role ? $role->role_name : null;
        }

        if (!$user) {
            return redirect('/manage_users')->with('error', 'User not found!');
        }

        return view('dashboard.user_profile', compact('user'));
    }
}