<?php
include "db_connect.php";

$email = $_POST['email'];
$new_password = $_POST['new_password'];

$sql = "UPDATE students SET password='$new_password' WHERE email='$email'";

if ($conn->query($sql)) {
    echo "Password Updated";
} else {
    echo "Error";
}
?>