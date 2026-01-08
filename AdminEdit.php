<?php
include 'Includes/dbConnection.php';
session_start();

// Simulate session ID for testing
$adminId = $_SESSION['Lawyer_id'] ?? 1;

// Fetch current lawyer details
$query = "SELECT * FROM lawyerregister WHERE Lawyer_id = $adminId";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("❌ Query failed: " . mysqli_error($conn));
}

$admin = mysqli_fetch_assoc($result);

$error = "";
$success = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirmPass = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    if ($password !== $confirmPass) {
        $error = "❌ Passwords do not match!";
    } else {
        $certificateUpdate = "";

        // Optional file upload
        if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === UPLOAD_ERR_OK) {
            $certificateTmp = $_FILES['certificate']['tmp_name'];
            $certificateData = addslashes(file_get_contents($certificateTmp));

            // Prevent huge data insertion
            if (strlen($certificateData) < 1000000) {
                $certificateUpdate = ", Certificate='$certificateData'";
            } else {
                $error = "❌ Certificate file is too large (must be < 1MB).";
            }
        }

        // Update if no size error
        if ($error === "") {
            $updateQuery = "UPDATE lawyerregister SET 
                FullName='$fullName', 
                PhoneNumber='$phone', 
                Email='$email', 
                Password='$password', 
                ConfirmPass='$confirmPass'
                $certificateUpdate
                WHERE Lawyer_id = $adminId";

            if (mysqli_query($conn, $updateQuery)) {
                $success = "✅ Information updated successfully!";
                $result = mysqli_query($conn, "SELECT * FROM lawyerregister WHERE Lawyer_id = $adminId");
                $admin = mysqli_fetch_assoc($result);
            } else {
                $error = "❌ Error updating: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LAWYER-EDIT</title>
    <link rel="stylesheet" href="CSS/AdminEdit.css" />
</head>

<body>
    <div class="dashboard-container">
        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <script src="sidebar.js"></script>

        <aside class="sidebar">
            <div class="logo-wrapper">
                <img src="Uploads/Logo.png" alt="Logo" class="sidebar-logo" />
            </div>
            <nav>
                <ul>
                    <li><a href="AdminDas.php"><img src="Uploads/Dashboard.png" alt="Dashboard Icon" />Dashboard</a>
                    </li>
                    <li><a href="ManageUsers.php"><img src="Uploads/Users.png" alt="Users Icon" />Manage Users</a></li>
                    <li><a href="AdminMessage.php"><img src="Uploads/notification.png"
                                alt="Notification Icon" />Notification</a></li>
                    <li><a href="AdminCases.php"><img src="Uploads/Cases.png" alt="Cases Icon" />Cases</a></li>
                    <li><a href="#"><img src="Uploads/Appointment.png" alt="Appointments Icon" />Appointments</a></li>
                    <li><a href="AdminDocument.php"><img src="Uploads/Document.png" alt="Documents Icon" />Documents</a>
                    </li>
                    <li class="DASH"><a href="AdminEdit.php"><img src="Uploads/editnew.png" alt="Edit Icon" />Edit</a>
                    </li>
                    <li><a href="LoginForm.php"><img src="Uploads/Logout.png" alt="Logout Icon" />Logout</a></li>
                </ul>
            </nav>
        </aside>

        <div class="container">
            <h1>EDIT INFO</h1>

            <?php if ($error): ?>
            <p class="error">❌ <?= htmlspecialchars($error) ?></p>
            <?php elseif ($success): ?>
            <p class="success">✅ <?= htmlspecialchars($success) ?></p>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($data['name'] ?? '') ?>" required>

                <label>Phone</label>
                <input type="tel" name="phone" value="<?= htmlspecialchars($data['phone'] ?? '') ?>" required>

                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($data['email'] ?? '') ?>" required>

                <label>New Password</label>
                <input type="password" name="password" placeholder="New Password">

                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Confirm Password">

                <label>Upload New Certificate (optional)</label>
                <input type="file" name="certificate" accept=".pdf,.jpg,.png">

                <p class="note"><strong>Current Certificate:</strong>
                    <?= !empty($admin['Certificate']) ? "Certificate uploaded" : "Stored securely" ?>
                </p>
                <button type="submit">Update Info</button>
            </form>

            <div class="register">
                <a href="AdminEdit.php">&larr; Back to Dashboard</a>
            </div>
        </div>
    </div>
</body>

</html>