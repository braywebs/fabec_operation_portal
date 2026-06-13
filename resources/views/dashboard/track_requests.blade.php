<?php
include "connection.php";
session_start();
if(!isset($_SESSION['username'], $_SESSION['password'])){
    header("location: login.php");
}

$statusMessage = "";
$requests = [];

$username = $_SESSION['username'] ?? '';

if ($username) {
    $query = "SELECT * FROM requests WHERE username = '$username' ORDER BY date DESC";
    $result = mysqli_query($link, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            // Change status to 'Confirmed' if confirmed_by_ceo or confirmed_by_daf is not NULL, else 'Pending'
            if (!empty($row['confirmed_by_ceo']) || !empty($row['confirmed_by_daf'])) {
                $row['status'] = 'Confirmed';
            } else {
                $row['status'] = 'Pending';
            }
            $requests[] = $row;
        }
    } else {
        $statusMessage = "No requests found for your account.";
    }
} else {
    $statusMessage = "No user session found.";
}
?>

<style>
  /* ============================================
     Clean White Table Styles - ALL TEXT VISIBLE
     ============================================ */
  
  .container {
    max-width: 100%;
    overflow-x: auto;
    margin: 2rem auto;
    background: #ffffff;
    border-radius: 16px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  }

  .container h2 {
    font-size: 1.8rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 1.5rem;
    letter-spacing: -0.3px;
    border-left: 4px solid #3b82f6;
    padding-left: 1rem;
  }

  /* Status message styling */
  .alert-info {
    background: #dbeafe;
    color: #1e40af;
    font-size: 1rem;
    padding: 1rem;
    border-radius: 8px;
    text-align: center;
    border-left: 4px solid #3b82f6;
    margin-bottom: 1rem;
  }

  /* Modern Table Design - Clean White */
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1.5rem;
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  }

  /* Table header styling */
  thead {
    background: linear-gradient(135deg, #1e293b, #0f172a);
  }

  th {
    padding: 16px 12px;
    text-align: left;
    font-weight: 600;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #ffffff;
    border-bottom: 2px solid #e2e8f0;
  }

  /* Table body styling */
  tbody tr {
    background: #ffffff;
    transition: all 0.2s ease;
    border-bottom: 1px solid #e2e8f0;
  }

  tbody tr:hover {
    background: #f0f9ff;
  }

  td {
    padding: 14px 12px;
    color: #1e293b !important;
    font-size: 0.9rem;
    border-bottom: 1px solid #e2e8f0;
    vertical-align: middle;
    background: #ffffff;
  }

  /* ALL columns - make text dark and visible */
  td:first-child,
  td:nth-child(2),
  td:nth-child(3),
  td:nth-child(4),
  td:nth-child(5),
  td:nth-child(6),
  td:nth-child(7),
  td:nth-child(8) {
    color: #1e293b !important;
    font-weight: 500;
  }

  /* Request ID column - special styling */
  td:first-child {
    font-weight: 700;
    color: #2563eb !important;
    font-family: 'Courier New', monospace;
  }

  /* Date column */
  td:nth-child(2) {
    font-family: 'Courier New', monospace;
    font-weight: 600;
    color: #059669 !important;
  }

  /* Department column */
  td:nth-child(3) {
    font-weight: 600;
    color: #6d28d9 !important;
  }

  /* Site/Station column */
  td:nth-child(4) {
    font-weight: 500;
    color: #d97706 !important;
  }

  /* Service Category column */
  td:nth-child(5) {
    font-weight: 500;
    color: #0891b2 !important;
  }

  /* Amount column */
  td:nth-child(6) {
    font-weight: 800;
    color: #dc2626 !important;
    font-family: 'Courier New', monospace;
    font-size: 1rem;
  }

  /* Status column */
  td:nth-child(7) {
    text-align: left;
  }

  /* Action column */
  td:nth-child(8) {
    text-align: center;
  }

  /* Status badges */
  .status-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .status-pending {
    background: #fef3c7;
    color: #d97706 !important;
    border: 1px solid #fde68a;
  }

  .status-confirmed {
    background: #d1fae5;
    color: #059669 !important;
    border: 1px solid #a7f3d0;
  }

  /* Action button */
  .btn-view {
    display: inline-block;
    padding: 6px 16px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white !important;
    text-decoration: none;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 600;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
  }

  .btn-view:hover {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    color: white !important;
  }

  /* Zebra striping */
  tbody tr:nth-child(even) {
    background: #f8fafc;
  }

  tbody tr:nth-child(even) td {
    background: #f8fafc;
  }

  tbody tr:nth-child(even):hover {
    background: #f0f9ff;
  }

  tbody tr:nth-child(even):hover td {
    background: #f0f9ff;
  }

  /* Make sure text in links is visible */
  a {
    color: #2563eb;
    text-decoration: none;
  }

  a:hover {
    color: #1d4ed8;
    text-decoration: underline;
  }

  /* Responsive design */
  @media (max-width: 768px) {
    .container {
      margin: 1rem;
      padding: 1rem;
    }

    .container h2 {
      font-size: 1.4rem;
    }

    table {
      display: block;
      overflow-x: auto;
      white-space: nowrap;
    }

    th, td {
      padding: 10px 8px;
      font-size: 0.75rem;
    }

    .btn-view {
      padding: 4px 10px;
      font-size: 0.65rem;
    }
    
    .status-badge {
      padding: 3px 10px;
      font-size: 0.65rem;
    }
  }

  /* Scrollbar styling */
  ::-webkit-scrollbar {
    height: 8px;
    width: 8px;
  }

  ::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
  }

  ::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 10px;
  }

  ::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #2563eb, #7c3aed);
  }

  /* Animation */
  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  tbody tr {
    animation: fadeIn 0.3s ease-out forwards;
  }
</style>

@extends('layouts.app')

@section('content')
<div class="container">
  <h2>📋 Your Petty Cash Requests</h2>
  
  <?php if ($statusMessage): ?>
    <div class="alert-info">
      <?php echo $statusMessage; ?>
    </div>
  <?php endif; ?>
  
  <?php if (count($requests) > 0): ?>
    <table>
      <thead>
        <tr>
          <th>REQUEST ID</th>
          <th>DATE REQUEST MADE</th>
          <th>DEPARTMENT NAME</th>
          <th>SITE/STATION</th>
          <th>SERVICE CATEGORY</th>
          <th>AMOUNT (TSH)</th>
          <th>STATUS</th>
          <th>ACTION</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($requests as $request): ?>
        <tr>
          <td>
            <strong><?php echo htmlspecialchars($request['request_id']); ?></strong>
          </td>
          <td>
            <?php echo date('d/m/Y', strtotime($request['date'])); ?>
          </td>
          <td>
            <?php echo htmlspecialchars($request['department_name']); ?>
          </td>
          <td>
            <?php echo htmlspecialchars($request['site'] ?? 'N/A'); ?>
          </td>
          <td>
            <?php echo htmlspecialchars($request['service_category']); ?>
          </td>
          <td>
            <strong><?php echo number_format($request['total_amount'], 2); ?> TSH</strong>
          </td>
          <td>
            <?php if ($request['status'] == 'Confirmed'): ?>
              <span class="status-badge status-confirmed">✓ CONFIRMED</span>
            <?php else: ?>
              <span class="status-badge status-pending">⏳ PENDING</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="#" class="btn-view">VIEW DETAILS</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
@endsection