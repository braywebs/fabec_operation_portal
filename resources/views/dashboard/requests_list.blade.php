@extends('layouts.app')

@section('content')

<?php
$query = "SELECT request_id, request_name, department_name, date FROM requests  ORDER BY date DESC";
$result = mysqli_query($link, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FABEC Employee Portal</title>
  <style>
    h2 {
      text-align: center;
      margin-top: 2rem;
    }

    .table-container {
      width: 100%;
      overflow-x: auto;
      padding: 1rem;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      min-width: 600px;
      background: #fff;
      border: 1px solid #ccc;
    }

    th,
    td {
      border: 1px solid #999;
      padding: 0.75rem;
      text-align: left;
      font-size: 0.95rem;
    }

    th {
      background: #007acc;
      color: #fff;
    }

    tr:nth-child(even) {
      background: #f9f9f9;
    }

    a.button {
      display: inline-block;
      padding: 0.4rem 0.75rem;
      background-color: #4CAF50;
      color: white;
      text-decoration: none;
      border-radius: 3px;
      font-size: 0.9rem;
      transition: background-color 0.3s ease;
    }

    a.button.viewed {
      background-color: #888;
    }
  </style>


  <h2>List of Client Requests</h2>

  <div class="table-container">
    <table>
      <thead>
        <tr>
          <th>Cash ID</th>
          <th>Request Name</th>
          <th>Department Name</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['request_id']) . "</td>";
    echo "<td>" . htmlspecialchars($row['request_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['department_name']) . "</td>";
    echo "<td>" . htmlspecialchars($row['date']) . "</td>";
    echo "<td><a class='button view-button' href='SM_view_request.php?id=" . $row['request_id'] . "'>View</a></td>";
    echo "</tr>";
  }
}
else {
  echo "<tr><td colspan='5'>No requests found</td></tr>";
}
?>
      </tbody>
    </table>
  </div>

  <script>
    // When any view button is clicked
    document.querySelectorAll('.view-button').forEach(function (button) {
      button.addEventListener('click', function (event) {
        // Optional: remove the next line if you still want to navigate
        // event.preventDefault();

        button.textContent = 'Viewed';
        button.classList.add('viewed');
      });
    });
  </script>
  @endsection