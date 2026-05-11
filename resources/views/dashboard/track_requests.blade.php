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
  .container {
    max-width: 100%;
    overflow-x: auto;
    margin: 20px auto;
    background: #fff;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
  }

  table,
  th,
  td {
    border: 1px solid #ddd;
  }

  th,
  td {
    padding: 10px;
    text-align: left;
    word-break: break-word;
  }

  th {
    background: #007acc;
    color: #fff;
  }

  .pending {
    color: #fff;
    background: #f0ad4e;
    padding: 5px 10px;
    border-radius: 4px;
    display: inline-block;
  }

  .confirmed {
    color: #fff;
    background: #28a745;
    padding: 5px 10px;
    border-radius: 4px;
    display: inline-block;
  }

  @media (max-width: 600px) {
    .container {
      margin: 20px;
      padding: 20px;
    }

    table {
      display: block;
      overflow-x: auto;
    }
  }
</style>

@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Your Requests</h2>
  <?php if ($statusMessage) { echo "<p>$statusMessage</p>"; } ?>
  <?php if (count($requests) > 0) { ?>
  <table>
    <thead>
      <tr>
        <th>Request ID</th>
        <th>Department</th>
        <th>Amount</th>
        <th>Date</th>
        <th>Service</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($requests as $request) { ?>
      <tr>
        <td>
          <?php echo htmlspecialchars($request['request_id']); ?>
        </td>
        <td>
          <?php echo htmlspecialchars($request['department_name']); ?>
        </td>
        <td>
          <?php echo htmlspecialchars(number_format($request['total_amount'], 2)); ?>
        </td>
        <td>
          <?php echo htmlspecialchars($request['date']); ?>
        </td>
        <td>
          <?php echo htmlspecialchars($request['service_category']); ?>
        </td>
        <td>
          <span class="<?php echo strtolower($request['status']); ?>">
            <?php echo htmlspecialchars($request['status']); ?>
          </span>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
  <?php } ?>
</div>

@endsection