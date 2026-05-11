<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FABEC Employee Portal</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      color: #333;
    }

    header {
      background: #007acc;
      color: #fff;
      padding: 1rem 2rem;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
    }

    header img {
      height: auto;
      max-height: 60px;
      border-radius: 50%;
    }

    .header-logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .header-logo .portal-name {
      font-size: 1.5rem;
      font-weight: bold;
      margin: 0;
    }

    nav {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
    }

    nav a {
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      transition: opacity 0.2s;
    }

    nav a:hover {
      opacity: 0.8;
    }

    .date-container {
      flex-basis: 100%;
      text-align: center;
      margin-top: 0.5rem;
    }

    .date-display {
      font-weight: normal;
      font-style: italic;
      font-size: 0.9rem;
      color: wheat;
    }

    .hero {
      text-align: center;
      padding: 4rem 2rem;
      background: #e6f2ff;
    }

    .hero h1 {
      margin: 0;
      font-size: 2.5rem;
    }

    .hero p {
      font-size: 1.2rem;
      color: #555;
    }

    .card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 2rem;
      max-width: 400px;
      margin: 5rem auto;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    input[type="password"] {
      border: none;
      border-bottom: 1.5px solid #292525ff;
      outline: none;
      margin: 0.5rem 0;
      padding: 0.5rem;
      font-size: 1rem;
    }

    input[type="submit"] {
      margin: 0.5rem 0;
      padding: 0.75rem;
      font-size: 1rem;
      background-color: #007acc;
      color: #fff;
      border: none;
      cursor: pointer;
      border-radius: 4px;
      transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #005fa3;
    }

    footer {
      text-align: center;
      padding: 1rem;
      background: #007acc;
      color: #fff;
      margin-top: 2rem;
      position: fixed;
      bottom: 0;
      width: 100%;
    }
  </style>

</head>

<body>
  <header>
    <div class="header-logo">
      <img src="{{ asset('images/logo.jpg') }}" alt="FABEC Logo" class="logo">
      <p class="portal-name">FABEC Operation Portal</p>
    </div>
    <nav>
      <a href="/logout">Logout</a>
    </nav>

    <div class="date-container">
      <p>Today is <span class="date-display" id="date"></span></p>
    </div>
  </header>

  <section class="hero">
    <h1>Welcome to FABEC Employee Portal</h1>
    <p>Access your tools, requests and resources easily.</p>
  </section>

  <section class="cards">
    <div class="card">
      <h2>Change Password</h2>
      <form action="" method="post">
        <label>Current Password:</label>
        <input type="password" name="current_password" required>

        <label>New Password:</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password:</label>
        <input type="password" name="confirm_password" required>

        <input type="submit" name="submit" value="Change Password">
      </form>
    </div>
  </section>

  <footer>
    &copy;
    <?php echo date("Y"); ?> FABEC Employee Portal. All rights reserved.
  </footer>

  <?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (!isset($_SESSION['username'])) {
    echo "<script>alert('No active session. Please log in again.');</script>";
    exit;
  }

  $username = mysqli_real_escape_string($link, $_SESSION['username']);
  $current_password = $_POST['current_password'];
  $new_password = $_POST['new_password'];
  $confirm_password = $_POST['confirm_password'];

  if ($new_password !== $confirm_password) {
    echo "<script>alert('New passwords do not match.');</script>";
    exit;
  }

  // Get current plain password
  $query = "SELECT password FROM users WHERE username = '$username'";
  $result = mysqli_query($link, $query);

  if ($result && mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    $db_password = $row['password'];

    if ($current_password !== $db_password) {
      echo "<script>alert('Current password is incorrect.');</script>";
      exit;
    }

    $update = "UPDATE users SET password = '$new_password' WHERE username = '$username'";
    if (mysqli_query($link, $update)) {
      echo "<script>alert('Password changed successfully.');</script>";
      header("location: login.php");
    } else {
      echo "<script>alert('Failed to change password. Please try again.');</script>";
    }
  } else {
    echo "<script>alert('User not found.');</script>";
  }
}
?>
</body>

<script>
  // Update the element with id "date" to today's date
  document.addEventListener('DOMContentLoaded', () => {
    const dateElement = document.getElementById('date');
    if (dateElement) {
      dateElement.textContent = new Date().toDateString();
    }
  });
</script>

</html>