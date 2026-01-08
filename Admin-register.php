<?php
include 'Includes/dbConnection.php';

if (isset($_POST['REGISTER'])) {
  $FullName = $_POST['full_name'];
  $PhoneNumber = $_POST['phone'];
  $Email = $_POST['email'];
  $Password = $_POST['password'];
  $ConfirmPass = $_POST['confirm_password'];

  if ($Password !== $ConfirmPass) {
    echo "Passwords do not match!";
    exit;
  }

  if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === UPLOAD_ERR_OK) {
    $CertificateTmp = $_FILES['certificate']['tmp_name'];
    $CertificateData = addslashes(file_get_contents($CertificateTmp)); // Store as BLOB

    $sql = "INSERT INTO lawyerregister 
      (FullName, PhoneNumber, Email, Password, ConfirmPass, Certificate)
      VALUES ('$FullName', '$PhoneNumber', '$Email', '$Password', '$ConfirmPass', '$CertificateData')";

    $result = mysqli_query($conn, $sql);
    if ($result) {
      echo "Lawyer Registered Successfully";
    } else {
      die("SQL Error: " . mysqli_error($conn));
    }
  } else {
    echo "No certificate uploaded or error during upload.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Register</title>
  <link rel="stylesheet" href="CSS/registerBoth.css" />
</head>
<body>
  <div class="container" id="container">
    <div class="image-panel">
      <img id="modeImage" src="Uploads/Main.jpg" alt="Mode Image" />
    </div>

    <div class="form-panel">
      <div class="toggle-switch">
        <label class="switch">
          <input type="checkbox" id="modeToggle" checked />
          <span class="slider round"></span>
        </label>
        <span id="modeLabel">ADMIN</span>
      </div>

      <div class="logo">
        <img src="Uploads/Logo.png" alt="Logo" />
      </div>

      <h1>REGISTER</h1>
      <form method="POST" enctype="multipart/form-data">
        <input type="text" name="full_name" placeholder="Full Name" required />
        <input type="tel" name="phone" placeholder="Phone Number" required />
        <input type="email" name="email" placeholder="Email Address" required />
        <input type="password" name="password" placeholder="Password" required />
        <input type="password" name="confirm_password" placeholder="Confirm Password" required />
        <label>Upload Lawyer Certificate:</label>
        <input type="file" name="certificate" required />
        <button type="submit" name="REGISTER">Register</button>
      </form>

      <p class="register">Already have an account? <a href="LoginForm.php">Back to Login</a></p>
    </div>
  </div>

  <script>
    const toggle = document.getElementById("modeToggle");
    const modeLabel = document.getElementById("modeLabel");

    toggle.addEventListener("change", () => {
      if (!toggle.checked) {
        window.location.href = "User-register.php";
      } else {
        modeLabel.textContent = "ADMIN";
      }
    });
  </script>
</body>
</html>
