<?php

/**
 * ============================================================
 * CONTROLLER: ApprovalController
 * PURPOSE: Display requests based on user role with filters
 * ============================================================
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    /**
     * ============================================================
     * METHOD: requestList
     * PURPOSE: Display requests based on user role with filters
     * ============================================================
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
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
        $userDepartment = $user->department_name ?? $user->department ?? null;
        
        // Build the query
        $query = DB::table('requests');
        
        // Apply role-based filtering
        $this->applyRoleFilter($query, $userRole);
        
        // ============================================================
        // APPLY ALL FILTERS
        // ============================================================
        
        // 1. Search filter (Request ID, Requester Name, Description, Department, Service Category)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('request_id', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('request_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('department_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('service_category', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        // 2. Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // 3. Date range filters
        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }
        
        // 4. Site filter
        if ($request->filled('site')) {
            $query->where('site', $request->site);
        }
        
        // 5. Department filter (only for users with full access)
        if ($request->filled('department_name') && $this->canViewAllDepartments($userRole)) {
            $query->where('department_name', $request->department_name);
        }
        
        // Get paginated results
        $requests = $query->orderBy('created_at', 'desc')
                         ->paginate(15)
                         ->withQueryString();
        
        // Get statistics with role-based filtering and applied filters
        $statistics = $this->getStatistics($userRole, $request);
        
        // Get filter options (sites and departments)
        $filterOptions = $this->getFilterOptions($userRole);
        
        // Return view with data
        return view('approval.request_list', [
            'requests' => $requests,
            'totalCount' => $statistics['totalCount'],
            'pendingCount' => $statistics['pendingCount'],
            'approvedCount' => $statistics['approvedCount'],
            'rejectedCount' => $statistics['rejectedCount'],
            'userRole' => $userRole,
            'userDepartment' => $userDepartment,
            'sites' => $filterOptions['sites'],
            'departments' => $filterOptions['departments']
        ]);
    }

    /**
     * ============================================================
     * METHOD: showDetails
     * PURPOSE: Display single request details
     * ============================================================
     * 
     * @param  int  $requestId
     * @return \Illuminate\View\View
     */
    public function showDetails($requestId)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        
        // Get user info
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';
        
        // Fetch the request with all details
        $request = DB::table('requests')
            ->where('request_id', $requestId)
            ->first();

        if (!$request) {
            return redirect()->route('request_list')
                ->with('error', 'Request not found.');
        }

        // Check if user has permission to view this request
        if (!$this->canViewRequest($request, $userRole)) {
            return redirect()->route('request_list')
                ->with('error', 'You do not have permission to view this request.');
        }

        // Get status configuration
        $statusConfig = $this->getStatusConfig($request->status ?? 'pending');

        // Get attachment information
        $attachments = $this->getAttachmentInfo($request);

        return view('approval.show_details', [
            'request' => $request,
            'statusConfig' => $statusConfig,
            'attachments' => $attachments,
            'userRole' => $userRole
        ]);
    }

    /**
     * ============================================================
     * METHOD: processApproval
     * PURPOSE: Process approval or rejection of a request
     * ============================================================
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function processApproval(Request $request)
    {
        try {
            // Check authentication
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to perform this action.'
                ], 401);
            }
            
            // Validate input
            $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
                'request_id' => 'required|integer|exists:requests,request_id',
                'action' => 'required|in:approve,reject',
                'rejection_reason' => 'required_if:action,reject|string|max:2000|nullable'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Get authenticated user
            $user = Auth::user();
            $user->load('role');
            $userRole = $user->role?->role_name ?? 'User';
            $approvedById = $user->user_id;
            $approverName = $user->username ?? $user->name ?? 'System';
            $approverRole = $userRole;

            // Check if request exists and is pending
            $requestData = DB::table('requests')
                ->where('request_id', $request->request_id)
                ->first();

            if (!$requestData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found.'
                ], 404);
            }

            if ($requestData->status != 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'This request has already been processed.'
                ], 400);
            }

            // Check if user has permission to approve/reject this request
            if (!$this->canViewRequest($requestData, $userRole)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to process this request.'
                ], 403);
            }

            // Prepare update data
            $updateData = [
                'approved_by' => $approvedById,
                'approved_at' => now(),
                'updated_at' => now(),
                'current_approver_role' => $approverRole
            ];

            if ($request->action == 'approve') {
                $updateData['status'] = 'approved';
                $statusText = 'approved';
                $logMessage = "Request #{$request->request_id} approved by {$approverName} (ID: {$approvedById})";
            } else {
                $updateData['status'] = 'rejected';
                $updateData['rejection_reason'] = $request->rejection_reason;
                $statusText = 'rejected';
                $logMessage = "Request #{$request->request_id} rejected by {$approverName} (ID: {$approvedById}). Reason: {$request->rejection_reason}";
            }

            // Update the request
            DB::table('requests')
                ->where('request_id', $request->request_id)
                ->update($updateData);

            \Illuminate\Support\Facades\Log::info($logMessage);

            return response()->json([
                'success' => true,
                'message' => "Request #{$request->request_id} has been {$statusText} successfully.",
                'status' => $statusText,
                'request_id' => $request->request_id
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('ApprovalController@processApproval error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the request.'
            ], 500);
        }
    }

    /**
     * ============================================================
     * PRIVATE HELPER METHODS
     * ============================================================
     */

    /**
     * Get department mapping for each role
     */
    private function getRoleDepartmentMapping()
    {
        return [
            'HR' => 'Human Resource (HR)',
            'IT' => 'Informatics',
            'PO' => 'Administration',
            'GM' => 'Engineering',
            'FM' => 'Finance',
            'DAF' => 'all',      // Can see all departments
            'CEO' => 'all',      // Can see all departments
            'Admin' => 'all'     // Can see all departments
        ];
    }

    /**
     * Apply role-based filter to the query
     */
    private function applyRoleFilter($query, $userRole)
    {
        $mapping = $this->getRoleDepartmentMapping();
        
        // Check if role exists in mapping
        if (isset($mapping[$userRole])) {
            $department = $mapping[$userRole];
            
            // If department is 'all', show all requests
            if ($department !== 'all') {
                $query->where('department_name', $department);
            }
        } else {
            // If role is not in mapping, show no requests
            $query->whereRaw('1 = 0');
        }
    }

    /**
     * Check if user can view a specific request
     */
    private function canViewRequest($request, $userRole)
    {
        $mapping = $this->getRoleDepartmentMapping();
        
        if (isset($mapping[$userRole])) {
            $department = $mapping[$userRole];
            
            // If 'all', user can view any request
            if ($department === 'all') {
                return true;
            }
            
            // Check if request belongs to user's department
            return $request->department_name === $department;
        }
        
        return false;
    }

    /**
     * Check if user can view all departments
     */
    private function canViewAllDepartments($userRole)
    {
        $mapping = $this->getRoleDepartmentMapping();
        return isset($mapping[$userRole]) && $mapping[$userRole] === 'all';
    }

    /**
     * Get statistics with role-based filtering and applied filters
     */
    private function getStatistics($userRole, Request $request)
    {
        $mapping = $this->getRoleDepartmentMapping();
        $department = $mapping[$userRole] ?? null;
        
        // If role not in mapping, return zero statistics
        if (!$department) {
            return [
                'totalCount' => 0,
                'pendingCount' => 0,
                'approvedCount' => 0,
                'rejectedCount' => 0
            ];
        }
        
        $query = DB::table('requests');
        
        // Apply department filter if not 'all'
        if ($department !== 'all') {
            $query->where('department_name', $department);
        }
        
        // Apply search filter for statistics
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('request_id', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('request_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('department_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('service_category', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        // Apply date filters for statistics
        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }
        
        // Apply site filter for statistics
        if ($request->filled('site')) {
            $query->where('site', $request->site);
        }
        
        $totalCount = $query->count();
        $pendingCount = (clone $query)->where('status', 'pending')->count();
        $approvedCount = (clone $query)->where('status', 'approved')->count();
        $rejectedCount = (clone $query)->where('status', 'rejected')->count();
        
        return [
            'totalCount' => $totalCount,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount
        ];
    }

    /**
     * Get filter options (sites and departments)
     */
    private function getFilterOptions($userRole)
    {
        $mapping = $this->getRoleDepartmentMapping();
        $department = $mapping[$userRole] ?? null;
        
        $query = DB::table('requests');
        
        // Apply department filter if not 'all'
        if ($department !== 'all' && $department !== null) {
            $query->where('department_name', $department);
        }
        
        // Get distinct sites
        $sites = (clone $query)->distinct()->pluck('site')->filter()->values();
        
        // Get distinct departments (only for users with full access)
        if ($this->canViewAllDepartments($userRole)) {
            $departments = DB::table('requests')
                ->distinct()
                ->pluck('department_name')
                ->filter()
                ->values();
        } else {
            $departments = (clone $query)
                ->distinct()
                ->pluck('department_name')
                ->filter()
                ->values();
        }
        
        return [
            'sites' => $sites,
            'departments' => $departments
        ];
    }

    /**
     * Get status configuration
     */
    private function getStatusConfig($status)
    {
        $configs = [
            'pending' => [
                'color' => '#ffc107',
                'icon' => '⏳',
                'text' => 'Pending',
                'badge_class' => 'status-pending',
                'bg_color' => '#fff3cd',
                'text_color' => '#856404',
                'border_color' => '#ffc107'
            ],
            'approved' => [
                'color' => '#28a745',
                'icon' => '✅',
                'text' => 'Approved',
                'badge_class' => 'status-approved',
                'bg_color' => '#d4edda',
                'text_color' => '#155724',
                'border_color' => '#28a745'
            ],
            'processed' => [
                'color' => '#17a2b8',
                'icon' => '💰',
                'text' => 'Processed',
                'badge_class' => 'status-processed',
                'bg_color' => '#d1ecf1',
                'text_color' => '#0c5460',
                'border_color' => '#17a2b8'
            ],
            'rejected' => [
                'color' => '#dc3545',
                'icon' => '❌',
                'text' => 'Rejected',
                'badge_class' => 'status-rejected',
                'bg_color' => '#f8d7da',
                'text_color' => '#721c24',
                'border_color' => '#dc3545'
            ],
            'cancelled' => [
                'color' => '#6c757d',
                'icon' => '🚫',
                'text' => 'Cancelled',
                'badge_class' => 'status-cancelled',
                'bg_color' => '#e2e3e5',
                'text_color' => '#383d41',
                'border_color' => '#6c757d'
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