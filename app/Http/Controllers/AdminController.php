<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * LIST EMPLOYEES
     */
    public function index(): View
    {
        $employees = Employee::with('user')->get();
        return view('dashboard.manage_employees', compact('employees'));
    }

    /**
     * SHOW ADD EMPLOYEE FORM
     */
    public function create(): View
    {
        return view('dashboard.add_employee');
    }

    /**
     * CREATE EMPLOYEE ONLY (NO USER CREATION)
     * This version does NOT require password, role, or site
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate ONLY employee fields - NO password, NO role, NO site
        $request->validate([
            'fullname'   => 'required|string|max:255',
            'email'      => 'required|email|unique:employees,email',
            'phone'      => 'required|string|max:20',
            'gender'     => 'required|in:Male,Female',
            'department' => 'required|string|max:100',
            'position'   => 'required|string|max:100',
            'salary'     => 'required|numeric|min:0',
            'dob'        => 'required|date|before:today',
        ]);

        DB::beginTransaction();

        try {
            // Create employee ONLY (no user creation)
            $employee = Employee::create([
                'fullname'       => $request->fullname,
                'email'          => $request->email,
                'phone'          => $request->phone,
                'gender'         => $request->gender,
                'department_name'=> $request->department, // Match your migration column
                'position'       => $request->position,
                'salary'         => $request->salary,
                'dob'            => Carbon::parse($request->dob),
                'joined_date'    => Carbon::now(),
            ]);

            DB::commit();

            return redirect('/manage_employees')
                ->with('success', 'Employee added successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * OPTIONAL: CREATE USER + EMPLOYEE TOGETHER
     * Use this if you want to create both user and employee at once
     * This version DOES require password, role, site
     */
    public function storeWithUser(Request $request): RedirectResponse
    {
        $request->validate([
            'fullname'   => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6|confirmed',
            'role'       => 'required|string',
            'site'       => 'required|string',
            'phone'      => 'required|string|max:20',
            'gender'     => 'required|in:Male,Female',
            'department' => 'required|string|max:100',
            'position'   => 'required|string|max:100',
            'salary'     => 'required|numeric|min:0',
            'dob'        => 'required|date|before:today',
        ]);

        DB::beginTransaction();

        try {
            // 1. CREATE USER FIRST
            $user = User::create([
                'name'     => $request->fullname,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => $request->role,
                'site'     => $request->site,
            ]);

            // 2. CREATE EMPLOYEE LINKED TO USER
            Employee::create([
                'user_id'         => $user->id,
                'fullname'        => $request->fullname,
                'email'           => $request->email,
                'phone'           => $request->phone,
                'gender'          => $request->gender,
                'department_name' => $request->department,
                'position'        => $request->position,
                'salary'          => $request->salary,
                'dob'             => Carbon::parse($request->dob),
                'joined_date'     => Carbon::now(),
            ]);

            DB::commit();

            return redirect('/manage_employees')
                ->with('success', 'Employee and User created successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * SHOW SINGLE EMPLOYEE
     */
    public function show($id): View
    {
        $employee = Employee::with('user')->findOrFail($id);
        return view('layouts.profile', compact('employee'));
    }

    /**
     * EDIT EMPLOYEE FORM
     */
    public function edit($id): View
    {
        $employee = Employee::findOrFail($id);
        return view('dashboard.update_employee', compact('employee'));
    }

    /**
     * UPDATE EMPLOYEE
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email'    => 'required|email|unique:employees,email,' . $id . ',employee_id',
            'phone'    => 'required|string|max:20',
            'gender'   => 'required|in:Male,Female',
            'position' => 'required|string|max:100',
            'salary'   => 'required|numeric|min:0',
            'dob'      => 'required|date|before:today',
        ]);

        $employee = Employee::findOrFail($id);

        $employee->update([
            'fullname'   => $request->fullname,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'gender'     => $request->gender,
            'position'   => $request->position,
            'salary'     => $request->salary,
            'dob'        => Carbon::parse($request->dob),
        ]);

        return redirect('/manage_employees')
            ->with('success', 'Employee updated successfully');
    }

    /**
     * DELETE EMPLOYEE
     */
    public function destroy($id): RedirectResponse
    {
        $employee = Employee::findOrFail($id);
        
        // Optional: Also delete the associated user if exists
        if ($employee->user_id) {
            User::where('id', $employee->user_id)->delete();
        }
        
        $employee->delete();

        return redirect('/manage_employees')
            ->with('success', 'Employee deleted successfully');
    }
}