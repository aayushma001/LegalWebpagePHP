<?php
include 'Includes/dbConnection.php';

$caseQuery = "SELECT * FROM cases ORDER BY created_at DESC LIMIT 5";
$result = mysqli_query($conn, $caseQuery);

$docQuery = "SELECT * FROM case_documents ORDER BY uploaded_at DESC LIMIT 5";
$docResult = mysqli_query($conn, $docQuery);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YOUR JOURNEY</title>
    <link rel="stylesheet" href="CSS/ClientJ.css">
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
    <section class="quick-actions">
        <div class="action-card">
            <h3>Book Appointment</h3>
            <p>Schedule your appointment with a lawyer.</p>
            <button><a href="ClientAppointment.php">Book Now</a></button>
        </div>
        <div class="action-card">
            <h3>Send a Message</h3>
            <p>Connect with a lawyer or legal team.</p>
            <button><a href="ClientContact.php">Message</a></button>
        </div>
        <div class="action-card">
            <h3>Case/Court Enquiry</h3>
            <p>Ask about your case progress or timings.</p>
            <button><a href="ClientContact.php">Enquire</a></button>
        </div>
    </section>
    <div class="cases-wrapper">
        <h1>Recent Cases</h1>

        <div class="cases-container">
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
            <div class="case-card">
                <div class="case-header" onclick="toggleDetails(this)">
                    <h2><?= htmlspecialchars($row['title']) ?></h2>
                    <span class="arrow">&#x25BC;</span>
                </div>
                <div class="case-details">
                    <p><strong>Type:</strong> <?= htmlspecialchars($row['case_type']) ?></p>
                    <p><strong>Status:</strong> <?= htmlspecialchars($row['status']) ?></p>
                    <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($row['description'])) ?></p>
                    <p><strong>Created on:</strong> <?= date("F j, Y", strtotime($row['created_at'])) ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script>
    function toggleDetails(header) {
        const details = header.nextElementSibling;
        details.classList.toggle('active');
        const arrow = header.querySelector('.arrow');
        arrow.innerHTML = details.classList.contains('active') ? '&#x25B2;' : '&#x25BC;';
    }
    </script>

    <div class="document-section">
        <h2>Recent Case Documents</h2>

        <?php if (mysqli_num_rows($docResult) > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Summary</th>
                    <th>File Name</th>
                    <th>Uploaded At</th>
                    <th>View</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($doc = mysqli_fetch_assoc($docResult)): ?>
                <tr>
                    <td><?= $doc['doc_id'] ?></td>
                    <td><?= htmlspecialchars($doc['title']) ?></td>
                    <td><?= htmlspecialchars($doc['case_status']) ?></td>
                    <td><?= nl2br(htmlspecialchars($doc['summary'])) ?></td>
                    <td><?= htmlspecialchars($doc['file_name']) ?></td>
                    <td><?= $doc['uploaded_at'] ?></td>
                    <td><a href="ViewCaseDoc.php?id=<?= $doc['doc_id'] ?>" target="_blank">View</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p>No documents available.</p>
        <?php endif; ?>

    </div>
    <div class="container">
        <section class="articles">
            <h2>Legal Articles</h2>
            <article>
                <h3>Understanding Civil Law</h3>
                <p>This article provides insight into how civil law works in practice...</p>
            </article>
            <article>
                <h3>Understanding Criminal Law</h3>
                <p>This article provides insight into how civil law works in practice...</p>
            </article>
            <article>
                <h3>Understanding Coorporate Law</h3>
                <p>This article provides insight into how civil law works in practice...</p>
            </article>
        </section>
    </div>
    <div class="container">
        <section class="snippets">

            <h2>Legal Snippets</h2>
            <ul>
                <li>Section 302: Punishment for murder</li>
                <li>Section 138: Cheque bounce penalties</li>
                <li>Section 145: Divorce Alimony</li>
                <li>Section 156: Civic Rights</li>
                <li>Section 165: Murder Crime</li>
                <li>Section 156: Corruption </li>

            </ul>
        </section>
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