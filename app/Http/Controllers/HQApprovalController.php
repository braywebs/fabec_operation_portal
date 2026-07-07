<?php
// ============================================================
// CONTROLLER: HQApprovalController
// PURPOSE: Retrieve a petty cash request by ID and display it
//          for HQ approval using Blade template.
// ============================================================

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HQApprovalController extends Controller
{
    /**
     * Display a specific petty cash request for HQ approval.
     * Expects a 'request_id' parameter (GET or route).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|\Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        // Retrieve request_id from query string or route parameter
        $requestId = $request->input('request_id') ?? $request->route('request_id');

        // If no ID provided, show error
        if (empty($requestId) || !is_numeric($requestId)) {
            return $this->renderErrorPage('Invalid or missing Request ID. Please provide a valid request_id.');
        }

        // ------------------------------------------------------------
        // 1. FETCH THE REQUEST DATA FROM DATABASE
        // ------------------------------------------------------------
        try {
            $record = DB::selectOne("
                SELECT
                    request_id,
                    user_id,
                    submitted_by,
                    approved_by,
                    request_name,
                    date,
                    department_name,
                    site,
                    service_category,
                    mode_of_payment,
                    bank_name,
                    phone_provider,
                    bank_no,
                    phone_no,
                    description,
                    total_amount,
                    words_amount,
                    uploadfile1,
                    uploadfile2,
                    status,
                    approved_at,
                    rejection_reason,
                    current_approver_role,
                    created_at,
                    updated_at
                FROM petty_cash_requests
                WHERE request_id = ?
            ", [$requestId]);

            // If no record found, show error
            if (!$record) {
                return $this->renderErrorPage("Request ID #{$requestId} not found in the system.");
            }

            // Convert the record to an array for easier manipulation in view
            $data = (array) $record;

        } catch (\Exception $e) {
            Log::error('HQApprovalController: Database error', [
                'request_id' => $requestId,
                'error'      => $e->getMessage()
            ]);
            return $this->renderErrorPage('Database error occurred while fetching the request. Please try again.');
        }

        // ------------------------------------------------------------
        // 2. PREPARE DATA FOR THE VIEW
        // ------------------------------------------------------------
        $requestData = (object) $data;
        
        // Prepare attachments
        $attachments = [];
        if (!empty($data['uploadfile1'])) {
            $attachments[] = [
                'name' => basename($data['uploadfile1']),
                'url' => asset('storage/' . $data['uploadfile1'])
            ];
        }
        if (!empty($data['uploadfile2'])) {
            $attachments[] = [
                'name' => basename($data['uploadfile2']),
                'url' => asset('storage/' . $data['uploadfile2'])
            ];
        }

        // Status configuration
        $status = $data['status'] ?? 'pending';
        $statusConfig = $this->getStatusConfig($status);

        // ------------------------------------------------------------
        // 3. RETURN THE BLADE VIEW WITH DATA
        // ------------------------------------------------------------
        return view('hq-approval.show', [
            'request' => $requestData,
            'attachments' => $attachments,
            'statusConfig' => $statusConfig
        ]);
    }

    /**
     * Process the approval decision (Approve or Reject).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function process(Request $request)
    {
        // Validate CSRF token
        if ($request->ajax()) {
            // For AJAX requests, we need to validate the token manually if it's not in the header
            if (!$request->hasHeader('X-CSRF-TOKEN') || 
                $request->header('X-CSRF-TOKEN') !== csrf_token()) {
                return response()->json([
                    'success' => false,
                    'message' => 'CSRF token mismatch. Please refresh the page and try again.'
                ], 419);
            }
        }

        $requestId = $request->input('request_id');
        $action = $request->input('action'); // 'approve' or 'reject'
        $rejectionReason = $request->input('rejection_reason');
        $approvedById = auth()->id() ?? 1; // Get the logged-in user ID

        // Validate inputs
        if (empty($requestId) || !is_numeric($requestId)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request ID.'
            ], 400);
        }

        if (!in_array($action, ['approve', 'reject'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid action. Must be "approve" or "reject".'
            ], 400);
        }

        // If rejecting, ensure a reason is provided
        if ($action === 'reject' && empty($rejectionReason)) {
            return response()->json([
                'success' => false,
                'message' => 'A rejection reason is required.'
            ], 400);
        }

        try {
            // Check if request exists
            $requestData = DB::table('petty_cash_requests')
                ->where('request_id', $requestId)
                ->first();

            if (!$requestData) {
                return response()->json([
                    'success' => false,
                    'message' => "Request ID #{$requestId} not found."
                ], 404);
            }

            // Check if already processed
            if ($requestData->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => "This request has already been {$requestData->status} and cannot be modified."
                ], 400);
            }

            // Update the request status
            $status = ($action === 'approve') ? 'approved' : 'rejected';
            $updateData = [
                'status' => $status,
                'approved_by' => $approvedById,
                'approved_at' => now(),
                'updated_at' => now()
            ];

            // Add rejection reason if applicable
            if ($action === 'reject') {
                $updateData['rejection_reason'] = $rejectionReason;
            }

            DB::table('petty_cash_requests')
                ->where('request_id', $requestId)
                ->update($updateData);

            // Log the action
            Log::info("HQ Approval: Request #{$requestId} {$action}d by user ID: {$approvedById}", [
                'rejection_reason' => $rejectionReason ?? null
            ]);

            return response()->json([
                'success' => true,
                'message' => "Request #{$requestId} has been {$action}d successfully.",
                'status' => $status
            ]);

        } catch (\Exception $e) {
            Log::error('HQApprovalController: Process error', [
                'request_id' => $requestId,
                'action'     => $action,
                'error'      => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the request. Please try again.'
            ], 500);
        }
    }

    /**
     * Get status configuration for display.
     *
     * @param string $status
     * @return array
     */
    private function getStatusConfig(string $status): array
    {
        $configs = [
            'pending' => [
                'text' => 'Pending',
                'icon' => '⏳',
                'badge_class' => 'badge-warning',
                'bg_color' => '#fff3cd',
                'text_color' => '#856404',
                'border_color' => '#ffc107'
            ],
            'approved' => [
                'text' => 'Approved',
                'icon' => '✅',
                'badge_class' => 'badge-success',
                'bg_color' => '#d4edda',
                'text_color' => '#155724',
                'border_color' => '#28a745'
            ],
            'rejected' => [
                'text' => 'Rejected',
                'icon' => '❌',
                'badge_class' => 'badge-danger',
                'bg_color' => '#f8d7da',
                'text_color' => '#721c24',
                'border_color' => '#dc3545'
            ]
        ];

        return $configs[$status] ?? $configs['pending'];
    }

    /**
     * Render a simple error page with a message.
     *
     * @param  string  $message
     * @return \Illuminate\View\View
     */
    private function renderErrorPage(string $message)
    {
        return view('hq-approval.error', ['message' => $message]);
    }
}