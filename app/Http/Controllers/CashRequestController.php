<?php

namespace App\Http\Controllers;

use App\Models\cashrequest as PettyCashRequest;
use App\Models\User;
use App\Mail\RequestNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class CashRequestController extends Controller
{
    /**
     * Store a newly created request in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'request_name' => 'required|string|max:255',
            'date' => 'required|date',
            'department_name' => 'required|string|max:255',
            'site' => 'required|string|max:255',
            'service_category' => 'required|string|max:255',
            'mode_of_payment' => 'nullable|string|max:255',
            'bank_no' => 'nullable|string|max:100',
            'phone_no' => 'required|string|max:20',
            'description' => 'required|string',
            'total_amount' => 'required|numeric',
            'words_amount' => 'required|string|max:255',
            'uploadfile1' => 'nullable|file|max:10240',
            'uploadfile2' => 'nullable|file|max:10240',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Handle file uploads
        $uploadfile1 = '';
        $uploadfile2 = '';

        if ($request->hasFile('uploadfile1') && $request->file('uploadfile1')->isValid()) {
            $uploadfile1 = time() . '_1_' . $request->file('uploadfile1')->getClientOriginalName();
            $request->file('uploadfile1')->move(public_path('uploads'), $uploadfile1);
        }

        if ($request->hasFile('uploadfile2') && $request->file('uploadfile2')->isValid()) {
            $uploadfile2 = time() . '_2_' . $request->file('uploadfile2')->getClientOriginalName();
            $request->file('uploadfile2')->move(public_path('uploads'), $uploadfile2);
        }

        // Get current authenticated user
        $user = Auth::user();
        $username = $user->email;

        // Create the request
        $pettyCashRequest = PettyCashRequest::create([
            'request_name' => $request->request_name,
            'date' => $request->date,
            'department_name' => $request->department_name,
            'site' => $request->site,
            'service_category' => $request->service_category,
            'mode_of_payment' => $request->mode_of_payment,
            'bank_no' => $request->bank_no,
            'phone_no' => $request->phone_no,
            'description' => $request->description,
            'total_amount' => $request->total_amount,
            'words_amount' => $request->words_amount,
            'uploadfile1' => $uploadfile1,
            'uploadfile2' => $uploadfile2,
            'username' => $username,
        ]);

        // Get the department name for the created request
        $department_name = $pettyCashRequest->department_name;

        // Prepare email data
        $emailData = [
            'request_name' => $request->request_name,
            'department_name' => $department_name,
            'date' => $request->date,
            'site' => $request->site,
            'total_amount' => $request->total_amount,
            'description' => $request->description,
        ];

        // Define roles
        $hq_roles = ['PSL', 'CE', 'HSE', 'HR', 'ADMIN', 'IT', 'MM', 'CTO'];
        $total = floatval($request->total_amount);
        $recipientQuery = collect();

        // Get user role
        $user_role = $user->role;

        // Decision logic for notifications
        if ($user_role === 'NSW') {
            $recipientQuery = User::whereIn('role', ['SE', 'SM'])->get();
        } elseif (in_array($user_role, ['SE', 'SM'])) {
            $recipientQuery = User::whereIn('role', $hq_roles)->get();
        } elseif (in_array($user_role, $hq_roles)) {
            if ($total > 200000) {
                $recipientQuery = User::where('role', 'PO')->get();
            } else {
                $recipientQuery = User::where('role', 'FM')->get();
            }
        } elseif ($user_role === 'PO') {
            $recipientQuery = User::whereIn('role', ['DAF', 'ECO'])->get();
        } elseif ($user_role === 'CEO') {
            $recipientQuery = User::where('role', 'FM')->get();
        }

        // Send notifications
        if ($recipientQuery->isNotEmpty()) {
            $subject = "New Petty Cash Request Pending Confirmation";

            foreach ($recipientQuery as $recipient) {
                $recipient_email = $recipient->email;
                Mail::to($recipient_email)->send(new RequestNotification($subject, $emailData));
            }
        }

        return redirect()->back()->with('success', 'Request Submitted Successfully! Notification sent.');
    }

    /**
     * Display a listing of the requests.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $requests = PettyCashRequest::latest()->paginate(15);
        return view('requests.index', compact('requests'));
    }

    /**
     * Show the form for creating a new request.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('requests.create');
    }

    /**
     * Display the specified request.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $request = PettyCashRequest::findOrFail($id);
        return view('requests.show', compact('request'));
    }

    /**
     * Show the form for editing the specified request.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $request = PettyCashRequest::findOrFail($id);
        return view('requests.edit', compact('request'));
    }

    /**
     * Update the specified request in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // Validate and update logic here
        // Similar validation as store method
    }

    /**
     * Remove the specified request from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $request = PettyCashRequest::findOrFail($id);

        if ($request->uploadfile1 && file_exists(public_path('uploads/' . $request->uploadfile1))) {
            unlink(public_path('uploads/' . $request->uploadfile1));
        }

        if ($request->uploadfile2 && file_exists(public_path('uploads/' . $request->uploadfile2))) {
            unlink(public_path('uploads/' . $request->uploadfile2));
        }

        $request->delete();

        return redirect()->route('requests.index')->with('success', 'Request deleted successfully.');
    }
}