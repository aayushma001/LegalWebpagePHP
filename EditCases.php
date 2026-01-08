    <?php
    include 'Includes/dbConnection.php';

    if (!isset($_GET['edit'])) {
    die('Case ID not provided.');
    }
    $id = $_GET['edit'];

    $query = "SELECT * FROM cases WHERE case_id = $id";
    $result = mysqli_query($conn, $query);

    if (!$result || mysqli_num_rows($result) == 0) {
    die('Case not found.');
    }

    $row = mysqli_fetch_assoc($result);
    ?>

    <!DOCTYPE html>
    <html>

    <head>
        <title>EDIT CASE</title>
        <link rel="stylesheet" href="CSS/EditCase.css">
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
                        <li><a href="ManageUsers.php"><img src="Uploads/Users.png" alt="Users Icon" />Manage
                                Users</a></li>
                        <li><a href="AdminMessage.php"><img src="Uploads/notification.png"
                                    alt="Notification Icon" />Notification</a></li>
                        <li class="DASH"><a href="AdminCases.php"><img src="Uploads/Cases.png"
                                    alt="Cases Icon" />Cases</a></li>
                        <li><a href="#"><img src="Uploads/Appointment.png" alt="Appointments Icon" />Appointments</a>
                        </li>
                        <li><a href="AdminDocument.php"><img src="Uploads/Document.png"
                                    alt="Documents Icon" />Documents</a>
                        </li>
                        <li><a href="AdminEdit.php"><img src="Uploads/editnew.png" alt="Edit Icon" />Edit</a>
                        </li>
                        <li><a href="LoginForm.php"><img src="Uploads/Logout.png" alt="Logout Icon" />Logout</a></li>
                    </ul>
                </nav>
            </aside>
            <div class="container">
                <h1>Edit Case</h1>

                <form class="case-form" action="AdminCases.php" method="POST">
                    <input type="hidden" name="case_id" value="<?= $row['case_id'] ?>">

                    <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
                    <textarea name="description" required><?= htmlspecialchars($row['description']) ?></textarea>
                    <input type="text" name="case_type" value="<?= htmlspecialchars($row['case_type']) ?>">
                    <select name="status">
                        <option <?= $row['status'] == 'Open' ? 'selected' : '' ?>>Open</option>
                        <option <?= $row['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                        <option <?= $row['status'] == 'Closed' ? 'selected' : '' ?>>Closed</option>
                    </select>

                    <button type="submit" name="UPDATE">Update Case</button>
                </form>
            </div>
        </div>
    </body>

    </html>