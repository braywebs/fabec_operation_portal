<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';
        
        $availableReports = $this->getAvailableReports($userRole);
        
        $this->applyDateFilters($request);
        $statistics = $this->getDashboardStatistics($request);
        
        return view('reports.index', [
            'availableReports' => $availableReports,
            'userRole'         => $userRole,
            'statistics'       => $statistics,
            'filters'          => $request->all(),
        ]);
    }

    public function preview(Request $request, $reportType)
    {
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';

        if (!$this->canAccessReport($userRole, $reportType)) {
            abort(403, 'You do not have permission to access this report.');
        }

        $this->applyDateFilters($request);
        $data = $this->getReportData($reportType, $request);

        if (!view()->exists('reports.' . $reportType)) {
            abort(404, "Report view 'reports.{$reportType}' not found.");
        }

        return view('reports.' . $reportType, $data);
    }

    public function generatePDF(Request $request, $reportType)
    {
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';
        
        if (!$this->canAccessReport($userRole, $reportType)) {
            return redirect()->back()->with('error', 'You do not have permission to access this report.');
        }
        
        $this->applyDateFilters($request);
        $data = $this->getReportData($reportType, $request);

        $pdfView = 'reports.' . $reportType . '_pdf';
        if (!view()->exists($pdfView)) {
            $pdfView = 'reports.' . $reportType;
        }

        $pdf = Pdf::loadView($pdfView, $data)
                  ->setPaper('a4', 'landscape')
                  ->setOptions([
                      'defaultFont' => 'DejaVu Sans',
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled' => false,
                  ]);

        return $pdf->download($reportType . '_report_' . date('Ymd_His') . '.pdf');
    }

    public function exportExcel(Request $request, $reportType)
    {
        return back()->with('info', 'Excel export is disabled.');
    }

    public function exportCSV(Request $request, $reportType)
    {
        return back()->with('info', 'CSV export is disabled.');
    }

    public function printReport(Request $request, $reportType)
    {
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';

        if (!$this->canAccessReport($userRole, $reportType)) {
            abort(403, 'You do not have permission to access this report.');
        }

        $this->applyDateFilters($request);
        $data = $this->getReportData($reportType, $request);

        if (!view()->exists('reports.' . $reportType)) {
            abort(404, "Report view 'reports.{$reportType}' not found.");
        }

        return view('reports.' . $reportType, array_merge($data, ['print' => true]));
    }

    public function getReportDataAjax(Request $request, $reportType)
    {
        $user = Auth::user();
        $user->load('role');
        $userRole = $user->role?->role_name ?? 'User';

        if (!$this->canAccessReport($userRole, $reportType)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $this->applyDateFilters($request);
        $data = $this->getReportData($reportType, $request);

        return response()->json($data);
    }

    public function getStatistics(Request $request)
    {
        $this->applyDateFilters($request);
        $stats = $this->getDashboardStatistics($request);
        return response()->json($stats);
    }

    // ----------------------------------------------------------------------
    //  FILTER / STATISTICS HELPERS
    // ----------------------------------------------------------------------

    private function applyDateFilters(Request $request)
    {
        if ($request->filled('month')) {
            $month = $request->input('month');
            try {
                $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
                $end   = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
                $request->merge([
                    'from_date' => $start->toDateString(),
                    'to_date'   => $end->toDateString(),
                ]);
                return;
            } catch (\Exception $e) {
                // fall through
            }
        }

        if (!$request->filled('from_date') && !$request->filled('to_date')) {
            $request->merge([
                'from_date' => Carbon::now()->startOfMonth()->toDateString(),
                'to_date'   => Carbon::now()->endOfMonth()->toDateString(),
            ]);
        }
    }

    private function getDashboardStatistics(Request $request)
    {
        $user = Auth::user();
        $user->load('role');
        $role = $user->role?->role_name ?? 'User';

        $query = DB::table('requests');
        $allAccessRoles = ['CEO', 'DAF', 'Admin', 'Super Admin', 'FM'];

        if (in_array($role, $allAccessRoles) && $request->filled('department')) {
            $query->where('department_name', $request->department);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $total_requests      = $query->count();
        $approved_requests   = (clone $query)->where('status', 'approved')->count();
        $pending_requests    = (clone $query)->where('status', 'pending')->count();
        $rejected_requests   = (clone $query)->where('status', 'rejected')->count();
        $ceo_approved_requests = (clone $query)->where('status', 'ceo_approved')->count();
        $processed_requests  = (clone $query)->where('status', 'processed')->count();

        $total_amount_all    = (clone $query)->sum('total_amount') ?? 0;
        $total_amount_approved = (clone $query)->where('status', 'approved')->sum('total_amount') ?? 0;
        $total_amount_pending = (clone $query)->where('status', 'pending')->sum('total_amount') ?? 0;
        $total_amount_rejected = (clone $query)->where('status', 'rejected')->sum('total_amount') ?? 0;
        $total_amount_ceo_approved = (clone $query)->where('status', 'ceo_approved')->sum('total_amount') ?? 0;
        $total_amount_processed = (clone $query)->where('status', 'processed')->sum('total_amount') ?? 0;

        return [
            'total_requests'         => $total_requests,
            'approved_requests'      => $approved_requests,
            'pending_requests'       => $pending_requests,
            'rejected_requests'      => $rejected_requests,
            'ceo_approved_requests'  => $ceo_approved_requests,
            'processed_requests'     => $processed_requests,
            'total_amount_all'       => $total_amount_all,
            'total_amount_approved'  => $total_amount_approved,
            'total_amount_pending'   => $total_amount_pending,
            'total_amount_rejected'  => $total_amount_rejected,
            'total_amount_ceo_approved' => $total_amount_ceo_approved,
            'total_amount_processed' => $total_amount_processed,
        ];
    }

    // ----------------------------------------------------------------------
    //  REPORT DEFINITIONS & ACCESS
    // ----------------------------------------------------------------------

    private function getAvailableReports($role)
    {
        $reports = [];
        $reports['user'] = [
            'my_requests' => 'My Requests',
        ];
        
        if (in_array($role, ['GM', 'PO', 'IT', 'HR'])) {
            $reports['department'] = [
                'department_requests' => 'Department Requests',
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

    private function canAccessReport($role, $reportType)
    {
        if ($reportType == 'my_requests') {
            return true;
        }

        $executiveReports = ['executive_summary', 'department_spending', 'site_spending', 'approval_metrics', 'audit_trail', 'financial_overview'];
        $financeReports = ['approved_requests', 'payment_requests', 'budget_utilization', 'monthly_summary'];
        $departmentReports = ['department_requests'];
        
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

    private function getReportData($reportType, $request)
    {
        switch ($reportType) {
            case 'executive_summary':
                return $this->getExecutiveSummary($request);
            case 'approved_requests':
                return $this->getApprovedRequests($request);
            case 'department_spending':
                return $this->getDepartmentSpending($request);
            case 'payment_requests':
                return $this->getPaymentRequests($request);
            case 'budget_utilization':
                return $this->getBudgetUtilization($request);
            case 'my_requests':
                return $this->getMyRequests($request, false);
            case 'department_requests':
                return $this->getMyRequests($request, true);
            // --- Stubs ---
            case 'monthly_summary':
                return $this->getMonthlySummary($request);
            case 'site_spending':
                return $this->getSiteSpending($request);
            case 'approval_metrics':
                return $this->getApprovalMetrics($request);
            case 'audit_trail':
                return $this->getAuditTrail($request);
            case 'financial_overview':
                return $this->getFinancialOverview($request);
            default:
                abort(400, 'Unsupported report type.');
        }
    }

    // ----------------------------------------------------------------------
    //  MY REQUESTS / DEPARTMENT REQUESTS (with sorting)
    // ----------------------------------------------------------------------

    private function getMyRequests($request, $isDepartmentReport = false)
    {
        $user = Auth::user();
        $user->load('role');
        $role = $user->role?->role_name ?? 'User';

        $roleDepartmentMap = [
            'HR' => 'Human Resource (HR)',
            'IT' => 'Informatics',
            'GM' => 'Engineering',
            'SM' => 'Engineering',
            'SE' => 'Engineering',
            'PO' => 'Administration',
        ];

        $allAccessRoles = ['CEO', 'DAF', 'Admin', 'Super Admin', 'FM'];

        $query = DB::table('requests');

        if (in_array($role, $allAccessRoles)) {
            if ($request->filled('department')) {
                $query->where('department_name', $request->department);
            }
        } elseif (array_key_exists($role, $roleDepartmentMap)) {
            $department = $roleDepartmentMap[$role];
            $query->where('department_name', $department);
        } else {
            $query->where('user_id', $user->id);
        }

        // Date filters
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        // Other filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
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

        // Sorting
        $sortBy = $request->input('sort_by', $isDepartmentReport ? 'department_name' : 'created_at');
        $sortOrder = $request->input('sort_order', 'asc');
        $allowedSortColumns = ['department_name', 'created_at', 'total_amount', 'status', 'request_name'];
        if (!in_array($sortBy, $allowedSortColumns)) {
            $sortBy = 'created_at';
        }
        $sortOrder = strtolower($sortOrder) === 'desc' ? 'desc' : 'asc';

        $query->orderBy($sortBy, $sortOrder);

        $requests = $query->paginate(15);

        // Statistics – we clone the query but do NOT clear orders (not needed for aggregates)
        $filteredQuery = clone $query;
        // No $filteredQuery->getQuery()->orders = null; // <-- removed

        $total_requests        = $filteredQuery->count();
        $approved_requests     = (clone $filteredQuery)->where('status', 'approved')->count();
        $pending_requests      = (clone $filteredQuery)->where('status', 'pending')->count();
        $rejected_requests     = (clone $filteredQuery)->where('status', 'rejected')->count();
        $ceo_approved_requests = (clone $filteredQuery)->where('status', 'ceo_approved')->count();
        $processed_requests    = (clone $filteredQuery)->where('status', 'processed')->count();

        $total_amount_all           = (clone $filteredQuery)->sum('total_amount') ?? 0;
        $total_amount_approved      = (clone $filteredQuery)->where('status', 'approved')->sum('total_amount') ?? 0;
        $total_amount_pending       = (clone $filteredQuery)->where('status', 'pending')->sum('total_amount') ?? 0;
        $total_amount_rejected      = (clone $filteredQuery)->where('status', 'rejected')->sum('total_amount') ?? 0;
        $total_amount_ceo_approved  = (clone $filteredQuery)->where('status', 'ceo_approved')->sum('total_amount') ?? 0;
        $total_amount_processed     = (clone $filteredQuery)->where('status', 'processed')->sum('total_amount') ?? 0;

        // Department dropdown
        if (in_array($role, $allAccessRoles)) {
            $departments = DB::table('requests')->distinct()->pluck('department_name')->filter()->values();
        } elseif (array_key_exists($role, $roleDepartmentMap)) {
            $departments = collect([$roleDepartmentMap[$role]]);
        } else {
            $departments = DB::table('requests')
                            ->where('user_id', $user->id)
                            ->distinct()
                            ->pluck('department_name')
                            ->filter()
                            ->values();
        }

        $statuses = ['pending', 'approved', 'rejected', 'processed', 'ceo_approved'];

        $reportTitle = $isDepartmentReport ? 'Department Requests' : 'My Requests';
        $displayDepartment = null;
        if ($isDepartmentReport && array_key_exists($role, $roleDepartmentMap)) {
            $displayDepartment = $roleDepartmentMap[$role];
        } elseif (!$isDepartmentReport && in_array($role, $allAccessRoles) && $request->filled('department')) {
            $displayDepartment = $request->department;
        }

        return [
            'requests'               => $requests,
            'total_requests'         => $total_requests,
            'approved_requests'      => $approved_requests,
            'pending_requests'       => $pending_requests,
            'rejected_requests'      => $rejected_requests,
            'ceo_approved_requests'  => $ceo_approved_requests,
            'processed_requests'     => $processed_requests,
            'total_amount_all'       => $total_amount_all,
            'total_amount_approved'  => $total_amount_approved,
            'total_amount_pending'   => $total_amount_pending,
            'total_amount_rejected'  => $total_amount_rejected,
            'total_amount_ceo_approved' => $total_amount_ceo_approved,
            'total_amount_processed' => $total_amount_processed,
            'departments'            => $departments,
            'statuses'               => $statuses,
            'filters'                => $request->all(),
            'reportTitle'            => $reportTitle,
            'displayDepartment'      => $displayDepartment,
            'userRole'               => $role,
            'isDepartmentReport'     => $isDepartmentReport,
            'sort_by'                => $sortBy,
            'sort_order'             => $sortOrder,
        ];
    }

    // ----------------------------------------------------------------------
    //  OTHER REPORT METHODS (stubs)
    // ----------------------------------------------------------------------

    private function getExecutiveSummary($request)
    {
        $query = DB::table('requests');
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        return [
            'total_requests' => $query->count(),
            'total_approved' => (clone $query)->where('status', 'approved')->count(),
            'total_pending' => (clone $query)->where('status', 'pending')->count(),
            'total_rejected' => (clone $query)->where('status', 'rejected')->count(),
            'total_amount' => $query->sum('total_amount') ?? 0,
            'ceo_approved' => (clone $query)->where('status', 'ceo_approved')->count(),
            'hq_approved' => (clone $query)->where('status', 'approved')->count(),
            'generated_at' => now(),
            'generated_by' => Auth::user()->username ?? 'System',
            'filters' => $request->all(),
        ];
    }

    private function getApprovedRequests($request)
    {
        $query = DB::table('requests')
            ->leftJoin('approval_logs', 'requests.request_id', '=', 'approval_logs.request_id')
            ->whereIn('requests.status', ['approved', 'ceo_approved']);
        
        if ($request->filled('from_date')) {
            $query->whereDate('requests.created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('requests.created_at', '<=', $request->to_date);
        }
        if ($request->filled('department')) {
            $query->where('requests.department_name', $request->department);
        }
        
        return [
            'requests' => $query->get(),
            'generated_at' => now(),
            'filters' => $request->all(),
        ];
    }

    private function getDepartmentSpending($request)
    {
        $query = DB::table('requests')
            ->whereIn('status', ['approved', 'ceo_approved']);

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

        $departments = $query->select(
                'department_name',
                DB::raw('COUNT(*) as request_count'),
                DB::raw('SUM(total_amount) as total_amount'),
                DB::raw('AVG(total_amount) as average_amount')
            )
            ->groupBy('department_name')
            ->orderBy('total_amount', 'DESC')
            ->get();

        return [
            'departments'     => $departments,
            'total_spending'  => $departments->sum('total_amount'),
            'total_requests'  => $departments->sum('request_count'),
            'generated_at'    => now(),
            'filters'         => $request->all(),
        ];
    }

    // Stubs
    private function getPaymentRequests($request) { return ['requests' => collect([]), 'message' => 'Not implemented']; }
    private function getBudgetUtilization($request) { return ['budget_data' => [], 'message' => 'Not implemented']; }
    private function getMonthlySummary($request) { return ['title' => 'Monthly Financial Summary', 'message' => 'Not implemented']; }
    private function getSiteSpending($request) { return ['title' => 'Site-wise Spending', 'message' => 'Not implemented']; }
    private function getApprovalMetrics($request) { return ['title' => 'Approval Metrics', 'message' => 'Not implemented']; }
    private function getAuditTrail($request) { return ['title' => 'Complete Audit Trail', 'message' => 'Not implemented']; }
    private function getFinancialOverview($request) { return ['title' => 'Financial Overview', 'message' => 'Not implemented']; }

    // ----------------------------------------------------------------------
    //  SCHEDULING ROUTES (stubs)
    // ----------------------------------------------------------------------
    public function schedule(Request $request) { /* ... */ }
    public function scheduledReports() { /* ... */ }
    public function deleteSchedule($id) { /* ... */ }
    public function downloadScheduled($id) { /* ... */ }
    public function emailReport(Request $request) { /* ... */ }
}