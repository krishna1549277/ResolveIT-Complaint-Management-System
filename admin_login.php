<?php
session_start();
include "db_connect.php";

$username = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['admin'] = $username;
    unset($_SESSION['student_email']);
    header("Location: admin_dashboard.php");
} else {
    echo "Invalid Admin Login";
}
?>