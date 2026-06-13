<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if user has role assigned
        if (!$user->role) {
            abort(403, 'No role assigned to this user.');
        }

        // Get user's role name and convert to lowercase for comparison
        $userRole = strtolower(trim($user->role->role_name));
        
        // Convert required roles to lowercase for comparison
        $requiredRoles = array_map(function($role) {
            return strtolower(trim($role));
        }, $roles);
        
        // CHECK ROLE (case-insensitive)
        if (in_array($userRole, $requiredRoles)) {
            return $next($request);
        }

        // Redirect unauthorized users based on their original role
        $originalRole = $user->role->role_name;
        
        switch (strtolower($originalRole)) {
            case 'admin':
                return redirect('/admin')->with('error', 'You do not have permission to access this page.');
            case 'hq':
                return redirect('/hq')->with('error', 'You do not have permission to access this page.');
            case 'it':
                return redirect('/hq_home')->with('error', 'You do not have permission to access this page.');
            case 'sm':
                return redirect('/sm')->with('error', 'You do not have permission to access this page.');
            case 'ceo':
                return redirect('/ceo')->with('error', 'You do not have permission to access this page.');
            default:
                return redirect('/nsw')->with('error', 'You do not have permission to access this page.');
        }
    }
}