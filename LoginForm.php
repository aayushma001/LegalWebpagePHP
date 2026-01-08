<?php
session_start();
include 'Includes/dbConnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];
  $mode = $_POST['mode']; // user or admin

  if ($mode === 'user') {
    $query = "SELECT * FROM clientregister WHERE Email = '$email'";
  } else {
    $query = "SELECT * FROM lawyerregister WHERE Email = '$email'";
  }

  $result = mysqli_query($conn, $query);
  if ($result && mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);
    if ($password === $row['Password']) { // For better security use password hashing
      $_SESSION['email'] = $row['Email'];
      if ($mode === 'user') {
        header("Location: ClientDas.php");
        exit();
      } else {
        header("Location: AdminDas.php");
        exit();
      }
    } else {
      $error = "Invalid Password!";
    }
  } else {
    $error = "Email not found!";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login Page</title>
  <link rel="stylesheet" href="CSS/LoginForm.css" />
</head>
<body>
  <div class="container" id="container">
    <div class="image-panel" id="imagePanel">
      <img id="modeImage" src="Uploads/MainO.png" alt="User Mode Image" />
    </div>

    <div class="form-panel" id="formPanel">
      <div class="toggle-switch">
        <label class="switch">
          <input type="checkbox" id="modeToggle" />
          <span class="slider round"></span>
        </label>
        <span id="modeLabel">USER</span>
      </div>

      <div class="logo">
        <img src="Uploads/Logo.png" alt="Logo" />
      </div>

      <h1>LOGIN</h1>
      <?php if (isset($error)): ?>
        <p style="color:red;"><?= $error ?></p>
      <?php endif; ?>

      <form method="POST">
        <input type="hidden" name="mode" id="modeInput" value="user">
        <input type="email" name="email" placeholder="Enter your email" required />
        <input type="password" name="password" placeholder="Enter your password" required />
        <a href="ForgotPassword.php" class="forgot">Forgot Password?</a>
        <button type="submit">Login Now</button>
      </form>

      <p class="register">Don’t have an account? <a href="User-register.php">Register now</a></p>
    </div>
  </div>

  <script>
    const toggle = document.getElementById("modeToggle");
    const modeLabel = document.getElementById("modeLabel");
    const modeInput = document.getElementById("modeInput");
    const modeImage = document.getElementById("modeImage");

    toggle.addEventListener("change", () => {
      if (toggle.checked) {
        modeLabel.textContent = "ADMIN";
        modeImage.src = "Uploads/Main.jpg";
        modeInput.value = "admin";
      } else {
        modeLabel.textContent = "USER";
        modeImage.src = "Uploads/MainO.png";
        modeInput.value = "user";
      }
    });
  </script>
</body>
</html>
