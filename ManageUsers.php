<?php
include 'Includes/dbConnection.php';
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetch all clients from the database
$result = mysqli_query($conn, "SELECT * FROM clientregister ORDER BY created_at DESC");

// Handle notification sending
if (isset($_POST['send_notification'])) {
    $client_id = $_POST['client_id'];
    $message = "Please upload a valid citizenship image.";
    $date = date('Y-m-d H:i:s');

    // Create 'notifications' table if it doesn't exist
    $create_table = "CREATE TABLE IF NOT EXISTS notifications (
        notification_id INT AUTO_INCREMENT PRIMARY KEY,
        client_id INT NOT NULL,
        message TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $create_table);

    $sql = "INSERT INTO notifications (client_id, message, created_at) 
            VALUES ('$client_id', '$message', '$date')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['message'] = "Notification sent successfully.";
    } else {
        $_SESSION['error'] = "Error sending notification: " . mysqli_error($conn);
    }

    header("Location: ManageUsers.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Manage Users</title>
    <link rel="stylesheet" href="CSS/ManageUsers.css" />
    <style>
    .CitizenshipImage {
        max-width: 300px;
        max-height: 300px;
        border: 1px solid #ccc;
        margin-top: 10px;
    }
    </style>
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
            <img src="Uploads/Logo.png" alt="Logo" class="sidebar-logo" />
            <nav>
                <ul>
                    <li><a href="AdminDas.php"><img src="Uploads/Dashboard.png" alt="Dashboard Icon" />Dashboard</a>
                    </li>
                    <li class="DASH"><a href="ManageUsers.php"><img src="Uploads/Users.png" alt="Users Icon" />Manage
                            Users</a></li>
                    <li><a href="AdminMessage.php"><img src="Uploads/notification.png"
                                alt="Notification Icon" />Notification</a></li>
                    <li><a href="AdminCases.php"><img src="Uploads/Cases.png" alt="Cases Icon" />Cases</a></li>
                    <li><a href="#"><img src="Uploads/Appointment.png" alt="Appointments Icon" />Appointments</a></li>
                    <li><a href="AdminDocument.php"><img src="Uploads/Document.png" alt="Documents Icon" />Documents</a>
                    </li>
                    <li><a href="AdminEdit.php"><img src="Uploads/editnew.png" alt="Edit Icon" />Edit</a>
                    </li>
                    <li><a href="LoginForm.php"><img src="Uploads/Logout.png" alt="Logout Icon" />Logout</a></li>
                </ul>
            </nav>
        </aside>

        <div class="container">
            <h1>Manage Users</h1>

            <?php if (isset($_SESSION['message'])): ?>
            <p class="success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></p>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
            <p class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
            <?php endif; ?>

            <table class="users-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Citizenship</th>
                        <th>Joined At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $user['Client_id'] ?></td>
                        <td><?= htmlspecialchars($user['Full_name']) ?></td>
                        <td><?= htmlspecialchars($user['Email']) ?></td>
                        <td><?= htmlspecialchars($user['PhoneNumber']) ?></td>
                        <td><button onclick="toggleDetails('details-<?= $user['Client_id'] ?>')">View</button></td>
                        <td><?= $user['created_at'] ?? 'N/A' ?></td>
                        <td>
                            <form action="ManageUsers.php" method="POST"
                                onsubmit="return confirm('Send notification to user?')">
                                <input type="hidden" name="client_id" value="<?= $user['Client_id'] ?>">
                                <button type="submit" name="send_notification" class="warn-btn">Notify</button>
                            </form>
                        </td>
                    </tr>
                    <tr id="details-<?= $user['Client_id'] ?>" class="details-row" style="display: none;">
                        <td colspan="7">
                            <div class="details-box">
                                <p><strong>Full Name:</strong> <?= htmlspecialchars($user['Full_name']) ?></p>
                                <p><strong>Email:</strong> <?= htmlspecialchars($user['Email']) ?></p>
                                <p><strong>Phone:</strong> <?= htmlspecialchars($user['PhoneNumber']) ?></p>
                                <p><strong>Citizenship Image:</strong></p>
                                <?php if (!empty($user['CitizenshipImage'])): ?>
                                <img src="ViewImage.php?id=<?= $user['Client_id'] ?>" alt="Citizenship"
                                    class="CitizenshipImage">
                                <?php else: ?>
                                <p>No image uploaded.</p>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function toggleDetails(id) {
        const row = document.getElementById(id);
        row.style.display = row.style.display === 'table-row' ? 'none' : 'table-row';
    }
    </script>
</body>

</html>