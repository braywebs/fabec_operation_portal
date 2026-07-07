<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FMController extends Controller
{
    /**
     * ============================================================
     * METHOD: index
     * PURPOSE: Display FM approval dashboard
     * ============================================================
     */
    public function index(Request $request)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Get user info
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';
        
        // Only FM can access this
        if (!$this->isFM($userRole)) {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }
        
        // Build the query for FM approval requests
        // Using LEFT JOIN with approval_logs to get CEO/DAF approval info
        $query = DB::table('requests')
            ->leftJoin('approval_logs', function($join) {
                $join->on('requests.request_id', '=', 'approval_logs.request_id')
                     ->whereIn('approval_logs.role', ['CEO', 'DAF'])
                     ->where('approval_logs.action', 'ceo_approved');
            })
            ->select(
                'requests.*', 
                'approval_logs.approved_by as ceo_approved_by', 
                'approval_logs.approved_at as ceo_approved_at',
                'approval_logs.role as ceo_approval_role',
                'approval_logs.comment as ceo_approval_comment'
            )
            ->where(function($q) {
                // Condition 1: Amount >= 200,000 with CEO/DAF approval in approval_logs
                $q->where(function($sub) {
                    $sub->where('requests.total_amount', '>=', 200000)
                        ->whereIn('requests.status', ['approved', 'processed'])
                        ->whereNotNull('approval_logs.approved_by')
                        ->whereNotNull('approval_logs.approved_at');
                })
                // Condition 2: Amount <= 200,000 approved by any HQ member
                ->orWhere(function($sub) {
                    $sub->where('requests.total_amount', '<=', 200000)
                        ->where('requests.status', 'approved')
                        ->whereNotNull('requests.approved_by')
                        ->whereNotNull('requests.approved_at');
                });
            });
        
        // Apply search filter
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('requests.request_id', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('requests.request_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('requests.description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('requests.department_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('requests.service_category', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        // Date range filters
        if ($request->filled('from_date')) {
            $query->whereDate('requests.date', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('requests.date', '<=', $request->to_date);
        }
        
        // Site filter
        if ($request->filled('site')) {
            $query->where('requests.site', $request->site);
        }
        
        // Department filter
        if ($request->filled('department_name')) {
            $query->where('requests.department_name', $request->department_name);
        }
        
        // Get paginated results
        $requests = $query->orderBy('requests.created_at', 'desc')
                         ->paginate(15)
                         ->withQueryString();
        
        // Get statistics
        $statistics = $this->getFMStatistics();
        
        // Get filter options
        $filterOptions = $this->getFilterOptions();
        
        return view('finance.fm_index', [
            'requests' => $requests,
            'statistics' => $statistics,
            'userRole' => $userRole,
            'userName' => $user->username ?? 'User',
            'sites' => $filterOptions['sites'],
            'departments' => $filterOptions['departments']
        ]);
    }

    /**
     * ============================================================
     * METHOD: requestList
     * PURPOSE: Display FM request list with filters
     * ============================================================
     */
    public function requestList(Request $request)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Get user info
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';
        
        // Only FM can access this
        if (!$this->isFM($userRole)) {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }
        
        // Build the query for FM approval requests
        $query = DB::table('requests')
            ->leftJoin('approval_logs', function($join) {
                $join->on('requests.request_id', '=', 'approval_logs.request_id')
                     ->whereIn('approval_logs.role', ['CEO', 'DAF'])
                     ->where('approval_logs.action', 'ceo_approved');
            })
            ->select(
                'requests.*', 
                'approval_logs.approved_by as ceo_approved_by', 
                'approval_logs.approved_at as ceo_approved_at',
                'approval_logs.role as ceo_approval_role',
                'approval_logs.comment as ceo_approval_comment'
            )
            ->where(function($q) {
                // Condition 1: Amount >= 200,000 with CEO/DAF approval in approval_logs
                $q->where(function($sub) {
                    $sub->where('requests.total_amount', '>=', 200000)
                        ->whereIn('requests.status', ['approved', 'processed'])
                        ->whereNotNull('approval_logs.approved_by')
                        ->whereNotNull('approval_logs.approved_at');
                })
                // Condition 2: Amount <= 200,000 approved by any HQ member
                ->orWhere(function($sub) {
                    $sub->where('requests.total_amount', '<=', 200000)
                        ->where('requests.status', 'approved')
                        ->whereNotNull('requests.approved_by')
                        ->whereNotNull('requests.approved_at');
                });
            });
        
        // Apply search filter
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('requests.request_id', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('requests.request_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('requests.description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('requests.department_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('requests.service_category', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        // Site filter
        if ($request->filled('site')) {
            $query->where('requests.site', $request->site);
        }
        
        // Department filter
        if ($request->filled('department_name')) {
            $query->where('requests.department_name', $request->department_name);
        }
        
        // Date range filters
        if ($request->filled('from_date')) {
            $query->whereDate('requests.date', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('requests.date', '<=', $request->to_date);
        }
        
        // Get paginated results
        $requests = $query->orderBy('requests.created_at', 'desc')
                         ->paginate(15)
                         ->withQueryString();
        
        // Get filter options
        $filterOptions = $this->getFilterOptions();
        
        return view('finance.fm_request_list', [
            'requests' => $requests,
            'sites' => $filterOptions['sites'],
            'departments' => $filterOptions['departments']
        ]);
    }

    /**
     * ============================================================
     * METHOD: show
     * PURPOSE: Display single request details for FM
     * ============================================================
     */
    public function show($requestId)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Get user info
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';
        
        // Only FM can access this
        if (!$this->isFM($userRole)) {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }
        
        // Fetch the request with CEO approval info
        $requestData = DB::table('requests')
            ->leftJoin('approval_logs', function($join) {
                $join->on('requests.request_id', '=', 'approval_logs.request_id')
                     ->whereIn('approval_logs.role', ['CEO', 'DAF'])
                     ->where('approval_logs.action', 'ceo_approved');
            })
            ->select(
                'requests.*', 
                'approval_logs.approved_by as ceo_approved_by', 
                'approval_logs.approved_at as ceo_approved_at',
                'approval_logs.role as ceo_approval_role',
                'approval_logs.comment as ceo_approval_comment'
            )
            ->where('requests.request_id', $requestId)
            ->first();

        if (!$requestData) {
            return redirect()->route('finance.fm.dashboard')
                ->with('error', 'Request not found.');
        }

        // Check if request meets FM viewing criteria
        if (!$this->canFMView($requestData)) {
            return redirect()->route('finance.fm.dashboard')
                ->with('error', 'You do not have permission to view this request.');
        }

        // Get approver details
        $approver = $this->getApproverDetails($requestData);

        // Get status configuration
        $statusConfig = $this->getStatusConfig($requestData->status);

        // Get attachment information
        $attachments = $this->getAttachmentInfo($requestData);

        return view('finance.fm_show_details', [
            'request' => $requestData,
            'approver' => $approver,
            'statusConfig' => $statusConfig,
            'attachments' => $attachments,
            'userRole' => $userRole,
            'userName' => $user->username ?? 'User'
        ]);
    }

    /**
     * ============================================================
     * METHOD: getStatistics
     * PURPOSE: Get FM dashboard statistics (AJAX)
     * ============================================================
     */
    public function getStatistics()
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $user = Auth::user();
            $user->load('role');
            $userRole = $user->role?->role_name ?? 'User';

            if (!$this->isFM($userRole)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden'
                ], 403);
            }

            $statistics = $this->getFMStatistics();

            return response()->json([
                'success' => true,
                'statistics' => $statistics
            ]);

        } catch (\Exception $e) {
            Log::error('FMController@getStatistics error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching statistics'
            ], 500);
        }
    }

    /**
     * ============================================================
     * PRIVATE HELPER METHODS
     * ============================================================
     */

    /**
     * Check if user is FM
     */
    private function isFM($userRole)
    {
        $fmRoles = ['FM', 'Admin', 'Super Admin'];
        return in_array($userRole, $fmRoles);
    }

    /**
     * Check if FM can view this request
     */
    private function canFMView($requestData)
    {
        // Can view if:
        // 1. Amount >= 200,000 AND has CEO/DAF approval in approval_logs
        // 2. Amount <= 200,000 AND status is 'approved' (HQ approved)
        
        if ($requestData->total_amount >= 200000 && $requestData->ceo_approved_by) {
            return true;
        }
        
        if ($requestData->total_amount <= 200000 && $requestData->status == 'approved') {
            return true;
        }
        
        return false;
    }

    /**
     * Get FM dashboard statistics
     */
    private function getFMStatistics()
    {
        // Total CEO/DAF approved requests (amount >= 200,000)
        $ceoApproved = DB::table('requests')
            ->join('approval_logs', function($join) {
                $join->on('requests.request_id', '=', 'approval_logs.request_id')
                     ->whereIn('approval_logs.role', ['CEO', 'DAF'])
                     ->where('approval_logs.action', 'ceo_approved');
            })
            ->where('requests.total_amount', '>=', 200000)
            ->whereIn('requests.status', ['approved', 'processed'])
            ->count();

        // Total HQ approved requests (amount <= 200,000)
        $hqApproved = DB::table('requests')
            ->where('total_amount', '<=', 200000)
            ->where('status', 'approved')
            ->whereNotNull('approved_by')
            ->whereNotNull('approved_at')
            ->count();

        // Total amount of CEO approved requests
        $ceoApprovedAmount = DB::table('requests')
            ->join('approval_logs', function($join) {
                $join->on('requests.request_id', '=', 'approval_logs.request_id')
                     ->whereIn('approval_logs.role', ['CEO', 'DAF'])
                     ->where('approval_logs.action', 'ceo_approved');
            })
            ->where('requests.total_amount', '>=', 200000)
            ->whereIn('requests.status', ['approved', 'processed'])
            ->sum('requests.total_amount');

        // Total amount of HQ approved requests (amount <= 200,000)
        $hqApprovedAmount = DB::table('requests')
            ->where('total_amount', '<=', 200000)
            ->where('status', 'approved')
            ->whereNotNull('approved_by')
            ->whereNotNull('approved_at')
            ->sum('total_amount');

        // Total combined approved requests
        $totalApproved = $ceoApproved + $hqApproved;
        $totalAmount = $ceoApprovedAmount + $hqApprovedAmount;

        return [
            'ceoApproved' => $ceoApproved,
            'hqApproved' => $hqApproved,
            'totalApproved' => $totalApproved,
            'ceoApprovedAmount' => $ceoApprovedAmount,
            'hqApprovedAmount' => $hqApprovedAmount,
            'totalAmount' => $totalAmount
        ];
    }

    /**
     * Get filter options (sites and departments)
     */
    private function getFilterOptions()
    {
        // Get distinct sites from requests that meet FM criteria
        $sites = DB::table('requests')
            ->leftJoin('approval_logs', function($join) {
                $join->on('requests.request_id', '=', 'approval_logs.request_id')
                     ->whereIn('approval_logs.role', ['CEO', 'DAF'])
                     ->where('approval_logs.action', 'ceo_approved');
            })
            ->where(function($q) {
                $q->where(function($sub) {
                    $sub->where('requests.total_amount', '>=', 200000)
                        ->whereIn('requests.status', ['approved', 'processed'])
                        ->whereNotNull('approval_logs.approved_by');
                })
                ->orWhere(function($sub) {
                    $sub->where('requests.total_amount', '<=', 200000)
                        ->where('requests.status', 'approved')
                        ->whereNotNull('requests.approved_by');
                });
            })
            ->distinct()
            ->pluck('requests.site')
            ->filter()
            ->values();

        // Get distinct departments
        $departments = DB::table('requests')
            ->leftJoin('approval_logs', function($join) {
                $join->on('requests.request_id', '=', 'approval_logs.request_id')
                     ->whereIn('approval_logs.role', ['CEO', 'DAF'])
                     ->where('approval_logs.action', 'ceo_approved');
            })
            ->where(function($q) {
                $q->where(function($sub) {
                    $sub->where('requests.total_amount', '>=', 200000)
                        ->whereIn('requests.status', ['approved', 'processed'])
                        ->whereNotNull('approval_logs.approved_by');
                })
                ->orWhere(function($sub) {
                    $sub->where('requests.total_amount', '<=', 200000)
                        ->where('requests.status', 'approved')
                        ->whereNotNull('requests.approved_by');
                });
            })
            ->distinct()
            ->pluck('requests.department_name')
            ->filter()
            ->values();

        return [
            'sites' => $sites,
            'departments' => $departments
        ];
    }

    /**
     * Get approver details
     */
    private function getApproverDetails($requestData)
    {
        // Check if CEO/DAF approved (for amount >= 200,000)
        if ($requestData->total_amount >= 200000 && $requestData->ceo_approved_by) {
            $approval = DB::table('approval_logs')
                ->join('users', 'approval_logs.approved_by', '=', 'users.user_id')
                ->where('approval_logs.request_id', $requestData->request_id)
                ->whereIn('approval_logs.role', ['CEO', 'DAF'])
                ->where('approval_logs.action', 'ceo_approved')
                ->select('users.username', 'approval_logs.role', 'approval_logs.approved_at')
                ->first();
            
            if ($approval) {
                return [
                    'name' => $approval->username,
                    'role' => $approval->role,
                    'date' => $approval->approved_at
                ];
            }
        }
        
        // Check if HQ approved (for amount <= 200,000)
        if ($requestData->total_amount <= 200000 && $requestData->status == 'approved') {
            if ($requestData->approved_by) {
                $approver = DB::table('users')
                    ->leftJoin('roles', 'users.role_id', '=', 'roles.role_id')
                    ->where('users.user_id', $requestData->approved_by)
                    ->select('users.username', 'roles.role_name')
                    ->first();
                
                if ($approver) {
                    return [
                        'name' => $approver->username,
                        'role' => $approver->role_name ?? 'HQ',
                        'date' => $requestData->approved_at
                    ];
                }
            }
        }
        
        return null;
    }

    /**
     * Get status configuration
     */
    private function getStatusConfig($status)
    {
        $configs = [
            'pending' => [
                'color' => '#ffc107',
                'bg_color' => '#fff3cd',
                'text_color' => '#856404',
                'border_color' => '#ffc107',
                'icon' => '⏳',
                'text' => 'Pending',
                'badge_class' => 'status-pending'
            ],
            'approved' => [
                'color' => '#17a2b8',
                'bg_color' => '#d1ecf1',
                'text_color' => '#0c5460',
                'border_color' => '#17a2b8',
                'icon' => '✅',
                'text' => 'HQ Approved',
                'badge_class' => 'status-approved'
            ],
            'ceo_approved' => [
                'color' => '#28a745',
                'bg_color' => '#d4edda',
                'text_color' => '#155724',
                'border_color' => '#28a745',
                'icon' => '🏆',
                'text' => 'CEO/DAF Approved',
                'badge_class' => 'status-ceo-approved'
            ],
            'rejected' => [
                'color' => '#dc3545',
                'bg_color' => '#f8d7da',
                'text_color' => '#721c24',
                'border_color' => '#dc3545',
                'icon' => '❌',
                'text' => 'Rejected',
                'badge_class' => 'status-rejected'
            ],
            'processed' => [
                'color' => '#28a745',
                'bg_color' => '#d4edda',
                'text_color' => '#155724',
                'border_color' => '#28a745',
                'icon' => '✅',
                'text' => 'Processed',
                'badge_class' => 'status-processed'
            ]
        ];

        return $configs[$status] ?? $configs['pending'];
    }

    /**
     * Get attachment information
     */
    private function getAttachmentInfo($request)
    {
        $attachments = [];

        if (!empty($request->uploadfile1)) {
            $attachments[] = [
                'file' => $request->uploadfile1,
                'name' => basename($request->uploadfile1),
                'url' => asset('storage/' . $request->uploadfile1),
                'index' => 1
            ];
        }

        if (!empty($request->uploadfile2)) {
            $attachments[] = [
                'file' => $request->uploadfile2,
                'name' => basename($request->uploadfile2),
                'url' => asset('storage/' . $request->uploadfile2),
                'index' => 2
            ];
        }

        return $attachments;
    }
}