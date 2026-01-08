<?php
include 'Includes/dbConnection.php';
ini_set('display_errors', 1); error_reporting(E_ALL); // DEBUGGING TEMP

$uploadError = '';
$uploadSuccess = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = intval($_POST['edit_id']);
    $title = $_POST['title'];
    $status = $_POST['case_status'];
    $summary = $_POST['summary'];

    if (!empty($_FILES['file']['name'])) {
        $file_name = $_FILES['file']['name'];
        $file_tmp = $_FILES['file']['tmp_name'];
        $file_type = $_FILES['file']['type'];
        $file_size = $_FILES['file']['size'];

        $allowed_types = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ];
        $max_file_size = 10 * 1024 * 1024;

        if ($file_size > $max_file_size) {
            $uploadError = "❌ File too large. Max size 10MB.";
        } elseif (!in_array($file_type, $allowed_types)) {
            $uploadError = "❌ Invalid file type. Only PDF and DOC allowed.";
        } else {
            $file_data = addslashes(file_get_contents($file_tmp));
            $updateQuery = "UPDATE case_documents SET 
                title='$title', 
                case_status='$status', 
                summary='$summary',
                file_name='$file_name',
                file_data='$file_data'
                WHERE doc_id = $id";
        }
    } else {
        $updateQuery = "UPDATE case_documents SET 
            title='$title', 
            case_status='$status', 
            summary='$summary'
            WHERE doc_id = $id";
    }

    if (isset($updateQuery) && mysqli_query($conn, $updateQuery)) {
        $uploadSuccess = "✅ Document updated successfully!";
    } else {
        $uploadError = "❌ Update failed: " . mysqli_error($conn);
    }
}

$result = mysqli_query($conn, "SELECT * FROM case_documents ORDER BY uploaded_at DESC");

$docToView = null;
if (isset($_GET['view'])) {
    $id = intval($_GET['view']);
    $viewQuery = "SELECT * FROM case_documents WHERE doc_id = $id";
    $viewResult = mysqli_query($conn, $viewQuery);
    if ($viewResult && mysqli_num_rows($viewResult) > 0) {
        $docToView = mysqli_fetch_assoc($viewResult);
    }
}

$editDoc = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $editResult = mysqli_query($conn, "SELECT * FROM case_documents WHERE doc_id = $editId");
    if ($editResult && mysqli_num_rows($editResult) > 0) {
        $editDoc = mysqli_fetch_assoc($editResult);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>CASE-DOCUMENTS</title>
    <link rel="stylesheet" href="CSS/AdminDocument.css">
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
                    <li><a href="AdminCases.php"><img src="Uploads/Cases.png" alt="Cases Icon" />Cases</a>
                    </li>
                    <li><a href="#"><img src="Uploads/Appointment.png" alt="Appointments Icon" />Appointments</a>
                    </li>
                    <li class="DASH"><a href="AdminDocument.php"><img src="Uploads/Document.png"
                                alt="Documents Icon" />Documents</a>
                    </li>
                    <li><a href="AdminEdit.php"><img src="Uploads/editnew.png" alt="Edit Icon" />Edit</a>
                    </li>
                    <li><a href="LoginForm.php"><img src="Uploads/Logout.png" alt="Logout Icon" />Logout</a></li>
                </ul>
            </nav>
        </aside>

        <div class="container">
            <h1>MANAGE - DOCUMENT</h1>

            <?php if ($editDoc): ?>
            <div class="document-view">
                <h2>Edit Document</h2>
                <form method="POST" enctype="multipart/form-data" class="upload-form">
                    <input type="hidden" name="edit_id" value="<?= $editDoc['doc_id'] ?>">
                    <input type="text" name="title" placeholder="Case Title"
                        value="<?= htmlspecialchars($editDoc['title']) ?>" required>
                    <select name="case_status" required>
                        <option value="">-- Select Case Outcome --</option>
                        <?php 
                                $statuses = ["Won", "Lost", "Mutual Understanding", "Withdrawn", "Pending"];
                                foreach ($statuses as $status) {
                                    $selected = ($editDoc['case_status'] === $status) ? 'selected' : '';
                                    echo "<option value=\"$status\" $selected>$status</option>";
                                }
                            ?>
                    </select>
                    <textarea name="summary"
                        placeholder="Case Summary (optional)"><?= htmlspecialchars($editDoc['summary']) ?></textarea>
                    <p><strong>Existing File:</strong> <?= htmlspecialchars($editDoc['file_name']) ?></p>
                    <input type="file" name="file">
                    <button type="submit" name="update">Update Document</button>
                </form>
                <a href="AdminDocument.php" class="back-button">← Back to Document List</a>
            </div>

            <?php elseif ($docToView): ?>
            <div class="document-view">
                <h2><?= htmlspecialchars($docToView['title']) ?></h2>
                <p><strong>STATUS:</strong> <?= htmlspecialchars($docToView['case_status']) ?></p>
                <p><strong>SUMMARY:</strong> <?= nl2br(htmlspecialchars($docToView['summary'])) ?></p>
                <div class="iframe-container">
                    <iframe src="ViewCaseDoc.php?id=<?= $docToView['doc_id'] ?>" frameborder="0"></iframe>
                </div>
                <a href="AdminDocument.php" class="back-button">← Back to Document List</a>
            </div>

            <?php else: ?>
            <form method="POST" enctype="multipart/form-data" class="upload-form">
                <input type="text" name="title" placeholder="Case Title" required>
                <select name="case_status" required>
                    <option value="">-- Select Case Outcome --</option>
                    <option>Won</option>
                    <option>Lost</option>
                    <option>Mutual Understanding</option>
                    <option>Withdrawn</option>
                    <option>Pending</option>
                </select>
                <textarea name="summary" placeholder="Case Summary (optional)"></textarea>
                <input type="file" name="file" required>
                <button type="submit" name="upload">Upload Document</button>
            </form>

            <h2>Uploaded Case Documents</h2>
            <table>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Uploaded</th>
                    <th>Actions</th>
                </tr>
                <?php while($doc = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($doc['title']) ?></td>
                    <td><?= $doc['case_status'] ?></td>
                    <td><?= $doc['uploaded_at'] ?></td>
                    <td>
                        <a href="AdminDocument.php?view=<?= $doc['doc_id'] ?>" title="View">
                            <img src="Uploads/read.png" alt="read" style="width: 20px; vertical-align: middle;">
                        </a>
                        <a href="AdminDocument.php?edit=<?= $doc['doc_id'] ?>" title="Edit">
                            <img src="Uploads/edit.png" alt="edit" style="width: 20px; vertical-align: middle;">
                        </a>
                        <a href="DeleteDoc.php?id=<?= $doc['doc_id'] ?>" title="Delete"
                            onclick="return confirm('Delete this document?')">
                            <img src="Uploads/delete.png" alt="delete" style="width: 20px; vertical-align: middle;">
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>