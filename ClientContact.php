<?php
include 'Includes/dbConnection.php';

if (isset($_POST["REGISTER"])) {  
  $first_name = $_POST['first_name'];
  $last_name = $_POST['last_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $case_type = $_POST['case_type'];
  $urgency = $_POST['urgency'];
  $contact_method = $_POST['contact_method'];
  $contact_time = $_POST['contact_time'];
  $message = $_POST['message'];

  $document_name = null;
  $document_data = null;

  if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
    $document_name = $_FILES['document']['name'];
    $document_tmp = $_FILES['document']['tmp_name'];
    $document_data = addslashes(file_get_contents($document_tmp)); 
  }

  
  $sql = "INSERT INTO clientContact 
    (first_name, last_name, email, phone, case_type, urgency, contact_method, contact_time, message, document_name) 
    VALUES 
    ('$first_name', '$last_name', '$email', '$phone', '$case_type', '$urgency', '$contact_method', '$contact_time', '$message', '$document_name')";

  $result = mysqli_query($conn, $sql);

  if ($result) {
    echo "<script>alert('Your inquiry has been submitted successfully.'); window.location.href='ClientDas.php';</script>";
  } else {
     echo "<script>alert('Failed to submit. Please try again.'); window.history.back();</script>";
  }
}?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="CSS/ClientCont.css">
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


    <div class="form-container">
        <div class="both-cont">
            <div class="phase">
                <h2>GET IN TOUCH</h2>
                <div class="line"></div>
                <p>If you have any legal inquiries, need clarification about your case, or wish to consult with our
                    admin team, we’re here to assist. Your privacy is our priority and your message will be handled
                    with confidentiality.</p>
            </div>

            <form class="contact-form" action="ClientContact.php" method="POST" enctype="multipart/form-data">
                <h2>Contact Our Legal Team</h2>

                <div class="first-cont">
                    <div class="form-group name">
                        <label for="first-name">First Name</label>
                        <input type="text" id="first-name" name="first_name" required>
                    </div>

                    <div class="form-group surname">
                        <label for="last-name">Last Name</label>
                        <input type="text" id="last-name" name="last_name" required>
                    </div>
                </div>

                <div class="first-cont">
                    <div class="form-group mail">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group phone">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                </div>

                <div class="first-cont">
                    <div class="form-group">
                        <label for="case-type">Case Type</label>
                        <select id="case-type" name="case_type" required>
                            <option value="">-- Select Case Type --</option>
                            <option>Criminal</option>
                            <option>Civil</option>
                            <option>Family</option>
                            <option>Property</option>
                            <option>Employment</option>
                            <option>Others</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="urgency">Urgency</label>
                        <select id="urgency" name="urgency">
                            <option>Low</option>
                            <option>Medium</option>
                            <option>High</option>
                            <option>Critical</option>
                        </select>
                    </div>
                </div>

                <div class="first-cont">
                    <div class="form-group">
                        <label for="contact-method">Preferred Contact Method</label>
                        <select id="contact-method" name="contact_method">
                            <option>Email</option>
                            <option>Phone</option>
                            <option>WhatsApp</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="contact-time">Best Time to Contact</label>
                        <input type="text" id="contact-time" name="contact_time" placeholder="e.g., 10am–1pm">
                    </div>
                </div>

                <div class="form-group message">
                    <label for="message">Your Message / Case Query</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>

                <div class="form-group document">
                    <label for="document">Upload Related Document (optional)</label>
                    <input type="file" id="document" name="document">
                </div>

                <div class="button">
                    <button type="submit" name="REGISTER">Submit Inquiry</button>
                </div>
            </form>
        </div>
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