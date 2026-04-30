<?php
session_start();
include "db_connect.php";


if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}


$status_filter = "";
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    $status_filter = "WHERE status='$status'";
}

$sql = "SELECT * FROM complaints $status_filter ORDER BY created_at ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Complaints</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2 style="text-align:center; margin:20px;">All Complaints</h2>

    <div class="table">
        <table class="complaint-table">

            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Category</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
            ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['student_email']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td><?php echo $row['status']; ?></td>
                        <td>
                            <a href="view_complaint.php?id=<?php echo $row['id']; ?>" class="view-btn">View</a>

                            <br><br>
                            <?php if($row['status']!='resolved'){?>

                            <a href="update_status.php?id=<?php echo $row['id']; ?>&status=resolved" class="view-btn">
                                Mark Resolved
                            </a>
                            <?php } else { ?>
                        <span style="color:green;font-weight:bold;">Resolved</span>
                    <?php } ?>
                        </td>
                    </tr>
                <?php
                }
            } else {
                ?>
                <tr>
                    <td colspan="5">No complaints found</td>
                </tr>
            <?php
            }
            ?>

        </table>
    </div>

</body>

</html>