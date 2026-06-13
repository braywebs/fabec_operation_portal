<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;  
use App\Http\Controllers\UserController; 
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\DB;

/* =========================================== */
/* PUBLIC ROUTES (No authentication required) */
/* =========================================== */

/* Root route - redirects to login if not authenticated */
Route::get('/', function () {
    // If user is logged in, send to their dashboard
    if (Auth::check()) {
        $user = Auth::user();
        $role = $user->role->role_name ?? 'user';
        
        // Redirect based on role
        switch ($role) {
            case 'admin':
                return redirect('/admin');
            case 'hq':
                return redirect('/hq_index');
            case 'sm':
                return redirect('/sm');
            case 'ceo':
                return redirect('/ceo');
            case 'it':
                return redirect('/hq_home');
            case 'gm':
                return redirect('/hq_home');
            case 'po':
                return redirect('/hq_home');
            case 'fm':
                return redirect('/hq_home');
            default:
                return redirect('/fm_home');
        }
    }
    
    // Not logged in - show login page
    return redirect('/login');
});

/* Authentication Routes (Public) */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// PROTECTED ROUTES (Authentication required) 
// Apply auth middleware to all routes below 
Route::middleware(['auth'])->group(function () {
    
    /* Dashboard Views */
    Route::get('/nsw', function () {
        return view('dashboard.nsw_home');
    })->name('nsw.home');
    
    Route::get('/admin', function () {
        return view('dashboard.admin_home');
    })->name('admin.dashboard');
    
    Route::get('/hq', function () {
        return view('dashboard.hq_home');
    })->name('hq.dashboard');
    
    Route::get('/sm', function () {
        return view('dashboard.sm_home');
    })->name('sm.dashboard');
    
    Route::get('/ceo', function () {
        return view('dashboard.ceo_home');
    })->name('ceo.dashboard');
    
    /* Profile Routes */
    Route::get('/layouts/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/edit_employee/{id}', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/update_employee/{id}', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/change_password', [ProfileController::class, 'showChangePasswordForm'])->name('change.password');
    Route::post('/change_password', [ProfileController::class, 'changePassword'])->name('change.password.update');
    
    /* Cash Request Routes */
    Route::get('/track_requests', [RequestController::class, 'track'])->name('track_requests');
    Route::get('/requests/statistics', [RequestController::class, 'statistics'])->name('requests.statistics');
    Route::resource('requests', RequestController::class);
    Route::post('/requests/{id}/approve', [RequestController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{id}/reject', [RequestController::class, 'reject'])->name('requests.reject');
    Route::post('/requests/{id}/process', [RequestController::class, 'process'])->name('requests.process');
    Route::post('/requests/{id}/cancel', [RequestController::class, 'cancel'])->name('requests.cancel');
    Route::post('/requests', [RequestController::class, 'store'])->name('requests.store');
    
    /* HQ Additional Routes */
    Route::get('/hq_request_operation', function () {
        return view('dashboard.hq_request_operation');
    })->name('hq.request_operation');
    
    Route::get('/hq_request_list', function () {
        return view('dashboard.hq_request_list');
    })->name('hq.request_list');
    
    Route::get('/hq_index', function () {
        return view('dashboard.hq_index');
    })->name('hq.index');

     Route::get('/hq_home', function () {
        return view('dashboard.hq_home');
    })->name('hq.home');
    
    Route::get('/cash_request', [RequestController::class, 'create'])->name('cash_request.create');
    Route::get('/view_requests', [RequestController::class, 'index'])->name('view_requests');
    
    /* SM Additional Routes */
    Route::get('/sm_request_operation', function () {
        return view('dashboard.sm_request_operation');
    })->name('sm.request_operation');
    
    /* CEO Additional Routes */
    Route::get('/ceo_request_operation', function () {
        return view('dashboard.ceo_request_operation');
    })->name('ceo.request_operation');
    
    Route::get('/ceo_request_list', function () {
        return view('dashboard.ceo_request_list');
    })->name('ceo.request_list');
    
    /* Admin Additional Routes */
    Route::get('/manage_cash_requests', function () {
        return view('dashboard.manage_cash_requests');
    })->name('admin.cash_requests');
  

    /* ROLE-BASED ROUTES (Auth + specific roles)  */
   
    /* Employee Management (Admin, HR only) */
    Route::middleware(['role:Admin,HR'])->group(function () {
        Route::get('/manage_employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/add_employee', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/add_employee', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/update_employee/{id}', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/update_employee/{id}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::delete('/delete_employee/{id}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
        Route::get('/layouts/profile/{id}', [EmployeeController::class, 'show'])->name('employees.show');
    });
    
    /* User Management (Admin only) */
    Route::middleware(['role:Admin'])->group(function () {
        Route::get('/manage_users', [UserController::class, 'index'])->name('users.index');
        Route::get('/add_user', [UserController::class, 'create'])->name('users.create');
        Route::post('/add_user', [UserController::class, 'store'])->name('users.store');
        Route::get('/update_user/{id}', [UserController::class, 'edit'])->name('users.edit');
        Route::post('/update_user/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/delete_user/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/user_profile/{id}', [UserController::class, 'show'])->name('users.show');
        
        /* Role Management (Admin only) */
        Route::get('/manage_roles', [RoleController::class, 'index'])->name('manage_roles');
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

        Route::get('/manage-cash-requests', [RequestController::class, 'adminIndex'])->name('manage_cash_requests');
        Route::get('/manage_cash_requests', [RequestController::class, 'adminIndex'])->name('admin.cash_requests');
    });
});

/* FALLBACK ROUTE (Redirect to login) */
Route::fallback(function () {
    return redirect('/login');
});