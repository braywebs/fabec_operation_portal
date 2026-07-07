@extends('layouts.app')

@section('content')
<style>
    .approval-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.3s ease;
    }

    .approval-modal-overlay.active {
        display: flex;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .approval-modal {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        max-width: 600px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        animation: slideUp 0.3s ease;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    .approval-modal .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .approval-modal .modal-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
    }

    .approval-modal .modal-header .close-btn {
        background: none;
        border: none;
        font-size: 2rem;
        cursor: pointer;
        color: #a0aec0;
        transition: all 0.3s ease;
        line-height: 1;
    }

    .approval-modal .modal-header .close-btn:hover {
        color: #e53e3e;
        transform: rotate(90deg);
    }

    .approval-modal .request-summary {
        background: #f7fafc;
        border-radius: 12px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .approval-modal .request-summary .row {
        display: flex;
        justify-content: space-between;
        padding: 0.3rem 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .approval-modal .request-summary .row:last-child {
        border-bottom: none;
    }

    .approval-modal .request-summary .label {
        color: #718096;
        font-weight: 600;
    }

    .approval-modal .request-summary .value {
        color: #1a202c;
        font-weight: 700;
    }

    .approval-modal .request-summary .value.amount {
        color: #2b6cb0;
        font-size: 1.1rem;
    }

    .approval-modal .form-group {
        margin-bottom: 1.5rem;
    }

    .approval-modal .form-group label {
        display: block;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .approval-modal .form-group textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        font-family: inherit;
        resize: vertical;
        min-height: 100px;
    }

    .approval-modal .form-group textarea:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .approval-modal .form-group .char-count {
        text-align: right;
        font-size: 0.8rem;
        color: #a0aec0;
        margin-top: 0.3rem;
    }

    .approval-modal .actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid #e2e8f0;
    }

    .approval-modal .actions .btn {
        padding: 0.75rem 2rem;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .approval-modal .actions .btn-approve {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
    }

    .approval-modal .actions .btn-approve:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(72, 187, 120, 0.3);
    }

    .approval-modal .actions .btn-approve:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .approval-modal .actions .btn-cancel {
        background: #e2e8f0;
        color: #4a5568;
    }

    .approval-modal .actions .btn-cancel:hover {
        background: #cbd5e0;
    }

    /* Loading Spinner */
    .spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 0.8s ease-in-out infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Alert Messages */
    .alert {
        padding: 0.75rem 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        font-weight: 500;
        display: none;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        display: block;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fca5a5;
        display: block;
    }

    @media (max-width: 480px) {
        .approval-modal {
            padding: 1.5rem;
            width: 95%;
        }

        .approval-modal .actions {
            flex-direction: column;
        }

        .approval-modal .actions .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<!-- ============================================================
     APPROVAL MODAL
============================================================ -->
<div id="approvalModal" class="approval-modal-overlay">
    <div class="approval-modal">
        <!-- Modal Header -->
        <div class="modal-header">
            <h2>
                <i class="fas fa-check-circle" style="color: #48bb78;"></i>
                CEO Final Approval
            </h2>
            <button type="button" class="close-btn" onclick="closeApprovalModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Alert Messages -->
        <div id="alertMessage" class="alert" style="display: none;"></div>

        <!-- Request Summary -->
        <div class="request-summary" id="requestSummary">
            <div class="row">
                <span class="label">Request ID</span>
                <span class="value" id="summaryRequestId">-</span>
            </div>
            <div class="row">
                <span class="label">Request Name</span>
                <span class="value" id="summaryRequestName">-</span>
            </div>
            <div class="row">
                <span class="label">Department</span>
                <span class="value" id="summaryDepartment">-</span>
            </div>
            <div class="row">
                <span class="label">Amount</span>
                <span class="value amount" id="summaryAmount">-</span>
            </div>
            <div class="row">
                <span class="label">HQ Approver</span>
                <span class="value" id="summaryApprover">-</span>
            </div>
        </div>

        <!-- Approval Form -->
        <form id="approvalForm">
            @csrf
            <input type="hidden" id="requestId" name="request_id" value="">

            <div class="form-group">
                <label for="notes">
                    <i class="fas fa-pen"></i> Approval Notes (Optional)
                </label>
                <textarea id="notes" name="notes" placeholder="Add any notes or remarks about this approval..." 
                          maxlength="2000" oninput="updateCharCount()"></textarea>
                <div class="char-count">
                    <span id="charCount">0</span> / 2000 characters
                </div>
            </div>

            <div class="actions">
                <button type="button" class="btn btn-cancel" onclick="closeApprovalModal()">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="submit" class="btn btn-approve" id="approveBtn">
                    <i class="fas fa-check"></i> 
                    <span id="approveBtnText">Approve Request</span>
                    <span id="approveSpinner" class="spinner" style="display: none;"></span>
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // ============================================================
    // OPEN APPROVAL MODAL
    // ============================================================
    function openApprovalModal(requestId) {
        // Reset form
        document.getElementById('approvalForm').reset();
        document.getElementById('alertMessage').style.display = 'none';
        document.getElementById('alertMessage').className = 'alert';
        document.getElementById('approveBtn').disabled = false;
        document.getElementById('approveBtnText').textContent = 'Approve Request';
        document.getElementById('approveSpinner').style.display = 'none';
        document.getElementById('charCount').textContent = '0';
        
        // Set request ID
        document.getElementById('requestId').value = requestId;
        
        // Fetch request details
        fetchRequestDetails(requestId);
        
        // Show modal
        document.getElementById('approvalModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // ============================================================
    // CLOSE APPROVAL MODAL
    // ============================================================
    function closeApprovalModal() {
        document.getElementById('approvalModal').classList.remove('active');
        document.body.style.overflow = '';
    }

    // ============================================================
    // FETCH REQUEST DETAILS
    // ============================================================
    function fetchRequestDetails(requestId) {
        fetch(`/ceo/request/${requestId}/details`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const request = data.data;
                    document.getElementById('summaryRequestId').textContent = '#' + request.request_id;
                    document.getElementById('summaryRequestName').textContent = request.request_name || 'N/A';
                    document.getElementById('summaryDepartment').textContent = request.department_name || 'N/A';
                    document.getElementById('summaryAmount').textContent = 'TSH ' + numberFormat(request.amount);
                    document.getElementById('summaryApprover').textContent = request.hq_approver || 'N/A';
                } else {
                    showAlert('error', 'Could not load request details.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('error', 'An error occurred while loading request details.');
            });
    }

    // ============================================================
    // UPDATE CHARACTER COUNT
    // ============================================================
    function updateCharCount() {
        const notes = document.getElementById('notes');
        document.getElementById('charCount').textContent = notes.value.length;
    }

    // ============================================================
    // SHOW ALERT
    // ============================================================
    function showAlert(type, message) {
        const alert = document.getElementById('alertMessage');
        alert.className = 'alert alert-' + type;
        alert.textContent = message;
        alert.style.display = 'block';
    }

    // ============================================================
    // NUMBER FORMAT
    // ============================================================
    function numberFormat(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    }

    // ============================================================
    // HANDLE FORM SUBMISSION
    // ============================================================
    document.getElementById('approvalForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const formData = new FormData(form);
        const requestId = document.getElementById('requestId').value;
        
        // Disable button and show spinner
        document.getElementById('approveBtn').disabled = true;
        document.getElementById('approveBtnText').textContent = 'Processing...';
        document.getElementById('approveSpinner').style.display = 'inline-block';
        
        // Clear previous alerts
        document.getElementById('alertMessage').style.display = 'none';
        
        // Send approval request
        fetch('/ceo/approve', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
                document.getElementById('approveBtnText').textContent = 'Approved!';
                
                // Close modal after delay and reload page
                setTimeout(() => {
                    closeApprovalModal();
                    location.reload();
                }, 2000);
            } else {
                showAlert('error', data.message || 'Failed to approve request.');
                document.getElementById('approveBtn').disabled = false;
                document.getElementById('approveBtnText').textContent = 'Approve Request';
                document.getElementById('approveSpinner').style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('error', 'An error occurred while processing the approval.');
            document.getElementById('approveBtn').disabled = false;
            document.getElementById('approveBtnText').textContent = 'Approve Request';
            document.getElementById('approveSpinner').style.display = 'none';
        });
    });

    // ============================================================
    // CLOSE ON ESCAPE KEY
    // ============================================================
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && document.getElementById('approvalModal').classList.contains('active')) {
            closeApprovalModal();
        }
    });

    // ============================================================
    // CLOSE ON OVERLAY CLICK
    // ============================================================
    document.getElementById('approvalModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeApprovalModal();
        }
    });
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endsection