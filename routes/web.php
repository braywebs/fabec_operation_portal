<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;  
use App\Http\Controllers\UserController; 
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CashRequestController;
use Illuminate\Support\Facades\DB;


Route::get('/register', [AuthController::class , 'showRegister'])->name('show.register');
Route::get('/login', [AuthController::class , 'showLogin'])->name('show.login');

Route::post('/register', [AuthController::class , 'register'])->name('register');
Route::post('/login', [AuthController::class , 'login'])->name('login');

Route::post('/logout', [AuthController::class , 'logout'])->name('logout');

// Show all employees
Route::get('/manage_employees', [EmployeeController::class , 'index']);
// Show add form
Route::get('/add_employee', [EmployeeController::class , 'create']);
// Store new employee
Route::post('/add_employee', [EmployeeController::class , 'store']);
// Show edit form
Route::get('/update_employee/{id}', [EmployeeController::class , 'edit']);
// Update employee
Route::put('/update_employee/{id}', [EmployeeController::class , 'update']);
// Delete employee
Route::delete('/delete_employee/{id}', [EmployeeController::class , 'destroy']);
// Show employee profile
Route::get('/layouts/profile/{id}', [EmployeeController::class , 'show']);


Route::resource('requests', RequestController::class);
Route::post('/requests', [RequestController::class , 'store'])->name('requests.store');



Route::middleware(['auth', 'role:admin,hq,sm,ceo'])->group(function () {
    Route::get('/layouts/profile', [EmployeeController::class , 'profile'])->name('profile');
});


Route::get('/home', function () {
    return view('dashboard.default');
});

Route::get('/admin', function () {
    return view('dashboard.admin_home');
})->name('admin');

Route::get('/manage_cash_requests', function () {
    return view('dashboard.manage_cash_requests');
});

/*  User Management Routes  */
// List all users
Route::get('/manage_users', [UserController::class, 'index'])->name('users.index');
// Show add user form
Route::get('/add_user', [UserController::class, 'create'])->name('users.create');
// Store new user
Route::post('/add_user', [UserController::class, 'store'])->name('users.store');
// Show edit user form
Route::get('/update_user/{id}', [UserController::class, 'edit'])->name('users.edit');
// Update user
Route::post('/update_user/{id}', [UserController::class, 'update'])->name('users.update');
// Delete user
Route::delete('/delete_user/{id}', [UserController::class, 'destroy'])->name('users.destroy');
// View single user profile
Route::get('/user_profile/{id}', [UserController::class, 'show'])->name('users.show');





Route::get('/change_password', function () {
    return view('dashboard.change_password');
});




Route::get('/nsw', function () {
    return view('dashboard.nsw_home');
});

Route::get('/cash_request_operations', function () {
    return view('dashboard.cash_request_operations');
});




Route::get('/hq', function () {
    return view('dashboard.hq_home');
})->name('hq');

Route::get('/hq_request_operation', function () {
    return view('dashboard.hq_request_operation');
});

Route::get('/hq_request_list', function () {
    return view('dashboard.hq_request_list');
});



Route::get('/sm', function () {
    return view('dashboard.sm_home');
});

Route::get('/sm_request_operation', function () {
    return view('dashboard.sm_request_operation');
});




Route::get('/ceo', function () {
    return view('dashboard.ceo_home');
});

Route::get('/ceo_request_operation', function () {
    return view('dashboard.ceo_request_operation');
});




Route::get('/ceo_request_list', function () {
    return view('dashboard.ceo_request_list');
});

Route::get('/ceo_request_list', function () {
    return view('dashboard.ceo_request_list');
});

Route::get('/track_requests', function () {
    return view('dashboard.track_requests');
});

Route::get('/cash_request', [CashRequestController::class, 'create']);
Route::post('/cash_request', [CashRequestController::class, 'store']);


// Role routes
Route::get('/manage_roles', [RoleController::class, 'index'])->name('manage_roles');
Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');