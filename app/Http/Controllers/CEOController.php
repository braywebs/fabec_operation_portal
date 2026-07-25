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
     * CEO/DAF approval dashboard
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';

        if (!$this->isCEOOrDAF($userRole)) {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }

        $hasApprovalLogs = $this->hasTable('approval_logs');

        $query = DB::table('requests')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by')
            ->whereNotNull('approved_at')
            ->where('status', 'approved');

        if ($hasApprovalLogs) {
            $query->whereNotIn('request_id', function ($q) {
                $q->select('request_id')
                  ->from('approval_logs')
                  ->whereIn('role', ['CEO', 'DAF'])
                  ->where('action', 'ceo_approved');
            });
        }

        // Apply filters (search, date, site, department)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('request_id', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('request_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('department_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('service_category', 'LIKE', "%{$searchTerm}%");
            });
        }
        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }
        if ($request->filled('site')) {
            $query->where('site', $request->site);
        }
        if ($request->filled('department_name')) {
            $query->where('department_name', $request->department_name);
        }

        $requests = $query->orderBy('approved_at', 'asc')
                         ->paginate(15)
                         ->withQueryString();

        $statistics = $this->getCEOStatistics();
        $filterOptions = $this->getFilterOptions();
        $hqApprovers = $this->getHQApprovers();

        return view('ceo.ceo_index', [
            'requests'    => $requests,
            'statistics'  => $statistics,
            'userRole'    => $userRole,
            'userName'    => $user->username ?? 'User',
            'sites'       => $filterOptions['sites'],
            'departments' => $filterOptions['departments'],
            'hqApprovers' => $hqApprovers,
        ]);
    }

    /**
     * Request list with filters – supports multiple status views:
     * - pending (default)   : shows requests awaiting CEO action
     * - all                 : shows all HQ‑eligible requests
     * - ceo_approved        : shows history (both approved and rejected) with optional filter
     * - ceo_rejected        : shows only rejected (used in the other view)
     */
    public function requestList(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';

        if (!$this->isCEOOrDAF($userRole)) {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }

        $hasApprovalLogs = $this->hasTable('approval_logs');
        $status = $request->get('status', 'pending');

        // Base query: all HQ‑eligible requests (amount >= 200k, HQ approved)
        $query = DB::table('requests')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by')
            ->whereNotNull('approved_at');

        // -------------------------------------------------------------
        // Apply main status filter
        // -------------------------------------------------------------
        if ($status === 'all') {
            $query->whereIn('status', ['approved', 'processed', 'rejected']);
        } elseif ($status === 'ceo_approved') {
            // This is the "History" page – show both approved and rejected
            // Apply additional filter from the 'filter' query param
            $filter = $request->get('filter', 'all');

            if ($hasApprovalLogs) {
                if ($filter === 'approved') {
                    $query->whereIn('request_id', function ($q) {
                        $q->select('request_id')
                          ->from('approval_logs')
                          ->whereIn('role', ['CEO', 'DAF'])
                          ->where('action', 'ceo_approved');
                    });
                } elseif ($filter === 'rejected') {
                    $query->whereIn('request_id', function ($q) {
                        $q->select('request_id')
                          ->from('approval_logs')
                          ->whereIn('role', ['CEO', 'DAF'])
                          ->where('action', 'rejected');
                    });
                } else {
                    // 'all' – include both approved and rejected
                    $query->whereIn('request_id', function ($q) {
                        $q->select('request_id')
                          ->from('approval_logs')
                          ->whereIn('role', ['CEO', 'DAF'])
                          ->whereIn('action', ['ceo_approved', 'rejected']);
                    });
                }
            } else {
                // Fallback when approval_logs doesn't exist
                if ($filter === 'approved') {
                    $query->where('status', 'processed');
                } elseif ($filter === 'rejected') {
                    $query->where('status', 'rejected');
                } else {
                    $query->whereIn('status', ['processed', 'rejected']);
                }
            }
        } elseif ($status === 'ceo_rejected') {
            // Used for the "Rejected" tab in the main list view
            if ($hasApprovalLogs) {
                $query->whereIn('request_id', function ($q) {
                    $q->select('request_id')
                      ->from('approval_logs')
                      ->whereIn('role', ['CEO', 'DAF'])
                      ->where('action', 'rejected');
                });
            } else {
                $query->where('status', 'rejected');
            }
        } elseif ($status === 'pending') {
            // Pending: HQ approved (status = 'approved') and no CEO action yet
            if ($hasApprovalLogs) {
                $query->where('status', 'approved')
                      ->whereNotIn('request_id', function ($q) {
                          $q->select('request_id')
                            ->from('approval_logs')
                            ->whereIn('role', ['CEO', 'DAF'])
                            ->whereIn('action', ['ceo_approved', 'rejected']);
                      });
            } else {
                $query->where('status', 'approved');
            }
        }

        // -------------------------------------------------------------
        // Additional filters (search, site, department, dates)
        // -------------------------------------------------------------
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('request_id', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('request_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('department_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('service_category', 'LIKE', "%{$searchTerm}%");
            });
        }
        if ($request->filled('site')) {
            $query->where('site', $request->site);
        }
        if ($request->filled('department_name')) {
            $query->where('department_name', $request->department_name);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }

        // -------------------------------------------------------------
        // Get results and statistics
        // -------------------------------------------------------------
        $requests = $query->orderBy('approved_at', 'asc')
                         ->paginate(15)
                         ->withQueryString();

        $statistics = $this->getCEOStatistics();
        $filterOptions = $this->getFilterOptions();
        $hqApprovers = $this->getHQApprovers();

        // -------------------------------------------------------------
        // Choose view based on status
        // -------------------------------------------------------------
        $viewName = 'ceo.ceo_requests'; // default for pending, all, ceo_rejected
        if ($status === 'ceo_approved') {
            $viewName = 'ceo.ceo_approved'; // history view with filter dropdown
        }

        return view($viewName, [
            'requests'    => $requests,
            'statistics'  => $statistics,
            'status'      => $status,
            'sites'       => $filterOptions['sites'],
            'departments' => $filterOptions['departments'],
            'hqApprovers' => $hqApprovers,
            'userRole'    => $userRole,
            'userName'    => $user->username ?? 'User'
        ]);
    }

    /**
     * Show single request details
     */
    public function show($requestId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';

        if (!$this->isCEOOrDAF($userRole)) {
            return redirect()->route('dashboard')
                ->with('error', 'You do not have permission to access this page.');
        }

        $requestData = DB::table('requests')
            ->where('request_id', $requestId)
            ->first();

        if (!$requestData) {
            return redirect()->route('ceo.request_list')
                ->with('error', 'Request not found.');
        }

        if (!$this->canCEOApprove($requestData)) {
            return redirect()->route('ceo.request_list')
                ->with('error', 'This request does not meet the CEO approval criteria.');
        }

        $hqApprover = $this->getHQApproverDetails($requestData->approved_by);
        $statusConfig = $this->getStatusConfig($requestData->status);
        $attachments = $this->getAttachmentInfo($requestData);
        $approvalHistory = $this->getApprovalHistory($requestId);
        $isCeoApproved = $this->isRequestCeoApproved($requestId);

        return view('ceo.ceo_show_details', [
            'request'        => $requestData,
            'hqApprover'     => $hqApprover,
            'statusConfig'   => $statusConfig,
            'attachments'    => $attachments,
            'approvalHistory'=> $approvalHistory,
            'isCeoApproved'  => $isCeoApproved,
            'userRole'       => $userRole,
            'userName'       => $user->username ?? 'User'
        ]);
    }

    // ================================================================
    //  APPROVE (AJAX)
    // ================================================================
    public function approve(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to perform this action.'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'request_id' => 'required|integer|exists:requests,request_id',
                'notes'      => 'nullable|string|max:2000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $user->load('role');
            $userRole = $user->role?->role_name ?? 'User';

            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to perform this action.'
                ], 403);
            }

            $requestData = DB::table('requests')
                ->where('request_id', $request->request_id)
                ->first();

            if (!$requestData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found.'
                ], 404);
            }

            if (!$this->canCEOApprove($requestData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This request does not meet CEO approval criteria.'
                ], 403);
            }

            if ($this->isRequestCeoApproved($request->request_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This request has already been approved by CEO/DAF.'
                ], 400);
            }

            DB::beginTransaction();

            try {
                // Update request status to 'processed' (CEO approved)
                DB::table('requests')
                    ->where('request_id', $request->request_id)
                    ->update([
                        'status'     => 'processed',
                        'updated_at' => now()
                    ]);

                $hasApprovalLogs = $this->hasTable('approval_logs');
                if ($hasApprovalLogs) {
                    DB::table('approval_logs')->insert([
                        'request_id'  => $request->request_id,
                        'approved_by' => $user->user_id,
                        'role'        => $userRole,
                        'action'      => 'ceo_approved',
                        'comment'     => $request->notes ?? 'CEO/DAF Final Approval',
                        'approved_at' => now(),
                        'created_at'  => now(),
                        'updated_at'  => now()
                    ]);
                }

                Log::info("Request #{$request->request_id} CEO/DAF approved by {$user->username}");

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Request #{$request->request_id} has been finally approved by CEO/DAF.",
                    'status'  => 'processed',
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

    // ================================================================
    //  REJECT (AJAX)
    // ================================================================
    public function reject(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to perform this action.'
                ], 401);
            }

            $validator = Validator::make($request->all(), [
                'request_id'      => 'required|integer|exists:requests,request_id',
                'rejection_reason' => 'required|string|min:10|max:2000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors()
                ], 422);
            }

            $user = Auth::user();
            $user->load('role');
            $userRole = $user->role?->role_name ?? 'User';

            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to perform this action.'
                ], 403);
            }

            $requestData = DB::table('requests')
                ->where('request_id', $request->request_id)
                ->first();

            if (!$requestData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found.'
                ], 404);
            }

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

            DB::beginTransaction();

            try {
                // Update request status to 'rejected'
                DB::table('requests')
                    ->where('request_id', $request->request_id)
                    ->update([
                        'status'          => 'rejected',
                        'rejection_reason' => $request->rejection_reason,
                        'rejected_by'     => $user->user_id,
                        'rejected_at'     => now(),
                        'updated_at'      => now()
                    ]);

                $hasApprovalLogs = $this->hasTable('approval_logs');
                if ($hasApprovalLogs) {
                    DB::table('approval_logs')->insert([
                        'request_id'  => $request->request_id,
                        'approved_by' => $user->user_id,
                        'role'        => $userRole,
                        'action'      => 'rejected',
                        'comment'     => $request->rejection_reason,
                        'approved_at' => now(),
                        'created_at'  => now(),
                        'updated_at'  => now()
                    ]);
                }

                Log::info("Request #{$request->request_id} CEO/DAF rejected by {$user->username}");

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => "Request #{$request->request_id} has been rejected by CEO/DAF.",
                    'status'  => 'rejected',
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

    // ================================================================
    //  AJAX ENDPOINTS
    // ================================================================

    public function getRequestDetails($requestId)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            $user = Auth::user();
            $user->load('role');
            $userRole = $user->role?->role_name ?? 'User';

            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
            }

            $requestData = DB::table('requests')
                ->where('request_id', $requestId)
                ->first();

            if (!$requestData) {
                return response()->json(['success' => false, 'message' => 'Request not found'], 404);
            }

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
                    'request_id'   => $requestData->request_id,
                    'request_name' => $requestData->request_name ?? 'N/A',
                    'department_name' => $requestData->department_name ?? 'N/A',
                    'site'         => $requestData->site ?? 'N/A',
                    'amount'       => $requestData->total_amount ?? 0,
                    'hq_approver'  => $hqApprover ?? 'N/A'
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

    public function getPendingRequests(Request $request)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            $user = Auth::user();
            $user->load('role');
            $userRole = $user->role?->role_name ?? 'User';

            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
            }

            $hasApprovalLogs = $this->hasTable('approval_logs');

            $query = DB::table('requests')
                ->where('status', 'approved')
                ->where('total_amount', '>=', 200000)
                ->whereNotNull('approved_by');

            if ($hasApprovalLogs) {
                $query->whereNotIn('request_id', function ($q) {
                    $q->select('request_id')
                      ->from('approval_logs')
                      ->whereIn('role', ['CEO', 'DAF'])
                      ->whereIn('action', ['ceo_approved', 'rejected']);
                });
            } else {
                $query->where('status', 'approved');
            }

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
                'success'  => true,
                'count'    => $count,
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

    public function getStatistics()
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            $user = Auth::user();
            $user->load('role');
            $userRole = $user->role?->role_name ?? 'User';

            if (!$this->isCEOOrDAF($userRole)) {
                return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
            }

            $statistics = $this->getCEOStatistics();

            return response()->json([
                'success'    => true,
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

    // ================================================================
    //  PRIVATE HELPERS
    // ================================================================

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
            return DB::table('approval_logs')
                ->where('request_id', $requestId)
                ->whereIn('role', ['CEO', 'DAF'])
                ->where('action', 'ceo_approved')
                ->exists();
        }
        $request = DB::table('requests')->where('request_id', $requestId)->first();
        return $request && $request->status == 'processed';
    }

    /**
     * Check if user role is CEO or DAF
     */
    private function isCEOOrDAF($userRole)
    {
        return in_array($userRole, ['CEO', 'DAF', 'Admin', 'Super Admin']);
    }

    /**
     * Check if CEO can approve a request (eligibility)
     */
    private function canCEOApprove($requestData)
    {
        return (
            $requestData->status == 'approved' &&
            $requestData->total_amount >= 200000 &&
            !empty($requestData->approved_by) &&
            !empty($requestData->approved_at) &&
            !$this->isRequestCeoApproved($requestData->request_id)
        );
    }

    /**
     * Get CEO dashboard statistics
     */
    private function getCEOStatistics()
    {
        $hasApprovalLogs = $this->hasTable('approval_logs');

        // Pending CEO approval
        $pendingCEO = DB::table('requests')
            ->where('status', 'approved')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by');
        if ($hasApprovalLogs) {
            $pendingCEO->whereNotIn('request_id', function ($q) {
                $q->select('request_id')
                  ->from('approval_logs')
                  ->whereIn('role', ['CEO', 'DAF'])
                  ->whereIn('action', ['ceo_approved', 'rejected']);
            });
        }
        $pendingCEO = $pendingCEO->count();

        // Approved by CEO
        if ($hasApprovalLogs) {
            $approvedByCEO = DB::table('approval_logs')
                ->whereIn('role', ['CEO', 'DAF'])
                ->where('action', 'ceo_approved')
                ->count();
        } else {
            $approvedByCEO = DB::table('requests')->where('status', 'processed')->count();
        }

        // Rejected by CEO
        if ($hasApprovalLogs) {
            $rejected = DB::table('approval_logs')
                ->whereIn('role', ['CEO', 'DAF'])
                ->where('action', 'rejected')
                ->count();
        } else {
            $rejected = DB::table('requests')->where('status', 'rejected')->count();
        }

        // Total HQ approved (eligible) – all with status 'approved' and amount >= 200k
        $hqApproved = DB::table('requests')
            ->where('status', 'approved')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by')
            ->count();

        // Approval rate
        $approvalRate = $hqApproved > 0 ? round(($approvedByCEO / $hqApproved) * 100, 2) : 0;

        // Total amount of CEO approved requests
        $totalAmount = 0;
        if ($hasApprovalLogs) {
            $totalAmount = DB::table('requests')
                ->whereIn('request_id', function ($q) {
                    $q->select('request_id')
                      ->from('approval_logs')
                      ->whereIn('role', ['CEO', 'DAF'])
                      ->where('action', 'ceo_approved');
                })
                ->sum('total_amount');
        } else {
            $totalAmount = DB::table('requests')->where('status', 'processed')->sum('total_amount');
        }

        return [
            'pendingCEO'    => $pendingCEO,
            'approvedByCEO' => $approvedByCEO,
            'rejected'      => $rejected,
            'hqApproved'    => $hqApproved,
            'approvalRate'  => $approvalRate,
            'totalAmount'   => $totalAmount,
            'pendingCount'  => $pendingCEO
        ];
    }

    /**
     * Get distinct sites and departments for filter dropdowns
     */
    private function getFilterOptions()
    {
        $sites = DB::table('requests')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by')
            ->distinct()
            ->pluck('site')
            ->filter()
            ->values();

        $departments = DB::table('requests')
            ->where('total_amount', '>=', 200000)
            ->whereNotNull('approved_by')
            ->distinct()
            ->pluck('department_name')
            ->filter()
            ->values();

        return [
            'sites'       => $sites,
            'departments' => $departments
        ];
    }

    /**
     * Get list of HQ approvers (users with roles GM, HR, IT, PO, Admin)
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
     * Get HQ approver details by user ID
     */
    private function getHQApproverDetails($userId)
    {
        if (!$userId) return null;
        return DB::table('users')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.role_id')
            ->where('users.user_id', $userId)
            ->select('users.user_id', 'users.username', 'roles.role_name')
            ->first();
    }

    /**
     * Get status configuration for display
     */
    private function getStatusConfig($status)
    {
        $configs = [
            'pending'   => ['color' => '#ffc107', 'bg_color' => '#fff3cd', 'text' => 'Pending', 'badge_class' => 'status-pending'],
            'approved'  => ['color' => '#17a2b8', 'bg_color' => '#d1ecf1', 'text' => 'HQ Approved', 'badge_class' => 'status-approved'],
            'processed' => ['color' => '#28a745', 'bg_color' => '#d4edda', 'text' => 'CEO Approved', 'badge_class' => 'status-ceo-approved'],
            'rejected'  => ['color' => '#dc3545', 'bg_color' => '#f8d7da', 'text' => 'Rejected', 'badge_class' => 'status-rejected'],
            'ceo_approved' => ['color' => '#28a745', 'bg_color' => '#d4edda', 'text' => 'CEO Approved', 'badge_class' => 'status-ceo-approved'],
            'ceo_rejected' => ['color' => '#dc3545', 'bg_color' => '#f8d7da', 'text' => 'CEO Rejected', 'badge_class' => 'status-rejected'],
        ];
        return $configs[$status] ?? $configs['pending'];
    }

    /**
     * Get attachment information from uploadfile fields
     */
    private function getAttachmentInfo($request)
    {
        $attachments = [];
        foreach (['uploadfile1', 'uploadfile2'] as $field) {
            if (!empty($request->$field)) {
                $attachments[] = [
                    'file'  => $request->$field,
                    'name'  => basename($request->$field),
                    'url'   => asset('storage/' . $request->$field),
                    'index' => $field === 'uploadfile1' ? 1 : 2
                ];
            }
        }
        return $attachments;
    }

    /**
     * Build approval history for a request
     */
    private function getApprovalHistory($requestId)
    {
        $history = [];
        $requestData = DB::table('requests')->where('request_id', $requestId)->first();
        if ($requestData) {
            $history[] = [
                'step'     => 'Request Created',
                'approver' => $requestData->submitted_by ?? 'Unknown',
                'role'     => 'Requester',
                'date'     => $requestData->created_at,
                'status'   => 'created'
            ];
        }
        if ($requestData && $requestData->approved_by && $requestData->approved_at) {
            $approver = $this->getHQApproverDetails($requestData->approved_by);
            $history[] = [
                'step'     => 'HQ Approval',
                'approver' => $approver->username ?? 'Unknown',
                'role'     => $approver->role_name ?? 'HQ',
                'date'     => $requestData->approved_at,
                'status'   => 'approved'
            ];
        }
        if ($this->hasTable('approval_logs')) {
            $approvals = DB::table('approval_logs')
                ->join('users', 'approval_logs.approved_by', '=', 'users.user_id')
                ->where('approval_logs.request_id', $requestId)
                ->orderBy('approval_logs.approved_at', 'asc')
                ->select('approval_logs.*', 'users.username')
                ->get();
            foreach ($approvals as $approval) {
                $history[] = [
                    'step'     => $approval->role . ' ' . ucfirst($approval->action),
                    'approver' => $approval->username ?? 'Unknown',
                    'role'     => $approval->role,
                    'date'     => $approval->approved_at,
                    'status'   => $approval->action,
                    'notes'    => $approval->comment ?? null
                ];
            }
        }
        return $history;
    }
}