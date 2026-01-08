<?php
include 'Includes/dbConnection.php'; 

$sql = "SELECT * FROM clientcontact ORDER BY created_at DESC"; 
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard - Notifications</title>
    <link rel="stylesheet" href="CSS/AdminMes.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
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
                    <li><a href="ManageUsers.php"><img src="Uploads/Users.png" alt="Users Icon" />Manage Users</a></li>
                    <li class="DASH"><a href="AdminMessage.php"><img src="Uploads/notification.png"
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

        <div class="new-container">
            <h1>📋 Notification Center</h1>

            <div class="filters">
                <input type="text" id="searchUser" placeholder="Search by name or email..." />
                <input type="date" id="startDate" />
                <input type="date" id="endDate" />
                <button onclick="applyFilters()">🔍 Filter</button>
            </div>

            <div class="notification-list">
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="notification-item">
                    <div class="notification-icon">📩</div>
                    <div class="notification-content">
                        <strong>Inquiry Submitted</strong>
                        <details>
                            <summary>
                                <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?> -
                                <?= htmlspecialchars($row['case_type']) ?>
                                (<?= htmlspecialchars($row['urgency']) ?>)
                            </summary>
                            <div class="details-box">
                                <strong>Email:</strong> <?= htmlspecialchars($row['email']) ?><br>
                                <strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?><br>
                                <strong>Message:</strong><br>
                                <?= nl2br(htmlspecialchars($row['message'])) ?>
                            </div>
                        </details>
                        <div class="notification-time"><?= htmlspecialchars($row['created_at']) ?></div>
                    </div>
                </div>
                <?php endwhile; ?>
                <?php else: ?>
                <div class="notification-empty">No inquiries found.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    function applyFilters() {
        const search = document.getElementById('searchUser').value.toLowerCase();
        const start = document.getElementById('startDate').value;
        const end = document.getElementById('endDate').value;

        const rows = document.querySelectorAll("#logTable tbody tr");
        rows.forEach(row => {
            const description = row.cells[1].textContent.toLowerCase();
            const date = new Date(row.cells[2].textContent);
            const startDate = start ? new Date(start) : null;
            const endDate = end ? new Date(end) : null;

            const matchesSearch = !search || description.includes(search);
            const matchesDate = (!startDate || date >= startDate) && (!endDate || date <= endDate);
            row.style.display = matchesSearch && matchesDate ? '' : 'none';
        });
    }
    </script>
</body>

</html>