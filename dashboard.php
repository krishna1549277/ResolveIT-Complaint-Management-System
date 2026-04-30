<?php
session_start();

if (!isset($_SESSION['student_email'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <nav class="navbar">
        <div class="logo">Noida Institute Of Engineering and Technology</div>

        <ul class="nav-links">
            <li><a href="home.html">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">How It Works</a></li>
            <li><a href="#">Contact</a></li>


            <li class="profile-menu">
                <div class="profile-icon">👤</div>

                <div class="dropdown">


                    <div class="dropdown-top">
                        <p class="profile-name"><?php echo $_SESSION['student_name']; ?></p>
                        <p class="profile-email"><?php echo $_SESSION['student_email']; ?></p>
                    </div>

                    <div class="dropdown-links">
                        <a href="profile.php">View Profile</a>
                        <a href="logout.php" class="logout">Logout</a>
                    </div>

                </div>
            </li>
        </ul>
    </nav>



    <section class="heyye">
        <section class="dash-hero">

            <div class="dash-header">
                <h2 class="welcome-text">
                Welcome Back, <?php echo $_SESSION['student_name']; ?> 👋
                </h2>
                <p class="welcome-sub">
                    Manage your complaints efficiently and track their status in real time.
                </p>
            </div>
            <div class="guidelines">
                <div class="no-complaint">
                    <h3>You haven't submitted any complaints yet.</h3>
                    <p>Please follow the guidelines before submitting your first complaint.</p>


                    <div class="guidelines-box">
                        <h4>Complaint Guidelines</h4>
                        <ul>
                            <li>Provide a clear and relevant title.</li>
                            <li>Select the correct complaint category.</li>
                            <li>Describe the issue properly.</li>
                            <li>Avoid submitting duplicate complaints.</li>
                            <li>Track complaint status regularly.</li>
                        </ul>
                    </div>

                    <a href="submit.html" class="hello primary-btn">
                        Submit Your First Complaint
                    </a>
                </div>
            </div>


        </section>




        <section class="section">

            <div class="cards">

                <a href="submit.html" class=" card">
                    <h3>Submit Complaint</h3>
                    <p>Submit complaint with proper details.</p>
                </a>

                <a href="view_my_complaint.php" class="card">
                    <h3>View My Complaint</h3>
                    <p>Allows you to see your previously submitted complaints.</p>
                </a>

                <a href="profile.php" class=" card">
                    <h3>Update Profile</h3>
                    <p>Update your personal details.</p>
                </a>

            </div>

        </section>
    </section>
    <footer>
        <p>2026 Student Complaint Management System</p>
        <p>Developed for Academic Purpose</p>
    </footer>
</body>

</html>