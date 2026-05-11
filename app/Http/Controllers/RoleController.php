<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource (List all roles)
     */
    public function index()
    {
        // Get ALL roles from database with user counts
        $roles = Role::withCount('users')->orderBy('role_id')->get();
        
        return view('dashboard.manage_roles', compact('roles'));
    }

    /**
     * Show the form for creating a new role
     */
    public function create()
    {
        return view('dashboard.add_role');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'role_name' => 'required|unique:roles,role_name|max:50',
            'description' => 'nullable|string|max:255'
        ]);

        Role::create([
            'role_name' => $request->role_name,
            'description' => $request->description
        ]);

        return redirect()->route('roles.index')
                         ->with('success', 'Role "' . $request->role_name . '" added successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        // Check if role has any users assigned
        if($role->users()->count() > 0) {
            return redirect()->route('roles.index')
                             ->with('error', 'Cannot delete "' . $role->role_name . '" role because it has ' . $role->users()->count() . ' user(s) assigned!');
        }
        
        $roleName = $role->role_name;
        $role->delete();
        
        return redirect()->route('roles.index')
                         ->with('success', 'Role "' . $roleName . '" deleted successfully!');
    }
}