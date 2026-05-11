@extends('layouts.app')

@section('content')

<section class="cards">
  <div class="card">
    <h2>Make Cash Request</h2>
    <p>Submit and track your cash requests online.</p>
    <a href="/cash_request">Go to Cash Request</a>
  </div>
  <div class="card">
    <h2>View Cash Request</h2>
    <p>View and Confirm cash requests online.</p>
    <a href="/hq_requests_list">Go to View request Page</a>
  </div>
  <div class="card">
    <h2>Track Request Progress</h2>
    <p>Keep tracking your request progression status.</p>
    <a href="/track_requests">Go to Request Progress</a>
  </div>
  <div class="card">
    <h2>View All Your Requests</h2>
    <p>View all the requests made in by your ID</p>
    <a href="/view_requests">Go to View all the requests</a>
  </div>
</section>

@endsection