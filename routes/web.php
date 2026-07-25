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
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\HQApprovalController;
use App\Http\Controllers\CEOController;
use App\Http\Controllers\FMController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\DB;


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
                return redirect('/hq_index');
            case 'se':
                return redirect('/hq_index');
            case 'ceo':
                return redirect('/ceo_index');
            case 'daf': 
                return redirect('/ceo_index');    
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
    
    // Not logged in - show login page
    return redirect('/login');
});

/* Authentication Routes (Public) */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// PROTECTED ROUTES (Authentication required)  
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

    Route::get('/hr', function () {
        return view('dashboard.hq_index');
    })->name('hq_dashboard');  

    Route::get('/sm', function () {
        return view('dashboard.sm_index');
    })->name('sm_dashboard');  

    Route::get('/se', function () {
        return view('dashboard.se_index');
    })->name('se_dashboard');  

    Route::get('/ceo', function () {
        return view('dashboard.ceo_index');
    })->name('ceo.dashboard');

    Route::get('/fm', function () {
        return view('dashboard.fm_index');
    })->name('fm.dashboard');

    Route::get('/daf', function () {
        return view('dashboard.ceo_index');
    })->name('ceo.dashboard');
    



    // ============================================================
    // HOME & DASHBOARD ROUTES
    // ============================================================

    // Home redirect
    Route::get('/', function () {
        return redirect()->route('login');
    })->name('home');

    // Main Dashboard
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

    // ============================================================
    // APPROVAL ROUTES (General)
    // ============================================================
    Route::middleware(['auth'])->group(function () {
        
        // Main request list
        Route::get('/request_list', [ApprovalController::class, 'requestList'])
            ->name('request_list');
        
        // View request details for approval
        Route::get('/approval/{id}', [ApprovalController::class, 'showDetails'])
            ->name('approval.show');
        
        // Process approval/rejection (AJAX)
        Route::post('/approval/process', [ApprovalController::class, 'processApproval'])
            ->name('approval.process');
        
        // Legacy HQ Approval routes (if needed)
        Route::get('/hq-approval/show', [HQApprovalController::class, 'show'])
            ->name('hq-approval.show');
        
        Route::get('/hq-approval/{request_id}', [HQApprovalController::class, 'show'])
            ->name('hq-approval.show.param');
        
        Route::post('/hq-approval/process', [HQApprovalController::class, 'process'])
            ->name('hq-approval.process');
    });

    
    // CEO & DAF ROUTES
    Route::middleware(['auth'])->group(function () {
        
        // CEO Dashboard
        Route::get('/ceo/dashboard', [CEOController::class, 'index'])->name('ceo.dashboard');
        Route::get('/ceo', [CEOController::class, 'index'])->name('ceo.index');
        Route::get('/daf', [CEOController::class, 'index'])->name('daf.dashboard');
        
        // CEO Request List
        Route::get('/ceo/requests', [CEOController::class, 'requestList'])->name('ceo.request_list');
        
        // CEO Show Request Details
        Route::get('/ceo/request/{requestId}', [CEOController::class, 'show'])->name('ceo.show');
        
        // CEO Approve (AJAX)
        Route::post('/ceo/approve', [CEOController::class, 'approve'])->name('ceo.approve');
        
        // CEO Reject (AJAX)
        Route::post('/ceo/reject', [CEOController::class, 'reject'])->name('ceo.reject');
        
        // CEO Statistics (AJAX)
        Route::get('/ceo/statistics', [CEOController::class, 'getStatistics'])->name('ceo.statistics');
        
        // CEO Request Details (AJAX)
        Route::get('/ceo/request/{requestId}/details', [CEOController::class, 'getRequestDetails'])->name('ceo.request.details');
        
        // CEO Pending Requests (AJAX)
        Route::get('/ceo/pending', [CEOController::class, 'getPendingRequests'])->name('ceo.pending');

    });

   
    // FM ROUTES (Finance Manager)
    Route::middleware(['auth'])->group(function () {
        
        // Legacy /fm_index redirect
        Route::get('/fm_index', [FMController::class, 'index'])->name('fm.legacy.index');
        
        // FM Routes with finance prefix
        Route::prefix('finance')->name('finance.')->group(function () {
            
            // FM Dashboard
            Route::get('/fm-dashboard', [FMController::class, 'index'])->name('fm.dashboard');
            Route::get('/fm', [FMController::class, 'index'])->name('fm.index');
            
            // FM Request List
            Route::get('/fm-requests', [FMController::class, 'requestList'])->name('fm.requests');
            
            // FM Request Details
            Route::get('/fm-request/{requestId}', [FMController::class, 'show'])->name('fm.show');
            
            // AJAX Endpoints
            Route::get('/fm-statistics', [FMController::class, 'getStatistics'])->name('fm.statistics');



            // Operations Support Page
            // Option A: Using underscore (matches your link)
            Route::get('/fabec/operations_support', function () {
                return view('layouts.operations_support');
            })->name('fabec.operations');

            // Option B: Also add hyphen version as fallback
            Route::get('/fabec/operations-support', function () {
                return view('layouts.operations_support');
            })->name('fabec.operations.hyphen');

            // Contact Page
            Route::get('/fabec/contact', function () {
                return view('layouts.contact');
            })->name('fabec.contact');
            });
        
        // Alternative: Shorter URLs
        Route::prefix('fm')->name('fm.')->group(function () {
            
            Route::get('/dashboard', [FMController::class, 'index'])->name('dashboard');
            Route::get('/requests', [FMController::class, 'requestList'])->name('requests');
            Route::get('/request/{requestId}', [FMController::class, 'show'])->name('show');
            Route::get('/statistics', [FMController::class, 'getStatistics'])->name('statistics');
            
        });
    });




        // REPORT ROUTES
        Route::prefix('reports')->name('reports.')->middleware(['auth'])->group(function () {
            
            // Report Dashboard - Main page
            Route::get('/', [ReportController::class, 'index'])->name('index');
            
            // Preview Report
            Route::get('/preview/{reportType}', [ReportController::class, 'preview'])->name('preview');
            
            // Generate PDF
            Route::get('/pdf/{reportType}', [ReportController::class, 'generatePDF'])->name('pdf');
            
            // Export to Excel
            Route::get('/excel/{reportType}', [ReportController::class, 'exportExcel'])->name('excel');
            
            // Export to CSV
            Route::get('/csv/{reportType}', [ReportController::class, 'exportCSV'])->name('csv');
            
            // Print Report
            Route::get('/print/{reportType}', [ReportController::class, 'printReport'])->name('print');
            
            // AJAX: Get report data
            Route::get('/data/{reportType}', [ReportController::class, 'getReportData'])->name('data');
            
            // AJAX: Refresh statistics
            Route::get('/statistics', [ReportController::class, 'getStatistics'])->name('statistics');
            
            // Schedule Report (Admin only)
            Route::post('/schedule', [ReportController::class, 'schedule'])->name('schedule')
                ->middleware(['role:Admin,Super Admin']);
            
            // View Scheduled Reports (Admin only)
            Route::get('/scheduled', [ReportController::class, 'scheduledReports'])->name('scheduled')
                ->middleware(['role:Admin,Super Admin']);
            
            // Delete Scheduled Report (Admin only)
            Route::delete('/schedule/{id}', [ReportController::class, 'deleteSchedule'])->name('schedule.delete')
                ->middleware(['role:Admin,Super Admin']);
            
            // Download Scheduled Report
            Route::get('/download/{id}', [ReportController::class, 'downloadScheduled'])->name('download');
            
            // Email Report
            Route::post('/email', [ReportController::class, 'emailReport'])->name('email');
            
        });


    // REQUEST ROUTES (General - if you have RequestController)
    Route::prefix('requests')->name('requests.')->middleware(['auth'])->group(function () {
        
        // View All Requests
        Route::get('/', [RequestController::class, 'index'])->name('index');
        
        // Create Request
        Route::get('/create', [RequestController::class, 'create'])->name('create');
        Route::post('/store', [RequestController::class, 'store'])->name('store');
        
        // View Request
        Route::get('/{requestId}', [RequestController::class, 'show'])->name('show');
        
        // Edit Request
        Route::get('/{requestId}/edit', [RequestController::class, 'edit'])->name('edit');
        Route::put('/{requestId}', [RequestController::class, 'update'])->name('update');
        
        // Delete Request
        Route::delete('/{requestId}', [RequestController::class, 'destroy'])->name('destroy');
        
        // Track Request
        Route::get('/track/{requestId}', [RequestController::class, 'track'])->name('track');
        
        // Request Statistics (AJAX)
        Route::get('/statistics', [RequestController::class, 'getStatistics'])->name('statistics');
        
    });

    // LEGACY REDIRECT ROUTES
    Route::get('/ceo_index', function () {
        return redirect()->route('ceo.dashboard');
    })->middleware('auth')->name('ceo.legacy.index');

    
    // FALLBACK ROUTE (404)
    Route::fallback(function () {
        return view('errors.404');
    });


  
    /* Profile Routes */
    Route::prefix('profile')->group(function () {
        // View profile page
        Route::get('/', [ProfileController::class, 'show'])->name('profile.show');
        
        // Edit profile form
        Route::get('/{id}/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        
        // Update profile
        Route::put('/{id}', [ProfileController::class, 'update'])->name('profile.update');
        
        // Change password form (GET)
        Route::get('/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('profile.change_password');
        
        // Update password (POST)
        Route::post('/change-password', [ProfileController::class, 'changePassword'])->name('profile.change_password.update');
        
        // Update profile picture
        Route::post('/update-picture', [ProfileController::class, 'updatePicture'])->name('profile.update-picture');
    });

            
    /* Cash Request Routes */
    Route::get('/cash_request', [RequestController::class, 'create'])->name('cash_request.create');
    Route::get('/view_requests', [RequestController::class, 'track'])->name('view_requests');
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

    /* HR Additional Routes */
    Route::get('/hq_request_operation', function () {
        return view('dashboard.hq_request_operation');
    })->name('hq.request_operation');
    
    Route::get('/hq_request_list', function () {
        return view('dashboard.hq_request_list');
    })->name('hq.request_list');
    
    Route::get('/hr_index', function () {
        return view('dashboard.hr_index');
    })->name('hr.index');

     Route::get('/hq_home', function () {
        return view('dashboard.hq_home');
    })->name('hq.home');
    
    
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
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
        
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

