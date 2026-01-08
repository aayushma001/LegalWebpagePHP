<?php
include 'Includes/dbConnection.php';

if (isset($_POST['REGISTER'])) {
  $FullName = $_POST['full_name'];
  $PhoneNumber = $_POST['phone'];
  $Email = $_POST['email'];
  $Password = $_POST['password'];
  $ConfirmPass = $_POST['confirm_password'];

  // Check file upload
  if (isset($_FILES['citizenship_image']) && $_FILES['citizenship_image']['error'] === UPLOAD_ERR_OK) {
    $CitizenshipTmp = $_FILES['citizenship_image']['tmp_name'];
    $CitizenshipData = addslashes(file_get_contents($CitizenshipTmp)); // For BLOB storage

    // Correct column names used here:
    $sql = "INSERT INTO clientregister 
            (Full_name, PhoneNumber, Email, Password, ConfirmPass, CitizenshipImage) 
            VALUES ('$FullName', '$PhoneNumber', '$Email', '$Password', '$ConfirmPass', '$CitizenshipData')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
      echo "Client Registered Successfully";
    } else {
      die("SQL Error: " . mysqli_error($conn));
    }
  } else {
    echo "No file uploaded or upload failed.";
  }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Book Appointment</title>
  <link rel="stylesheet" href="CSS/registerBoth.css" />
</head>
<body>
  <div class="container" id="container">
    <div class="image-panel">
      <img id="modeImage" src="Uploads/MainO.png" alt="Mode Image" />
    </div>

    <div class="form-panel">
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

      <h1>REGISTER</h1>
      <form  method="POST" enctype="multipart/form-data">
  <input type="text" name="full_name" placeholder="Full Name" required />
  <input type="tel" name="phone" placeholder="Phone Number" required />
  <input type="email" name="email" placeholder="Email Address" required />
  <input type="password" name="password" placeholder="Password" required />
  <input type="password" name="confirm_password"  placeholder="Confirm Password" required/>
  <label>Upload Citizenship:</label>
  <input type="file" name="citizenship_image" required />
  <button type="submit" name="REGISTER">REGISTER</button>
</form>


      <p class="register">Already have an account? <a href="LoginForm.php">Back to Login</a></p>
    </div>
  </div>

  <script>
    const toggle = document.getElementById("modeToggle");
    const modeLabel = document.getElementById("modeLabel");

    toggle.addEventListener("change", () => {
      if (toggle.checked) {
        window.location.href = "Admin-register.php";
      } else {
        modeLabel.textContent = "USER";
        // stay here
      }
    });
  </script>
</body>
</html>
