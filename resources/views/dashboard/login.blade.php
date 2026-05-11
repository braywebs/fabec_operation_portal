<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Fabec Login</title>
  <style>
    * {
      box-sizing: border-box;
    }

    html,
    body {
      margin: 0;
      padding: 0;
      background: #f0f2f5;
      font-family: Arial, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    body {
      padding: 20px;
    }

    .login-container {
      width: 100%;
      max-width: 400px;
      padding: 40px 30px;
      background: #ffffff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      text-align: center;
    }

    .login-container img {
      width: 100px;
      margin-bottom: 20px;
    }

    .login-container h2 {
      margin-bottom: 40px;
      color: darkblue;
    }

    .login-container form {
      text-align: left;
    }

    .login-container label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    .login-container input {

      width: 100%;
      padding: 12px;
      border: none;
      margin-bottom: 40px;
      border-bottom: 1px solid #ddd;
      border-radius: 5px;
      outline: none;
      font-size: 16px;
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      background: #4da6ff;
      color: #fff;
      border-radius: 4px;
      border: 1px solid #4da6ff;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .login-container button:hover {
      background: #ffffffff;
      color: #4da6ff;
      border: 1px solid #4da6ff;
    }

    @media (max-width: 480px) {
      body {
        align-items: flex-start;
      }

      .login-container {
        margin-top: 40px;
        padding: 30px 20px;
      }
    }
  </style>
</head>

<body>
  <div class="login-container">
    <img src="{{asset('images/logo.jpg')}}" alt="Fabec Logo" />
    <h2>Fabec Login</h2>
    <form action="" method="post">
      <label for="username">Email or Username</label>
      <input type="text" id="username" name="username" placeholder="Enter Username or Email" required />

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Enter password" required />

      <button type="submit" name="submit">Login</button>
    </form>

    <?php

    if (isset($_POST['submit'])) {
      $username = mysqli_real_escape_string($link, $_POST["username"]);
      $password = mysqli_real_escape_string($link, $_POST["password"]);

      if ($username != "" && $password != "") {
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        $result = mysqli_query($link, $query);

        if ($result) {
          if (mysqli_num_rows($result) == 1) {  
            $_SESSION['username'] = $username;
            $_SESSION['password'] = $password;

            $row = mysqli_fetch_array($result);

            if ($row['role'] == 'CEO' || $row['role'] == 'DAF'){
              header("Location: CEO_home_page.php");
            }elseif ($row['role'] == 'Administrator') {
              header("Location: admin_home_page.php");
            } elseif ($row['role'] == 'FM') {
              header("Location: HQ_home_page.php");
            } elseif ($row['role'] == 'PROCUREMENT') {
              header("Location: HQ_home_page.php");
            }elseif ($row['role'] == 'ADMIN') {
              header("Location: HQ_home_page.php");
            }elseif ($row['role'] == 'HSE') {
              header("Location: HQ_home_page.php");
            }elseif ($row['role'] == 'CTO') {
              header("Location: HQ_home_page.php");
            }elseif ($row['role'] == 'MM') {
              header("Location: HQ_home_page.php");
            }elseif ($row['role'] == 'IT') {
              header("Location: HQ_home_page.php");
            }  elseif ($row['role'] == 'SM' || $row['role'] == 'SE') {
              header("Location: SM_home_page.php");
            } elseif ($row['role'] == 'NSW') {
              header("Location: NSW_home_page.php");
            } else {
              header("Location: login.php");
            }

          } else {
            echo "<p style='color:red;'>Invalid Username or Password.</p>";
          }
        } else {
          echo "<p style='color:red;'>Error: " . mysqli_error($link) . "</p>";
        }
      } else {
        echo "<p style='color:red;'>Please fill in both fields.</p>";
      }
    }
?>
  </div>
</body>

</html>