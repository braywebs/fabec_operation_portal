<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class CEOController extends Controller
{
    /**
     * ============================================================
     * METHOD: index
     * PURPOSE: Display CEO/DAF approval dashboard
     * ============================================================
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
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
        
        // Only CEO and DAF can access this
        if (!$this->isCEOOrDAF($userRole)) {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }
        
        // Check if approval_logs table exists
        $hasApprovalLogs = $this->hasTable('approval_logs');
        
        // Build the query for CEO/DAF approval requests
        $query = DB::table('requests')
            ->where('status', 'approved')  // Already approved by HQ
            ->where('total_amount', '>=', 200000)  // Amount condition
            ->whereNotNull('approved_by')  // Has HQ approver
            ->whereNotNull('approved_at');  // Has approval date
        
        // If approval_logs table exists, exclude already CEO approved
        if ($hasApprovalLogs) {
            $query->whereNotIn('request_id', function($q) {
                $q->select('request_id')
                  ->from('approval_logs')
                  ->whereIn('role', ['CEO', 'DAF'])
                  ->where('action', 'ceo_approved');
            });
        }
        
        // Apply search filter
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
        
        // Date range filters
        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }
        
        // Site filter
        if ($request->filled('site')) {
            $query->where('site', $request->site);
        }
        
        // Department filter
        if ($request->filled('department_name')) {
            $query->where('department_name', $request->department_name);
        }
        
        // Get paginated results
        $requests = $query->orderBy('approved_at', 'asc')
                         ->paginate(15)
                         ->withQueryString();
        
        // Get statistics
        $statistics = $this->getCEOStatistics();
        
        // Get filter options
        $filterOptions = $this->getFilterOptions();
        
        // Get HQ approvers list
        $hqApprovers = $this->getHQApprovers();
        
        return view('ceo.ceo_index', [
            'requests' => $requests,
            'statistics' => $statistics,
            'userRole' => $userRole,
            'userName' => $user->username ?? 'User',
            'sites' => $filterOptions['sites'],
            'departments' => $filterOptions['departments'],
            'hqApprovers' => $hqApprovers
        ]);
    }

    /**
     * ============================================================
     * METHOD: requestList
     * PURPOSE: Display CEO request list with filters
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
        
        // Only CEO and DAF can access this
        if (!$this->isCEOOrDAF($userRole)) {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }
        
        // Check if approval_logs table exists
        $hasApprovalLogs = $this->hasTable('approval_logs');
        
        // Build the query for CEO/DAF approval requests
        $query = DB::table('requests')
            ->where('status', 'approved')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by')
            ->whereNotNull('approved_at');
        
        // If status filter is ceo_approved, show approved ones
        if ($request->status === 'ceo_approved') {
            if ($hasApprovalLogs) {
                $query->whereIn('request_id', function($q) {
                    $q->select('request_id')
                      ->from('approval_logs')
                      ->whereIn('role', ['CEO', 'DAF'])
                      ->where('action', 'ceo_approved');
                });
            } else {
                $query->where('status', 'processed');
            }
        } else {
            if ($hasApprovalLogs) {
                $query->whereNotIn('request_id', function($q) {
                    $q->select('request_id')
                      ->from('approval_logs')
                      ->whereIn('role', ['CEO', 'DAF'])
                      ->where('action', 'ceo_approved');
                });
            }
        }
        
        // Apply search filter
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
        
        // Site filter
        if ($request->filled('site')) {
            $query->where('site', $request->site);
        }
        
        // Department filter
        if ($request->filled('department_name')) {
            $query->where('department_name', $request->department_name);
        }
        
        // Date range filters
        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }
        
        // Get paginated results
        $requests = $query->orderBy('approved_at', 'asc')
                         ->paginate(15)
                         ->withQueryString();
        
        // Get filter options
        $filterOptions = $this->getFilterOptions();
        
        // Get HQ approvers list
        $hqApprovers = $this->getHQApprovers();
        
        return view('ceo.ceo_request_list', [
            'requests' => $requests,
            'sites' => $filterOptions['sites'],
            'departments' => $filterOptions['departments'],
            'hqApprovers' => $hqApprovers
        ]);
    }

    /**
     * ============================================================
     * METHOD: show
     * PURPOSE: Display single request details for CEO/DAF
     * ============================================================
     * 
     * @param  int  $requestId
     * @return \Illuminate\View\View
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
        
        // Only CEO and DAF can access this
        if (!$this->isCEOOrDAF($userRole)) {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }
        
        // Fetch the request
        $requestData = DB::table('requests')
            ->where('request_id', $requestId)
            ->first();

        if (!$requestData) {
            return redirect()->route('ceo.dashboard')
                ->with('error', 'Request not found.');
        }

        // Check if request meets CEO approval criteria
        if (!$this->canCEOApprove($requestData)) {
            return redirect()->route('ceo.dashboard')
                ->with('error', 'This request does not meet the CEO approval criteria.');
        }

        // Get HQ approver details
        $hqApprover = $this->getHQApproverDetails($requestData->approved_by);

        // Get status configuration
        $statusConfig = $this->getStatusConfig($requestData->status);

        // Get attachment information
        $attachments = $this->getAttachmentInfo($requestData);

        // Get approval history
        $approvalHistory = $this->getApprovalHistory($requestId);

        // Check if already CEO approved
        $isCeoApproved = $this->isRequestCeoApproved($requestId);

        return view('ceo.ceo_show_details', [
            'request' => $requestData,
            'hqApprover' => $hqApprover,
            'statusConfig' => $statusConfig,
            'attachments' => $attachments,
            'approvalHistory' => $approvalHistory,
            'isCeoApproved' => $isCeoApproved,
            'userRole' => $userRole,
            'userName' => $user->username ?? 'User'
        ]);
    }

    /**
     * ============================================================
     * METHOD: approve
     * PURPOSE: Process CEO/DAF final approval
     * ============================================================
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function approve(Request $request)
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
            $validator = Validator::make($request->all(), [
                'request_id' => 'required|integer|exists:requests,request_id',
                'notes' => 'nullable|string|max:2000'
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
            
            // Only CEO and DAF can approve
            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to perform this action.'
                ], 403);
            }

            // Check if request exists and meets criteria
            $requestData = DB::table('requests')
                ->where('request_id', $request->request_id)
                ->first();

            if (!$requestData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found.'
                ], 404);
            }

            // Check if CEO can approve this request
            if (!$this->canCEOApprove($requestData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This request does not meet CEO approval criteria. It must be approved by HQ and have amount >= 200,000.'
                ], 403);
            }

            // Check if already CEO approved
            if ($this->isRequestCeoApproved($request->request_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This request has already been approved by CEO/DAF.'
                ], 400);
            }

            // Begin transaction
            DB::beginTransaction();

            try {
                // 1. Update the request status - Use 'processed' (exists in ENUM)
                DB::table('requests')
                    ->where('request_id', $request->request_id)
                    ->update([
                        'status' => 'processed',
                        'updated_at' => now()
                    ]);

                // 2. Check if approval_logs table exists
                $hasApprovalLogs = $this->hasTable('approval_logs');
                
                if ($hasApprovalLogs) {
                    // Insert into approval_logs table
                    DB::table('approval_logs')->insert([
                        'request_id' => $request->request_id,
                        'approved_by' => $user->user_id,
                        'role' => $userRole,
                        'action' => 'ceo_approved',
                        'comment' => $request->notes ?? 'CEO/DAF Final Approval',
                        'approved_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                // Log the approval
                $logMessage = "Request #{$request->request_id} CEO/DAF approved by {$user->username} (ID: {$user->user_id})";
                Log::info($logMessage);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Request #{$request->request_id} has been finally approved by CEO/DAF.",
                    'status' => 'processed',
                    'request_id' => $request->request_id
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('CEOController@approve error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the request: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ============================================================
     * METHOD: reject
     * PURPOSE: Process CEO/DAF rejection
     * ============================================================
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function reject(Request $request)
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
            $validator = Validator::make($request->all(), [
                'request_id' => 'required|integer|exists:requests,request_id',
                'rejection_reason' => 'required|string|min:10|max:2000'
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
            
            // Only CEO and DAF can reject
            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to perform this action.'
                ], 403);
            }

            // Check if request exists and meets criteria
            $requestData = DB::table('requests')
                ->where('request_id', $request->request_id)
                ->first();

            if (!$requestData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found.'
                ], 404);
            }

            // Check if request is already approved or rejected
            if ($requestData->status == 'processed') {
                return response()->json([
                    'success' => false,
                    'message' => 'This request has already been approved and cannot be rejected.'
                ], 400);
            }

            if ($requestData->status == 'rejected') {
                return response()->json([
                    'success' => false,
                    'message' => 'This request has already been rejected.'
                ], 400);
            }

            // Begin transaction
            DB::beginTransaction();

            try {
                // 1. Update the request status - Use 'rejected' (exists in ENUM)
                DB::table('requests')
                    ->where('request_id', $request->request_id)
                    ->update([
                        'status' => 'rejected',
                        'rejection_reason' => $request->rejection_reason,
                        'rejected_by' => $user->user_id,
                        'rejected_at' => now(),
                        'updated_at' => now()
                    ]);

                // 2. Check if approval_logs table exists
                $hasApprovalLogs = $this->hasTable('approval_logs');
                
                if ($hasApprovalLogs) {
                    // Insert into approval_logs table
                    DB::table('approval_logs')->insert([
                        'request_id' => $request->request_id,
                        'approved_by' => $user->user_id,
                        'role' => $userRole,
                        'action' => 'rejected',
                        'comment' => $request->rejection_reason,
                        'approved_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                // Log the rejection
                $logMessage = "Request #{$request->request_id} CEO/DAF rejected by {$user->username} (ID: {$user->user_id})";
                Log::info($logMessage);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Request #{$request->request_id} has been rejected by CEO/DAF.",
                    'status' => 'rejected',
                    'request_id' => $request->request_id
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('CEOController@reject error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the rejection: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ============================================================
     * METHOD: getRequestDetails
     * PURPOSE: Get request details for AJAX (used in approval modal)
     * ============================================================
     * 
     * @param  int  $requestId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRequestDetails($requestId)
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

            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden'
                ], 403);
            }

            $requestData = DB::table('requests')
                ->where('request_id', $requestId)
                ->first();

            if (!$requestData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found'
                ], 404);
            }

            // Get HQ approver name (using username)
            $hqApprover = null;
            if ($requestData->approved_by) {
                $approver = DB::table('users')
                    ->leftJoin('roles', 'users.role_id', '=', 'roles.role_id')
                    ->where('users.user_id', $requestData->approved_by)
                    ->select('users.username', 'users.user_id', 'roles.role_name')
                    ->first();
                if ($approver) {
                    $hqApprover = $approver->username . ' (' . $approver->role_name . ')';
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'request_id' => $requestData->request_id,
                    'request_name' => $requestData->request_name ?? 'N/A',
                    'department_name' => $requestData->department_name ?? 'N/A',
                    'site' => $requestData->site ?? 'N/A',
                    'amount' => $requestData->total_amount ?? 0,
                    'hq_approver' => $hqApprover ?? 'N/A'
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('CEOController@getRequestDetails error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching request details'
            ], 500);
        }
    }

    /**
     * ============================================================
     * METHOD: getPendingRequests
     * PURPOSE: Get pending CEO/DAF requests (AJAX)
     * ============================================================
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPendingRequests(Request $request)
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

            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden'
                ], 403);
            }

            $hasApprovalLogs = $this->hasTable('approval_logs');

            $query = DB::table('requests')
                ->where('status', 'approved')
                ->where('total_amount', '>=', 200000)
                ->whereNotNull('approved_by');

            if ($hasApprovalLogs) {
                $query->whereNotIn('request_id', function($q) {
                    $q->select('request_id')
                      ->from('approval_logs')
                      ->whereIn('role', ['CEO', 'DAF'])
                      ->where('action', 'ceo_approved');
                });
            }

            // Apply filters
            if ($request->filled('search')) {
                $searchTerm = $request->search;
                $query->where('request_id', 'LIKE', "%{$searchTerm}%");
            }

            if ($request->filled('department')) {
                $query->where('department_name', $request->department);
            }

            $count = $query->count();
            $requests = $query->orderBy('approved_at', 'asc')
                             ->limit(10)
                             ->get();

            return response()->json([
                'success' => true,
                'count' => $count,
                'requests' => $requests
            ]);

        } catch (\Exception $e) {
            Log::error('CEOController@getPendingRequests error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching pending requests'
            ], 500);
        }
    }

    /**
     * ============================================================
     * METHOD: getStatistics
     * PURPOSE: Get CEO dashboard statistics (AJAX)
     * ============================================================
     * 
     * @return \Illuminate\Http\JsonResponse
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

            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden'
                ], 403);
            }

            $statistics = $this->getCEOStatistics();

            return response()->json([
                'success' => true,
                'statistics' => $statistics
            ]);

        } catch (\Exception $e) {
            Log::error('CEOController@getStatistics error: ' . $e->getMessage());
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
     * Check if a table exists in the database
     */
    private function hasTable($table)
    {
        try {
            return DB::table('information_schema.tables')
                ->where('table_schema', env('DB_DATABASE'))
                ->where('table_name', $table)
                ->exists();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if a request has been CEO approved
     */
    private function isRequestCeoApproved($requestId)
    {
        $hasApprovalLogs = $this->hasTable('approval_logs');
        
        if ($hasApprovalLogs) {
            $approval = DB::table('approval_logs')
                ->where('request_id', $requestId)
                ->whereIn('role', ['CEO', 'DAF'])
                ->where('action', 'ceo_approved')
                ->first();
            return $approval ? true : false;
        }
        
        // If no approval_logs table, check if status is 'processed'
        $request = DB::table('requests')
            ->where('request_id', $requestId)
            ->first();
        return $request && $request->status == 'processed';
    }

    /**
     * Check if user is CEO or DAF
     */
    private function isCEOOrDAF($userRole)
    {
        $ceoRoles = ['CEO', 'DAF', 'Admin', 'Super Admin'];
        return in_array($userRole, $ceoRoles);
    }

    /**
     * Check if CEO/DAF can approve this request
     */
    private function canCEOApprove($requestData)
    {
        // Check conditions:
        // 1. Status is 'approved' (HQ approved)
        // 2. Amount >= 200,000
        // 3. Has HQ approver
        // 4. Has approval date
        // 5. Not yet CEO approved
        
        $isCeoApproved = $this->isRequestCeoApproved($requestData->request_id);
        
        return (
            $requestData->status == 'approved' &&
            $requestData->total_amount >= 200000 &&
            !empty($requestData->approved_by) &&
            !empty($requestData->approved_at) &&
            !$isCeoApproved
        );
    }

    /**
     * Get CEO dashboard statistics
     */
    private function getCEOStatistics()
    {
        $hasApprovalLogs = $this->hasTable('approval_logs');
        
        // Total requests pending CEO approval
        $pendingCEO = DB::table('requests')
            ->where('status', 'approved')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by');
        
        if ($hasApprovalLogs) {
            $pendingCEO->whereNotIn('request_id', function($q) {
                $q->select('request_id')
                  ->from('approval_logs')
                  ->whereIn('role', ['CEO', 'DAF'])
                  ->where('action', 'ceo_approved');
            });
        }
        $pendingCEO = $pendingCEO->count();

        // Total requests approved by CEO
        if ($hasApprovalLogs) {
            $approvedByCEO = DB::table('approval_logs')
                ->whereIn('role', ['CEO', 'DAF'])
                ->where('action', 'ceo_approved')
                ->count();
        } else {
            $approvedByCEO = DB::table('requests')
                ->where('status', 'processed')
                ->count();
        }

        // Total HQ approved requests (eligible for CEO)
        $hqApproved = DB::table('requests')
            ->where('status', 'approved')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by')
            ->count();

        // CEO approval rate
        $approvalRate = $hqApproved > 0 
            ? round(($approvedByCEO / $hqApproved) * 100, 2)
            : 0;

        // Total amount of CEO approved requests
        if ($hasApprovalLogs) {
            $totalAmount = DB::table('requests')
                ->whereIn('request_id', function($q) {
                    $q->select('request_id')
                      ->from('approval_logs')
                      ->whereIn('role', ['CEO', 'DAF'])
                      ->where('action', 'ceo_approved');
                })
                ->sum('total_amount');
        } else {
            $totalAmount = DB::table('requests')
                ->where('status', 'processed')
                ->sum('total_amount');
        }

        return [
            'pendingCEO' => $pendingCEO,
            'approvedByCEO' => $approvedByCEO,
            'hqApproved' => $hqApproved,
            'approvalRate' => $approvalRate,
            'totalAmount' => $totalAmount,
            'pendingCount' => $pendingCEO
        ];
    }

    /**
     * Get filter options (sites and departments)
     */
    private function getFilterOptions()
    {
        // Get distinct sites from requests that meet CEO criteria
        $sites = DB::table('requests')
            ->where('status', 'approved')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by')
            ->distinct()
            ->pluck('site')
            ->filter()
            ->values();

        // Get distinct departments
        $departments = DB::table('requests')
            ->where('status', 'approved')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by')
            ->distinct()
            ->pluck('department_name')
            ->filter()
            ->values();

        return [
            'sites' => $sites,
            'departments' => $departments
        ];
    }

    /**
     * Get HQ approvers list
     */
    private function getHQApprovers()
    {
        return DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.role_id')
            ->whereIn('roles.role_name', ['GM', 'HR', 'IT', 'PO', 'Admin'])
            ->select('users.user_id', 'users.username', 'roles.role_name')
            ->get();
    }

    /**
     * Get HQ approver details by ID
     */
    private function getHQApproverDetails($userId)
    {
        if (!$userId) {
            return null;
        }

        return DB::table('users')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.role_id')
            ->where('users.user_id', $userId)
            ->select('users.user_id', 'users.username', 'roles.role_name')
            ->first();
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
            'processed' => [
                'color' => '#28a745',
                'bg_color' => '#d4edda',
                'text_color' => '#155724',
                'border_color' => '#28a745',
                'icon' => '🏆',
                'text' => 'CEO Approved',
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
            'cancelled' => [
                'color' => '#6c757d',
                'bg_color' => '#e2e3e5',
                'text_color' => '#383d41',
                'border_color' => '#6c757d',
                'icon' => '🚫',
                'text' => 'Cancelled',
                'badge_class' => 'status-cancelled'
            ],
            'ceo_approved' => [
                'color' => '#28a745',
                'bg_color' => '#d4edda',
                'text_color' => '#155724',
                'border_color' => '#28a745',
                'icon' => '🏆',
                'text' => 'CEO Approved',
                'badge_class' => 'status-ceo-approved'
            ],
            'ceo_rejected' => [
                'color' => '#dc3545',
                'bg_color' => '#f8d7da',
                'text_color' => '#721c24',
                'border_color' => '#dc3545',
                'icon' => '❌',
                'text' => 'CEO Rejected',
                'badge_class' => 'status-rejected'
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

    /**
     * Get approval history for a request
     */
    private function getApprovalHistory($requestId)
    {
        $history = [];

        $hasApprovalLogs = $this->hasTable('approval_logs');
        
        // Get request data
        $requestData = DB::table('requests')
            ->where('request_id', $requestId)
            ->first();

        if ($requestData) {
            $history[] = [
                'step' => 'Request Created',
                'approver' => $requestData->submitted_by ?? 'Unknown',
                'role' => 'Requester',
                'date' => $requestData->created_at,
                'status' => 'created'
            ];
        }

        // HQ approval
        if ($requestData && $requestData->approved_by && $requestData->approved_at) {
            $approver = $this->getHQApproverDetails($requestData->approved_by);
            $history[] = [
                'step' => 'HQ Approval',
                'approver' => $approver->username ?? 'Unknown',
                'role' => $approver->role_name ?? 'HQ',
                'date' => $requestData->approved_at,
                'status' => 'approved'
            ];
        }

        // CEO/DAF approvals from approval_logs table
        if ($hasApprovalLogs) {
            $approvals = DB::table('approval_logs')
                ->join('users', 'approval_logs.approved_by', '=', 'users.user_id')
                ->where('approval_logs.request_id', $requestId)
                ->orderBy('approval_logs.approved_at', 'asc')
                ->select('approval_logs.*', 'users.username')
                ->get();

            foreach ($approvals as $approval) {
                $stepName = $approval->role . ' ' . ucfirst($approval->action);
                $history[] = [
                    'step' => $stepName,
                    'approver' => $approval->username ?? 'Unknown',
                    'role' => $approval->role,
                    'date' => $approval->approved_at,
                    'status' => $approval->action,
                    'notes' => $approval->comment ?? null
                ];
            }
        }

        return $history;
    }
}