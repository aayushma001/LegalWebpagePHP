<?php
include 'Includes/dbConnection.php';
$result = mysqli_query($conn, "SELECT * FROM cases ORDER BY created_at DESC");

if (isset($_POST['ADD'])) {
  $title = $_POST['title'];
  $description = $_POST['description'];
  $case_type = $_POST['case_type'];
  $status = $_POST['status'];

  $sql = "INSERT INTO cases (title, description, case_type, status) 
          VALUES ('$title', '$description', '$case_type', '$status')";

  $result = mysqli_query($conn, $sql);

  if ($result) {
    $_SESSION['message'] = "Case Added Successfully!";
    header("Location: AdminCases.php");
    exit;
  } else {
    die("SQL Error: " . mysqli_error($conn));
  }
}



if (isset($_POST['UPDATE'])) {
    $id = $_POST['case_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $case_type = $_POST['case_type'];
    $status = $_POST['status'];

    $sql = "UPDATE cases SET title='$title', description='$description', case_type='$case_type', status='$status' WHERE case_id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: AdminCases.php");
        exit;
    } else {
        die("SQL Error: " . mysqli_error($conn));
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM cases WHERE case_id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: AdminCases.php");
        exit;
    } else {
        die("SQL Error: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CASES</title>
    <link rel="stylesheet" href="CSS/AdminCases.css" />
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
                    <li class="DASH"><a href="AdminCases.php"><img src="Uploads/Cases.png" alt="Cases Icon" />Cases</a>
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


        <div class="container">
            <h1>MANAGE CASES</h1>

            <form class="case-form" action="AdminCases.php" method="POST">
                <h2>Add New Case</h2>
                <input type="text" name="title" placeholder="Case Title" required>
                <textarea name="description" placeholder="Case Description" required></textarea>
                <input type="text" name="case_type" placeholder="e.g., Civil, Criminal" required>
                <select name="status">
                    <option>Open</option>
                    <option>In Progress</option>
                    <option>Closed</option>
                </select>


                <button type="submit" name="ADD">Add Case</button>
            </form>

            <h2>Existing Cases</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['case_id'] ?></td>
                        <td><?= $row['title'] ?></td>
                        <td><?= $row['case_type'] ?></td>
                        <td><?= $row['status'] ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td>
                            <a href="EditCases.php?edit=<?= $row['case_id'] ?>" title="Edit Case">
                                <img src="Uploads/edit.png" alt="Edit" style="width: 20px; vertical-align: middle;">
                            </a>
                            &nbsp;&nbsp;
                            <a href="AdminCases.php?delete=<?= $row['case_id'] ?>" title="Delete Case"
                                onclick="return confirm('Are you sure you want to delete this case?')">
                                <img src="Uploads/delete.png" alt="Delete" style="width: 20px; vertical-align: middle;">
                            </a>

                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>