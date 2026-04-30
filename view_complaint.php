<?php
session_start();
include "db_connect.php";


if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.html");
    exit();
}


if (!isset($_GET['id'])) {
    echo "No complaint selected";
    exit();
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM complaints WHERE id=$id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Complaint not found";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Complaint</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2 style="text-align:center; margin:20px;">Complaint Details</h2>

<div class="submit" style="max-width:600px; margin:auto;">

    <p><strong>ID:</strong> <?php echo $row['id']; ?></p>
    <p><strong>Email:</strong> <?php echo $row['student_email']; ?></p>
    <p><strong>Category:</strong> <?php echo $row['category']; ?></p>
    <p><strong>Status:</strong> <?php echo $row['status']; ?></p>
    <p><strong>Description:</strong><br> <?php echo $row['complaint']; ?></p>

    <br>

 
    <?php if (!empty($row['proof'])) { ?>
        <p><strong>Proof:</strong></p>

        <?php
        $file = $row['proof'];
        $ext = pathinfo($file, PATHINFO_EXTENSION);

        if (in_array($ext, ['jpg','jpeg','png'])) {
            echo "<img src='$file' width='300'>";
        } elseif ($ext == 'mp4') {
            echo "<video width='300' controls>
                    <source src='$file'>
                  </video>";
        }
        ?>
    <?php } ?>

    <br><br>


    <a href="update_status.php?id=<?php echo $row['id']; ?>&status=resolved" class="primary-btn">
        Mark as Resolved
    </a>

    <br><br>

    <a href="manage_complaints.php" class="secondary-btn">← Back</a>

</div>

</body>
</html>