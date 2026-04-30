<?php
session_start();
include "db_connect.php";

if (isset($_SESSION['admin'])) {
    $role="admin";
    $email=$_SESSION['admin'];
    $sql = "SELECT * FROM admin WHERE username='$email'";
}

elseif (isset($_SESSION['student_email'])) {
    $role="student";
    $email=$_SESSION['student_email'];
    $sql = "SELECT * FROM students WHERE email='$email'";
}
else{
    header("Location:login.html");
    exit();
}
$result = $conn->query($sql);
if($result && $result->num_rows>0){
    $row=$result->fetch_assoc();
}else{
    echo "Profile not found";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar">
        <div class="logo">Noida Institute Of Engineering and Technology</div>

        <ul class="nav-links">
            <li><a href="<?php echo($role =="admin")?'admin_dashboard.php' : 'dashboard.php';?>">Home</a></li>

            <li class="profile-menu">
                <div class="profile-icon">👤</div>
            </li>
        </ul>
    </nav>

    <section class="profile-page">

        <div class="profile-card">

            <div class="profile-avatar">
                <img src="uploads/default.png" alt="Profile Photo">
            </div>

            <!-- NAME -->
            <h2><?php if($role=="admin"){
                echo $row['username'];
            }
                else{
                    echo $row['name'];
                }
                ?>
             </h2>

            <div class="profile-details">

                <div class="detail-row">
                    <span>Email :-</span>
                    <p><?php 
                    if($role=="admin"){
                        echo $row['username'];
                    }
                    else{
                        echo$row['email'];
                    } ?></p>
                </div>
                <?php if($role=="student"){ ?>

                <div class="detail-row">
                    <span>Roll Number :-</span>
                    <p><?php echo $row['roll']; ?></p>
                </div>

                <div class="detail-row">
                    <span>Branch :-</span>
                    <p><?php echo $row['branch']; ?></p>
                </div>

                <div class="detail-row">
                    <span>Section :-</span>
                    <p><?php echo $row['section']; ?></p>
                </div>
                <?php } ?>

            </div>

        </div>

    </section>

    <footer>
        <p>2026 Student Complaint Management System</p>
    </footer>

</body>

</html>