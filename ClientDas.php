<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OMRADHAKRISHNA</title>
    <link rel="stylesheet" href="CSS/Clientdas.css">
</head>

<body>
    <!-- Navigation -->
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

    <section class="hero">
        <div class="hero-content container">
            <div class="hero-text">
                <h2>Empowering Legal Access for Everyone</h2>
                <p>Track your legal cases, ask verified questions, and read articles by legal experts. Powered by
                    real-time updates from certified admins.</p>
                <div class="buttons">
                    <a href="ClientAppointment.php" class="btn primary">Start a Case</a>
                    <a href="ClientJourney.php" class="btn outline">Explore Platform</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="Uploads/ClientHome.jpeg" alt="Legal Empowerment" />
            </div>
        </div>
    </section>

    <!-- Feature Grid -->
    <section class="features container">
        <div class="feature">
            <h3>Cases & Timelines</h3>
            <p>Follow your case progression with detailed updates posted by verified admins.</p>
        </div>
        <div class="feature">
            <h3>User Questions</h3>
            <p>Ask legal questions and get expert answers based on real-time legal data.</p>
        </div>
        <div class="feature">
            <h3>Articles & Comments</h3>
            <p>Browse helpful legal articles and add comments or opinions securely.</p>
        </div>
    </section>

    <!-- Legal Dashboard -->
    <section class="legal-section">
        <div class="container">
            <h1 class="section-title">Legal Dashboard empowers teams to manage cases efficiently</h1>
            <p class="section-subtitle">
                Our technology and expertise help you oversee and manage legal matters—from client intake to case
                closure.
            </p>

            <div class="legal-cards">
                <div class="legal-card">
                    <div class="icon">📁</div>
                    <h2 class="card-title">Case Management</h2>
                    <p class="card-description">
                        Organize and track client cases, manage case files, assign tasks, and ensure deadlines are met
                        efficiently.
                    </p>
                    <a href="#" class="card-link">Explore Case Management</a>
                </div>

                <div class="legal-card">
                    <div class="icon">👥</div>
                    <h2 class="card-title">Client Management</h2>
                    <p class="card-description">
                        Maintain client information securely, streamline communication, and manage client intake forms
                        and profiles.
                    </p>
                    <a href="#" class="card-link">Explore Client Management</a>
                </div>

                <div class="legal-card">
                    <div class="icon">📄</div>
                    <h2 class="card-title">Document Handling</h2>
                    <p class="card-description">
                        Create, edit, and manage legal documents, contracts, and agreements with integrated version
                        control.
                    </p>
                    <a href="#" class="card-link">Explore Document Handling</a>
                </div>
            </div>
        </div>
    </section>




    <section class="testimonials">
        <div class="cont-test">
            <h2>What Our Clients Say</h2>
            <div class="carousel">
                <div class="carousel-track">
                    <div class="testimonial">
                        <div class="testimonial-image">
                            <img src="Uploads/User1.jpg" alt="Client 1" />
                        </div>
                        <div class="testimonial-text">
                            <p class="quote">“Our legal team now manages cases faster and more efficiently.”</p>
                            <p class="author">Jane Doe <span>— Senior Attorney</span></p>
                        </div>
                    </div>

                    <div class="testimonial">
                        <div class="testimonial-image">
                            <img src="Uploads/User2.jpg" alt="Client 2" />
                        </div>
                        <div class="testimonial-text">
                            <p class="quote">“Document management has never been easier. We can draft, store, and share
                                legal documents seamlessly.”</p>
                            <p class="author">John Smith <span>— Paralegal</span></p>
                        </div>
                    </div>

                    <div class="testimonial">
                        <div class="testimonial-image">
                            <img src="Uploads/User3.jpg" alt="Client 3" />
                        </div>
                        <div class="testimonial-text">
                            <p class="quote">“Our firm’s efficiency improved by 40% thanks to the system’s case tracking
                                and client intake features.”</p>
                            <p class="author">Emily White <span>— Legal Ops Manager</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="carousel-dots">
                <span class="dot active"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            </div>
        </div>
    </section>



    <script src="Dashboard.js"></script>

    <section class="cta-section">
        <div class="container">
            <h2>Ready to get started?</h2>
            <p>We’d love the opportunity to answer your questions or learn more about your project. Let us know how we
                can help.</p>
            <a href="ClientAppointment.php" class="cta-button">Book an Appointment</a>
        </div>
    </section>







    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">

                <p>OMRADHAKRISHNALAWCHAMBER&copy; 2025 All rights reserved</p>

            </div>
        </div>
    </footer>
</body>

</html>