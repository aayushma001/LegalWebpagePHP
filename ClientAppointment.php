<?php
$success = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "legal_db");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $full_name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $date = $conn->real_escape_string($_POST['date']);
    $time = $conn->real_escape_string($_POST['time']);
    $case_type = $conn->real_escape_string($_POST['case_type']);
    $case_info = $conn->real_escape_string($_POST['case_info']);
    $previous_history = $conn->real_escape_string($_POST['previous_history']);
    $additional_notes = $conn->real_escape_string($_POST['additional_notes']);

    $sql = "INSERT INTO appointments (
        full_name, email, phone, preferred_date, preferred_time,
        case_type, case_info, previous_history, additional_notes
    ) VALUES (
        '$full_name', '$email', '$phone', '$date', '$time',
        '$case_type', '$case_info', '$previous_history', '$additional_notes'
    )";

    if ($conn->query($sql) === TRUE) {
        $success = "✅ Appointment request submitted successfully!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APPOINTMENT</title>
    <link rel="stylesheet" href="CSS/CAppointment.css">
</head>

<body>
    <header class="navbar">
        <div class="container">
            <div class="logo">
                <img src="Uploads/Logo.png" alt="Logo" />
            </div>
            <nav>
                <ul class="header">
                    <li><a href="ClientDas.php">Dashboard</a></li>
                    <li><a href="ClientAppointment.php">Appointment</a></li>
                    <li><a href="ClientJourney.php">Your Journey</a></li>
                    <li><a href="ClientContact.php">Contact Us</a></li>
                    <li><a href="User-register.php"><img src="Uploads/Logout.png" alt="Logout"></a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="mid-container">
        <h1>Book an Appointment</h1>
        <?php if ($success): ?>
        <p class="success"><?= htmlspecialchars($success) ?></p>
        <?php elseif ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post" action="">
            <label for="full_name">Full Name:</label>
            <input type="text" id="full_name" name="full_name" required>

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="date">Preferred Date:</label>
            <input type="date" id="date" name="date" required>

            <label for="time">Preferred Time:</label>
            <input type="time" id="time" name="time" required>

            <label for="case_type">Type of Case:</label>
            <input type="text" id="case_type" name="case_type" placeholder="E.g., Civil, Criminal, Family" required>

            <label for="case_info">Case Information:</label>
            <textarea id="case_info" name="case_info" rows="5" required></textarea>

            <label for="previous_history">Previous Case History (if any):</label>
            <textarea id="previous_history" name="previous_history" rows="4"></textarea>

            <label for="additional_notes">Additional Notes:</label>
            <textarea id="additional_notes" name="additional_notes" rows="3"></textarea>

            <button type="submit">Submit Appointment Request</button>
        </form>
    </div>
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">

                <p>OMRADHAKRISHNALAWCHAMBER&copy; 2025 All rights reserved</p>

            </div>
        </div>
    </footer>
</body>

</html>