@extends('layouts.app')

@section('content')
<div class="card">
    <h2>New Petty Cash Request</h2>
    <form method="POST" action="{{ route('requests.store') }}" enctype="multipart/form-data">
        @csrf
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div><label>Requester Name</label><input type="text" name="request_name"
                    value="{{ auth()->user()->tryGet('name') ?? auth()->user()->email }}" required></div>
            <div><label>Date</label><input type="date" name="date" value="{{ date('Y-m-d') }}" required></div>
            <div><label>Department</label><input type="text" name="department_name" required></div>
            <div><label>Site</label><input type="text" name="site" value="{{ auth()->user()->site }}" required></div>
            <div><label>Service Category</label><input type="text" name="service_category" required></div>
            <div><label>Mode of Payment</label><input type="text" name="mode_of_payment"></div>
            <div><label>Phone No</label><input type="text" name="phone_no" required></div>
            <div><label>Total Amount</label><input type="number" step="0.01" name="total_amount" required></div>
            <div style="grid-column: span 2;"><label>Amount in Words</label><input type="text" name="words_amount"
                    required></div>
            <div style="grid-column: span 2;"><label>Description</label><textarea name="description" required
                    style="height: 100px;"></textarea></div>
            <div><label>Attachment 1</label><input type="file" name="attachment1"></div>
            <div><label>Attachment 2</label><input type="file" name="attachment2"></div>
        </div>
        <button type="submit" class="btn btn-primary" style="margin-top: 1rem; width: 100%;">Submit Request</button>
    </form>
</div>
@endsection