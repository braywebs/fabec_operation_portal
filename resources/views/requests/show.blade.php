@extends('layouts.app')
@use('Illuminate\Support\Facades\Storage')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Request Details #{{ $request->id }}</h2>
        <a href="{{ route('dashboard.index') }}" class="btn">Back to Dashboard</a>
    </div>

    <table style="margin-bottom: 2rem;">
        <tr>
            <th>Requester</th>
            <td>{{ $request->request_name }}</td>
            <th>Date</th>
            <td>{{ $request->date }}</td>
        </tr>
        <tr>
            <th>Department</th>
            <td>{{ $request->department_name }}</td>
            <th>Site</th>
            <td>{{ $request->site }}</td>
        </tr>
        <tr>
            <th>Service Category</th>
            <td>{{ $request->service_category }}</td>
            <th>Mode of Payment</th>
            <td>{{ $request->mode_of_payment }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $request->phone_no }}</td>
            <th>Status</th>
            <td>
                <span
                    style="padding: 4px 8px; border-radius: 4px; color: white; background: 
                {{ $request->status == 'approved' ? '#28a745' : ($request->status == 'rejected' ? '#dc3545' : '#ffc107') }}">
                    {{ ucfirst($request->status) }}
                </span>
            </td>
        </tr>
        <tr>
            <th>Amount</th>
            <td>{{ number_format($request->total_amount, 2) }}</td>
            <th>Words</th>
            <td>{{ $request->words_amount }}</td>
        </tr>
        <tr>
            <th colspan="4">Description</th>
        </tr>
        <tr>
            <td colspan="4">{{ $request->description }}</td>
        </tr>
        @if($request->status == 'rejected')
        <tr>
            <th colspan="4" style="background: #f8d7da; color: #721c24;">Rejection Reason</th>
        </tr>
        <tr>
            <td colspan="4" style="color: #721c24;">{{ $request->rejection_reason }}</td>
        </tr>
        @endif
    </table>

    <div style="display: flex; gap: 1rem; margin-bottom: 2rem;">
        @if($request->attachment1)
        <a href="{{ Storage::url($request->attachment1) }}" target="_blank" class="btn">View Attachment 1</a>
        @endif
        @if($request->attachment2)
        <a href="{{ Storage::url($request->attachment2) }}" target="_blank" class="btn">View Attachment 2</a>
        @endif
    </div>

    @if($request->status == 'pending')
    <div style="margin-top: 2rem; border-top: 1px solid #ddd; padding-top: 1rem;">
        <h3>Approval Actions</h3>
        <form action="{{ route('requests.approve', $request->id) }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-primary"
                onclick="return confirm('Are you sure you want to approve this request?')">Approve</button>
        </form>

        <button onclick="document.getElementById('reject-form').style.display='block'"
            class="btn btn-danger">Reject</button>

        <form id="reject-form" action="{{ route('requests.reject', $request->id) }}" method="POST"
            style="display: none; margin-top: 1rem; background: #f9f9f9; padding: 1rem; border-radius: 4px;">
            @csrf
            <textarea name="rejection_reason" placeholder="Reason for rejection" required
                style="width: 100%; height: 100px;"></textarea>
            <button type="submit" class="btn btn-danger" style="margin-top: 0.5rem;">Confirm Rejection</button>
            <button type="button" onclick="document.getElementById('reject-form').style.display='none'" class="btn"
                style="background: #6c757d; margin-top: 0.5rem;">Cancel</button>
        </form>
    </div>
    @endif
</div>
@endsection