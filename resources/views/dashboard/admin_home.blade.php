@extends('layouts.admin')

@section('content')

<section class="cards">
  <div class="card">
    <h2>Roles Management</h2>
    <p>Create, edit or remove the roles.</p>
    <a href="/manage_roles">Manage Roles</a>
  </div>
  <div class="card">
    <h2>User Management</h2>
    <p>Create, edit or remove the users accounts.</p>
    <a href="/manage_users">Manage Users Accounts</a>
  </div>
  <div class="card">
    <h2>Manage Manage Employees</h2>
    <p>Review and Manage Employees Data.</p>
    <a href="/manage_employees">Manage Employees Data</a>
  </div>
  <div class="card">
    <h2>Manage Cash Requests</h2>
    <p>Review and Manage submitted cash requests.</p>
    <a href="/manage_cash_requests">Manage Cash Requests</a>
  </div>
  <div class="card">
    <h2>Leave Approvals</h2>
    <p>Approve or reject employee leave requests.</p>
    <a href="#">Manage Leave Requests</a>
  </div>
  <div class="card">
    <h2>Reports Management</h2>
    <p>Generate view and manage financial and HR reports.</p>
    <a href="#">View Reports financial</a>
  </div>
</section>

@endsection