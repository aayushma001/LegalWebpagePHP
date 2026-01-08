<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "legal_db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM appointments ORDER BY preferred_date DESC, preferred_time DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="CSS/Adminapoint.css" />
</head>

<body>
    <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
    </div>
    <script src="sidebar.js"></script>
    <div class="dashboard-container">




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
                    <li class="DASH"><a href="#"><img src="Uploads/Appointment.png"
                                alt="Appointments Icon" />Appointments</a></li>
                    <li><a href="AdminDocument.php"><img src="Uploads/Document.png" alt="Documents Icon" />Documents</a>
                    </li>
                    <li><a href="AdminEdit.php"><img src="Uploads/editnew.png" alt="Edit Icon" />Edit</a>
                    </li>
                    <li><a href="LoginForm.php"><img src="Uploads/Logout.png" alt="Logout Icon" />Logout</a></li>
                </ul>
            </nav>
        </aside>

        <div class="appointments-section">
            <h2>Appointments</h2>

            <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="appointment">
                <details>
                    <summary><?php echo htmlspecialchars($row['full_name']); ?> — <?php echo $row['preferred_date']; ?>
                        at <?php echo $row['preferred_time']; ?></summary>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
                    <p><strong>Case Type:</strong> <?php echo htmlspecialchars($row['case_type']); ?></p>
                    <p><strong>Case Info:</strong> <?php echo nl2br(htmlspecialchars($row['case_info'])); ?></p>
                    <p><strong>Previous History:</strong>
                        <?php echo nl2br(htmlspecialchars($row['previous_history'])); ?></p>
                    <p><strong>Additional Notes:</strong>
                        <?php echo nl2br(htmlspecialchars($row['additional_notes'])); ?></p>
                </details>
            </div>
            <?php endwhile; ?>
            <?php else: ?>
            <p class="no-appointments">No appointments found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
<?php $conn->close(); ?>