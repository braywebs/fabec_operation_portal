<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        // If already logged in, redirect to dashboard
        if (Auth::check()) {
            return $this->redirectBasedOnRole();
        }
        
        return view('auth.login');
    }
    
    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole();
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    
    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }

    /**
     * Redirect user based on their role
     */
    protected function redirectBasedOnRole()
    {
        $user = Auth::user();
        
        // Check if user has a role assigned
        if (!$user || !$user->role) {
            Auth::logout();
            return redirect('/login')->withErrors([
                'email' => 'No role assigned. Contact administrator.'
            ]);
        }

        // Get role name
        $role = strtolower(trim($user->role->role_name));
        
        // Log for debugging
        \Log::info('User logged in', [
            'email' => $user->email,
            'role' => $role
        ]);
        
        // Redirect based on role
        switch ($role) {
            case 'admin':
                return redirect('/admin');
            case 'ceo':
                return redirect('/ceo_index');
            case 'daf':
                return redirect('/ceo_index');
            case 'hq':
                return redirect('/hq_index');
            case 'sm':
                return redirect('/hq_index');
            case 'se':
                return redirect('/hq_index');            
            case 'it':
                return redirect('/hq_index');
            case 'hr':
                return redirect('/hq_index');
            case 'gm':
                return redirect('/hq_index');
            case 'po':
                return redirect('/hq_index');
            case 'fm':
                return redirect('/fm_index');    
            default:
                return redirect('/login');
        }
    }
}