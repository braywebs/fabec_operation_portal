<?php

namespace App\Http\Controllers;

use App\Models\CashRequest;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RequestController extends Controller
{
    /**
     * Display a listing of the requests.
     *
     * @param HttpRequest $request
     * @return \Illuminate\View\View
     */
    public function index(HttpRequest $request)
    {
        $query = CashRequest::where('submitted_by', auth()->id());
        
        // Apply filters
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('from_date') && $request->from_date) {
            $query->where('date', '>=', $request->from_date);
        }
        
        if ($request->has('to_date') && $request->to_date) {
            $query->where('date', '<=', $request->to_date);
        }
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('request_name', 'like', "%{$search}%")
                  ->orWhere('request_id', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $requests = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('requests.create', compact('requests'));
    }

    /**
     * Display all requests for admin (NO user filtering)
     *
     * @param HttpRequest $request
     * @return \Illuminate\View\View
     */
    public function adminIndex(HttpRequest $request)
    {
        $query = CashRequest::query(); // Get ALL requests, not filtered by user
        
        // Apply filters
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('from_date') && $request->from_date) {
            $query->where('date', '>=', $request->from_date);
        }
        
        if ($request->has('to_date') && $request->to_date) {
            $query->where('date', '<=', $request->to_date);
        }
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('request_name', 'like', "%{$search}%")
                  ->orWhere('request_id', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('department_name', 'like', "%{$search}%")
                  ->orWhere('site', 'like', "%{$search}%");
            });
        }
        
        // Apply department filter
        if ($request->has('department') && $request->department) {
            $query->where('department_name', $request->department);
        }
        
        // Apply payment mode filter
        if ($request->has('payment_mode') && $request->payment_mode) {
            $query->where('mode_of_payment', $request->payment_mode);
        }
        
        $requests = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Get statistics for admin dashboard
        $statistics = [
            'total' => CashRequest::count(),
            'pending' => CashRequest::where('status', CashRequest::STATUS_PENDING)->count(),
            'approved' => CashRequest::where('status', CashRequest::STATUS_APPROVED)->count(),
            'rejected' => CashRequest::where('status', CashRequest::STATUS_REJECTED)->count(),
            'processed' => CashRequest::where('status', 'processed')->count(),
            'cancelled' => CashRequest::where('status', CashRequest::STATUS_CANCELLED)->count(),
            'total_amount' => CashRequest::sum('total_amount'),
        ];
        
        return view('dashboard.manage_cash_requests', compact('requests', 'statistics'));
    }

    /**
     * Show the form for creating a new request.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('requests.create');
    }

    /**
     * Store a newly created request in storage.
     *
     * @param HttpRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(HttpRequest $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'request_name' => 'required|string|max:255',
            'date' => 'required|date',
            'department_name' => 'required|string|in:' . implode(',', CashRequest::DEPARTMENTS),
            'site' => 'required|string|max:255',
            'service_category' => 'required|string|max:255',
            'mode_of_payment' => 'required|string|in:' . implode(',', CashRequest::PAYMENT_MODES),
            'bank_name' => 'required_if:mode_of_payment,Bank|nullable|string|max:255',
            'phone_provider' => 'required_if:mode_of_payment,Phone|nullable|string|in:' . implode(',', CashRequest::PHONE_PROVIDERS),
            'phone_no' => 'required|string|max:20',
            'bank_no' => 'nullable|string|max:50',
            'description' => 'required|string|min:10|max:5000',
            'uploadfile1' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'uploadfile2' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'total_amount' => 'required|numeric|min:0.01|max:99999999.99',
            'words_amount' => 'required|string|max:500',
        ], [
            'department_name.in' => 'Please select a valid department.',
            'mode_of_payment.in' => 'Please select a valid payment method.',
            'phone_provider.in' => 'Please select a valid phone service provider.',
            'bank_name.required_if' => 'Bank name is required when payment mode is Bank.',
            'phone_provider.required_if' => 'Phone service provider is required when payment mode is Phone.',
            'total_amount.min' => 'Amount must be greater than zero.',
            'description.min' => 'Please provide a detailed description (minimum 10 characters).'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Handle file uploads
        $uploadfile1Path = null;
        $uploadfile2Path = null;

        if ($request->hasFile('uploadfile1')) {
            $file1 = $request->file('uploadfile1');
            $filename1 = time() . '_1_' . Str::random(10) . '.' . $file1->getClientOriginalExtension();
            $uploadfile1Path = $file1->storeAs('requests', $filename1, 'public');
        }

        if ($request->hasFile('uploadfile2')) {
            $file2 = $request->file('uploadfile2');
            $filename2 = time() . '_2_' . Str::random(10) . '.' . $file2->getClientOriginalExtension();
            $uploadfile2Path = $file2->storeAs('requests', $filename2, 'public');
        }

        // Create the request
        $pettyRequest = CashRequest::create([
            'request_name' => $request->request_name,
            'date' => $request->date,
            'department_name' => $request->department_name,
            'site' => $request->site,
            'service_category' => $request->service_category,
            'mode_of_payment' => $request->mode_of_payment,
            'bank_name' => $request->bank_name,
            'phone_provider' => $request->phone_provider,
            'phone_no' => $request->phone_no,
            'bank_no' => $request->bank_no,
            'description' => $request->description,
            'uploadfile1' => $uploadfile1Path,
            'uploadfile2' => $uploadfile2Path,
            'total_amount' => $request->total_amount,
            'words_amount' => $request->words_amount,
            'status' => CashRequest::STATUS_PENDING,
            'submitted_by' => Auth::id(),
        ]);

        return redirect()->route('view_requests')
            ->with('success', '✅ Petty cash request submitted successfully! Request ID: ' . $pettyRequest->request_id);
    }

    /**
     * Display the tracking page for requests.
     *
     * @param HttpRequest $request
     * @return \Illuminate\View\View
     */
    public function track(HttpRequest $request)
    {
        $query = CashRequest::query();
        
        // Check if user is logged in
        if (auth()->check()) {
            // Show only the logged-in user's requests
            $query->where('submitted_by', auth()->id());
        }
        
        // Apply search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('request_name', 'like', "%{$search}%")
                ->orWhere('request_id', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Apply status filter
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Apply date range filter
        if ($request->has('from_date') && $request->from_date) {
            $query->where('date', '>=', $request->from_date);
        }
        
        if ($request->has('to_date') && $request->to_date) {
            $query->where('date', '<=', $request->to_date);
        }
        
        // Get filtered requests
        $requests = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Calculate statistics
        $baseQuery = CashRequest::query();
        if (auth()->check()) {
            $baseQuery->where('submitted_by', auth()->id());
        }
        
        $totalCount = $baseQuery->count();
        $pendingCount = (clone $baseQuery)->where('status', CashRequest::STATUS_PENDING)->count();
        $approvedCount = (clone $baseQuery)->where('status', CashRequest::STATUS_APPROVED)->count();
        $rejectedCount = (clone $baseQuery)->where('status', CashRequest::STATUS_REJECTED)->count();
        
        return view('requests.track', compact('requests', 'totalCount', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }

    /**
     * Display the specified request.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $pettyRequest = CashRequest::findOrFail($id);
        return view('requests.show', compact('pettyRequest'));
    }

    /**
     * Edit the specified request.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $pettyRequest = CashRequest::findOrFail($id);
        
        // Check if user has permission to edit
        if (auth()->user()->role->role_name !== 'Admin' && $pettyRequest->submitted_by !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('requests.edit', compact('pettyRequest'));
    }

    /**
     * Update the specified request.
     *
     * @param HttpRequest $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(HttpRequest $request, $id)
    {
        $pettyRequest = CashRequest::findOrFail($id);
        
        // Check if user has permission to update
        if (auth()->user()->role->role_name !== 'Admin' && $pettyRequest->submitted_by !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }
        
        $validator = Validator::make($request->all(), [
            'request_name' => 'required|string|max:255',
            'date' => 'required|date',
            'department_name' => 'required|string',
            'site' => 'required|string|max:255',
            'service_category' => 'required|string|max:255',
            'mode_of_payment' => 'required|string',
            'description' => 'required|string|min:10',
            'total_amount' => 'required|numeric|min:0.01',
            'words_amount' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $pettyRequest->update([
            'request_name' => $request->request_name,
            'date' => $request->date,
            'department_name' => $request->department_name,
            'site' => $request->site,
            'service_category' => $request->service_category,
            'mode_of_payment' => $request->mode_of_payment,
            'bank_name' => $request->bank_name,
            'phone_provider' => $request->phone_provider,
            'phone_no' => $request->phone_no,
            'bank_no' => $request->bank_no,
            'description' => $request->description,
            'total_amount' => $request->total_amount,
            'words_amount' => $request->words_amount,
        ]);

        return redirect()->route('requests.show', $id)
            ->with('success', 'Request updated successfully!');
    }

    /**
     * Remove the specified request.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $pettyRequest = CashRequest::findOrFail($id);
        
        // Check if user has permission to delete (Admin only)
        if (auth()->user()->role->role_name !== 'Admin') {
            abort(403, 'Only administrators can delete requests.');
        }
        
        // Delete attached files
        if ($pettyRequest->uploadfile1 && Storage::disk('public')->exists($pettyRequest->uploadfile1)) {
            Storage::disk('public')->delete($pettyRequest->uploadfile1);
        }
        
        if ($pettyRequest->uploadfile2 && Storage::disk('public')->exists($pettyRequest->uploadfile2)) {
            Storage::disk('public')->delete($pettyRequest->uploadfile2);
        }
        
        $pettyRequest->delete();
        
        return redirect()->route('admin.cash_requests')
            ->with('success', 'Request deleted successfully!');
    }

    /**
     * Approve the specified request.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function approve($id)
    {
        $pettyRequest = CashRequest::findOrFail($id);
        $pettyRequest->status = CashRequest::STATUS_APPROVED;
        $pettyRequest->save();

        return redirect()->back()->with('success', 'Request approved successfully!');
    }

    /**
     * Reject the specified request.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function reject($id)
    {
        $pettyRequest = CashRequest::findOrFail($id);
        $pettyRequest->status = CashRequest::STATUS_REJECTED;
        $pettyRequest->save();

        return redirect()->back()->with('success', 'Request rejected!');
    }

    /**
     * Process the specified request.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function process($id)
    {
        $pettyRequest = CashRequest::findOrFail($id);
        $pettyRequest->status = 'processed';
        $pettyRequest->save();

        return redirect()->back()->with('success', 'Request processed successfully!');
    }

    /**
     * Cancel the specified request.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancel($id)
    {
        $pettyRequest = CashRequest::findOrFail($id);
        
        // Only the submitter or admin can cancel
        if (auth()->user()->role->role_name !== 'Admin' && $pettyRequest->submitted_by !== auth()->id()) {
            abort(403, 'Unauthorized access.');
        }
        
        $pettyRequest->status = CashRequest::STATUS_CANCELLED;
        $pettyRequest->save();

        return redirect()->back()->with('success', 'Request cancelled successfully!');
    }

    /**
     * Get statistics for dashboard.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics()
    {
        $userId = auth()->id();
        
        $stats = [
            'total' => CashRequest::where('submitted_by', $userId)->count(),
            'pending' => CashRequest::where('submitted_by', $userId)->where('status', CashRequest::STATUS_PENDING)->count(),
            'approved' => CashRequest::where('submitted_by', $userId)->where('status', CashRequest::STATUS_APPROVED)->count(),
            'processed' => CashRequest::where('submitted_by', $userId)->where('status', 'processed')->count(),
            'rejected' => CashRequest::where('submitted_by', $userId)->where('status', CashRequest::STATUS_REJECTED)->count(),
            'cancelled' => CashRequest::where('submitted_by', $userId)->where('status', CashRequest::STATUS_CANCELLED)->count(),
            'total_amount_pending' => CashRequest::where('submitted_by', $userId)->where('status', CashRequest::STATUS_PENDING)->sum('total_amount'),
            'total_amount_approved' => CashRequest::where('submitted_by', $userId)->where('status', CashRequest::STATUS_APPROVED)->sum('total_amount'),
            'total_amount_processed' => CashRequest::where('submitted_by', $userId)->where('status', 'processed')->sum('total_amount'),
        ];

        return response()->json(['success' => true, 'data' => $stats]);
    }
    
    /**
     * Get admin statistics for dashboard.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function adminStatistics()
    {
        $stats = [
            'total' => CashRequest::count(),
            'pending' => CashRequest::where('status', CashRequest::STATUS_PENDING)->count(),
            'approved' => CashRequest::where('status', CashRequest::STATUS_APPROVED)->count(),
            'rejected' => CashRequest::where('status', CashRequest::STATUS_REJECTED)->count(),
            'processed' => CashRequest::where('status', 'processed')->count(),
            'cancelled' => CashRequest::where('status', CashRequest::STATUS_CANCELLED)->count(),
            'total_amount' => CashRequest::sum('total_amount'),
            'pending_amount' => CashRequest::where('status', CashRequest::STATUS_PENDING)->sum('total_amount'),
            'approved_amount' => CashRequest::where('status', CashRequest::STATUS_APPROVED)->sum('total_amount'),
        ];

        return response()->json(['success' => true, 'data' => $stats]);
    }
}