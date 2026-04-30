<?php
session_start();
include "db_connect.php";


if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}


if (isset($_GET['id']) && isset($_GET['status'])) {

    $id = intval($_GET['id']); // safe
    $status = $_GET['status'];


    if ($status == "pending" || $status == "resolved") {

        $sql = "UPDATE complaints SET status='$status' WHERE id=$id";

        if ($conn->query($sql)) {
            header("Location: manage_complaint.php");
            exit();
        } else {
            echo "Error updating status";
        }

    } else {
        echo "Invalid status";
    }

} else {
    echo "Invalid request";
}
?>