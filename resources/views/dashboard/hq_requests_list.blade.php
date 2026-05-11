<?php 
session_start();
include "connection.php";

// Make sure user is logged in
if (!isset($_SESSION['username'], $_SESSION['password'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Get the user’s role from DB
$query = "SELECT role FROM users WHERE username = '$username'";
$result = mysqli_query($link, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $role = strtolower(trim($row['role']));
} else {
    $role = null;
}

// Map role to department
$department = null;
if ($role) {
    switch ($role) {
        case 'it':
            $department = 'IT';
            break;
        case 'procurement':
            $department = 'PSL';
            break;
        case 'hr':
        case 'admin':
            $department = 'ADMIN';
            break;
        case 'mm':
            $department = 'maintenance';
            break;
        case 'cto':
            $department = 'engineering';
            break;
        case 'hse':
            $department = 'HSE';
            break;
        default:
            $department = null;
    }
}

if (!$department) {
    $requests = false;
    $hasData = false;
} else {
    $requestQuery = "SELECT request_id, request_name, department_name, date FROM requests WHERE department_name = '$department'";
    $requests = mysqli_query($link, $requestQuery);
    $hasData = ($requests && mysqli_num_rows($requests) > 0);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FABEC Employee Portal</title>
  <style>
    :root {
      --primary-color: #007acc;
      --bg-color: #f5f7fa;
      --text-color: #333;
    }
    * {
      box-sizing: border-box;
    }
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: var(--bg-color);
      color: var(--text-color);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    header {
      background: var(--primary-color);
      color: #fff;
      padding: 1rem 2rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
    }
    .header-left {
      display: flex;
      align-items: center;
    }
    header img {
      height: 50px;
      border-radius: 50%;
      max-width: 100%;
    }
    .date-container {
      flex: 1;
      text-align: center;
      font-size: 0.95rem;
    }
    nav {
      display: flex;
      flex-wrap: wrap;
    }
    nav a {
      color: #fff;
      margin-left: 1rem;
      text-decoration: none;
      font-weight: bold;
      font-size: 1rem;
    }
    .hero {
      text-align: center;
      padding: 4rem 2rem;
      background: #e6f2ff;
    }
    .hero h1 {
      margin: 0;
      font-size: 2rem;
    }
    .hero p {
      font-size: 1rem;
      color: #555;
    }
    h2 {
      text-align: center;
      margin-top: 2rem;
    }
    .no-data {
      text-align: center;
      color: red;
      font-size: 1.2rem;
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
    th, td {
      border: 1px solid #999;
      padding: 0.75rem;
      text-align: left;
      font-size: 0.95rem;
    }
    th {
      background: var(--primary-color);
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
    }
    footer {
      text-align: center;
      padding: 1rem;
      background: var(--primary-color);
      color: #fff;
      margin-top: auto;
    }
    @media (max-width: 768px) {
      nav {
        width: 100%;
        justify-content: center;
        margin-top: 0.5rem;
      }
      nav a {
        margin: 0.5rem;
      }
      .hero h1 {
        font-size: 1.5rem;
      }
      .hero p {
        font-size: 0.95rem;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="header-left">
    <img src="logo.jpg" alt="FABEC Logo" class="logo">
  </div>
  <div class="date-container">
    <p>Today is <span><?php echo date('l, F j, Y'); ?></span></p>
  </div>
  <nav>
    <a href="HQ_home_page.php">Home</a>
    <a href="#">Profile</a>
    <a href="change_password.php">Change Password</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<?php if (!$hasData) : ?>
  <div class="no-data">No data found in this page!</div>
<?php else : ?>
  <section class="hero">
    <h1>Welcome to FABEC Employee Portal</h1>
    <p>Access your tools, requests, and resources easily.</p>
  </section>

  <h2>List of Client Requests for <?php echo htmlspecialchars($department); ?> Department</h2>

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
        <?php while($row = mysqli_fetch_assoc($requests)) : ?>
          <tr>
            <td><?php echo htmlspecialchars($row['request_id']); ?></td>
            <td><?php echo htmlspecialchars($row['request_name']); ?></td>
            <td><?php echo htmlspecialchars($row['department_name']); ?></td>
            <td><?php echo htmlspecialchars($row['date']); ?></td>
            <td><a class="button" href="HQ_view_request.php?id=<?php echo urlencode($row['request_id']); ?>">View</a></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<footer>
  &copy; <?php echo date("Y"); ?> FABEC Employee Portal. All rights reserved.
</footer>

</body>
</html>