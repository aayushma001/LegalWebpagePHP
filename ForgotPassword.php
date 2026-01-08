<?php
include 'Includes/dbConnection.php';
session_start();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $newPassword = $_POST['new_password'];
  $confirmPassword = $_POST['confirm_password'];
  $mode = $_POST['mode']; // user or admin

  if ($newPassword !== $confirmPassword) {
    $error = "Passwords do not match!";
  } else {
    $table = ($mode === 'user') ? 'clientregister' : 'lawyerregister';

    $query = "SELECT * FROM $table WHERE Email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {
      // Hash the password for better security
      $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

      $update = "UPDATE $table SET Password = ?, ConfirmPass = ? WHERE Email = ?";
      $stmtUpdate = mysqli_prepare($conn, $update);
      mysqli_stmt_bind_param($stmtUpdate, "sss", $hashedPassword, $hashedPassword, $email);
      if (mysqli_stmt_execute($stmtUpdate)) {
        $success = "Password updated successfully!";
      } else {
        $error = "Failed to update password.";
      }
      mysqli_stmt_close($stmtUpdate);
    } else {
      $error = "Email not found!";
    }
    mysqli_stmt_close($stmt);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Forgot Password</title>
  <link rel="stylesheet" href="CSS/LoginForm.css" />
</head>
<body>
  <div class="container" id="container">
    <div class="image-panel" id="imagePanel">
      <img id="modeImage" src="Uploads/ForgotPasswordImage.jpg" alt="Forgot Password Image" />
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

      <h1>FORGOT PASSWORD</h1>

      <?php if ($error): ?>
        <p class="error-message"><?= htmlspecialchars($error) ?></p>
      <?php elseif ($success): ?>
        <p class="success-message"><?= htmlspecialchars($success) ?></p>
      <?php endif; ?>

      <form method="POST" novalidate>
        <input type="hidden" name="mode" id="modeInput" value="user" />

        <input type="email" name="email" placeholder="Enter your email" required />
        <input type="password" name="new_password" placeholder="Enter new password" required />
        <input type="password" name="confirm_password" placeholder="Confirm new password" required />

        <button type="submit">Reset Password</button>
      </form>

      <p class="register">
        Remembered your password? <a href="LoginForm.php">Back to Login</a>
      </p>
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
        modeImage.src = "Uploads/ForgotPasswordImage.jpg"; // Change image for admin mode if you want
        modeInput.value = "admin";
      } else {
        modeLabel.textContent = "USER";
        modeImage.src = "Uploads/ForgotPasswordImage.png";
        modeInput.value = "user";
      }
    });
  </script>
</body>
</html>
