<?php
include 'Includes/dbConnection.php';


$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM clientregister"))['total'];

$openCases = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cases WHERE status = 'Open'"))['total'];

$today = date('Y-m-d');
$upcomingAppointments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments WHERE date >= '$today'"))['total'];

$uploadedDocs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM case_documents"))['total'];

$recentCases = mysqli_query($conn, "SELECT * FROM cases WHERE date(created_at) >= CURDATE() ORDER BY created_at ASC LIMIT 3");


$newClients = mysqli_query($conn, "SELECT * FROM clientregister ORDER BY created_at DESC LIMIT 3");

$recentAppointments = mysqli_query($conn, "SELECT * FROM appointments ORDER BY created_at DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="CSS/AdminDas.css" />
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
                    <li class="DASH"><a href="AdminDas.php"><img src="Uploads/Dashboard.png"
                                alt="Dashboard Icon" />Dashboard</a>
                    </li>
                    <li><a href="ManageUsers.php"><img src="Uploads/Users.png" alt="Users Icon" />Manage Users</a></li>
                    <li><a href="AdminMessage.php"><img src="Uploads/notification.png"
                                alt="Notification Icon" />Notification</a></li>
                    <li><a href="AdminCases.php"><img src="Uploads/Cases.png" alt="Cases Icon" />Cases</a>
                    </li>
                    <li><a href="#"><img src="Uploads/Appointment.png" alt="Appointments Icon" />Appointments</a>
                    </li>
                    <li><a href="AdminDocument.php"><img src="Uploads/Document.png" alt="Documents Icon" />Documents</a>
                    </li>
                    <li><a href="AdminEdit.php"><img src="Uploads/editnew.png" alt="Edit Icon" />Edit</a>
                    </li>
                    <li><a href="LoginForm.php"><img src="Uploads/Logout.png" alt="Logout Icon" />Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="dashboard-main">
            <header class="dashboard-header">
                <div class="menu-toggle" id="menu-toggle">&#9776;</div>
                <h1>Welcome, Admin</h1>
            </header>

            <section class="dashboard-cards">
                <div class="card">
                    <h3>Total Clients</h3>
                    <p><?= $totalUsers ?></p>
                </div>
                <div class="card">
                    <h3>Open Cases</h3>
                    <p><?= $openCases ?></p>
                </div>
                <div class="card">
                    <h3>Upcoming Appointments</h3>
                    <p><?= $upcomingAppointments ?></p>
                </div>
                <div class="card">
                    <h3>Documents Uploaded</h3>
                    <p><?= $uploadedDocs ?></p>
                </div>
            </section>

            <section class="dashboard-lower">
                <div class="info-card">
                    <h3>Recent Cases</h3>
                    <ul>
                        <?php while ($row = mysqli_fetch_assoc($recentCases)): ?>
                        <li><strong>#<?= $row['case_id'] ?>:</strong> <?= $row['title'] ?> –
                            <?= date("F j, g:i A", strtotime($row['created_at'])) ?></li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>New Clients</h3>
                    <ul>
                        <?php while ($row = mysqli_fetch_assoc($newClients)): ?>
                        <li><?= $row['Full_name'] ?> – <small>Registered:
                                <?= date("d M", strtotime($row['created_at'])) ?></small></li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>New Appointments</h3>
                    <ul>
                        <?php while ($row = mysqli_fetch_assoc($recentAppointments)): ?>
                        <li><?= $row['full_name'] ?> – <?= $row['case_type'] ?> –
                            <?= date("F j, g:i A", strtotime($row['date'] . ' ' . $row['time'])) ?></li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </section>
        </main>
    </div>

    <script>
    document.getElementById('menu-toggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('open');
    });
    </script>
</body>

</html>