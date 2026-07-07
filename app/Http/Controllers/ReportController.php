<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Display report generation dashboard
     */
    public function index()
    {
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';
        
        $availableReports = $this->getAvailableReports($userRole);
        
        return view('reports.index', [
            'availableReports' => $availableReports,
            'userRole' => $userRole
        ]);
    }

    /**
     * Get available reports based on user role
     */
    private function getAvailableReports($role)
    {
        $reports = [];
        
        $reports['user'] = [
            'my_requests' => 'My Requests',
        ];
        
        if (in_array($role, ['GM', 'PO', 'IT', 'HR'])) {
            $reports['department'] = [
                'department_requests' => 'Department Requests',
                'my_approvals' => 'My Approvals',
            ];
        }
        
        if ($role == 'FM') {
            $reports['finance'] = [
                'approved_requests' => 'Approved Requests',
                'payment_requests' => 'Pending Payment Requests',
                'budget_utilization' => 'Budget Utilization',
                'monthly_summary' => 'Monthly Financial Summary',
            ];
        }
        
        if (in_array($role, ['CEO', 'DAF', 'Admin', 'Super Admin'])) {
            $reports['executive'] = [
                'executive_summary' => 'Executive Summary',
                'department_spending' => 'Department Spending Analysis',
                'site_spending' => 'Site-wise Spending',
                'approval_metrics' => 'Approval Metrics',
                'audit_trail' => 'Complete Audit Trail',
                'financial_overview' => 'Financial Overview',
            ];
        }
        
        return $reports;
    }

    /**
     * Preview a report in HTML
     */
    public function preview($reportType)
    {
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';

        if (!$this->canAccessReport($userRole, $reportType)) {
            abort(403, 'You do not have permission to access this report.');
        }

        $data = $this->getReportData($reportType, request());

        return view('reports.' . $reportType, $data);
    }

    /**
     * Generate and download PDF report
     */
    public function generatePDF(Request $request, $reportType)
    {
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';
        
        if (!$this->canAccessReport($userRole, $reportType)) {
            return redirect()->back()->with('error', 'You do not have permission to access this report.');
        }
        
        $data = $this->getReportData($reportType, $request);
        
        $pdf = PDF::loadView('reports.' . $reportType, $data);
        return $pdf->download($reportType . '_' . date('Y-m-d') . '.pdf');
    }

    /**
     * Export to Excel
     */
    public function exportExcel(Request $request, $reportType)
    {
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';
        
        if (!$this->canAccessReport($userRole, $reportType)) {
            return redirect()->back()->with('error', 'You do not have permission to access this report.');
        }
        
        $data = $this->getReportData($reportType, $request);
        
        return Excel::download(new ReportExport($data), $reportType . '_' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Check if user can access a specific report
     */
    private function canAccessReport($role, $reportType)
    {
        if ($reportType == 'my_requests') {
            return true;
        }

        $executiveReports = ['executive_summary', 'department_spending', 'site_spending', 'approval_metrics', 'audit_trail', 'financial_overview'];
        $financeReports = ['approved_requests', 'payment_requests', 'budget_utilization', 'monthly_summary'];
        $departmentReports = ['department_requests', 'my_approvals'];
        
        if (in_array($role, ['CEO', 'DAF', 'Admin', 'Super Admin'])) {
            return true;
        }
        
        if ($role == 'FM' && in_array($reportType, $financeReports)) {
            return true;
        }
        
        if (in_array($role, ['GM', 'PO', 'IT', 'HR']) && in_array($reportType, $departmentReports)) {
            return true;
        }
        
        return false;
    }

    /**
     * Get report data based on type
     */
    private function getReportData($reportType, $request)
    {
        $data = [];
        
        switch ($reportType) {
            case 'executive_summary':
                $data = $this->getExecutiveSummary();
                break;
            case 'approved_requests':
                $data = $this->getApprovedRequests($request);
                break;
            case 'department_spending':
                $data = $this->getDepartmentSpending($request);
                break;
            case 'payment_requests':
                $data = $this->getPaymentRequests($request);
                break;
            case 'budget_utilization':
                $data = $this->getBudgetUtilization($request);
                break;
            case 'my_requests':
                $data = $this->getMyRequests($request);
                break;
            default:
                $data = ['error' => 'Report type not found'];
        }
        
        return $data;
    }

    /**
     * ----------------------------------------------------------------------
     *  MY REQUESTS REPORT – with full filtering and amount summaries
     * ----------------------------------------------------------------------
     * Filters applied:
     *   - Department (exact match)
     *   - Status (exact match)
     *   - Date range (from_date, to_date)
     *   - Amount range (min_amount, max_amount)
     *   - Requester name (partial match on request_name)
     * ----------------------------------------------------------------------
     * Returns: paginated requests, statistics (counts & amounts) based on
     *          filtered data, and dropdown options for department & status.
     */
    private function getMyRequests($request)
    {
        $user = Auth::user();

        // 1) Start with the base query – only the current user's requests
        $query = DB::table('requests')->where('user_id', $user->id);

        // 2) Apply filters (all optional)
        if ($request->filled('department')) {
            $query->where('department_name', $request->department);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        if ($request->filled('min_amount')) {
            $query->where('total_amount', '>=', $request->min_amount);
        }
        if ($request->filled('max_amount')) {
            $query->where('total_amount', '<=', $request->max_amount);
        }
        if ($request->filled('requester_name')) {
            $query->where('request_name', 'like', '%' . $request->requester_name . '%');
        }

        // 3) Paginate the results (15 per page)
        $requests = $query->orderBy('created_at', 'desc')->paginate(15);

        // 4) Compute statistics on the SAME filtered data (clone to avoid modifying $query)
        $filteredQuery = clone $query;

        // --- Counts ---
        $total_requests        = $filteredQuery->count();
        $approved_requests     = (clone $filteredQuery)->where('status', 'approved')->count();
        $pending_requests      = (clone $filteredQuery)->where('status', 'pending')->count();
        $rejected_requests     = (clone $filteredQuery)->where('status', 'rejected')->count();
        $ceo_approved_requests = (clone $filteredQuery)->where('status', 'ceo_approved')->count();
        $processed_requests    = (clone $filteredQuery)->where('status', 'processed')->count();

        // --- Amount sums ---
        $total_amount_all           = (clone $filteredQuery)->sum('total_amount') ?? 0;
        $total_amount_approved      = (clone $filteredQuery)->where('status', 'approved')->sum('total_amount') ?? 0;
        $total_amount_pending       = (clone $filteredQuery)->where('status', 'pending')->sum('total_amount') ?? 0;
        $total_amount_rejected      = (clone $filteredQuery)->where('status', 'rejected')->sum('total_amount') ?? 0;
        $total_amount_ceo_approved  = (clone $filteredQuery)->where('status', 'ceo_approved')->sum('total_amount') ?? 0;
        $total_amount_processed     = (clone $filteredQuery)->where('status', 'processed')->sum('total_amount') ?? 0;

        // 5) Get distinct departments for the filter dropdown (only those with requests from this user)
        $departments = DB::table('requests')
                        ->where('user_id', $user->id)
                        ->distinct()
                        ->pluck('department_name')
                        ->filter()      // remove empty values
                        ->values();

        // 6) List of possible statuses (used in the filter dropdown)
        $statuses = ['pending', 'approved', 'rejected', 'processed', 'ceo_approved'];

        // 7) Return all data to the view
        return [
            'requests'                    => $requests,
            'total_requests'              => $total_requests,
            'approved_requests'           => $approved_requests,
            'pending_requests'            => $pending_requests,
            'rejected_requests'           => $rejected_requests,
            'ceo_approved_requests'       => $ceo_approved_requests,
            'processed_requests'          => $processed_requests,
            'total_amount_all'            => $total_amount_all,
            'total_amount_approved'       => $total_amount_approved,
            'total_amount_pending'        => $total_amount_pending,
            'total_amount_rejected'       => $total_amount_rejected,
            'total_amount_ceo_approved'   => $total_amount_ceo_approved,
            'total_amount_processed'      => $total_amount_processed,
            'departments'                 => $departments,
            'statuses'                    => $statuses,
            'filters'                     => $request->all(),
        ];
    }

    /**
     * Get executive summary data
     */
    private function getExecutiveSummary()
    {
        $totalRequests = DB::table('requests')->count();
        $totalApproved = DB::table('requests')->where('status', 'approved')->count();
        $totalPending = DB::table('requests')->where('status', 'pending')->count();
        $totalRejected = DB::table('requests')->where('status', 'rejected')->count();
        $totalAmount = DB::table('requests')->sum('total_amount');
        $ceoApproved = DB::table('requests')
            ->where('status', 'ceo_approved')
            ->count();
        $hqApproved = DB::table('requests')
            ->where('status', 'approved')
            ->count();
        
        return [
            'total_requests' => $totalRequests,
            'total_approved' => $totalApproved,
            'total_pending' => $totalPending,
            'total_rejected' => $totalRejected,
            'total_amount' => $totalAmount,
            'ceo_approved' => $ceoApproved,
            'hq_approved' => $hqApproved,
            'generated_at' => now(),
            'generated_by' => Auth::user()->username ?? 'System'
        ];
    }

    /**
     * Get approved requests report
     */
    private function getApprovedRequests($request)
    {
        $query = DB::table('requests')
            ->leftJoin('approval_logs', 'requests.request_id', '=', 'approval_logs.request_id')
            ->where(function($q) {
                $q->where('requests.status', 'ceo_approved')
                  ->orWhere('requests.status', 'approved');
            });
        
        if ($request->filled('from_date')) {
            $query->whereDate('requests.created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('requests.created_at', '<=', $request->to_date);
        }
        if ($request->filled('department')) {
            $query->where('requests.department_name', $request->department);
        }
        
        $requests = $query->get();
        
        return [
            'requests' => $requests,
            'generated_at' => now(),
            'filters' => $request->all()
        ];
    }

    /**
     * Get department spending
     */
    private function getDepartmentSpending($request)
    {
        $departmentSpending = DB::table('requests')
            ->select('department_name', 
                     DB::raw('COUNT(*) as request_count'),
                     DB::raw('SUM(total_amount) as total_amount'),
                     DB::raw('AVG(total_amount) as average_amount'))
            ->whereIn('status', ['approved', 'ceo_approved'])
            ->groupBy('department_name')
            ->orderBy('total_amount', 'DESC')
            ->get();
        
        $totalOverall = DB::table('requests')
            ->whereIn('status', ['approved', 'ceo_approved'])
            ->sum('total_amount');
        
        return [
            'department_spending' => $departmentSpending,
            'total_overall' => $totalOverall,
            'generated_at' => now()
        ];
    }

    /**
     * Stub for payment requests – implement as needed
     */
    private function getPaymentRequests($request)
    {
        return [
            'requests' => collect([]),
            'message' => 'Payment requests report not yet implemented.'
        ];
    }

    /**
     * Stub for budget utilization – implement as needed
     */
    private function getBudgetUtilization($request)
    {
        return [
            'budget_data' => [],
            'message' => 'Budget utilization report not yet implemented.'
        ];
    }
}