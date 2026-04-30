<?php
session_start();
include "db_connect.php";

$email = $_SESSION['student_email'];
$category = $_POST['category'];
$complaint = $_POST['complain'];

$complaint = mysqli_real_escape_string($conn, $complaint);
$category = mysqli_real_escape_string($conn, $category);
$email = mysqli_real_escape_string($conn, $email);

$file = $_FILES['proof']['name'];
$temp = $_FILES['proof']['tmp_name'];

$path = "uploads/" . $file;

// upload file
move_uploaded_file($temp, $path);

// SQL
$sql = "INSERT INTO complaints (student_email, category, complaint, proof)
        VALUES ('$email', '$category', '$complaint', '$path')";

if ($conn->query($sql)) {
    header("Location: dashboard.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>