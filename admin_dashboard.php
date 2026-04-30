<?php
session_start();
include "db_connect.php";

$sql = "SELECT * FROM complaints ORDER BY id ASC LIMIT 3";
$result = $conn->query($sql);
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
    <div class="backgr">
        <nav class="navbar">
            <div class="logo">Noida Institute Of Engineering and Technology</div>

            <ul class="nav-links">
                <li><a href="#">Home</a></li>


                <li class="profile-menu">
                    <div class="profile-icon">👤</div>

                    <div class="dropdown">


                        <div class="dropdown-top">
                            <p class="profile-name"></p>
                            <p class="profile-email"></p>
                        </div>

                        <!-- LINKS SECTION -->
                        <div class="dropdown-links">
                            <a href="profile.php">View Profile</a>
                            <a href="login.html" class="logout">Logout</a>
                        </div>

                    </div>
                </li>
            </ul>
        </nav>
        <section class="heyye">
            <section class="dash-hero">

                <div class="dash-header">
                    <h2 class="welcome-text">Welcome Back, Admin 👋</h2>
                    <p class="welcome-sub">
                        Manage and view all the complains of the students.
                    </p>
                </div>
            </section>
            <section class="section">

                <div class="cards">

                    <a href="manage_complaint.php" class=" card">
                        <h3>View all Complaint</h3>
                        <p>View and Manage all Complaint.</p>
                    </a>

                    <a href="manage_complaint.php?status=pending" class="card">
                        <h3>Pending Complain</h3>
                        <p>View all the pending complains.</p>
                    </a>

                    <a href="manage_complaint.php?status=resolved" class=" card">
                        <h3>Resolved Complain</h3>
                        <p>View all the resolved complains.</p>
                    </a>

                </div>

                <section class="section">
                    <h2>Recent Complaints</h2>

                    <div class="recent-box">

                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php
                                if ($result && $result->num_rows > 0) {

                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['category']}</td>
                <td>{$row['status']}</td>
              </tr>";
                                    }
                                } else {
                                    echo "<tr>
            <td colspan='3' class='no-data'>No recent complaints</td>
          </tr>";
                                }
                                ?>
                            </tbody>
                        </table>

                        <a href="manage_complaints.php" class="view-all">
                            View All Complaints →
                        </a>

                    </div>
                </section>
            </section>
    </div>
    <footer>
        <p>2026 Student Complaint Management System</p>
        <p>Developed for Academic Purpose</p>
    </footer>


    </section>

</body>

</html>