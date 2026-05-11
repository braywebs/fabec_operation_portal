@extends('layouts.admin')

@section('content')
<title>Manage Users - FABEC Admin</title>

<style>
    .container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 2rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    h1 {
        text-align: center;
        margin-bottom: 2rem;
        color: #007acc;
    }

    .btn {
        padding: 0.5rem 1rem;
        border-radius: 4px;
        border: none;
        cursor: pointer;
        font-size: 0.9rem;
        background: green;
        color: white;
        transition: background 0.3s ease;
    }

    .btn:hover {
        background: darkgreen;
    }

    .table-container {
        margin-top: 1.5rem;
        overflow-x: auto;
        /* Allow horizontal scroll on small screens */
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.95rem;
        min-width: 600px;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 0.75rem;
        text-align: left;
        white-space: nowrap;
    }

    table td a {
        text-decoration: none;
        color: white;
    }

    th {
        background: #007acc;
        color: white;
    }

    tr:nth-child(even) {
        background: #f9f9f9;
    }

    /* Adjust spacing & text size on small screens */
    @media (max-width: 768px) {
        .container {
            padding: 1rem;
        }

        table {
            font-size: 0.85rem;
        }

        th,
        td {
            padding: 0.5rem;
        }
    }
</style>

<div class="container">
    <h1>Manage Cash Requests</h1>


    <div class="table-container">
        <?php
include "connection.php";

$query = "SELECT * FROM requests";
$result = mysqli_query($link, $query);

if ($result) {
    if (mysqli_num_rows($result) > 0) {
        echo "<table>
                        <tr>
                            <th>#</th>
                            <th>Request Name</th>
                            <th>Date</th>
                            <th>Department Name</th>
                            <th>Site</th>
                            <th>Servce Category</th>
                            <th>Mode Of Payment</th>
                            <th>Phone Number</th>
                            <th>Description</th>
                            <th>Total Amount</th>
                            <th>Words Amount</th>
                            <th>Attacment 1</th>
                            <th>Attachment 2</th>
                        </tr>";

        while ($row = mysqli_fetch_array($result)) {
            echo "<tr>
                            <td>" . $row['request_id'] . "</td>
                            <td>" . $row['request_name'] . "</td>
                            <td>" . $row['date'] . "</td>
                            <td>" . $row['department_name'] . "</td>
                            <td>" . $row['site'] . "</td>
                            <td>" . $row['service_category'] . "</td>  
                            <td>" . $row['mode_of_payment'] . "</td>
                            <td>" . $row['phone_no'] . "</td>
                            <td>" . $row['description'] . "</td>
                            <td>" . $row['total_amount'] . "</td>
                            <td>" . $row['words_amount'] . "</td>
                            <td>" . $row['uploadfile1'] . "</td>
                            <td>" . $row['uploadfile2'] . "</td>
                          </tr>";
        }
        echo "</table>";
    }
    else {
        echo "No data found in the table.";
    }
}
else {
    echo mysqli_error($link);
}
?>
    </div>
</div>
@endsection