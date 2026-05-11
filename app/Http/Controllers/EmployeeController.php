<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees
     * GET: /manage_employees
     */
    public function index()
    {
        $employees = Employee::latest()->paginate(10);
        return view('dashboard.manage_employees', compact('employees'));
    }

    /**
     * Show the form for creating a new employee
     * GET: /add_employee
     */
    public function create()
    {
        return view('dashboard.add_employee');
    }

    /**
     * Store a newly created employee
     * POST: /add_employee
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:Male,Female',
            'department' => 'required|in:IT,HR,ADMINISTRATION,PROCUREMENT,ENGINEERING,SECURITY',
            'position' => 'required|string|max:100',
            'salary' => 'required|numeric|min:0',
            'dob' => 'required|date|before:today',
        ]);

        try {
            $employee = Employee::create([
                'fullname' => $request->fullname,
                'email' => $request->email,
                'phone' => $request->phone,
                'gender' => $request->gender,
                'department_name' => $request->department,
                'position' => $request->position,
                'salary' => $request->salary,
                'dob' => Carbon::parse($request->dob),
                'joined_date' => Carbon::now(),
            ]);

            return redirect('/manage_employees')->with('success', 'Employee added successfully!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified employee
     * GET: /layouts/profile/{id}
     */
    public function show($id)
    {
        try {
            $employee = Employee::findOrFail($id);
            return view('layouts.profile', compact('employee'));
        } catch (\Exception $e) {
            return redirect('/manage_employees')->with('error', 'Employee not found!');
        }
    }

    /**
     * Show the form for editing the specified employee
     * GET: /update_employee/{id}
     */
    public function edit($id)
    {
        try {
            $employee = Employee::findOrFail($id);
            return view('dashboard.update_employee', compact('employee'));
        } catch (\Exception $e) {
            return redirect('/manage_employees')->with('error', 'Employee not found! Please add an employee first.');
        }
    }

    /**
     * Update the specified employee
     * PUT: /update_employee/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $employee = Employee::findOrFail($id);
            
            $request->validate([
                'fullname' => 'required|string|max:255',
                'email' => 'required|email|unique:employees,email,' . $id . ',employee_id',
                'phone' => 'required|string|max:20',
                'gender' => 'required|in:Male,Female',
                'position' => 'required|string|max:100',
                'salary' => 'required|numeric|min:0',
                'dob' => 'required|date|before:today',
            ]);
            
            $employee->update([
                'fullname' => $request->fullname,
                'email' => $request->email,
                'phone' => $request->phone,
                'gender' => $request->gender,
                'position' => $request->position,
                'salary' => $request->salary,
                'dob' => Carbon::parse($request->dob),
            ]);

            return redirect('/manage_employees')->with('success', 'Employee updated successfully!');
            
        } catch (\Exception $e) {
            return redirect('/manage_employees')->with('error', 'Employee not found!');
        }
    }

    /**
     * Remove the specified employee
     * DELETE: /delete_employee/{id}
     */
    public function destroy($id)
    {
        try {
            $employee = Employee::findOrFail($id);
            $employee->delete();
            return redirect('/manage_employees')->with('success', 'Employee deleted successfully!');
        } catch (\Exception $e) {
            return redirect('/manage_employees')->with('error', 'Employee not found!');
        }
    }
}