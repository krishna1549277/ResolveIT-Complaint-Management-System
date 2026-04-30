<?php
session_start();
include "db_connect.php";

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM students WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if ($row['password'] == $password) {
        $_SESSION['student_email'] = $email;
        unset($_SESSION['admin']);
        $_SESSION['student_name'] = $row['name'];
        header("Location: dashboard.php");
    } else {
        echo "Wrong Password";
    }
} else {
    echo "User not found";
}
?>