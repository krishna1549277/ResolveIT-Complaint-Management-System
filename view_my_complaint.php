<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION['student_email'])) {
    header("Location: login.html");
    exit();
}

$email = $_SESSION['student_email'];


$sql = "SELECT * FROM complaints WHERE student_email='$email' ORDER BY created_at ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Complaints</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="backgr">

    <nav class="navbar">
        <div class="logo">Noida Institute Of Engineering and Technology</div>

        <ul class="nav-links">
            <li><a href="dashboard.php">Home</a></li>
        </ul>
    </nav>

    <section class="section">
        <h2>My Complaints</h2>

        <div class="table">

            <table class="complaint-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>View</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {

                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['category']}</td>
                                <td class='status {$row['status']}'>{$row['status']}</td>
                                <td>
                                    <a href='view_full.php?id={$row['id']}' class='view-btn'>
                                        View
                                    </a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr>
                            <td colspan='4'>No complaints found</td>
                          </tr>";
                }
                ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

<footer>
    <p>2026 Student Complaint Management System</p>
</footer>

</body>
</html>